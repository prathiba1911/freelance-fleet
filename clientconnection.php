<?php

$hostname = "localhost";
$username = "root";
$password = "";
$db = "fleet";

$con = mysqli_connect($hostname,$username,$password,$db);

if(!$con){ 
    echo"connection failed";
}
?>