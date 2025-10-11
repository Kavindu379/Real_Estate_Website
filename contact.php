<?php include 'header.php'; ?>
<div class="container static-page">
    <h1>Contact</h1>
    <p><?php echo nl2br(htmlspecialchars(get_site_content('contact_info', $conn))); ?></p>
    <p>Contact details can be updated by a site administrator.</p>
</div>
<?php include 'footer.php'; ?>
