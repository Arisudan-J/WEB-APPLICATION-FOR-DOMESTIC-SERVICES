<?php 
session_start();
unset($_SESSION['ID']);
unset($_SESSION['EMAIL']);
unset($_SESSION['ROLE']);
header("location: ../index.php");
die();
?> 