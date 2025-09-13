<?php
session_start(); // Start the session

include 'config.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Login successful, store user data in session
            $_SESSION['user_id'] = $row['id']; // Store user ID in session
            $_SESSION['user_name'] = $row['name']; // Store user name in session
            $_SESSION['user_role'] = $row['role']; // Store user role (student, admin, etc.)

            // Redirect to student.php page after login
            header("Location: student.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with this email.";
    }

    $conn->close();
}
?>
