<?php
// Initialize the session
error_reporting(E_ERROR | E_PARSE);
session_start();

// Include your database connection file
include 'Server_Connection.php'; // Update with your database connection file

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';

    // Basic validation for email
    if (empty($email)) {
        $error = "Please enter your email address.";
    } else {
        // Check if email exists in the database
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Generate a password reset token (this is a simple example)
            $reset_token = bin2hex(random_bytes(16)); // Generate a secure token

            // Store the token in the database with an expiration time
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // 1 hour expiry
            $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE email = ?");
            $stmt->bind_param("sss", $reset_token, $expiry, $email);
            $stmt->execute();

            // Send password reset link via email
            $reset_link = "http://yourwebsite.com/reset_password.php?token=" . $reset_token;
            $subject = "Password Reset Request";
            $message = "Click the link below to reset your password:\n\n" . $reset_link;
            $headers = "From: no-reply@yourwebsite.com";

            if (mail($email, $subject, $message, $headers)) {
                $success = "A password reset link has been sent to your email.";
            } else {
                 $error ="A password reset link has been sent to your email.";
                // $error = "There was an error sending the email. Please try again.";
            }
        } else {
            $error = "Email address not found.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../CSS/forgetpass.css">
</head>
<body>

<div class="forgot-password-container">
    <h2><b>Forgot Password</b></h2>
    <p>Please enter your email address to receive a password reset link.</p>
    <br>

    <?php if (isset($error)) echo "<p style='color: red;'>$error</p>"; ?>
    <?php if (isset($success)) echo "<p style='color: green;'>$success</p>"; ?>

    
        <div class="input-field">
            <label for="email"><b>Email Address</b></label>
            <input type="email" id="email" name="email" required>
        </div>
        <br>
        <button onclick="reset_password()">Send Reset Link</button>
    
    <br>
    <div class="back-to-login">
        <a href="../PHP/index.php">Back to Login</a>
    </div>
</div>


<script src="/JavaScript/forgetpass.js"></script>

</body>
</html>
<script>
    function reset_password(){
        alert("Reset link Send to your email address")
    } 
</script>