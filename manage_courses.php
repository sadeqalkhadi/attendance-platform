<?php
include "db_connect.php";
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// Add a new course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_course"])) {
    $course_name = $_POST["course_name"];
    $teacher_id = $_POST["teacher_id"];

    $sql = "INSERT INTO courses (name, teacher_id) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $course_name, $teacher_id);

    if ($stmt->execute()) {
        $success = "Course added successfully.";
    } else {
        $error = "An error occurred while adding the course.";
    }
}

// Delete a course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_course"])) {
    $course_id = $_POST["course_id"];

    $sql = "DELETE FROM courses WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        $success = "Course deleted successfully.";
    } else {
        $error = "An error occurred while deleting the course.";
    }
}

// Fetch all courses
$courses = [];
$course_sql = "SELECT c.id, c.name, u.name AS teacher_name 
               FROM courses c 
               JOIN users u ON c.teacher_id = u.id";
$course_result = $conn->query($course_sql);
while ($row = $course_result->fetch_assoc()) {
    $courses[] = $row;
}

// Fetch all teachers
$teachers = [];
$teacher_sql = "SELECT id, name FROM users WHERE role='teacher'";
$teacher_result = $conn->query($teacher_sql);
while ($row = $teacher_result->fetch_assoc()) {
    $teachers[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .manage-courses-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 800px;
            text-align: center;
        }

        .manage-courses-container h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .manage-courses-container .success {
            color: #2ecc71;
            margin-bottom: 15px;
        }

        .manage-courses-container .error {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        .manage-courses-container input,
        .manage-courses-container select,
        .manage-courses-container button {
            padding: 10px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        .manage-courses-container button {
            background-color:rgb(52, 219, 99);
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .manage-courses-container button:hover {
            background-color: #2980b9;
        }

        .manage-courses-container table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .manage-courses-container table th,
        .manage-courses-container table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .manage-courses-container table th {
            background-color:rgb(52, 219, 99);
            color: #ffffff;
        }

        .manage-courses-container table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .manage-courses-container table tr:hover {
            background-color: #f1f1f1;
        }
        /* Bottom Buttons Styling */
        .manage-courses-container .bottom-buttons {
            margin-top: 20px;
        }

        .manage-courses-container .bottom-buttons button {
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin: 5px;
        }

        .manage-courses-container .bottom-buttons .btn-back {
            background-color: #2ecc71; /* Green */
            color: #ffffff;
        }

        .manage-courses-container .bottom-buttons .btn-back:hover {
            background-color: #27ae60;
        }

        .manage-courses-container .bottom-buttons .btn-logout {
            background-color: #e74c3c; /* Red */
            color: #ffffff;
        }

        .manage-courses-container .bottom-buttons .btn-logout:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="manage-courses-container">
        <h2>Manage Courses</h2>
        <?php if (isset($success)) echo "<p class='success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

        <!-- Add a new course -->
        <h3>Add a New Course</h3>
        <form method="post">
            <input type="text" name="course_name" placeholder="Course Name" required>
            <select name="teacher_id" required>
                <option value="">-- Select Teacher --</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= $teacher["id"] ?>"><?= $teacher["name"] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="add_course">Add</button>
        </form>

        <!-- List of courses -->
        <h3>List of Courses</h3>
        <table>
            <tr>
                <th>Course Name</th>
                <th>Teacher</th>
                <th>Action</th>
            </tr>
            <?php foreach ($courses as $course): ?>
                <tr>
                    <td><?= $course["name"] ?></td>
                    <td><?= $course["teacher_name"] ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="course_id" value="<?= $course["id"] ?>">
                            <button type="submit" name="delete_course">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- Buttons at the bottom -->
        <div class="bottom-buttons">
            <button class="btn-back" onclick="window.location.href='admin_dashboard.php'">Back to Dashboard</button>
            <button class="btn-logout" onclick="window.location.href='logout.php'">Logout</button>
        </div>
    </div>
</body>
</html>