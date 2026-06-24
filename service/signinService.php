<?php

include('../database/database.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) 
{

    $userEmail = mysqli_real_escape_string($connection,$_POST['userEmail']);
    $userPassword = mysqli_real_escape_string($connection,$_POST['userPassword']);

    $checkQuery = "select * from users where userEmail='$userEmail' && password='$userPassword'";
    $result = mysqli_query($connection, $checkQuery);

    if (mysqli_num_rows($result) > 0) 
    {     
        //mysqli_num_rows($result) this is used to how many numbers of row selected
        $data = mysqli_fetch_assoc($result);   //  get the data from sql
        $userRole = $data['role'];

        if ($userRole == 'user')
        {
            $_SESSION['ID'] = $data['userId'];
            $_SESSION['EMAIL'] = $data['userEmail'];
            $_SESSION['ROLE'] = $data['role'];
            header("location: ../userIndex.php");
            exit();
        }
    }
    else
    {
        $checkQuery1 = "select * from login where email='$userEmail' && password='$userPassword'";
        $result1 = mysqli_query($connection, $checkQuery1);
        if(mysqli_num_rows($result1) > 0)
        {
            $data1 = mysqli_fetch_assoc($result1);   //  get the data from sql
            $role = $data1['role'];
            if($role == 'admin')
            {
                $_SESSION['EMAIL'] = $data1['email'];
                $_SESSION['ROLE'] = $data1['role'];
                header("location: ../admin/index.php");
                exit();
            }
            else
            {
                $checkQuery2 = "select * from vendors where email='$userEmail' && password='$userPassword'";
                $result2 = mysqli_query($connection, $checkQuery2);
                if(mysqli_num_rows($result2) > 0)
                {
                    $data2 = mysqli_fetch_assoc($result2);   //  get the data from sql
                    $role = $data2['role'];
                    if($role == 'vender')
                    {
                        $_SESSION['ID'] = $data2['venderId'];
                        $_SESSION['EMAIL'] = $data2['email'];
                        $_SESSION['ROLE'] = $data2['role'];
                        header("location: ../vendor/index.php");
                        exit();
                    }
                }
                else
                {
                    header("location: ../index.php");
                }
            }
        }
    }
}
?>