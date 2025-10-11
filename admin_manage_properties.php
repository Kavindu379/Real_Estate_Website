<?php 
include 'header.php'; 
require_once 'backend/helpers.php';

if (!is_admin()) {
    echo "<div class='container'><h1>Access Denied</h1><p>You do not have permission to view this page.</p></div>";
    include 'footer.php';
    exit();
}
?>

<div class="container">
    <h2>Manage All Properties</h2>
    <div class="listings-grid">
        <?php
        $sql = "SELECT p.*, COALESCE(NULLIF(p.image_filename, ''), (SELECT filename FROM property_photos WHERE property_id = p.id ORDER BY id LIMIT 1)) AS cover_image FROM properties p ORDER BY p.created_at DESC, p.id DESC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $prop_id = $row['id'];
                $title = htmlspecialchars($row['title']);
                $address = htmlspecialchars($row['address']);
                $price = number_format($row['price'], 2);
                $image_url = !empty($row['cover_image']) ? 'uploads/' . htmlspecialchars($row['cover_image']) : 'images/property-placeholder.svg';

                echo '<div class="listing-card">';
                echo '    <a href="property_details.php?id=' . $prop_id . '" class="listing-card-link-img">';
                echo '        <img src="' . $image_url . '" alt="' . $title . '" class="listing-image">';
                echo '    </a>';
                echo '    <div class="listing-card-content">';
                echo '        <h3><a href="property_details.php?id=' . $prop_id . '" class="listing-card-link">' . $title . '</a></h3>';
                echo '        <p class="price">LKR ' . $price . '</p>';
                echo '        <p class="address">' . $address . '</p>';
                echo '        <div class="listing-card-actions">';
                echo '            <a href="edit_listing.php?id=' . $prop_id . '" class="btn btn-secondary">Edit</a>';
                echo '            <form action="backend/property_handler.php" method="POST" onsubmit="return confirm(\'Are you sure?\');">';
                echo '                <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' . $prop_id . '">';
                echo '                <button type="submit" class="btn btn-danger">Delete</button>';
                echo '            </form>';
                echo '        </div>';
                echo '    </div>';
                echo '</div>';
            }
        } else {
            echo "<p>No properties found.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
