<?php
include "db_connect.php";
session_start();

$error = ""; // Initialize error variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
       
        if ($user["role"] == "student") {
            header("Location: student_dashboard.php");
        } else {
            header("Location: teacher_dashboard.php");
        }
        exit();
    } else {
        $error = "Incorrect email or password."; // Set error message
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
    <style>
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 20px;
        }
        .back-to-home {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-home a {
            text-decoration: none;
            color: #007BFF;
            font-size: 16px;
            transition: color 0.3s;
        }
        .back-to-home a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>Welcome Back</h1>
            <BR></BR>
            <p>Login to your account</p>
            <br><br><br><br>
       
            <form action="#" method="POST">
                <div class="input-box">
                    <label for="email">Email</label>
                    <input type="email" name="email" placeholder="Enter your email address" required>
                </div>
                <div class="input-box">
                    <label for="password">Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($error)): ?> <!-- Show error only after form submission -->
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                <button type="submit" class="login-btn">Login</button>
                <p></p>
            </form>
            <p class="signup-text">Don't have an account? <a href="register.php">Sign up</a></p>
           
            <div class="back-to-home">
                <a href="index.php">Back to Home</a>
            </div>
        </div>
    </div>
</body>
</html>