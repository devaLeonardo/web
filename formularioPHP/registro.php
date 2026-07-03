<?php
    $servidor = "localhost";
    $usuario = "root";
    $contrasena = "";
    $db = "alumnos";
    
    $conexion = mysqli_connect($servidor, $usuario, $contrasena, $db);
    
    $nombre = $_POST['nombre'];
    $apePaterno = $_POST['paterno'];
    $apeMaterno = $_POST['materno'];
    $bol = $_POST['boleta'];
    $correo = $_POST['correo'];
    $contra = $_POST['pass'];

    $sql = "INSERT INTO estudiantes(nombre, paterno, materno, correo, boleta, contra) 
    VALUES ('$nombre','$apePaterno','$apeMaterno','$bol','$correo','$contra')";
    $consulta = mysqli_query($conexion, $sql);
?>