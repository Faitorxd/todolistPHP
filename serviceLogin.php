<?php
    include 'conexion.php';

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$password'";

    $result = $conn->query($sql);

    if($result->num_rows < 1){
        echo "<script>alert('Usuario no encontrado'); window.location.href = 'loginPage.php'</script>";
    }else{
        header('Location: dasboardList.php');
    }


?>