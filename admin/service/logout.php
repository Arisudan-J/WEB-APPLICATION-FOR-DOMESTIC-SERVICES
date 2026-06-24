<?php 
session_start();
unset($_SESSION['EMAIL']);
unset($_SESSION['ROLE']);
header("location: ../../signin.php");
die();
?> 