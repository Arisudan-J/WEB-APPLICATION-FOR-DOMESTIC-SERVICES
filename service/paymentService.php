<?php
// Include the database connection file
include('../database/database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_id'])) {
    // Retrieve payment and booking details from the AJAX request
    $payment_id = $_POST['payment_id'];
    $serviceType = $_POST['serviceType'];
    $serviceDate = $_POST['serviceDate'];
    $serviceTime = $_POST['serviceTime'];
    $additionalNotes = $_POST['additionalNotes'];
    $customerName = $_POST['customerName'];
    $customerPhone = $_POST['customerPhone'];
    $userid = $_POST['userid'];
    $total = $_POST['total'];
    $venderid = $_POST['venderid'];

    // Insert payment and booking details into the "bookings" table
    $sql = "INSERT INTO bookings (serviceType, serviceDate, serviceTime, notes, name, phone, userId, payment, razorpay_payment_id, venderId)
            VALUES ('$serviceType', '$serviceDate', '$serviceTime', '$additionalNotes', '$customerName', '$customerPhone', '$userid', '$total', '$payment_id', '$venderid')";

    if (mysqli_query($connection, $sql)) {
        // Payment and booking details were successfully saved
        echo "Payment and booking details saved successfully!";
        
    } else {
        // There was an error while saving payment and booking details
        echo "Error: " . mysqli_error($connection);
    }
} else {
    // Invalid request
    echo "Invalid request";
}
?>
