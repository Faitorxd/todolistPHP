<?php
    include 'conexion.php';

    $tarea = $_POST['tarea'];
    $detalles = $_POST['detalles'];

    $sql = "INSERT INTO task (nombre , detalles) VALUES ('$tarea' , '$detalles')";

    if($conn->query($sql) == true){
        echo "<script>alert('Tarea agregada correctamente'); window.location.href = 'dasboardList.php'</script>";
    }
    else{
        echo "<script>alert('Error al agregar la tarea'); window.location.href = 'dasboardList.php'</script>";
    }


    


?>