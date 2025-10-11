<?php include 'header.php'; ?>

<div class="container">
    <h2>Search Properties</h2>

    <div class="form-container" style="max-width: none; margin-bottom: 20px;">
        <form action="search.php" method="GET">
            <div class="advanced-search-grid">
                <div class="form-group"><label for="listing_type">Offering</label><select id="listing_type" name="listing_type"><option value="">Sale or rent</option><option value="Sale" <?php if (($_GET['listing_type'] ?? '') === 'Sale') echo 'selected'; ?>>For sale</option><option value="Rent" <?php if (($_GET['listing_type'] ?? '') === 'Rent') echo 'selected'; ?>>For rent</option></select></div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" placeholder="e.g., Colombo" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="property_type">Property Type</label>
                    <select id="property_type" name="property_type">
                        <option value="">Any Type</option>
                        <?php $types = ['House', 'Apartment', 'Land', 'Commercial']; ?>
                        <?php foreach ($types as $type): ?>
                            <option value="<?php echo $type; ?>" <?php if (($_GET['property_type'] ?? '') == $type) echo 'selected'; ?>>
                                <?php echo $type; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="bedrooms">Min Bedrooms</label>
                    <input type="number" name="bedrooms" id="bedrooms" min="0" placeholder="e.g., 3" value="<?php echo htmlspecialchars($_GET['bedrooms'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="min_price">Min Price (LKR)</label>
                    <input type="number" name="min_price" id="min_price" placeholder="e.g., 5000000" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="max_price">Max Price (LKR)</label>
                    <input type="number" name="max_price" id="max_price" placeholder="e.g., 10000000" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                </div>
            </div>
            <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Search</button>
        </form>
    </div>

    <?php if (isset($_SESSION['user_id']) && !empty($_GET)): ?>
    <div class="form-container" style="max-width: none; background-color: var(--light-color); margin-bottom: 40px;">
        <form action="backend/search_handler.php" method="POST">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="location" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>">
            <input type="hidden" name="min_price" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
            <input type="hidden" name="max_price" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
            <input type="hidden" name="property_type" value="<?php echo htmlspecialchars($_GET['property_type'] ?? ''); ?>">
            <input type="hidden" name="listing_type" value="<?php echo htmlspecialchars($_GET['listing_type'] ?? ''); ?>">
            <input type="hidden" name="bedrooms" value="<?php echo htmlspecialchars($_GET['bedrooms'] ?? ''); ?>">
            <div class="form-group">
                <label for="filter_name">Save this search</label>
                <div style="display:flex; gap: 10px;">
                     <input type="text" name="filter_name" id="filter_name" placeholder="e.g., 3 Bedroom Houses" required>
                     <button type="submit" class="btn">Save Filter</button>
                </div>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <h3>Search Results</h3>
    <div class="listings-grid">
        <?php
        $sql = "SELECT p.*, COALESCE(NULLIF(p.image_filename, ''), (SELECT filename FROM property_photos WHERE property_id = p.id ORDER BY id LIMIT 1)) AS cover_image FROM properties p WHERE 1=1";
        $params = [];
        $types = '';
        if (!empty($_GET['location'])) { $sql .= " AND (address LIKE ? OR city LIKE ? OR district LIKE ?)"; $types .= 'sss'; $location = '%' . $_GET['location'] . '%'; array_push($params, $location, $location, $location); }
        if (in_array($_GET['listing_type'] ?? '', ['Sale', 'Rent'], true)) { $sql .= " AND listing_type = ?"; $types .= 's'; $params[] = $_GET['listing_type']; }
        if (!empty($_GET['property_type'])) { $sql .= " AND property_type = ?"; $types .= 's'; $params[] = $_GET['property_type']; }
        if (!empty($_GET['bedrooms'])) { $sql .= " AND bedrooms >= ?"; $types .= 'i'; $params[] = $_GET['bedrooms']; }
        if (!empty($_GET['min_price'])) { $sql .= " AND price >= ?"; $types .= 'd'; $params[] = $_GET['min_price']; }
        if (!empty($_GET['max_price'])) { $sql .= " AND price <= ?"; $types .= 'd'; $params[] = $_GET['max_price']; }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        if (!empty($params)) { $stmt->bind_param($types, ...$params); }
        $stmt->execute();
        $result = $stmt->get_result();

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
                echo '            </div>';
                echo '            <p class="address">' . $address . '</p>';
                echo '        </div>';
                echo '    </div>';
                echo '</a>';
            }
        } else {
            echo "<p>No properties found matching your criteria.</p>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
