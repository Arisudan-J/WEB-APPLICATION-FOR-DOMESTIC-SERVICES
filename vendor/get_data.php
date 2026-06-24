<?php
// Connect to your MySQL database
$mysqli = new mysqli("localhost", "root", "", "psg4");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if (isset($_POST['latitude']) && isset($_POST['longitude']) && isset($_POST['venderId'])) 
{
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $venderId = $_POST['venderId']; // Replace with the appropriate username or user identifier


        // If a record exists, update the existing record
        $updateQuery = "UPDATE vendors SET latitude = ?, longitude = ? WHERE venderId = ?";
        $updateStmt = $mysqli->prepare($updateQuery);
        $updateStmt->bind_param("dds", $latitude, $longitude, $venderId);

        if ($updateStmt->execute()) {
            echo "Location updated in the database successfully 1.";
        } else {
            echo "Error updating location in the database: " . $updateStmt->error;
        }

        // $updateStmt->close();
    }

// $mysqli->close();
?>
