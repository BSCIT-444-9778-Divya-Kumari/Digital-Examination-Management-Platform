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

// Check if user came from forgot password page
if (!isset($_SESSION['password_reset_email'])) {
    header('Location: forget.php');
    exit();
}

$email = $_SESSION['password_reset_email'];
$emailValue = htmlspecialchars($email);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['resend_otp'])) {
        // Resend OTP functionality
        $emailEscaped = mysqli_real_escape_string($con, $email);
        
        // Delete old OTP
        mysqli_query($con, "DELETE FROM password_resets WHERE LOWER(email)='$emailEscaped'");
        
        // Generate new OTP
        $newOtp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        
        // Store new OTP
        mysqli_query($con, "INSERT INTO password_resets (email, token, expires_at) VALUES ('$emailEscaped', '$newOtp', '$expires')") 
            or die("Error inserting OTP: " . mysqli_error($con));
        
        // Send OTP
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
                    <h1>🔐 New Password Reset Code</h1>
                </div>
                <div class='content'>
                    <p>Hello,</p>
                    <p>A new OTP code has been generated for your password reset request.</p>
                    
                    <div class='otp-box'>
                        <div class='otp-label'>Your OTP Code</div>
                        <div class='otp-code'>$newOtp</div>
                    </div>
                    
                    <div class='info-box'>
                        <p><strong>⏱️ Valid For:</strong> 15 minutes</p>
                        <p>This code has been refreshed and is ready to use.</p>
                    </div>
                    
                    <p>Enter this code on the verification page to continue with your password reset.</p>
                    
                    <hr style='border: none; border-top: 1px solid #e0e0e0; margin: 20px 0;'>
                    
                    <p style='font-size: 13px; color: #999999;'>
                        If you did not request this, please ignore this email.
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
            $mail->Subject = 'Password Reset OTP';
            $mail->isHTML(true);
            $mail->Body = $htmlBody;

            $mail->send();
            $message = 'A new OTP has been sent to your email.';
            $messageType = 'success';
        } catch (Exception $e) {
            $message = 'Unable to resend OTP. Error: ' . $mail->ErrorInfo;
            $messageType = 'danger';
        }
    } else {
        // Verify OTP
        $otp = trim($_POST['otp'] ?? '');
        
        // Validate OTP
        if (empty($otp)) {
            $message = 'Please enter the OTP code.';
            $messageType = 'danger';
        } elseif (strlen($otp) !== 6 || !ctype_digit($otp)) {
            $message = 'OTP must be a 6-digit code.';
            $messageType = 'danger';
        } else {
            // Verify OTP from database
            $emailLower = strtolower($email);
            $emailEscaped = mysqli_real_escape_string($con, $emailLower);
            $otpEscaped = mysqli_real_escape_string($con, $otp);
            
            // First check if record exists
            $result = mysqli_query($con, "SELECT * FROM password_resets WHERE LOWER(email)='$emailEscaped' AND token='$otpEscaped'") 
                or die("Error verifying OTP: " . mysqli_error($con));
            
            if (mysqli_num_rows($result) > 0) {
                // Check if OTP has expired
                $row = mysqli_fetch_assoc($result);
                if (strtotime($row['expires_at']) > time()) {
                    // OTP is valid and not expired
                    $_SESSION['otp_verified'] = true;
                    $_SESSION['verified_email'] = $email;
                    header('Location: reset-password.php');
                    exit();
                } else {
                    $message = 'OTP code has expired. Please request a new one.';
                    $messageType = 'danger';
                }
            } else {
                $message = 'Invalid OTP code. Please check and try again.';
                $messageType = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP - Exam System</title>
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
        .otp-input {
            text-align: center;
            font-size: 24px;
            letter-spacing: 5px;
            font-weight: bold;
        }
        .resend-link {
            text-align: center;
            margin-top: 15px;
        }
        .resend-link button {
            background: none;
            border: none;
            color: #0275d8;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
            font-size: 14px;
        }
        .resend-link button:hover {
            text-decoration: none;
        }
        .info-text {
            color: #666;
            font-size: 13px;
            margin-top: 10px;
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
    </style>
</head>
<body>
<div class="container password-container">
    <div class="row">
        <div class="col-md-4 col-md-offset-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title text-center">Verify OTP Code</h3>
                </div>
                <div class="panel-body">
                    <?php if ($message !== ''): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <p class="text-muted text-center" style="margin-bottom: 20px;">
                        We've sent a 6-digit code to<br>
                        <strong><?php echo $emailValue; ?></strong>
                    </p>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="otp">Enter OTP Code</label>
                            <input type="text" name="otp" class="form-control otp-input" id="otp" 
                                   placeholder="000000" maxlength="6" pattern="[0-9]{6}" 
                                   inputmode="numeric" required autofocus>
                            <p class="info-text">Enter the 6-digit code sent to your email</p>
                        </div>
                        <button type="submit" class="btn btn-primary">Verify OTP</button>
                    </form>

                    <div class="resend-link">
                        <p>Didn't receive the code?</p>
                        <form method="POST" action="" style="display: inline;">
                            <button type="submit" name="resend_otp" value="1">Resend OTP</button>
                        </form>
                    </div>

                    <div class="back-link">
                        <a href="forget.php">← Back to Forgot Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    // Ensure only numbers are entered
    document.getElementById('otp').addEventListener('keypress', function(e) {
        if (!/[0-9]/.test(e.key)) {
            e.preventDefault();
        }
    });
</script>
</body>
</html>
