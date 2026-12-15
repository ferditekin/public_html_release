<?php
session_start();

$_SESSION["BASECONTROL"] = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];

	$_SESSION["USRNM"]	= "ferditekin@gmail.com";
	$_SESSION["USRID"]	= "5";
	$_SESSION["ORGID"]	= "5";
	$_SESSION["UNAME"]	= "Ferdi";
	$_SESSION["USERLEVEL"]	= "";
	$_SESSION["USIRNAME"]	= "Tekin";
	$_SESSION["UIIP"] = "127.0.0.1";
	$_SESSION["UILA"] = date("Y-m-d H:m:s");
	$_SESSION["LASTACCESS"] = "";
	$_SESSION["LASTIP"] = "";
	$_SESSION["UIS"] = "vfzz";

include ("include/pages.tr.php");
include ("../polimore/include/liburl.php");

$sitemapfile = '<?phpxml version="1.0" encoding="UTF-8"?>
<?phpxml-stylesheet type="text/xsl" href="gss.xsl"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.google.com/schemas/sitemap/0.84 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
';
$sitemapfile .= "<url><loc>http://transport.polimore.com/</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>1.00</priority></url>";

$urllistfile = "http://transport.polimore.com/\n";
$sitemaplocation = "http://transport.polimore.com/index.php?";

//HTML BEGIN
$tempweb = $WEB;
foreach($tempweb as $key => $value)
{
	$tempweb1 = NULL;
	$tempweb1 = $value;
	foreach($tempweb1 as $key1 => $value1)
	{
		$URLPE = NULL;
		$URLPE =  decodeUrlAttribute("P",$value1["Node"]);
		$link =  $sitemaplocation.encodeUrlAttribute("P", "transport", $key, "html", $value1["Node"]);
		$urllistfile .= $link."\n";
		$link = str_replace("&", "&amp;", $link);
		$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
	}
}
//HTML END

//LIVEPRINT BEGIN
$tempweb = $WEB;
foreach($tempweb as $key => $value)
{
	$tempweb1 = NULL;
	$tempweb1 = $value;
	foreach($tempweb1 as $key1 => $value1)
	{
		$URLPE = NULL;
		$URLPE =  decodeUrlAttribute("P",$value1["Node"]);
		$link =  $sitemaplocation.encodeUrlAttribute("P", "transport", $key, "print", $value1["Node"]);
		$urllistfile .= $link."\n";
		$link = str_replace("&", "&amp;", $link);
		$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
	}
}
//LIVEPRINT END

//RSS BEGIN
$tempweb = $WEB;
foreach($tempweb as $key => $value)
{
	$tempweb1 = NULL;
	$tempweb1 = $value;
	foreach($tempweb1 as $key1 => $value1)
	{
		$URLPE = NULL;
		$URLPE =  decodeUrlAttribute("P",$value1["Node"]);
		$link =  $sitemaplocation.encodeUrlAttribute("P", "transport", $key, "rss", $value1["Node"]);
		$urllistfile .= $link."\n";
		$link = str_replace("&", "&amp;", $link);
		$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
	}
}
//RSS END

//HELP FILE BEGIN
		$dir = "help/";
		if (is_dir($dir))
		{
			if ($dh = opendir($dir))
			{
				$File[0]["count"] = 0;
				$i = 0;
				while (($file = readdir($dh)) !== false)
				{
					if(filetype($dir . $file) == "file")
					{
						if($file != "index.htm" AND $file != "")
						{
						$i++;
						$File[$i]["Name"] = $file;
						$File[0]["count"] = $i;
						}
					}
				}
				$File[0]["count"] = $i;
				closedir($dh);
			}
		}
	
		if($File[0]["count"] > 0)
		{
			
			for($i = 0; $i < $File[0]["count"]; $i++)
			{
				if($File[$i]["Name"] != "index.htm" AND $File[$i]["Name"] != "")
				{
					$explod = explode(".",$File[$i]["Name"]);
					$URLPE = NULL;
					$URLPE =  decodeUrlAttribute("P",$value1["Node"]);
					$link =  $sitemaplocation.encodeUrlAttribute("P", "transport", $explod[3], "html", $explod[1])."&Filename=".$File[$i]["Name"];
					$urllistfile .= $link."\n";
					$link = str_replace("&", "&amp;", $link);
					$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
				}
			}
		}
//HELP FILE END

$sitemapfile .= "</urlset>";



/*
//SITEMAP
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/xml');
header('Content-Disposition: attachment; filename="sitemap.xml"');
print $sitemapfile;
//SITEMAP
*/
//URLLIST
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/txt');
header('Content-Disposition: attachment; filename="urllist.txt"');
print $urllistfile;
//URLLIST

?>