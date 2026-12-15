<?php
	declare(strict_types=1);
	ini_set('display_errors', '1');
	error_reporting(E_ALL);

	session_start();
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

	require_once("lang/xen.php");
	require_once("lang/".$L.".php");
	//require_once("lang/common.php");
	require_once("include/libpage.php");
	require_once("include/pages.".$L.".php");
	require_once("include/libsecurity.php");

	$tlink[0] = 0;
	$tlink[1] = 15;
	
	if(isset($URLPE["PageId"]))
	{
		$PG = getCheckWebPage($L, $URLPE["PageId"]);
	}
	else $PG = 0;
	
	$menu = getWebMenuPath($L, $URLPE["PageId"]);
	$page = getWebPage($L, $URLPE["PageId"]);
	$relate = getWebPageRelated($L, $URLPE["PageId"]);
	$toplink = getWebTopLink($L, $tlink);

	if(isset($_POST["PRINTREPORT"]) && $_POST["PRINTREPORT"] != "")
	{
		ob_start();
		require_once("include/invoice.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if(isset($_POST["EXCELREPORT"]) && $_POST["EXCELREPORT"] != "")
	{
		ob_start();
		require_once("include/blank.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "print")
	{
		ob_start();
		require_once("include/print.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "invoice" && ($URLPE["PageId"] == 101 || $URLPE["PageId"] == 102 || $URLPE["PageId"] == 103))
	{
		ob_start();
		require_once("include/invoice.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "rss")
	{
		ob_start();
		require_once("include/feed.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "excel")
	{
		ob_start();
		require_once("include/excel.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "excellist")
	{
		ob_start();
		require_once("include/excellist.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "blank")
	{
		ob_start();
		require_once("include/blank.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else
	{
		ob_start();
		require_once("include/html.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
?>