<?php
session_start(); // Start the session

include 'config.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // SQL query to fetch the user with the given email
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check if the password is correct
        if (password_verify($password, $row['password'])) {
            // Login successful, no session data is needed for the redirection
            // Redirect to backup.php (lab incharge dashboard)
            header("Location: backup.php");
            exit(); // Ensure the rest of the script doesn't execute after the redirect
        } else {
            // If the password is incorrect
            echo "Invalid password.";
        }
    } else {
        // If no user is found with the provided email
        echo "No user found with this email.";
    }

    // Close the database connection
    $conn->close();
}
?>
