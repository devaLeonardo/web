<?php
$nombre = $_GET["nombre"];
$ap = $_GET["paterno"];
$am = $_GET["materno"];
$bol = $_GET["boleta"];
$email = $_GET["correo"];
$pass= $_GET["pass"];

echo "mi nombre es <em style='color: red'>$nombre $ap $am</em>  con boleta $bol y correo $email y mi contraseña es $pass";


?>