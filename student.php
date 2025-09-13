<?php
session_start(); // Start the session
require 'config.php'; // Database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Get the logged-in student's ID from the session
$student_id = $_SESSION['user_id']; // Get student ID from session

// Fetch student details using the student ID
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

// Fetch notifications for the student
$notification_sql = "SELECT * FROM notifications WHERE receiver_id = ? OR receiver_id IS NULL ORDER BY created_at DESC";
$notification_stmt = $conn->prepare($notification_sql);
$notification_stmt->bind_param("i", $student_id);
$notification_stmt->execute();
$notifications = $notification_stmt->get_result();

// Handle notification deletion
if (isset($_GET['delete_notification'])) {
    $notification_id = $_GET['delete_notification'];
    $delete_sql = "DELETE FROM notifications WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $notification_id);
    $delete_stmt->execute();

    // Refresh page after deletion
    header("Location: student.php");
    exit();
}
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
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Navbar */
        nav {
            background-color: #333;
            padding: 10px 0;
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: space-around;
        }

        nav ul li {
            display: inline-block;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 18px;
        }

        nav ul li a:hover {
            background-color: #575757;
        }

        /* Profile Page Styles */
        .profile-info {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            width: 80%;
        }

        .profile-info h2 {
            font-size: 24px;
            color: #333;
        }

        .profile-info p {
            font-size: 18px;
            color: #555;
        }

        /* View Notifications Button */
        .view-notifications-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .view-notifications-btn:hover {
            background-color: #45a049;
        }

        /* Notifications Styles */
        .notifications {
            list-style: none;
            padding: 0;
        }

        .notifications li {
            background-color: #fff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notifications li strong {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Clear Button */
        .clear-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .clear-btn:hover {
            background-color: #d32f2f;
        }

        /* Responsive Design */
        @media screen and (max-width: 768px) {
            .profile-info {
                text-align: center;
            }

            .view-notifications-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav>
    <ul>
        <li><a href="#dashboard">Dashboard</a></li>
        <li><a href="#profile">Profile</a></li>
        <li><a href="#notifications">View Notifications</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<!-- Main Container -->
<div class="container">
    <h1>Welcome to Your Dashboard</h1>

    <!-- Profile Section -->
    <div id="profile" class="profile-info">
        <h2>Welcome, <?php echo $student['name']; ?>!</h2>
        <!-- <p><strong>Roll No:</strong> <?php echo $student['roll_no']; ?></p> -->
        <p><strong>Email:</strong> <?php echo $student['email']; ?></p>
        <button class="view-notifications-btn" onclick="window.location.href='#notifications'">View Notifications</button>
    </div>

    <!-- Notifications Section -->
    <div id="notifications" class="notifications">
        <h2>Your Notifications</h2>
        <?php
        if ($notifications->num_rows > 0) {
            while ($notification = $notifications->fetch_assoc()) {
                echo "<li><div><strong>Sender:</strong> Lab Incharge<br><strong>Message:</strong> " . $notification['message'] . "<br><strong>Sent on:</strong> " . $notification['created_at'] . "</div>";
                echo "<button class='clear-btn' onclick='window.location.href=\"?delete_notification=" . $notification['id'] . "\"'>Clear</button></li>";
            }
        } else {
            echo "<li>No notifications</li>";
        }
        ?>
    </div>
</div>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
