<?php

include 'conexion.php';
$id = $_POST['id'];
$nombre= $_POST['nombreActualizar'] ;
$detalles= $_POST['detallesActualizar'];

$sql = "UPDATE task SET nombre = '$nombre' , detalles = '$detalles' WHERE id = $id";

if($conn->query($sql) == true){
    echo '<script> alert("Se ha actualizado el dato") </script>';
    header('Location: dasboardList.php');
}else{
    echo '<script> alert("No se ha podido actualizar el dato") </script>';
    header('Location:dasboardList.php');
}



?>