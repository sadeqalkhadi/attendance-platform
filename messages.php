<?php
include "db_connect.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

// Fetch list of users based on role
if ($role == "student") {
    $users_sql = "SELECT id, name FROM users WHERE role='teacher'";
} elseif ($role == "teacher") {
    $users_sql = "SELECT id, name FROM users WHERE role='student'";
}
$users_result = $conn->query($users_sql);
$users = [];
while ($row = $users_result->fetch_assoc()) {
    $users[] = $row;
}

// Send a new message
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["send_message"])) {
    $receiver_id = $_POST["receiver_id"];
    $message = $_POST["message"];

    $sql = "INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $receiver_id, $message);

    if ($stmt->execute()) {
        $success = "Message sent successfully.";
    } else {
        $error = "An error occurred while sending the message.";
    }
}

// Fetch sent and received messages
$messages = [];
$message_sql = "SELECT m.*, u.name AS sender_name 
                FROM messages m 
                JOIN users u ON m.sender_id = u.id 
                WHERE (m.sender_id=? OR m.receiver_id=?) 
                ORDER BY m.created_at ASC";
$stmt = $conn->prepare($message_sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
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

        .messages-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 600px;
            text-align: center;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .msg-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            transition: background-color 0.3s ease;
        }

        .msg-btn:hover {
            background-color: #2980b9;
        }

        .msg-logout {
            background-color: #e74c3c;
        }

        .msg-logout:hover {
            background-color: #c0392b;
        }

        .msg-success {
            color: #27ae60;
            margin-bottom: 15px;
        }

        .msg-error {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34495e;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        button[type="submit"] {
            background-color: #2ecc71;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #27ae60;
        }
        .messages {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
        }

        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .message.sent {
            background-color: #e3f2fd;
            text-align: right;
        }

        .message.received {
            background-color: #f0f4c3;
            text-align: left;
        }

        .message p {
            margin: 0;
        }

        .message span {
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="messages-container">
        <h2>Messages</h2>

        <!-- Send a new message -->
        <h3>Send a New Message</h3>
        <?php if (isset($success)) echo "<p class='msg-success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='msg-error'>$error</p>"; ?>
        <form method="post">
            <label for="receiver_id">👨‍🏫 Choose Recipient:</label>
            <select name="receiver_id" required>
                <option value="">-- Choose Recipient --</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= $user["id"] ?>"><?= $user["name"] ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="message" placeholder="Write your message here" required></textarea>
            <button type="submit" name="send_message">Send</button>
        </form>

        <!-- Display messages -->
        <h3>Messages</h3>
        <div class="messages">
            <?php foreach ($messages as $message): ?>
                <div class="message <?= ($message["sender_id"] == $user_id) ? 'sent' : 'received' ?>">
                    <p><strong><?= $message["sender_name"] ?>:</strong> <?= $message["message"] ?></p>
                    <span><?= $message["created_at"] ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Buttons at the bottom -->
        <a href="<?= ($role == 'student') ? 'student_dashboard.php' : 'teacher_dashboard.php' ?>" class="msg-btn">Back to Dashboard</a>
        <a href="logout.php" class="msg-btn msg-logout">Log Out</a>
    </div>
</body>
</html>