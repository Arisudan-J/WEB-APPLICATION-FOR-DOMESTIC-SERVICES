<?php

include('../database/database.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $userEmail = mysqli_real_escape_string($connection,$_POST['userEmail']);
    $userPassword = mysqli_real_escape_string($connection,$_POST['userPassword']);

    $checkQuery = "select * from vendors where email='$userEmail' && password='$userPassword'";
    $result = mysqli_query($connection, $checkQuery);

    if (mysqli_num_rows($result) > 0) {     //mysqli_num_rows($result) this is used to how many numbers of row selected
        $data = mysqli_fetch_assoc($result);   //  get the data from sql

        $_SESSION['ID'] = $data['venderId'];
        $_SESSION['EMAIL'] = $data['email'];
        $_SESSION['USERROLE'] = $data['role'];
        $userRole = $data['role'];

        if ($userRole == 'admin')
        {
            header("location: ../admin/index.php");
            exit();
        }
        elseif ($userRole == 'vendor')
        {
            header("location: ../index.php");
            exit();
        }
        elseif($userRole == 'user')
        {
            header("location: ../index.php");
            exit();
        }
        else
        {
            header("location: ../index.php");
            exit();
        }

    }

}



?>