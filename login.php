<?php
session_start();

if (isset($_SESSION["email"])) {
    session_destroy();
}

include_once 'dbConnection.php';

$ref = isset($_GET['q']) ? $_GET['q'] : 'index.php';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

$email = mysqli_real_escape_string($con, $email);
$password = mysqli_real_escape_string($con, $password);
$password = md5($password);

$result = mysqli_query($con, "SELECT name FROM user WHERE email = '$email' AND password = '$password'") or die('Error: ' . mysqli_error($con));
$count = mysqli_num_rows($result);
if ($count == 1) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION["name"] = $row['name'];
    $_SESSION["email"] = $email;
    header("Location: account.php?q=1");
    exit();
} else {
    header("Location: $ref?w=Wrong Username or Password");
    exit();
}

?>