<?php
	$template = "img/template/design1/";
	$HOSTNAME = "http://192.168.0.14/~ferditekin/refund/";
	$DOCROOT = "/home/ferditekin/public_html/refund/";
	$BASENAME = "http://192.168.0.14/~ferditekin/";

	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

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

function getWebMenuPath($language = "tr", $page = 0)
{
	global $WEB, $URLPE;

	if($WEB[$language][$page]['Node'] == "")$page = 0;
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
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
	
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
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
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i--;
			$j++;
		}
		
		foreach($MENU2 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	else
	{
		$i = 0;
		if (!empty($WEB[$language][$page]["Node"])) {
			$menuid = $WEB[$language][$page]["Node"];
		} else if (isset($WEB[$language][$page]["Root"])) {
			$menuid = $WEB[$language][$page]["Root"];
		} else {
			$menuid = 0;
		}
		if ($menuid == '') $menuid = 0;


		$MENU3[0]["_count"] = 0;
		while($menuid != $WEB[$language][$menuid]["Root"])
		{
			if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{ 
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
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
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i = $i -1;
			$j++;
		}
		
		foreach($MENU1 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	return $MENU;
}

function getWebPage($language = "en", $pagenumber = 0)
{
	global $WEB, $HOSTNAME, $_LANG, $_POST, $_SESSION, $PG, $extra, $_GET, $HOST, $USER, $PASS, $DB, $URLPE, $mysqli;

	if($pagenumber == "")$pagenumber = 0;
	if($pagenumber < 0)$pagenumber = 0;
	$T1WEB = $WEB[$language][$pagenumber];
	$T2WEB = $T1WEB["Text"];
	$ARRKEY[0]="A";
	$ai = 0;

	if($pagenumber == 0)
	{
		$PAGE["Title"] = "Polimore | ".$T1WEB["Title"];
		$PAGE["Key"] = "Polimore Refund, Refund, Polimore, polimore, Geri Ödeme Kontrol Sistemi, kdv, istisna, tax. ";
	}
	else
	{
		$PAGE["Title"] = $_LANG['Product']." | ".$T1WEB["Title"];
		$PAGE["Key"] = "Polimore Refund, Refund, Ağ Sistemi, KDV İstisnası, Tax, Yazılımı, ";
	}
	$PAGE["Node"] = $T1WEB["Node"];
	$PAGE["Root"] = $T1WEB["Root"];
	$PAGE["Link"] = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $PAGE["Node"]);

	if((isset($_GET["TREEVIEW"]) ||
	isset($_GET["COMPONENT"]) ||
	isset($_GET["STRUCTURE"]) ) && ($_SESSION["USRID"]))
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
		 ;
	}
	else if(isset($_GET["FAULTVIEW"]) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("include/libfaultview.php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
		$PAGE["Title"] = $_LANG['Fault'];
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
	else if(isset($_SESSION["USRID"]) && (isset($_GET["SESSION"]))  && ($_SESSION["USRID"]))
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
	else if( isset($_POST["VALIDATE"]) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("form/validate.".$T1WEB["Node"].".php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if((isset($_POST["SAVE"]) || isset($_POST["SAVEAS"])) && ($_SESSION["USRID"]))
	{
		ob_start(); 
		include("form/add.".$T1WEB["Node"].".php");
		$output = ob_get_contents();
		ob_end_clean(); 
		$content = $output;
		$PAGE["Text"] = $content;
	}
	else if($T1WEB["Type"] == "Form")
	{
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
			else if(isset($_GET['SHAREDMTBF']))$PAGE["Title"] = $_LANG["SharedMtbf"];
			else if(isset($_GET['SUPPORT']))$PAGE["Title"] = $_LANG["SupportCenter"];
	}
	
	$i = 0;
	if($PAGE["Node"] != 402 && !isset($_GET["SEARCH"]) && !isset($_GET["RECYCLEBIN"]))
	{
		$removedtag = preg_replace('/<script[>\s]+.*?<\/script>/si', '', $T1WEB["Text"][0]);
		$removedtag = strip_tags($removedtag);
		$removedtag = str_replace("&nbsp;", " ", $removedtag);

		$temparr = explode(" ", $removedtag);
		$a = 0;
		$b = count($temparr);
		while($i < 15)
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
	
	return $PAGE;
}

function getWebPageRelated($language = "tr", $page = 0)
{
	global $WEB, $_LANG, $URLPE, $HOSTNAME;
	if($page == "")$page = 0;
	$T1WEB = $WEB[$language][$page];
	$root = $T1WEB["Root"];

	$related = getWebMenu($language, $root);
	$RELATED1 = "";
	if($related[0]["_count"] > 0 && $root != 0)
	{
		$RELATED1 = "";
		$i = 0;

		$RELATED1 = "<br /><hr /><b>".$_LANG["RelatedPages"].":</b><br />";
		while($i < $related[0]["_count"])
		{
			if($related[$i]["Node"] != $page)$RELATED1 .= "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $related[$i]["Node"])."' class='table_a_ttext1lb'>".$related[$i]["Name"]."</a> ";
			$i++;
		}
	}
return $RELATED1;
}

function getWebTopLink($language = "tr", $pages = 0)
{
	global $WEB, $URLPE, $HOSTNAME;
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

				$LINKS .= "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $TEMPWEB[$value]["Node"])."' class='table_b_ttext2lb' title='".$TEMPWEB[$value]["Name"]."'>".$TEMPWEB[$value]["Name"]."</a> | ";
			}
		}
	}
	return $LINKS;
}

function getWebUpLink($language = "tr", $pages = "0")
{
	global $WEB;
	//$TEMPWEB = array();
	if(isset($WEB[$language])) $TEMPWEB = $WEB[$language];
	else $TEMPWEB = array();

	if(isset($TEMPWEB[$pages]["Root"])) $ROOT = $TEMPWEB[$pages]["Root"];
	else $ROOT = 0;
	

	if(isset($TEMPWEB[$ROOT]["Node"]))
	{
		$LINKS["Title"] = $TEMPWEB[$ROOT]["Name"];
		$LINKS["Node"] = $TEMPWEB[$ROOT]["Node"];
	}
	else
	{
		if(isset($TEMPWEB[0]["Title"])) $LINKS["Title"] = $TEMPWEB[0]["Title"];
		else $LINKS["Title"] = "";

		if(isset($TEMPWEB[0]["Node"])) $LINKS["Node"] = $TEMPWEB[0]["Node"];
		else $LINKS["Node"] = 0;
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
				$links .= "<a href='".$HOSTNAME.$files[$i]["Link"]."'><img src='".$HOSTNAME.$template.$files[$i]["Language"].".gif' style='border: 0px;' /></a> ";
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
				$links .= "<a href='".$HOSTNAME.$files[$i]["Link"]."'><img src='".$HOSTNAME.$template.$files[$i]["Language"].".gif' style='border: 0px;' /></a> ";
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
	$result["Link"] = "";
	$result["Image"] = "";
	$result["Description"] = "";
	$result["DateEnd"]['Y'] = "";
	$result["DateEnd"]['m'] = "";
	$result["DateEnd"]['d'] = "";
	$i = 0;
	
	while($result["Link"] == "")
	{
		$rand = rand(0,$arraycount);
		if(isset($sponsor[$rand]["Name"]) != "") $result["Name"] =  $sponsor[$rand]["Name"];
		else $result["Name"] =  "";

		if(isset($sponsor[$rand]["Image"]) != "") $result["Image"] =  $sponsor[$rand]["Image"];
		else $result["Image"] =  "";

		if(isset($sponsor[$rand]["Description"]) != "") $result["Description"] =  $sponsor[$rand]["Description"];
		else $result["Description"] =  "";

		if(isset($sponsor[$rand]["DateEnd"]) != "") $result["DateEnd"] = ConvertMysqlTodmY($sponsor[$rand]["DateEnd"]);
		else { $result["DateEnd"]['Y'] =  null; $result["DateEnd"]['m'] =  null; $result["DateEnd"]['d'] =  null; }

		$lastdatecount = GetDayCount($result["DateEnd"]["Y"], $result["DateEnd"]["m"], $result["DateEnd"]["d"]);
		$nowdatecount = GetDayCount(date("Y"), date("m"), date("d"));
		$farkdate = $lastdatecount - $nowdatecount;

		if($farkdate >= 0)$result["Link"] =  $sponsor[$rand]["Link"];
		if($i > 3)
		{
			$result["Name"] =  "Polimore";
			$result["Link"] =  "http://www.polimore.com";
			$result["Description"] = "Polimore";
			$result["Image"] =  $sponsor[0]["Image"];
			break;			
		}
		$i++;
	}
	
	$resulttext = "<a href='".$result["Link"]."' title='".$result["Name"]."' class='sponsor'>"; 
	if($result["Name"])$resulttext .= "<b>".$result["Name"]."</b><br />";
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

		$resulttext .= "<img src='".$result["Image"]."' style='width: ".$width."px; height: ".$height."px; border: 0px;' alt='".$result["Name"]."' title='".$result["Name"]."' /><br />";
	}
	if($result["Description"])$resulttext .= $result["Description"]."<br />";
	$resulttext .= "</a>";
	return $resulttext;
}

function utf8_substr($str,$from,$len)
{
  return preg_replace('#^(?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$from.'}'.
                       '((?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$len.'}).*#s',
                       '$1',$str);
}
?>
