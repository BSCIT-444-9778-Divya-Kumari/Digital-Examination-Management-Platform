<?php
include 'dbConnection.php';
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($con, $_GET['token']);
    $result = mysqli_query($con, "SELECT * FROM password_resets WHERE token='$token' AND expires_at > NOW()");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $new_pass = md5($_POST['password']); // Match login.php hashing
            mysqli_query($con, "UPDATE user SET password='$new_pass' WHERE email='{$row['email']}'");
            mysqli_query($con, "DELETE FROM password_resets WHERE token='$token'");
            echo "Password updated successfully! <a href='index.php'>Login</a>";
        } else {
            echo '<form method="POST">
                <input type="password" name="password" placeholder="New Password" required minlength="5">
                <button type="submit">Reset Password</button>
            </form>';
        }
    } else {
        echo "Invalid or expired token.";
    }
} else {
    echo "No token provided.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/bootstrap-theme.min.css"/>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/font.css">
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Reset Password</h3>
                </div>
                <div class="panel-body">
                    <?php if (isset($_GET['token']) && mysqli_num_rows($result) > 0 && $_SERVER['REQUEST_METHOD'] != 'POST') { ?>
                    <form method="POST">
                        <div class="form-group">
                            <label for="password">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="New Password" required minlength="5">
                        </div>
                        <button type="submit" class="btn btn-primary">Reset Password</button>
                    </form>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>