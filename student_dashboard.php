<?php
include "db_connect.php";
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["user_id"];

// Fetch excuses ordered by the latest first
$sql = "SELECT e.*, c.name AS course_name, u.name AS teacher_name FROM excuses e
        JOIN courses c ON e.course_id = c.id
        JOIN users u ON e.teacher_id = u.id
        WHERE e.student_id=? ORDER BY e.created_at DESC"; // Order by latest first
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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

        .dashboard-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 800px;
            text-align: center;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color:rgb(5, 142, 88);
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .logout {
            background-color:rgb(137, 36, 16);
        }

        .logout:hover {
            background-color:rgb(5, 115, 142);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background-color:rgb(5, 142, 88);
            color: #ffffff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome to the Student Dashboard</h2>
        
        <h3>Uploaded Excuses:</h3>
        <table>
            <tr>
                <th>Excuse Number</th>
                <th>Course</th>
                <th>Teacher</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["course_name"] ?></td>
                    <td><?= $row["teacher_name"] ?></td>
                    <td><?= $row["status"] ?></td>
                    <td><?= $row["created_at"] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <br>
        <a href="upload_excuse.php" class="btn">Upload a New Excuse</a>
        <a href="messages.php" class="btn">Messages</a>
        
        <a href="logout.php" class="btn logout">Log Out</a>
    </div>
</body>
</html>
