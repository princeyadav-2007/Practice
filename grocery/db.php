<?php
$Sever = "localhost";
$user = "root";
$pass = "";
$bd_name = "freshcart_db";

$conn = new mysqli($Sever,$user,$pass,$bd_name);
if($conn->connect_error){
    echo"Connection Failed Due to ".$conn->connect_error;
}
