<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");
	require_once("include/libsql.php");
?>
<?php
	global $template;
	$FC = 61;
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
<link rel="stylesheet" type="text/css" href="javascript/epoch_styles.css" />
<script type="text/javascript" src="javascript/epoch_classes.js"></script>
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

	if($_SESSION["ORGID"] != 0 && ($_SESSION["ORGID"] == $_SESSION["USRID"]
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
		if(isset($_POST["Field"]))$Field = $_POST["Field"]; else $Field[] = '';
		if(isset($_POST["QueryHeader"]))$QueryHeader = $_POST["QueryHeader"]; else $QueryHeader = '';

		if(isset($DoAmount) && $DoAmount == 1){$DoAmount1 = " checked "; $DoAmount2 = "";}
		else{$DoAmount1 = ""; $DoAmount2 = " checked ";}
		
		if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["Tree"];
				$s++; $s2++;
			}
		}
		else if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] == $_SESSION["USRID"])
		{
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["Tree"];
				$s++; $s2++;
			}
		}
		
		$s=1; $s2 = 1;
		while($s < $FC)
		{
			if(isset($FieldList[$s]["FieldText"]))$Field[$s2] = $FieldList[$s]["FieldText"];
			$s++; $s2++;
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
	
		print "<table cellpadding='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong>Araç Gelir/Gider</strong></legend>";
		print '';
		print '<form method="POST">';
		print "<table>";
		print "";
		print "</tr><tr>";
		print "<td colspan='2'>Bu bölüm araç gelir giderlerine yapılacak olan toplu işlemleri kapsamaktadır. Günlük, haftalık, aylık, yıllık periyodlarda şemalarına zamana bağlı olarak gelir gider ekleyebilirsiniz. Miktar bölümü boş geçilir ise her bir araç kaydında bulunan yevmiye miktarı varsayılan miktar olarak kullanılacaktır.</td></tr>";
		print '<tr><td>Şema Seçimi:<br/><select name="Shema[]" size="5" multiple>';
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
		print '<td colspan="2" align="right">';
		
		if(isset($tabcount) && $tabcount != 0)
		{
			if(($tabcount % $tablimit)!=0)
			{
				echo '</div>';
			}
		}
		print '</div>';
		
		print '</td>';
		print '</tr><tr>';
		if(isset($_POST["sday"]))
		{
			$value = $_POST["sday"];
		}
		else
		{
			$value = "";
		}
		print '<td>Başlangıç tarihi:<br/><input type="text" id="popup_container1" name="sday" value="'.$value.'"></td>';
		if(isset($_POST["eday"]))
		{
			$value = $_POST["eday"];
		}
		else
		{
			$value = "";
		}
		print '<td>Bitiş tarihi:<br/><input type="text" id="popup_container2" name="eday" value="'.$value.'"></td>';
		print '</tr><tr>';
		print '<td>Hesap planı:<br/>';
		SelectCOATreeBoxScript("coatree1", "setCities");
		echo '';
		print '</td><td>Hesap türü:<br/><select name="coanode1"><option value="0" selected >Alt hesap türü seç...</option></select></td>';
		print '</tr><tr>';
		if(isset($_POST["dayamount"]))
		{
			$value = $_POST["dayamount"];
		}
		else
		{
			$value = "";
		}
		print '<td>Miktar:<br/><input type="text" name="dayamount" value="'.$value.'"></td>';
		if(isset($_POST["taxs"]))
		{
			$value = $_POST["taxs"];
		}
		else
		{
			$value = "";
		}
		print '<td>KDV:<br/><input type="text" name="taxs" value="'.$value.'"></td>';
		print '</tr><tr>';
		if(isset($_POST["notday"]))
		{
			$value = $_POST["notday"];
		}
		else
		{
			$value = "";
		}
		print '<td>Eksi Tarihler:<br/><input type="text" name="notday" value="'.$value.'"></td><td></td>';
		print '</tr><tr><td>';
		if(isset($_POST["description"]))
		{
			$value = $_POST["description"];
		}
		else
		{
			$value = "";
		}
		print 'Açıklama:<br/><input type="text" name="description" value="'.$value.'">';
		if(isset($_POST["coatype"]))
		{
			$value = $_POST["coatype"];
			$value1 = "";
			$value2 = "";
			if($value == 1)$value1 = "checked";
			else if($value == 0)$value2 = "checked";
			else $value2 = "checked";
		}
		else
		{
			$value1 = "";
			$value2 = "checked";
		}
		print '</td><td>Gelir/Gider:<br/>Gelir: <input name="coatype" type="radio"  '.$value1.' value="1"> Gider: <input name="coatype" type="radio" '.$value2.' value="0"></td></tr><tr>';
		print '<td colspan="2" align="center"><input type="submit" name="STEP1" value="Sonraki aşamaya geç >>"></td>';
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
		if(isset($_POST["notday"]))
		{
			if($_POST["notday"] != "")
			{
				$piece = str_replace(",", " ", $_POST["notday"]);
				$piece = str_replace("  ", " ", $piece);
				$pieces = explode(" ", $piece);
				$i = 0;
				foreach($pieces as $key => $value)
				{
					$piecesday[$i] = ConvertHtmlToMysqlDate($value);
					$i++;
				}
				$piecesday["_count"] = $i;
			}
			else $piecesday["_count"] = 0;
		}
		else $piecesday["_count"] = 0;
		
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
				
				if(isset($ResultOrganization) && $ResultOrganization["ORoute"] != "")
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
		
		$startday = ConvertHtmlToMysqlDate($_POST["sday"]);
		$endday = ConvertHtmlToMysqlDate($_POST["eday"]);
		$where1 = "((GSDate >= '".$startday."' AND GFDate <= '".$endday."') OR (RSDate >= '".$startday."' AND RFDate <= '".$endday."'))";

		$GENELTOPLAM = 0;

		print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong>Araç Gelir/Gider</strong></legend>";
		print "<table border='0' cellpadding='0' cellspacing='1' width='100%'>";
		print "<tr>";
		print "<td class='td1'>Organizasyon</td>";
		print "<td class='td1'>Şema No</td>";
		print "<td class='td1'>Şema</td>";
		print "<td class='td1'>Şoför Adı</td>";
		print "<td class='td1'>Araç Plakası</td>";
		print "<td class='td1'>Başlangıç Tarihi</td>";
		print "<td class='td1'>Bitiş Tarihi</td>";
		print "<td class='td1'>Hesap Planı</td>";
		print "<td class='td1'>KDV</td>";
		print "<td class='td1'>Sefer</td>";
		print "<td class='td1'>Birim Fiyat</td>";
		print "<td class='td1'>Toplam Fiyat</td>";
		print "<td class='td1'>Açıklama</td>";
		print "</tr>";
		
		$classi = 0;

		$query = "select * from Transport_COA where Node='".(-1)*$_POST["coatree1"]."'";
		$ResultCoaTree = FetchDb($query);
		$query = "select * from Transport_COA where Node='".$_POST["coanode1"]."'";
		$ResultCoaNode = FetchDb($query);
		if(isset($ResultCoaTree["Name"]))$COATree["Tree"] = $ResultCoaTree["Name"];
		if(isset($ResultCoaNode["Name"]))$COATree["Node"] = $ResultCoaNode["Name"];
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT t1.ID, t1.Tree, t1.Node, t1.RFDate, t1.GFDate, t1.RSDate, t1.GSDate, t1.VAmount, t1.VTaxs, t1.VAmountType, t1.VDName, 
					t1.GDaySat, t1.GDaySun, t1.GDayMon, t1.GDayTue, t1.GDayWed, t1.GDayThu, t1.GDayFri,
					t1.RDaySat, t1.RDaySun, t1.RDayMon, t1.RDayTue, t1.RDayWed, t1.RDayThu, t1.RDayFri,
					t1.Going, t1.Returning, t1.VVoyageBegin, t1.VVoyageEnd,
					t1.VDSirname, t1.VNumberPlate, t1.VDescription, t2.Node, t2.Number, t2.Name 
					FROM ".$Transport_Vehicle." as t1, ".$Mtbf_Tree." as t2
					WHERE (t1.Node=t2.Node) AND ".$where1." AND ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.Lock >= 0 ) order by t2.Number, t2.Node, t2.Name";

			/*
			$query = "SELECT * 
					FROM ".$Transport_Vehicle." 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND ".$where1." AND `Lock` >= 0 ) order by Node";
			*/

			$ResultVehicle = FetchDb2($query);
			
			$i = 0;
			
			if($ResultVehicle[0]["_count"] > 0)
			{
				print "<tr><td colspan='13' class='td1' ".$class.">ŞEMA: ".$TreeExpand[$ResultVehicle[$i]["Tree"]]["Name"]."</td></tr>";
			}

			while($i < $ResultVehicle[0]["_count"])
			{
				if($ResultVehicle[$i]["GFDate"] == $ResultVehicle[$i]["RFDate"])
				{
					if($startday >= $ResultVehicle[$i]["GFDate"])
					{
						$gd1 = $startday;
						$rd1 = $startday;
					}
					else
					{
						$gd1 = $ResultVehicle[$i]["GFDate"];
						$rd1 = $ResultVehicle[$i]["GFDate"];
					}
				}
				else
				{
					if($startday >= $ResultVehicle[$i]["GFDate"])
					{
						$gd1 = $startday;
					}
					else
					{
						$gd1 = $ResultVehicle[$i]["GFDate"];
					}
					
					if($startday >= $ResultVehicle[$i]["RFDate"])
					{
						$rd1 = $startday;
					}
					else
					{
						$rd1 = $ResultVehicle[$i]["RFDate"];
					}
				}
				
				if($ResultVehicle[$i]["GSDate"] == $ResultVehicle[$i]["RSDate"])
				{
					if($endday <= $ResultVehicle[$i]["GSDate"])
					{
						$gd2 = $endday;
						$rd2 = $endday;
					}
					else
					{
						$gd2 = $ResultVehicle[$i]["GSDate"];
						$rd2 = $ResultVehicle[$i]["GSDate"];
					}
				}
				else
				{
					if($endday <= $ResultVehicle[$i]["GSDate"])
					{
						$gd2 = $endday;
					}
					else
					{
						$gd2 = $ResultVehicle[$i]["GSDate"];
					}
					
					if($endday <= $ResultVehicle[$i]["RSDate"])
					{
						$rd2 = $endday;
					}
					else
					{
						$rd2 = $ResultVehicle[$i]["RSDate"]; 
					}
				}

				$gdi = 0;
				$gdt = "[";
				$rdi = 0;
				$rdt = "[";
				$k = 0;
				while($k < $piecesday["_count"])
				{
					if(($piecesday[$k] >= $gd1 && $piecesday[$k] <= $gd2))
					{
						$a1 = ConvertMysqlTodmY($piecesday[$k]);
						$tempday = GetBetweenDayCount($a1, $a1);
						$gcheck = 0;
						if($tempday[0] == $ResultVehicle[$i]["GDaySat"] && $tempday[0] == 1)$gcheck++;
						if($tempday[1] == $ResultVehicle[$i]["GDaySun"] && $tempday[1] == 1)$gcheck++;
						if($tempday[2] == $ResultVehicle[$i]["GDayMon"] && $tempday[2] == 1)$gcheck++;
						if($tempday[3] == $ResultVehicle[$i]["GDayTue"] && $tempday[3] == 1)$gcheck++;
						if($tempday[4] == $ResultVehicle[$i]["GDayWed"] && $tempday[4] == 1)$gcheck++;
						if($tempday[5] == $ResultVehicle[$i]["GDayThu"] && $tempday[5] == 1)$gcheck++;
						if($tempday[6] == $ResultVehicle[$i]["GDayFri"] && $tempday[6] == 1)$gcheck++;
						
						if($gcheck != 0)
						{
							$gdt .= ConvertMysqlToHtmlDate($piecesday[$k], ".")." ";
							$gdi++;
						}
					}
					
					if(($piecesday[$k] >= $rd1 && $piecesday[$k] <= $rd2))
					{
						$a1 = ConvertMysqlTodmY($piecesday[$k]);
						$tempday = GetBetweenDayCount($a1, $a1);
						$gcheck = 0;
						if($tempday[0] == $ResultVehicle[$i]["RDaySat"] && $tempday[0] == 1)$gcheck++;
						if($tempday[1] == $ResultVehicle[$i]["RDaySun"] && $tempday[1] == 1)$gcheck++;
						if($tempday[2] == $ResultVehicle[$i]["RDayMon"] && $tempday[2] == 1)$gcheck++;
						if($tempday[3] == $ResultVehicle[$i]["RDayTue"] && $tempday[3] == 1)$gcheck++;
						if($tempday[4] == $ResultVehicle[$i]["RDayWed"] && $tempday[4] == 1)$gcheck++;
						if($tempday[5] == $ResultVehicle[$i]["RDayThu"] && $tempday[5] == 1)$gcheck++;
						if($tempday[6] == $ResultVehicle[$i]["RDayFri"] && $tempday[6] == 1)$gcheck++;

						if($gcheck != 0)
						{
							$rdt .= ConvertMysqlToHtmlDate($piecesday[$k], ".")." ";
							$rdi++;
						}
					}
					$k++;
				}
				
				if($gdi)$gdt .= "Eksik -G:".$gdi." gün]";
				else $gdt = "";
				
				if($rdi)$rdt .= "Eksik -R:".$rdi." gün]";
				else $rdt = "";
				
				$gd11 =ConvertMysqlTodmY($gd1);
				$gd22 =ConvertMysqlTodmY($gd2);
				$rd11 =ConvertMysqlTodmY($rd1);
				$rd22 =ConvertMysqlTodmY($rd2);
				
				$toplamgidis = 0;
				$toplamdonus = 0;
				$th = 0;
				if($ResultVehicle[$i]["Going"])
				{
					$gidis = GetBetweenDayCount($gd11, $gd22);
					if($ResultVehicle[$i]["GDayMon"]){ $toplamgidis += $gidis[2]; $th++; }
					if($ResultVehicle[$i]["GDayTue"]){ $toplamgidis += $gidis[3]; $th++; }
					if($ResultVehicle[$i]["GDayWed"]){ $toplamgidis += $gidis[4]; $th++; }
					if($ResultVehicle[$i]["GDayThu"]){ $toplamgidis += $gidis[5]; $th++; }
					if($ResultVehicle[$i]["GDayFri"]){ $toplamgidis += $gidis[6]; $th++; }
					if($ResultVehicle[$i]["GDaySat"]){ $toplamgidis += $gidis[0]; $th++; }
					if($ResultVehicle[$i]["GDaySun"]){ $toplamgidis += $gidis[1]; $th++; }
					$toplamgidis -= $gdi;
					$gdt = "[Tam G:".$toplamgidis." gün gidiş] ".$gdt." ";
				}
				else
				{
					$toplamgidis = 0;
					$gdt = "";
				}
				
				if($ResultVehicle[$i]["Returning"])
				{
					$donus = GetBetweenDayCount($rd11, $rd22);
					if($ResultVehicle[$i]["RDayMon"]){ $toplamdonus += $donus[2]; $th++; }
					if($ResultVehicle[$i]["RDayTue"]){ $toplamdonus += $donus[3]; $th++; }
					if($ResultVehicle[$i]["RDayWed"]){ $toplamdonus += $donus[4]; $th++; }
					if($ResultVehicle[$i]["RDayThu"]){ $toplamdonus += $donus[5]; $th++; }
					if($ResultVehicle[$i]["RDayFri"]){ $toplamdonus += $donus[6]; $th++; }
					if($ResultVehicle[$i]["RDaySat"]){ $toplamdonus += $donus[0]; $th++; }
					if($ResultVehicle[$i]["RDaySun"]){ $toplamdonus += $donus[1]; $th++; }
					$toplamdonus -= $rdi;
					$rdt = "[Tam R:".$toplamdonus." gün dönüş] ".$rdt." ".$_POST["description"];
				}
				else
				{
					$toplamdonus = 0;
					$rdt = "";
				}
				
				$amounttype = $ResultVehicle[$i]["VAmountType"];
				$amount = 0;
				
				if($amounttype == 1)
				{
					$amount = $ResultVehicle[$i]["VAmount"];
				}
				else if($amounttype == 2)
				{
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])$amount = ((2*$ResultVehicle[$i]["VAmount"]/$th));
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])$amount = (($ResultVehicle[$i]["VAmount"]/$th));
					else $amount = 0;
				}
				else if($amounttype == 3)
				{					
					$toplamgun = 0;
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$toplamgun = (($toplamgidis + $toplamdonus)/2);
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$toplamgun = $toplamgidis + $toplamdonus;
					}
					else  $toplamgun= 0;
						
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{ 
						if($gd1 == $rd1 && $gd2 == $rd2)
						{ 
							$adate1 = "";
							$adate2 = "";
							$carryyear = $gd11["Y"] % 4;
							
							if((($gd11["d"]+0) == 1) && (($gd22["d"]+0) == $CMOUNT[$carryyear][($gd11["m"]+0)]))
							{
								if($toplamgun != 0)$amount = $ResultVehicle[$i]["VAmount"]/($toplamgun*2);
								else $amount = 0;
							}
							else if(($gd11["m"]+0) == ($gd22["m"]+0))
							{
								$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
								$tempday1 = ConvertMysqlTodmY($tempday1);
								$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
								$tempday2 = ConvertMysqlTodmY($tempday2);
								
								$temptoplamgidis = 0;
								$temptoplamdonus = 0;
								$tempth = 0;
								$temptoplamgun = 0;
								if($ResultVehicle[$i]["Going"])
								{
									$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
									if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
									if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
									if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
									if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
									if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
									if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
									if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
								}
								else
								{
									$temptoplamgidis = 0;
								}
								
								if($ResultVehicle[$i]["Returning"])
								{
									$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
									if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
									if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
									if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
									if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
									if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
									if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
									if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
								}
								else
								{
									$temptoplamdonus = 0;
								}
								
								$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
								if($temptoplamgun != 0)$amount = $ResultVehicle[$i]["VAmount"]/($temptoplamgun);
								else $amount = 0;
							}
							else
							{
								$amount = ((2*$ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
							}
						}
						else if(($gd11["m"]+0) == ($rd22["m"]+0) && ($gd22["m"]+0) == ($rd11["m"]+0))
						{
							$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else if($ResultVehicle[$i]["Going"])
					{
						$adate1 = "";
						$adate2 = "";
						$carryyear = $gd11["Y"] % 4;
						
						if((($gd11["d"]+0) == 1) && (($gd22["d"]+0) == $CMOUNT[$carryyear][($gd11["m"]+0)]))
						{
							$amount = $ResultVehicle[$i]["VAmount"]/$toplamgun;
						}
						else if(($gd11["m"]+0) == ($gd22["m"]+0))
						{
							$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else if($ResultVehicle[$i]["Returning"])
					{
						$adate1 = "";
						$adate2 = "";
						$carryyear = $rd11["Y"] % 4;
						
						if((($rd11["d"]+0) == 1) && (($rd22["d"]+0) == $CMOUNT[$carryyear][($rd11["m"]+0)]))
						{
							$amount = $ResultVehicle[$i]["VAmount"]/$toplamgun;
						}
						else if(($rd11["m"]+0) == ($rd22["m"]+0))
						{
							$tempday1 = $rd11["Y"]."-".$rd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $rd11["Y"]."-".$rd11["m"]."-".$CMOUNT[$carryyear][($rd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else
					{
						$amount = 0;
					}
				}
				else if($amounttype == 4)
				{
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / 52.142857143)*(1/$th);
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / 52.142857143)*(1/$th);
					}
					else $amount = 0;
				}
				else if($amounttype == 5)
				{
					$tempgd1 =ConvertMysqlTodmY($ResultVehicle[$i]["GFDate"]);
					$tempgd2 =ConvertMysqlTodmY($ResultVehicle[$i]["GSDate"]);
					$temprd1 =ConvertMysqlTodmY($ResultVehicle[$i]["RFDate"]);
					$temprd2 =ConvertMysqlTodmY($ResultVehicle[$i]["RSDate"]);
	
					$tempgidis = GetBetweenDayCount($tempgd1, $tempgd2);
					$tempdonus = GetBetweenDayCount($temprd1, $temprd2);

					$temptg = 0;
					if($ResultVehicle[$i]["Going"])
					{
						if($ResultVehicle[$i]["GDayMon"]){ $temptg += $tempgidis[2]; }
						if($ResultVehicle[$i]["GDayTue"]){ $temptg += $tempgidis[3]; }
						if($ResultVehicle[$i]["GDayWed"]){ $temptg += $tempgidis[4]; }
						if($ResultVehicle[$i]["GDayThu"]){ $temptg += $tempgidis[5]; }
						if($ResultVehicle[$i]["GDayFri"]){ $temptg += $tempgidis[6]; }
						if($ResultVehicle[$i]["GDaySat"]){ $temptg += $tempgidis[0]; }
						if($ResultVehicle[$i]["GDaySun"]){ $temptg += $tempgidis[1]; }
					}
	
					$temptr = 0;
					if($ResultVehicle[$i]["Returning"])
					{
						if($ResultVehicle[$i]["RDayMon"]){ $temptr += $tempdonus[2]; }
						if($ResultVehicle[$i]["RDayTue"]){ $temptr += $tempdonus[3]; }
						if($ResultVehicle[$i]["RDayWed"]){ $temptr += $tempdonus[4]; }
						if($ResultVehicle[$i]["RDayThu"]){ $temptr += $tempdonus[5]; }
						if($ResultVehicle[$i]["RDayFri"]){ $temptr += $tempdonus[6]; }
						if($ResultVehicle[$i]["RDaySat"]){ $temptr += $tempdonus[0]; }
						if($ResultVehicle[$i]["RDaySun"]){ $temptr += $tempdonus[1]; }
					}

					$amount = ($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)/2));
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$amount = 2*($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)));
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)));
					}
					else $amount = 0;
					
				}
				
				if($_POST["dayamount"] != "")
				{
					if($_POST["dayamount"] > 0)
					{
						$amount  = $_POST["dayamount"];
						if($_POST["taxs"] != "")$taxs = $_POST["taxs"];
						else $taxs = 0;
					}
					else
					{
						$amount = 0;
						$taxs = 0;
					}
				}
				else
				{
					$taxs = $ResultVehicle[$i]["VTaxs"];
				}

				$TOPLAMG = 0;
				$TOPLAMR = 0;
				
				if($ResultVehicle[$i]["Going"])
				{
					if($ResultVehicle[$i]["Returning"])
					{
						if(($rd1 == $gd1) && ($rd1 == $ResultVehicle[$i]["GFDate"]) && ($gd1 == $ResultVehicle[$i]["RFDate"]))
						{
							$temptoplamgidis = $toplamgidis;
							if($ResultVehicle[$i]["VVoyageBegin"] == 0)
							{
								if($toplamgidis > 0)$toplamgidis--;
								$gdt .= " [-XG] "; 
							}
						}
						$TOPLAMG = ($amount/2)*$toplamgidis;
					}
					$TOPLAMG = ($amount)*$toplamgidis;
				}
				
				if($ResultVehicle[$i]["Returning"])
				{
					if($ResultVehicle[$i]["Going"])
					{
						if(($rd2 == $gd2) && ($rd2 == $ResultVehicle[$i]["GSDate"]) && ($gd2 == $ResultVehicle[$i]["RSDate"]))
						{
							$temptoplamdonus = $toplamdonus;
							if($ResultVehicle[$i]["VVoyageEnd"] == 0)
							{
								if($toplamdonus > 0)$toplamdonus--;
								$rdt .= " [-XR] ";
							}
						}
					}
					$TOPLAMR = ($amount)*$toplamdonus;
				}
				
				$toplamgun = 0;
				if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
				{
					$toplamgun = ($toplamgidis + $toplamdonus);
				}
				else if($ResultVehicle[$i]["Going"])
				{
					$toplamgun = $toplamgidis;
				}
				else if($ResultVehicle[$i]["Returning"])
				{
					$toplamgun = $toplamdonus;
				}
				else $toplamgun = 0;
				
				$taxdate1 = "0000-00-00";
				$taxdate2 = "0000-00-00";
				if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
				{
					if($gd1 < $rd1)
					{
						$taxdate1 = $gd1; 
					}
					else if($gd1 > $rd1)
					{
						$taxdate1 = $rd1;
					}
					else $taxdate1 = $gd1;

					if($gd2 >= $rd2)$taxdate2 = $gd2;
					else $taxdate2 = $rd2;
				}
				else if($ResultVehicle[$i]["Going"])
				{
					$taxdate1 = $gd1;
					$taxdate2 = $gd2;
				}
				else if($ResultVehicle[$i]["Returning"])
				{
					$taxdate1 = $rd1;
					$taxdate2 = $rd2;
				}
				else
				{
					$taxdate1 = "0000-00-00";
					$taxdate2 = "0000-00-00";
				}
				
				$TOPLAM = $TOPLAMG + $TOPLAMR;
				$TOPLAM = DoubleToDouble($TOPLAM);
				$GENELTOPLAM += $TOPLAM;
				
				if($classi%2==0) $class = "class='td4'";
				else $class = "class='td5'";
				print "<tr>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Route"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Number"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Name"]."</td>";
				print "<td ".$class.">".$ResultVehicle[$i]["VDName"]." ".$ResultVehicle[$i]["VDSirname"]."</td>";
				print "<td ".$class.">"."<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$ResultVehicle[$i]["ID"]."'>".$ResultVehicle[$i]["VNumberPlate"]."</a>"."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate1, ".")."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate2, ".")."</td>";
				print "<td ".$class.">".$COATree["Node"]."</td>";
				print "<td ".$class." align='center'>%".($taxs)."</td>";
				print "<td ".$class." align='center'>".$toplamgun."</td>";
				print "<td ".$class." align='right'>".($amount)." ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='right'>".($TOPLAM)." ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='center'><img src='".$template."16-message-info.gif' width='16' height='16' border='0' title='".$gdt." ".$rdt."' alt='".$gdt." ".$rdt."'></td>";
				print "</tr>";
				
				$classi++;
				
				$i++;
			}
		}
		print "<tr><th colspan='13' class='td1'>Genel Toplam = ".$GENELTOPLAM." ".$_LANG["MoneyUnit"]."<br/><br/>";

		print "<table>";
		print "<tr>";
		print "<td>";
		print '<form method="POST">';
		print '<input type="hidden" name="dayamount" value="'.$_POST["dayamount"].'">';
		print '<input type="hidden" name="taxs" value="'.$_POST["taxs"].'">';
		print '<input type="hidden" name="notday" value="'.$_POST["notday"].'">';
		print '<input type="hidden" name="description" value="'.$_POST["description"].'">';
		print '<input type="hidden" name="coatype" value="'.$_POST["coatype"].'">';
		print '<input type="hidden" name="sday" value="'.$_POST["sday"].'">';
		print '<input type="hidden" name="eday" value="'.$_POST["eday"].'">';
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
		print '<input type="hidden" name="dayamount" value="'.$_POST["dayamount"].'">';
		print '<input type="hidden" name="taxs" value="'.$_POST["taxs"].'">';
		print '<input type="hidden" name="notday" value="'.$_POST["notday"].'">';
		print '<input type="hidden" name="description" value="'.$_POST["description"].'">';
		print '<input type="hidden" name="coatype" value="'.$_POST["coatype"].'">';
		print '<input type="hidden" name="coatree1" value="'.$_POST["coatree1"].'">';
		print '<input type="hidden" name="coanode1" value="'.$_POST["coanode1"].'">';
		print '<input type="hidden" name="sday" value="'.$_POST["sday"].'">';
		print '<input type="hidden" name="eday" value="'.$_POST["eday"].'">';
		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="submit" name="STEP1" value="İşlemi Yenile">';
		print "</form>";
		print "</td>";
		print "<td>";
		if($_POST["sday"] != "" && $_POST["eday"] != "" && $_POST["coatree1"] != 0 && $_POST["coanode1"] != 0 && $GENELTOPLAM != 0)
		{
			print '<form method="POST">';
			print '<input type="hidden" name="sday" value="'.$_POST["sday"].'">';
			print '<input type="hidden" name="eday" value="'.$_POST["eday"].'">';
			
			foreach ( $_POST["Shema"] as $postitem )
			{
				echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
			}

			print '<input type="hidden" name="coatree1" value="'.$_POST["coatree1"].'">';
			print '<input type="hidden" name="coanode1" value="'.$_POST["coanode1"].'">';
			print '<input type="hidden" name="dayamount" value="'.$_POST["dayamount"].'">';
			print '<input type="hidden" name="taxs" value="'.$_POST["taxs"].'">';
			print '<input type="hidden" name="notday" value="'.$_POST["notday"].'">';
			print '<input type="hidden" name="description" value="'.$_POST["description"].'">';
			print '<input type="hidden" name="coatype" value="'.$_POST["coatype"].'">';
			print '<input type="submit" name="STEP2" value="İşlemi Gerçekleştir >>">';
			print "</form>";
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
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if(isset($_POST["STEP2"]))
	{
		if(isset($_POST["notday"]))
		{
			if($_POST["notday"] != "")
			{
				$piece = str_replace(",", " ", $_POST["notday"]);
				$piece = str_replace("  ", " ", $piece);
				$pieces = explode(" ", $piece);
				$i = 0;
				foreach($pieces as $key => $value)
				{
					$piecesday[$i] = ConvertHtmlToMysqlDate($value);
					$i++;
				}
				$piecesday["_count"] = $i;
			}
			else $piecesday["_count"] = 0;
		}
		else $piecesday["_count"] = 0;
		
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT * 
					FROM Mtbf_Tree 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."')) ";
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
						FROM `Transport_Organization` 
						WHERE (Node='".$ResultTreeList[$i]["Node"]."') ";
				$ResultOrganization = FetchDb($query);
				
				if($ResultOrganization["ORoute"] != "")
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
		
		$startday = ConvertHtmlToMysqlDate($_POST["sday"]);
		$endday = ConvertHtmlToMysqlDate($_POST["eday"]);
		$where1 = "((GSDate >= '".$startday."' AND GFDate <= '".$endday."') OR (RSDate >= '".$startday."' AND RFDate <= '".$endday."'))";

		$GENELTOPLAM = 0;
		$grupprocessno = rand(10000000000, 99999999999);

		print "<table cellpadding='0'  width='100%' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong>Araç Gelir/Gider</strong></legend>";
		print "<table border='0' cellpadding='0'  width='100%' cellspacing='1'>";
		print "<tr>";
		print "<td class='td1'>Organizasyon</td>";
		print "<td class='td1'>Şema No</td>";
		print "<td class='td1'>Şema</td>";
		print "<td class='td1'>Şoför Adı</td>";
		print "<td class='td1'>Araç Plakası</td>";
		print "<td class='td1'>Başlangıç Tarihi</td>";
		print "<td class='td1'>Bitiş Tarihi</td>";
		print "<td class='td1'>Hesap Planı</td>";
		print "<td class='td1'>KDV</td>";
		print "<td class='td1'>Sefer</td>";
		print "<td class='td1'>Birim Fiyat</td>";
		print "<td class='td1'>Toplam Fiyat</td>";
		print "<td class='td1'>Açıklama</td>";
		print "</tr>";
		
		$classi = 0;

		$query = "select * from Transport_COA where Node='".(-1)*$_POST["coatree1"]."'";
		$ResultCoaTree = FetchDb($query);
		$query = "select * from Transport_COA where Node='".$_POST["coanode1"]."'";
		$ResultCoaNode = FetchDb($query);
		$COATree["Tree"] = $ResultCoaTree["Name"];
		$COATree["Node"] = $ResultCoaNode["Name"];
		foreach ($Shema as $key => $value)
		{
			$query = "SELECT t1.ID, t1.Tree, t1.Node, t1.RFDate, t1.GFDate, t1.RSDate, t1.GSDate, t1.VAmount, t1.VTaxs, t1.VAmountType, t1.VDName, 
					t1.GDaySat, t1.GDaySun, t1.GDayMon, t1.GDayTue, t1.GDayWed, t1.GDayThu, t1.GDayFri,
					t1.RDaySat, t1.RDaySun, t1.RDayMon, t1.RDayTue, t1.RDayWed, t1.RDayThu, t1.RDayFri,
					t1.Going, t1.Returning, t1.VVoyageBegin, t1.VVoyageEnd,
					t1.VDSirname, t1.VNumberPlate, t1.VDescription, t2.Node, t2.Number, t2.Name 
					FROM ".$Transport_Vehicle." as t1, ".$Mtbf_Tree." as t2
					WHERE (t1.Node=t2.Node) AND ".$where1." AND ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.Lock >= 0 ) order by t2.Number, t2.Node, t2.Name";

			/*
			$query = "SELECT * 
					FROM ".$Transport_Vehicle." 
					WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND ".$where1." AND `Lock` >= 0 ) order by Node";
			*/

			$ResultVehicle = FetchDb2($query);
			
			$i = 0;
			
			if($ResultVehicle[0]["_count"] > 0)
			{
				print "<tr><td colspan='13' class='td1' ".$class.">ŞEMA: ".$TreeExpand[$ResultVehicle[$i]["Tree"]]["Name"]."</td></tr>";
			}

			while($i < $ResultVehicle[0]["_count"])
			{
				if($ResultVehicle[$i]["GFDate"] == $ResultVehicle[$i]["RFDate"])
				{
					if($startday >= $ResultVehicle[$i]["GFDate"])
					{
						$gd1 = $startday;
						$rd1 = $startday;
					}
					else
					{
						$gd1 = $ResultVehicle[$i]["GFDate"];
						$rd1 = $ResultVehicle[$i]["GFDate"];
					}
				}
				else
				{
					if($startday >= $ResultVehicle[$i]["GFDate"])
					{
						$gd1 = $startday;
					}
					else
					{
						$gd1 = $ResultVehicle[$i]["GFDate"];
					}
					
					if($startday >= $ResultVehicle[$i]["RFDate"])
					{
						$rd1 = $startday;
					}
					else
					{
						$rd1 = $ResultVehicle[$i]["RFDate"];
					}
				}
				
				if($ResultVehicle[$i]["GSDate"] == $ResultVehicle[$i]["RSDate"])
				{
					if($endday <= $ResultVehicle[$i]["GSDate"])
					{
						$gd2 = $endday;
						$rd2 = $endday;
					}
					else
					{
						$gd2 = $ResultVehicle[$i]["GSDate"];
						$rd2 = $ResultVehicle[$i]["GSDate"];
					}
				}
				else
				{
					if($endday <= $ResultVehicle[$i]["GSDate"])
					{
						$gd2 = $endday;
					}
					else
					{
						$gd2 = $ResultVehicle[$i]["GSDate"];
					}
					
					if($endday <= $ResultVehicle[$i]["RSDate"])
					{
						$rd2 = $endday;
					}
					else
					{
						$rd2 = $ResultVehicle[$i]["RSDate"]; 
					}
				}

				$gdi = 0;
				$gdt = "[";
				$rdi = 0;
				$rdt = "[";
				$k = 0;
				while($k < $piecesday["_count"])
				{
					if(($piecesday[$k] >= $gd1 && $piecesday[$k] <= $gd2))
					{
						$a1 = ConvertMysqlTodmY($piecesday[$k]);
						$tempday = GetBetweenDayCount($a1, $a1);
						$gcheck = 0;
						if($tempday[0] == $ResultVehicle[$i]["GDaySat"] && $tempday[0] == 1)$gcheck++;
						if($tempday[1] == $ResultVehicle[$i]["GDaySun"] && $tempday[1] == 1)$gcheck++;
						if($tempday[2] == $ResultVehicle[$i]["GDayMon"] && $tempday[2] == 1)$gcheck++;
						if($tempday[3] == $ResultVehicle[$i]["GDayTue"] && $tempday[3] == 1)$gcheck++;
						if($tempday[4] == $ResultVehicle[$i]["GDayWed"] && $tempday[4] == 1)$gcheck++;
						if($tempday[5] == $ResultVehicle[$i]["GDayThu"] && $tempday[5] == 1)$gcheck++;
						if($tempday[6] == $ResultVehicle[$i]["GDayFri"] && $tempday[6] == 1)$gcheck++;
						
						if($gcheck != 0)
						{
							$gdt .= ConvertMysqlToHtmlDate($piecesday[$k], ".")." ";
							$gdi++;
						}
					}
					
					if(($piecesday[$k] >= $rd1 && $piecesday[$k] <= $rd2))
					{
						$a1 = ConvertMysqlTodmY($piecesday[$k]);
						$tempday = GetBetweenDayCount($a1, $a1);
						$gcheck = 0;
						if($tempday[0] == $ResultVehicle[$i]["RDaySat"] && $tempday[0] == 1)$gcheck++;
						if($tempday[1] == $ResultVehicle[$i]["RDaySun"] && $tempday[1] == 1)$gcheck++;
						if($tempday[2] == $ResultVehicle[$i]["RDayMon"] && $tempday[2] == 1)$gcheck++;
						if($tempday[3] == $ResultVehicle[$i]["RDayTue"] && $tempday[3] == 1)$gcheck++;
						if($tempday[4] == $ResultVehicle[$i]["RDayWed"] && $tempday[4] == 1)$gcheck++;
						if($tempday[5] == $ResultVehicle[$i]["RDayThu"] && $tempday[5] == 1)$gcheck++;
						if($tempday[6] == $ResultVehicle[$i]["RDayFri"] && $tempday[6] == 1)$gcheck++;

						if($gcheck != 0)
						{
							$rdt .= ConvertMysqlToHtmlDate($piecesday[$k], ".")." ";
							$rdi++;
						}
					}
					$k++;
				}
				
				if($gdi)$gdt .= "Eksik -G:".$gdi." gün]";
				else $gdt = "";
				
				if($rdi)$rdt .= "Eksik -R:".$rdi." gün]";
				else $rdt = "";
				
				$gd11 =ConvertMysqlTodmY($gd1);
				$gd22 =ConvertMysqlTodmY($gd2);
				$rd11 =ConvertMysqlTodmY($rd1);
				$rd22 =ConvertMysqlTodmY($rd2);
				
				$toplamgidis = 0;
				$toplamdonus = 0;
				$th = 0;
				if($ResultVehicle[$i]["Going"])
				{
					$gidis = GetBetweenDayCount($gd11, $gd22);
					if($ResultVehicle[$i]["GDayMon"]){ $toplamgidis += $gidis[2]; $th++; }
					if($ResultVehicle[$i]["GDayTue"]){ $toplamgidis += $gidis[3]; $th++; }
					if($ResultVehicle[$i]["GDayWed"]){ $toplamgidis += $gidis[4]; $th++; }
					if($ResultVehicle[$i]["GDayThu"]){ $toplamgidis += $gidis[5]; $th++; }
					if($ResultVehicle[$i]["GDayFri"]){ $toplamgidis += $gidis[6]; $th++; }
					if($ResultVehicle[$i]["GDaySat"]){ $toplamgidis += $gidis[0]; $th++; }
					if($ResultVehicle[$i]["GDaySun"]){ $toplamgidis += $gidis[1]; $th++; }
					$toplamgidis -= $gdi;
					$gdt = "[Tam G:".$toplamgidis." gün gidiş] ".$gdt." ";
				}
				else
				{
					$toplamgidis = 0;
					$gdt = "";
				}
				
				if($ResultVehicle[$i]["Returning"])
				{
					$donus = GetBetweenDayCount($rd11, $rd22);
					if($ResultVehicle[$i]["RDayMon"]){ $toplamdonus += $donus[2]; $th++; }
					if($ResultVehicle[$i]["RDayTue"]){ $toplamdonus += $donus[3]; $th++; }
					if($ResultVehicle[$i]["RDayWed"]){ $toplamdonus += $donus[4]; $th++; }
					if($ResultVehicle[$i]["RDayThu"]){ $toplamdonus += $donus[5]; $th++; }
					if($ResultVehicle[$i]["RDayFri"]){ $toplamdonus += $donus[6]; $th++; }
					if($ResultVehicle[$i]["RDaySat"]){ $toplamdonus += $donus[0]; $th++; }
					if($ResultVehicle[$i]["RDaySun"]){ $toplamdonus += $donus[1]; $th++; }
					$toplamdonus -= $rdi;
					$rdt = "[Tam R:".$toplamdonus." gün dönüş] ".$rdt." ".$_POST["description"];
				}
				else
				{
					$toplamdonus = 0;
					$rdt = "";
				}
				
				$amounttype = $ResultVehicle[$i]["VAmountType"];
				$amount = 0;
							if($amounttype == 1)
				{
					$amount = $ResultVehicle[$i]["VAmount"];
				}
				else if($amounttype == 2)
				{
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])$amount = ((2*$ResultVehicle[$i]["VAmount"]/$th));
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])$amount = (($ResultVehicle[$i]["VAmount"]/$th));
					else $amount = 0;
				}
				else if($amounttype == 3)
				{					
					$toplamgun = 0;
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$toplamgun = (($toplamgidis + $toplamdonus)/2);
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$toplamgun = $toplamgidis + $toplamdonus;
					}
					else  $toplamgun= 0;
						
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{ 
						if($gd1 == $rd1 && $gd2 == $rd2)
						{ 
							$adate1 = "";
							$adate2 = "";
							$carryyear = $gd11["Y"] % 4;
							
							if((($gd11["d"]+0) == 1) && (($gd22["d"]+0) == $CMOUNT[$carryyear][($gd11["m"]+0)]))
							{
								if($toplamgun != 0)$amount = $ResultVehicle[$i]["VAmount"]/($toplamgun*2);
								else $amount = 0;
							}
							else if(($gd11["m"]+0) == ($gd22["m"]+0))
							{
								$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
								$tempday1 = ConvertMysqlTodmY($tempday1);
								$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
								$tempday2 = ConvertMysqlTodmY($tempday2);
								
								$temptoplamgidis = 0;
								$temptoplamdonus = 0;
								$tempth = 0;
								$temptoplamgun = 0;
								if($ResultVehicle[$i]["Going"])
								{
									$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
									if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
									if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
									if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
									if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
									if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
									if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
									if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
								}
								else
								{
									$temptoplamgidis = 0;
								}
								
								if($ResultVehicle[$i]["Returning"])
								{
									$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
									if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
									if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
									if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
									if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
									if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
									if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
									if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
								}
								else
								{
									$temptoplamdonus = 0;
								}
								
								$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
								if($temptoplamgun != 0)$amount = $ResultVehicle[$i]["VAmount"]/($temptoplamgun);
								else $amount = 0;
							}
							else
							{
								$amount = ((2*$ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
							}
						}
						else if(($gd11["m"]+0) == ($rd22["m"]+0) && ($gd22["m"]+0) == ($rd11["m"]+0))
						{
							$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else if($ResultVehicle[$i]["Going"])
					{
						$adate1 = "";
						$adate2 = "";
						$carryyear = $gd11["Y"] % 4;
						
						if((($gd11["d"]+0) == 1) && (($gd22["d"]+0) == $CMOUNT[$carryyear][($gd11["m"]+0)]))
						{
							$amount = $ResultVehicle[$i]["VAmount"]/$toplamgun;
						}
						else if(($gd11["m"]+0) == ($gd22["m"]+0))
						{
							$tempday1 = $gd11["Y"]."-".$gd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $gd11["Y"]."-".$gd11["m"]."-".$CMOUNT[$carryyear][($gd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else if($ResultVehicle[$i]["Returning"])
					{
						$adate1 = "";
						$adate2 = "";
						$carryyear = $rd11["Y"] % 4;
						
						if((($rd11["d"]+0) == 1) && (($rd22["d"]+0) == $CMOUNT[$carryyear][($rd11["m"]+0)]))
						{
							$amount = $ResultVehicle[$i]["VAmount"]/$toplamgun;
						}
						else if(($rd11["m"]+0) == ($rd22["m"]+0))
						{
							$tempday1 = $rd11["Y"]."-".$rd11["m"]."-01";
							$tempday1 = ConvertMysqlTodmY($tempday1);
							$tempday2 = $rd11["Y"]."-".$rd11["m"]."-".$CMOUNT[$carryyear][($rd11["m"]+0)];
							$tempday2 = ConvertMysqlTodmY($tempday2);
							
							$temptoplamgidis = 0;
							$temptoplamdonus = 0;
							$tempth = 0;
							$temptoplamgun = 0;
							if($ResultVehicle[$i]["Going"])
							{
								$tempgidis = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["GDayMon"]){ $temptoplamgidis += $tempgidis[2]; $tempth++; }
								if($ResultVehicle[$i]["GDayTue"]){ $temptoplamgidis += $tempgidis[3]; $tempth++; }
								if($ResultVehicle[$i]["GDayWed"]){ $temptoplamgidis += $tempgidis[4]; $tempth++; }
								if($ResultVehicle[$i]["GDayThu"]){ $temptoplamgidis += $tempgidis[5]; $tempth++; }
								if($ResultVehicle[$i]["GDayFri"]){ $temptoplamgidis += $tempgidis[6]; $tempth++; }
								if($ResultVehicle[$i]["GDaySat"]){ $temptoplamgidis += $tempgidis[0]; $tempth++; }
								if($ResultVehicle[$i]["GDaySun"]){ $temptoplamgidis += $tempgidis[1]; $tempth++; }
							}
							else
							{
								$temptoplamgidis = 0;
							}
							
							if($ResultVehicle[$i]["Returning"])
							{
								$tempdonus = GetBetweenDayCount($tempday1, $tempday2);
								if($ResultVehicle[$i]["RDayMon"]){ $temptoplamdonus += $tempdonus[2]; $tempth++; }
								if($ResultVehicle[$i]["RDayTue"]){ $temptoplamdonus += $tempdonus[3]; $tempth++; }
								if($ResultVehicle[$i]["RDayWed"]){ $temptoplamdonus += $tempdonus[4]; $tempth++; }
								if($ResultVehicle[$i]["RDayThu"]){ $temptoplamdonus += $tempdonus[5]; $tempth++; }
								if($ResultVehicle[$i]["RDayFri"]){ $temptoplamdonus += $tempdonus[6]; $tempth++; }
								if($ResultVehicle[$i]["RDaySat"]){ $temptoplamdonus += $tempdonus[0]; $tempth++; }
								if($ResultVehicle[$i]["RDaySun"]){ $temptoplamdonus += $tempdonus[1]; $tempth++; }
							}
							else
							{
								$temptoplamdonus = 0;
							}
							
							$temptoplamgun = $temptoplamgidis + $temptoplamdonus;
							$amount = $ResultVehicle[$i]["VAmount"]/$temptoplamgun;
						}
						else
						{
							$amount = (($ResultVehicle[$i]["VAmount"] * 12) / (52.142857143))*(1/$th);
						}
					}
					else
					{
						$amount = 0;
					}
				}
				else if($amounttype == 4)
				{
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / 52.142857143)*(1/$th);
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / 52.142857143)*(1/$th);
					}
					else $amount = 0;
				}
				else if($amounttype == 5)
				{
					$tempgd1 =ConvertMysqlTodmY($ResultVehicle[$i]["GFDate"]);
					$tempgd2 =ConvertMysqlTodmY($ResultVehicle[$i]["GSDate"]);
					$temprd1 =ConvertMysqlTodmY($ResultVehicle[$i]["RFDate"]);
					$temprd2 =ConvertMysqlTodmY($ResultVehicle[$i]["RSDate"]);
	
					$tempgidis = GetBetweenDayCount($tempgd1, $tempgd2);
					$tempdonus = GetBetweenDayCount($temprd1, $temprd2);

					$temptg = 0;
					if($ResultVehicle[$i]["Going"])
					{
						if($ResultVehicle[$i]["GDayMon"]){ $temptg += $tempgidis[2]; }
						if($ResultVehicle[$i]["GDayTue"]){ $temptg += $tempgidis[3]; }
						if($ResultVehicle[$i]["GDayWed"]){ $temptg += $tempgidis[4]; }
						if($ResultVehicle[$i]["GDayThu"]){ $temptg += $tempgidis[5]; }
						if($ResultVehicle[$i]["GDayFri"]){ $temptg += $tempgidis[6]; }
						if($ResultVehicle[$i]["GDaySat"]){ $temptg += $tempgidis[0]; }
						if($ResultVehicle[$i]["GDaySun"]){ $temptg += $tempgidis[1]; }
					}
	
					$temptr = 0;
					if($ResultVehicle[$i]["Returning"])
					{
						if($ResultVehicle[$i]["RDayMon"]){ $temptr += $tempdonus[2]; }
						if($ResultVehicle[$i]["RDayTue"]){ $temptr += $tempdonus[3]; }
						if($ResultVehicle[$i]["RDayWed"]){ $temptr += $tempdonus[4]; }
						if($ResultVehicle[$i]["RDayThu"]){ $temptr += $tempdonus[5]; }
						if($ResultVehicle[$i]["RDayFri"]){ $temptr += $tempdonus[6]; }
						if($ResultVehicle[$i]["RDaySat"]){ $temptr += $tempdonus[0]; }
						if($ResultVehicle[$i]["RDaySun"]){ $temptr += $tempdonus[1]; }
					}

					$amount = ($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)/2));
					if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
					{
						$amount = 2*($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)));
					}
					else if($ResultVehicle[$i]["Going"] || $ResultVehicle[$i]["Returning"])
					{
						$amount = ($ResultVehicle[$i]["VAmount"] / (($temptg + $temptr)));
					}
					else $amount = 0;
					
				}
				
				if($_POST["dayamount"] != "")
				{
					if($_POST["dayamount"] > 0)
					{
						$amount  = $_POST["dayamount"];
						if($_POST["taxs"] != "")$taxs = $_POST["taxs"];
						else $taxs = 0;
					}
					else
					{
						$amount = 0;
						$taxs = 0;
					}
				}
				else
				{
					$taxs = $ResultVehicle[$i]["VTaxs"];
				}

				$TOPLAMG = 0;
				$TOPLAMR = 0;

				if($ResultVehicle[$i]["Going"])
				{
					if($ResultVehicle[$i]["Returning"])
					{
						if(($rd1 == $gd1) && ($rd1 == $ResultVehicle[$i]["GFDate"]) && ($gd1 == $ResultVehicle[$i]["RFDate"]))
						{
							$temptoplamgidis = $toplamgidis;
							if($ResultVehicle[$i]["VVoyageBegin"] == 0)
							{
								if($toplamgidis > 0)$toplamgidis--;
								$gdt .= " [-XG] "; 
							}
						}
						$TOPLAMG = ($amount/2)*$toplamgidis;
					}
					$TOPLAMG = ($amount)*$toplamgidis;
				}
				
				if($ResultVehicle[$i]["Returning"])
				{
					if($ResultVehicle[$i]["Going"])
					{
						if(($rd2 == $gd2) && ($rd2 == $ResultVehicle[$i]["GSDate"]) && ($gd2 == $ResultVehicle[$i]["RSDate"]))
						{
							$temptoplamdonus = $toplamdonus;
							if($ResultVehicle[$i]["VVoyageEnd"] == 0)
							{
								if($toplamdonus > 0)$toplamdonus--;
								$rdt .= " [-XR] ";
							}
						}
					}
					$TOPLAMR = ($amount)*$toplamdonus;
				}
				
				/*
				if($ResultVehicle[$i]["Going"])
				{
					//if($ResultVehicle[$i]["Returning"])$TOPLAMG = ($amount/2)*$toplamgidis;
					$TOPLAMG = ($amount)*$toplamgidis;
				}
				if($ResultVehicle[$i]["Returning"])
				{
					//if($ResultVehicle[$i]["Going"])$TOPLAMR = ($amount/2)*$toplamdonus;
					$TOPLAMR = ($amount)*$toplamdonus;
				}
				*/
				
				$toplamgun = 0;
				if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
				{
					$toplamgun = ($toplamgidis + $toplamdonus);
				}
				else if($ResultVehicle[$i]["Going"])
				{
					$toplamgun = $toplamgidis;
				}
				else if($ResultVehicle[$i]["Returning"])
				{
					$toplamgun = $toplamdonus;
				}
				else $toplamgun = 0;
				
				$taxdate1 = "0000-00-00";
				$taxdate2 = "0000-00-00";
				if($ResultVehicle[$i]["Going"] && $ResultVehicle[$i]["Returning"])
				{
					if($gd1 < $rd1)
					{
						$taxdate1 = $gd1; 
					}
					else if($gd1 > $rd1)
					{
						$taxdate1 = $rd1;
					}
					else $taxdate1 = $gd1;

					if($gd2 >= $rd2)$taxdate2 = $gd2;
					else $taxdate2 = $rd2;
				}
				else if($ResultVehicle[$i]["Going"])
				{
					$taxdate1 = $gd1;
					$taxdate2 = $gd2;
				}
				else if($ResultVehicle[$i]["Returning"])
				{
					$taxdate1 = $rd1;
					$taxdate2 = $rd2;
				}
				else
				{
					$taxdate1 = "0000-00-00";
					$taxdate2 = "0000-00-00";
				}
				
				$TOPLAM = $TOPLAMG + $TOPLAMR;
				$TOPLAM = DoubleToDouble($TOPLAM);
				$GENELTOPLAM += $TOPLAM;

				$oid = $ResultVehicle[$i]["ID"];
				$VENumberPlate = $ResultVehicle[$i]["VNumberPlate"];
				$begindate = $taxdate1;
				$enddate = $taxdate2;
				$VERDate = date("Y-m-d");
				$totalamount = $TOPLAM;
				$description = $gdt." ".$rdt;
				$coatree1 =  $_POST["coatree1"];
				$coanode1 =  $_POST["coanode1"];
				$coatreename2 = $COATree["Tree"];
				$coanodename2 = $COATree["Node"];
				$singleprocessno = rand(1000000,9999999);
				$grupprocessno = $grupprocessno;
				$taxsserialno = "";
				$taxsorderno = "";
				$unitamount = $amount;
				$unitcount = $toplamgun;
				$taxs =  $taxs;
				$lock = $_POST["coatype"];
				
				$str = "insert into Transport_VehicleExpense ( `ID` ,`VehicleID` , `Tree`, `Node`, `TreeName`, `NodeName`, `UID` , `ORGID` , 
				`VENumberPlate` , `VERDate` , `VEDate`, `VEDate2`, `VESingleProcessNo`, `VEGrupProcessNo`, `VETaxsSerialNo`, `VETaxsOrderNo`, `VEUnitAmount`, `VEUnitCount`,
				`VEAmount`, `VETaxs`, `VEDescription`, `VEIncome`, `Lock`) values
				('', '".$oid."', '".$coatree1."', '".$coanode1."', '".$coatreename2."','".$coanodename2."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$VENumberPlate."', '".$VERDate."', '".$begindate."', '".$enddate."',
				'".$singleprocessno."', '".$grupprocessno."', '".$taxsserialno."', '".$taxsorderno."', '".$unitamount."', '".$unitcount."',
				'".$totalamount."', '".$taxs."', '".$description."', '".$lock."', '0')";

				$Result = QueryDb($str);
				
				if($classi%2==0) $class = "class='td4'";
				else $class = "class='td5'";
				print "<tr>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Route"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Number"]."</td>";
				print "<td ".$class.">".$TreeExpand[$ResultVehicle[$i]["Node"]]["Name"]."</td>";
				print "<td ".$class.">".$ResultVehicle[$i]["VDName"]." ".$ResultVehicle[$i]["VDSirname"]."</td>";
				print "<td ".$class.">"."<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$ResultVehicle[$i]["ID"]."'>".$ResultVehicle[$i]["VNumberPlate"]."</a>"."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate1, ".")."</td>";
				print "<td ".$class.">".ConvertMysqlToHtmlDate($taxdate2, ".")."</td>";
				print "<td ".$class.">".$COATree["Node"]."</td>";
				print "<td ".$class." align='center'>%".($taxs)."</td>";
				print "<td ".$class." align='center'>".$toplamgun."</td>";
				print "<td ".$class." align='right'>".($amount)." ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='right'>".($TOPLAM)." ".$_LANG["MoneyUnit"]."</td>";
				print "<td ".$class." align='center'><img src='".$template."16-message-info.gif' width='16' height='16' border='0' title='".$gdt." ".$rdt."' alt='".$gdt." ".$rdt."'></td>";
				print "</tr>";
				
				$classi++;
				
				$i++;
			}
		}
		print "<tr><th colspan='13' class='td1'>Genel Toplam = ".$GENELTOPLAM." ".$_LANG["MoneyUnit"]."<br/><br/>";

		print "<table>";
		print "<tr>";
		print "<td>";
		print '<form method="POST">';
		print '<input type="hidden" name="dayamount" value="'.$_POST["dayamount"].'">';
		print '<input type="hidden" name="taxs" value="'.$_POST["taxs"].'">';
		print '<input type="hidden" name="notday" value="'.$_POST["notday"].'">';
		print '<input type="hidden" name="description" value="'.$_POST["description"].'">';
		print '<input type="hidden" name="coatype" value="'.$_POST["coatype"].'">';
		print '<input type="hidden" name="sday" value="'.$_POST["sday"].'">';
		print '<input type="hidden" name="eday" value="'.$_POST["eday"].'">';
		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="submit" name="SubmitBack" value="<< Geri">';
		print "</form>";		
		print "</td>";
		print "</tr>";
		print "</table> İşlem Gerçekleşdi";
		print "</th></tr>";
		print "</table>";
		print "</fieldset>";
		print "</td></tr></table>";
	}
?>
<?php
}
?>