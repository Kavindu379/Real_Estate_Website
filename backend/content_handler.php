<?php
require_once '../db_config.php';
require_once 'helpers.php';
verify_post();

if (!is_admin()) {
    http_response_code(403);
    die("Access denied. Please log in.");
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'update_content':
        if (isset($_POST['content']) && is_array($_POST['content'])) {
            $stmt = $conn->prepare("UPDATE site_content SET content = ? WHERE id = ?");

            foreach ($_POST['content'] as $id => $text) {
                $sanitized_id = (int)$id; 
                $stmt->bind_param("si", $text, $sanitized_id);
                $stmt->execute();
            }
            $stmt->close();
        }
        header('Location: ../index.php?status=content_updated');
        exit();
        break;
}

$conn->close();
?>
