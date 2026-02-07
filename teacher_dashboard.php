<?php
include "db_connect.php";
session_start();

// التحقق من أن المستخدم معلم
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "teacher") {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION["user_id"];

// جلب الأعذار من قاعدة البيانات، مع ترتيبها حسب الحالة (المعلقة أولاً) ثم حسب الوقت (الأحدث أولاً)
$sql = "SELECT e.*, c.name AS course_name, u.name AS student_name, u.email AS student_email 
        FROM excuses e
        JOIN courses c ON e.course_id = c.id
        JOIN users u ON e.student_id = u.id
        WHERE e.teacher_id=?
        ORDER BY FIELD(e.status, 'pending', 'approved', 'rejected'), e.created_at DESC"; // الترتيب حسب الحالة والوقت
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

// معالجة إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $excuse_id = $_POST["excuse_id"];
    $status = $_POST["status"];
    $student_email = $_POST["student_email"];

    // تحديث حالة العذر
    $update_sql = "UPDATE excuses SET status=? WHERE id=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("si", $status, $excuse_id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <style>
        /* إعادة استخدام CSS من لوحة تحكم الطالب */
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
            background-color:rgb(48, 142, 101);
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
            background-color: #e74c3c;
        }

        .logout:hover {
            background-color: #c0392b;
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
            background-color:rgb(39, 158, 106);
            color: #ffffff;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f1f1f1;
        }

        .approve {
            background-color: #2ecc71;
        }

        .approve:hover {
            background-color: #27ae60;
        }

        .reject {
            background-color: #e74c3c;
        }

        .reject:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome to the teacher dashboard</h2>
        <h3>Excuses Submitted to You:</h3>
        <table>
            <tr>
                <th>Student Name</th>
                <th>Course</th>
                <th>Excuse Number</th>
                <th>Date</th>
                <th>File</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["student_name"] ?></td>
                    <td><?= $row["course_name"] ?></td>
                    <td><?= $row["id"] ?></td> <!-- رقم العذر -->
                    <td><?= $row["created_at"] ?></td> <!-- تاريخ العذر -->
                    <td>
                        <?php if ($row["file_path"]): ?>
                            <a href="<?= $row["file_path"] ?>" target="_blank">View File</a>
                        <?php else: ?>
                            No File
                        <?php endif; ?>
                    </td>
                    <td><?= $row["status"] ?></td>
                    <td>
                        <?php if ($row["status"] == "pending"): ?>
                            <form method="post">
                                <input type="hidden" name="excuse_id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="student_email" value="<?= $row["student_email"] ?>">
                                <button type="submit" name="status" value="approved" class="btn approve">Approve</button>
                                <button type="submit" name="status" value="rejected" class="btn reject">Reject</button>
                            </form>
                        <?php else: ?>
                            <?= ucfirst($row["status"]) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

        <!-- نقل الأزرار إلى الأسفل -->
        <div style="margin-top: 20px;">
            <a href="messages.php" class="btn">Messages</a>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>
    </div>
</body>
</html>