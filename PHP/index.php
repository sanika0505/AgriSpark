<?php
error_reporting(E_ERROR | E_PARSE);
session_start();
include 'Server_Connection.php'; // ✅ Your own DB connection file


$loginError = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $captcha = $_POST['captcha'] ?? '';
    $generatedCaptcha = $_SESSION['captcha'] ?? '';

    // Check if CAPTCHA matches
    if ($captcha !== $generatedCaptcha) {
        $loginError = "Incorrect CAPTCHA.";
    } else {
        // Check credentials in DB

        $get_userinfo111 = "SELECT * FROM users WHERE email = '$email' AND password = '$password'  ";
        $get_userinfo11 = mysqli_query($conn, $get_userinfo111);
        $get_userinfo1 = mysqli_num_rows($get_userinfo11);   
        $row = mysqli_fetch_array($get_userinfo11);
        $username = $row['username'];


        if($get_userinfo1 > 0 ) 
        {
  
          //create session
          $_SESSION['user_email'] = $email; 
          $_SESSION['username'] = $username;
          
          //send user to homepage
          header("Location:homepage.php");
          exit();
        }
        else{
          
          //incorrect email or password/ user not found
          $loginError = "Invalid email or password!";

        }
        // exit();
        

        // $stmt = $conn->prepare("SELECT * FROM users WHERE email = ");
        // $stmt->bind_param("s", $email);
        // $stmt->execute();
        // $result = $stmt->get_result();

        // if ($result->num_rows === 1) {
        //     $user = $result->fetch_assoc();

        //     // Verify password using password_verify
        //     if (password_verify($password, $user['password'])) {
        //       $_SESSION['user_id'] = $user['id']; // or any unique user identifier
 
              // Successful login
                // header("Location:../PHP/homepage.php");
                // exit();

        //         echo "<script>
        //         alert('Login successful!');
        //         window.location.href = './homepage.php';
        //     </script>";
        //     exit();
            

        //     } else {
        //         $loginError = "Invalid email or password.";
        //     }
        // } else {
        //     $loginError = "Invalid email or password.";
        // }

        // $stmt->close();
    }
}

// Generate CAPTCHA (if not already set)
if (!isset($_SESSION['captcha'])) {
    $captcha_text = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
    $_SESSION['captcha'] = $captcha_text;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - AgriSpark</title>
  <link rel="stylesheet" href="../CSS/login.css" />
  <style>
    .logo-icon {
  opacity: 1;
  width: 50px;
  height: 50px;
  margin-right: -5px;
  
  
}
.logo-word{
padding-top:10px;
color:green;
font-size:30px;

}
.logo-container b{
  color:green;
font-size:30px;
padding-right:140px;

}
.logo-container{
padding-bottom:5px;
text-align:center;

}


  </style>
</head>
<body>

<div class="login-form-container">
  <div class="logo-container">
   <img src="../images/w4.png" alt="Site Logo" class="logo-icon"><b>AgriSpark</b><br>
   Lighting the way of farmer's....!
               <!-- <p class="logo-word">AgriSpark</p> -->
               </div>
  
  <h2><b>Farmer Login</b></h2>

  <?php if (!empty($loginError)) echo "<p style='color:red;'>$loginError</p>"; ?>

  <form id="loginForm" method="POST" onsubmit="return validateLoginForm()">
    <label for="email"><b>Email</b></label>
    <input type="email" id="email" name="email" required />

    <label for="password"><b>Password</b></label>
    <input type="password" id="password" name="password" required />

    <label for="captcha"><b>CAPTCHA</b></label><br />
    <div class="captcha-container">
      <span id="captcha-text"><?php echo $_SESSION['captcha']; ?></span>
      <input type="text" id="captcha" name="captcha" required />
      <button type="button" id="refresh-captcha" onclick="generateCaptcha()">
        <img src="../images/icons8-refresh-50.png" alt="Refresh" />
      </button>
    </div>

    <button type="submit" class="loginbtn">Login</button>
  </form>

  <p class="register-link">Don't have an account? <a href="../PHP/register.php">Register here</a></p>
  <p class="forgot-password-link"><a href="../PHP/forgetpass.php">Forgot Password?</a></p>
</div>

<script>
  let generatedCaptcha = document.getElementById("captcha-text").textContent;

  function generateCaptcha() {
    // Generate new random CAPTCHA text
    const newCaptcha = Math.random().toString(36).substring(2, 8);
    
    // Update the CAPTCHA on the screen
    document.getElementById("captcha-text").textContent = newCaptcha;

    // Send the new CAPTCHA to PHP (to update the session)
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.send("updateCaptcha=" + newCaptcha);
  }

  function validateLoginForm() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const captchaInput = document.getElementById("captcha").value.trim();
    const serverCaptcha = document.getElementById("captcha-text").textContent;

    if (!email || !password) {
      alert("Please fill in all fields.");
      return false;
    }

    if (!captchaInput) {
      alert("Please enter the CAPTCHA text.");
      return false;
    }

    if (captchaInput !== serverCaptcha) {
      alert("Incorrect CAPTCHA.");
      generateCaptcha();
      return false;
    }

    return true;
  }

  window.onload = function () {
    generatedCaptcha = document.getElementById("captcha-text").textContent;
  };
</script>

</body>
</html>

<?php
// Check if CAPTCHA was updated via AJAX request
if (isset($_POST['updateCaptcha'])) {
    $_SESSION['captcha'] = $_POST['updateCaptcha'];
}
?>
