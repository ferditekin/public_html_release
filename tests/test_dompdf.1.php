<?php

$html = '<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <style>
        @page {
            margin: 100px 25px;
        }

body
{ 
	font-family: "DejaVu Sans", sans-serif; 
	color: #000000; 
	font-size: 11px;
}

        header {
            position: fixed;
            top: -60px;
            left: 0px;
            right: 0px;
            height: 50px;
            text-align: center;
            border-bottom: 1px solid #ddd;
			font-family: "DejaVu Sans", sans-serif; 
        }

        footer {
            position: fixed; 
            bottom: -60px; 
            left: 0px; 
            right: 0px;
            height: 50px;
            font-family: "DejaVu Sans", sans-serif; 
            font-size: 12px;
        }
		
		/* 4. Use CSS counters to automatically handle dynamic page numbers */
        .page-number:before {
            content: counter(page);
        }
    </style>
</head>
<body>
sdc sdfsf sd fsdf sdfsdf 
</body>
</html>
';
/*
use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isPhpEnabled', true); // CRITICAL: This allows {PAGE_COUNT} to work

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("document.pdf");
*/

/*
    $dompdf = new Dompdf();
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', true);
    $dompdf->setOptions($options);

    $html = view('pdf.template', compact('data'))->render();
    $dompdf->loadHtml($html);
    $dompdf->render();
    $dompdf->stream('document.pdf');
*/

		$basePath = '/home/ferditekin/public_html/';
		$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

		if (!file_exists($autoloadPath))
		{
			die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
		}

		require_once ($autoloadPath);

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true); 
    //$options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
		$options->set('chroot', $basePath);

		$dompdf = new \Dompdf\Dompdf($options);


		//$html = view('pdf.template', compact('data'))->render();
		//echo $outputhtml;
		//exit();

		//$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		//$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		//$filenametemp = str_replace(' ', '.', 'file.pdf').'.pdf';

		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream('file.pdf', array("Attachment" => false));
?>
