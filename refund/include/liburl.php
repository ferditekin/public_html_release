<?php
function decodeUrlAttribute($name = "P", $value = 0)
{
	$url["Application"]	= "";
	$url["Language"]	= "";
	$url["FileType"]	= "";
	$url["PageId"]		= "";

	$lang[1]	= "us";
	$lang[49]	= "de";
	$lang[44]	= "en";
	$lang[90]	= "tr";
	$lang[31]	= "nl";
	$lang[33]	= "fr";
	$lang[34]	= "es";
	$lang[972]	= "il";
	$lang[39]	= "it";
	$lang[81]	= "jp";
	$lang[7]	= "ru";
	$lang[86]	= "cn";
	$lang[359]	= "bg";
	$lang[30]	= "gr";
	$lang[82]	= "kr";
	$lang[351]	= "pt";
	$lang[966]	= "ur";

	$filetype[1] = "html";
	$filetype[2] = "pdf";
	$filetype[3] = "print";
	$filetype[4] = "xhtml";
	$filetype[5] = "excel";
	$filetype[6] = "rss";
	$filetype[7] = "invoice";
	$filetype[8] = "blank";
	$filetype[9] = "excellist";

	$app[1] = "website";
	$app[2] = "mtbf";
	$app[3] = "transport";
	$app[4] = "news";
	$app[5] = "refund";

	if($name == "P")
	{
		$temp = (int)substr($value, 0, 1)+0;

		if(isset($app[$temp]) && $app[$temp] != "")$url["Application"] = $app[$temp];
		else $url["Application"] = "refund";

		$temp = (int)substr($value, 1, 4)+0;

		if(isset($lang[$temp]) && $lang[$temp] != "")$url["Language"] = $lang[$temp];
		else $url["Language"] = "tr";

		$url["Language"] = "tr";
		$temp = (int)substr($value, 5, 1)+0;

		if(isset($filetype[$temp]) && $filetype[$temp] != "")$url["FileType"] = $filetype[$temp];
		else $url["FileType"] = "html";

		$temp = substr($value, 6, 30);
		$url["PageId"] = ((int)$temp + 0);
	}

	return $url;
}

function encodeUrlAttribute($name = "P", $urlapp = '', $urllang = 'tr', $urlfile = 0, $urlpage = 0)
{
	global $WEB;

	$lang["us"] = "0001";
	$lang["de"] = "0049";
	$lang["en"] = "0044";
	$lang["tr"] = "0090";
	$lang["nl"] = "0031";
	$lang["fr"] = "0033";
	$lang["es"] = "0034";
	$lang["il"] = "0972";
	$lang["it"] = "0039";
	$lang["jp"] = "0081";
	$lang["ru"] = "0007";
	$lang["cn"] = "0086";
	$lang["bg"] = "0359";
	$lang["gr"] = "0030";
	$lang["kr"] = "0082";
	$lang["pt"] = "0351";
	$lang["ur"] = "0966";

	$file["html"]	= "1";
	$file["pdf"]	= "2";
	$file["print"]	= "3";
	$file["xhtml"]	= "4";
	$file["excel"]	= "5";
	$file["rss"]	= "6";
	$file["invoice"]= "7";
	$file["blank"]= "8";
	$file["excellist"]= "9";

	$app["website"]		= "1";
	$app["mtbf"]		= "2";
	$app["transport"]	= "3";
	$app["news"]		= "4";
	$app["refund"]		= "5";

	//if($name == "P")
	{
		if($app[$urlapp] != "")$url["Application"] = $app[$urlapp];
		else $url["Application"] = "1";
		if($lang[$urllang] != "")$url["Language"] = $lang[$urllang];
		else $url["Language"] = "0090";
		if($file[$urlfile] != "")$url["FileType"] = $file[$urlfile];
		else $url["FileType"] = "1";
		if($urlpage != "")$url["PageId"] = "".$urlpage."";
		else $url["PageId"] = "0";
	}
	

	$File = strtolower($WEB[$urllang][$url["PageId"]]["Title"]);
	$File = mb_convert_case($File, MB_CASE_LOWER, 'UTF-8');
	$File = strtr($File, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
	if($File != "")$File = "&amp;F=".str_replace(" ", ".", $File).".xhtml";

	if($name == "")
	{
		$result = $url["Application"].$url["Language"].$url["FileType"].$url["PageId"];
		if(strlen($result) % 2 != 0)$result = "0".$result;
	}
	else $result = $name."=".$url["Application"].$url["Language"].$url["FileType"].$url["PageId"];
	
	$result = str_replace("&", "&amp;", $result);
	return $result.$File;
}

function index_strip_html_tags($text)
{
    $text = preg_replace(
        array(
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
            '@</?((address)|(blockquote)|(center)|(del))@iu',
            '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
            '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
            '@</?((table)|(th)|(td)|(caption))@iu',
            '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
            '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
            '@</?((frameset)|(frame)|(iframe))@iu',
        ),
        array(
            ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
            "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0",
            "\n\$0", "\n\$0",
        ),
        $text );
    return strip_tags( $text );
}
?>