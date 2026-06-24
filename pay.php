<?php 
	include('database/database.php');
	session_start();
    if(empty($_SESSION['ID']) || $_SESSION['EMAIL'] == '')
	{
        header("Location:signin.php");
        die();
	}
    
    $query = " SELECT * FROM website ";
    $result = mysqli_query($connection,$query);
    while($data = mysqli_fetch_assoc($result))
    {
        $websiteCharge = $data['website-charge'];
        $taxPresent  = $data['tax-present'];
    }


    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Retrieve user input data from the form
        $serviceType = $_POST['service-type'];
        $serviceDate = $_POST['service-date'];
        $serviceTime = $_POST['service-time'];
        $additionalNotes = $_POST['additional-notes'];
        $customerName = $_POST['customer-name'];
        $customerEmail = $_POST['customer-email'];
        $customerPhone = $_POST['customer-phone'];
        $venderid = $_POST['venderid'];
        $workingcharges = $_POST['workingcharges'];
        $vendername = $_POST['vendername'];
        $userid = $_POST['userid'];
    }
    $taxs = ($taxPresent / 100) * $workingcharges;
    $total = $workingcharges + $websiteCharge + $taxs;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>payment</title>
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
    <div class="container invoice-container">
        <div class="invoice-header">
            <h2>Payment for Booking</h2>
        </div>
        <div class="invoice-details">
        </div>
        <div class="user-details">
            <h3>User Details:</h3>
            <p><strong>Service Type : </strong><?php echo $serviceType ?></p>
            <p><strong>Service Date : </strong><?php echo $serviceDate ?></p>
            <p><strong>Service Time : </strong><?php echo $serviceTime ?></p>
            <p><strong>Additional Notes : </strong><?php echo $additionalNotes ?></p>
            <p><strong>Customer Name : </strong><?php echo $customerName ?></p>
            <p><strong>Customer Email : </strong><?php echo $customerEmail ?></p>
            <p><strong>Customer Phone : </strong><?php echo $customerPhone ?></p>
        </div>
        <table class="table table-striped invoice-table">
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Service Cost</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $serviceType ?></td>
                    <td><?php echo $workingcharges ?></td>
                </tr>
            </tbody>
        </table>
        <table class="table table-striped invoice-table">
            <thead>
                <tr>
                    <th>Booking Charge</th>
                    <th>Tax</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $websiteCharge ?></td>
                    <td><?php echo $taxs ?></td>
                </tr>
            </tbody>
        </table>
        <div class="invoice-total">
            <p><strong>Total:</strong><?php echo $total ?></p>
        </div>
        <!-- Razorpay Payment Button -->
        <div class="payment-button">
            <button class="btn btn-primary" id="payButton">Pay Now</button>
        </div>
    </div>

    <!-- Razorpay Integration Script -->
    <script>
        var options = {
            key: 'rzp_test_HRI9Om4uoAYeP4', // Replace with your actual Razorpay key
            amount: <?php echo $total * 100 ?>, // Amount in paisa (e.g., 47500 paisa = 475.00 USD)
            currency: 'INR',
            name: '<?php echo "HOMESERVICE" ?>',
            description: '<?php echo "serviceType : {$serviceType} - customerId : {$userid}  - customerName : {$customerName} - customerEmail : {$customerEmail} - customerPhone : {$customerPhone} - venderid : {$venderid} - vendername : {$vendername}" ?>',
            handler: function(response) {
                alert('Payment successful. Payment ID: ' + response.razorpay_payment_id);

                // Make an AJAX request to handle payment and booking details saving
                $.ajax({
                    type: "POST",
                    url: "service/paymentService.php",
                    data: {
                        payment_id: response.razorpay_payment_id,
                        serviceType: "<?php echo $serviceType ?>",
                        serviceDate: "<?php echo $serviceDate ?>",
                        serviceTime: "<?php echo $serviceTime ?>",
                        additionalNotes: "<?php echo $additionalNotes ?>",
                        customerName: "<?php echo $customerName ?>",
                        customerPhone: "<?php echo $customerPhone ?>",
                        userid: "<?php echo $userid ?>",
                        total: "<?php echo $total ?>",
                        venderid: "<?php echo $venderid ?>"
                    },
                    success: function(data) {
                        // Handle the response from the server (e.g., display a success message)
                        console.log(data);
                    },
                    error: function() {
                        // Handle errors if the server request fails
                        alert('An error occurred while saving payment and booking details.');
                    }
                });

                window.location.href = 'userIndex.php';

                
            }
        };

        var rzp = new Razorpay(options);

        document.getElementById('payButton').onclick = function() {
            rzp.open();
        };
    </script>

    <!-- Include Bootstrap JS and jQuery (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
