<?php 
include 'header.php'; 
require_once 'backend/helpers.php';
?>

<div class="container static-page">
    <h1>About Us</h1>
    <p>
        <?php 
            
            echo nl2br(htmlspecialchars(get_site_content('about_us_content', $conn))); 
        ?>
    </p>
</div>

<?php 
include 'footer.php'; 
?>