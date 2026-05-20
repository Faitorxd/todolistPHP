<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bienvenido</h1>
    <form action="serviceCreateTask.php" method='POST'>
        <input type="text" name="tarea" placeholder='Ingresa una tarea' require>
        <textarea name='detalles' placeholder='Ingresa los detalles de la tares' rows='3' cols='50'></textarea>
        <button>Agregar</button>
    </form>

    <div>
        <ul>
            <?php
                include 'conexion.php';

                $sql = "SELECT * FROM task";

                $result = $conn->query($sql);
            
                while($row = $result->fetch_assoc()){
                    echo "<li>".$row['nombre'].": " .$row['detalles'] . "<a href='serviceDeleteTask.php?id=".$row['id']."'>Eliminar</a>"."<a href='serviceUpdateTask.php?id=".$row['id']."'>Editar</a>"."</li>";
                }


            ?>
        </ul>
    </div>
</body>
</html>