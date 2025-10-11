<?php 
include 'header.php'; 
require_once 'backend/helpers.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <h1><?php echo htmlspecialchars(get_site_content('homepage_title', $conn)); ?></h1>
        <p><?php echo htmlspecialchars(get_site_content('homepage_subtitle', $conn)); ?></p>
        <div class="hero-search-form">
            <form action="search.php" method="GET">
                <input type="text" name="location" placeholder="Enter a city or address...">
                <button type="submit" class="btn">Search</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <h3>Recently Added Properties</h3>
    <div class="listings-grid">
        <?php
        $result = $conn->query("SELECT p.*, COALESCE(NULLIF(p.image_filename, ''), (SELECT filename FROM property_photos WHERE property_id = p.id ORDER BY id LIMIT 1)) AS cover_image FROM properties p ORDER BY p.created_at DESC, p.id DESC LIMIT 3");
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
            echo "<p>No recent properties found.</p>";
        }
        ?>
    </div>
</div>

<div class="container">
    <h3>Browse by Property Type</h3>
    <div class="category-grid">
        <a href="search.php?property_type=House" class="category-card">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            </div>
            <h4>Houses</h4>
        </a>
        <a href="search.php?property_type=Apartment" class="category-card">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M10 2v2h4V2h6v20h-6v-2h-4v2H4V2h6zm-4 4v2h2V6H6zm0 4v2h2v-2H6zm0 4v2h2v-2H6zm0 4v2h2v-2H6zm12 0v-2h-2v2h2zm0-4v-2h-2v2h2zm0-4v-2h-2v2h2zm0-4v-2h-2v2h2z"/></svg>
            </div>
            <h4>Apartments</h4>
        </a>
        <a href="search.php?property_type=Land" class="category-card">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M14 11c0 1.66-1.34 3-3 3s-3-1.34-3-3 1.34-3 3-3 3 1.34 3 3zm7.25-2H20v-2h-2.25L15 2H9L6.25 7H4v2h2.25L9 14h6l2.75-5H20v-2h1.25zM11 9c-.55 0-1 .45-1 1s.45 1 1 1 1-.45 1-1-.45-1-1-1zm12 5.75L20 22h-2.25l-2.75-5H9l-2.75 5H4l-2.75-5.25H0v-2h1.25L4 12h16l2.75 4.75H24v2h-1.25z"/></svg>
            </div>
            <h4>Land</h4>
        </a>
        <a href="search.php?property_type=Commercial" class="category-card">
            <div class="icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 7V3H2v18h20V7H12zM6 19H4v-2h2v2zm0-4H4v-2h2v2zm0-4H4V9h2v2zm0-4H4V5h2v2zm4 12H8v-2h2v2zm0-4H8v-2h2v2zm0-4H8V9h2v2zm0-4H8V5h2v2zm10 12h-8v-2h2v-2h-2v-2h2v-2h-2V9h8v10zm-2-8h-2v2h2v-2zm0 4h-2v2h2v-2z"/></svg>
            </div>
            <h4>Commercial</h4>
        </a>
    </div>
</div>

<div class="cta-section">
    <div class="container">
        <h2>Have a Property to Sell or Rent?</h2>
        <p>Join thousands of sellers and landlords on the best property platform in Sri Lanka.</p>
        <a href="add_listing.php" class="btn">List Your Property Now</a>
    </div>
</div>

<?php 
include 'footer.php'; 
?>
