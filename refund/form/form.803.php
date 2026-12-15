<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	global $template, $HOSTNAME, $CMOUNT;
	
	$Refund_User = "Refund_User";
	$Refund_INV = "Refund_INV";
	$BeginDate = date("d.m.Y");
	$EndDate = date("d.m.Y");
	//$FC = 42;

	if
	(
		(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != 0) && 
		($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
	)
	{
		$query = "select UID, UCOMPANY, UNAME, ORGID from ".$Refund_User." where ".UserLevelQuery()." order by UCOMPANY, UNAME";
		$ShemaList = FetchDb2($query);
	}
	else if
	(
		(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != 0) && 
		($_SESSION["ORGID"] != $_SESSION["USRID"])
	)
	{
		$query = "select UID, UCOMPANY, UNAME, ORGID from ".$Refund_User." where ".UserLevelQuery()." order by UCOMPANY, UNAME";
		$ShemaList = FetchDb2($query);
	}

	if(isset($_POST["PRINTREPORT"]) || isset($_POST["PRINTEROUT"]) || isset($_POST["EXCELREPORT"]))
	{
		$Shema = $_POST["Shema"];
		$Shema2;

		if(isset($_POST["Field"]))$Field = $_POST["Field"];

		$QueryHeader = $_POST["QueryHeader"];

		if(isset($DoAmount) && $DoAmount == 1)
		{
			$DoAmount1 = " checked='checked' "; $DoAmount2 = "";
		}
		else
		{
			$DoAmount1 = ""; $DoAmount2 = " checked='checked' ";
		}

		if($Shema[0] == '' && $_SESSION["ORGID"] != 0 && 
		($_SESSION["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "All+Management"))
		{
			unset($Shema);
		}
		else if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && 
		($_SESSION["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "All+Management"))
		{ 
			$s=0; $s2 = 0;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["UID"];
				$s++; $s2++;
			}
		}
		else if($Shema[0] != 0 && $_SESSION["ORGID"] != 0 && 
		($_SESSION["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "All+Management"))
		{ 
			$s=0; $s2 = 0;
			while(isset($Shema[$s]) )
			{
				if(isset($Shema[$s]));
				$s++; $s2++;
			}
		}
		else if($Shema[0] === 0 && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{ 
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["UID"];
				$s++; $s2++;
			}
		}
		else if($Shema[0] == '' && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{ 
			unset($Shema);
		}
	}
	else
	{
		if(isset($_GET["SAVEDQUERY"]))
		{
			$query = "select * from Refund_SavedData where (ID='".$_GET["SAVEDQUERY"]."' AND ORGID='".$_SESSION["ORGID"]."' AND USERID='".$_SESSION["USRID"]."')";
			$SavedResult = FetchDb($query);
			$Data = $SavedResult->Data;
			$QueryHeader = $SavedResult->Name;
			
			if($Data != "")
			{
				$us = unserialize($Data);
				
				if(isset($us["Shema"]) && $us["Shema"] != '')$Shema = $us["Shema"];
				else $Shema = '';
				
				if(isset($us["Field"]) && $us["Field"] != '')$Field = $us["Field"];
				else $Field = '';
				
				$BeginDate = $us["BeginDate"];
				$EndDate = $us["EndDate"];

				$s=1; $FC = 0;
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
				$BeginDate = date("d.m.Y");
				$EndDate = date("d.m.Y");
				$Shema[0] = 0;
				$Field[0] = 0;
				$QueryHeader = "Fatura Durum Özeti";
			}
		}
		else
		{
			$BeginDate = date("d.m.Y");
			$EndDate = date("d.m.Y");
			$Shema[0] = 0;
			$Field[0] = 0;
			$QueryHeader = "Fatura Durum Özeti";
		}
	}
	 
	if
	(
		(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != 0) && 
		(!isset($_POST["PRINTREPORT"]) && !isset($_POST["PRINTEROUT"]) && !isset($_POST["EXCELREPORT"]))
	)
	{

		
		echo '<table style="margin: 0 auto; border: 0px;" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td >';			
	
		print "<table  width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Fatura Durum Özeti' /> Fatura Durum Özeti</strong></legend>";
		
		print '<form method="post" action="" name="fatura_durum_1" id="fatura_durum_1">';
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr>";
		print "<td>";
		print 'Şema Seçimi:<br /><select name="Shema[]" size="5" multiple="multiple">';
		if($Shema[0] == 0) print '<option value="0" selected="selected">Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 0;
		$ShemaTemp = array_count_values ($Shema);
		while($i < $ShemaList[0]["_count"])
		{
			if($ShemaList[$i]["UID"] != "" && $ShemaList[$i]["UID"] != 0)$treenumber = " ( ".utf8_substr($ShemaList[$i]["UCOMPANY"], 0, 40 )." )";
			else $treenumber = "";
			
			if(array_key_exists($ShemaList[$i]["UID"],  $ShemaTemp))
			{
				if(strlen($ShemaList[$i]["UNAME"]) < 20)$temp = $ShemaList[$i]["UNAME"];
				else $temp = utf8_substr($ShemaList[$i]["UNAME"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["UID"].'" selected>'.$temp.$treenumber.'</option>'; 
			}
			else 
			{
				if(strlen($ShemaList[$i]["UNAME"]) < 20)$temp = $ShemaList[$i]["UNAME"];
				else $temp = utf8_substr($ShemaList[$i]["UNAME"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["UID"].'">'.$temp.$treenumber.'</option>';
			}
			$i++;
		}
		print '</select>';
		print "</td>";
		
		print '<td align="right">';
		if(isset($_POST["BeginDate"]))$BeginDate = $_POST["BeginDate"];
		if(isset($_POST["EndDate"]))$EndDate = $_POST["EndDate"];
		print 'Başlangıç Tarihi: <input type="text" name="BeginDate" value="'.$BeginDate.'" /><br />';
		print 'Bitiş Tarihi: <input type="text" name="EndDate" value="'.$EndDate.'" />';
		print '</td>'; 
		
		print '<td></td>';
		print '<td></td>';
		
		print '</tr><tr>';
		print '<td colspan="4" align="right">';
		
		print "<br />Rapor Başlığı: <input type='text' name='QueryHeader' size='50' value='".$QueryHeader."'/><br /><br />";
		print "Kaydet  (Sorguyu rapor başlığı ile kaydet) <input type='checkbox' name='QuerySave' value='1'/><br /><br />";
		
		print '</td>';
		print '</tr><tr>';
		
		print '<td colspan="4" align="center">
		<input type="submit" name="PRINTREPORT" value="Ekrana Listele" />
		<input type="submit" name="PRINTEROUT" value="Kurumsal Çıktı" />
		<input type="submit" name="EXCELREPORT" value="Excel (XML) Dosyası " /></td>';
		print "</tr></table>";
		print '</form>';
		
		print "</fieldset>";
		print "</td></tr></table>";
		
		echo '</td>
		  </tr>
		</table>';
	}

	if(isset($_POST["PRINTREPORT"]) || isset($_POST["PRINTEROUT"]))
	{
		$query = "select UID, UCOMPANY from Refund_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		for($ui = 0; $ui < $ResultUsers[0]["_count"]; $ui++)
		{
			$UserList[$ResultUsers[$ui]["UID"]] = $ResultUsers[$ui]["UCOMPANY"];
		}
		
		$ResultUser[0]["Name"] = "";

		if(isset($_POST["QuerySave"]))
		{
			if(($_POST["QuerySave"] == 1) AND $_POST["QueryHeader"] != "")
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				$name = $_POST["QueryHeader"];
				$serialize = serialize($_POST);
				$query = "insert into Refund_SavedData (ORGID, USERID, Tree, Node, Date, Time, Type, Name, Data) 
				values ('".$_SESSION["ORGID"]."','".$_SESSION["USRID"]."','".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]."','".$URLPE["PageId"]."','".$date."','".$time."','Report','".$name."','".$serialize."')";
				QueryDb($query);
			}
		}

		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"]." [".$_POST["BeginDate"]."] - [".$_POST["EndDate"]."] ";
		else $QueryHeader = "Fatura Durum Özet [".$_POST["BeginDate"]."] - [".$_POST["EndDate"]."] ";
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='".$QueryHeader."' /> ".$QueryHeader."</strong></legend>";
		print "<table width='100%' cellpadding='0' cellspacing='1'><tr>";
		
		if(1)
		{
			$i = 1;
			print '
			<th class="td1"><strong>Bayi</strong></th>
			<th class="td1"><strong>Tarih</strong></th>
			<th class="td1"><strong>Dönemlik Adet</strong></th>
			<th class="td1"><strong>Aylık Adet</strong></th>
			<th class="td1"><strong>Beklemeli Adet</strong></th>
			<th class="td1"><strong>Hatalı Adet</strong></th>
			<th class="td1"><strong>İadeli Adet</strong></th>
			<th class="td1"><strong>Onaylanmış Adet</strong></th>
			<th class="td1"><strong>KDV Matrahı</strong></th>
			<th class="td1"><strong>KDV Tutarı</strong></th>
			<th class="td1"><strong>Genel Toplam</strong></th>
			<th class="td1"><strong>Sonraki Aylık Fatura Adedi</strong></th>
			<th class="td1"><strong>Sonraki Aylık Genel Toplam</strong></th>';
			$i++;
		}
		print '</tr>';
		$ResultCount = 0;
		$alttoplam[0] = 0; $alttoplam[2] = 0; $alttoplam[3] = 0; $alttoplam[4] = 0; 
		$alttoplam[5] = 0; $alttoplam[6] = 0; $alttoplam[7] = 0; $alttoplam[8] = 0; $alttoplam[9] = 0; 
		foreach ($Shema as $key => $value)
		{
			if($key == $value)
			{
				;
			}
			else
			{
				if(1)
				{
					$ResultList = NULL;
					$ResultList[0]["_count"] = 0;
					
					$datestarbeginx = $_POST["BeginDate"];
					$datestarendx = $_POST["EndDate"];
	
					$bdr_temp = explode(".",$datestarbeginx);
					$bdr[0] = intval(strval($bdr_temp[0]));
					$bdr[1] = ($bdr_temp[1]) + 0;
					$bdr[2] = ($bdr_temp[2]) + 0;
					
					$edr_temp = explode(".",$datestarendx);
					$edr[0] = intval(strval($edr_temp[0]));
					$edr[1] = ($edr_temp[1]) + 0;
					$edr[2] = ($edr_temp[2]) + 0;
					
					if($bdr[1] > 12)$bdr[1] = 12;
					if($bdr[1] < 1)$bdr[1] = 1;
					if($CMOUNT[($bdr[2]%4)][$bdr[1]] < $bdr[0])$bdr[0] = $CMOUNT[($bdr[2]%4)][$bdr[1]];

					if($edr[1] > 12)$edr[1] = 12;
					if($edr[1] < 1)$edr[1] = 1;
					if($CMOUNT[($edr[2]%4)][$edr[1]] < $edr[0])$bdr[0] = $CMOUNT[($edr[2]%4)][$edr[1]];
					
					$datestarbegin0 = $bdr[2]."-".$bdr[1]."-".$bdr[0];
					$datestarend0 = $edr[2]."-".$edr[1]."-".$edr[0];

					$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin0."' AND INVFaturaOnayTarihi <= '".$datestarend0."' ";
					$ResultToplamYil = FetchDb($sql);
					$ResultList[0][0] = $ResultToplamYil->LAST;
					
					$bdr_temp = explode(".",$datestarbeginx);
					$bdr[0] = ($bdr_temp[0]) + 0;
					$bdr[1] = ($bdr_temp[1]) + 0;
					$bdr[2] = ($bdr_temp[2]) + 0;
					
					$edr_temp = explode(".",$datestarendx);
					$edr[0] = ($edr_temp[0]) + 0;
					$edr[1] = ($edr_temp[1]) + 0;
					$edr[2] = ($edr_temp[2]) + 0;

					$ict = 0;

					$datestarbegincc = $bdr[2]."";
					if($bdr[1] < 10)$datestarbegincc .= "-".$bdr[1];
					else $datestarbegincc .= '-'.$bdr[1];
					if($bdr[0] < 10)$datestarbegincc .= '-'.$bdr[0];
					else $datestarbegincc .= '-'.$bdr[0];
					
					$datestarendcc = $edr[2]."";
					if($edr[1] < 10)$datestarendcc .= "-".$edr[1];
					else $datestarendcc .= '-'.$edr[1];
					if($edr[0] < 10)$datestarendcc .= "-".$edr[0];
					else $datestarendcc .= '-'.$edr[0];

					while($datestarendcc >= $datestarbegincc)
					{
						if($ict == 0)
						{
							$datestarbegin = $edr[2]."-".$edr[1]."-"."1";
							$datestarend = $edr[2]."-".$edr[1]."-".$edr[0];
						}
						else if(($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1]))
						{
							$datestarbegin = $bdr[2]."-".$bdr[1]."-".$bdr[0];
							$datestarend = $edr[2]."-".$edr[1]."-".$CMOUNT[($edr[2]%4)][$edr[1]];
						}
						else
						{
							$datestarbegin = $edr[2]."-".$edr[1]."-"."1";
							$datestarend = $edr[2]."-".$edr[1]."-".$CMOUNT[($edr[2]%4)][$edr[1]];
						}
						
						$tempdatebegin = ConvertMysqlTodmY($datestarbegin);
						if($tempdatebegin["d"]<10)$tempdatebegin["d"] = "".$tempdatebegin["d"];
						if($tempdatebegin["m"]<10)$tempdatebegin["m"] = "".$tempdatebegin["m"];

						$tempdateend = ConvertMysqlTodmY($datestarend);
						if($tempdateend["d"]<10)$tempdateend["d"] = "".$tempdateend["d"];
						if($tempdateend["m"]<10)$tempdateend["m"] = "".$tempdateend["m"];

						$ResultList[$ict]["Date"] = " [".$tempdatebegin["d"].".".$tempdatebegin["m"].".".$tempdatebegin["Y"]."] - [".$tempdateend["d"].".".$tempdateend["m"].".".$tempdateend["Y"]."] ";
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRLT4>='".$datestarbegin."' AND INVCTRL4<='".$datestarend."'  AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultIslemAyi = FetchDb($sql);
						$ResultList[$ict][1] = $ResultIslemAyi->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultBeklemeOnay = FetchDb($sql);
						$ResultList[$ict][2] = $ResultBeklemeOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultHataOnay = FetchDb($sql);
						$ResultList[$ict][3] = $ResultHataOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultIadeOnay = FetchDb($sql);
						$ResultList[$ict][4] = $ResultIadeOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnay = FetchDb($sql);
						$ResultList[$ict][5] = $ResultOnayOnay->LAST;
	
						$sql = "select sum(INVKdvMatrahi) as sumINVKdvMatrahi from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayKDVMatrahi = FetchDb($sql);
						$ResultList[$ict][6] = $ResultOnayOnayKDVMatrahi->sumINVKdvMatrahi + 0;
						
						$sql = "select sum(INVKdvTutari) as sumINVKdvTutari from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayKDVTutari = FetchDb($sql);
						$ResultList[$ict][7] = $ResultOnayOnayKDVTutari->sumINVKdvTutari + 0;
						
						$sql = "select sum(INVGenelToplam) as sumINVGenelToplam from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayGenelToplam = FetchDb($sql);
						$ResultList[$ict][8] = $ResultOnayOnayGenelToplam->sumINVGenelToplam + 0;

						$ndr = $edr;
						$ndr[0] += 0;
						$ndr[1] += 0;
						$ndr[2] += 0;
						
						if($ndr[1] == 12)
						{
							$ndr[1] = 1;
							$ndr[2]++;
						}
						else $ndr[1]++;
						
						if($ict == 0)
						{
							$datestarbegin2 = $edr[2]."-".$edr[1]."-".$edr[0];
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						else if((($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1])))
						{
							$datestarbegin2 = $ndr[2]."-".$ndr[1]."-"."1";
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						else
						{
							$datestarbegin2 = $ndr[2]."-".$ndr[1]."-"."1";
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVMusteriCikisTarihi >= '".$datestarbegin2."' AND INVMusteriCikisTarihi <= '".$datestarend2."' ";
						$ResultSonrakiIslemAyi = FetchDb($sql);
						$ResultList[$ict][9] = $ResultSonrakiIslemAyi->LAST;
	
						$sql = "select sum(INVGenelToplam) as sumINVGenelToplam from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVMusteriCikisTarihi >= '".$datestarbegin2."' AND INVMusteriCikisTarihi <= '".$datestarend2."' ";
						$ResultSonrakiGenelToplam = FetchDb($sql);
						$ResultList[$ict][10] = $ResultSonrakiGenelToplam->sumINVGenelToplam + 0;
						
						if($edr[1] == 1)
						{
							$edr[1] = 12;
							$edr[2]--;
						}
						else $edr[1]--;
						
						if(($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1])){$edr[0] = $bdr[0];}
						
					$datestarbegincc = $bdr[2]."";
					if($bdr[1] < 10)$datestarbegincc .= "0".$bdr[1];
					else $datestarbegincc .= $bdr[1]."";
					if($bdr[0] < 10)$datestarbegincc .= "0".$bdr[0];
					else $datestarbegincc .= $bdr[0]."";
					
					$datestarendcc = $edr[2]."";
					if($edr[1] < 10)$datestarendcc .= "0".$edr[1];
					else $datestarendcc .= $edr[1]."";
					if($edr[0] < 10)$datestarendcc .= "0".$edr[0];
					else $datestarendcc .= $edr[0]."";
						
						$ict++; if($ict > 250)break;
					}
					$ResultList[0]["_count"] = $ict;
				}

				$i = 0;

				if(1)
				{	
					$alttoplam[0] += $ResultList[0][0] + 0;
					while($i < $ResultList[0]["_count"])
					{
						$ResultCount++;
						if(($ResultCount%2) == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						
						$j = 1;
						print '<td align="left">'.$UserList[$value].'</td>';
						
						print '<td>'.$ResultList[$i]["Date"].'</td>';
						print '<td align="center">'.$ResultList[0][0].'</td>';
						
						while($j <= 10)
						{
							if(!isset($alttoplam[$j]))$alttoplam[$j]=0;
							if($j == 1 || $j == 10)
							{
								if(isset($ResultList[$i][$j]))$alttoplam[$j] += (($ResultList[$i][$j]) + 0);
								print '<td align="center">'.$ResultList[$i][$j].'</td>';
							}	
							else 
							{
								if(isset($ResultList[$i][$j]))$alttoplam[$j] += (($ResultList[$i][$j])) + 0;
								if($j == 6 || $j == 7 || $j == 8 || $j == 10)print '<td align="right">'.number_format($ResultList[$i][$j],2,'.',',').'</td>';
								else print '<td align="center">'.$ResultList[$i][$j].'</td>';
							}
							$j++;
						}
						print '</tr>';
						$i++;
					}
				}				
			}
		}
		
		print '';
		print '
		<tr>
		<td align="center" class="td1" colspan="2">Genel Toplamlar</td>
		<td align="center" class="td1">'.$alttoplam[0].'</td>
		<td align="center" class="td1">'.$alttoplam[1].'</td>
		<td align="center" class="td1">'.$alttoplam[2].'</td>
		<td align="center" class="td1">'.$alttoplam[3].'</td>
		<td align="center" class="td1">'.$alttoplam[4].'</td>
		<td align="center" class="td1">'.$alttoplam[5].'</td>
		<td align="right" class="td1">'.number_format($alttoplam[6],2,'.',',').'</td>
		<td align="right" class="td1">'.number_format($alttoplam[7],2,'.',',').'</td>
		<td align="right" class="td1">'.number_format($alttoplam[8],2,'.',',').'</td>
		<td align="center" class="td1">'.$alttoplam[9].'</td>
		<td align="right" class="td1">'.number_format($alttoplam[10],2,'.',',').'</td>
		</tr>';
		print '<tr><td align="center" colspan="13" class="td1">Toplam Kayıt Sayısı '.$ResultCount.'</td></tr>';
		print '';
		print '</table>';
		print "</fieldset>";
		print "</td></tr></table>";
	}
else if(isset($_POST["EXCELREPORT"]))
	{
		$query = "select UID, UCOMPANY from Refund_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		for($ui = 0; $ui < $ResultUsers[0]["_count"]; $ui++)
		{
			$UserList[$ResultUsers[$ui]["UID"]] = $ResultUsers[$ui]["UCOMPANY"];
		}
		
		$ResultUser[0]["Name"] = "";

		if(isset($_POST["QuerySave"]))
		{
			if(($_POST["QuerySave"] == 1) AND $_POST["QueryHeader"] != "")
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				$name = $_POST["QueryHeader"];
				$serialize = serialize($_POST);
				$query = "insert into Refund_SavedData (ORGID, USERID, Tree, Node, Date, Time, Type, Name, Data) 
				values ('".$_SESSION["ORGID"]."','".$_SESSION["USRID"]."','".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]."','".$URLPE["PageId"]."','".$date."','".$time."','Report','".$name."','".$serialize."')";
				QueryDb($query);
			}
		}

		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Fatura Durum Özeti";
		if(1)
		{
			;
		}

		global $CMOUNT;
		$ResultCount = 0;
		$alttoplam[0] = 0; $alttoplam[2] = 0; $alttoplam[3] = 0; $alttoplam[4] = 0; 
		$alttoplam[5] = 0; $alttoplam[6] = 0; $alttoplam[7] = 0; $alttoplam[8] = 0; $alttoplam[9] = 0;
		$ExcelRow = "";
		foreach ($Shema as $key => $value)
		{
			if($key == $value)
			{
				;
			}
			else
			{
				if(1)
				{
					$ResultList = NULL;
					$ResultList[0]["_count"] = 0;
					
					$datestarbeginx = $_POST["BeginDate"];
					$datestarendx = $_POST["EndDate"];
	
					$bdr_temp = explode(".",$datestarbeginx);
					$bdr[0] = $bdr_temp[0] + 0;
					$bdr[1] = $bdr_temp[1] + 0;
					$bdr[2] = $bdr_temp[2] + 0;
					
					$edr_temp = explode(".",$datestarendx);
					$edr[0] = $edr_temp[0] + 0;
					$edr[1] = $edr_temp[1] + 0;
					$edr[2] = $edr_temp[2] + 0;
					
					if($bdr[1] > 12)$bdr[1] = 12;
					if($bdr[1] < 1)$bdr[1] = 1;
					if($CMOUNT[($bdr[2]%4)][$bdr[1]] < $bdr[0])$bdr[0] = $CMOUNT[($bdr[2]%4)][$bdr[1]];

					if($edr[1] > 12)$edr[1] = 12;
					if($edr[1] < 1)$edr[1] = 1;
					if($CMOUNT[($edr[2]%4)][$edr[1]] < $edr[0])$bdr[0] = $CMOUNT[($edr[2]%4)][$edr[1]];
					
					$datestarbegin0 = $bdr[2]."-".$bdr[1]."-".$bdr[0];
					$datestarend0 = $edr[2]."-".$edr[1]."-".$edr[0];
					
					$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin0."' AND INVFaturaOnayTarihi <= '".$datestarend0."' ";
					$ResultToplamYil = FetchDb($sql);
					$ResultList[0][0] = $ResultToplamYil->LAST;
					
					$bdr_temp = explode(".",$datestarbeginx);
					$bdr[0] = $bdr_temp[0] + 0;
					$bdr[1] = $bdr_temp[1] + 0;
					$bdr[2] = $bdr_temp[2] + 0;
					
					$edr_temp = explode(".",$datestarendx);
					$edr[0] = $edr_temp[0] + 0;
					$edr[1] = $edr_temp[1] + 0;
					$edr[2] = $edr_temp[2] + 0;

					$ict = 0;

					$datestarbegincc = $bdr[2]."";
					if($bdr[1] < 10)$datestarbegincc .= "0".$bdr[1];
					else $datestarbegincc .= $bdr[1]."";
					if($bdr[0] < 10)$datestarbegincc .= "0".$bdr[0];
					else $datestarbegincc .= $bdr[0]."";
					
					$datestarendcc = $edr[2]."";
					if($edr[1] < 10)$datestarendcc .= "0".$edr[1];
					else $datestarendcc .= $edr[1]."";
					if($edr[0] < 10)$datestarendcc .= "0".$edr[0];
					else $datestarendcc .= $edr[0]."";

					while($datestarendcc >= $datestarbegincc)
					{
						if($ict == 0)
						{
							$datestarbegin = $edr[2]."-".$edr[1]."-"."1";
							$datestarend = $edr[2]."-".$edr[1]."-".$edr[0];
						}
						else if((($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1])))
						{
							$datestarbegin = $bdr[2]."-".$bdr[1]."-".$bdr[0];
							$datestarend = $edr[2]."-".$edr[1]."-".$CMOUNT[($edr[2]%4)][$edr[1]];
						}
						else
						{
							$datestarbegin = $edr[2]."-".$edr[1]."-"."1";
							$datestarend = $edr[2]."-".$edr[1]."-".$CMOUNT[($edr[2]%4)][$edr[1]];
						}
						
						$tempdatebegin = ConvertMysqlTodmY($datestarbegin);
						if($tempdatebegin["d"]<10)$tempdatebegin["d"] = $tempdatebegin["d"];
						if($tempdatebegin["m"]<10)$tempdatebegin["m"] = $tempdatebegin["m"];
						$tempdateend = ConvertMysqlTodmY($datestarend);
						if($tempdateend["d"]<10)$tempdateend["d"] = $tempdateend["d"];
						if($tempdateend["m"]<10)$tempdateend["m"] = $tempdateend["m"];
						$ResultList[$ict]["Date"] = " [".$tempdatebegin["d"].".".$tempdatebegin["m"].".".$tempdatebegin["Y"]."] - [".$tempdateend["d"].".".$tempdateend["m"].".".$tempdateend["Y"]."] ";
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRLT4>='".$datestarbegin."' AND INVCTRL4<='".$datestarend."'  AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultIslemAyi = FetchDb($sql);
						$ResultList[$ict][1] = $ResultIslemAyi->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultBeklemeOnay = FetchDb($sql);
						$ResultList[$ict][2] = $ResultBeklemeOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultHataOnay = FetchDb($sql);
						$ResultList[$ict][3] = $ResultHataOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultIadeOnay = FetchDb($sql);
						$ResultList[$ict][4] = $ResultIadeOnay->LAST;
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnay = FetchDb($sql);
						$ResultList[$ict][5] = $ResultOnayOnay->LAST;
	
						$sql = "select sum(INVKdvMatrahi) as sumINVKdvMatrahi from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayKDVMatrahi = FetchDb($sql);
						$ResultList[$ict][6] = $ResultOnayOnayKDVMatrahi->sumINVKdvMatrahi + 0;
						
						$sql = "select sum(INVKdvTutari) as sumINVKdvTutari from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayKDVTutari = FetchDb($sql);
						$ResultList[$ict][7] = $ResultOnayOnayKDVTutari->sumINVKdvTutari + 0;
						
						$sql = "select sum(INVGenelToplam) as sumINVGenelToplam from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
						$ResultOnayOnayGenelToplam = FetchDb($sql);
						$ResultList[$ict][8] = $ResultOnayOnayGenelToplam->sumINVGenelToplam + 0;

						$ndr = $edr;
						$ndr[0] += 0;
						$ndr[1] += 0;
						$ndr[2] += 0;
						
						if($ndr[1] == 12)
						{
							$ndr[1] = 1;
							$ndr[2]++;
						}
						else $ndr[1]++;
						
						if($ict == 0)
						{
							$datestarbegin2 = $edr[2]."-".$edr[1]."-".$edr[0];
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						else if((($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1])))
						{
							$datestarbegin2 = $ndr[2]."-".$ndr[1]."-"."1";
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						else
						{
							$datestarbegin2 = $ndr[2]."-".$ndr[1]."-"."1";
							$datestarend2 = $ndr[2]."-".$ndr[1]."-".$CMOUNT[($ndr[2]%4)][$ndr[1]];
						}
						
						$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVMusteriCikisTarihi >= '".$datestarbegin2."' AND INVMusteriCikisTarihi <= '".$datestarend2."' ";
						$ResultSonrakiIslemAyi = FetchDb($sql);
						$ResultList[$ict][9] = $ResultSonrakiIslemAyi->LAST;
	
						$sql = "select sum(INVGenelToplam) as sumINVGenelToplam from Refund_INV where INVCTRL4 > '0' AND INVUID='".$value."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVMusteriCikisTarihi >= '".$datestarbegin2."' AND INVMusteriCikisTarihi <= '".$datestarend2."' ";
						$ResultSonrakiGenelToplam = FetchDb($sql);
						$ResultList[$ict][10] = $ResultSonrakiGenelToplam->sumINVGenelToplam + 0;
						
						if($edr[1] == 1)
						{
							$edr[1] = 12;
							$edr[2]--;
						}
						else $edr[1]--;
						
						if(($bdr[2] == $edr[2]) AND ($bdr[1] == $edr[1])){$edr[0] = $bdr[0];}
						
						$datestarbegincc = $bdr[2]."";
						if($bdr[1] < 10)$datestarbegincc .= "0".$bdr[1];
						else $datestarbegincc .= $bdr[1]."";
						if($bdr[0] < 10)$datestarbegincc .= "0".$bdr[0];
						else $datestarbegincc .= $bdr[0]."";
						
						$datestarendcc = $edr[2]."";
						if($edr[1] < 10)$datestarendcc .= "0".$edr[1];
						else $datestarendcc .= $edr[1]."";
						if($edr[0] < 10)$datestarendcc .= "0".$edr[0];
						else $datestarendcc .= $edr[0]."";
						
						$ict++; if($ict > 250)break;
					}
					$ResultList[0]["_count"] = $ict;
				}

				$i = 0;

				if(1)
				{	
					$alttoplam[0] += $ResultList[0][0];
					while($i < $ResultList[0]["_count"])
					{
						$ResultCount++;
						$ExcelRow .= "<Row>\n";
						
						$j = 1;
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$UserList[$value]."</Data></Cell>\n";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["Date"]."</Data></Cell>\n";
						$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[0][0]."</Data></Cell>\n";
						
						while($j < 11)
						{
							if(!isset($alttoplam[$j]))$alttoplam[$j]=0;
							if($j == 1 || $j == 10)
							{
								if(isset($ResultList[$i][$j]))$alttoplam[$j] += (($ResultList[$i][$j]) + 0);
								$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$j]."</Data></Cell>\n";
							}
							else
							{
								if(isset($ResultList[$i][$j]))$alttoplam[$j] += (($ResultList[$i][$j])) + 0;
								
								if($j == 6 || $j == 7 || $j == 8 || $j == 10)$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".number_format($ResultList[$i][$j],2,'.',',')."</Data></Cell>\n";
								else $ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$j]."</Data></Cell>\n";
							}	
								
							$j++;
						}
						
						$ExcelRow .= "</Row>\n";
	
						$i++;
					}
				}				
			}
		}
		
		$ExcelRow .= "
		<Row ss:StyleID=\"s23\">\n

		<Cell  ss:MergeAcross=\"1\"><Data ss:Type=\"String\">Genel Toplamlar</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[0]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[1]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[2]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[3]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[4]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[5]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".number_format($alttoplam[6],2,'.',',')."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".number_format($alttoplam[7],2,'.',',')."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".number_format($alttoplam[8],2,'.',',')."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".$alttoplam[9]."</Data></Cell>
		<Cell><Data ss:Type=\"Number\">".number_format($alttoplam[10],2,'.',',')."</Data></Cell>
		</Row>";		

if($_POST["QueryHeader"] != "")$xmlfilename = $_POST["QueryHeader"]." ".$_POST["BeginDate"]."-".$_POST["EndDate"];
else $xmlfilename = $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"];
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="'.$xmlfilename.'.xls"');
 
  print "<?phpxml version=\"1.0\" encoding=\"utf-8\"?>\n";
  print "<?phpmso-application progid=\"Excel.Sheet\"?>\n";
  ?>
  <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel"
  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:html="http://www.w3.org/TR/REC-html40">
  <DocumentProperties 
     xmlns="urn:schemas-microsoft-com:office:office">
 <Author>Polimore Refund</Author>
  <LastAuthor>Polimore Refund</LastAuthor>
  <Created><?php echo date("Y-m-d\TH:m:s\Z"); ?></Created>
  <LastSaved><?php echo date("Y-m-d\TH:m:s\Z"); ?></LastSaved>
  <Company>Polimore</Company>
  <Version>11.6360</Version>
  </DocumentProperties>
  <ExcelWorkbook
     xmlns="urn:schemas-microsoft-com:office:excel">
  <WindowHeight>8535</WindowHeight>
  <WindowWidth>12345</WindowWidth>
  <WindowTopX>480</WindowTopX>
  <WindowTopY>90</WindowTopY>
  <ProtectStructure>False</ProtectStructure>
  <ProtectWindows>False</ProtectWindows>
  </ExcelWorkbook>
  <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
  <Alignment ss:Vertical="Bottom"/>
  <Borders/>
  <Font/>
  <Interior/>
  <NumberFormat/>
  <Protection/>
  </Style>
  <Style ss:ID="s21" ss:Name="Hyperlink">
  <Font ss:Color="#0000FF" ss:Underline="Single"/>
  </Style>
  <Style ss:ID="s23">
  <Font x:Family="Swiss" ss:Bold="1"/>
  </Style>
  <Style ss:ID="s24">
  <NumberFormat ss:Format="dd/mm/yyyy;@"/>
  </Style>
  </Styles>
  <?php		
		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"]." ".$_POST["BeginDate"]."-".$_POST["EndDate"];
		else $QueryHeader = "Fatura Durum Özeti ".$_POST["BeginDate"]."-".$_POST["EndDate"];
		print
		"
		  <Worksheet ss:Name=\"".$QueryHeader."\">
		  <Table ss:ExpandedColumnCount=\"13\" ss:ExpandedRowCount=\"".($ResultCount+3)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
		  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";
			  
		if(1)
		{
			print "<Row>\n";
   			print "<Cell ss:MergeAcross=\"11\" ss:StyleID=\"s23\"><Data ss:Type=\"String\">".$QueryHeader."</Data></Cell>\n";
   			print "</Row>\n";
   				
			print "<Row ss:StyleID=\"s23\">
			<Cell><Data ss:Type=\"String\">Bayi</Data></Cell>
			<Cell><Data ss:Type=\"String\">Tarih</Data></Cell>
			<Cell><Data ss:Type=\"String\">Dönemlik Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">Aylık Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">Beklemeli Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">Hatalı Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">İadeli Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">Onaylanmış Adet</Data></Cell>
			<Cell><Data ss:Type=\"String\">KDV Matrahı</Data></Cell>
			<Cell><Data ss:Type=\"String\">KDV Tutarı</Data></Cell>
			<Cell><Data ss:Type=\"String\">Genel Toplam</Data></Cell>
			<Cell><Data ss:Type=\"String\">Sonraki Aylık Fatura Adedi</Data></Cell>
			<Cell><Data ss:Type=\"String\">Sonraki Aylık Genel Toplam</Data></Cell>
			</Row>\n";
		}
		print $ExcelRow;
		print
		"
		  <WorksheetOptions xmlns=\"urn:schemas-microsoft-com:office:excel\">
		  <Print>
		  <ValidPrinterInfo/>
		  <HorizontalResolution>300</HorizontalResolution>
		  <VerticalResolution>300</VerticalResolution>
		  </Print>
		  <Selected/>
		  <Panes>
		  <Pane>
		  <Number>3</Number>
		  <ActiveRow>1</ActiveRow>
		  </Pane>
		  </Panes>
		  <ProtectObjects>False</ProtectObjects>
		  <ProtectScenarios>False</ProtectScenarios>
		  </WorksheetOptions>
		  </Table>
		  </Worksheet>
		  </Workbook>
		";
	}
?>