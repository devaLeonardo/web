<?php

session_start();
$_SESSION["alumnos"]="Leonardo";
$_SESSION["boleta"]="202225653";
$alumno=$_SESSION["alumnos"];
$boleta=$_SESSION["boleta"];


echo "hola $alumno, tu numero de boleta es: $boleta";
echo "<a href='sesion2.php'>ir a sesion 2</a>";


?>