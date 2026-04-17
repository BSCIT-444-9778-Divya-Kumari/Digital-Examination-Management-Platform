<?php
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include 'dbConnection.php';

$message = '';
$messageType = 'info';
$emailValue = '';
$passwordReset = false;

// Check if OTP verification was completed
if (!isset($_SESSION['otp_verified']) || !isset($_SESSION['verified_email'])) {
    header('Location: forget.php');
    exit();
}

$email = $_SESSION['verified_email'];
$emailValue = htmlspecialchars($email);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate password
    if (empty($password) || empty($confirmPassword)) {
        $message = 'Please fill in all password fields.';
        $messageType = 'danger';
    } elseif (strlen($password) < 5) {
        $message = 'Password must be at least 5 characters long.';
        $messageType = 'danger';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match. Please try again.';
        $messageType = 'danger';
    } else {
        // Update password in database
        $emailEscaped = mysqli_real_escape_string($con, $email);
        $newPass = md5($password);
        
        $updateResult = mysqli_query($con, "UPDATE user SET password='$newPass' WHERE LOWER(email)='$emailEscaped'") 
            or die("Error updating password: " . mysqli_error($con));
        
        // Delete the OTP record
        mysqli_query($con, "DELETE FROM password_resets WHERE LOWER(email)='$emailEscaped'");
        
        // Send confirmation email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'rishavkumar62025@gmail.com';
            $mail->Password = 'illo cbup rbua rzkq';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('rishavkumar62025@gmail.com', 'Exam System');
            $mail->addAddress($email);
            $mail->Subject = 'Password Reset Confirmation';
            $mail->isHTML(true);
            
            $confirmationBody = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 0; }
                    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; padding: 30px; text-align: center; }
                    .header h1 { margin: 0; font-size: 28px; }
                    .content { padding: 30px; }
                    .success-box { background-color: #d4edda; border: 2px solid #28a745; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
                    .success-box .checkmark { font-size: 48px; color: #28a745; }
                    .success-box p { color: #155724; font-size: 18px; font-weight: 600; margin: 10px 0; }
                    .info-box { background-color: #e7f3ff; border-left: 4px solid #2196F3; padding: 15px; margin: 20px 0; }
                    .info-box p { margin: 5px 0; color: #1565c0; }
                    .footer { background-color: #f5f5f5; padding: 20px; text-align: center; border-top: 1px solid #e0e0e0; }
                    .footer p { color: #999999; font-size: 12px; margin: 5px 0; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>✓ Password Reset Successful</h1>
                    </div>
                    <div class='content'>
                        <p>Hello,</p>
                        <p>Your password has been successfully reset.</p>
                        
                        <div class='success-box'>
                            <div class='checkmark'>✓</div>
                            <p>Your password has been successfully reset!</p>
                        </div>
                        
                        <div class='info-box'>
                            <p><strong>What happened:</strong></p>
                            <p>Your account password has been changed. You can now log in with your new password.</p>
                        </div>
                        
                        <p><strong>Next Steps:</strong></p>
                        <ul>
                            <li>Log in with your new password</li>
                            <li>Keep your password secure</li>
                            <li>Do not share your password with anyone</li>
                        </ul>
                        
                        <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                        
                        <p style='font-size: 13px; color: #999999;'>
                            <strong>Security Notice:</strong> If you did not perform this action, please contact support immediately.
                        </p>
                    </div>
                    <div class='footer'>
                        <p>© 2026 Exam System. All rights reserved.</p>
                        <p>This is an automated message, please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>";
            
            $mail->Body = $confirmationBody;
            $mail->send();
            
        } catch (Exception $e) {
            // Email sending failed, but password was still reset
            error_log("Failed to send confirmation email: " . $mail->ErrorInfo);
        }
        
        // Clear session variables
        unset($_SESSION['otp_verified']);
        unset($_SESSION['verified_email']);
        unset($_SESSION['password_reset_email']);
        
        $message = '✓ Your password has been successfully reset! You will be redirected to login page.';
        $messageType = 'success';
        $passwordReset = true;
        
        // Redirect to login after 3 seconds
        echo "<script>
            setTimeout(function() {
                window.location.href = 'index.php';
            }, 3000);
        </script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - Exam System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/bootstrap-theme.min.css"/>
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/font.css">
    <style>
        .password-container {
            margin-top: 50px;
        }
        .panel {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .alert {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .btn-primary {
            width: 100%;
            padding: 10px;
            font-size: 16px;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        .info-text {
            color: #666;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }
        .back-link {
            margin-top: 15px;
            text-align: center;
        }
        .back-link a {
            color: #999;
            text-decoration: none;
            font-size: 13px;
        }
        .success-redirect {
            text-align: center;
            color: #28a745;
            margin-top: 10px;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="container password-container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Create New Password</h3>
                </div>
                <div class="panel-body">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <?php echo $message; ?>
                            <?php if ($passwordReset): ?>
                                <div class="success-redirect">
                                    Redirecting to login page in 3 seconds...
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!$passwordReset): ?>
                        <p class="info-text">
                            Create a strong password for your account
                        </p>

                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" name="password" class="form-control" id="password" 
                                       placeholder="Enter new password" required autofocus>
                                <p class="password-strength text-muted">
                                    Minimum 5 characters required
                                </p>
                            </div>

                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control" id="confirm_password" 
                                       placeholder="Re-enter password" required>
                            </div>

                            <button type="submit" class="btn btn-primary">Reset Password</button>
                        </form>

                        <div class="back-link">
                            <a href="forget.php">← Start Over</a>
                        </div>
                    <?php else: ?>
                        <p class="text-center" style="padding: 20px; color: #28a745;">
                            <span style="font-size: 36px;">✓</span><br>
                            Password reset successful!
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    // Show/hide confirm password match indicator
    document.getElementById('confirm_password').addEventListener('keyup', function() {
        const password = document.getElementById('password').value;
        const confirm = this.value;
        
        if (password && confirm) {
            if (password === confirm) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                this.classList.add('is-invalid');
            }
        }
    });
</script>
</body>
</html>
