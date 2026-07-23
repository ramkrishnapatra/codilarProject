<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
</head>
<body>

<h2>Current Session Data</h2>

<pre>
<?php
print_r($_SESSION);
?>
</pre>

<form method="post">
    <button type="submit" name="logout">Logout</button>
</form>

<?php

if (isset($_POST['logout'])) {


    session_unset();
    session_destroy();

    header("Location: ../index.php");
    exit();
}

?>

</body>
</html>