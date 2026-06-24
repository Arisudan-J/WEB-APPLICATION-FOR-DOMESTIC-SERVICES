
<?php
    include('../database/database.php');

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve user input data from the form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // TODO: Implement proper validation and security checks on user input

    // Check if the email address already exists in the database
    $checkEmailQuery = "SELECT email FROM login WHERE email = '$email'";
    $result = mysqli_query($connection, $checkEmailQuery);

    if (mysqli_num_rows($result) > 0) {
        // Email address is already taken
        echo "Email address is already in use. Please choose another email.";
    } else {
        // Email address is not taken, proceed with registration

        // Insert the user's data into the database
        $sql = "INSERT INTO users (userName, userEmail, password, userPhoneNumber, userAddress, latitude, longitude)
                VALUES ('$username', '$email', '$password', '$phone', '$address', '$latitude', '$longitude')";

        $sql1 = "INSERT INTO login (email, password, role)
        VALUES ('$email', '$password','user')";

        // Execute the SQL query (you should use prepared statements for security)
        if (mysqli_query($connection, $sql) && mysqli_query($connection, $sql1)) {
            // Registration successful
                // echo '<script>alert("Registration successful!");</script>';
                header("Location: ../signin.php");
                exit();
        } else {
            // Registration failed
            echo "Error: " . mysqli_error($connection);
        }
    }

    // Close the database connection
    mysqli_close($connection);
}
?>
