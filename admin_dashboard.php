<?php
session_start();

// Check if the user is an admin
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>Admin Dashboard</h1>
        <div class="button-grid">
            <!-- View Statistics Button -->
            <a href="statistics.php" class="dashboard-button">
                <i class="fas fa-chart-bar"></i>
                <span>View Statistics</span>
            </a>

           <!-- Add Extra Admins Button -->
           <a href="add_admins.php" class="dashboard-button">
                <i class="fas fa-user-plus"></i>
                <span>Add Extra Admins</span>
            </a>

            <!-- Manage Courses Button -->
            <a href="manage_courses.php" class="dashboard-button">
                <i class="fas fa-book"></i>
                <span>Manage Courses</span>
            </a>
              <!-- Add Extra Admins Button -->
            <a href="index.php" class="dashboard-button">
                <i class="fas fa-user-plus"></i>
                <span>Log out</span>
            
            </a>
        </div>
    </div>
</body>
</html>
