<?php
session_start();
require_once 'Form/db.php';
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
}
if (isset($_POST['logout'])) {


    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}





$email = $_SESSION['email'];
$sql = "SELECT * FROM register WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$fname = $row['fname'];
$lname = $row['lname'];


?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="navBar_svgs/logo.png">
    <title>account page</title>

    <style>
        @font-face {
  font-family: "Myfont";
  src: url("HMSlussenVariable[TITL\,wdth\,wght].ttf");
}
        * {
            margin: 0;
            padding: 0;
            font-family: "Myfont";
        }
        .account_main_container{
            width: 100%;
            height:50vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background-color:black;
            
            
        }
        .account_main{
            display:flex;
            flex-direction:column;
            align-items:center;
            color: white;
        }
        .account_main p{
            font-size:50px;
        }
        button{
            width:100px;
            height:40px;
            margin-top:20px;
            border-radius:2px;
            background-color:grey;
            cursor:pointer;
        }
    </style>
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/footer.css">


</head>

<body>

    <?php
    require_once 'components/navBar.php';
    ?>


<div class="account_main_container">
       <div class="account_main">
    <h2>Current User Data</h2>
    <p>Welcome
        <?php
        echo "<span>$fname</span>
    <span>$lname</span>
    "
        ?>
    </p>






    <form method="post">
        <button type="submit" name="logout">Logout</button>
    </form>

</div>

</div>



    <?php
    require_once 'components/footer.php';
    ?>



</body>

</html>