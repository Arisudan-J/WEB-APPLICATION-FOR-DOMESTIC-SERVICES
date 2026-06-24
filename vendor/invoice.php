<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ID']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'vender')
	{
        header("Location:signin.php");
        die();
	}

    $bookingId = $_GET['id'];
    $query = " SELECT * FROM bookings WHERE id = '".$bookingId."' ";
    $result = mysqli_query($connection,$query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $serviceType = $row['serviceType'];
        $serviceDate = $row['serviceDate'];
        $serviceTime = $row['serviceTime'];
        $notes = $row['notes'];
        $payment = $row['payment'];
        $razorpay_payment_id = $row['razorpay_payment_id'];

        $userId = $row['userId'];
        $venderId = $row['venderId'];
    }

    $query1 = " SELECT * FROM users WHERE userId = '".$userId."' ";
    $result1 = mysqli_query($connection,$query1);
    while ($row1 = mysqli_fetch_assoc($result1)) {
        $userEmail = $row1['userEmail'];
        $userPhoneNumber = $row1['userPhoneNumber'];
        $userName = $row1['userName'];
        $latitude = $row1['latitude'];
        $longitude = $row1['longitude'];
    }

    $query3 = " SELECT * FROM website ";
    $result3 = mysqli_query($connection,$query3);
    while ($row3 = mysqli_fetch_assoc($result3)) {

        $websiteCharge = $row3['website-charge'];
        $tax = $row3['tax-present'];
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Include Razorpay JavaScript library -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!-- Custom CSS for the invoice -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .invoice-header h2 {
            color: #007bff;
        }
        .invoice-details {
            margin-bottom: 30px;
        }
        .invoice-details p {
            margin: 5px 0;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .invoice-total {
            text-align: right;
            font-size: 18px;
            margin-top: 20px;
        }
        .payment-button {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container invoice-container mt-5">
        <div class="invoice-header">
            <h2>Booking Details</h2>
        </div>
        <div class="invoice-details">
            <p><strong>Payment ID:</strong> <?php echo $razorpay_payment_id ?></p>
        </div>
        <div class="user-details">
            <h3>User Details:</h3>
            <p><strong>Service Type:</strong> <?php echo $serviceType ?></p>
            <p><strong>Service Date:</strong> <?php echo $serviceDate ?></p>
            <p><strong>Service Time:</strong> <?php echo $serviceTime ?></p>
            <p><strong>Additional Notes:</strong> <?php echo $notes ?></p>
            <p><strong>Customer Name:</strong> <?php echo $userName ?></p>
            <p><strong>Customer Email:</strong> <?php echo $userEmail ?></p>
            <p><strong>Customer Phone:</strong> <?php echo $userPhoneNumber ?></p>
        </div>
        
        <div class="payment-button">
            <a href="bookings.php" class="btn btn-warning">Back</a>
            <a href="" class="btn btn-primary">Location</a>
            <a href="tel:<?php echo $userPhoneNumber?>" class="btn btn-primary">Make a call</a>
        </div>
    </div>

    <!-- Include Bootstrap JS and jQuery (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function updateLocation() {
        if ("geolocation" in navigator) {
            navigator.geolocation.getCurrentPosition(function (position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;
                var id = <?php echo $_SESSION['ID']?>;
                console.log(latitude);
                console.log(longitude);
                console.log(id);

                // Now, you can send this location data to your server-side PHP script to insert it into the database.
                // You can use AJAX to send an HTTP POST request to your PHP script.

                // Example using jQuery for AJAX (you need to include jQuery library):
                $.ajax({
                    type: "POST",
                    url: "get_data.php", // Replace with your PHP script URL
                    data: { latitude: latitude, longitude: longitude, venderId: id },
                    success: function (response) {
                        console.log("Location added to the database successfully");
                    },
                    error: function (error) {
                        console.error("Error adding location to the database");
                    }
                });
            });
        } else {
            console.error("Geolocation is not available in this browser.");
        }
    }
    updateLocation();
    setInterval(updateLocation, 10000);
    </script>
</body>
</html>
