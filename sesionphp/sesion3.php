<?php

session_start();
$alumno=$_SESSION["alumnos"];
$boleta=$_SESSION["boleta"];
$ua=$_SESSION["escuela"];

echo "hola soy $alumno, con numero de boleta $boleta, en la escuela $ua";

unset($_SESSION["escuela"]);
echo "<br><a href='sesion4.php'>ir a sesion 4</a>";







?>