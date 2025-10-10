<?php 
include 'header.php'; 
require_once 'backend/helpers.php';
?>

<div class="container static-page">
    <h1>Contact Us</h1>
    
    <div class="contact-info">
        <h3>Our Office</h3>
        <p>
            <?php echo nl2br(htmlspecialchars(get_site_content('contact_info', $conn))); ?>
        </p>
    </div>
    
    <div class="form-container">
        <h3>Send us a Message</h3>
        <form action="#" method="POST">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Your Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="6" required></textarea>
            </div>
            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
</div>

<?php 
include 'footer.php'; 
?>