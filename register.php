<?php 
include 'header.php'; 
?>

<div class="form-container">
    <h2>Create an Account</h2>
    <form action="backend/auth_handler.php" method="POST">
        <input type="hidden" name="action" value="register">
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Register</button>
    </form>
</div>

<?php 
include 'footer.php'; 
?>