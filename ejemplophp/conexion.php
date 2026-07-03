<?php

$conexion= mysqli_connect("localhost","root","","usuario"); #servidor, usuario, contraseña, BD
#$insert="INSERT INTO `alumno` (`nombre`, `aPaterno`, `aMaterno`, `boleta`, `correo`, `contra`) 
          # VALUES ('Gustavo', 'Rojo', 'Hernadez', '0000000005', 'gustavin@gmail.com', '555888')";
#$sql = "SELECT * FROM alumno"; #consulta


#$resultado=mysqli_query($conexion,$sql); #Ejecutar consulta FUNCION QUERY (conexion, consulta)
#$resultadoInsert=mysqli_query($conexion,$insert);


#$numFilasResult=mysqli_num_rows($resultado);#mostramos resultados

$select = "SELECT * FROM  alumno WHERE nombre= 'Gustavo'";
$resultado=mysqli_query($conexion,$select);
$alumno= mysqli_fetch_array($resultado);
$datos = "$alumno[0]-$alumno[1]-$alumno[2]-$alumno[3]"; 
echo $datos;


#echo "tenemos $numFilasResult registros en la tabla alumno";


?>