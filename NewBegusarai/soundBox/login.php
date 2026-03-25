
<?php

date_default_timezone_set('Asia/Kolkata'); // Set timezone to India

// Enable error logging
ini_set('log_errors', 1);
ini_set('display_errors', 0); // Optional: hide errors from output
ini_set('error_log', __DIR__ . '/../log/qr_generator.log');
error_reporting(E_ALL); // You can use E_ERROR | E_WARNING | E_PARSE for limited logging

session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Hardcoded credentials (Replace with database verification)
    if ($email === "vikash@gmail.com" && $password === "vikash123") {
        $_SESSION['user'] = 'okay';
        if(isset($_SESSION['user'])){
            header("Location: index.php");
        }else{
            $error = "Session not stored";
        }

    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
            transition: transform 0.3s ease-in-out;
        }
        .container:hover {
            transform: scale(1.05);
        }
        .logo {
            width: 100px;
            margin-bottom: 15px;
        }
        h2 {
            margin-bottom: 15px;
            font-size: 22px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #6e8efb;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #5a78e3;
        }
        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
        }
        @media (max-width: 480px) {
            .container {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="img/zyro_new_logo.png" alt="Company Logo" class="logo">
        <h2>Login</h2>
        <form id="loginForm" method="POST" action="#">
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <button type="submit">Login</button>

        </form>
       <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    </div>

</body>
</html>
