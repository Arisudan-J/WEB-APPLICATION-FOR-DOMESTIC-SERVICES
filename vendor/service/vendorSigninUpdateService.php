
<?php
    include('../database/database.php');

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve user input data from the form

    $Id = $_GET['Id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $aadharnumber = $_POST['aadharnumber'];
    $businessname = $_POST['businessname'];
    $businesslocation = $_POST['businesslocation'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];



        $sql = "update vendors set 
        name= '".$name."', 
        email = '".$email."', 
        phone= '".$phone."', 
        aadharnumber= '".$aadharnumber."', 
        address= '".$address."', 
        businessname= '".$businessname."',
        businesslocation= '".$businesslocation."',
        latitude= '".$latitude."', 
        longitude= '".$longitude."'
        where venderId='".$Id."'";

        
        // Execute the SQL query (you should use prepared statements for security)
        if ( mysqli_query($connection, $sql)) {
            // Registration successful
                // echo '<script>alert("Registration successful!");</script>';
                header("Location: ../updateInfo.php");
                exit();
        } else {
            // Registration failed
            echo "Error: " . mysqli_error($connection);
        }
    }

    // Close the database connection
    mysqli_close($connection);

?>
