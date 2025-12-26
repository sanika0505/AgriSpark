<?php
// Include the database connection file
include('Server_Connection.php');

// Register the user when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    // $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hash
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $district = $_POST['district'];
    $village = $_POST['village'];

    // Prepare SQL query
    $sql = "INSERT INTO users (username, email, password, age, gender, district, village) 
            VALUES ('$username', '$email', '$password', '$age', '$gender', '$district', '$village')";

    if ($conn->query($sql) === TRUE) {
        // Redirect to login page on success
        header("Location: ../PHP/index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farmer Registration</title>
    <link rel="stylesheet" href="../CSS/register.css">
    <style>
        .password-wrapper {
            position: relative;
            width: 88%;
            padding-right: 40px
        }

        .password-wrapper input {
            padding-right: 40px; /* Adjusted space for the icon inside the field */
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px; /* Adjusted icon size */
        }

.logo-icon {
  opacity: 1;
  width: 50px;
  height: 50px;
  margin-right: -5px;
  /* padding-top:-50px; */
  
  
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
    <div class="registration-form-container">
        <div class="logo-container">
   <img src="../images/w4.png" alt="Site Logo" class="logo-icon"><b>AgriSpark</b><br>
   Lighting the way of farmer's....!
               <!-- <p class="logo-word">AgriSpark</p> -->
               </div>
        <h2>Farmer Registration</h2>
        <form id="registrationForm" method="POST" onsubmit="return validateRegistrationForm()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required placeholder="At least one capital letter, number, and special character">
                <span class="toggle-password" onclick="togglePasswordVisibility('password', this)">👁️</span>
            </div>

            <label for="age">Age</label>
            <input type="number" id="age" name="age" min="18" max="100" required>

            <label>Gender</label>
            <div class="gender-options">
                <input type="radio" id="male" name="gender" value="male" required> Male
                <input type="radio" id="female" name="gender" value="female" required> Female
                <input type="radio" id="other" name="gender" value="other" required> Other
            </div>

            <label for="district">District</label>
            <select id="district" name="district" onchange="updateVillages()" required>
                <option value="">Select District</option>
                <option value="Mumbai">Mumbai</option>
                <option value="Pune">Pune</option>
                <option value="Nagpur">Nagpur</option>
                <option value="Aurangabad">Aurangabad</option>
                <option value="Solapur">Solapur</option>
                <option value="Nashik">Nashik</option>
                <option value="Amt">Amaravati</option>
                <option value="Ytl">Yavatmal</option>
            </select>

            <label for="village">Village</label>
            <select id="village" name="village" required>
                <option value="">Select Village</option>
            </select>

            <label for="captcha">CAPTCHA</label>
            <div>
                <span id="captcha-text"></span>
                <input type="text" id="captcha" name="captcha" required>
                <button type="button" onclick="generateCaptcha()">Refresh CAPTCHA</button>
            </div>

            <button type="submit">Register</button>
        </form>

        <p class="login-link">Already have an account? <a href="../PHP/index.php">Login here</a></p>
    </div>

    <script>
        function generateCaptcha() {
            var captchaText = Math.random().toString(36).substring(2, 8);
            document.getElementById("captcha-text").textContent = captchaText;
        }

        function updateVillages() {
            var district = document.getElementById("district").value;
            var villageSelect = document.getElementById("village");

            villageSelect.innerHTML = `<option value="">Select Village</option>`;

            var villageData = {
                "Mumbai": ["Colaba", "Bandra", "Andheri", "Borivali"],
                "Pune": ["Aundh", "Kothrud", "Shivaji Nagar", "Hadapsar"],
                "Nagpur": ["Civil Lines", "Gokulpeth", "Ramdaspeth", "Nandanvan"],
                "Aurangabad": ["Jalna", "Paithan", "Chikhalthana", "Shahganj"],
                "Solapur": ["Baranjala", "Wadi", "Naldurg", "Mangalwedha"],
                "Nashik": ["Panchavati", "Gangapur", "Lasalgaon", "Sinnar"],
                "Amt": ["Bhatkuli", "paratwada", "Achalpur", "Nandgao-Khandeshwar"],
                "Ytl": ["Kumbhari", "Ghatanji", "Yavatmal", "pandharkawada"],
            };

            var villages = villageData[district] || [];

            if (villages.length > 0) {
                villages.forEach(function(village) {
                    var option = document.createElement("option");
                    option.value = village;
                    option.textContent = village;
                    villageSelect.appendChild(option);
                });
            }
        }

        function validateRegistrationForm() {
            var username = document.getElementById("username").value;
            var email = document.getElementById("email").value;
            var password = document.getElementById("password").value;
            var age = document.getElementById("age").value;
            var gender = document.querySelector('input[name="gender"]:checked');
            var district = document.getElementById("district").value;
            var village = document.getElementById("village").value;
            var captchaInput = document.getElementById("captcha").value;
            var captchaText = document.getElementById("captcha-text").textContent;

            if (username == "" || email == "" || password == "" || age == "" || !gender || district == "" || village == "" || captchaInput == "") {
                alert("Please fill all the fields.");
                return false;
            }

            var passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/;
            if (!passwordRegex.test(password)) {
                alert("Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character.");
                return false;
            }

            if (captchaInput !== captchaText) {
                alert("Incorrect CAPTCHA.");
                generateCaptcha();
                return false;
            }

            return true;
        }

        function togglePasswordVisibility(fieldId, icon) {
            const input = document.getElementById(fieldId);
            const isPassword = input.type === "password";
            input.type = isPassword ? "text" : "password";
            icon.textContent = isPassword ? "🙈" : "👁️";
        }

        window.onload = function() {
            generateCaptcha();
        };
    </script>
</body>
</html>
