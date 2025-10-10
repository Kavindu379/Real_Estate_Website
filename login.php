<?php 
include 'header.php'; 
?>

<div class="form-container">
    <h2>Login to Your Account</h2>

    <?php
        if (isset($_GET['status']) && $_GET['status'] == 'registered') {
            echo '<p class="message success">Registration successful! Please log in.</p>';
        }
        if (isset($_GET['error'])) {
            echo '<p class="message error">Invalid email or password.</p>';
        }
    ?>

    <form action="backend/auth_handler.php" method="POST">
        <input type="hidden" name="action" value="login">
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>