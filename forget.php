<?php
session_start();
include 'dbConnection.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$emailValue = '';

// Create password_resets table if it doesn't exist
mysqli_query($con, "CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(50) NOT NULL,
    token VARCHAR(100) NOT NULL,
    expires_at DATETIME NOT NULL,
    INDEX(token),
    INDEX(email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8") or die("Error creating table: " . mysqli_error($con));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email']));
    $emailValue = htmlspecialchars($email);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email address.';
    } else {
        $emailEscaped = mysqli_real_escape_string($con, $email);
        $result = mysqli_query($con, "SELECT email FROM user WHERE LOWER(email)='$emailEscaped'");
        
        if (mysqli_num_rows($result) == 0) {
            $message = 'Email not found in our system.';
        } else {
            // Delete any existing OTP for this email
            mysqli_query($con, "DELETE FROM password_resets WHERE LOWER(email)='$emailEscaped'");
            
            // Generate 6-digit OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
            
            // Store OTP in database
            mysqli_query($con, "INSERT INTO password_resets (email, token, expires_at) VALUES ('$emailEscaped', '$otp', '$expires')") or die("Error inserting OTP: " . mysqli_error($con));
            
            // Send OTP via Email
            $subject = 'Password Reset OTP';
            $htmlBody = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <style>
                    body {
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        background-color: #f5f5f5;
                        margin: 0;
                        padding: 0;
                    }
                    .container {
                        max-width: 600px;
                        margin: 0 auto;
                        background-color: #ffffff;
                        padding: 0;
                    }
                    .header {
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        color: #ffffff;
                        padding: 30px;
                        text-align: center;
                    }
                    .header h1 {
                        margin: 0;
                        font-size: 28px;
                        font-weight: 600;
                    }
                    .content {
                        padding: 30px;
                    }
                    .content p {
                        color: #333333;
                        line-height: 1.6;
                        margin: 15px 0;
                        font-size: 16px;
                    }
                    .otp-box {
                        background-color: #f9f9f9;
                        border: 2px solid #667eea;
                        border-radius: 8px;
                        padding: 20px;
                        text-align: center;
                        margin: 25px 0;
                    }
                    .otp-code {
                        font-size: 32px;
                        font-weight: bold;
                        color: #667eea;
                        letter-spacing: 5px;
                        font-family: 'Courier New', monospace;
                    }
                    .otp-label {
                        color: #666666;
                        font-size: 12px;
                        text-transform: uppercase;
                        margin-bottom: 10px;
                    }
                    .info-box {
                        background-color: #f0f4ff;
                        border-left: 4px solid #667eea;
                        padding: 15px;
                        margin: 20px 0;
                        border-radius: 4px;
                    }
                    .info-box p {
                        margin: 5px 0;
                        font-size: 14px;
                        color: #555555;
                    }
                    .warning {
                        color: #d32f2f;
                        font-weight: 600;
                    }
                    .footer {
                        background-color: #f5f5f5;
                        padding: 20px;
                        text-align: center;
                        border-top: 1px solid #e0e0e0;
                    }
                    .footer p {
                        color: #999999;
                        font-size: 12px;
                        margin: 5px 0;
                    }
                    .logo {
                        font-size: 18px;
                        font-weight: 700;
                        color: #667eea;
                        margin: 0;
                    }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>🔐 Password Reset Request</h1>
                    </div>
                    <div class='content'>
                        <p>Hello,</p>
                        <p>You have requested to reset your password. Use the OTP code below to proceed with your password reset.</p>
                        
                        <div class='otp-box'>
                            <div class='otp-label'>Your OTP Code</div>
                            <div class='otp-code'>$otp</div>
                        </div>
                        
                        <div class='info-box'>
                            <p><span class='warning'>⏱️ Expires In:</span> 15 minutes</p>
                            <p>This code can only be used once and will expire after 15 minutes.</p>
                        </div>
                        
                        <p><strong>Next Step:</strong> Enter this code on the verification page to reset your password.</p>
                        
                        <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                        
                        <p style='font-size: 13px; color: #999999;'>
                            <strong>Important:</strong> If you did not request this password reset, please ignore this email or contact support immediately.
                        </p>
                    </div>
                    <div class='footer'>
                        <p class='logo'>Exam System</p>
                        <p>© 2026 All rights reserved</p>
                        <p>This is an automated message, please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>
            ";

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
                $mail->Subject = $subject;
                $mail->isHTML(true);
                $mail->Body = $htmlBody;

                $mail->send();
                
                // Store email in session and redirect
                $_SESSION['password_reset_email'] = $email;
                header('Location: verify-otp.php');
                exit();
            } catch (Exception $e) {
                $message = 'Unable to send OTP email. Error: ' . $mail->ErrorInfo;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Exam System</title>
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
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            color: #0275d8;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container password-container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Reset Your Password</h3>
                </div>
                <div class="panel-body">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <p class="text-muted text-center" style="margin-bottom: 20px;">
                        Enter your email address to receive a password reset code.
                    </p>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your registered email" value="<?php echo $emailValue; ?>" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-primary">Send OTP Code</button>
                    </form>

                    <div class="login-link">
                        <p>Remember your password? <a href="index.php">Log in here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>