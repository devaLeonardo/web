<?php

require('E:\ESCOM\4to-semestre\web\pdfphp\fpdf186\fpdf.php');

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



$pdf = new PDF();
$pdf->AliasNBPages();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0,10,'Este es mi primer PDF',1);



// Ruta automatica a descargas
$descargas = getenv("USERPROFILE") . "\\Downloads\\"; //getenv devuelve C:\Usuers\nombre 
// Nombre automatico para el archivo
$archivo = "reporte_" . date("Ymd_His") . ".pdf";
// Guardar PDF
$pdf->Output('F', $descargas . $archivo);

echo "PDF guardado en: " . $descargas . $archivo;
?>