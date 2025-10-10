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
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>. From here you can manage the entire site.</p>

    <div class="dashboard-grid">
        <a href="admin_manage_properties.php" class="dashboard-card">
            <h3>Manage All Properties</h3>
            <p>View, edit, or delete any property listing on the site.</p>
        </a>
        <a href="manage_users.php" class="dashboard-card">
            <h3>Manage Users</h3>
            <p>View all users, change their roles, or delete accounts.</p>
        </a>
        <a href="manage_content.php" class="dashboard-card">
            <h3>Manage Site Content</h3>
            <p>Edit the text content on the homepage, about, and contact pages.</p>
        </a>
    </div>
</div>

<?php 
include 'footer.php'; 
?>