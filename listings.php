<?php include 'header.php'; ?>

<div class="container">
    <h2>All Property Listings</h2>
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
                $image_filename = htmlspecialchars($row['cover_image'] ?? '');
                $image_url = !empty($image_filename) ? 'uploads/' . $image_filename : 'images/property-placeholder.svg';

                echo '<a href="property_details.php?id=' . $prop_id . '" class="listing-card-link">';
                echo '    <div class="listing-card">';
                echo '        <img src="' . $image_url . '" alt="' . $title . '" class="listing-image">';
                echo '        <div class="listing-card-content">';
                echo '            <span class="listing-badge">For ' . htmlspecialchars(strtolower($row['listing_type'])) . '</span>';
                echo '            <h3>' . $title . '</h3>';
                echo '            <p class="price">LKR ' . $price . ($row['listing_type'] === 'Rent' ? ' / month' : '') . '</p>';
                
                echo '            <div class="property-details">';
                if (!empty($row['bedrooms'])) echo '<span class="detail-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M20.995 10.251c.32.06.601.24.782.521s.252.611.191.931l-1.33 6.65c-.14.7-.741 1.149-1.442 1.149H4.804c-.701 0-1.302-.449-1.442-1.149l-1.33-6.65c-.06-.32.01-.65.191-.931s.462-.461.782-.521L3 10V4h18v6l-.005.251zM5 12h14v5H5v-5zm14-7H5v3h14V5z"/></svg> ' . $row['bedrooms'] . ' Beds</span>';
                if (!empty($row['bathrooms'])) echo '<span class="detail-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M12 2a4 4 0 0 1 4 4v1H8V6a4 4 0 0 1 4-4zm6 5H6v13.5a1.5 1.5 0 0 0 1.5 1.5h9a1.5 1.5 0 0 0 1.5-1.5V7zm-8 4v4h2v-4h-2z"/></svg> ' . $row['bathrooms'] . ' Baths</span>';
                if (!empty($row['square_feet'])) echo '<span class="detail-item"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M20 6h-3V4a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v2H4a1 1 0 0 0-1 1v13a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1zM9 5h6v1H9V5zm10 15H5V8h14v12z"/></svg> ' . $row['square_feet'] . ' sq.ft</span>';
                echo '            </div>';

                echo '            <p class="address">' . $address . '</p>';
                echo '        </div>';
                echo '    </div>';
                echo '</a>';
            }
        } else {
            echo "<p>No properties have been listed yet.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
