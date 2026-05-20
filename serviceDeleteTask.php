<?php
 include 'conexion.php';

 $id = $_GET['id'];

 $sql = "DELETE FROM task WHERE id = $id";

    $conn->query($sql);

    header("location:dasboardList.php");

?>