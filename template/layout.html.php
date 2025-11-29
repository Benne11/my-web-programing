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
                <li><a href="/coursework_1/template/index.php">Home</a></li>
                <li><a href="/coursework_1/questionManagement/question.php">Questions List</a></li>
                <li><a href="/coursework_1/questionManagement/addquestion.php">Add Question</a></li>
                <!--<li><a href="/coursework_1/authorManagement/authors.php">Manage Authors</a></li>-->
                <!--<li><a href="/coursework_1/categoryManagement/categories.php">Manage Categories</a></li>-->
                <!-- Admin -->
                <li><a href="/coursework_1/contactManagement/contact.php">Contact Us</a></li>
                <li><a href="/coursework_1/admin/login/Login.html">Admin Login</a></li>

            </ul>
        </nav>
        <main>
            <?= $output ?>
        </main>
        <footer>&copy; IJDB 2023</footer>
    </body>
</html>