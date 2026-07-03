<?php
session_start();
    if(isset($_SESSION["empleado"])){
        $empleado=$_SESSION["empleado"];
        echo "<h1>BIENVENIDO ADMIN</h1>";
        echo "<a href='cerrarSesion.php?numEmp=$empleado'>Cerrar sesion</a>";
    }else{
        header("location: login.php");
    }

?>