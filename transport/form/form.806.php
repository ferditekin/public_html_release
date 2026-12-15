<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	if(!isset($_POST["PRINTREPORT"]))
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
</script>
<script type="text/javascript">
var regiondb = new Object()
<?php
if($_SESSION["ORGID"] == $_SESSION["USRID"] 
OR $_SESSION["USERLEVEL"] == "Passenger" 
OR $_SESSION["USERLEVEL"] == "Vehicle" 
OR $_SESSION["USERLEVEL"] == "Organization" 
OR $_SESSION["USERLEVEL"] == "All"
OR $_SESSION["USERLEVEL"] == "All+Personnel"
OR $_SESSION["USERLEVEL"] == "All+Management")
{
	SelectTreeNodeBoxScript2("regiondb", 1);
}
else SelectTreeNodeBoxScript2("regiondb");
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
<script type="text/javascript">
var regiondbcoa = new Object()
<?php
SelectCOATreeNodeBoxScript("regiondbcoa");
?>
function setCOA(chooser) {
    var newElem;
    var where = (navigator.appName == "Microsoft Internet Explorer") ? -1 : null;
    var cityChooser = chooser.form.elements["coanode"];
    while (cityChooser.options.length) {
        cityChooser.remove(0);
    }
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondbcoa[choice];
    newElem = document.createElement("option");
    newElem.text = "Alt hesap türü seç...";
    newElem.value = "";
    cityChooser.add(newElem, where);
    if (choice != "") {
        for (var i = 0; i < db.length; i++) {
            newElem = document.createElement("option");
            newElem.text = db[i].text;
            newElem.value = db[i].value;
            cityChooser.add(newElem, where);
        }
    }
}
</script>
<?php
}
	$Mtbf_User = "Mtbf_User";
	$Mtbf_Tree = "Mtbf_Tree";
	$Transport_Organization = "Transport_Organization";
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";
	$Transport_Vehicle = "Transport_Vehicle";
	$Transport_VehicleExpense = "Transport_VehicleExpense";
	$Transport_OrganizationExpense = "Transport_OrganizationExpense";

	if($_SESSION["ORGID"] != 0 && !isset($_POST["PRINTREPORT"]) && !isset($_POST["REPORTTOEXCEL"]))
	{
		echo '<table border="0" align="center" width="100%" cellpadding="0" cellspacing="0">
		  <tr> 
			<td >';			
	
		print "<table  width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Hesap Planları (Geçici Mizan)</strong></legend>";
		
		print '<form target="_blank" method="POST">';
		print "<table  width='100%' cellpadding='0' cellspacing='0'>";
		print '<tr>';
		print '<td>Şema Seçimi:<br/>';
		if($_SESSION["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "Passenger" 
		OR $_SESSION["USERLEVEL"] == "Vehicle" 
		OR $_SESSION["USERLEVEL"] == "Organization" 
		OR $_SESSION["USERLEVEL"] == "All"
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
		OR $_SESSION["USERLEVEL"] == "All+Management")
		{
			SelectTreeBoxScript("tree", 1);
		}
		else SelectTreeBoxScript("tree");
		print '<br/><select name="node">
		       	<option value="0" selected >Bölüm seç...</option>
		       </select>';
		print '</td>';
		print '</tr>';
		print '<tr>';
		print '<td>';
		print '
		<input name="treeorder" value="1" type="radio">Sadece bu<br/>
		<input name="treeorder" value="2" checked="checked" type="radio">Bu ve bunun alt bölümleri<br/>
		<input name="treeorder" value="3" type="radio">Bu hariç, bunun alt bölümleri<br/><br/>';
		print '</td>';
		print '</tr>';
		print '<tr>';
		print '<td>Hesap Planı:<br/>';
		SelectCOATreeBoxScript("coatree", "setCOA");
		print '
				<br/><select name="coanode">
					<option value="0" selected >Alt hesap türü seç...</option>
				</select>
		';
		print '</td>';
		print '</tr>';
		print '<tr>';
		print '<td>';
		print '
		<input name="coaorder" value="1" type="radio">Sadece bu<br/>
		<input name="coaorder" value="2" checked="checked" type="radio">Bu ve bunun alt bölümleri<br/>
		<input name="coaorder" value="3" type="radio">Bu hariç, bunun alt bölümleri<br/><br/>';
		print '</td>';
		print '<tr>';
		print '<td>';
		
			print '<table>';
			print '<tr>';
			print '<td colcpan="4">';
			print ' 
			<input name="detail" value="0" checked type="radio"/> Detayları Gösterme<br/>
			<input name="detail" value="1" type="radio"/> Detayların Toplamını Göster<br/>
			<input name="detail" value="2" type="radio"/> Detayların Tamamını Göster<br/>
			';
			print '</td>';
			print '</tr>';
			print '<tr>';
			print '<td>';
			print 'Araç:';
			print '</td>';
			print '<td>';
			print '<input name="vehicle" value="vehicle" checked type="checkbox"/><br/>';
			print '</td>';
			print '<td>';
			print 'Araç Plakası:';
			print '</td>';
			print '<td>';
			print '<input name="wherea" type="text">';
			print '</td>';
			print '</tr>';
			print '<tr>';
			print '<td>';
			print 'Organizasyon:';
			print '</td>';
			print '<td>';
			print '<input name="organization" value="organization" type="checkbox"/><br/>';
			print '</td>';
			print '<td>';
			print 'Organizasyon/Güzergah:';
			print '</td>';
			print '<td>';
			print '<input name="whereb" type="text">';
			print '</td>';
			print '</tr>';
			print '<tr>';
			print '<td>';
			print 'Yolcu:';
			print '</td>';
			print '<td>';
			print '<input name="passenger" value="passenger" type="checkbox"/><br/>';
			print '</td>';
			print '<td>';
			print 'T.C. Kimlik:';
			print '</td>';			
			print '<td>';
			print '<input name="wherec" type="text">';
			print '</td>';
			print '</tr>';
			print '<tr>';
			print '<td>';
			print 'Başlangıç Tarihi:';
			print '</td>';
			print '<td>';
			print '<input name="date1" type="text" id="popup_container1">';
			print '</td>';
			print '<td>';
			print 'Bitiş Tarihi:';
			print '</td>';
			print '<td>';
			print '<input name="date2" type="text" id="popup_container2">';
			print '</td>';
			print '</tr>';
			print '</table>';
		
		print '</td>';
		print '</tr>';
		print '<tr>';
		print '<td align="center"><input type="submit" name="PRINTREPORT" value="Sorguyu Listele"><br/></td>';
		print "</tr></table>";
		print '</form>';
		
		print "</fieldset>";
		print "</td></tr></table>";
		
		echo '</td>
		  </tr>
		</table>';
	}
	else if(isset($_POST["PRINTREPORT"]))
	{
		if($_POST["detail"] == 0)$detail = 0;
		if($_POST["detail"] > 0)$detail = 1;
		else $detail = 0;
		$xdetail = $_POST["detail"];
		
		if(isset($_POST["vehicle"]))
		{
			$RA = GetTotalOfCOA(
			$_POST["tree"],
			$_POST["node"],
			$_POST["treeorder"],
			$_POST["coatree"],
			$_POST["coanode"],
			$_POST["coaorder"],
			$_POST["wherea"],
			$_POST["date1"],
			$_POST["date2"],
			"A", $detail
			);
			
			$DateText = $RA["COATEXT"]["DateText"];
			$SchemaText = $RA["COATEXT"]["SchemaText"];
			$CoaText = $RA["COATEXT"]["CoaText"];
			$WhereTextA = $RA["COATEXT"]["WhereText"];
		}
		
		if(isset($_POST["organization"]))
		{
			$RB = GetTotalOfCOA(
			$_POST["tree"],
			$_POST["node"],
			$_POST["treeorder"],
			$_POST["coatree"],
			$_POST["coanode"],
			$_POST["coaorder"],
			$_POST["whereb"],
			$_POST["date1"],
			$_POST["date2"],
			"B", $detail
			);

			$DateText = $RB["COATEXT"]["DateText"];
			$SchemaText = $RB["COATEXT"]["SchemaText"];
			$CoaText = $RB["COATEXT"]["CoaText"];
			$WhereTextB = $RB["COATEXT"]["WhereText"];
		}
		
		if(isset($_POST["passenger"]))
		{
			$RC = GetTotalOfCOA(
			$_POST["tree"],
			$_POST["node"],
			$_POST["treeorder"],
			$_POST["coatree"],
			$_POST["coanode"],
			$_POST["coaorder"],
			$_POST["wherec"],
			$_POST["date1"],
			$_POST["date2"],
			"C", $detail
			);
			
			$DateText = $RC["COATEXT"]["DateText"];
			$SchemaText = $RC["COATEXT"]["SchemaText"];
			$CoaText = $RC["COATEXT"]["CoaText"];
			$WhereTextC = $RC["COATEXT"]["WhereText"];
		}
		
		print "<table cellpadding='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Hesap Planları (Geçici Mizan)</strong></legend>";
		print "<table cellpadding='0' width='100%'>";
		
		print "<tr>";
		print "<td class='td1' colspan='7' align='center'><strong>GEÇİCİ MİZAN</strong></td>";
		print "</tr>";
		
		if($DateText)
		{
			print "<tr>";
			print "<td class='td1'><strong>Tarih</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$DateText."</strong></td>";
			print "</tr>";
		}
		
		if($SchemaText)
		{
			print "<tr>";
			print "<td class='td1'><strong>Şema</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$SchemaText."</strong></td>";
			print "</tr>";
		}
		
		if($CoaText)
		{
			print "<tr>";
			print "<td class='td1'><strong>Hesap Planı</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$CoaText."</strong></td>";
			print "</tr>";
		}
		
		if(isset($WhereTextA) && $WhereTextA)
		{
			print "<tr>";
			print "<td class='td1'><strong>Araç Plakası</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$WhereTextA."</strong></td>";
			print "</tr>";
		}
		
		if(isset($WhereTextB) && $WhereTextB)
		{
			print "<tr>";
			print "<td class='td1'><strong>Organizasyon/Güzergah</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$WhereTextB."</strong></td>";
			print "</tr>";
		}

		if(isset($WhereTextC) && $WhereTextC)
		{
			print "<tr>";
			print "<td class='td1'><strong>Yolcu</strong></td>";
			print "<td class='td2' colspan='6'><strong>".$WhereTextC."</strong></td>";
			print "</tr>";
		}

		print "<tr>";
		print "<td class='td1'><strong>Hesap Planı</strong></td>";
		print "<td class='td1'><strong>Hesap Kodu</strong></td>";
		print "<td class='td1'><strong>Hesap Adı</strong></td>";
		print "<td class='td1'><strong>Borç</strong></td>";
		print "<td class='td1'><strong>Alacak</strong></td>";
		print "<td class='td1'><strong>Borç Bakiye</strong></td>";
		print "<td class='td1'><strong>Alacak Bakiye</strong></td>";
		print "</tr>";
			
		
		$RX;
		$RXC = 0;
		if(isset($_POST["vehicle"]))
		{
			if($RA["COATEXT"]["Result"] == 1)
			{
				$temp = $RA["COA"];
				foreach($temp as $key => $value)
				{
					$temp2 = $value;
					foreach($temp2 as $key1 => $value1)
					{
						if($value1["In"] || $value1["Out"])
						{
							$RX[$value1["CoaNode"]]["TreeName"] = $value1["TreeName"];
							$RX[$value1["CoaNode"]]["NodeNumber"] = $value1["NodeNumber"];
							$RX[$value1["CoaNode"]]["NodeName"] = $value1["NodeName"];
							if(isset($RX[$value1["CoaNode"]]["Out"]))$RX[$value1["CoaNode"]]["Out"] += $value1["Out"];
							else $RX[$value1["CoaNode"]]["Out"] = $value1["Out"];
							if(isset($RX[$value1["CoaNode"]]["In"]))$RX[$value1["CoaNode"]]["In"] += $value1["In"];
							else $RX[$value1["CoaNode"]]["In"] = $value1["In"];
							if(isset($RX[$value1["CoaNode"]]["ExOut"]))$RX[$value1["CoaNode"]]["ExOut"] += $value1["ExOut"];
							else $RX[$value1["CoaNode"]]["ExOut"] = $value1["ExOut"];
							if(isset($RX[$value1["CoaNode"]]["ExIn"]))$RX[$value1["CoaNode"]]["ExIn"] += $value1["ExIn"];
							else $RX[$value1["CoaNode"]]["ExIn"] = $value1["ExIn"];
							$RXC++;
						}
					}
				}
			}
		}

		if(isset($_POST["organization"]))
		{
			if($RB["COATEXT"]["Result"] == 1)
			{
				$temp = $RB["COA"];
				foreach($temp as $key => $value)
				{
					$temp2 = $value;
					foreach($temp2 as $key1 => $value1)
					{
						if($value1["In"] || $value1["Out"])
						{
							$RX[$value1["CoaNode"]]["TreeName"] = $value1["TreeName"];
							$RX[$value1["CoaNode"]]["NodeNumber"] = $value1["NodeNumber"];
							$RX[$value1["CoaNode"]]["NodeName"] = $value1["NodeName"];
							if(isset($RX[$value1["CoaNode"]]["Out"]))$RX[$value1["CoaNode"]]["Out"] += $value1["Out"];
							else $RX[$value1["CoaNode"]]["Out"] = $value1["Out"];
							if(isset($RX[$value1["CoaNode"]]["In"]))$RX[$value1["CoaNode"]]["In"] += $value1["In"];
							else $RX[$value1["CoaNode"]]["In"] = $value1["In"];
							if(isset($RX[$value1["CoaNode"]]["ExOut"]))$RX[$value1["CoaNode"]]["ExOut"] += $value1["ExOut"];
							else $RX[$value1["CoaNode"]]["ExOut"] = $value1["ExOut"];
							if(isset($RX[$value1["CoaNode"]]["ExIn"]))$RX[$value1["CoaNode"]]["ExIn"] += $value1["ExIn"];
							else $RX[$value1["CoaNode"]]["ExIn"] = $value1["ExIn"];
							$RXC++;
						}
					}
				}
			}
		}
		
		if(isset($_POST["passenger"]))
		{
			if($RC["COATEXT"]["Result"] == 1)
			{
				$temp = $RC["COA"];
				foreach($temp as $key => $value)
				{
					$temp2 = $value;
					foreach($temp2 as $key1 => $value1)
					{
						if($value1["In"] || $value1["Out"])
						{
							$RX[$value1["CoaNode"]]["TreeName"] = $value1["TreeName"];
							$RX[$value1["CoaNode"]]["NodeNumber"] = $value1["NodeNumber"];
							$RX[$value1["CoaNode"]]["NodeName"] = $value1["NodeName"];
							if(isset($RX[$value1["CoaNode"]]["Out"]))$RX[$value1["CoaNode"]]["Out"] += $value1["Out"];
							else $RX[$value1["CoaNode"]]["Out"] = $value1["Out"];
							if(isset($RX[$value1["CoaNode"]]["In"]))$RX[$value1["CoaNode"]]["In"] += $value1["In"];
							else $RX[$value1["CoaNode"]]["In"] = $value1["In"];
							if(isset($RX[$value1["CoaNode"]]["ExOut"]))$RX[$value1["CoaNode"]]["ExOut"] += $value1["ExOut"];
							else $RX[$value1["CoaNode"]]["ExOut"] = $value1["ExOut"];
							if(isset($RX[$value1["CoaNode"]]["ExIn"]))$RX[$value1["CoaNode"]]["ExIn"] += $value1["ExIn"];
							else $RX[$value1["CoaNode"]]["ExIn"] = $value1["ExIn"];
							$RXC++;
						}
					}
				}
			}
		}
		
		$i = 0;
		$TOTAL["In"] = 0;
		$TOTAL["Out"] = 0;
		$TOTAL["ExIn"] = 0;
		$TOTAL["ExOut"] = 0;
		if(isset($RX))$temp2 = $RX; else $temp2 = '';
		
		if($RXC > 0)
		{
			foreach($temp2 as $key1 => $value1)
			{
				if($value1["In"] || $value1["Out"])
				{
					if(($i%2)==0)print "<tr class='td2'>";
					else print "<tr class='td5'>";
					print "<td>".$value1["TreeName"]."</td>";
					print "<td>".$value1["NodeNumber"]."</td>";
					print "<td>".$value1["NodeName"]."</td>";
					print "<td align='right'>".$value1["Out"]."</td>";
					print "<td align='right'>".$value1["In"]."</td>";
					print "<td align='right'>".$value1["ExOut"]."</td>";
					print "<td align='right'>".$value1["ExIn"]."</td>";
					print "</tr>";
					$TOTAL["In"] += $value1["In"];
					$TOTAL["Out"] += $value1["Out"];
					$TOTAL["ExIn"] += $value1["ExIn"];
					$TOTAL["ExOut"] += $value1["ExOut"];
					$i++;
				}
			}
		}
		else
		{
			print "<tr class='td2'>";
			print "<td colspan='7'>Gösterilecek kayıt yok.</td>";
			print "</tr>";
		}

		if($TOTAL["ExIn"] > $TOTAL["ExOut"])
		{
			$TOTAL["ExIn"] = $TOTAL["ExIn"] - $TOTAL["ExOut"];
			$TOTAL["ExOut"] = 0;
		}
		else if($TOTAL["ExIn"] < $TOTAL["ExOut"])
		{
			$TOTAL["ExOut"] = $TOTAL["ExOut"] - $TOTAL["ExIn"];
			$TOTAL["ExIn"] = 0;
		}
		else
		{
			$TOTAL["ExOut"] = $TOTAL["ExOut"] - $TOTAL["ExIn"];
			$TOTAL["ExIn"] = 0;
		}
		
		print "<tr>";
		print "<td class='td1' align='right' colspan='3'><strong>Genel Toplamlar</strong></td>";
		print "<td class='td1' align='right'><strong>".$TOTAL["Out"]."</strong></td>";
		print "<td class='td1' align='right'><strong>".$TOTAL["In"]."</strong></td>";
		print "<td class='td1' align='right'><strong>".$TOTAL["ExOut"]."</strong></td>";
		print "<td class='td1' align='right'><strong>".$TOTAL["ExIn"]."</strong></td>";
		print "</tr>";
		print "</table>";
		print "</fieldset>";
		print "</td></tr></table>";
		
		if($xdetail > 0 && $RA["COATEXT"]["RowCount"] > 0)
		{
			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Araç Hesap Detayları</strong></legend>";
			print "<table cellpadding='0' width='100%'>";
			print "<thead>";
			print "<tr>";
			print "<td class='td1'><strong>Referans No</strong></td>";
			print "<td class='td1'><strong>İsim Soyisim</strong></td>";
			print "<td class='td1'><strong>Açıklama</strong></td>";
			print "<td class='td1'><strong>Borç</strong></td>";
			print "<td class='td1'><strong>Alacak</strong></td>";
			print "</tr>";
			print "</thead>";
			print "<tbody>";
			$ti = 0;
			if($RA["COATEXT"]["RowCount"] > 0)
			{ 
				print "<tr><td colspan='5' class='td1'>Araçlar</td></tr>";
				$maintotalin = 0;
				$maintotalout = 0;
				$maintotal = 0;
				$ROW = $RA["COAROW"];
				foreach($ROW as $key => $value)
				{
					$i = 1;
					$subtotalin = 0;
					$subtotalout = 0;
					$subtotal = 0;
					while($i <= $value["_count"])
					{
						if($xdetail == 2)
						{
							if(($ti%2) == 0){ print "<tr class='td2'>"; $ti++; }
							else { print "<tr class='td5'>"; $ti++; }
							print "<td>".$value["Record"][$i]["Reference"]."</td>";
							print "<td>".$value["Record"][$i]["PName"]." ".$value["Record"][$i]["PSirname"]." (".$value["Record"][$i]["Sirname"].")</td>";
							print "<td>".$value["Record"][$i]["Description"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["In"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["Out"]."</td></tr>";
						}
						$subtotalin += $value["Record"][$i]["In"];
						$subtotalout += $value["Record"][$i]["Out"];
						$i++;
					}

					if($subtotalin > $subtotalout)
					{
						$subtotal = $subtotalin - $subtotalout;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Borç bakiye ".$subtotal."</td>";
						print "</tr>";
					}
					else if($subtotalin < $subtotalout)
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Alacak bakiye ".$subtotal."</td>";
						print "</tr>";
					}
					else
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Bakiye yok ".$subtotal."</td>";
						print "</tr>";
					}
					
					$maintotalin += $subtotalin;
					$maintotalout += $subtotalout;
					$maintotal += $subtotal;
				}
			}
			print "</tbody>";
			$subtotal = 0;
			if($maintotalin > $maintotalout)
			{
				$subtotal = $maintotalin - $maintotalout;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Araçlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Borç bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else if($maintotalin < $maintotalout)
			{
				$subtotal = $maintotalout - $maintotalin;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Araçlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Alacak bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else
			{
				$subtotal = 0;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Araçlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Bakiye yok ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			print "</table>";
			print "</fieldset>";
			print "</td></tr></table>";
		}
		
		if($xdetail > 0 && $RB["COATEXT"]["RowCount"] > 0)
		{
			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Organizasyon Hesap Detayları</strong></legend>";
			print "<table cellpadding='0' width='100%'>";
			print "<thead>";
			print "<tr>";
			print "<td class='td1'><strong>Referans No</strong></td>";
			print "<td class='td1'><strong>İsim Soyisim</strong></td>";
			print "<td class='td1'><strong>Açıklama</strong></td>";
			print "<td class='td1'><strong>Borç</strong></td>";
			print "<td class='td1'><strong>Alacak</strong></td>";
			print "</tr>";
			print "</thead>";
			print "<tbody>";
			$ti = 0;
			if($RB["COATEXT"]["RowCount"] > 0)
			{ 
				print "<tr><td colspan='5' class='td1'>Organizasyonlar</td></tr>";
				$maintotalin = 0;
				$maintotalout = 0;
				$maintotal = 0;
				$ROW = $RB["COAROW"];
				foreach($ROW as $key => $value)
				{
					$i = 1;
					$subtotalin = 0;
					$subtotalout = 0;
					$subtotal = 0;
					while($i <= $value["_count"])
					{
						if($xdetail == 2)
						{
							if(($ti%2) == 0){ print "<tr class='td2'>"; $ti++; }
							else { print "<tr class='td5'>"; $ti++; }
							print "<td>".$value["Record"][$i]["Reference"]."</td>";
							print "<td>".$value["Record"][$i]["Sirname"]." (".$value["Record"][$i]["PName"]." ".$value["Record"][$i]["PSirname"].")</td>";
							print "<td>".$value["Record"][$i]["Description"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["In"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["Out"]."</td></tr>";
						}
						$subtotalin += $value["Record"][$i]["In"];
						$subtotalout += $value["Record"][$i]["Out"];
						$i++;
					}

					if($subtotalin > $subtotalout)
					{
						$subtotal = $subtotalin - $subtotalout;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Borç bakiye ".$subtotal."</td>";
						print "</tr>";
					}
					else if($subtotalin < $subtotalout)
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Alacak bakiye ".$subtotal."</td>";
						print "</tr>";
					}
					else
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Bakiye yok ".$subtotal."</td>";
						print "</tr>";
					}
					
					$maintotalin += $subtotalin;
					$maintotalout += $subtotalout;
					$maintotal += $subtotal;
				}
			}
			print "</tbody>";
			$subtotal = 0;
			if($maintotalin > $maintotalout)
			{
				$subtotal = $maintotalin - $maintotalout;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Organizasyonlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Borç bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else if($maintotalin < $maintotalout)
			{
				$subtotal = $maintotalout - $maintotalin;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Organizasyonlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Alacak bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else
			{
				$subtotal = 0;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Organizasyonlar Genel Toplam</td>";
				print "<td colspan='2' class='td1' align='right'>Bakiye yok ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			print "</table>";
			print "</fieldset>";
			print "</td></tr></table>";
		}

		if($xdetail > 0 && $RC["COATEXT"]["RowCount"] > 0)
		{
			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Yolcu Hesap Detayları</strong></legend>";
			print "<table cellpadding='0' width='100%'>";
			print "<thead>";
			print "<tr>";
			print "<td class='td1'><strong>Referans No</strong></td>";
			print "<td class='td1'><strong>İsim Soyisim</strong></td>";
			print "<td class='td1'><strong>Açıklama</strong></td>";
			print "<td class='td1'><strong>Borç</strong></td>";
			print "<td class='td1'><strong>Alacak</strong></td>";
			print "<td class='td1'><strong>Toplam</strong></td>";
			print "</tr>";
			print "</thead>";
			print "<tbody>";
			$ti = 0;
			if($RC["COATEXT"]["RowCount"] > 0)
			{ 
				print "<tr><td colspan='6' class='td1'>Yolcular</td></tr>";
				$maintotalin = 0;
				$maintotalout = 0;
				$maintotal = 0;
				$ROW = $RC["COAROW"];
				foreach($ROW as $key => $value)
				{
					$i = 1;
					$subtotalin = 0;
					$subtotalout = 0;
					$subtotal = 0; 
					while($i <= $value["_count"])
					{
						if($xdetail == 2)
						{
							if(($ti%2) == 0){ print "<tr class='td2'>"; $ti++; }
							else { print "<tr class='td5'>"; $ti++; }
							print "<td>".$value["Record"][$i]["Reference"]."</td>";
							print "<td>".$value["Record"][$i]["Name"]." ".$value["Record"][$i]["Sirname"]." (".$value["Record"][$i]["PName"]." ".$value["Record"][$i]["PSirname"].")</td>";
							print "<td>".$value["Record"][$i]["Description"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["In"]."</td>";
							print "<td align='right'>".$value["Record"][$i]["Out"]."</td></tr>";
						}
						$subtotalin += $value["Record"][$i]["In"];
						$subtotalout += $value["Record"][$i]["Out"];
						$i++;
					}

					if($subtotalin > $subtotalout)
					{
						$subtotal = $subtotalin - $subtotalout;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." ".$value["Record"][($i-1)]["Sirname"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Borç bakiye ".$subtotal."</td>";
						print "<td   class='td4' align='right'>".$subtotalin."</td>";
						print "</tr>";
					}
					else if($subtotalin < $subtotalout)
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." ".$value["Record"][($i-1)]["Sirname"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Alacak bakiye ".$subtotal."</td>";
						print "<td   class='td4' align='right'>".$subtotalin."</td>";
						print "</tr>";
					}
					else
					{
						$subtotal = $subtotalout - $subtotalin;
						print "<tr>";
						print "<td colspan='3'  class='td4'>".$value["Record"][($i-1)]["Name"]." ".$value["Record"][($i-1)]["Sirname"]." (".$value["Record"][($i-1)]["PName"]." ".$value["Record"][($i-1)]["PSirname"].")</td>";
						print "<td colspan='2'  class='td4' align='right'>Bakiye yok ".$subtotal."</td>";
						print "<td   class='td4' align='right'>".$subtotalin."</td>";
						print "</tr>";
					}
					
					$maintotalin += $subtotalin;
					$maintotalout += $subtotalout;
					$maintotal += $subtotal;
				}
			}
			print "</tbody>";
			$subtotal = 0;
			if($maintotalin > $maintotalout)
			{
				$subtotal = $maintotalin - $maintotalout;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Yolcular Genel Toplam</td>";
				print "<td colspan='3' class='td1' align='right'>Borç bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else if($maintotalin < $maintotalout)
			{
				$subtotal = $maintotalout - $maintotalin;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Yolcular Genel Toplam</td>";
				print "<td colspan='3' class='td1' align='right'>Alacak bakiye ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			else
			{
				$subtotal = 0;
				print "<tfoot>";
				print "<tr>";
				print "<td colspan='3' class='td1' align='right'>Yolcular Genel Toplam</td>";
				print "<td colspan='3' class='td1' align='right'>Bakiye yok ".$subtotal." </td>";
				print "</tr>";
				print "</tfoot>";
			}
			print "</table>";
			print "</fieldset>";
			print "</td></tr></table>";
		}
	}
	else echo "Bu sorgu listesi henüz yapım asamaşında.";

?>