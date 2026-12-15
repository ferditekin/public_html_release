<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
if($_SESSION["ORGID"] == $_SESSION["USRID"]
OR $_SESSION["USERLEVEL"] == "All+Management")
{
?>
<?php
if(!isset($_POST["STEP2"]) && !isset($_POST["STEP1"]))
{
?>
<link rel="stylesheet" type="text/css" href="epoch_styles.css" />
<script type="text/javascript" src="epoch_classes.js"></script>
<script type="text/javascript">
var dp_cal1,dp_cal2;
window.onload = function ()
{
	dp_cal1  = new Epoch('epoch_popup','popup',document.getElementById('popup_container1'));
	dp_cal2  = new Epoch('epoch_popup','popup',document.getElementById('popup_container2'));
	
};

<?php
echo 'const regiondb1 = {};'; 
SelectCOATreeNodeBoxScript('regiondb1');
?>
function setCities(chooser)
{
    const cityChooser = chooser.form.elements["coanode1"];
    const choice = chooser.value;
    const db = regiondb1[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
</script>
<?php
}
?>
<?php
	$Mtbf_User = "Mtbf_User";
	$Mtbf_Tree = "Mtbf_Tree";
	$Transport_Organization = "Transport_Organization";
	$Transport_Vehicle = "Transport_Vehicle";
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";
	
	$us;

	if($_SESSION["ORGID"] != 0 && 
	($_SESSION["ORGID"] == $_SESSION["USRID"]
	OR $_SESSION["USERLEVEL"] == "All+Management"))
	{
		$query = "select t1.Tree, t1.Name, t1.Number, t2.ORGID from ".$Mtbf_Tree." AS t1, ".$Mtbf_User." AS t2 where ( t1.User = t2.UID AND  t1.Tree < 0 AND t2.ORGID='".$_SESSION["ORGID"]."') order by t1.Number, t1.Name";
		$ShemaList = FetchDb2($query);
	}
	else if($_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
	{
		$query = "select * from Mtbf_Tree where (Tree < 0 AND User='".$_SESSION["USRID"]."') order by Number, Name";
		$ShemaList = FetchDb2($query);
	}


	if(isset($_POST["STEP1"]) || isset($_POST["STEP2"]) || isset($_POST["REPORTTOEXCEL"]) || isset($_POST["SubmitBack"]))
	{
		$Shema = $_POST["Shema"];
		
		if(isset($_POST["Field"]))$Field = $_POST["Field"];
		else $Field = '';
		
		if(isset($_POST["QueryHeader"]))$QueryHeader = $_POST["QueryHeader"];
		$QueryHeader = 'Yevmiye Hesabı';


		if(isset($DoAmount) && $DoAmount == 1){$DoAmount1 = " checked "; $DoAmount2 = "";}
		else{$DoAmount1 = ""; $DoAmount2 = " checked ";}

		if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && 
		($_SESSION["ORGID"] == $_SESSION["USRID"]
		OR $_SESSION["USERLEVEL"] == "All+Management"))
		{
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["Tree"];
				$s++; $s2++;
			}
		}
		else if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["Tree"];
				$s++; $s2++;
			}
		}

		
		$s=1; $s2 = 1; $FC=13;
		if(isset($Field) && isset($FieldList))
		{	
			while($s < $FC)
			{
				$Field[$s2] = $FieldList[$s]["FieldText"];
				$s++; $s2++;
			}
		}	

	}
	else
	{
		if(isset($_GET["SAVEDQUERY"]))
		{
			$query = "select * from Transport_SavedData where (ID='".$_GET["SAVEDQUERY"]."' AND ORGID='".$_SESSION["ORGID"]."' AND USERID='".$_SESSION["USRID"]."')";
			$SavedResult = FetchDb($query);
			$Data = $SavedResult["Data"];
			$QueryHeader = $SavedResult["Name"];
			
			if($Data != "")
			{
				$us = unserialize($Data);
				$Shema = $us["Shema"];
				$Field = $us["Field"];

				$s=1;
				while($s < $FC)
				{
					$$FieldList[$s]["FieldName"] = $us[$FieldList[$s]["FieldName"]];
					$temp = "X".$FieldList[$s]["FieldName"];
					$$temp = $us["X".$FieldList[$s]["FieldName"]];
					$s++;
				}
			}
			else
			{
				$Shema[0] = 0;
				$Field[0] = 0;
				$QueryHeader = "Araç Raporu";
			}
		}
		else
		{
			$Shema[0] = 0;
			$Field[0] = 0;
			$QueryHeader = "Araç Raporu";
		}
	}
	 
	if($_SESSION["ORGID"] != 0 && !isset($_POST["STEP1"]) && !isset($_POST["STEP2"]) && !isset($_POST["REPORTTOEXCEL"]))
	{
		echo '<table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td>';			
		print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong>Yevmiye Güncelleme</strong></legend>";
		print '<form method="POST">';
		print "<table  cellpadding='0' cellspacing='0' width='100%'><tr>";
		print "<td colspan='2'>Organizasyonlarınızdaki araçların yevmiyelerini toplu olarak düzenleyin.<br/><br/>";
		print "</td></tr>";
		print "<tr><td>";
		print 'Şema Seçimi:<br/><select name="Shema[]" size="5" multiple>';
		if($Shema[0] == 0) print '<option value="0" selected>Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 0;
		$ShemaTemp = array_count_values ($Shema);
		while($i < $ShemaList[0]["_count"])
		{
			if($ShemaList[$i]["Number"] != "" && $ShemaList[$i]["Number"] != 0)$treenumber = " ( ".$ShemaList[$i]["Number"]." )";
			else $treenumber = "";
			
			if(array_key_exists($ShemaList[$i]["Tree"],  $ShemaTemp))
			{
				if(strlen($ShemaList[$i]["Name"]) < 20)$temp = $ShemaList[$i]["Name"];
				else $temp = utf8_substr($ShemaList[$i]["Name"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["Tree"].'" selected>'.$temp.$treenumber.'</option>'; 
			}
			else 
			{
				if(strlen($ShemaList[$i]["Name"]) < 20)$temp = $ShemaList[$i]["Name"];
				else $temp = utf8_substr($ShemaList[$i]["Name"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["Tree"].'">'.$temp.$treenumber.'</option>';
			}
			$i++;
		}
		print '</select>';
		print "</td>";
		
		print '</tr><tr>';
		print '<td colspan="2" align="center"><br/><br/><input type="submit" name="STEP1" value="Sonraki aşamaya geç >>"></td>';
		print "</tr></table>";
		print '</form>';
		print "</fieldset>";
		print "</td></tr></table>";
		echo '</td>
		  </tr>
		</table>';
	}
	else if(isset($_POST["STEP1"]))
	{
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT * 
					FROM Mtbf_Tree 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."'))";
			$ResultTreeList = FetchDb2($query);
			
			$i=0;
			$TreeExpand[0]["Name"] = "";
			$TreeExpand[0]["Node"] = 0;
			$TreeExpand[0]["Route"] = "";
			$TreeExpand[0]["Organization"] = "";
			
			while($i < $ResultTreeList[0]["_count"])
			{
				$TreeExpand[$ResultTreeList[$i]["Node"]]["Name"] = $ResultTreeList[$i]["Name"];
				$TreeExpand[$ResultTreeList[$i]["Node"]]["Node"] = $ResultTreeList[$i]["Node"];
				if($ResultTreeList[$i]["Number"] != 0)$TreeExpand[$ResultTreeList[$i]["Node"]]["Number"] = $ResultTreeList[$i]["Number"];
				else $TreeExpand[$ResultTreeList[$i]["Node"]]["Number"] = "";
				
				$query = "SELECT * 
						FROM Transport_Organization 
						WHERE (Node='".$ResultTreeList[$i]["Node"]."') ";
				$ResultOrganization = FetchDb($query);
				
				if(isset($ResultOrganization["ORoute"]) && $ResultOrganization["ORoute"] != "")
				{
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Route"] = $ResultOrganization["ORoute"];
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Organization"] = $ResultOrganization["OrganizationName"];
					$ResultOrganization["ORoute"] = "";
					$ResultOrganization["OrganizationName"] = "";
				}
				else
				{
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Route"] = "";
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Organization"] = "";
				}
				
				
				$i++;
			}
		}

		print "<table  cellpadding='0' cellspacing='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong>Yevmiye Güncelleme</strong></legend>";
		
		print '<form method="POST">';
		print "<table border='0' cellpadding='0' cellspacing='1' width='100%'>";
		print "<tr>";
		print "<td class='td1'>Organizasyon</td>";
		print "<td class='td1'>Şema No</td>";
		print "<td class='td1'>Şema</td>";
		print "<td class='td1'>Şoför Adı</td>";
		print "<td class='td1'>Araç Plakası</td>";
		print "<td class='td1'>Başlangıç Tarihi</td>";
		print "<td class='td1'>Bitiş Tarihi</td>";
		print "<td class='td1'>Yevmiye Miktarı</td>";
		print "<td class='td1'>Yevmiye KDV</td>";
		print "<td class='td1'>Yevmiye Türü</td>";
		print "<td class='td1'>Açıklama</td>";
		print "</tr>";
		
		$classi = 0;
		$GENELTOPLAM = 0;

		if(isset($_POST["coatree1"]))$coatree1temp = $_POST["coatree1"];
		else $coatree1temp =0;
		if(isset($_POST["coatree1"]))$coanode1temp = $_POST["coanode1"];
		else $coanode1temp =0;

		$query = "select * from Transport_COA where Node='".(-1)*$coatree1temp."'";
		$ResultCoaTree = FetchDb($query);
		$query = "select * from Transport_COA where Node='".$coanode1temp."'";
		$ResultCoaNode = FetchDb($query);

		if(isset($ResultCoaTree["Name"]))$COATree["Tree"] = $ResultCoaTree["Name"];
		if(isset($ResultCoaNode["Name"]))$COATree["Node"] = $ResultCoaNode["Name"];

		foreach ($Shema as $key => $value)
		{
			$query = "SELECT t1.ID, t1.Tree, t1.Node, t1.RFDate, t1.GFDate, t1.RSDate, t1.GSDate, t1.VAmount, t1.VTaxs, t1.VAmountType, t1.VDName, t1.VDSirname, t1.VNumberPlate, t1.VDescription, t2.Node, t2.Number, t2.Name 
					FROM ".$Transport_Vehicle." as t1, ".$Mtbf_Tree." as t2
					WHERE (t1.Node=t2.Node) AND ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.Lock >= 0 ) order by t2.Number, t2.Node, t2.Name";
			/*
			$query = "SELECT t1.ID, t1.Tree, t1.Node, t1.RFDate, t1.GFDate, t1.RSDate, t1.GSDate, t1.VAmount, t1.VTaxs, t1.VAmountType, t1.VDescription, t2.Node 
					FROM ".$Transport_Vehicle." as t1
					WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND `t1.Lock` >= 0 ) order by t1.Node";
			*/
			$ResultVehicle = FetchDb2($query);
			
			$i = 0;

			if($ResultVehicle[0]["_count"] > 0)
			{
				print "<tr><td colspan='11' class='td1' ".$class.">ŞEMA: ".$TreeExpand[$ResultVehicle[$i]["Tree"]]["Name"]."</td></tr>";
			}
			while($i < $ResultVehicle[0]["_count"])
			{
				if($ResultVehicle[$i]["GFDate"] < $ResultVehicle[$i]["RFDate"])$taxdate1 = $ResultVehicle[$i]["RFDate"];
				else $taxdate1 = $ResultVehicle[$i]["GFDate"];
				if($ResultVehicle[$i]["GSDate"] < $ResultVehicle[$i]["RSDate"])$taxdate2 = $ResultVehicle[$i]["RSDate"];
				else $taxdate2 = $ResultVehicle[$i]["GSDate"];
				$amount = DoubleToDouble($ResultVehicle[$i]["VAmount"]);
				$taxs = DoubleToDouble($ResultVehicle[$i]["VTaxs"]);
				$GENELTOPLAM += $amount;

				if($classi%2==0) $class = "class='td4'";
				else $class = "class='td5'";
				print "<tr>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Route"]."</td>";
				print "<td ".$class." align='center'>".$TreeExpand[$ResultVehicle[$i]["Node"]]["Number"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Name"]."</td>";
				print "<td ".$class.">".$ResultVehicle[$i]["VDName"]." ".$ResultVehicle[$i]["VDSirname"]."</td>";
				print "<td ".$class.">"."<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$ResultVehicle[$i]["ID"]."'>".$ResultVehicle[$i]["VNumberPlate"]."</a>"."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate1, ".")."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate2, ".")."</td>";
				print "<td ".$class." align='center'><input type='text' size='6' name='amount:".$ResultVehicle[$i]["ID"]."' value='".($amount)."'/> ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='center'><input type='text' size='6' name='taxs:".$ResultVehicle[$i]["ID"]."' value='".($taxs)."'/> %</td>";
				print "<td ".$class." align='center'>";
				
				$vatype1 = ""; $vatype2 = ""; $vatype3 = ""; $vatype4 = ""; $vatype5 = "";
				if(isset($ResultVehicle[$i]["VAmountType"]))
				{
					if($ResultVehicle[$i]["VAmountType"] == 1) $vatype1 = "selected";
					else if($ResultVehicle[$i]["VAmountType"] == 2) $vatype2 = "selected";
					else if($ResultVehicle[$i]["VAmountType"] == 3) $vatype3 = "selected";
					else if($ResultVehicle[$i]["VAmountType"] == 4) $vatype4 = "selected";
					else if($ResultVehicle[$i]["VAmountType"] == 5) $vatype5 = "selected";
					else  $vatype1 = "checked";
				}
				else
				{
					$vatype1 = "checked";
				}
				
				print
				'
					<select name="amounttype:'.$ResultVehicle[$i]["ID"].'">
						<option value="1" '.$vatype1.'>Günlük</option>
						<option value="2" '.$vatype2.'>Haftalık</option>
						<option value="3" '.$vatype3.'>Aylık</option>
						<option value="4" '.$vatype4.'>Yıllık</option>
						<option value="5" '.$vatype5.'>Dönemlik</option>
					</select>
				';
				
				print "</td>";
				if($ResultVehicle[$i]["VDescription"] != "")print "<td ".$class." align='center'><img src='".$template."16-message-info.gif' width='16' height='16' border='0' title='".$ResultVehicle[$i]["VDescription"]."' alt='".$ResultVehicle[$i]["VDescription"]."'></td>";
				else print "<td ".$class." align='center'><img src='".$template."16-message-info.disabled.gif' width='16' height='16' border='0' title='' alt=''></td>";
				print "</tr>";
				
				$classi++;
				
				$i++;
			}
		}
		print "<tr><th colspan='11' class='td1'>Yevmiye Toplamı = ".$GENELTOPLAM." ".$_LANG["MoneyUnit"]."<br/><br/>";

		print "<table  cellpadding='0' cellspacing='1' width='100%'>";
		print "<tr>";

		print "<td>";
		if(1)
		{	
			foreach ( $_POST["Shema"] as $postitem )
			{
				echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
			}
			print '<input type="submit" name="STEP2" value="İşlemi Gerçekleştir >>">';
			
		}
		else
		{
			;
		}
		print "</td>";
		print "</tr>";
		print "</table>";

		print "</th></tr>";
		print "</table>";
		print "</form>"; // buyuk formun bitisi

		print "<table class='td1'  cellpadding='0' cellspacing='1' width='100%'>";
		print "<tr>";
		print "<td width='10%'>";
		print '<form method="POST">';
		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="submit" name="SubmitBack" value="<< Geri">';
		print "</form>";
		print "</td>";
		print "<td>";
		print '<form method="POST">';
		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="submit" name="STEP1" value="İşlemi Yenile">';
		print "</form>";
		print "</td>";
		print "</tr>";
		print "</table>";
		
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if(isset($_POST["STEP2"]))
	{
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT * 
					FROM Mtbf_Tree 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."')) order by Number, Name";
			$ResultTreeList = FetchDb2($query);
			
			$i=0;
			$TreeExpand[0]["Name"] = "";
			$TreeExpand[0]["Node"] = 0;
			$TreeExpand[0]["Route"] = "";
			$TreeExpand[0]["Organization"] = "";
			
			while($i < $ResultTreeList[0]["_count"])
			{
				$TreeExpand[$ResultTreeList[$i]["Node"]]["Name"] = $ResultTreeList[$i]["Name"];
				$TreeExpand[$ResultTreeList[$i]["Node"]]["Node"] = $ResultTreeList[$i]["Node"];
				if($ResultTreeList[$i]["Number"] != 0)$TreeExpand[$ResultTreeList[$i]["Node"]]["Number"] = $ResultTreeList[$i]["Number"];
				else $ResultTreeList[$i]["Number"] = "";
				
				
				$query = "SELECT * 
						FROM Transport_Organization 
						WHERE (Node='".$ResultTreeList[$i]["Node"]."') ";
				
				
				$ResultOrganization = FetchDb($query);
				
				if(isset($ResultOrganization["ORoute"]) && $ResultOrganization["ORoute"] != "")
				{
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Route"] = $ResultOrganization["ORoute"];
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Organization"] = $ResultOrganization["OrganizationName"];
					$ResultOrganization["ORoute"] = "";
					$ResultOrganization["OrganizationName"] = "";
				}
				else
				{
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Route"] = "";
					$TreeExpand[$ResultTreeList[$i]["Node"]]["Organization"] = "";
				}
				
				
				$i++;
			}
		}

		print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong>Araç Gelir/Gider</strong></legend>";
		
		print '<form method="POST">';
		print "<table border='0'  cellpadding='0' cellspacing='1' width='100%'>";
		print "<tr>";
		print "<td class='td1'>Organizasyon</td>";
		print "<td class='td1'>Şema No</td>";
		print "<td class='td1'>Şema</td>";
		print "<td class='td1'>Şoför Adı</td>";
		print "<td class='td1'>Araç Plakası</td>";
		print "<td class='td1'>Başlangıç Tarihi</td>";
		print "<td class='td1'>Bitiş Tarihi</td>";
		print "<td class='td1'>Yevmiye Miktarı</td>";
		print "<td class='td1'>Yevmiye KDV</td>";
		print "<td class='td1'>Yevmiye Türü</td>";
		print "<td class='td1'>Açıklama</td>";
		print "</tr>";
		
		$classi = 0;
		$GENELTOPLAM = 0;

		if(isset($_POST["coatree1"]))$coatree1temp = $_POST["coatree1"];
		else $coatree1temp =0;
		if(isset($_POST["coatree1"]))$coanode1temp = $_POST["coanode1"];
		else $coanode1temp =0;

		$query = "select * from Transport_COA where Node='".(-1) * $coatree1temp."'";
		$ResultCoaTree = FetchDb($query);
		$query = "select * from Transport_COA where Node='".$coanode1temp."'";
		$ResultCoaNode = FetchDb($query);
		if(isset($ResultCoaTree["Name"]))$COATree["Tree"] = $ResultCoaTree["Name"];
		if(isset($ResultCoaNode["Name"]))$COATree["Node"] = $ResultCoaNode["Name"];
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT t1.ID, t1.Tree, t1.Node, t1.RFDate, t1.GFDate, t1.RSDate, t1.GSDate, t1.VAmount, t1.VTaxs, t1.VAmountType, t1.VDName, t1.VDSirname, t1.VNumberPlate, t1.VDescription, t2.Node, t2.Number, t2.Name 
					FROM ".$Transport_Vehicle." as t1, ".$Mtbf_Tree." as t2
					WHERE (t1.Node=t2.Node) AND ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.Lock >= 0 ) order by t2.Number, t2.Node, t2.Name";
			
			/*
			$query = "SELECT * 
					FROM ".$Transport_Vehicle." 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 ) order by Node";
			*/

			$ResultVehicle = FetchDb2($query);
			
			$i = 0;

			if($ResultVehicle[0]["_count"] > 0)
			{
				print "<tr><td colspan='11' class='td1' ".$class.">ŞEMA: ".$TreeExpand[$ResultVehicle[$i]["Tree"]]["Name"]."</td></tr>";
			}
			while($i < $ResultVehicle[0]["_count"])
			{
				if($ResultVehicle[$i]["GFDate"] < $ResultVehicle[$i]["RFDate"])$taxdate1 = $ResultVehicle[$i]["RFDate"];
				else $taxdate1 = $ResultVehicle[$i]["GFDate"];
				if($ResultVehicle[$i]["GSDate"] < $ResultVehicle[$i]["RSDate"])$taxdate2 = $ResultVehicle[$i]["RSDate"];
				else $taxdate2 = $ResultVehicle[$i]["GSDate"];
				$amount = DoubleToDouble($ResultVehicle[$i]["VAmount"]);
				$amounttype = $ResultVehicle[$i]["VAmountType"];
				$taxs = DoubleToDouble($ResultVehicle[$i]["VTaxs"]);
				
				
				if(isset($_POST["amount:".$ResultVehicle[$i]["ID"]]))
				{
					$amount1 = DoubleToDouble($_POST["amount:".$ResultVehicle[$i]["ID"]]);
				}
				else $amount1 = $amount;

				if(isset($_POST["taxs:".$ResultVehicle[$i]["ID"]]))
				{
					$taxs1 = DoubleToDouble($_POST["taxs:".$ResultVehicle[$i]["ID"]]);
				}
				else $taxs1 = $taxs;
				
				if(isset($_POST["amounttype:".$ResultVehicle[$i]["ID"]]))
				{
					$amounttype1 = DoubleToDouble($_POST["amounttype:".$ResultVehicle[$i]["ID"]]);
				}
				else $amounttype1 = $amounttype;
				
				if($taxs1 != $taxs2 || $amount1 != $amount)
				{
					$queryupdate = "update `Transport_Vehicle` set VAmount='".$amount1."', VTaxs='".$taxs1."', VAmountType='".$amounttype1."' where ID='".$ResultVehicle[$i]["ID"]."'";
					$ResultUpdate = QueryDb($queryupdate);
				}
				
				$GENELTOPLAM += $amount1;

				if($classi%2==0) $class = "class='td4'";
				else $class = "class='td5'";
				print "<tr>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Route"]."</td>";
				print "<td ".$class." align='center'>".$TreeExpand[$ResultVehicle[$i]["Node"]]["Number"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Name"]."</td>";
				print "<td ".$class.">".$ResultVehicle[$i]["VDName"]." ".$ResultVehicle[$i]["VDSirname"]."</td>";
				print "<td ".$class.">"."<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$ResultVehicle[$i]["ID"]."'>".$ResultVehicle[$i]["VNumberPlate"]."</a>"."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate1, ".")."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate2, ".")."</td>";
				print "<td ".$class." align='center'>".($amount1)." ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='center'>".($taxs1)." %</td>";
				print "<td ".$class." align='center'>";
				
				$vatype = "";
				if(isset($amounttype1))
				{
					if($amounttype1 == 1) $vatype = "Günlük";
					else if($amounttype1 == 2) $vatype = "Haftalık";
					else if($amounttype1 == 3) $vatype = "Aylık";
					else if($amounttype1 == 4) $vatype = "Yıllık";
					else if($amounttype1 == 5) $vatype = "Dönemlik";
				}
				else
				{
					$vatype = "";
				}
				
                print $vatype;

				print "</td>";
				if($ResultVehicle[$i]["VDescription"] != "")print "<td ".$class." align='center'><img src='".$template."16-message-info.gif' width='16' height='16' border='0' title='".$ResultVehicle[$i]["VDescription"]."' alt='".$ResultVehicle[$i]["VDescription"]."'></td>";
				else print "<td ".$class." align='center'><img src='".$template."16-message-info.disabled.gif' width='16' height='16' border='0' title='' alt=''></td>";
				print "</tr>";
				
				$classi++;
				
				$i++;
			}
		}
		print "<tr><th colspan='11' class='td1'>Yevmiye Toplamı = ".$GENELTOPLAM." ".$_LANG["MoneyUnit"]."<br/><br/><br/>İşlem Gerçekleştirildi";

		print "</th></tr>";
		print "</table>";
		print "</form>"; // buyuk formun bitisi

		print "<table  cellpadding='0' cellspacing='1' width='100%' class='td1'>";
		print "<tr>";
		print "<td width='10%'>";
		print '<form method="POST">';
		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="submit" name="SubmitBack" value="<< Geri">';
		print "</form>";
		print "</td>";
		print "</tr>";
		print "</table>";
		
		print "</fieldset>";
		print "</td></tr></table>";
	}
?>
<?php
}
?>