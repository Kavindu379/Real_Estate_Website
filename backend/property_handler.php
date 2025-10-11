<?php
require_once '../db_config.php';
require_once 'helpers.php';
if (!isset($_SESSION['user_id'])) { http_response_code(403); exit('Please log in.'); }
verify_post();

$action = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);
$existing = null;
if (in_array($action, ['update', 'delete'], true)) {
    $stmt = $conn->prepare('SELECT * FROM properties WHERE id = ?');
    $stmt->bind_param('i', $id); $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    if (!$existing || (!is_admin() && (int)$existing['user_id'] !== (int)$_SESSION['user_id'])) {
        http_response_code(403); exit('Access denied.');
    }
}
if (!in_array($action, ['add', 'update', 'delete'], true)) { http_response_code(400); exit('Invalid action.'); }

// Only gallery files created by this application are removed from disk.
function remove_gallery_file($filename) {
    if (preg_match('/^[a-f0-9]{32}\.(jpg|jpeg|png)$/', $filename)) {
        $path = __DIR__ . '/../uploads/' . $filename;
        if (is_file($path)) unlink($path);
    }
}

if ($action === 'delete') {
    $stmt = $conn->prepare('SELECT filename FROM property_photos WHERE property_id = ?');
    $stmt->bind_param('i', $id); $stmt->execute();
    $photos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt = $conn->prepare('DELETE FROM properties WHERE id = ?');
    $stmt->bind_param('i', $id); $stmt->execute();
    foreach ($photos as $photo) remove_gallery_file($photo['filename']);
    header('Location: ../listings.php'); exit;
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$address = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$district = trim($_POST['district'] ?? '');
$features = trim($_POST['features'] ?? '');
$price = $_POST['price'] ?? '';
$property_type = $_POST['property_type'] ?? '';
$listing_type = $_POST['listing_type'] ?? 'Sale';
if ($title === '' || strlen($title) > 255 || $description === '' || $address === '' || strlen($address) > 255 ||
    strlen($city) > 100 || strlen($district) > 100 || strlen($features) > 10000 ||
    !is_numeric($price) || (float)$price < 0 || (float)$price > 99999999.99 ||
    !in_array($property_type, ['House', 'Apartment', 'Land', 'Commercial'], true) ||
    !in_array($listing_type, ['Sale', 'Rent'], true)) {
    http_response_code(400); exit('Please provide valid property details.');
}
foreach (['bedrooms', 'bathrooms', 'square_feet'] as $field) {
    $value = ($_POST[$field] ?? '') === '' ? 0 : filter_var($_POST[$field], FILTER_VALIDATE_INT);
    if ($value === false || $value < 0 || $value > 10000000) { http_response_code(400); exit('Please provide valid property details.'); }
    $$field = $value;
}

$delete_ids = array_unique(array_map('intval', (array)($_POST['remove_photos'] ?? [])));
$remove_cover = $existing && ($_POST['remove_cover'] ?? '') === '1';
$old_photos = [];
if ($existing) {
    $stmt = $conn->prepare('SELECT id, filename FROM property_photos WHERE property_id = ? ORDER BY id');
    $stmt->bind_param('i', $id); $stmt->execute();
    $old_photos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
$removing = array_values(array_filter($old_photos, fn($photo) => in_array((int)$photo['id'], $delete_ids, true)));
$uploads = [];
if (isset($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
    foreach ($_FILES['photos']['name'] as $i => $name) {
        $error = $_FILES['photos']['error'][$i];
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        $uploads[] = ['name' => $name, 'tmp_name' => $_FILES['photos']['tmp_name'][$i], 'size' => $_FILES['photos']['size'][$i], 'error' => $error];
    }
}
if (count($old_photos) - count($removing) + count($uploads) + (!empty($existing['image_filename']) && !$remove_cover ? 1 : 0) > 8) {
    http_response_code(400); exit('A listing can have at most 8 photos.');
}
foreach ($uploads as $file) {
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5 * 1024 * 1024 ||
        !in_array($extension, ['jpg', 'jpeg', 'png'], true) ||
        !in_array(mime_content_type($file['tmp_name']), ['image/jpeg', 'image/png'], true) ||
        !getimagesize($file['tmp_name'])) {
        http_response_code(400); exit('Each photo must be a valid JPG or PNG under 5 MB.');
    }
}

$new_files = [];
try {
    foreach ($uploads as $file) {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $filename)) throw new RuntimeException('Upload failed');
        $new_files[] = $filename;
    }
    $conn->begin_transaction();
    if ($action === 'add') {
        $user_id = (int)$_SESSION['user_id'];
        $stmt = $conn->prepare('INSERT INTO properties (user_id,title,description,price,address,bedrooms,bathrooms,square_feet,property_type,listing_type,city,district,features) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->bind_param('issdsiiisssss', $user_id,$title,$description,$price,$address,$bedrooms,$bathrooms,$square_feet,$property_type,$listing_type,$city,$district,$features);
        $stmt->execute(); $id = $conn->insert_id;
    } else {
        $stmt = $conn->prepare('UPDATE properties SET title=?,description=?,price=?,address=?,bedrooms=?,bathrooms=?,square_feet=?,property_type=?,listing_type=?,city=?,district=?,features=? WHERE id=?');
        $stmt->bind_param('ssdsiiisssssi', $title,$description,$price,$address,$bedrooms,$bathrooms,$square_feet,$property_type,$listing_type,$city,$district,$features,$id);
        $stmt->execute();
        if ($remove_cover) {
            $stmt = $conn->prepare('UPDATE properties SET image_filename = NULL WHERE id = ?');
            $stmt->bind_param('i', $id); $stmt->execute();
        }
    }
    $stmt = $conn->prepare('INSERT INTO property_photos (property_id, filename) VALUES (?, ?)');
    foreach ($new_files as $filename) { $stmt->bind_param('is', $id, $filename); $stmt->execute(); }
    $stmt = $conn->prepare('DELETE FROM property_photos WHERE id = ? AND property_id = ?');
    foreach ($removing as $photo) { $photo_id = (int)$photo['id']; $stmt->bind_param('ii', $photo_id, $id); $stmt->execute(); }
    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    foreach ($new_files as $filename) remove_gallery_file($filename);
    http_response_code(500); exit('Could not save the listing. Please try again.');
}
foreach ($removing as $photo) remove_gallery_file($photo['filename']);
header('Location: ../property_details.php?id=' . $id); exit;
