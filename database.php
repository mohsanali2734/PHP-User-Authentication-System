<?php
$hostuser="localhost";
$dbuser="root";
$dbpassword="";
$dbname="login-register";
$conn = mysqli_connect($hostuser,$dbuser ,$dbpassword ,$dbname);
if(!$conn){
    die("something went wrong");
}
?>