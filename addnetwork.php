<?php
require 'config.php'; // Ensure this file connects to the database

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize inputs
    $Equipment_Id = htmlspecialchars($_POST['Equipment_Id']);
    $Type = htmlspecialchars($_POST['Type']);
    $Ip_Address = htmlspecialchars($_POST['Ip_Address']);
    $Status = htmlspecialchars($_POST['Status']);
    $Comment = htmlspecialchars($_POST['Comment']);
    $Lab_ID = htmlspecialchars($_POST['Lab_ID']);

    // Prepare the SQL statement with placeholders
    $sql = "INSERT INTO networks (Equipment_Id, Type, Ip_Address, Status, Comment, Lab_ID) 
            VALUES (?, ?, ?, ?, ?, ?)";

    try {
        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);

        // Bind the parameters to the SQL query
        $stmt->bind_param("ssssss", $Equipment_Id, $Type, $Ip_Address, $Status, $Comment, $Lab_ID);

        // Execute the query
        $stmt->execute();

        // Redirect to backup.php with a query parameter to indicate successful addition
        header("Location: backup.php?status=added");
        exit; // Always call exit after header redirect
    } catch (Exception $e) {
        // Error handling if the query fails
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}

// Fetch all data from the `networks` table
$data = [];
try {
    // Query to retrieve all networks data
    $result = $conn->query("SELECT * FROM networks");

    if ($result->num_rows > 0) {
        // Fetch the rows and store them in an array
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
} catch (Exception $e) {
    // Error handling for fetching data
    echo "<p style='color: red;'>Error fetching data: " . $e->getMessage() . "</p>";
}
?>
