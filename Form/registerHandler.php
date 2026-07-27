<?php
session_start();
require_once 'db.php';

class UserRegistration {

    private $db;
    private $email;
    private $Dob;
    private $password;
    private $fname;
    private $lname;

    public function __construct($email, $Dob, $password, $fname, $lname) {
        global $conn;

        $this->db = $conn;
        $this->email = $email;
        $this->Dob = $Dob;
        $this->password = $password;
        $this->fname = $fname;
        $this->lname = $lname;
    }

    public function registerUser() {

         



        $sql = "INSERT INTO register (email, Dob, password, fname, lname, dt)
                VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";

        $statement = $this->db->prepare($sql);

        $statement->bind_param(
            "sssss",
            $this->email,
            $this->Dob,
            $this->password,
            $this->fname,
            $this->lname
        );

        if ($statement->execute()) {


            $_SESSION['email'] = $this->email;
            

            $statement->close();

            return true;
        }

        $statement->close();
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $Dob = trim($_POST['Dob']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);

    if (!$email) {
        die("Invalid email address.");
        
    }

    
    $check = $conn->prepare("SELECT sno FROM register WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($row = $result->fetch_assoc()) {

        $check->close();
        die("Email already exists.");
    }
    

    $check->close();

  
    $user = new UserRegistration($email, $Dob, $password, $fname, $lname);

    if ($user->registerUser()) {
        header("Location: ../index.php");
        exit();
    } else {
        echo "Registration failed.";
    }
}
?>