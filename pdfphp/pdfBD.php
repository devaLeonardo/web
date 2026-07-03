<?php

require('D:\ESCOM\4to-semestre\web\pdfphp\fpdf186\fpdf.php');
require_once('conexion.php');
class PDF extends FPDF{
        function header(){
            $this -> Image('C:\xampp\htdocs\webL\icono.png',85,5,23);
            $this -> Ln(30);
        }

        function footer(){
            $this -> setY(-20);
            $this -> SetFont('helvetica', 'B', '10');
            $this -> Cell(0,15,'Pagina '.$this->PageNo().'/{nb}',0,0,'C');
        }
    }

    $conexion = mysqli_connect($servidor, $usuario, $contrasena, $db);
    $sql="SELECT * FROM `estudiantes` WHERE `contra`='1255'";
    $resultado=mysqli_query($conexion,$sql);
    $estudiante=mysqli_fetch_array( $resultado);
    $datos="$estudiante[0] $estudiante[1] $estudiante[2]";


    
$pdf = new PDF();
$pdf->AliasNBPages();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0,10,$datos,1);
$pdf->Output();




?>