"""Exercise the local app against a disposable database. Run with Python 3."""
import http.cookiejar
import re
import secrets
import urllib.error
import urllib.parse
import urllib.request

BASE = "http://127.0.0.1:8085/"
tag = secrets.token_hex(6)

def client():
    return urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

def get(c, path):
    with c.open(BASE + path) as response:
        return response.read().decode()

def post(c, path, data):
    request = urllib.request.Request(BASE + path, urllib.parse.urlencode(data).encode())
    try:
        with c.open(request) as response:
            return response.status, response.read().decode()
    except urllib.error.HTTPError as error:
        return error.code, error.read().decode()

def token(html):
    match = re.search(r'name="csrf_token" value="([a-f0-9]+)"', html)
    assert match, "CSRF token missing"
    return match.group(1)

a, b = client(), client()
emails = [f"smoke-{tag}-a@example.invalid", f"smoke-{tag}-b@example.invalid"]
for c, email in zip((a, b), emails):
    t = token(get(c, "register.php"))
    status, page = post(c, "backend/auth_handler.php", dict(action="register", csrf_token=t, name="Smoke Test", email=email, password="test-password-123"))
    assert status == 200 and "Registration successful" in page
    t = token(get(c, "login.php"))
    status, page = post(c, "backend/auth_handler.php", dict(action="login", csrf_token=t, email=email, password="test-password-123"))
    assert status == 200 and "Welcome" in page

t = token(get(a, "add_listing.php"))
status, page = post(a, "backend/property_handler.php", dict(action="add", csrf_token=t, title="Smoke " + tag, description="Test listing", price="120000", address="Colombo", bedrooms="2", bathrooms="1", square_feet="900", property_type="House"))
assert status == 200 and ("Smoke " + tag) in page
match = re.search(r'property_details.php\?id=(\d+)[^"]*">Smoke ' + tag, get(a, "profile.php"), re.S)
assert match, "Listing not found"
listing_id = match.group(1)
assert ("Smoke " + tag) in get(a, "search.php?location=Colombo&property_type=House&bedrooms=2")
t = token(get(b, "profile.php"))
status, _ = post(b, "backend/property_handler.php", dict(action="delete", csrf_token=t, id=listing_id))
assert status == 403, "Another user could delete the listing"
status, _ = post(b, "backend/content_handler.php", dict(action="update_content", csrf_token=t, **{"content[1]": "unauthorized"}))
assert status == 403
assert "unauthorized" not in get(a, "index.php")
status, _ = post(a, "backend/property_handler.php", dict(action="delete", id=listing_id))
assert status == 403, "Missing CSRF token was accepted"
t = token(get(a, "profile.php"))
status, page = post(a, "backend/search_handler.php", dict(action="save", csrf_token=t, filter_name="Smoke search", location="Colombo", min_price="100", max_price="200000", property_type="House", bedrooms="2"))
assert status == 200 and "Smoke search" in page and "property_type=House" in page
status, _ = post(a, "backend/property_handler.php", dict(action="delete", csrf_token=t, id=listing_id))
assert status == 200 and ("Smoke " + tag) not in get(a, "listings.php")
print("PASS: registration, login, listing, search, ownership, CSRF and saved search")
print("Disposable test accounts:", ", ".join(emails))
