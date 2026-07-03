<?php
session_start();
$resultado=1;
    if(){
        $_SESSION["empleado"]="123";
        header("location:admin.php");
    }else{
        header("location:login.php");
    }






?>