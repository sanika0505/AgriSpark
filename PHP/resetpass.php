<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <link rel="stylesheet" href="../CSS/resetpass.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
  <form class="reset-form" action="reset_password.php" method="POST" onsubmit="return validateForm();">
    <h2>Reset Password</h2>
    <br><br>

    <div class="password-field">
  <input type="password" id="new_password" name="new_password" placeholder="New Password" required oninput="checkStrength(this.value)">
  <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('new_password', this)"></i>
</div>

    <div id="password-rules">
     
    </div>
    <div class="strength" id="strength-message"></div>

    <div class="password-field">
  <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter New Password" required>
  <i class="fa-solid fa-eye toggle-password" onclick="toggleVisibility('confirm_password', this)"></i>
</div>
<br><br>

    <input type="submit" value="Submit">
  </form>

  <script>
  function toggleVisibility(fieldId, iconElement) {
  const field = document.getElementById(fieldId);
  const isHidden = field.type === "password";

  field.type = isHidden ? "text" : "password";

  // Toggle eye icons
  iconElement.classList.toggle("fa-eye");
  iconElement.classList.toggle("fa-eye-slash");
}

    function checkStrength(password) {
      const msg = document.getElementById('strength-message');
      const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

      if (password.length === 0) {
        msg.textContent = "";
        return;
      }

      if (pattern.test(password)) {
        msg.textContent = "Strong password ✔️";
        msg.style.color = "green";
      } else {
        msg.textContent = "Weak password ❌";
        msg.style.color = "red";
      }
    }

    function validateForm() {
      const newPassword = document.getElementById('new_password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const pattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

      if (!pattern.test(newPassword)) {
        alert("Password is not strong enough!\nMake sure it has at least 8 characters, uppercase, lowercase, number, and special character.");
        return false;
      }

      if (newPassword !== confirmPassword) {
        alert("Passwords do not match!");
        return false;
      }

      return true;
    }
  </script>
</body>
</html>
