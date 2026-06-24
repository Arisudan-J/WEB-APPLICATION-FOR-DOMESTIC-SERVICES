<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ROLE']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'admin')
	{
        header("Location: ../signin.php");
        die();
	}

    $userId = $_GET['userId'];
    $query = " SELECT * FROM users WHERE userid = '".$userId."' ";
    $result = mysqli_query($connection, $query);

    while ($row = mysqli_fetch_assoc($result)) {

        $userName = $row['userName'];
        $userEmail = $row['userEmail'];
        $userPhoneNumber = $row['userPhoneNumber'];
        $userAddress = $row['userAddress'];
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
            <h2>User Details</h2>
        </div>
        <div class="invoice-details">
            <p><strong></strong></p>
        </div>
        <div class="user-details">
            <h3>User Details:</h3>

            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered table-hover mb-0">
                    <tbody>
                    <tr>
                            <td>User ID </td> <td><?php echo $userId ?></td>
                        </tr>
                        <tr>
                            <td>User Name </td> <td><?php echo $userName ?></td>
                        </tr>
                        <tr>
                            <td>User Email </td> <td><?php echo $userEmail ?></td>
                        </tr>
                        <tr>
                            <td>User Phone Number </td> <td><?php echo $userPhoneNumber ?></td>
                        </tr>
                        <tr>
                            <td>User Address </td> <td><?php echo $userAddress ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="payment-button">
            <a href=".\" class="btn btn-warning">Back</a>
            <a href="tel:<?php echo $userPhoneNumber ?>" class="btn btn-primary">Make a call</a>
        </div>
    </div>

    <!-- Include Bootstrap JS and jQuery (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
