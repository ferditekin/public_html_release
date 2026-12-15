<?php
	//error_reporting(E_ALL ^ E_NOTICE);
	session_start();
	//$_SESSION["DEBUG"] = FALSE;
	$L = "";

	$pageURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	$_SESSION["BASECONTROL"] = $pageURL;
	
	require_once("include/liburl.php");

	if(isset($_GET["P"]))
	{
		$URLPE = decodeUrlAttribute("P", $_GET["P"]);
	}
	else $URLPE = decodeUrlAttribute("P", "");


	if(isset($_POST))
	{
		$clean = NULL;
		$clean = $_POST;
		foreach($clean as $key => $value)
		{
			if(!is_array($_POST[$key]))
			{
				$_POST[$key] = index_strip_html_tags($value);	
			}
			else
			{
				$clean1 = NULL;
				$clean1 = $_POST[$key];
				foreach($clean1 as $key1 => $value1)
				{
					if(!is_array($_POST[$key][$key1]))
					{
						$_POST[$key][$key1] = index_strip_html_tags($value1);	
					}
					else
					{
						$clean2 = NULL;
						$clean2 = $_POST[$key][$key1];
						foreach($clean2 as $key2 => $value2)
						{
							if(!is_array($_POST[$key][$key1][$key2]))
							{
								$_POST[$key][$key1][$key2] = index_strip_html_tags($value2);	
							}
							else
							{
								;
							}
						}
						$clean2 = NULL;
					}
				}
				$clean1 = NULL;
			}
		}
		$clean = NULL;
	}
	
	if(isset($_GET))
	{
		$clean = NULL;
		$clean = $_GET;
		foreach($clean as $key => $value)
		{
			if(!is_array($_GET[$key]))
			{
				$_GET[$key] = index_strip_html_tags($value);	
			}
			else
			{
				$clean1 = NULL;
				$clean1 = $_GET[$key];
				foreach($clean1 as $key1 => $value1)
				{
					if(!is_array($_GET[$key][$key1]))
					{
						$_GET[$key][$key1] = index_strip_html_tags($value1);	
					}
					else
					{
						$clean2 = NULL;
						$clean2 = $_GET[$key][$key1];
						foreach($clean2 as $key2 => $value2)
						{
							if(!is_array($_GET[$key][$key1][$key2]))
							{
								$_GET[$key][$key1][$key2] = index_strip_html_tags($value2);	
							}
							else
							{
								;
							}
						}
						$clean2 = NULL;
					}
				}
				$clean1 = NULL;
			}
		}
		$clean = NULL;
	}
	
	if($URLPE["FileType"] == "print")
	{
		if(isset($_SESSION["CACHE_POST"]))
		{
			$TEMPPOST = $_SESSION["CACHE_POST"];
			$_POST = $TEMPPOST;
		}
		if(isset($_SESSION["CACHE_POST"]) || isset($_SESSION["CACHE_GET"]))
		{
			$TEMPGET = $_SESSION["CACHE_GET"];
			$_GET = $TEMPGET;
		}
	}
	
	if(isset($URLPE["Language"]))
	{
		if($URLPE["Language"] == "tr"){ $L = "tr"; $DOCTYPELang = "tr"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "en"){ $L = "en"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "us"){ $L = "us"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "fr"){ $L = "fr"; $DOCTYPELang = "fr"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "es"){ $L = "es"; $DOCTYPELang = "es"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "it"){ $L = "it"; $DOCTYPELang = "it"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "de"){ $L = "de"; $DOCTYPELang = "de"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "jp"){ $L = "jp"; $DOCTYPELang = "jp"; $DOCTYPEDir = "ltr"; }
		else { $L = "en"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
	}
	else
	{
		$L = "tr";
		$DOCTYPELang = "tr";
		$DOCTYPEDir = "ltr";
	}

	// echo ' burası 0.011 '; //exit();

	require_once("lang/xen.php");

	// echo ' burası 0.021 '; //exit();
	
	require_once("lang/".$L.".php");

	// echo ' burası 0.031 '; //exit();

	//require_once("lang/common.php");
	require_once("include/libpage.php");

	// echo ' burası 0.041 '; //exit();

	require_once("include/pages.".$L.".php");

	// echo ' burası 0.051 '; //exit();

	require_once("include/libsecurity.php");
	
	//print_r($_SESSION);
	// echo ' burası 0.061 '; //exit();



	$tlink[0] = 0;
	$tlink[1] = 15;
	
	if(isset($URLPE["PageId"]))
	{
		// echo ' burası 0.01 '; //exit();
		
		$PG = getCheckWebPage($L, $URLPE["PageId"]);
	}
	else $PG = 0;
	
	// echo ' burası 0.011 '; //exit();

	$menu = getWebMenuPath($L, $URLPE["PageId"]);

	// echo ' burası 0.012 '; //exit();

	$page = getWebPage($L, $URLPE["PageId"]);

	// echo ' burası 0.013 '; //exit();

	$relate = getWebPageRelated($L, $URLPE["PageId"]);

	// echo ' burası 0.014 '; //exit();

	$toplink = getWebTopLink($L, $tlink);

	// echo ' burası 0.015 '; //exit();

	if(isset($_POST["PRINTREPORT"]) && $_POST["PRINTREPORT"] != "")
	{
		// echo ' burası 0.17 '; //exit();

		ob_start();
		require_once("include/invoice.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		// echo ' burası 0.18 '; //exit();
	}
	else if(isset($_POST["PRINTEROUT"]) && $_POST["PRINTEROUT"] != "")
	{
		// echo ' burası 0.19 '; //exit();

		ob_start();
		require_once("include/print.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		// echo ' burası 0.1901 '; //exit();

		
	}
	else if(isset($_POST["EXCELREPORT"]) && $_POST["EXCELREPORT"] != "")
	{
		// echo ' burası 0.20 '; exit();

		ob_start();
		require_once("include/blank.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		
	}
	else if($URLPE["FileType"] == "print")
	{
		// echo ' burası 0.21 '; //exit();

		ob_start();
		require_once("include/print.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		// echo ' burası 0.21 '; //exit();
		
	}
	else if($URLPE["FileType"] == "pdf")
	{


	/*
		ob_start();
		require_once("include/pdf.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		//print $outputhtml;
		//$outputhtml = str_replace('&amp;', '&', $outputhtml);
		//$outputhtml = str_replace('&nbsp;', 'ÖÖÖÖ', $outputhtml);
		//$outputhtml = str_replace('&', '&amp;', $outputhtml);
		//$outputhtml = str_replace('ÖÖÖÖ', '&#160;', $outputhtml);

		$basePath = '/home/ferditekin/public_html/refund/';
		$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

		if (!file_exists($autoloadPath))
		{
			die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
		}

		require_once ($autoloadPath);

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true);
		$options->set('defaultFont', 'DejaVu Sans');
    	$options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);		
		$options->set('chroot', $basePath);

		$dompdf = new \Dompdf\Dompdf($options);

		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
        $filenametemp = str_replace(' ', '.', $filenametemp);
		$filenametemp = str_replace('..', '.', $filenametemp).'.pdf';
		$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);
		$filenametemp = str_replace('refund..', 'refund.', $filenametemp);

		$dompdf->load_html($outputhtml);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		$dompdf->stream($filenametemp, array("Attachment" => true));
		*/

	//declare(strict_types=1);

		$basePath = '/home/ferditekin/public_html/refund/';
		$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

		if (!file_exists($autoloadPath))
		{
			die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
		}

		require_once ($autoloadPath);
		//echo ' burası '; exit();

//use Dompdf\Dompdf;
//use Dompdf\Options;

// 1. Sample dynamic data
$companyName = 'Acme Studio Ltd.';
$docNumber   = 'INV-2026-089';
$clientName  = 'Jane Doe';
$items       = [
    ['name' => 'Web Development (PHP 8.4 Migration)', 'qty' => 10, 'price' => 85.00],
    ['name' => 'PDF Reporting Module', 'qty' => 1, 'price' => 250.00],
];
$grandTotal = array_sum(array_map(fn(array $i): float => $i['qty'] * $i['price'], $items));

// 2. Render template.php into a string
		ob_start();
		require_once("include/pdf.php");
		$html = ob_get_contents();
		ob_end_clean();

// 3. Configure Dompdf securely
$options = new \Dompdf\Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('chroot', __DIR__); // Restricts local file access to project directory

$dompdf = new \Dompdf\Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 4. Output options:
// Stream to browser ('Attachment' => false opens in tab, true downloads)
$dompdf->stream("{$docNumber}.pdf", ['Attachment' => true]);
//echo ' burası '; exit();
// Or save directly to disk instead of streaming:
// file_put_contents(__DIR__ . "/output/{$docNumber}.pdf", $dompdf->output());	

	}
	else if($URLPE["FileType"] == "invoice" && ($URLPE["PageId"] == 102))
	{
		// echo ' burası 0.221 '; //exit();

		ob_start();
		require_once("include/invoice.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		// echo ' burası 0.222 '; //exit();
	
	}
	/*
	else if($URLPE["FileType"] == "rss")
	{
		// echo ' burası 0.23 '; //exit();

		ob_start();
		require_once("include/feed.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
		
	}
	*/
	else if($URLPE['FileType'] == 'rss')
	{
		ob_start();
		require_once('include/feed.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();
		


		$outputhtml = str_replace('&amp;', '&', $outputhtml);
		$outputhtml = str_replace('&nbsp;', 'ÖÖÖÖ', $outputhtml);
		$outputhtml = str_replace('&', '&amp;', $outputhtml);
		$outputhtml = str_replace('ÖÖÖÖ', '&#160;', $outputhtml);		

		$string = <<<XML
		<?xml version="1.0" encoding="UTF-8"?>
		$outputhtml
		XML;

		$xml = new SimpleXMLElement($string);

		$dom = new DOMDocument();
		$dom->formatOutput = true;	
		$dom->loadXML($xml->asXML());

		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
		$filenametemp = str_replace(' ', '.', $filenametemp);
		$filenametemp = str_replace('..', '.', $filenametemp).'.xml';
		$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);
		$filenametemp = str_replace('refund..', '', $filenametemp);
		

		header('Content-Disposition: attachment; filename="'.$filenametemp.'"');
		header('Content-Type: application/xhtml+xml; charset=UTF-8');
		header("Content-Type: application/download");
		 
		header('Content-Description: File Transfer'); 
		header('Cache-Control: no-cache, must-revalidate');
		header('Expires: 0');
		$str = $dom->saveXML();
		$size = strlen($str);
		header('Content-Length: '.$size);
		header('Pragma: public');
		
		echo $str;
		//echo ' burası 01 '; exit();
	}
	else if($URLPE["FileType"] == "blank")
	{
		// echo ' burası 0.26 '; //exit();
		
		ob_start();
		require_once("include/blank.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "xhtml")
	{
		 //echo ' burası 0.26 '; //exit();
		
		ob_start();
		require_once("include/xhtml.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		//print $outputhtml;

		//echo ' burası 0.27 '.exit();

		$outputhtml = str_replace('&amp;', '&', $outputhtml);
		$outputhtml = str_replace('&nbsp;', 'ÖÖÖÖ', $outputhtml);
		$outputhtml = str_replace('&', '&amp;', $outputhtml);
		$outputhtml = str_replace('ÖÖÖÖ', '&#160;', $outputhtml);
				
$string = <<<XHTML
<?xml version="1.0" encoding="UTF-8"?>
$outputhtml
XHTML;

		try
		{
			$xml = new SimpleXMLElement($string);
 
			$dom = new DOMDocument();
			$dom->formatOutput = true;	
			$dom->loadXML($xml->asXML());
    
			$str = $dom->saveXML();
    
			$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'utf-8');
			$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
			$filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
        	$filenametemp = str_replace(' ', '.', $filenametemp);
			$filenametemp = str_replace('..', '.', $filenametemp) . '.xhtml';
			//$filenametemp = str_replace('refund.', '', $filenametemp);
			$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);
			$filenametemp = str_replace('refund..', 'refund.', $filenametemp);

		header('Content-Type: application/xhtml+xml; charset=utf-8');
		header('Content-Disposition: attachment; filename="'.$filenametemp.'"');
		header('Content-Description: File Transfer'); 
		header('Cache-Control: no-cache, must-revalidate');
		header('Pragma: public');
		header('Expires: 0');
		
		$size = mb_strlen($str, '8bit');
		
		header('Content-Length: ' . $size);
		
		echo $str;
		}
		catch (Exception $e)
		{
			header('Content-Type: text/plain; charset=UTF-8');
			echo $outputhtml;
		}	
		
	}
	else
	{
		// echo ' burası 0.27 '; //exit();

		ob_start();
		require_once("include/html.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;

		// echo ' burası 0.28 '; //exit();
	}
?>