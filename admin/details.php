<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ROLE']) || $_SESSION['EMAIL'] == '' || $_SESSION['ROLE'] != 'admin')
	{
        header("Location: ../signin.php");
        die();
	}

    $vendorId = $_GET['venderId'];
    $query = " SELECT * FROM vendors WHERE venderId = '".$vendorId."' ";
    $result = mysqli_query($connection, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {

        $vendername = $row['name'];
        $venderemail = $row['email'];
        $venderphone = $row['phone'];
        $venderaadharnumber = $row['aadharnumber'];
        $venderaddress = $row['address'];
    }

    $query1 = " SELECT * FROM vendorprofile WHERE venderId = '".$vendorId."' ";
    $result1 = mysqli_query($connection,$query1);
    while ($row1 = mysqli_fetch_assoc($result1)) {

        $venderbusinessname = $row1['name'];
        $venderbusinessdescription = $row1['description'];
        $venderbusinesslocation = $row1['location'];
        $venderbusinessworkingSpecfication = $row1['workingSpecfication'];
        $venderbusinessphone = $row1['phone'];
        $venderbusinesscategorie = $row1['categorie'];
        $venderbusinessworkingcharges = $row1['workingcharges'];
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
            <h2>Vender Details</h2>
        </div>
        <div class="invoice-details">
            <p><strong>Vender ID:</strong> <?php echo $vendorId ?></p>
        </div>
        <div class="user-details">
            <h3>Vender Details:</h3>

            <div class="table-responsive">
                <table class="table text-start align-middle table-bordered table-hover mb-0">
                    <tbody>
                        <tr>
                            <td>Venser Name </td> <td><?php echo $vendername ?></td>
                        </tr>
                        <tr>
                            <td>Vender Email </td> <td><?php echo $venderemail ?></td>
                        </tr>
                        <tr>
                            <td>Vender Phone Number </td> <td><?php echo $venderphone ?></td>
                        </tr>
                        <tr>
                            <td>Vender Aadhar Number </td> <td><?php echo $venderaadharnumber ?></td>
                        </tr>
                        <tr>
                            <td>Vender Address </td> <td><?php echo $venderaddress ?></td>
                        </tr>

                        <tr>
                            <td>Vender Business Name </td> <td><?php echo $venderbusinessname ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business categorie </td> <td><?php echo $venderbusinesscategorie ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business Phone </td> <td><?php echo $venderbusinessphone ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business Working Charges </td> <td><?php echo $venderbusinessworkingcharges ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business Location </td> <td><?php echo $venderbusinesslocation ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business Description </td> <td><?php echo $venderbusinessdescription ?></td>
                        </tr>
                        <tr>
                            <td>Vender Business Working Specfication </td> <td><?php echo $venderbusinessworkingSpecfication ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="payment-button">
            <a href=".\" class="btn btn-warning">Back</a>
            <a href="tel:<?php echo $venderphone ?>" class="btn btn-primary">Make a call</a>
        </div>
    </div>

    <!-- Include Bootstrap JS and jQuery (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
