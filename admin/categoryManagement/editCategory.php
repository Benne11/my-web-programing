<?php
include '../../includes/DatabaseConnection.php';
include '../../includes/DatabaseFunctions.php';

try {
    if (isset($_POST['categoryName'])) {
        // XỬ LÝ SUBMIT FORM
        $id = (int)$_POST['id'];
        $categoryName = trim($_POST['categoryName']);
        
        // Validation
        if (empty($categoryName)) {
            $error = "Category name cannot be empty";
        } elseif (strlen($categoryName) < 2) {
            $error = "Category name must be at least 2 characters";
        } else {
            // Update category
            updateCategory($pdo, $id, $categoryName);
            
            // Redirect về trang danh sách
            header('Location: /coursework_1/admin/categoryManagement/categories.php?edited=success');
            exit();
        }
    }
    
    // LẤY THÔNG TIN CATEGORY ĐỂ HIỂN THỊ FORM
    if (isset($_GET['id'])) {
        $category = getCategoryById($pdo, $_GET['id']);
        
        if (!$category) {
            $title = 'Error';
            $output = '<p class="error">Category not found!</p>';
            include '../template/layout.html.php';
            exit();
        }
    } else {
        header('Location: /coursework_1/admin/categoryManagement/categories.php');
        exit();
    }
    
    $title = 'Edit Category';
    
    ob_start();
    include 'template/editCategory.html.php';
    $output = ob_get_clean();
    
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
              ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
              ':' . $e->getLine();
}

include '../../template/admin_layout.html.php';
?>