<?php
try {
    include '../../includes/DatabaseConnection.php';
    include '../../includes/DatabaseFunctions.php';
    
    if (isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        
        // Kiểm tra xem author có questions không
        $questionCount = countQuestionsByAuthor($pdo, $id);
        
        if ($questionCount > 0) {
            // Không cho xóa nếu còn questions
            header('Location: /coursework_1/admin/authorManagement/authors.php?error=has_questions');
            exit();
        } else {
            // Xóa author
            deleteAuthorById($pdo, $id);
            header('Location: /coursework_1/admin/authorManagement/authors.php?deleted=success');
            exit();
        }
    } else {
        header('Location: /coursework_1/admin/authorManagement/authors.php');
        exit();
    }
    
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . 
              ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . 
              ':' . $e->getLine();
    include 'template/layout.html.php';
}
?>