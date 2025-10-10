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
    <h2>Manage All Users</h2>
    
    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'updated') {
        echo '<p class="message success">User role updated successfully!</p>';
    }
    if (isset($_GET['status']) && $_GET['status'] == 'deleted') {
        echo '<p class="message success">User deleted successfully!</p>';
    }
    ?>

    <table class="admin-table">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT id, name, email, role FROM users ORDER BY id");
            while ($user = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?php echo $user['id']; ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <form action="backend/auth_handler.php" method="POST" class="role-form">
                        <input type="hidden" name="action" value="admin_update_role">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <select name="role" onchange="this.form.submit()">
                            <option value="user" <?php if ($user['role'] == 'user') echo 'selected'; ?>>User</option>
                            <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                        </select>
                    </form>
                </td>
                <td>
                    <?php if ($_SESSION['user_id'] != $user['id']): ?>
                    <form action="backend/auth_handler.php" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                        <input type="hidden" name="action" value="admin_delete_user">
                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        <button type="submit" class="btn btn-danger btn-small">Delete</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php 
include 'footer.php'; 
?>