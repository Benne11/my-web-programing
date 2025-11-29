<?php
if (isset($_POST['name'])) {
    try {
        include '../../includes/DatabaseConnection.php';
        include '../../includes/DatabaseFunctions.php';
        
        
        // Validation
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        
        if (empty($name)) {
            $error = "Name cannot be empty";
        } elseif (empty($email)) {
            $error = "Email cannot be empty";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format";
        } else {
            // Insert author
            addAuthor($pdo, $name, $email);
            
            // Redirect về trang danh sách
            header('Location: authors.php?added=success');
            exit();
        }
        
    } catch (PDOException $e) {
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
                  ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
                  ':' . $e->getLine();
    }
}

// Hiển thị form
$title = 'Add New Author';

ob_start();
include 'template/addAuthor.html.php';
$output = ob_get_clean();

include '../../template/admin_layout.html.php';
?>