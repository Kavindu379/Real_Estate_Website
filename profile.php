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
            ]);
            $search_url = 'search.php?' . $search_params;
            
            echo '<li>';
            echo '    <span class="filter-name">' . htmlspecialchars($filter['filter_name']) . '</span>';
            echo '    <div class="filter-actions">';
            echo '        <a href="' . $search_url . '" class="btn btn-secondary">Apply</a>';
            echo '        <a href="backend/search_handler.php?action=delete&id=' . $filter['id'] . '" class="btn btn-danger" onclick="return confirm(\'Are you sure you want to delete this filter?\');">Delete</a>';
            echo '    </div>';
            echo '</li>';
        }
    } else {
        echo "<p>You have not saved any search filters yet.</p>";
    }
    ?>
</ul>

<?php include 'footer.php'; ?>