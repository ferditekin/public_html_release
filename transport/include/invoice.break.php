<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html lang="<?php print $DOCTYPELang; ?>" dir="<?php print $DOCTYPEDir; ?>" xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
  <meta content="text/html; charset=utf-8" http-equiv="content-type">
  <title><?php print $_LANG["Print"]." | ".$page["Title"]; ?></title>
  <meta name="keywords" content="<?php print $page["Key"]; ?>" />
  <meta name="description" content="<?php print $page["Description"]; ?>" />
  <meta name="copyright" content="&copy; 2007 Polimore" />
  <meta http-equiv="Expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <meta name="date" content="<?php echo date("Y-m-d\TH:m:s")."+0100"; ?>" />
  <link href="<?php print $template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $template; ?>polimore.css" rel="stylesheet" />
<?php
if($_GET["WORLD"] == "OK")
{
	if(isset($_SESSION["UIS"]))setGeoMap($_SESSION["UIS"]);
	else setGeoMap("");
	$loadbody = "onload=\"initialize()\" onunload=\"GUnload()\"";
}
else $loadbody="";

if($_GET["SESSION"] == "CLOSE")
{
	if(isset($_SESSION["USRID"]) OR isset($_SESSION["USRNM"]))
	{
		unset($_SESSION["USRID"]);
		unset($_SESSION["USRNM"]);
	}
}
?>
</head>
<body <?php print $loadbody; ?>>
<?php print $page["Text"]; ?>
</body>
</html>