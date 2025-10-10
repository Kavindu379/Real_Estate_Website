<?php
require_once '../db_config.php';
if (!isset($_SESSION['user_id'])) { die("Access denied."); }
require_once 'helpers.php';

function handleImageUpload($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) return [ 'success' => false, 'message' => 'File upload error.' ];
    $target_dir = "../uploads/";
    $allowed_types = ['jpg', 'jpeg', 'png'];
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_extension, $allowed_types)) return [ 'success' => false, 'message' => 'Only JPG, JPEG, & PNG files are allowed.' ];
    $unique_filename = uniqid('prop_', true) . '.' . $file_extension;
    $target_file = $target_dir . $unique_filename;
    if (move_uploaded_file($file['tmp_name'], $target_file)) return [ 'success' => true, 'filename' => $unique_filename ];
    return [ 'success' => false, 'message' => 'Sorry, there was an error uploading your file.' ];
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $user_id = $_SESSION['user_id']; 
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $address = $_POST['address'];
        $bedrooms = $_POST['bedrooms'];
        $bathrooms = $_POST['bathrooms'];
        $square_feet = $_POST['square_feet'];
        $property_type = $_POST['property_type'];
        $image_filename = null;

        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $upload_result = handleImageUpload($_FILES['image']);
            if ($upload_result['success']) $image_filename = $upload_result['filename'];
            else die("Image upload failed: " . $upload_result['message']);
        }

        $stmt = $conn->prepare("INSERT INTO properties (user_id, title, description, price, address, image_filename, bedrooms, bathrooms, square_feet, property_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issdssiiis", $user_id, $title, $description, $price, $address, $image_filename, $bedrooms, $bathrooms, $square_feet, $property_type);

        if ($stmt->execute()) { header('Location: ../listings.php'); exit(); }
        else { echo "Error adding property: " . $stmt->error; }
        $stmt->close();
        break;

    case 'update':
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $address = $_POST['address'];
        $bedrooms = $_POST['bedrooms'];
        $bathrooms = $_POST['bathrooms'];
        $square_feet = $_POST['square_feet'];
        $property_type = $_POST['property_type'];
        $current_image = $_POST['current_image'];
        $new_image_filename = $current_image;

        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $upload_result = handleImageUpload($_FILES['image']);
            if ($upload_result['success']) {
                $new_image_filename = $upload_result['filename'];
                if (!empty($current_image) && file_exists('../uploads/' . $current_image)) {
                    unlink('../uploads/' . $current_image);
                }
            } else { die("New image upload failed: " . $upload_result['message']); }
        }

        $stmt = $conn->prepare("UPDATE properties SET title=?, description=?, price=?, address=?, image_filename=?, bedrooms=?, bathrooms=?, square_feet=?, property_type=? WHERE id=?");
        $stmt->bind_param("ssdssiiisi", $title, $description, $price, $address, $new_image_filename, $bedrooms, $bathrooms, $square_feet, $property_type, $id);

        if ($stmt->execute()) { header('Location: ../listings.php'); exit(); }
        else { echo "Error updating property: " . $stmt->error; }
        $stmt->close();
        break;

    case 'delete':
        $id = $_POST['id'];
        $stmt_select = $conn->prepare("SELECT image_filename FROM properties WHERE id = ?");
        $stmt_select->bind_param("i", $id); $stmt_select->execute();
        $result = $stmt_select->get_result();
        if ($row = $result->fetch_assoc()) {
            if (!empty($row['image_filename']) && file_exists('../uploads/' . $row['image_filename'])) {
                unlink('../uploads/' . $row['image_filename']);
            }
        }
        $stmt_select->close();

        $stmt_delete = $conn->prepare("DELETE FROM properties WHERE id = ?");
        $stmt_delete->bind_param("i", $id);
        if ($stmt_delete->execute()) { header('Location: ../listings.php'); exit(); }
        else { echo "Error deleting property: " . $stmt_delete->error; }
        $stmt_delete->close();
        break;
}
$conn->close();
?>