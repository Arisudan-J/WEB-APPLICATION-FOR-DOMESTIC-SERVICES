
<?php
    include('../database/database.php');

// Check if the form was submitted
if (isset($_POST['signin'])) {
    // Retrieve user input data from the form

    echo "<pre>";
    print_r($_FILES['categorie-image']);
    echo "</pre>";

    $filename = $_FILES['categorie-image']['name'];
    $filesize = $_FILES['categorie-image']['size'];
	$tmpname = $_FILES['categorie-image']['tmp_name'];
	$error = $_FILES['categorie-image']['error'];


    if ($error === 0) {
        $img_ex = pathinfo($filename, PATHINFO_EXTENSION);
		$img_ex_lc = strtolower($img_ex);

        $allowed_exs = array("jpg", "jpeg", "png"); 

		if (in_array($img_ex_lc, $allowed_exs)) {

            $name = $_POST['categorie-name'];

            $new_img_name = uniqid("img-", true).'.'.$name.'.jpg';
            $img_upload_path = '../../files/categories/'.$new_img_name;
            move_uploaded_file($tmpname, $img_upload_path);



        $sql = "INSERT INTO categories(name, image)VALUES('$name', '$new_img_name')";

        
        // Execute the SQL query (you should use prepared statements for security)
        if ( mysqli_query($connection, $sql)) {
            // Registration successful
                // echo '<script>alert("Registration successful!");</script>';
                header("Location: ../categories.php");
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
