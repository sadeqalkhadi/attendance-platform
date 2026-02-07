<?php
include "db_connect.php";
session_start();

// Check if the user is an admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}

// Fetch statistics
$students_count = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role='student'")->fetch_assoc()["count"];
$teachers_count = $conn->query("SELECT COUNT(*) AS count FROM users WHERE role='teacher'")->fetch_assoc()["count"];
$courses_count = $conn->query("SELECT COUNT(*) AS count FROM courses")->fetch_assoc()["count"];
$excuses_count = $conn->query("SELECT COUNT(*) AS count FROM excuses")->fetch_assoc()["count"];

$pending_excuses = $conn->query("SELECT COUNT(*) AS count FROM excuses WHERE status='pending'")->fetch_assoc()["count"];
$approved_excuses = $conn->query("SELECT COUNT(*) AS count FROM excuses WHERE status='approved'")->fetch_assoc()["count"];
$rejected_excuses = $conn->query("SELECT COUNT(*) AS count FROM excuses WHERE status='rejected'")->fetch_assoc()["count"];

$latest_users = $conn->query("SELECT name, email, role FROM users ORDER BY id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Statistics</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>System Statistics</h2>
        <a href="admin_dashboard.php" class="btn">Back to Dashboard</a>

       
        <!-- General Statistics -->
        <h3>General Statistics</h3>
        <div class="stats">
            <div class="stat-box">
                <h4>Number of Students</h4>
                <p><?= $students_count ?></p>
            </div>
            <div class="stat-box">
                <h4>Number of Teachers</h4>
                <p><?= $teachers_count ?></p>
            </div>
            <div class="stat-box">
                <h4>Number of Courses</h4>
                <p><?= $courses_count ?></p>
            </div>
            <div class="stat-box">
                <h4>Number of Excuses</h4>
                <p><?= $excuses_count ?></p>
            </div>
        </div>

        <!-- Excuse Statistics -->
        <h3>Excuse Statistics</h3>
        <div class="stats">
            <div class="stat-box">
                <h4>Pending Excuses</h4>
                <p><?= $pending_excuses ?></p>
            </div>
            <div class="stat-box">
                <h4>Approved Excuses</h4>
                <p><?= $approved_excuses ?></p>
            </div>
            <div class="stat-box">
                <h4>Rejected Excuses</h4>
                <p><?= $rejected_excuses ?></p>
            </div>
        </div>

        <!-- Latest Users -->
        <h3>Latest Registered Users</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <?php foreach ($latest_users as $user): ?>
                <tr>
                    <td><?= $user["name"] ?></td>
                    <td><?= $user["email"] ?></td>
                    <td><?= $user["role"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>