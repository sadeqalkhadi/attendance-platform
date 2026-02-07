<?php
include "db_connect.php";
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["user_id"];

// Fetch list of courses with teacher names
$courses = [];
$course_sql = "SELECT c.id AS course_id, c.name AS course_name, u.id AS teacher_id, u.name AS teacher_name 
               FROM courses c 
               JOIN users u ON c.teacher_id = u.id";
$course_result = $conn->query($course_sql);
while ($row = $course_result->fetch_assoc()) {
    $courses[] = $row;
}

// Fetch list of teachers
$teachers = [];
foreach ($courses as $course) {
    if (!in_array($course["teacher_id"], array_column($teachers, "id"))) {
        $teachers[] = [
            "id" => $course["teacher_id"],
            "name" => $course["teacher_name"]
        ];
    }
}

// Handle excuse submission
$success_message = "";
$error_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["upload"])) {
    $teacher_id = $_POST["teacher_id"];
    $course_id = $_POST["course_id"];
    $file_path = "";

    // Handle file upload
    if (isset($_FILES["excuse_file"]) && $_FILES["excuse_file"]["error"] == 0) {
        $upload_dir = "C:/xampp/htdocs/project/excuses_file/"; // Path to the upload directory
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true); // Create the directory if it doesn't exist
        }

        $file_name = basename($_FILES["excuse_file"]["name"]);
        $file_path = $upload_dir . $file_name;

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["excuse_file"]["tmp_name"], $file_path)) {
            // Save the relative path in the database
            $file_path = "excuses_file/" . $file_name;
        } else {
            $error_message = "⚠️ Failed to upload the file. Please try again.";
        }
    }

    // Insert the excuse into the database
    if (empty($error_message)) {
        $sql = "INSERT INTO excuses (student_id, teacher_id, course_id, file_path) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiis", $student_id, $teacher_id, $course_id, $file_path);
       
        if ($stmt->execute()) {
            $success_message = "✅ Excuse submitted successfully!";
        } else {
            $error_message = "⚠️ An error occurred while submitting the excuse. Please try again.";
        }
    }
}

// Fetch courses based on the selected teacher
$selected_teacher_id = $_POST["teacher_id"] ?? null;
$filtered_courses = [];
if ($selected_teacher_id) {
    foreach ($courses as $course) {
        if ($course["teacher_id"] == $selected_teacher_id) {
            $filtered_courses[] = $course;
        }
    }
} else {
    $filtered_courses = $courses;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📄 Upload Excuse</title>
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
            height: 100vh;
        }

        .form-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .success {
            color: #27ae60;
            margin-bottom: 15px;
        }

        .error {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34495e;
        }

        select, input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            background-color: #2ecc71; /* Green color */
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #27ae60; /* Darker green on hover */
        }

        .back-btn {
            display: inline-block;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }

        .back-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>📤 Upload New Excuse</h2>
        <?php if (!empty($success_message)): ?>
            <p class="success"><?= $success_message ?></p>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <p class="error"><?= $error_message ?></p>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <label for="teacher_id">👨‍🏫 Choose the Teacher:</label>
            <select name="teacher_id" id="teacher_id" required onchange="this.form.submit()">
                <option value="">-- Choose the Teacher --</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= $teacher["id"] ?>" <?= ($selected_teacher_id == $teacher["id"]) ? "selected" : "" ?>>
                        <?= $teacher["name"] ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>

            <label for="course_id">📚 Choose the Course:</label>
            <select name="course_id" id="course_id" required>
                <option value="">-- Choose the Course --</option>
                <?php foreach ($filtered_courses as $course): ?>
                    <option value="<?= $course["course_id"] ?>">
                        <?= $course["course_name"] ?> (<?= $course["teacher_name"] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <br><br>

            <label for="excuse_file">📎 Choose File:</label>
            <input type="file" name="excuse_file" required>
            <br><br>

            <button type="submit" name="upload">📤 Upload</button>
        </form>
        <a href="student_dashboard.php" class="back-btn">🔙 Back to Student Dashboard</a>
    </div>
</body>
</html>