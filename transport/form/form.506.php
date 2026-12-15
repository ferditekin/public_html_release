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
	$Mtbf_User = "Mtbf_User";
	$Mtbf_Tree = "Mtbf_Tree";
	$Transport_Organization = "Transport_Organization";
	$Transport_Vehicle = "Transport_Vehicle";
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";

	$FC = 61;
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



	if(isset($_POST["REPORTTOLIST2"]) || isset($_POST["Back"]) || isset($_POST["REPORTTOLIST"]) || isset($_POST["REPORTTOEXCEL"]))
	{ 
		
		$Shema = $_POST["Shema"];
		if(isset($_POST["QueryHeader"]))$QueryHeader = $_POST["QueryHeader"];
		$QueryHeader = 'Kar/Zarar Similasyonu';

		if(isset($DoAmount) && $DoAmount == 1){$DoAmount1 = " checked='checked' "; $DoAmount2 = "";}
		else{$DoAmount1 = ""; $DoAmount2 = " checked='checked' ";}
		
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
	}


	if($_SESSION["ORGID"] != 0 && !isset($_POST["REPORTTOLIST"]) && !isset($_POST["REPORTTOLIST2"]) && !isset($_POST["REPORTTOEXCEL"]))
	{ 
		if(isset($_POST["d11"]))$d11 = $_POST["d11"];
		else $d11 = "1";
		if(isset($_POST["d12"]))$d12 = $_POST["d12"];
		else $d12 = "3";
		if(isset($_POST["d21"]))$d21 = $_POST["d21"];
		else $d21 = "4";
		if(isset($_POST["d22"]))$d22 = $_POST["d22"];
		else $d22 = "7";
		if(isset($_POST["d31"]))$d31 = $_POST["d31"];
		else $d31 = "8";
		if(isset($_POST["d32"]))$d32 = $_POST["d32"];
		else $d32 = "15";
		if(isset($_POST["d41"]))$d41 = $_POST["d41"];
		else $d41 = "16";
		if(isset($_POST["d42"]))$d42 = $_POST["d42"];
		else $d42 = "31";
		if(isset($_POST["d51"]))$d51 = $_POST["d51"];
		else $d51 = "32";
		if(isset($_POST["d52"]))$d52 = $_POST["d52"];
		else $d52 = "63";
		if(isset($_POST["d61"]))$d61 = $_POST["d61"];
		else $d61 = "64";
		if(isset($_POST["d62"]))$d62 = $_POST["d62"];
		else $d62 = "127";
		if(isset($_POST["d71"]))$d71 = $_POST["d71"];
		else $d71 = "128";
		if(isset($_POST["d72"]))$d72 = $_POST["d72"];
		else $d72 = "1000";
		
		if(isset($_POST["d1text"]))$d1text = $_POST["d1text"];
		else $d1text = "Kısa Mesafe";
		if(isset($_POST["d2text"]))$d2text = $_POST["d2text"];
		else $d2text = "Yakın Mesafe";
		if(isset($_POST["d3text"]))$d3text = $_POST["d3text"];
		else $d3text = "Orta Mesafe";
		if(isset($_POST["d4text"]))$d4text = $_POST["d4text"];
		else $d4text = "Uzun Mesafe";
		if(isset($_POST["d5text"]))$d5text = $_POST["d5text"];
		else $d5text = "Uzak";
		if(isset($_POST["d6text"]))$d6text = $_POST["d6text"];
		else $d6text = "Çok Uzak";
		if(isset($_POST["d7text"]))$d7text = $_POST["d7text"];
		else $d7text = "En Uzak";
		
		echo '<table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td >';			
	
		print "<table cellpadding='0' cellpadding='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong> Kar/Zarar Similasyonu</strong></legend>";
		
		print '<form method="POST">';
		print "<table cellpadding='0' cellpadding='0' width='100%'>";
		
		print "<tr>";
		print "<td>Şema Seçimi</td>";
		print "<td>Başlangıç Km.</td>";
		print "<td>Bitiş Km.</td>";
		print "<td>Mesafe Başlıkları</td>";
		print "</tr>";

		print "<tr>";
		print "<td rowspan='7' valign='top'>";
		print '<select name="Shema[]" size="5" multiple="multiple">';
			if(isset($Shema[0]) && $Shema[0] == 0) print '<option value="0" selected="selected">Tümü</option>';
			else {print '<option value="0">Tümü</option>'; $Shema[0] = $ShemaList[0]["_count"]; } 
			$i = 0;

			echo ' <br />burası <br />'; print_r($Shema); //exit();
			if(isset($Shema))$ShemaTemp = array_count_values ($Shema);
			else $ShemaTemp = '';



			while($i < $ShemaList[0]["_count"])
			{
				if($ShemaList[$i]["Number"] != "" && $ShemaList[$i]["Number"] != 0)$treenumber = " ( ".$ShemaList[$i]["Number"]." )";
				else $treenumber = "";
				
				if(array_key_exists($ShemaList[$i]["Tree"],  $ShemaTemp))
				{
					if(strlen($ShemaList[$i]["Name"]) < 20)$temp = $ShemaList[$i]["Name"];
					else $temp = utf8_substr($ShemaList[$i]["Name"],0,20)."...";
					print '<option value="'.$ShemaList[$i]["Tree"].'" selected="selected">'.$temp.$treenumber.'</option>'; 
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
		print "<td><input type='text' name='d11' size='4' value='".$d11."'> Km.</td>";
		print "<td><input type='text' name='d12' size='4' value='".$d12."'> Km.</td>";
		print "<td><input type='text' name='d1text' size='10' value='".$d1text."'></td>";
		print "</tr>";

		print "<tr>";
		print "<td><input type='text' name='d21' size='4' value='".$d21."'> Km.</td>";
		print "<td><input type='text' name='d22' size='4' value='".$d22."'> Km.</td>";
		print "<td><input type='text' name='d2text' size='10' value='".$d2text."'></td>";
		print "</tr>";

		print "<tr>";
		print "<td><input type='text' name='d31' size='4' value='".$d31."'> Km.</td>";
		print "<td><input type='text' name='d32' size='4' value='".$d32."'> Km.</td>";
		print "<td><input type='text' name='d3text' size='10' value='".$d3text."'></td>";
		print "</tr>";		

		print "<tr>";
		print "<td><input type='text' name='d41' size='4' value='".$d41."'> Km.</td>";
		print "<td><input type='text' name='d42' size='4' value='".$d42."'> Km.</td>";
		print "<td><input type='text' name='d4text' size='10' value='".$d4text."'></td>";
		print "</tr>";
		
		print "<tr>";
		print "<td><input type='text' name='d51' size='4' value='".$d51."'> Km.</td>";
		print "<td><input type='text' name='d52' size='4' value='".$d52."'> Km.</td>";
		print "<td><input type='text' name='d5text' size='10' value='".$d5text."'></td>";
		print "</tr>";
		
		print "<tr>";
		print "<td><input type='text' name='d61' size='4' value='".$d61."'> Km.</td>";
		print "<td><input type='text' name='d62' size='4' value='".$d62."'> Km.</td>";
		print "<td><input type='text' name='d6text' size='10' value='".$d6text."'></td>";
		print "</tr>";
		
		print "<tr>";
		print "<td><input type='text' name='d71' size='4' value='".$d71."'> Km.</td>";
		print "<td><input type='text' name='d72' size='4' value='".$d72."'> Km.</td>";
		print "<td><input type='text' name='d7text' size='10' value='".$d7text."'></td>";
		print "</tr>";

		print '<tr>';
		print '<td colspan="4" align="center"><br/><input type="submit" name="REPORTTOLIST" value="Sonraki aşamaya geç >>"></td>';
		print "</tr></table>";
		print '</form>';
		
		print "</fieldset>";
		print "</td></tr></table>";
		
		echo '</td>
		  </tr>
		</table>';
	}



	if(isset($_POST["REPORTTOLIST"]))
	{
		if(isset($_POST["m1"]))$m1 = $_POST["m1"];
		else $m1 = "0";
		if(isset($_POST["m2"]))$m2 = $_POST["m2"];
		else $m2 = "0";
		if(isset($_POST["m3"]))$m3 = $_POST["m3"];
		else $m3 = "0";
		if(isset($_POST["m4"]))$m4 = $_POST["m4"];
		else $m4 = "0";
		if(isset($_POST["m5"]))$m5 = $_POST["m5"];
		else $m5 = "0";
		if(isset($_POST["m6"]))$m6 = $_POST["m6"];
		else $m6 = "0";
		if(isset($_POST["m7"]))$m7 = $_POST["m7"];
		else $m7 = "0";
		
		$query = "select * from Mtbf_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);

		//ORGANIZASYON SORGUSU BEGIN
		if(isset($_POST["QueryHeader"]) && $_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Kar/Zarar Similasyonu";
		
		print '<form method="POST">';
		print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong> ".$QueryHeader."</strong></legend>";

		$totalcount = 0;
		$htmltext = "";

		foreach ($Shema as $key1 => $value1)
		{
			if($key1 == $value1)
			{
				;
			}
			else
			{
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value1."' OR Tree='".(-1*$value1)."') AND `Lock` >= 0)";
				$ResultListCount = FetchDb($query);
				if($ResultListCount["count(*)"] != "")$totalcount += $ResultListCount["count(*)"];
				else $totalcount += 0;
			}
		}

		$htmltext .= '<tr><td colspan="5" class="td1">TOPLAM: '.$totalcount.' Kişi, %100</td></tr>';
		
		$ResultCount = 0;
		foreach ($Shema as $key => $value)
		{
			if($key == $value)
			{
				;
			}
			else
			{
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."') group by PStatus";
				$ResultList1 = FetchDb2($query);

				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."') group by PStatus";
				$ResultList2 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."') group by PStatus";
				$ResultList3 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."') group by PStatus";
				$ResultList4 = FetchDb2($query);

				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."') group by PStatus";
				$ResultList5 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."') group by PStatus";
				$ResultList6 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d71"]."' AND GDistance <= '".$_POST["d72"]."') group by PStatus";
				$ResultList7 = FetchDb2($query);
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."')";
				$ResultListCount = FetchDb($query);
				$m1count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m1count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M1: '.$_POST["d1text"].' '.$_POST["d11"].'Km - '.$_POST["d12"].'Km], '.$m1count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m1" size="4" value="'.$m1.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList1[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList1[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;
					
					$htmltext .= '<td class="td5">'.$ResultList1[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count1'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in1".$i]))$temp1 = $_POST["in1".$i];
					else $temp1 = "100";
					if(isset($_POST["out1".$i]))$temp2 = $_POST["out1".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in1'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out1'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."')";
				$ResultListCount = FetchDb($query);
				$m2count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m2count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M2: '.$_POST["d2text"].' '.$_POST["d21"].'Km - '.$_POST["d22"].'Km], '.$m2count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m2" size="4" value="'.$m2.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList2[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList2[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList2[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count2'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in2".$i]))$temp1 = $_POST["in2".$i];
					else $temp1 = "100";
					if(isset($_POST["out2".$i]))$temp2 = $_POST["out2".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi:<input type="text" name="in2'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out2'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."')";
				$ResultListCount = FetchDb($query);
				$m3count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m3count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M3: '.$_POST["d3text"].' '.$_POST["d31"].'Km - '.$_POST["d32"].'Km], '.$m3count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m3" size="4" value="'.$m3.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList3[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList3[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList3[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count3'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in3".$i]))$temp1 = $_POST["in3".$i];
					else $temp1 = "100";
					if(isset($_POST["out3".$i]))$temp2 = $_POST["out3".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in3'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out3'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."')";
				$ResultListCount = FetchDb($query);
				$m4count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m4count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M4: '.$_POST["d4text"].' '.$_POST["d41"].'Km - '.$_POST["d42"].'Km], '.$m4count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m4" size="4" value="'.$m4.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList4[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList4[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList4[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count4'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in4".$i]))$temp1 = $_POST["in4".$i];
					else $temp1 = "100";
					if(isset($_POST["out4".$i]))$temp2 = $_POST["out4".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in4'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out4'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."')";
				$ResultListCount = FetchDb($query);
				$m5count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m5count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M5: '.$_POST["d5text"].' '.$_POST["d51"].'Km - '.$_POST["d52"].'Km], '.$m4count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m5" size="4" value="'.$m5.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList5[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList5[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList5[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count5'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in5".$i]))$temp1 = $_POST["in5".$i];
					else $temp1 = "100";
					if(isset($_POST["out5".$i]))$temp2 = $_POST["out5".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in5'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out5'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."')";
				$ResultListCount = FetchDb($query);
				$m6count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m6count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M6: '.$_POST["d6text"].' '.$_POST["d61"].'Km - '.$_POST["d62"].'Km], '.$m4count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m6" size="4" value="'.$m6.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList6[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList6[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList6[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count6'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in6".$i]))$temp1 = $_POST["in6".$i];
					else $temp1 = "100";
					if(isset($_POST["out6".$i]))$temp2 = $_POST["out6".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in6'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out6'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d71"]."' AND GDistance <= '".$_POST["d72"]."')";
				$ResultListCount = FetchDb($query);
				$m7count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m7count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M7: '.$_POST["d7text"].' '.$_POST["d71"].'Km - '.$_POST["d72"].'Km], '.$m4count.' Kişi, %'.$mc.', <strong>Mesafe Ücreti: <input type="text" name="m7" size="4" value="'.$m7.'"> '.$_LANG["MoneyUnit"].' (İndirimsiz)</strong></td></tr>';
				while($i < $ResultList7[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList7[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$htmltext .= '<td class="td5">'.$ResultList7[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count7'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					if(isset($_POST["in7".$i]))$temp1 = $_POST["in7".$i];
					else $temp1 = "100";
					if(isset($_POST["out7".$i]))$temp2 = $_POST["out7".$i];
					else $temp2 = "0";
					$htmltext .= '<td class="td5">Ücret Yüzdesi: <input type="text" name="in7'.$i.'" size="4" value="'.$temp1.'"> %</td>';
					$htmltext .= '<td class="td5">Ücret İndirimi: <input type="text" name="out7'.$i.'" size="4" value="'.$temp2.'"> '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
				}
			}
		}
		
		$htmltext = "<table cellpadding='0' cellspacing='1' width='100%'>".$htmltext;
		//ORGANIZASYON SORGUSU END
		print $htmltext;
		print '<tr><td align="center" colspan="5" class="td1">';

		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}

		print '<input type="hidden" name="d11" size="4" value="'.$_POST["d11"].'"><input type="hidden" name="d12" size="4" value="'.$_POST["d12"].'"><input type="hidden" name="d1text" size="8" value="'.$_POST["d1text"].'">';
		print '<input type="hidden" name="d21" size="4" value="'.$_POST["d21"].'"><input type="hidden" name="d22" size="4" value="'.$_POST["d22"].'"><input type="hidden" name="d2text" size="8" value="'.$_POST["d2text"].'">';
		print '<input type="hidden" name="d31" size="4" value="'.$_POST["d31"].'"><input type="hidden" name="d32" size="4" value="'.$_POST["d32"].'"><input type="hidden" name="d3text" size="8" value="'.$_POST["d3text"].'">';
		print '<input type="hidden" name="d41" size="4" value="'.$_POST["d41"].'"><input type="hidden" name="d42" size="4" value="'.$_POST["d42"].'"><input type="hidden" name="d4text" size="8" value="'.$_POST["d4text"].'">';
		print '<input type="hidden" name="d51" size="4" value="'.$_POST["d51"].'"><input type="hidden" name="d52" size="4" value="'.$_POST["d52"].'"><input type="hidden" name="d5text" size="8" value="'.$_POST["d5text"].'">';
		print '<input type="hidden" name="d61" size="4" value="'.$_POST["d61"].'"><input type="hidden" name="d62" size="4" value="'.$_POST["d62"].'"><input type="hidden" name="d6text" size="8" value="'.$_POST["d6text"].'">';
		print '<input type="hidden" name="d71" size="4" value="'.$_POST["d71"].'"><input type="hidden" name="d72" size="4" value="'.$_POST["d72"].'"><input type="hidden" name="d7text" size="8" value="'.$_POST["d7text"].'">';
		print '<input type="submit" name="REPORTTOLIST2" value="İşlemi gerçekleştir >>">';
		print '</td></tr>';
		print '</table>';
		print "</form>";
		
		print "<table width='100%'>";
		print '<tr>';
		print '<td align="center" colspan="5" class="td1">';
		print '<form method="POST">';

		$temp = $_POST["Shema"];
		foreach ( $temp as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="hidden" name="d11" value="'.$_POST["d11"].'"><input type="hidden" name="d12" value="'.$_POST["d12"].'"><input type="hidden" name="d1text" value="'.$_POST["d1text"].'">';
		print '<input type="hidden" name="d21" value="'.$_POST["d21"].'"><input type="hidden" name="d22" value="'.$_POST["d22"].'"><input type="hidden" name="d2text" value="'.$_POST["d2text"].'">';
		print '<input type="hidden" name="d31" value="'.$_POST["d31"].'"><input type="hidden" name="d32" value="'.$_POST["d32"].'"><input type="hidden" name="d3text" value="'.$_POST["d3text"].'">';
		print '<input type="hidden" name="d41" value="'.$_POST["d41"].'"><input type="hidden" name="d42" value="'.$_POST["d42"].'"><input type="hidden" name="d4text" value="'.$_POST["d4text"].'">';
		print '<input type="hidden" name="d51" value="'.$_POST["d51"].'"><input type="hidden" name="d52" value="'.$_POST["d52"].'"><input type="hidden" name="d5text" value="'.$_POST["d5text"].'">';
		print '<input type="hidden" name="d61" value="'.$_POST["d61"].'"><input type="hidden" name="d62" value="'.$_POST["d62"].'"><input type="hidden" name="d6text" value="'.$_POST["d6text"].'">';
		print '<input type="hidden" name="d71" value="'.$_POST["d71"].'"><input type="hidden" name="d72" value="'.$_POST["d72"].'"><input type="hidden" name="d7text" value="'.$_POST["d7text"].'">';
		print '<input type="submit" name="Back" value="<< Geri">';
		print '</form>';
		print '</td></tr>';
		print "</table>";
		
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if(isset($_POST["REPORTTOLIST2"]))
	{
		$query = "select * from Mtbf_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);

		//ORGANIZASYON SORGUSU BEGIN
		if(isset($_POST["QueryHeader"]) && $_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Kar/Zarar Similasyonu";
		
		print '<form method="POST">';
		print "<table cellpadding='0' width='100%' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong> ".$QueryHeader."</strong></legend>";

		$totalcount = 0;
		$htmltext = "";
		$TOTALAMOUNT = 0;

		foreach ($Shema as $key1 => $value1)
		{
			if($key1 == $value1)
			{
				;
			}
			else
			{
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value1."' OR Tree='".(-1*$value1)."') AND `Lock` >= 0)";
				$ResultListCount = FetchDb($query);
				if($ResultListCount["count(*)"] != "")$totalcount += $ResultListCount["count(*)"];
				else $totalcount += 0;
			}
		}

		$ResultCount = 0;
		foreach ($Shema as $key => $value)
		{
			if($key == $value)
			{
				;
			}
			else
			{
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."') group by PStatus";
				$ResultList1 = FetchDb2($query);

				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."') group by PStatus";
				$ResultList2 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."') group by PStatus";
				$ResultList3 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."') group by PStatus";
				$ResultList4 = FetchDb2($query);

				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."') group by PStatus";
				$ResultList5 = FetchDb2($query);

				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."') group by PStatus";
				$ResultList6 = FetchDb2($query);
				
				$query = "SELECT PStatus 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d71"]."' AND GDistance <= '".$_POST["d72"]."') group by PStatus";
				$ResultList7 = FetchDb2($query);
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."')";
				$ResultListCount = FetchDb($query);
				$m1count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m1count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M1: '.$_POST["d1text"].' '.$_POST["d11"].'Km - '.$_POST["d12"].'Km], '.$m1count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList1[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList1[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d11"]."' AND GDistance <= '".$_POST["d12"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;
					
					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m1"])*($_POST["in1".$i]/100)-($ResultStatus["count(*)"]*$_POST["out1".$i]);
					$htmltext .= '<td class="td5">'.$ResultList1[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi</td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m1"])*($_POST["in1".$i]/100)-$_POST["out1".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					$i++;
					$j++;
					$TOTALAMOUNT += $TEMPTOTAL;
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."')";
				$ResultListCount = FetchDb($query);
				$m2count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m2count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M2: '.$_POST["d2text"].' '.$_POST["d21"].'Km - '.$_POST["d22"].'Km], '.$m2count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList2[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList2[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d21"]."' AND GDistance <= '".$_POST["d22"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m2"])*($_POST["in2".$i]/100)-($ResultStatus["count(*)"]*$_POST["out2".$i]);
					$htmltext .= '<td class="td5">'.$ResultList2[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count2'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m2"])*($_POST["in2".$i]/100)-$_POST["out2".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."')";
				$ResultListCount = FetchDb($query);
				$m3count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m3count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M3: '.$_POST["d3text"].' '.$_POST["d31"].'Km - '.$_POST["d32"].'Km], '.$m3count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList3[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList3[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d31"]."' AND GDistance <= '".$_POST["d32"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m3"])*($_POST["in3".$i]/100)-($ResultStatus["count(*)"]*$_POST["out3".$i]);
					$htmltext .= '<td class="td5">'.$ResultList3[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi</td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m3"])*($_POST["in3".$i]/100)-$_POST["out3".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
					
				}

				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."')";
				$ResultListCount = FetchDb($query);
				$m4count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m4count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M4: '.$_POST["d4text"].' '.$_POST["d41"].'Km - '.$_POST["d42"].'Km], '.$m4count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList4[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList4[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d41"]."' AND GDistance <= '".$_POST["d42"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m4"])*($_POST["in4".$i]/100)-($ResultStatus["count(*)"]*$_POST["out4".$i]);
					$htmltext .= '<td class="td5">'.$ResultList4[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count4'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m4"])*($_POST["in4".$i]/100)-$_POST["out4".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."')";
				$ResultListCount = FetchDb($query);
				$m5count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m5count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M5: '.$_POST["d5text"].' '.$_POST["d51"].'Km - '.$_POST["d52"].'Km], '.$m4count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList5[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList5[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d51"]."' AND GDistance <= '".$_POST["d52"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m5"])*($_POST["in5".$i]/100)-($ResultStatus["count(*)"]*$_POST["out5".$i]);
					$htmltext .= '<td class="td5">'.$ResultList5[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count5'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m5"])*($_POST["in5".$i]/100)-$_POST["out5".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."')";
				$ResultListCount = FetchDb($query);
				$m6count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m6count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M6: '.$_POST["d6text"].' '.$_POST["d61"].'Km - '.$_POST["d62"].'Km], '.$m4count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList6[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList6[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d61"]."' AND GDistance <= '".$_POST["d62"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m6"])*($_POST["in6".$i]/100)-($ResultStatus["count(*)"]*$_POST["out6".$i]);
					$htmltext .= '<td class="td5">'.$ResultList6[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count6'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m6"])*($_POST["in6".$i]/100)-$_POST["out6".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
				}
				
				$query = "SELECT count(*) 
						FROM ".$Transport_Passenger." 
						WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND `Lock` >= 0 AND GDistance >= '".$_POST["d71"]."' AND GDistance <= '".$_POST["d72"]."')";
				$ResultListCount = FetchDb($query);
				$m7count = $ResultListCount["count(*)"];
				if($totalcount != 0)$mc = ($m7count/$totalcount)*100;
				else $mc = 0;

				$i = 0;
				$htmltext .= '<tr><td colspan="5" class="td2">[M7: '.$_POST["d7text"].' '.$_POST["d71"].'Km - '.$_POST["d72"].'Km], '.$m4count.' Kişi, %'.$mc.'</td></tr>';
				while($i < $ResultList7[0]["_count"])
				{
					$ResultCount++;
					
					$query = "SELECT count(*) 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND PStatus = '".$ResultList6[$i]["PStatus"]."' AND `Lock` >= 0 AND GDistance >= '".$_POST["d71"]."' AND GDistance <= '".$_POST["d72"]."')";
					$ResultStatus = FetchDb($query);

					if($totalcount > 0)$ct = ($ResultStatus["count(*)"]/$totalcount);
					else $ct = 0;

					$TEMPTOTAL = ($ResultStatus["count(*)"]*$_POST["m7"])*($_POST["in7".$i]/100)-($ResultStatus["count(*)"]*$_POST["out7".$i]);
					$htmltext .= '<td class="td5">'.$ResultList6[$i]["PStatus"].'</td>';
					$htmltext .= '<td class="td5">'.$ResultStatus["count(*)"].' Kişi<input type="hidden" name="count7'.$i.'" size="4"></td>';
					$htmltext .= '<td class="td5">% '.$ct.'</td>';
					$htmltext .= '<td class="td5">'.(($_POST["m7"])*($_POST["in7".$i]/100)-$_POST["out7".$i]).' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '<td class="td5">'.$TEMPTOTAL.' '.$_LANG["MoneyUnit"].'</td>';
					$htmltext .= '</tr>';
					
					$TOTALAMOUNT += $TEMPTOTAL;
					
					$i++;
					$j++;
				}
				
			}
		}
		
		$htmltext = '<table width="100%" cellpadding="0" cellspacing="1"><td colspan="5" class="td1">TOPLAM: '.$totalcount.' Kişi</td></tr>'.$htmltext;
		//ORGANIZASYON SORGUSU END
		print $htmltext;
		print '<tr><td align="center" colspan="5" class="td1">Toplam Kar '.$TOTALAMOUNT." ".$_LANG["MoneyUnit"];

		print '</td></tr>';
		print "</table width='100%' cellpadding='0' cellspacing='0'>";
		print "</form>";
		
		print "<table width='100%' cellpadding='0' cellspacing='1'>";
		print '<tr>';
		print '<td align="center" colspan="5" class="td1">';
		/*
		print '<form  method="post">';
		foreach ( $_POST["Shema"] as $postitem )
		{
			echo '<input type="hidden" name="Shema[]" value="' . $postitem .'">';
		}
		print '<input type="hidden" name="m1" value="'.$_POST["m1"].'">';
		print '<input type="hidden" name="m2" value="'.$_POST["m2"].'">';
		print '<input type="hidden" name="m3" value="'.$_POST["m3"].'">';
		print '<input type="hidden" name="m4" value="'.$_POST["m4"].'">';
		print '<input type="hidden" name="m5" value="'.$_POST["m5"].'">';
		print '<input type="hidden" name="m6" value="'.$_POST["m6"].'">';
		print '<input type="hidden" name="m7" value="'.$_POST["m7"].'">';
		print '<input type="hidden" name="d11" value="'.$_POST["d11"].'"><input type="hidden" name="d12" value="'.$_POST["d12"].'"><input type="hidden" name="d1text" value="'.$_POST["d1text"].'">';
		print '<input type="hidden" name="d21" value="'.$_POST["d21"].'"><input type="hidden" name="d22" value="'.$_POST["d22"].'"><input type="hidden" name="d2text" value="'.$_POST["d2text"].'">';
		print '<input type="hidden" name="d31" value="'.$_POST["d31"].'"><input type="hidden" name="d32" value="'.$_POST["d32"].'"><input type="hidden" name="d3text" value="'.$_POST["d3text"].'">';
		print '<input type="hidden" name="d41" value="'.$_POST["d41"].'"><input type="hidden" name="d42" value="'.$_POST["d42"].'"><input type="hidden" name="d4text" value="'.$_POST["d4text"].'">';
		print '<input type="hidden" name="d51" value="'.$_POST["d51"].'"><input type="hidden" name="d52" value="'.$_POST["d52"].'"><input type="hidden" name="d5text" value="'.$_POST["d5text"].'">';
		print '<input type="hidden" name="d61" value="'.$_POST["d61"].'"><input type="hidden" name="d62" value="'.$_POST["d62"].'"><input type="hidden" name="d6text" value="'.$_POST["d6text"].'">';
		print '<input type="hidden" name="d71" value="'.$_POST["d71"].'"><input type="hidden" name="d72" value="'.$_POST["d72"].'"><input type="hidden" name="d7text" value="'.$_POST["d7text"].'">';

		$temp = $_POST;
		foreach($temp as $key => $value)
		{
			if(eregi("in", $key)) print '<input type="hidden" name="'.$key.'" value="'.$value.'">';
			else if(eregi("out", $key)) print '<input type="hidden" name="'.$key.'" value="'.$value.'">';
		}
		
		print '<input type="submit" name="REPORTTOLIST" value="<< Geri">';
		print '</form>';
		*/

		// HTML attribute değerlerini güvenli hale getiren yardımcı fonksiyon
		$esc = fn($val) => htmlspecialchars((string)($val ?? ''), ENT_QUOTES, 'UTF-8');

		echo '<form method="post">';

		// 1. Shema[] dizisini güvenli şekilde aktar
		if (!empty($_POST['Shema']) && is_array($_POST['Shema'])) {
			foreach ($_POST['Shema'] as $postitem) {
				echo '<input type="hidden" name="Shema[]" value="' . $esc($postitem) . '">';
			}
		}

		// 2. m1 - m7 ve d11, d12, d1text - d71, d72, d7text alanlarını döngüyle oluştur
		for ($i = 1; $i <= 7; $i++) {
			echo '<input type="hidden" name="m' . $i . '" value="' . $esc($_POST["m{$i}"] ?? '') . '">';
			echo '<input type="hidden" name="d' . $i . '1" value="' . $esc($_POST["d{$i}1"] ?? '') . '">';
			echo '<input type="hidden" name="d' . $i . '2" value="' . $esc($_POST["d{$i}2"] ?? '') . '">';
			echo '<input type="hidden" name="d' . $i . 'text" value="' . $esc($_POST["d{$i}text"] ?? '') . '">';
		}

		// 3. Anahtar isminde "in" veya "out" geçen diğer POST verilerini aktar (eregi yerine stripos)
		foreach ($_POST as $key => $value) {
			// Dizi olan değerlerin (örn. Shema) string'e çevrilip hata vermesini önle
			if (is_array($value)) {
				continue;
			}

			if (stripos((string)$key, 'in') !== false || stripos((string)$key, 'out') !== false) {
				echo '<input type="hidden" name="' . $esc($key) . '" value="' . $esc($value) . '">';
			}
		}

		echo '<input type="submit" name="REPORTTOLIST" value="&lt;&lt; Geri">';
		echo '</form>';

		print '</td></tr>';
		print "</table>";
		
		print "</fieldset>";
		print "</td></tr></table>";
	}
?>
<?php
}
?>