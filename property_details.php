<?php 
include 'header.php'; 

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container'><p>Invalid property ID.</p></div>";
    include 'footer.php';
    exit();
}
$property_id = (int)$_GET['id'];

$stmt = $conn->prepare(
    "SELECT p.*, u.name AS seller_name 
     FROM properties p 
     LEFT JOIN users u ON p.user_id = u.id 
     WHERE p.id = ?"
);
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='container'><p>Property not found.</p></div>";
    include 'footer.php';
    exit();
}
$property = $result->fetch_assoc();
$photo_stmt = $conn->prepare('SELECT filename FROM property_photos WHERE property_id = ? ORDER BY id');
$photo_stmt->bind_param('i', $property_id); $photo_stmt->execute();
$photos = array_column($photo_stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'filename');
if (!empty($property['image_filename'])) array_unshift($photos, $property['image_filename']);

$title = htmlspecialchars($property['title']);
$address = htmlspecialchars($property['address']);
$price = number_format($property['price'], 2);
$description = nl2br(htmlspecialchars($property['description']));
$seller_name = !empty($property['seller_name']) ? htmlspecialchars($property['seller_name']) : 'Admin';
?>

<div class="container detail-page-layout">
    <div class="detail-main-content">
        <?php if (is_admin() || (isset($_SESSION['user_id']) && (int)$property['user_id'] === (int)$_SESSION['user_id'])): ?>
            <div class="admin-actions">
                <strong>Manage listing:</strong>
                <a href="edit_listing.php?id=<?php echo $property_id; ?>" class="btn btn-secondary btn-small">Edit</a>
                <form action="backend/property_handler.php" method="POST" onsubmit="return confirm('Are you sure?');" style="display: inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo $property_id; ?>">
                    <button type="submit" class="btn btn-danger btn-small">Delete</button>
                </form>
            </div>
        <?php endif; ?>

        <div class="property-image-gallery">
            <?php if ($photos): ?>
                <?php foreach ($photos as $index => $filename): ?>
                    <img src="uploads/<?php echo htmlspecialchars($filename); ?>" alt="<?php echo $title; ?> — photo <?php echo $index + 1; ?>" loading="<?php echo $index ? 'lazy' : 'eager'; ?>">
                <?php endforeach; ?>
            <?php else: ?><img src="images/property-placeholder.svg" alt="No property photo available"><?php endif; ?>
        </div>

        <span class="listing-badge">For <?php echo htmlspecialchars(strtolower($property['listing_type'])); ?></span>
        <h1><?php echo $title; ?></h1>
        <p class="address"><?php echo $address; ?></p>
        <?php if ($property['city'] !== '' || $property['district'] !== ''): ?><p><?php echo htmlspecialchars(implode(', ', array_filter([$property['city'], $property['district']]))); ?></p><?php endif; ?>
        
        <div class="spec-grid">
            <?php if (!empty($property['property_type'])): ?>
                <div class="spec-item detail-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                    <div><strong>Type:</strong><br><?php echo htmlspecialchars($property['property_type']); ?></div>
                </div>
            <?php endif; ?>
            <?php if (!empty($property['bedrooms'])): ?>
                <div class="spec-item detail-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20.995 10.251c.32.06.601.24.782.521s.252.611.191.931l-1.33 6.65c-.14.7-.741 1.149-1.442 1.149H4.804c-.701 0-1.302-.449-1.442-1.149l-1.33-6.65c-.06-.32.01-.65.191-.931s.462-.461.782-.521L3 10V4h18v6l-.005.251zM5 12h14v5H5v-5zm14-7H5v3h14V5z"/></svg>
                    <div><strong>Bedrooms:</strong><br><?php echo $property['bedrooms']; ?></div>
                </div>
            <?php endif; ?>
            <?php if (!empty($property['bathrooms'])): ?>
                <div class="spec-item detail-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 2a4 4 0 0 1 4 4v1H8V6a4 4 0 0 1 4-4zm6 5H6v13.5a1.5 1.5 0 0 0 1.5 1.5h9a1.5 1.5 0 0 0 1.5-1.5V7zm-8 4v4h2v-4h-2z"/></svg>
                    <div><strong>Bathrooms:</strong><br><?php echo $property['bathrooms']; ?></div>
                </div>
            <?php endif; ?>
            <?php if (!empty($property['square_feet'])): ?>
                <div class="spec-item detail-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 6h-3V4a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v2H4a1 1 0 0 0-1 1v13a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1zM9 5h6v1H9V5zm10 15H5V8h14v12z"/></svg>
                    <div><strong>Area:</strong><br><?php echo $property['square_feet']; ?> sq.ft</div>
                </div>
            <?php endif; ?>
        </div>
        
        <h3>Description</h3>
        <p><?php echo $description; ?></p>
        <?php if (!empty($property['features'])): ?><h3>Property features</h3><p><?php echo nl2br(htmlspecialchars($property['features'])); ?></p><?php endif; ?>
    </div>

    <div class="detail-sidebar">
        <div class="contact-seller-box">
            <p class="price-sidebar">LKR <?php echo $price; ?><?php if ($property['listing_type'] === 'Rent') echo ' / month'; ?></p>
            <h4>Contact Seller</h4>
            <p><strong>Listed by:</strong> <?php echo $seller_name; ?></p>
            
            <p>Contact information is not available for this listing.</p>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>
