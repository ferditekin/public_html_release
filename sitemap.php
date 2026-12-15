<?php
include ("include/pages.php");
include ("include/liburl.php");

$sitemapfile = '<?phpxml version="1.0" encoding="UTF-8"?>
<?phpxml-stylesheet type="text/xsl" href="gss.xsl"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.google.com/schemas/sitemap/0.84 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">
';
$sitemapfile .= "<url><loc>http://www.polimore.com/</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>1.00</priority></url>";

$urllistfile = "http://www.polimore.com/\n";
$sitemaplocation = "http://www.polimore.com/index.php?";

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
		$link =  $sitemaplocation.encodeUrlAttribute("P", "website", $key, "html", $value1["Node"]);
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
		$link =  $sitemaplocation.encodeUrlAttribute("P", "website", $key, "print", $value1["Node"]);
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
		$link =  $sitemaplocation.encodeUrlAttribute("P", "website", $key, "rss", $value1["Node"]);
		$urllistfile .= $link."\n";
		$link = str_replace("&", "&amp;", $link);
		$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
	}
}
//RSS END

//PDF BEGIN
$tempweb = $WEB;
foreach($tempweb as $key => $value)
{
	$tempweb1 = NULL;
	$tempweb1 = $value;
	foreach($tempweb1 as $key1 => $value1)
	{
		$URLPE = NULL;
		$URLPE =  decodeUrlAttribute("P",$value1["Node"]);
		$link =  $sitemaplocation.encodeUrlAttribute("P", "website", $key, "pdf", $value1["Node"]);
		$urllistfile .= $link."\n";
		$link = str_replace("&", "&amp;", $link);
		$sitemapfile .= "<url><loc>".$link."</loc><lastmod>".date("Y-m-d")."T".date("H:m:s")."+00:00</lastmod><changefreq>daily</changefreq><priority>0.50</priority></url>\n";
		
	}
}
//PDF END

$sitemapfile .= '</urlset>';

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