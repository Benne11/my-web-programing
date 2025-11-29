<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';

try {
    if (isset($_POST['name'])) {
        // XỬ LÝ SUBMIT FORM
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        
        // Validation
        if (empty($name)) {
            $error = "Name cannot be empty";
        } elseif (empty($email)) {
            $error = "Email cannot be empty";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format";
        } else {
            // Update author
            updateAuthor($pdo, $id, $name, $email);
            
            // Redirect về trang danh sách
            header('Location: authors.php?edited=success');
            exit();
        }
    }
    
    // LẤY THÔNG TIN AUTHOR ĐỂ HIỂN THỊ FORM
    if (isset($_GET['id'])) {
        $author = getAuthorById($pdo, $_GET['id']);
        
        if (!$author) {
            $title = 'Error';
            $output = '<p class="error">Author not found!</p>';
            include 'template/layout.html.php';
            exit();
        }
    } else {
        header('Location: authors.php');
        exit();
    }
    
    $title = 'Edit Author';
    
    ob_start();
    include 'template/editAuthor.html.php';
    $output = ob_get_clean();
    
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
              ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
              ':' . $e->getLine();
}

include '../../template/admin_layout.html.php';
?>