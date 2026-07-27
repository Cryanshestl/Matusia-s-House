<?php
include('api/lib.php');

$_SESSION['error'] = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['uname']);
    $password = trim($_POST['psw']);
    if (!empty($username) && !empty($password)) {
        if (login($username, $password)){
            header("Location: /project/main-front.php");
        } else {
            $_SESSION['error'] = "Error. Invalid credentials";
            header("Location: /project/log.php");
        };
    } else {
        $_SESSION['error'] = "All fields must be filled.";
        header("Location: /project/log.php");
    };
}
?>