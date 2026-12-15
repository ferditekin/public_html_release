<?php
// Load autoloader (using Composer)
//require __DIR__ . '/home/ferditekin/public_html/tests/pdf/vendor/autoload.php';
require_once ('/home/ferditekin/public_html/tests/pdf/vendor/autoload.php');
//require '/vendor/autoload.php';
$pdf = new TCPDF();                 // create TCPDF object with default constructor args
$pdf->AddPage();                    // pretty self-explanatory
$pdf->Write(1, 'Hello world');      // 1 is line height

$pdf->Output('hello_world.pdf');    // send the file inline to the browser (default).

?>