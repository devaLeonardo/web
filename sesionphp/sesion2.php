<?php

session_start();
$alumno= $_SESSION["alumnos"];
echo $alumno;
$ua= $_SESSION["escuela"]="ESCOM";

echo "<br><a href='sesion3.php'>ir a sesion 3</a>";


?>