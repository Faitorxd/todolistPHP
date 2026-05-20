<?php
    include 'conexion.php';

    $email = $_POST['email'];
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];

    if($pass1 != $pass2){
        echo "<script> alert('Las contraseña no coinciden'); window.location='index.php'</script>";
    }else{
        echo "Contraseña coincide";
    }

    $sql = "INSERT INTO user (email , password) VALUES ('$email' , '$pass1')";
    
    if($conn->query($sql) == true ){
        echo "<script> alert('Registro exitoso'); window.location='loginPage.php'</script>";
    }else{
        echo "<script> alert('Error al registrar el usuario'); window.location='index.php'</script>"; 
    }


?>