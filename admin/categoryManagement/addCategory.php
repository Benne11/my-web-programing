<?php
if (isset($_POST['categoryName'])) {
    try {
        include '../../includes/DatabaseConnection.php';
        include '../../includes/DatabaseFunctions.php';
        
        // Validation
        $categoryName = trim($_POST['categoryName']);
        
        if (empty($categoryName)) {
            $error = "Category name cannot be empty";
        } elseif (strlen($categoryName) < 2) {
            $error = "Category name must be at least 2 characters";
        } else {
            // Insert category
            addCategory($pdo, $categoryName);
            
            // Redirect về trang danh sách
            header('Location: /coursework_1/admin/categoryManagement/categories.php?added=success');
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
$title = 'Add New Category';

ob_start();
include 'template/addCategory.html.php';
$output = ob_get_clean();

include '../../template/admin_layout.html.php';
?>