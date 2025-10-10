<?php
require_once '../db_config.php';


if (!isset($_SESSION['user_id'])) {
    die("Access denied. Please log in.");
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$user_id = $_SESSION['user_id'];

switch ($action) {
    case 'save': 
        $filter_name = $_POST['filter_name'];
        
        $location = !empty($_POST['location']) ? $_POST['location'] : NULL;
        $min_price = !empty($_POST['min_price']) ? $_POST['min_price'] : NULL;
        $max_price = !empty($_POST['max_price']) ? $_POST['max_price'] : NULL;

        $stmt = $conn->prepare("INSERT INTO search_filters (user_id, filter_name, location, min_price, max_price) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isddd", $user_id, $filter_name, $location, $min_price, $max_price);

        if ($stmt->execute()) {
            
            header('Location: ../profile.php?status=filter_saved');
            exit();
        } else {
            echo "Error saving filter: " . $stmt->error;
        }
        $stmt->close();
        break;

    case 'delete': 
        $filter_id = $_GET['id'];

        
        $stmt = $conn->prepare("DELETE FROM search_filters WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $filter_id, $user_id);

        if ($stmt->execute()) {
            header('Location: ../profile.php?status=filter_deleted');
            exit();
        } else {
            echo "Error deleting filter: " . $stmt->error;
        }
        $stmt->close();
        break;
}

$conn->close();
?>