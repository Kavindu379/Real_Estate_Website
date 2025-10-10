<?php 
require_once 'db_config.php'; 
require_once 'backend/helpers.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OnlineProperty.lk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">OnlineProperty.lk</a>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="listings.php">Listings</a></li>
            <li><a href="search.php">Search</a></li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if (is_admin()): ?>
                    <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                <?php else: ?>
                    <li><a href="add_listing.php">Add Listing</a></li>
                <?php endif; ?>

                <li><a href="profile.php">Profile</a></li>
                <li><a href="backend/auth_handler.php?action=logout">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>

        </ul>
    </nav>
</header>
<main class="container">