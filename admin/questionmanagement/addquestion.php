 <?php
if(isset($_POST['questiontext'])){
    try{
        include '../../includes/DatabaseConnection.php';
        include '../../includes/DatabaseFunctions.php';
        insertQuestion($pdo, $_POST['questiontext'], date('Y-m-d'), $_POST['images'] ?? NULL, $_POST['author'], $_POST['category']);
        header('Location: question.php');
        
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . ' in ' . htmlspecialchars($e->getFile(), ENT_QUOTES, 'UTF-8') . ':' . $e->getLine();
    }
}else{
    include '../../includes/DatabaseConnection.php';
    $title = 'Add a Question';
    
    $spl_a = 'SELECT * FROM author';
    $authors = $pdo->query($spl_a)->fetchAll(PDO::FETCH_ASSOC);
    
    $spl_c = 'SELECT * FROM category';
    $categories = $pdo->query($spl_c)->fetchAll(PDO::FETCH_ASSOC);
    
    // Danh sách ảnh có sẵn trong thư mục images/
    $imageDir =__DIR__ . '../../../images/';
    $images = [];
    if (is_dir($imageDir)) {
        $files = scandir($imageDir);
        foreach($files as $file) {
            if ($file != '.' && $file != '..' && in_array(pathinfo($file, PATHINFO_EXTENSION), ['jpg','jpeg','png','gif'])) {
                $images[] = $file;
            }
        }
    }
    if (!is_dir($imageDir)) {
        // Tạo thư mục nếu chưa có
        mkdir($imageDir, 0755, true);
    }
    
    ob_start();
    include 'template/addquestion.html.php';
    $output = ob_get_clean();
}
include '../../template/admin_layout.html.php';
?>