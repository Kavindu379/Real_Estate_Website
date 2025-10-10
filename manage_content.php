<?php 
include 'header.php'; 
require_once 'backend/helpers.php'; 


if (!is_admin()) {
    echo "<h1>Access Denied</h1><p>You do not have permission to view this page.</p>";
    include 'footer.php';
    exit();
}

$result = $conn->query("SELECT * FROM site_content");
?>

<div class="form-container">
    <h2>Manage Homepage Content</h2>
    <form action="backend/content_handler.php" method="POST">
        <input type="hidden" name="action" value="update_content">

        <?php while($content = $result->fetch_assoc()): ?>
        <div class="form-group">
            <label for="content_<?php echo $content['id']; ?>">
                <?php echo ucwords(str_replace('_', ' ', htmlspecialchars($content['section']))); ?>
            </label>
            <textarea id="content_<?php echo $content['id']; ?>" name="content[<?php echo $content['id']; ?>]" rows="4"><?php echo htmlspecialchars($content['content']); ?></textarea>
        </div>
        <?php endwhile; ?>

        <button type="submit" class="btn">Save Content</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>