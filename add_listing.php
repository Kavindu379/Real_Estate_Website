<?php 
include 'header.php'; 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>

<div class="form-container">
    <h2>Add New Property Listing</h2>
    <form action="backend/property_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <div class="form-group"><label for="listing_type">Offering</label><select id="listing_type" name="listing_type"><option value="Sale">For sale</option><option value="Rent">For rent (monthly)</option></select></div>
        
        <div class="form-group">
            <label for="property_type">Property Type</label>
            <select id="property_type" name="property_type" required>
                <option value="House">House</option>
                <option value="Apartment">Apartment</option>
                <option value="Land">Land</option>
                <option value="Commercial">Commercial</option>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Property Title</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6" required></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price (LKR)</label>
            <input type="number" id="price" name="price" min="0" max="99999999.99" step="0.01" required>
        </div>
        <div class="form-group"><label for="city">City or town</label><input type="text" id="city" name="city" maxlength="100"></div>
        <div class="form-group"><label for="district">District</label><input type="text" id="district" name="district" maxlength="100"></div>
        <div class="form-group"><label for="features">Property features</label><textarea id="features" name="features" rows="4" maxlength="10000" placeholder="e.g. Parking, garden, air conditioning"></textarea><small>List the features buyers or tenants should know about.</small></div>
        <div class="form-group">
            <label for="address">Address / Location</label>
            <input type="text" id="address" name="address" required>
        </div>
        <div class="form-group">
            <label for="bedrooms">Bedrooms</label>
            <input type="number" id="bedrooms" name="bedrooms" min="0">
        </div>
        <div class="form-group">
            <label for="bathrooms">Bathrooms</label>
            <input type="number" id="bathrooms" name="bathrooms" min="0">
        </div>
        <div class="form-group">
            <label for="square_feet">Square Feet</label>
            <input type="number" id="square_feet" name="square_feet" min="0">
        </div>
        <div class="form-group">
            <label for="photos">Property photos</label>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg, image/png" multiple>
            <small>Up to 8 JPG or PNG photos, 5 MB each. The first photo is the cover.</small>
        </div>
        
        <button type="submit" class="btn">Add Listing</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>
