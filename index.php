<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);

	session_start();
	$L = '';
	$pageURL = 'http://'.$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
	$_SESSION['BASECONTROL'] = $pageURL;

	require_once('include/liburl.php');

	if(isset($_GET['P']))
	{
		$URLPE = decodeUrlAttribute('P', $_GET['P']);
	}
	else $URLPE = decodeUrlAttribute('P', '');

	if(isset($URLPE['Language']))
	{
		if($URLPE['Language'] == 'tr'){ $L = 'tr'; $DOCTYPELang = 'tr'; $DOCTYPEDir = 'ltr'; }
		else if($URLPE['Language'] == 'en'){ $L = 'en'; $DOCTYPELang = 'en-US'; $DOCTYPEDir = 'ltr'; }
		else if($URLPE['Language'] == 'us'){ $L = 'us'; $DOCTYPELang = 'en-US'; $DOCTYPEDir = 'ltr'; }
		else { $L = 'tr'; $DOCTYPELang = 'tr'; $DOCTYPEDir = 'ltr'; }
	}
	else
	{
		$L = 'tr';
		$DOCTYPELang = 'tr';
		$DOCTYPEDir = 'ltr';
	}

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

	require_once('lang/'.$L.'.php');
	require_once('include/libpage.php');
	require_once('include/pages.php');

	$tlink[0] = 0;
	$tlink[1] = 14;

	if(isset($URLPE['PageId']))
	{
		$PG = getCheckWebPage($L, $URLPE['PageId']);
	}
	else $PG = 0;

	//$menu = getWebMenuPath($L, $URLPE['PageId']);
	$menutree = getWebMenuPath($L, $URLPE['PageId']);
	$page = getWebPage($L, $URLPE['PageId']);
	$relate = getWebPageRelated($L, $URLPE['PageId']);
	$toplink = getWebTopLink($L, $tlink);

if($URLPE['FileType'] == 'pdf')
{
		ob_start();
		require_once('include/pdf.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();

		$basePath = '/home/ferditekin/public_html/';
		$autoloadPath = $basePath . 'include/dompdf/autoload.inc.php';

		if (!file_exists($autoloadPath))
		{
			die("Hata: Hazır paket autoloader dosyası bulunamadı! Yol: " . $autoloadPath);
		}

		require_once ($autoloadPath);

		$options = new \Dompdf\Options();
		$options->set('isRemoteEnabled', true); 
		$options->set('chroot', $basePath);

		$dompdf = new \Dompdf\Dompdf($options);

		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
        $filenametemp = str_replace(' ', '.', $filenametemp).'.pdf';
		$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);
		
		$dompdf->loadHtml($outputhtml);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();

		$dompdf->stream($filenametemp, array("Attachment" => false));
	}
	else if($URLPE['FileType'] == 'print')
	{
		ob_start();
		require_once('include/print.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();
		echo $outputhtml;
	}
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
        $filenametemp = str_replace(' ', '.', $filenametemp).'.xml';
		$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);
		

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
	}
	else if($URLPE['FileType'] == 'xhtml')
	{
		ob_start();
		require_once('/home/ferditekin/public_html/include/xhtml.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();

		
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
    
			$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
			$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
			$filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
        	$filenametemp = str_replace(' ', '.', $filenametemp) . '.xhtml';
			$filenametemp = preg_replace('/[^a-z0-9\._\-]/', '', $filenametemp);

		header('Content-Type: application/xhtml+xml; charset=UTF-8');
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
		ob_start();
		require_once('include/html.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();
		echo $outputhtml;
	}
?>
