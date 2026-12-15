<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
?>

function setCities(chooser)
{
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
</script>

<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	if(isset($_POST["tree"])  && isset($_POST["node"]))
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0 || $_POST["tree0"] == 0  || $_POST["node0"] == 0)
		{
			$error = 1;
			$message = "Şema alt bölümü kopyalama işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{
			$error = 0;
			$message = "Şema alt bölümü kopyalama işlemi başarıyla tamamlandı.";
			$querymoveP =
						'
						INSERT INTO Transport_Passenger ( `ID2`, `ORGID` , `USERID` , `UIN` , `Tree` , `Node` ,  `Date` , `Time` , `PName` , `PSirname` ,
						`RName` , `RSirname` , `PStatus` , `PDepartment` , `PDepartmentNo` , `PBloodType` , `PSSN` , `PEmail` , `PAddress` , `PZipcode` , `PState` , `PProvince` , `PCity` , `PAddress2` , `PZipcode2` , `PState2` , `PProvince2` , `PCity2` ,
						`PTelephone` , `Going` , `GFTimeHours` ,
						`GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` ,
						`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` ,
						`RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `PPrice` , `PInstalment` , `PPaymentType` ,
						`PDiscount` , `PDiscount2` , `PTotalPayment` , `PTaxs` , `PDescription` , `PMediatorPortion` , `Lock` ) 
						SELECT 
						move.ID2, move.ORGID , move.USERID , move.UIN , "'.(-1)*$_POST["tree"].'", "'.$_POST["node"].'", move.Date , move.Time , move.PName , move.PSirname ,
						move.RName , move.RSirname , move.PStatus , move.PDepartment , move.PDepartmentNo , move.PBloodType , move.PSSN , move.PEmail , move.PAddress , move.PZipcode , move.PState , move.PProvince , move.PCity , move.PAddress2 , move.PZipcode2 , move.PState2 , move.PProvince2 , move.PCity2 ,
						move.PTelephone , move.Going , move.GFTimeHours ,
						move.GFTimeMinutes , move.GSTimeHours , move.GSTimeMinutes , move.GFDate , move.GSDate , move.GDistance , move.GDayMon , move.GDayTue , move.GDayWed , move.GDayThu ,
						move.GDayFri , move.GDaySat , move.GDaySun , move.Returning , move.RFTimeHours , move.RFTimeMinutes , move.RSTimeHours , move.RSTimeMinutes , move.RFDate , move.RSDate ,
						move.RDistance , move.RDayMon , move.RDayTue , move.RDayWed , move.RDayThu , move.RDayFri , move.RDaySat , move.RDaySun , move.PPrice , move.PInstalment , move.PPaymentType ,
						move.PDiscount , move.PDiscount2 , move.PTotalPayment , move.PTaxs , move.PDescription , move.PMediatorPortion , move.Lock	 
						FROM Transport_Passenger as move where
						move.USERID="'.$_SESSION['USRID'].'" AND
						move.Tree="'.(-1)*$_POST["tree0"].'" AND move.Node="'.$_POST["node0"].'"';
			$ResultP = QueryDb($querymoveP);

			$querymoveV =
						'INSERT INTO Transport_Vehicle ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `VNumberPlate` , `VMark` , `VModel` , `VModelYear` ,
						`VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , `VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense`, `VServiceNo` ,
						`VAmountType` , `VAmount` , `VTaxs`, `VVoyageBegin` , `VVoyageEnd` ,
						`Going` , `GFTimeHours` , `GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` ,
						`GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , `GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` ,
						`RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` ,
						`RDayFri` , `RDaySat` , `RDaySun` , `VDescription` , `Lock` )
						SELECT
						move.ORGID, move.USERID, move.UIN, "'.(-1)*$_POST["tree"].'", "'.$_POST["node"].'", move.Date, move.Time, move.VNumberPlate, move.VMark, move.VModel, move.VModelYear,
						move.VCapacity1, move.VCapacity2, move.VDependent, move.VDName, move.VDSirname, move.VDSSN, move.VDTelephone, move.VDDrivingLicence, move.VDTrafficLicense, move.VServiceNo,
						move.VAmountType, move.VAmount, move.VTaxs, move.VVoyageBegin, move.VVoyageEnd,
						move.Going, move.GFTimeHours, move.GFTimeMinutes, move.GSTimeHours, move.GSTimeMinutes, move.GFDate,
						move.GSDate, move.GDistance, move.GDayMon, move.GDayTue, move.GDayWed, move.GDayThu, move.GDayFri, move.GDaySat, move.GDaySun, move.Returning, move.RFTimeHours,
						move.RFTimeMinutes, move.RSTimeHours, move.RSTimeMinutes, move.RFDate, move.RSDate, move.RDistance, move.RDayMon, move.RDayTue, move.RDayWed, move.RDayThu,
						move.RDayFri, move.RDaySat, move.RDaySun, move.VDescription, move.Lock
						FROM Transport_Vehicle as move
						where move.USERID="'.$_SESSION['USRID'].'" AND
						move.Tree="'.(-1)*$_POST["tree0"].'" AND move.Node="'.$_POST["node0"].'"
						ON DUPLICATE KEY UPDATE Tree="'.(-1*$_POST["tree"]).'", Node="'.$_POST["node"].'"
						 ';
			$ResultV = QueryDb($querymoveV);

			$querymoveO =
						'INSERT INTO Transport_Organization (`ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `OrganizationName` ,  `ORoute` , `OAddress` , 
						`OZipcode` , `OProvince` , `OState` , `OCity` , `OTelephone` , `OCRName` , `OCRSirname` , 
						`OCRSSN` , `OCRTelephone` , `ODescription` , `Lock` )
						SELECT
						move.ORGID, move.USERID, move.UIN, "'.(-1)*$_POST["tree"].'", "'.$_POST["node"].'", move.Date, move.Time, move.OrganizationName,  move.ORoute, move.OAddress, 
						move.OZipcode, move.OProvince, move.OState, move.OCity, move.OTelephone, move.OCRName, move.OCRSirname, 
						move.OCRSSN, move.OCRTelephone, move.ODescription, move.Lock
						FROM Transport_Organization as move
						where move.USERID="'.$_SESSION['USRID'].'" AND
						move.Tree="'.(-1)*$_POST["tree0"].'" AND move.Node="'.$_POST["node0"].'"
						ON DUPLICATE KEY UPDATE Tree="'.(-1*$_POST["tree"]).'", Node="'.$_POST["node"].'"
						 ';
			$ResultO = QueryDb($querymoveO);

		}
	}
	
	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}
	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."  (2. Aşama)"; ?></strong></legend> Kayıtların taşınacağı şema alt bölümünü seçiniz.
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
            <tr>
            <td><br/><br/>
            <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
            </td>
            </tr>
                    <tr> 
                      <td colspan="2" align="center"> 
                        <br/> <table border="0" cellspacing="1" cellpadding="1">
                          <tr>
                          <td>
                          <?php if($error == 1){ ?>
                          <form method="POST">
                          		<input name="tree" type="hidden" value="<?php if(isset($_POST["tree0"]))echo $_POST["tree0"];  ?>" />
                                <input name="node" type="hidden" value="<?php if(isset($_POST["node0"]))echo $_POST["node0"];  ?>" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form>
                          </td>
                           <?php } ?>
                          <?php if($error == 0){ ?>
                          <td> 
                        	<?php
						    $sqltree0 = "select * from Mtbf_Tree where Node='".(-1*$_POST["tree0"])."'";
                          	$resulttree0 = FetchDb($sqltree0);
                          	$sqlnode0 = "select * from Mtbf_Tree where Node='".($_POST["node0"])."'";
                          	$resultnode0 = FetchDb($sqlnode0);
						  	echo '<br />Kayıtların ALINACAĞI yer : '.$resulttree0["Name"]." / ".$resultnode0["Name"]; ?>
				  	
                         	 <?php
                          	$sqltree = "select * from Mtbf_Tree where Node='".(-1*$_POST["tree"])."'";
                          	$resulttree = FetchDb($sqltree);
                          	$sqlnode = "select * from Mtbf_Tree where Node='".($_POST["node"])."'";
                          	$resultnode = FetchDb($sqlnode);	
                          	echo '<br />KOPYALANACAĞI yer : '.$resulttree["Name"]." / ".$resultnode["Name"]; ?>
                              </td>
                              <?php } ?>
                          </tr>
                        </table>
                      </td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>