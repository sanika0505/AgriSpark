// Function to generate CAPTCHA
function generateCaptcha() {
  var captchaText = Math.random().toString(36).substring(2, 8);  // Generates a random alphanumeric string
  document.getElementById("captcha-text").textContent = captchaText;
}

// Function to validate login form
function validateLoginForm() {
  var email = document.getElementById("email").value;
  var password = document.getElementById("password").value;
  var captchaInput = document.getElementById("captcha").value;
  var captchaText = document.getElementById("captcha-text").textContent;

  // Check if email and password are entered
  if (email == "") {
    alert("Please enter your email address.");
    return false;
  }

  if (password == "") {
    alert("Please enter your password.");
    return false;
  }

  if (captchaInput == "") {
    alert("Please enter the CAPTCHA text.");
    return false;
  }

  // Validate CAPTCHA
  if (captchaInput !== captchaText) {
    alert("Incorrect CAPTCHA. Please try again.");
    generateCaptcha();  // Refresh CAPTCHA
    return false;
  }

  // If everything is fine, proceed with login
  return true;
}

// Generate CAPTCHA when the page loads
window.onload = function () {
  generateCaptcha();
};
