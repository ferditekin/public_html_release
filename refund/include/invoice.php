<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");
?><?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="<?php echo $DOCTYPELang; ?>" 
dir="<?php echo $DOCTYPEDir; ?>" 
xml:lang="<?php echo $DOCTYPELang; ?>" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
>
<head>
  <meta content="text/html; charset=UTF-8" http-equiv="content-type" />
  <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
  <title><?php print $_LANG["Print"]." | ".$page["Title"]; ?></title>
  <meta name="keywords" content="<?php print $page["Key"]; ?>" />
  <meta name="description" content="<?php print $page["Description"]; ?>" />
  <meta name="copyright" content="&copy; <?php print date("Y"); ?> Polimore" />
  <meta name="pragma" content="no-cache" />
  <meta http-equiv="cache-control" content="no-cache" />
  <meta http-equiv="Expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <link href="<?php print $HOSTNAME.$template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $HOSTNAME.$template; ?>polimore.print.css" rel="stylesheet" />
  <link rel="canonical" href="<?php echo $HOSTNAME.$_LANG['Canonical']; ?>" />
<?php

if(isset($_GET["SESSION"]) && $_GET["SESSION"] == "CLOSE")
{
	if(isset($_SESSION["USRID"]) OR isset($_SESSION["USRNM"]))
	{
		unset($_SESSION["USRID"]);
		unset($_SESSION["USRNM"]);
	}
}
?>
</head>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="100%" class="FormWhite">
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
</table>
</body>
</html>