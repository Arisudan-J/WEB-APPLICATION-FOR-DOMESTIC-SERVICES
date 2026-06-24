
<?php
    include('../database/database.php');

// Check if the form was submitted
if (isset($_POST['signin'])) {
    // Retrieve user input data from the form

    echo "<pre>";
    print_r($_FILES['image']);
    echo "</pre>";

    $filename = $_FILES['image']['name'];
    $filesize = $_FILES['image']['size'];
	$tmpname = $_FILES['image']['tmp_name'];
	$error = $_FILES['image']['error'];


    if ($error === 0) {
        $img_ex = pathinfo($filename, PATHINFO_EXTENSION);
		$img_ex_lc = strtolower($img_ex);

        $allowed_exs = array("jpg", "jpeg", "png"); 

		if (in_array($img_ex_lc, $allowed_exs)) {

            $Id = $_GET['Id'];
            $name = $_POST['name'];
            $description  = $_POST['description'];
            $location = $_POST['location'];
            $workingSpecfication = $_POST['workingSpecfication'];
            $phone = $_POST['phone'];
            $categorie = $_POST['categorie'];

            $new_img_name = uniqid("img-", true).'.'.$name.'.jpg';
            $img_upload_path = '../../files/vender/'.$new_img_name;
            move_uploaded_file($tmpname, $img_upload_path);



        $sql = "update vendorprofile set 
        name= '".$name."', 
        description = '".$description."', 
        location= '".$location."', 
        workingSpecfication= '".$workingSpecfication."', 
        phone= '".$phone."',
        image = '".$new_img_name."',
        categorie = '".$categorie."'
        where venderId='".$Id."'";

        
        // Execute the SQL query (you should use prepared statements for security)
        if ( mysqli_query($connection, $sql)) {
            // Registration successful
                // echo '<script>alert("Registration successful!");</script>';
                header("Location: ../updateProfile.php");
                exit();
        } else {
            // Registration failed
            echo "Error: " . mysqli_error($connection);
        }
    }
    }
}
    // Close the database connection
    mysqli_close($connection);


?>
