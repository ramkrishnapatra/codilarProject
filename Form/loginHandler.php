<?php
session_start();
require_once 'db.php';


class loginUser
{
    private $db;
    private $email;
    private $password;

    public function __construct($email, $password)
    {
        global $conn;
        $this->db = $conn;
        $this->email = $email;
        $this->password = $password;
    }

    public function login_handler()
    {
        $check = $this->db->prepare("SELECT password FROM register WHERE email = ?");
        $check->bind_param("s", $this->email);
        $check->execute();
        $result = $check->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            $check->close();
            header("Location: ../index.php?showSignup=1");
            exit();
        } else {


            if (password_verify($this->password, $row['password'])) {
                $_SESSION['email'] = $this->email;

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
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!$email) {
        die("Invalid email address.");
    }

    $loginUser = new loginUser($email, $password);
    $loginUser->login_handler();
}
