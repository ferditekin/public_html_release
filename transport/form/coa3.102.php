<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template, $URLPE, $HOSTNAME;
?>
<?php
if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "Single" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
{
?>
<?php
	$ID = 0;
	$error = 0;
	$check = 0;
	$COUNT = 0;
	$ndate = date("Y-m-d");
	if(isset($_GET["ID"]))$vehicleid = $_GET["ID"];
	else $vehicleid = 0;

	if($vehicleid)
	{
		ConnectDb();

		if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
						OR $_SESSION["USERLEVEL"] == "Vehicle" 
						OR $_SESSION["USERLEVEL"] == "All"
						OR $_SESSION["USERLEVEL"] == "All+Personnel"
						OR $_SESSION["USERLEVEL"] == "All+Management"))
		{
			$query = "select count(*) from Transport_Vehicle where (ID='".$vehicleid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result1 = FetchDb($query);
			$COUNT += $Result1["count(*)"];
		}
		else
		{
			$query = "select count(*) from Transport_Vehicle where (ID='".$vehicleid."' AND USERID='".$_SESSION["USRID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result1 = FetchDb($query);
			$COUNT += $Result1["count(*)"];
		}
		
		if($Result1["count(*)"] == 1)
		{
			$query = "select * from Transport_Vehicle where (ID='".$vehicleid."' AND ORGID='".$_SESSION["ORGID"]."' AND ($ndate < GSDate OR $ndate < RSDate))";
			$ResultV = FetchDb($query);
			
			$query = "select * from Transport_Organization where (Node='".$ResultV["Node"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$ResultOrg = FetchDb($query);
			
			$thisday = date("Y-m-d");
			$query = "select ID, Date, PName, PSirname, GFDate, GSDate, RFDate, RSDate, PAddress, PProvince, PDescription from Transport_Passenger where (Node='".$ResultV["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND (GSDate >= '".$thisday."' || RSDate >= '".$thisday."'))";
			$ResultPas = FetchDb2($query);
			
			$query = "select * from Mtbf_Tree where (Node='".$ResultV["Node"]."')";
			$ResultN = FetchDb($query);
			
			$query = "select * from Mtbf_User where (UID='".$_SESSION["ORGID"]."')";
			$ResultO = FetchDb($query);
			
			$query = "select * from Mtbf_Tree where ((Node='".(-1)*$ResultV["Tree"]."' OR Node='".$ResultV["Tree"]."'))";
			$ResultT = FetchDb($query);
			
			$query = "select * from Mtbf_User where (UID='".$_SESSION["USRID"]."')";
			$ResultU = FetchDb($query);
		}
	}
?>

<?php if($COUNT != 1)
{ // first bill order form
?>
<?php
} // first bill order form
else
{// second bill order form
?>
<?php
$expensesigntext = "&oplus;";
$pagecentertext = "ARAÇ HAREKET FİŞİ";

$pagedate = date("d.m.Y");
$pageno = $ResultV["ID"]."/0";
$nodename = $ResultN["Name"];
$nodenumber = $ResultN["Number"];
$treename = $ResultT["Name"];
$recorddate = ConvertMysqlToHtmlDate($ResultV["Date"], ".");
$recordno = $ResultV["ID"];
$recorddate2 = ConvertMysqlToHtmlDate($ResultOrg["Date"], ".");
$recordno2 = $ResultOrg["ID"];
$ordered = "";
$numberplate = $ResultV["VNumberPlate"];
if($ResultV["GFDate"] > $ResultV["RFDate"])$date1 = $ResultV["RFDate"];
else $date1 = $ResultV["GFDate"];
if($ResultV["GSDate"] > $ResultV["RSDate"])$date2 = $ResultV["RSDate"];
else $date2 = $ResultV["GSDate"];
$date1 = ConvertMysqlToHtmlDate($date1, ".");
$date2 = "-".ConvertMysqlToHtmlDate($date2, ".");
$time1 = ConvertIntToTime($ResultV["GFTimeHours"]).":".ConvertIntToTime($ResultV["GFTimeMinutes"])."-".ConvertIntToTime($ResultV["GSTimeHours"]).":".ConvertIntToTime($ResultV["GSTimeMinutes"]);
$time2 = " / ".ConvertIntToTime($ResultV["RFTimeHours"]).":".ConvertIntToTime($ResultV["RFTimeMinutes"])."-".ConvertIntToTime($ResultV["RSTimeHours"]).":".ConvertIntToTime($ResultV["RSTimeMinutes"]);
$description1 = $ResultV["VDescription"];
$description2 = $ResultOrg["ODescription"];
$ocrtelephone = $ResultOrg["OCRTelephone"];
$driver = $ResultV["VDName"]." ".$ResultV["VDSirname"];
if($ResultOrg["OrganizationName"] != "")$organization1 = $ResultOrg["OrganizationName"];
else $organization1 = "";
$organization2 = $ResultOrg["ORoute"];
$ocrname = $ResultOrg["OCRName"]." ".$ResultOrg["OCRSirname"];
$username = $ResultU["UNAME"]." ".$ResultU["USIRNAME"];
$company = $ResultO["UCOMPANY"]."<br/>".$ResultO["CompanyAddress"]."<br/>Tel: ".$ResultO["CompanyTelephone"]." Faks: ".$ResultO["CompanyFaxs"]."<br/>".$ResultO["CompanyTaxsPlace"]." : ".$ResultO["CompanyTaxsNo"];
if($ResultO["UCOMPANYSITE"])$company .= "<br/>".$ResultO["UCOMPANYSITE"];
$companytaxslogo = $template."company.logo/taxs.logo.".$_SESSION["ORGID"].".gif";
$companyetaxslogo = $tempplate."company.logo/e.taxs.logo.".$_SESSION["ORGID"].".gif";
if(file_exists($companytaxslogo))
{
	$taxslogo = '<img style="border: 0px solid;" alt="Taxs" title="Taxs" src="'.$companytaxslogo.'" align="middle">';
}
else $taxslogo = "";

if(file_exists($companyetaxslogo))
{
	$etaxslogo = '<img style="border: 0px solid ;" alt="Taxs" title="Taxs" src="'.$companyetaxslogo.'" align="middle">';
}
else $etaxslogo = "";

$PassText = "";
if($ResultPas[0]["_count"] > 0)
{
	for($i = 0; $i < $ResultPas[0]["_count"]; $i++)
	{
		$PassText .=
		'
		      <tr>
	            <td>'.ConvertMysqlToHtmlDate($ResultPas[$i]["Date"], ".").'
	            </td>
	            <td align="right">'.$ResultPas[$i]["ID"].'
	            </td>
	            <td>&hearts; '.$ResultPas[$i]["PName"].' '.$ResultPas[$i]["PSirname"].'
	            </td>
	            <td>'.$ResultPas[$i]["PAddress"].' '.$ResultPas[$i]["PProvince"].'
	            </td>
	            <td>'.$ResultPas[$i]["PDescription"].'
	            </td>
	          </tr>
		';
	}
}
else
{
	$PassText = "";
}

//BARCODE PRE CREATION
    $currentSessionId = session_id();

		$TEMP = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);
		parse_str($TEMP, $output);
		if(isset($output['amp;F'])){ $output['F'] = $output['amp;F']; unset($output['amp;F']); }

    $cut1 = mb_substr($output['P'], 0, 1, 'UTF-8');
		$cut2 = mb_substr($output['P'], 1, 4, 'UTF-8');
		$cut3 = mb_substr($output['P'], 5, 1, 'UTF-8');
		//$cut4 = mb_substr($output['P'], 6, null, 'UTF-8'); 
    $cut4 = $ResultVE["ID"];

		$output['C'] = $currentSessionId ?? '';
		$output['PLAN']['P'] = $cut1;
		$output['PLAN']['L'] = $cut2;
		$output['PLAN']['A'] = $cut3;
		$output['PLAN']['N'] = $cut4; //$ResultVE["ID"]; //$cut4;
		$_SESSION['PLAN'] = $output['PLAN'];
		$EAN_13_Code = '0000000000000';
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
//BARCODE PRE CREATION

echo
'
<table cellpadding="4" cellspacing="0" width="100%">
  <tbody>
    <tr>
      <td valign="top" class="taxstext1" width="33%" rowspan="2">
      '.$taxslogo.'<br/>
'.$company.'
      </td>
      <td align="center" class="taxstext2">
      '.$etaxslogo.'<br/>
      <font size="6"><b>'.$pagecentertext.'</b></font>
      </td>
      <td align="right" valign="top">
      <table align="right" class="taxs">
        <tbody>
          <tr>
            <th align="right">
            <b>TARİH:</b>
            </th>
            <td>'.$pagedate.'
            </td>
          </tr>
          <tr>
            <th align="right">
            <b>NO:</b>
            </th>
            <td>A'.$pageno.'
            </td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
    <tr>
      <td colspan="2">
      <table class="taxs" width="100%">
        <tbody>
          <tr>
            <th align="center" rowspan="2">
            <b>'.$treename.'</b>
            </th>
            <th align="center">
            <b>ŞEMA NUMARASI</b>
            </th>
            <th align="center">
            <b>ŞEMA ADI</b>
            </th>
          </tr>
          <tr>
            <td align="center">'.$nodenumber.'
            </td>
            <td>'.$nodename.'
            </td>
          </tr>
        </tbody>
      </table>
      </td>
    </tr>
    <tr>
      <td colspan="3">
      <table class="taxs" width="100%">
        <tbody>
          <tr>
            <th colspan="2" align="center">
            <b>KAYDIN</b>
            </th>
            <th rowspan="2" align="center">
            <b>DÜZENLENEN</b>
            </th>
            <th rowspan="2" align="center">
            <b>ARAÇ / ORGANİZASYON / YOLCU</b></th>
            <th rowspan="2" align="center"><b>AÇIKLAMA</b>
            </th>
          </tr>
          <tr>
            <th align="center">
            <b>TARİH</b>
            </th>
            <th align="center">
            <b>NO</b>
            </th>
          </tr>
          <tr>
            <td>'.$recorddate.'
            </td>
            <td align="right">'.$recordno.'
            </td>
            <td>'.$driver.'
            </td>
            <td>'.$numberplate.'
            </td>
            <td>'.$date1.$date2.' '.' '.$time1.' '.' '.$time2.' '.$description1.'
            </td>
          </tr>
          <tr>
            <td>'.$recorddate2.'
            </td>
            <td align="right">'.$recordno2.'
            </td>
            <td>'.$ocrname.'
            </td>
            <td>'.$organization1.'
            </td>
            <td>'.$organization2.' '.$description2.' '.$ocrtelephone.'
            </td>
          </tr>
          '.$PassText.'
          <tr>
            <td></td>
            <td align="right"></td>
            <td></td>
            <td></td>
            <td></td>
          </tr>
        </tbody>
      </table>
      <br/>
      </td>
    </tr>
    <tr>
      <td align="center" >
      <table class="taxs" width="100%">
        <tbody>
          <tr>
            <th align="center">
            <b>DÜZENLEYEN</b>
            </th>
            <th align="center">
            <b>ONAYLAYAN</b>
            </th>
          </tr>
          <tr>
            <td align="center">'.$username.'<br/><br/>
            </td>
            <td style="text-align: center;">
            </td>
          </tr>
        </tbody>
      </table>
      
      </td>
      <td colspan="2" class="taxstext2" align="right">
		<font size="6"><b>'.$expensesigntext.' </b> </font>
		<img src="'.$barcodeHTMLCSSLIB.'?C='.$currentSessionId.'&amp;code='.$injection_to_get_php.'&amp;size=40" alt='.$injection_to_get_php.' title="'.$injection_to_get_php2.'" align="absmiddle" />
      </td>
    </tr>
  </tbody>
</table>
';
?>
<?php
}
}
?>