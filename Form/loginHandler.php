<?php
session_start();
require_once 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!$email) {
        die("Invalid email address.");
    }


    $check = $conn->prepare("SELECT password FROM register WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        $check->close();
        header("Location: ../index.php?showSignup=1");
        exit();
    } else {


        if (password_verify($password, $row['password'])) {
            $_SESSION['email'] = $email;

            $check->close();
            header("Location: ../index.php");
            exit();
        } else {
            $check->close();
            header("Location: ../index.php?showLogin=1&error=wrongpass");
            exit();
        }
    }
}
