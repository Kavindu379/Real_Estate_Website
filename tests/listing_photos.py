"""Exercise listing photos on a disposable local database/server."""
import http.cookiejar
import re
import secrets
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

base = 'http://127.0.0.1:8085/'
tag = secrets.token_hex(6)
email = f'photo-test-{tag}@example.invalid'
client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
def get(path):
    with client.open(base + path) as response: return response.read().decode()
def post(path, data):
    with client.open(urllib.request.Request(base + path, urllib.parse.urlencode(data, doseq=True).encode())) as response: return response.read().decode()
def token(page):
    return re.search(r'name="csrf_token" value="([a-f0-9]+)"', page).group(1)
def multipart(fields, files):
    boundary = '----test' + secrets.token_hex(12)
    parts = []
    for key, value in fields.items():
        parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"\r\n\r\n{value}\r\n'.encode())
    for path in files:
        parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="photos[]"; filename="{path.name}"\r\nContent-Type: image/jpeg\r\n\r\n'.encode() + path.read_bytes() + b'\r\n')
    parts.append(f'--{boundary}--\r\n'.encode())
    req = urllib.request.Request(base + 'backend/property_handler.php', b''.join(parts), {'Content-Type': 'multipart/form-data; boundary=' + boundary})
    with client.open(req) as response: return response.read().decode()

t = token(get('register.php'))
post('backend/auth_handler.php', dict(action='register', csrf_token=t, name='Photo test', email=email, password='test-password-123'))
t = token(get('login.php'))
post('backend/auth_handler.php', dict(action='login', csrf_token=t, email=email, password='test-password-123'))
t = token(get('add_listing.php'))
fields = dict(action='add', csrf_token=t, title='Photo test ' + tag, description='Test property', price='125000', address='Test address', city='Galle', district='Galle', features='Balcony\nParking', bedrooms='2', bathrooms='1', square_feet='1000', property_type='Apartment', listing_type='Rent')
root = Path(__file__).resolve().parent.parent
page = multipart(fields, [root / 'uploads/prop_sample_4.jpg', root / 'uploads/prop_sample_5.jpg'])
assert 'Photo test ' + tag in page and '/ month' in page and 'Balcony' in page
images = re.findall(r'src="uploads/([a-f0-9]{32}\.(?:jpg|png))"', page)
assert len(images) == 2, f'Expected two gallery images, got {images}'
profile = get('profile.php')
listing_id = re.search(r'property_details.php\?id=(\d+)[^"]*">Photo test ' + tag, profile).group(1)
assert 'Photo test ' + tag in get('search.php?listing_type=Rent&location=Galle')
assert 'Photo test ' + tag not in get('search.php?listing_type=Sale&location=Galle')
edit = get('edit_listing.php?id=' + listing_id)
photo_ids = re.findall(r'name="remove_photos\[\]" value="(\d+)"', edit)
assert len(photo_ids) == 2
fields.update(action='update', id=listing_id, remove_photos=[photo_ids[0]], features='Updated features')
page = post('backend/property_handler.php', fields)
assert 'Updated features' in page and images[0] not in page and images[1] in page
assert not (root / 'uploads' / images[0]).exists()
post('backend/property_handler.php', dict(action='delete', csrf_token=t, id=listing_id))
assert not (root / 'uploads' / images[1]).exists()
print('PASS: multiple uploads, rent pricing, location search, editing and photo cleanup')
print('Disposable test account:', email)
