<?php
$ActualPassword = "secret";
if($_POST['password'] == $ActualPassword){
    session_start();
    $_SESSION['Authorised'] = "Y";
    header("Location:/coursework_1/admin/template/index.php");
} else {
    header("Location:../login/Wrongpassword.php");
}
?>