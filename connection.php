<?php
$servername ="Localhost";
$username ="root";
$password ="";
$database ="employee information";

$conn = mysqli_connect($servername,$username,$password,$database);

if(!$conn){
    dia("connection failed:" . mysqli_connect_error());
}


?>