<?php
// Localhost ke liye credentials
$con = new mysqli(
    "localhost",     // Host hamesha localhost rahega
    "root",          // XAMPP mein default user 'root' hota hai
    "",              // XAMPP mein password khali (empty) hota hai
    "project" // Aapka database naam (jo phpMyAdmin mein banaya ho)
);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>