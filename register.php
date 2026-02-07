<?php
include "db_connect.php";

$success_message = "";
$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];
    $teacher_code = $_POST["teacher_code"] ?? null;

    // التحقق من الرمز إذا كان الدور معلم
    if ($role == "teacher") {
        $code_sql = "SELECT * FROM teacher_codes WHERE code=?";
        $code_stmt = $conn->prepare($code_sql);
        $code_stmt->bind_param("s", $teacher_code);
        $code_stmt->execute();
        $code_result = $code_stmt->get_result();

        if ($code_result->num_rows == 0) {
            $error_message = "";
        } else {
            // حذف الرمز بعد استخدامه (اختياري)
            $delete_sql = "DELETE FROM teacher_codes WHERE code=?";
            $delete_stmt = $conn->prepare($delete_sql);
            $delete_stmt->bind_param("s", $teacher_code);
            $delete_stmt->execute();
        }
    }

    // إنشاء الحساب إذا لم يكن هناك خطأ
    if (empty($error_message)) {
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            $success_message = "Account created successfully!";
        } 
    }
}

// التحقق من الدور المحدد
$role = $_POST["role"] ?? "student";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .signup-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
            text-align: center;
        }

        .signup-container h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .signup-container .success {
            color: #2ecc71;
            margin-bottom: 15px;
        }

        .signup-container .error {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        .signup-container input,
        .signup-container select,
        .signup-container button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .signup-container input:focus,
        .signup-container select:focus {
            border-color: #3498db;
            outline: none;
        }

        .signup-container button {
            background-color:rgb(18, 129, 57);
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .signup-container button:hover {
            background-color: #2980b9;
        }

        .signup-container p {
            margin-top: 15px;
            color: #555;
        }

        .signup-container a {
            color: #3498db;
            text-decoration: none;
        }

        .signup-container a:hover {
            text-decoration: underline;
        }

        /* Role Selection Styling */
        .signup-role {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .signup-role label {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        .signup-role input[type="radio"] {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <h2>Create a New Account</h2>
        <?php if (!empty($success_message)) echo "<p class='success'>$success_message</p>"; ?>
        <?php if (!empty($error_message)) echo "<p class='error'>$error_message</p>"; ?>
        <form method="post">
            <!-- Role Selection -->
            <div class="signup-role">
                <label>
                    <input type="radio" name="role" value="student" <?= ($role == "student") ? "checked" : "" ?> onchange="this.form.submit()"> Student
                </label>
                <label>
                    <input type="radio" name="role" value="teacher" <?= ($role == "teacher") ? "checked" : "" ?> onchange="this.form.submit()"> Teacher
                </label>
            </div>

            <!-- Form Fields -->
            <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($_POST["name"] ?? '') ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST["email"] ?? '') ?>" required>
            <input type="password" name="password" placeholder="Password" required>
            <?php if ($role == "teacher"): ?>
                <input type="text" name="teacher_code" placeholder="Enter Teacher Code" required>
            <?php endif; ?>
            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an account? <a href="login.php">Log In</a></p>
    </div>
</body>
</html>