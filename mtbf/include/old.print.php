<?
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html lang="<?php print $DOCTYPELang; ?>" dir="<?php print $DOCTYPEDir; ?>" xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
  <meta content="text/html; charset=utf-8" http-equiv="content-type">
  <title><?php print $_LANG["Print"]." | ".$page["Title"]; ?></title>
  <meta name="keywords" content="<?php print $page["Key"]; ?>" />
  <meta name="description" content="<?php print $page["Description"]; ?>" />
  <meta name="copyright" content="&copy; 2010 Polimore" />
  <meta name="pragma" content="no-cache">
  <meta http-equiv="cache-control" content="no-cache">
  <meta http-equiv="expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <meta name="date" content="<?php echo date("Y-m-d\TH:m:s")."+0100"; ?>" />
  <link href="<?php print $template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $template; ?>polimore.css" rel="stylesheet" />
<?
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

$css_print_logo = "<img src='".$template."print.logo.gif' alt='print logo' />";
if(isset($_SESSION["USRID"]))
{
	ConnectDb();
	$query	= "select ORGID, UCOMPANY, UCOMPANYSITE, UNAME, USIRNAME from Mtbf_User where UID='".$_SESSION["USRID"]."'";
	$result = FetchDb($query);
	if($result["ORGID"] == 0)
	{
		$css_print_logo = "<img src='".$template."print.logo.gif' alt='print logo' />";
	}
	else if($result["UCOMPANY"] != '')
	{
		$css_print_logo = '<div><span class="printoutpoli">'.$result["UCOMPANY"].'</span><span style="float:right; text-align: right;" class="poli">'.date("d.m.Y").'</span></div><br/><div><span style="float:left; text-align: left;" class="printoutmore">'.$result["UCOMPANYSITE"].'</span><span style="float:right; text-align: right;" class="printoutmore">'.$result["UNAME"].' '.$result["USIRNAME"].'</span></div><br/>';
	}
	else
	{
		$query	= "select Name from Mtbf_Group where ORGID='".$result["ORGID"]."'";
		$result2 = FetchDb($query);
		if($result2["Name"] == "POLIMORE")$css_print_logo = '<div><img src="'.$template.'print.logo.gif" alt="print logo" /><span style="float:right; text-align: right;" class="poli">'.date("d.m.Y").'</span></div><br/><div><span style="float:left; text-align: left;" class="printoutmore">'.$result["UCOMPANYSITE"].'</span><span style="float:right; text-align: right;" class="printoutmore">'.$result["UNAME"].' '.$result["USIRNAME"].'</span></div><br/>';
		else $css_print_logo = '<div><span class="printoutpoli">'.$result2["Name"].'</span><span style="float:right; text-align: right;" class="poli">'.date("d.m.Y").'</span></div><br/><div><span style="float:left; text-align: left;" class="printoutmore">'.$result["UCOMPANYSITE"].'</span><span style="float:right; text-align: right;" class="printoutmore">'.$result["UNAME"].' '.$result["USIRNAME"].'</span></div><br/>';
	}
}
?>
</head>
<body <?php print $loadbody; ?>>
<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" class="FormWhite">
    <thead>
    <tr>
      <td></td>
      <td ><?php print $css_print_logo; ?><hr size='1' noshade='noshade' /></td>
      <td></td>
    </tr>
    </thead>
    <tbody>
    <tr>
      <td></td>
      <td>
      <table width="100%">
        <tbody>
          <tr>
            <td valign="top">
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
              <tbody>
                <tr>
                  <td></td>
                  <td valign="top" class="table_b_ttext1j"><?php print $page["Text"]; ?></td>
                  <td></td>
                </tr>
              </tbody>
            </table>
            </td>
          </tr>
        </tbody>
      </table>
      </td>
      <td></td>
    </tr>
    </tbody>
    <tfoot>
    <tr>
      <td></td>
      <td>
      <hr size='1' noshade='noshade' /><a href="#" onclick="window.print();return false;"><img src="<?php print $template; ?>printer.gif" border="0" align="right" /></a><a href="javascript:history.back(1);"><img src="<?php print $template; ?>16-arrow-left.gif" border="0" align="right" /></a>
      <img src="<?php print $template; ?>PolimoreBarcodeImage.php?code=<?php print encodeUrlAttribute("", $URLPE["Application"], $URLPE["Language"], $URLPE["FileType"], $URLPE["PageId"]); ?>" align="right" alt="Barcode" title="Barcode" /><a href='http://www.polimore.com'><span class="poli">Poli</span><span class="more">more</span></a><span class="copyright"> &copy; <a href='http://mtbf.polimore.com' class='copyright'><?php print $_LANG["Product"]; ?></a> 2010</span><span class="copyright"> <?php print $_LANG["AllRightsReserved"]; ?></span></td>
      <td></td>
    </tr>
    </tfoot>
</table>
            <?php if(0){ ?>
			<!-- Start Quantcast tag -->
			<script type="text/javascript">
			_qoptions={
			qacct:"p-03kn2QzzaRVOg"
			};
			</script>
			<script type="text/javascript" src="http://edge.quantserve.com/quant.js"></script>
			<noscript>
			<img src="http://pixel.quantserve.com/pixel/p-03kn2QzzaRVOg.gif" style="display: none;" border="0" height="1" width="1" alt="Quantcast"/>
			</noscript>
			<!-- End Quantcast tag -->
			<?php } ?>
</body>
</html>