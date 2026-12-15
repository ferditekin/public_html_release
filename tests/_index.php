<?php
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

	$menu = getWebMenuPath($L, $URLPE['PageId']);
	$page = getWebPage($L, $URLPE['PageId']);
	$relate = getWebPageRelated($L, $URLPE['PageId']);
	$toplink = getWebTopLink($L, $tlink);

	if($URLPE['FileType'] == 'pdf')
	{
		ob_start();
		require_once('include/pdfex.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();
		echo $outputhtml;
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
		
		$string = <<<XML
		<?xml version="1.0" encoding="UTF-8"?>
		$outputhtml
		XML;
		$xml = new SimpleXMLElement($string);
		//echo $xml->asXML();		
		$dom = new DOMDocument();
		$dom->formatOutput = true;	
		$dom->loadXML($xml->asXML());

		/*
		BEGIN HEADERS
		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = str_replace(' ', '.', $filenametemp).'.xml';
		header('Content-Type: application/atom+xml; type=feed; charset=UTF-8;');
		header('Content-Disposition: attachment; filename="'.$filenametemp.'";');
		echo $dom->saveXML();
		END HEADERS
		*/

		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = str_replace(' ', '.', $filenametemp).'.xml';

		header('Content-Disposition: attachment; filename="'.$filenametemp.'"');
		//header('Content-Type: application/force-download');
		header('Content-Type: application/xhtml+xml; charset=UTF-8');
		header("Content-Type: application/download");
		//header("Content-Type: application/octet-stream; charset=UTF-8");
		 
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
		require_once('include/xhtml.php');
		$outputhtml = ob_get_contents();
		ob_end_clean();
		
		$string = <<<XHTML
		<?xml version="1.0" encoding="UTF-8"?>
		$outputhtml
		XHTML;
		$xml = new SimpleXMLElement($string);
		//echo $xml->asXML();		
		$dom = new DOMDocument();
		$dom->formatOutput = true;	
		$dom->loadXML($xml->asXML());

		/*
		BEGIN HEADERS
		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = str_replace(' ', '.', $filenametemp).'.xml';
		header('Content-Type: application/atom+xml; type=feed; charset=UTF-8;');
		header('Content-Disposition: attachment; filename="'.$filenametemp.'";');
		echo $dom->saveXML();
		END HEADERS
		*/

		$filenametemp = mb_convert_case($page['Title'], MB_CASE_LOWER, 'UTF-8');
		$filenametemp = str_replace('polimore | ', 'polimore.', $filenametemp);
		$filenametemp = str_replace(' ', '.', $filenametemp).'.xhtml';

		header('Content-Disposition: attachment; filename="'.$filenametemp.'"');
		//header('Content-Type: application/force-download');
		header('Content-Type: application/xhtml+xml; charset=UTF-8');
		header("Content-Type: application/download");
		//header("Content-Type: application/octet-stream; charset=UTF-8");
		 
		header('Content-Description: File Transfer'); 
		header('Cache-Control: no-cache, must-revalidate');
		header('Expires: 0');
		$str = $dom->saveXML();
		$size = strlen($str);
		header('Content-Length: '.$size);
		header('Pragma: public');
		echo $str;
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
