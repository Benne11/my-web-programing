<?php
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {
    try {
        // Sanitize and validate input
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $message = trim($_POST['message']);

        //basic validation
        if (empty($name) || empty($email) || empty($message)) {
            header('Location: contact.php?error');
            exit();
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: contact.php?error=invalid_email');
            exit();
        }
        // isert contact into the database
        insertContactMessage($pdo, $name, $email, $message);

        // redirect with success message
        header('Location: contact.php?success');
        exit();
    } catch (PDOException $e) {
        $title = "An error has occurred";
        $output = "Database error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine();
        include '../template/layout.html.php';
    }
} else {
    header('Location: contact.php');
    exit();
}
?>