<?php
require_once '../db_config.php';
require_once 'helpers.php'; 

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        
        if ($stmt->execute()) {
            header('Location: ../login.php?status=registered');
            exit(); 
        } else {
            echo "Error: Could not register the user. The email might already be in use.";
        }
        $stmt->close();
        break;

    case 'login':
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                
                if ($user['role'] === 'admin') {
                    header('Location: ../admin_dashboard.php');
                } else {
                    header('Location: ../profile.php');
                }
                exit();
            }
        }
        
        header('Location: ../login.php?error=1');
        exit();
        break;

    case 'logout':
        $_SESSION = [];
        session_destroy();
        
        header('Location: ../index.php');
        exit();
        break;
        
    case 'admin_update_role':
        if (!is_admin()) { die("Access Denied."); }

        $user_id = $_POST['user_id'];
        $new_role = $_POST['role'];

        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $user_id);
        if ($stmt->execute()) {
            header('Location: ../manage_users.php?status=updated');
            exit();
        }
        break;

    case 'admin_delete_user':
        if (!is_admin()) { die("Access Denied."); }

        $user_id_to_delete = $_POST['user_id'];
        
        if ($_SESSION['user_id'] == $user_id_to_delete) {
            die("You cannot delete your own account from the admin panel.");
        }

        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id_to_delete);
        if ($stmt->execute()) {
            header('Location: ../manage_users.php?status=deleted');
            exit();
        }
        break;

} 

$conn->close();
?>