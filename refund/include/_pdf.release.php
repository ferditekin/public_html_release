<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

//echo ' burası 7.001 ';
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="<?php echo $DOCTYPELang; ?>" 
dir="<?php echo $DOCTYPEDir; ?>" 
xml:lang="<?php echo $DOCTYPELang; ?>" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
><head>
  <meta content="text/html; charset=UTF-8" http-equiv="content-type" />
  <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
  <title><?php print $_LANG["Print"]." | ".$page["Title"]; ?></title>
  <meta name="keywords" content="<?php print $page["Key"]; ?>" />
  <meta name="description" content="<?php print $page["Description"]; ?>" />
  <meta name="copyright" content="&copy; <?php print date("Y"); ?> Polimore" />
  <meta name="pragma" content="no-cache" />
  <meta http-equiv="cache-control" content="no-cache" />
  <meta http-equiv="expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <link href="<?php print $template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $template; ?>polimore.pdf.css" rel="stylesheet" />
  <link rel="canonical" href="<?php echo $HOSTNAME.$_LANG['Canonical']; ?>" />
<?php

//echo ' burası 7.002 ';

if($_GET["SESSION"] == "CLOSE")
{
	if(isset($_SESSION["USRID"]) OR isset($_SESSION["USRNM"]))
	{
		unset($_SESSION["USRID"]);
		unset($_SESSION["USRNM"]);
	}
}

//echo ' burası 7.003 ';

$css_print_logo = "<img src='".$template."print.logo.gif' alt='print logo' />";
if(isset($_SESSION["USRID"]))
{
  //echo ' burası 7.004 ';

	//ConnectDb();
	$query	= "select ORGID, UCOMPANY, UCOMPANYSITE, UNAME, USIRNAME from Refund_User where UID='".$_SESSION["USRID"]."'";
	$result = FetchDb($query);

  //echo ' burası 7.005 ';

	if($result->ORGID == 0)
	{
    //echo ' burası 7.006 ';
		$css_print_logo = "<img src='".$template."print.logo.gif' alt='print logo' />";
	}
	else if($result->ORGID != 0)
	{ 
    //echo ' burası 7.007 ';
		$companytaxslogo = $template."company.logo/taxs.logo.".$_SESSION["ORGID"].".gif";
		$companyetaxslogo = $template."company.logo/e.taxs.logo.".$_SESSION["ORGID"].".gif";
		if(file_exists($companytaxslogo))
		{
      //echo ' burası 7.008 ';

			$query	= "select UCOMPANY, UCOMPANYSITE from Refund_User where UID='".$result->ORGID."'";
			$result2 = FetchDb($query);
			$taxslogo = '<img style="border: 0px solid;" src="'.$companytaxslogo.'" align="middle">';
			$etaxslogo = '<img style="border: 0px solid;" src="'.$companyetaxslogo.'" align="right">';
			$css_print_logo = '<div><table width="100%" cellpadding="0" cellspacing="0" border="0">
			<tr valign="top">
			<td><img style="border: 0px solid;" src="'.$companytaxslogo.'" align="middle"><br/><span style="float:left; text-align: left;" class="printoutmore">'.$result2->UCOMPANYSITE.'</span></td>
			<td align="center"></td>
			<td align="right">'.$etaxslogo.date("d.m.Y").'<br/>&nbsp;<span style="float:right; text-align: right;" class="printoutmore">'.$result->UNAME.' '.$result->USIRNAME.'&nbsp;</span></td></tr>
			</table></div>';
			//$css_print_logo = '<div>'.$taxslogo.'<img style="border: 0px solid;" src="'.$companyetaxslogo.'" align="right"><span style="float:right; text-align: right;" class="poli">'.date("d.m.Y").'</span></div><br/><div><span style="float:left; text-align: left;" class="printoutmore">'.$result2["UCOMPANYSITE"].'</span><span style="float:right; text-align: right;" class="printoutmore">'.$result["UNAME"].' '.$result["USIRNAME"].'</span></div><br/>';
		}
		else
		{
      //echo ' burası 7.009 ';

			$query	= "select UCOMPANY, UCOMPANYSITE from Refund_User where UID='".$result->ORGID."'";
			$result2 = FetchDb($query);
			$taxslogo = "";
			$css_print_logo = '<div><span class="printoutpoli">'.$result2->UCOMPANY.'</span><span style="float:right; text-align: right;" class="poli">'.date("d.m.Y").'</span></div><br/><div><span style="float:left; text-align: left;" class="printoutmore">'.$result2->UCOMPANYSITE.'</span><span style="float:right; text-align: right;" class="printoutmore">'.$result->UNAME.' '.$result->USIRNAME.'</span></div><br/>';
		}
	}
}
?>
</head>
<body>
<header>
<table border="0" cellpadding="0" cellspacing="0" width="100%" class="FormWhite">
    <thead>
    <tr>
      <td></td>
      <td><?php print $css_print_logo; ?>
       <hr />
      </td>
      <td></td>
    </tr>
    </thead>
</table>
</header>
<footer>
<table border="0" cellpadding="0" cellspacing="0" width="100%" class="FormWhite">
    <tfoot>
    <tr>
      <td colspan="3"><hr /></td>
    </tr>
    <tr>
      		<?php
            $currentSessionId = session_id();
            $timeblock = substr(''.time().'',0,8);
            $_SESSION['BASECONTROLBARCODE'.$timeblock] = true;
            $_SESSION['BASECONTROLPAGEID'] = $URLPE['PageId'];

            $TEMP = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);
            parse_str($TEMP, $output);
            if(isset($output['amp;F'])){ $output['F'] = $output['amp;F']; unset($output['amp;F']); }

            $cut1 = mb_substr($output['P'], 0, 1, 'UTF-8');
            $cut2 = mb_substr($output['P'], 1, 4, 'UTF-8');
            $cut3 = mb_substr($output['P'], 5, 1, 'UTF-8');
            $cut4 = mb_substr($output['P'], 6, null, 'UTF-8');
            $output['C'] = $currentSessionId ?? '';
            $output['PLAN']['P'] = $cut1;
            $output['PLAN']['L'] = $cut2;
            $output['PLAN']['A'] = $cut3;
            $output['PLAN']['N'] = $cut4;
            $_SESSION['PLAN'] = $output['PLAN'];
            $EAN_13_Code = '8690000000000';
            $injection_to_get_php = ''.$cut1.''.$cut2.''.$cut3.''.$cut4.'';
            $countcutting = strlen($injection_to_get_php);
            $countcurrent1 = 13 - $countcutting;
            $countcurrent2 = 0;
            if($countcutting<13)
            {
                $countcurrent1 = 13 - $countcutting;
                $cut5 = mb_substr($EAN_13_Code, $countcurrent2, $countcurrent1, 'UTF-8');
                $injection_to_get_php = ''.$cut5.''.$injection_to_get_php;
            } 
            else
            {
                $injection_to_get_php = $EAN_13_Code;
            } 
            $injection_to_get_php2 = 'P'.$cut1.'.L'.$cut2.'.A'.$cut3.'.N'.$cut4;
            $barcodeHTMLCSSLIB = $HOSTNAME.$template.'PolimoreBarcodeImage.v4.ean13.php';

            //.$barcodeHTMLCSSLIB.'?C='.$currentSessionId.'&amp;code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.
          ?>
    <td>
      <div>
     <a href='<?php echo 'http://192.168.0.14/~ferditekin/'; ?>'><span class="poli">Poli</span><span class="more">more</span></a><span class="copyright"> &copy; <a href='<?php echo $HOSTNAME; ?>' class='copyright'><?php print $_LANG["Product"]; ?></a> <?php print date("Y"); ?></span><span class="copyright"> <?php print $_LANG["AllRightsReserved"]; ?></span>
    </div>
      
    </td>

     <td>
      <span><?php echo $_LANG['PageNumber'].': '; ?></span>
      <span class="page-number"></span>
    </td>

      <td align="right" valign="bottom">
      <img src="<?php echo $barcodeHTMLCSSLIB.'?C='.$currentSessionId.'&amp;code='.$injection_to_get_php.'" title="'.$injection_to_get_php2; ?>" style="margin: 0 auto; border: 0px; vertical-align:bottom" alt="Barcode" />
      <img src="<?php print $template; ?>16-arrow-left.gif" style="margin: 0 auto; border: 0px; vertical-align:middle" alt="Geri" /></a>
      <a href="#" onclick="window.print();return false;"><img src="<?php print $template; ?>printer.gif" style="margin: 0 auto; border: 0px; vertical-align:middle" alt="Yazdır" /></a><a href="javascript:history.back(1);">
      </td>
    </tr>
    </tfoot>
</table>
</footer>
<main>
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
</main>
</body>
</html>
