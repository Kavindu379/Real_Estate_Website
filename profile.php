<?php 
include 'header.php'; 

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = htmlspecialchars($_SESSION['user_name']);
?>

<h2>Welcome, <?php echo $user_name; ?>!</h2>

<p>This is your personal profile page. You can manage your account and property listings from here.</p>

<hr style="margin: 30px 0;">

<h3>My Saved Searches</h3>

<ul class="saved-filters-list">
    <?php
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM search_filters WHERE user_id = ? ORDER BY id DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($filter = $result->fetch_assoc()) {
            $search_params = http_build_query([
                'location' => $filter['location'],
                'min_price' => $filter['min_price'],
                'max_price' => $filter['max_price']
                , 'property_type' => $filter['property_type'], 'bedrooms' => $filter['bedrooms'], 'listing_type' => $filter['listing_type']
            ]);
            $search_url = 'search.php?' . $search_params;
            
            echo '<li>';
            echo '    <span class="filter-name">' . htmlspecialchars($filter['filter_name']) . '</span>';
            echo '    <div class="filter-actions">';
            echo '        <a href="' . $search_url . '" class="btn btn-secondary">Apply</a>';
            echo '        <form action="backend/search_handler.php" method="post" onsubmit="return confirm(\'Delete this saved search?\');"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' . (int)$filter['id'] . '"><button class="btn btn-danger" type="submit">Delete</button></form>';
            echo '    </div>';
            echo '</li>';
        }
    } else {
        echo "<p>You have not saved any search filters yet.</p>";
    }
    ?>
</ul>

<h3>My listings</h3>
<?php
$stmt = $conn->prepare('SELECT id, title FROM properties WHERE user_id = ? ORDER BY created_at DESC');
$stmt->bind_param('i', $user_id); $stmt->execute(); $listings = $stmt->get_result();
if (!$listings->num_rows) echo '<p>You have not added a property yet. <a href="add_listing.php">Add a listing</a>.</p>';
while ($listing = $listings->fetch_assoc()) {
    echo '<p><a href="property_details.php?id=' . (int)$listing['id'] . '">' . htmlspecialchars($listing['title']) . '</a> · <a href="edit_listing.php?id=' . (int)$listing['id'] . '">Edit</a></p>';
}
?>

<?php include 'footer.php'; ?>
