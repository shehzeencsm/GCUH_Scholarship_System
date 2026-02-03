<?php
session_start();
include 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    $stmt = $conn->prepare("SELECT id, username, password_hash FROM admins WHERE username = ?");
    
    if (!$stmt) {
        error_log("Admin Login Prepare Failed: " . $conn->error);
        header("Location: admin_login.php?error=2"); 
        exit();
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    $stmt->close();

    if ($admin) {
        if (password_verify($password, $admin['password_hash'])) {
            
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            header("Location: index.php");
            exit();

        } else {
            header("Location: admin_login.php?error=1");
            exit();
        }
    } else {
        header("Location: admin_login.php?error=1");
        exit();
    }
} else {
    header("Location: admin_login.php");
    exit();
}
?>