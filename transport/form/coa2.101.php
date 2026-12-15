<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template, $URLPE, $HOSTNAME;
?>
<?php
  $taxno1 = '';
	$taxno2 = '';
	$taxno3 = '';
	$taxno4 = "&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;";
	$taxno5 = '';
	$taxno6 = '';
	$taxno7 = '';
	$taxno8 = '';
	$taxno9 = '';

if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Organization" 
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
	if(isset($_POST["expenseid"]))$expenseid = $_POST["expenseid"];
	else $expenseid = 0;
	if(isset($_POST["recordid"]))$recordid = $_POST["recordid"];
	else $recordid = 0;
	if(isset($_POST["expensetype"]))$expensetype = $_POST["expensetype"];
	else $expensetype = 0;
	if(isset($_POST["expensesign"]))$expensesign = $_POST["expensesign"];
	else $expensesign = -1;

	if($expenseid && $recordid)
	{
		ConnectDb();
		
		$query = "select count(*) from Transport_Organization where (ID='".$recordid."' AND ORGID='".$_SESSION["ORGID"]."')";
		$Result1 = FetchDb($query);
		$COUNT += $Result1["count(*)"];
		
		$query = "select count(*) from Transport_OrganizationExpense where (ID='".$expenseid."' AND OrganizationID='".$recordid."' AND ORGID='".$_SESSION["ORGID"]."' AND OPCollect <= 0 AND OIncome='".$expensesign."' )";
		$Result2 = FetchDb($query);
		$COUNT += $Result2["count(*)"];
		
		if($COUNT == 2)
		{
			$query = "select * from Transport_Organization where (ID='".$recordid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$ResultV = FetchDb($query);
			
			$query = "select * from Transport_OrganizationExpense where (ID='".$expenseid."' AND OrganizationID='".$recordid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$ResultVE = FetchDb($query);

			$query = "select * from Mtbf_User where (UID='".$_SESSION["ORGID"]."')";
			$ResultO = FetchDb($query);
			
			$query = "select * from Mtbf_User where (UID='".$_SESSION["USRID"]."')";
			$ResultU = FetchDb($query);
			
			$query = "select * from Transport_OrganizationExpense where (ID='".$expenseid."' AND OrganizationID='".$recordid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$ResultVE = FetchDb($query);
			
			$query = "update Transport_OrganizationExpense set OPCollect ='".(-1)*$expensetype."' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			QueryDb($query);

			$query = "select * from Transport_COA where (User='".$_SESSION["ORGID"]."' AND Node='".$ResultVE["Node"]."')";
			$ResultCOAN = FetchDb($query);
			
			$query = "select * from Transport_COA where (User='".$_SESSION["ORGID"]."' AND Node='".(-1)*$ResultVE["Tree"]."')";
			$ResultCOAT = FetchDb($query);
			
			$query = "select * from Transport_Organization where (ORGID='".$_SESSION["ORGID"]."' AND Node='".$ResultV["Node"]."')";
			$ResultOrg = FetchDb($query);
			
			$query = "select * from Transport_OrgOrganization where (OrganizationName='".$ResultVE["OOCollect"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$ResultVNO = FetchDb($query);
		}
	}
?>

<?php if($COUNT != 2)
{ // first bill order form
?>
<?php
} // first bill order form
else
{// second bill order form
?>
<?php
if($expensesign == 1)
{
	$expensesigntext = "+";
	if($expensetype == 3)$pagecentertext = "FATURA";
	else if($expensetype == 1)$pagecentertext = "TAHSİL FİŞİ";
	else if($expensetype == 2)$pagecentertext = "MAHSUP FİŞİ";
	else $pagecentertext = "EVRAK BAŞLIĞI YOK";
}
else if($expensesign == 0)
{
	$expensesigntext = "-";
	if($expensetype == 3)$pagecentertext = "FATURA";
	else if($expensetype == 1)$pagecentertext = "TEDİYE FİŞİ";
	else if($expensetype == 2)$pagecentertext = "MAHSUP FİŞİ";
	else $pagecentertext = "EVRAK BAŞLIĞI YOK";
}
else
{
	$expensesigntext = "N/A";
}
$pagedate = date("d.m.Y");
$pageno = $ResultVE["OrganizationID"]."/".$ResultVE["ID"];
$coanodenumber = $ResultCOAN["Number"];
$coanodename = $ResultCOAN["Name"];
$coatreenumber = $ResultCOAT["Number"];
$coatreename = $ResultCOAT["Name"];
$recorddate = ConvertMysqlToHtmlDate($ResultVE["ORDate"], ".");
$recordno = $ResultVE["ID"];
$ordered = "";
if($ResultVE["OOCollect"] != "")
{
	//$ordered .= $ResultVE["OOCollect"]." ";
	$ordered .= " ".$ResultVNO["OrganizationName"];
	$ordered .= " ".$ResultVNO["OTaxsNo"];
	$ordered .= " ".$ResultVNO["OSSN"];
	$ordered .= " ".$ResultVNO["OSSN2"];
	$ordered .= " ".$ResultVNO["OAddress"];
	$ordered .= " ".$ResultVNO["OZipcode"];
	$ordered .= " ".$ResultVNO["OState"];
	$ordered .= " ".$ResultVNO["OProvince"];
	$ordered .= " ".$ResultVNO["OCity"];
	$ordered .= " ".$ResultVNO["ORName"];
	$ordered .= " ".$ResultVNO["ORSirname"];
	$ordered .= " ".$ResultVNO["ORSSN"];
	$taxno1 = $pageno;
	$taxno2 = $ResultVNO["OSSN"]." ".$ResultVNO["OSSN2"];
	$taxno3 = $ResultVNO["OTaxsNo"];
	$taxno4 = "&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;";
	$taxno5 = $ResultVE["OTaxsSerialNo"];
	$taxno6 = $ResultVE["OTaxsOrderNo"];
	$taxno7 = $recorddate;
	$taxno8 = $ResultVE["ID"];
	$taxno9 = $pagedate;
}
if($ResultVE["ONCollect"] != "")
{
	$ordered .= $ResultVE["ONCollect"];
}
if($ordered == "")
{
	$ordered .= " ".$ResultVE["OName"];
	$ordered .= " ".$ResultVNO["OTaxsNo"];
	$ordered .= " ".$ResultVNO["OSSN"];
	$ordered .= " ".$ResultVNO["OSSN2"];
	$ordered .= " ".$ResultVNO["OAddress"];
	$ordered .= " ".$ResultVNO["OZipcode"];
	$ordered .= " ".$ResultVNO["OState"];
	$ordered .= " ".$ResultVNO["OProvince"];
	$ordered .= " ".$ResultVNO["OCity"];
	$ordered .= " ".$ResultVNO["ORName"];
	$ordered .= " ".$ResultVNO["ORSirname"];
	$ordered .= " ".$ResultVNO["ORSSN"];
	$taxno1 = $pageno;
	$taxno2 = $ResultVNO["OSSN"]." ".$ResultVNO["OSSN2"];
	$taxno3 = $ResultVNO["OTaxsNo"];
	$taxno4 = "&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;";
	$taxno5 = $ResultVE["OTaxsSerialNo"];
	$taxno6 = $ResultVE["OTaxsOrderNo"];
	$taxno7 = $recorddate;
	$taxno8 = $ResultVE["ID"];
	$taxno9 = $pagedate;
}
if(isset($ResultVNO["OrganizationName"]))$ordered2 = $ResultVNO["OrganizationName"]; else $ordered2 = '';
$taxto = $ordered;
$numberplate = $ResultVE["OName"];
$description = $ResultVE["ODescription"];
$description1 = $ResultV["OCRName"]." ".$ResultV["OCRSirname"];
if($ResultOrg["OrganizationName"] != "")$description2 = $ResultOrg["OrganizationName"]." ".$ResultOrg["ORoute"];
else $description2 = "";
$amount = $ResultVE["OAmount"];
$totalamount = $amount;
$taxs = $ResultVE["OTaxs"];
//$withouttaxs = $totalamount - ($totalamount * $taxs / 100);
$withouttaxs = ($totalamount/(($taxs + 100) / 100));
$money = DoubleToTaxs($totalamount, $taxs);
$username = $ResultU["UNAME"]." ".$ResultU["USIRNAME"];
$company = $ResultO["UCOMPANY"]."<br/>".$ResultO["CompanyAddress"]."<br/>Tel: ".$ResultO["CompanyTelephone"]." Faks: ".$ResultO["CompanyFaxs"]."<br/>".$ResultO["CompanyTaxsPlace"]." : ".$ResultO["CompanyTaxsNo"];
if($ResultO["UCOMPANYSITE"])$company .= "<br/>".$ResultO["UCOMPANYSITE"];
$companytaxslogo = $template."company.logo/taxs.logo.".$_SESSION["ORGID"].".gif";
$companyetaxslogo = $template."company.logo/e.taxs.logo.".$_SESSION["ORGID"].".gif";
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
      <td valign="top" class="taxstext1" width="33%" >
      '.$taxslogo.'<br/>
      </td>
      <td align="center" class="taxstext2">
      '.$etaxslogo.'<br/>
      <font size="6"><b>'.$pagecentertext.'</b></font>
      </td>
      <td align="right" valign="top" class="taxstext1">'.$company.'<br/>
      </td>
    </tr>
    <tr>
      <td valign="top">
	      <table align="top" class="taxs" width="100%" height="100%">
	      <tbody>
	      <tr>
	      <td>
			Sn. '.$taxto.'
		  </td>
		  </tr>
		  </tbody>
		  </table>
      </td>
      <td valign="top">
      <table class="taxs" width="100%" height="100%">
        <tbody>
          <tr>
            <th align="center" colspan="2">
            <b>'.$coatreename.'</b>
            </th>
          </tr>
          <tr>
            <th align="center">
            <b>HESAP KODU</b>
            </th>
            <th align="center">
            <b>HESAP ADI</b>
            </th>
          </tr>
          <tr>
            <td align="center">'.$coanodenumber.'
            </td>
            <td>'.$coanodename.'
            </td>
          </tr>
        </tbody>
      </table>
      </td>
      <td valign="top">
      <table align="right" class="taxs" width="100%" height="100%">
        <tbody>
          <tr>
            <th align="right">
            <b>EVRAK NO:</b>
            </th>
            <td>'.$taxno1.'
            </td>
            <th align="right">
            <b>SERİ <strong>'.$taxno5.'</strong> SIRA NO:</b>
            </th>
            <td>'.$taxno6.'
            </td>
          </tr>
          <tr>
            <th align="right">
            <b>MÜŞTERİ SGN:</b>
            </th>
            <td>'.$taxno2.'
            </td>
            <th align="right">
            <b>SEVK TARİHİ:</b>
            </th>
            <td>'.$taxno7.'
            </td>
          </tr>
          <tr>
            <th align="right">
            <b>MÜŞTERİ V.D.:</b>
            </th>
            <td>'.$taxno3.'
            </td>
            <th align="right">
            <b>SEVK NO:</b>
            </th>
            <td>'.$taxno8.'
            </td>
          </tr>
          <tr>
            <th align="right">
            <b>V.D. HESAP NO:</b>
            </th>
            <td>'.$taxno4.'
            </td>
            <th align="right">
            <b>FATURA TARİHİ:</b>
            </th>
            <td>'.$taxno9.'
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
            <th align="center">
            <b>DÜZENLENEN</b>
            </th>
            <th align="center">
            <b>ORGANİZASYON ADI</b></th>
            <th align="center"><b>AÇIKLAMA</b>
            </th>
            <th align="center">
            <b>KVD ORANI</b>
            </th>
            <th align="center">
            <b>KVD TUTARI</b>
            </th>
            <th align="center">
            <b>KVD\'siz TUTAR</b>
            </th>
          </tr>
          <tr>
            <td>'.$ordered2.'
            </td>
            <td>'.$numberplate.'
            </td>
            <td>'.$description1.' '.$description2.' '.$description.'
            </td>
            <td style="text-align: center;">%'.$taxs.'</td>
            <td style="text-align: right;">'.$money["texttaxs"].' '.$_LANG["MoneyUnit"].'</td>
            <td style="text-align: right;">'.$money["textmoney"].' '.$_LANG["MoneyUnit"].'</td>
          </tr>
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td style="text-align: right;"></td>
          </tr>
          <tr>
            <td colspan="4">
            <b>YALNIZ '.MoneyDoubleToText($money["amounttotal"]).'</b>
            </td>
            <td align="center">
            <b>TOPLAM</b>
            </td>
            <td align="right">
            <b>'.$money["texttotal"].' '.$_LANG["MoneyUnit"].'</b>
            </td>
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