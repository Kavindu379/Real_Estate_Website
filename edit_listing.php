<?php 
include 'header.php'; 
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$property_id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();
$property = $result->fetch_assoc();
if (!$property) {
    header('Location: listings.php');
    exit();
}
?>

<div class="form-container">
    <h2>Edit Property Listing</h2>
    <form action="backend/property_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $property['id']; ?>">
        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($property['image_filename']); ?>">
        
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
            <input type="number" id="price" name="price" step="0.01" value="<?php echo $property['price']; ?>" required>
        </div>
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
                <?php else: ?>
                    <p>No image currently uploaded.</p>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="image">Upload New Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/jpeg, image/png">
        </div>
        
        <button type="submit" class="btn">Update Listing</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>