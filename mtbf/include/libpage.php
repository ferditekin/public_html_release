<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");
 
$template = "img/template/design1/";
$HOSTNAME = "http://mtbf.polimore.com/";
//$template = "img/template/design1/";
//$HOSTNAME = "http://localhost/~ferditekin/mtbf/";

function getWebMenu($language = "tr", $page=0)
{
	global $WEB, $URLPE;
	
	$T1WEB = $WEB[$language];
	$T2WEB = $WEB[$language];

	if($WEB[$language][$page] == "")$page = 0;
	if($page == "") $page = 0;
	if($page < 0) $page = 0;
	
	$i=0;
	
	if($T2WEB != NULL)
	foreach($T2WEB as $key => $value)
	{
		if($value["Root"] == $page && $value["Root"] != $value["Node"])
		{
			if($value["Type"] == "Page" || $value["Type"] == "Form")
			{
				$MENU2[$value["Order"]]["Name"] = $value["Name"];
				$MENU2[$value["Order"]]["Node"] = $value["Node"];
				$MENU2[$value["Order"]]["Icon"] = $value["Icon"];
				$MENU2[$value["Order"]]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $value["Node"]);
				$i++;
			}
			else if($value["Type"] == "Link")
			{
				$MENU2[$value["Order"]]["Name"] = $value["Name"];
				$MENU2[$value["Order"]]["Node"] = $value["Node"];
				$MENU2[$value["Order"]]["Icon"] = $value["Icon"];
				$MENU2[$value["Order"]]["Link"] = $value["Text"][0];
				$i++;
			}
		}
	}
	
	if($i > 0)
	{
		$MENU[0]["_count"] = 0;
		$i = 0;
		foreach($MENU2 as $key => $value)
		{
			$MENU[$i]["Name"] = $value["Name"];
			$MENU[$i]["Link"] = $value["Link"];
			$MENU[$i]["Node"] = $value["Node"];
			$MENU[$i]["Icon"] = $value["Icon"];
			$i++;
		}
	}
	
	$MENU[0]["_count"] = $i;
	return $MENU;
}

function getWebMenuPath($language = "tr", $page=0)
{
	global $WEB, $URLPE;

	if($WEB[$language][$page] == "")$page = 0;
	if($page == "") $page = 0;
	if($page < 0) $page = 0;
	
	$MENU1 = getWebMenu($language, $page);
	$MENU[0]["_count"] = 0;
	if($MENU1[0]["_count"] == 0)
	{
		$MENU2 = getWebMenu($language, $WEB[$language][$page]["Root"]);
		
		$i = 0;
		$menuid = $WEB[$language][$page]["Root"];
		$MENU3[0]["_count"] = 0;
		while($menuid != $WEB[$language][$menuid]["Root"])
		{
			if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			$i++;
		}
		$MENU3[0]["_count"] = $i;
		
		$j = 0;
		$i = ($MENU3[0]["_count"] -1);
		while($i >= 0)
		{
			$MENU[$j]["Name"] = $MENU3[$i]["Name"];
			$MENU[$j]["Node"] = $MENU3[$i]["Node"];
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i--;
			$j++;
		}
		
		foreach($MENU2 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Node"] = $value["Node"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	else
	{
		$i = 0;
		$menuid = $WEB[$language][$page]["Node"];
		$MENU3[0]["_count"] = 0;
		while($menuid != $WEB[$menuid]["Root"])
		{
			if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{ 
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Node"] = $WEB[$language][$menuid]["Node"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			$i++;
		}
		$MENU3[0]["_count"] = $i;
		
		$j = 0;
		$i = ($MENU3[0]["_count"] -1); 
		while($i >= 0)
		{
			$MENU[$j]["Name"] = $MENU3[$i]["Name"];
			$MENU[$j]["Node"] = $MENU3[$i]["Node"];
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i = $i -1;
			$j++;
		}
		
		foreach($MENU1 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Node"] = $value["Node"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	return $MENU;
}

function getWebPage($language = "en", $page = 0)
{
	global $WEB, $HOSTNAME, $_LANG, $_POST, $_SESSION, $PG, $extra, $_GET, $HOST, $USER, $PASS, $DB, $URLPE;
	if($page == "")$page = 0;
	if($page < 0)$page = 0;
	$T1WEB = $WEB[$language][$page];
	//$T2WEB = str_replace(",", "", $T1WEB["Text"]);
	$T2WEB = $T1WEB["Text"];
	$ARRKEY[0]="A";
	$ai = 0;
	
	if($page == 0)
	{
		$PAGE["Title"] = $T1WEB["Title"];
		$PAGE["Key"] = "MTBF Calculator, MIL-HDBK-217F, FIT, COST, MTBF Calculation, MTBF, Reliability Prediction, ";
	}
	else
	{
		$PAGE["Title"] = $_LANG['Product']." | ".$T1WEB["Title"];
		$PAGE["Key"] = "MTBF Calculator, Reliability, FIT, Calculation, Prediction, ";
	}
	$PAGE["Node"] = $T1WEB["Node"];
	$PAGE["Root"] = $T1WEB["Root"];
	$PAGE["Link"] = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $PAGE["Node"]);


	if((isset($_GET["TREEVIEW"]) ||
	isset($_GET["COMPONENT"]) ||
	isset($_GET["STRUCTURE"]) ||
	isset($_GET["PFTASTRUCTURE"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libtreeview.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['SystemTreeView'];
	}
	else if(isset($_GET["SEARCH"]) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libsearch.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['Search'];
	}
	else if((isset($_GET["TREEMANAGEMENT"]))  && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libtreemanagement.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['SystemTreeManagement'];
	}
	else if((isset($_GET["CHANGEINFO"]))  && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libchangeinfo.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['ChangeInfo'];
	}
	else if((isset($_GET["SESSION"]))  && ($_SESSION["USRID"]))
	{
		ob_start();
		include("include/libfutures.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['Logout'];
	}
	else if((isset($_GET["SUPPORT"]))  && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libsupport.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['SupportCenter'];
	}
	else if((isset($_POST["GoToBack"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libcreatestep1.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["MCOMPOSE"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libmessagecompose.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["MINBOX"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libmessageinbox.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["MOUTBOX"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libmessageoutbox.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["MTRASH"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libmessagetrash.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["EVENTBOARD"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libcompanyevent.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_GET["SHAREPRODUCT"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libshareproduct.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_POST["CREATE"]) || isset($_POST["CREATEPRODUCT"]))  && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libcreatestep2.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if($T1WEB["Type"] == "Form")
	{
		if( isset($_POST["CEDIT"]) OR ($_POST['ADD1'] == "OK") )
		{
			ob_start(); 
			include("form/calculate.".$T1WEB["Node"].".php");
			$output = ob_get_contents();
			ob_end_clean(); 
			$content = $output;
			$PAGE["Text"] = $content;
		}
		else
		{
			ob_start(); 
			include("form/form.".$T1WEB["Node"].".php");
			$output = ob_get_contents();
			ob_end_clean(); 
			$content = $output;
			$PAGE["Text"] = $content;
		}
	}
	else
	{
		ob_start(); 
		include("include/libdashboard.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}

	if($extra != "" && $extra != "login.php")
	{
			if( isset($_GET['Filename']))
			{
				$FR = HelpFile($_GET['Filename']);
				$PAGE["Text"] = $FR["Text"];
				$PAGE["Title"] = $FR["Title"];		
			}
			else if(isset($_GET['String']) AND isset($_GET['Extension']))
			{
				$PAGE["Text"] = HelpBoard($_GET['String'], $_GET['Extension']);
			}
			else
			{
				ob_start(); 
				include("include/".$extra);
				$output = ob_get_contents();
				ob_end_clean(); 
				$content = $output;
				$PAGE["Text"] = $content;
			}
			
			if(isset($_GET['Register']))$PAGE["Title"] = $_LANG["SignUp"];
			else if(isset($_GET['Passport']))$PAGE["Title"] = $_LANG["SignUp"];
			else if(isset($_GET['Share']))$PAGE["Title"] = $_LANG["Share"];
			else if(isset($_GET['FUTURES']))$PAGE["Title"] = $_LANG["Futures"];
			else if(isset($_GET['PROJECTMANAGER']))$PAGE["Title"] = "Ferdi Tekin";
			else if(isset($_GET['WORLD']))$PAGE["Title"] = $_LANG["WorldMap"];
			else if(isset($_GET['FEEDS']))$PAGE["Title"] = $_LANG["RssFeed"];
			else if(isset($_GET['MCOMPOSE']))$PAGE["Title"] = $_LANG["ComposeMessage"];
			else if(isset($_GET['MINBOX']))$PAGE["Title"] = $_LANG["MessageInbox"];
			else if(isset($_GET['MOUTBOX']))$PAGE["Title"] = $_LANG["MessageOutbox"];
			else if(isset($_GET['MTRASH']))$PAGE["Title"] = $_LANG["MessageTrash"];
			else if(isset($_GET['SHAREPRODUCT']))$PAGE["Title"] = $_LANG["ShareProduct"];
			else if(isset($_GET['SHAREDMTBF']))
			{
				$query = "select Name, Model, SHARE from Mtbf_Constants where (ID='".$_GET["ID"]."')";
				$ResultCommentsAll = FetchDb($query);
				
				if(isset($_SESSION["USRID"]))
				{
					if($_SESSION["USRID"] == $ResultCommentsAll["UID"])
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"]." | ".$ResultCommentsAll["Name"]." ".$ResultCommentsAll["Model"];
					}
					else if($ResultCommentsAll["SHARE"] == 1)
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"]." | ".$ResultCommentsAll["Name"]." ".$ResultCommentsAll["Model"];
					}
					else if($ResultCommentsAll["SHARE"] == 2)
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"]." | ".$ResultCommentsAll["Name"]." ".$ResultCommentsAll["Model"];
					}
					else
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"];
					}
				}
				else
				{
					if($ResultCommentsAll["SHARE"] == 1)
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"]." | ".$ResultCommentsAll["Name"]." ".$ResultCommentsAll["Model"];
						$extra = "login.php";
					}
					else if($ResultCommentsAll["SHARE"] == 2)
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"]." | ".$ResultCommentsAll["Name"]." ".$ResultCommentsAll["Model"];
					}
					else
					{
						$PAGE["Title"] = $_LANG["SharedMtbf"];
						$extra = "login.php";
					}
				}
			}
			else if(isset($_GET['SUPPORT']))$PAGE["Title"] = $_LANG["SupportCenter"];
	}
	
	$i = 0;
	$removedtag = preg_replace('/<script[>\s]+.*?<\/script>/si', ' ', $PAGE["Text"]);
	$removedtag = strip_tags($removedtag);
	$removedtag = str_replace("&nbsp;", " ", $removedtag);
	$removedtag = ereg_replace('[[:space:]]+', ' ', trim($removedtag));
	
	$temparr = explode(" ", $removedtag);
	$a = 0;
	$b = count($temparr);
	while($i < 18)
	{
		$rand = rand($a,($b-1));
		$value = $temparr[$rand];
		if(isset($value))
		{
			$templen = strlen($value);
			if($templen > 3)
			{
				if(in_array($value, $ARRKEY));
				else
				{
					$ARRKEY[$ai] = $value;
					$ai++;
					$PAGE["Key"] .= $value.", ";
				}
			}
		}
		$i++;
	}
	
	$PAGE["Description"] = utf8_substr($removedtag, 0, 160);
	$PAGE["Key"] = strip_tags($PAGE["Key"]);

	if($extra == "login.php")
	{
			if( isset($_GET['Filename']))
			{
				$FR = HelpFile($_GET['Filename']);
				$PAGE["Text"] = $FR["Text"];
				$PAGE["Title"] = $FR["Title"];		
			}
			else if(isset($_GET['String']) AND isset($_GET['Extension']))
			{
				$PAGE["Text"] = HelpBoard($_GET['String'], $_GET['Extension']);
			}
			else
			{
				ob_start(); 
				include("include/".$extra);
				$output = ob_get_contents();
				ob_end_clean(); 
				$content = $output;
				$PAGE["Text"] = $content;
			}
	}
	
	if($T1WEB["Type"] == "Page")
	{
		$PAGE["Description"] = utf8_substr($T1WEB["Text"][0], 0, 160);
	}
	
	return $PAGE;
}

function getWebPageRelated($language = "tr", $page = 0)
{
	global $WEB, $_LANG, $URLPE;
	if($page == "")$page = 0;
	$T1WEB = $WEB[$language][$page];
	$root = $T1WEB["Root"];
	
	$related = getWebMenu($language, $root);
	$RELATED = "";
	if($related[0]["_count"] > 0 && $root != 0)
	{
		$RELATED = "";
		$i = 0;

		$RELATED = "<br/><hr size=1 no shade /><strong>".$_LANG["RelatedPages"].":</strong><br/>";
		while($i < $related[0]["_count"])
		{
			if($related[$i]["Node"] != $page)$RELATED .= "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $related[$i]["Node"])."' class='table_a_ttext1lb'>".$related[$i]["Name"]."</a> ";
			$i++;
		}
	}

	return $RELATED;
}

function getWebTopLink($language = "tr", $pages)
{
	global $WEB, $URLPE;
	$TEMPWEB = $WEB[$language];
	$LINKS = "";
	if($pages[0] < 0)
	{
		$LINKS = "";
	}
	else
	{
		foreach($pages as $key => $value)
		{ 
			if(isset($TEMPWEB[$value]["Node"]))
			{

				$LINKS .= "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $TEMPWEB[$value]["Node"])."' class='table_b_ttext2lb' title='".$TEMPWEB[$value]["Name"]."'>".$TEMPWEB[$value]["Name"]."</a> | ";
			}
		}
	}
	return $LINKS;
}

function getWebUpLink($language = "tr", $pages)
{
	global $WEB;
	$TEMPWEB = $WEB[$language];
	$ROOT = $TEMPWEB[$pages]["Root"];
	

	if(isset($TEMPWEB[$ROOT]["Node"]))
	{
		$LINKS["Title"] = $TEMPWEB[$ROOT]["Name"];
		$LINKS["Node"] = $TEMPWEB[$ROOT]["Node"];
	}
	else
	{
		$LINKS["Title"] = $TEMPWEB[0]["Title"];
		$LINKS["Node"] = $TEMPWEB[0]["Node"];
	}
	return $LINKS;
}

function getCheckWebPage($language = "tr", $page = 0)
{
	global $WEB;
	if($WEB[$language][$page]["Title"] != "")return $page;
	else return 0;
}

function getWebFlags($language = "tr")
{
	global $_LANG, $_SERVER, $_GET, $HOSTNAME, $template, $URLPE;
	$files[0]["_count"] = 0;
	$i = 0;
	if ($handle = opendir('lang/')) { 
	    while (false !== ($file = readdir($handle)))
	    { 
	        if ($file != "." && $file != "..")
	        { 
	            $strlen = strlen($file);
	            if($strlen == 6)
	            { 
		        	$files[$i]["Name"] = $file;
		            $files[$i]["Language"] = substr($file,0,2);
		            $i++;
	            }
	        }
	    }
	    $files[0]["_count"] = $i;
	    closedir($handle);
	}
	
	$links = "";
	if(!isset($_GET["P"]))
	{
		$i = 0;
		while($i < $files[0]["_count"])
		{
			if($language != $files[$i]["Language"])
			{
				$files[$i]["Link"] = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $files[$i]["Language"], "html", 0);
				$links .= "<a href='".$files[$i]["Link"]."' title='".$_LANG[getCountry($files[$i]["Language"])]."'><img src='".$template.$files[$i]["Language"].".gif' style='border: 0px;' alt='".$_LANG[getCountry($files[$i]["Language"])]."' /></a> ";
			}
			$i++;
		}
	}
	else
	{
		$i = 0;
		while($i < $files[0]["_count"])
		{
			if($language != $files[$i]["Language"])
			{
				$files[$i]["Link"] = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $files[$i]["Language"], "html", $URLPE["PageId"]);
				$links .= "<a href='".$files[$i]["Link"]."' title='".$_LANG[getCountry($files[$i]["Language"])]."'><img src='".$template.$files[$i]["Language"].".gif' style='border: 0px;'  alt='".$_LANG[getCountry($files[$i]["Language"])]."' /></a> ";
			}
			$i++;
		}
	}
	return $links;
}

function getSponsor()
{
	require_once("include/libsponsor.php");
	$arraycount = count($sponsor);

	$result["Name"] = "";
	$i = 0;
	
	while($result["Link"] == "")
	{
		$rand = rand(0,$arraycount);
		$result["Name"] =  $sponsor[$rand]["Name"];
		$result["Image"] =  $sponsor[$rand]["Image"];
		$result["Description"] =  $sponsor[$rand]["Description"];
		$result["Link"] =  $sponsor[$rand]["Link"];
		if($i > 100)
		{
			$result["Name"] =  "Polimore";
			$result["Link"] =  "http://www.polimore.com";
			break;			
		}
		$i++;
	}
	
	$resulttext = "<a href='".$result["Link"]."' title='".$result["Name"]."' target='_blank' class='sponsor'>"; 
	if($result["Name"])$resulttext .= "<strong>".$result["Name"]."</strong><br/>";
	if($result["Image"])
	{
		list($width, $height, $type, $attr) = getimagesize($result["Image"]);
		$ratio = 1;
		if($width > 120)
		{
			$ratio = (120 / $width);
			$width = $width * $ratio;
			$height = $height * $ratio;
		}

		$resulttext .= "<img src='".$result["Image"]."' style='width: ".$width."px; height: ".$height."px; border: 0px;' alt='".$result["Name"]."' /><br/>";
	}
	if($result["Description"])$resulttext .= $result["Description"]."<br/>";
	$resulttext .= "</a>";
	return $resulttext;
}

function utf8_substr($str,$from,$len)
{
  return preg_replace('#^(?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$from.'}'.
                       '((?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$len.'}).*#s',
                       '$1',$str);
}

function getCountry($code)
{
	$country = "";
	if($code == "en") { $country = "English"; }
	else if($code == "tr") { $country = "Turkish"; }
	else if($code == "fr") { $country = "French"; }
	else if($code == "de") { $country = "Dutch"; }
	else if($code == "it") { $country = "Italian"; }
	else if($code == "es") { $country = "Spanish"; }
	else if($code == "us") { $country = "US"; }
	else if($code == "jp") { $country = "Japanese"; }
	else $country = "English";
	return $country;
}
?>
