<!DOCTYPE html>
<html>
    <head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="/coursework_1/template/question.css">
        <title><?= $title ?></title>
    </head>
    <body>
        <header><h1>Internet Questions Database</h1></header>
        <nav>
            <ul>
                <li><a href="/coursework_1/admin/template/index.php">Home</a></li>
                <li><a href="/coursework_1/admin/questionmanagement/question.php">Questions List</a></li>
                <li><a href="/coursework_1/admin/questionmanagement/pendingquestion.php">Pending Questions</a></li>
                <li><a href="/coursework_1/admin/authormanagement/authors.php">Manage Authors</a></li>
                <li><a href="/coursework_1/admin/categorymanagement/categories.php">Manage Categories</a></li>
                <li><a href="/coursework_1/admin/questionmanagement/addquestion.php">Add Question</a></li>
                <li><a href="/coursework_1/admin/contactManagement/messages.php">Contact messages</a></li>
                <!-- Public Page -->
                
                <li><a href="/coursework_1/admin/login/Logout.php">Public Site/Logout</a></li>

            </ul>
        </nav>
        <main>
            <?= $output ?>
        </main>
        <footer>&copy; IJDB 2023</footer>
    </body>
</html>