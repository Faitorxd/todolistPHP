<?php
    include 'conexion.php';
    $id = $_GET['id'];

    $sql = "SELECT * FROM task WHERE id = $id";

    $result =$conn->query($sql);
    $row = $result->fetch_assoc();
    


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="updateTask.php" method='POST'>
        <input type="text" placeholder="Ingresa la tarea" value="<?php echo $row['nombre'] ?>" name="nombreActualizar">
        <input type="text" placeholder="Ingresa los detalles" value="<?php echo $row['detalles'] ?>" name="detallesActualizar">
        <input type="hidden" value="<?php echo $row['id']?>" name='id'>
        <button>Actualizar</button>
    </form>
    
</body>
</html>