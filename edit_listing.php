<?php 
include 'header.php'; 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$property_id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();
if (!$property) {
    header('Location: listings.php');
    exit();
}
if (!is_admin() && (int)$property['user_id'] !== (int)$_SESSION['user_id']) {
    http_response_code(403); echo '<p>Access denied.</p>'; include 'footer.php'; exit();
}
$stmt = $conn->prepare('SELECT id, filename FROM property_photos WHERE property_id = ? ORDER BY id');
$stmt->bind_param('i', $property_id); $stmt->execute(); $photos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="form-container">
    <h2>Edit Property Listing</h2>
    <form action="backend/property_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $property['id']; ?>">
        <div class="form-group"><label for="listing_type">Offering</label><select id="listing_type" name="listing_type"><option value="Sale" <?php if ($property['listing_type'] === 'Sale') echo 'selected'; ?>>For sale</option><option value="Rent" <?php if ($property['listing_type'] === 'Rent') echo 'selected'; ?>>For rent (monthly)</option></select></div>
        
        <div class="form-group">
            <label for="property_type">Property Type</label>
            <select id="property_type" name="property_type" required>
                <?php $types = ['House', 'Apartment', 'Land', 'Commercial']; ?>
                <?php foreach ($types as $type): ?>
                    <option value="<?php echo $type; ?>" <?php if ($property['property_type'] == $type) echo 'selected'; ?>>
                        <?php echo $type; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Property Title</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($property['title']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="6" required><?php echo htmlspecialchars($property['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price (LKR)</label>
            <input type="number" id="price" name="price" min="0" max="99999999.99" step="0.01" value="<?php echo $property['price']; ?>" required>
        </div>
        <div class="form-group"><label for="city">City or town</label><input type="text" id="city" name="city" maxlength="100" value="<?php echo htmlspecialchars($property['city']); ?>"></div>
        <div class="form-group"><label for="district">District</label><input type="text" id="district" name="district" maxlength="100" value="<?php echo htmlspecialchars($property['district']); ?>"></div>
        <div class="form-group"><label for="features">Property features</label><textarea id="features" name="features" rows="4" maxlength="10000"><?php echo htmlspecialchars($property['features'] ?? ''); ?></textarea></div>
        <div class="form-group">
            <label for="address">Address / Location</label>
            <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($property['address']); ?>" required>
        </div>
        <div class="form-group">
            <label for="bedrooms">Bedrooms</label>
            <input type="number" id="bedrooms" name="bedrooms" min="0" value="<?php echo $property['bedrooms']; ?>">
        </div>
        <div class="form-group">
            <label for="bathrooms">Bathrooms</label>
            <input type="number" id="bathrooms" name="bathrooms" min="0" value="<?php echo $property['bathrooms']; ?>">
        </div>
        <div class="form-group">
            <label for="square_feet">Square Feet</label>
            <input type="number" id="square_feet" name="square_feet" min="0" value="<?php echo $property['square_feet']; ?>">
        </div>
        <div class="form-group">
            <label>Current Image</label>
            <div>
                <?php if(!empty($property['image_filename'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($property['image_filename']); ?>" alt="Current Property Image" width="150">
                    <label><input type="checkbox" name="remove_cover" value="1"> Remove original cover photo</label>
                <?php else: ?>
                    <p>No image currently uploaded.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label>Additional photos</label>
            <div class="photo-edit-grid">
            <?php foreach ($photos as $photo): ?>
                <label class="photo-edit-item"><img src="uploads/<?php echo htmlspecialchars($photo['filename']); ?>" alt="Property photo"><span><input type="checkbox" name="remove_photos[]" value="<?php echo (int)$photo['id']; ?>"> Remove photo</span></label>
            <?php endforeach; ?>
            </div>
            <label for="photos">Add photos</label>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg, image/png" multiple>
            <small>Up to 8 photos total, including the original cover. JPG or PNG, 5 MB each.</small>
        </div>
        
        <button type="submit" class="btn">Update Listing</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>
