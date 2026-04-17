<?php
session_start();
include_once 'dbConnection.php';

// Get the redirect page from the query parameter
$redirectPage = isset($_GET['q']) ? $_GET['q'] : 'index.php';

// Get form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
$college = isset($_POST['college']) ? trim($_POST['college']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$mob = isset($_POST['mob']) ? trim($_POST['mob']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';
$cpassword = isset($_POST['cpassword']) ? trim($_POST['cpassword']) : '';

// Validate input
$error = '';

if (empty($name) || empty($gender) || empty($college) || empty($email) || 
    empty($mob) || empty($password) || empty($cpassword)) {
    $error = 'All fields are required!';
} elseif ($password !== $cpassword) {
    $error = 'Passwords do not match!';
} elseif (strlen($password) < 5 || strlen($password) > 25) {
    $error = 'Password must be 5 to 25 characters long!';
} elseif (strlen($mob) < 10 || !is_numeric($mob)) {
    $error = 'Please enter a valid mobile number!';
}

// If there's a validation error, redirect back with error message
if (!empty($error)) {
    header("Location: $redirectPage?q7=" . urlencode($error));
    exit();
}

// Escape strings to prevent SQL injection
$name = mysqli_real_escape_string($con, $name);
$gender = mysqli_real_escape_string($con, $gender);
$college = mysqli_real_escape_string($con, $college);
$email = mysqli_real_escape_string($con, $email);
$mob = mysqli_real_escape_string($con, $mob);
$password = mysqli_real_escape_string($con, $password);

// Check if email already exists
$checkEmail = mysqli_query($con, "SELECT email FROM user WHERE email='$email'");
if (mysqli_num_rows($checkEmail) > 0) {
    $error = 'Email already registered! Please use a different email.';
    header("Location: $redirectPage?q7=" . urlencode($error));
    exit();
}

// Hash password using MD5 (same as login.php)
$hashedPassword = md5($password);

// Insert user into database
$query = "INSERT INTO user (name, gender, college, email, mob, password) 
          VALUES ('$name', '$gender', '$college', '$email', '$mob', '$hashedPassword')";

if (mysqli_query($con, $query)) {
    // Registration successful, set session and redirect
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    header("Location: account.php?q=1");
    exit();
} else {
    $error = 'Registration failed! Please try again. Error: ' . mysqli_error($con);
    header("Location: $redirectPage?q7=" . urlencode($error));
    exit();
}

mysqli_close($con);
?>
