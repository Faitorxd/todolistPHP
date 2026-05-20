<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "todolist";

$conn = new mysqli($host,$user,$password,$db);

if($conn->connect_error){
    die("Error en la conexion:". $conn->connect_error);
}



?>