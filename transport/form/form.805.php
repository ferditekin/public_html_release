<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	$Mtbf_User = "Mtbf_User";
	$Mtbf_Tree = "Mtbf_Tree";
	$Transport_Organization = "Transport_Organization";
	$Transport_Vehicle = "Transport_Vehicle";
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";

	$FieldList[0]["FieldText"] = "Tümü";
	$FieldList[0]["FieldName"] = "All";
	$FieldList[0]["FieldType"] = "Text";
	$FieldList[1]["FieldText"]="Adı";
	$FieldList[1]["FieldName"]="PName";
	$FieldList[1]["FieldType"] = "Text";	
	$FieldList[2]["FieldText"]="Soyadı";
	$FieldList[2]["FieldName"]="PSirname";
	$FieldList[2]["FieldType"] = "Text";
	$FieldList[3]["FieldText"]="Sorumlu Adı";
	$FieldList[3]["FieldName"]="RName";
	$FieldList[3]["FieldType"] = "Text";	
	$FieldList[4]["FieldText"]="Sorumlu Soyadı";
	$FieldList[4]["FieldName"]="RSirname";
	$FieldList[4]["FieldType"] = "Text";
	$FieldList[5]["FieldText"]="Statüsü";
	$FieldList[5]["FieldName"]="PStatus";
	$FieldList[5]["FieldType"] = "Text";
	$FieldList[5]["FieldValue"]="PSTATUS";
	$FieldList[6]["FieldText"]="T.C. Kimlik";
	$FieldList[6]["FieldName"]="PSSN";
	$FieldList[6]["FieldType"] = "Number";
	$FieldList[7]["FieldText"]="E-Posta";
	$FieldList[7]["FieldName"]="PEmail";
	$FieldList[7]["FieldType"] = "Text";
	$FieldList[8]["FieldText"]="Bölüm";
	$FieldList[8]["FieldName"]="PDepartment";
	$FieldList[8]["FieldType"] = "Text";
	$FieldList[9]["FieldText"]="Bölüm No";
	$FieldList[9]["FieldName"]="PDepartmentNo";
	$FieldList[9]["FieldType"] = "Text";
	$FieldList[10]["FieldText"]="Kan Grubu";
	$FieldList[10]["FieldName"]="PBloodType";
	$FieldList[10]["FieldType"] = "Text";
	$FieldList[10]["FieldValue"]="BLOODTYPE";
	$FieldList[11]["FieldText"]="Telefon";
	$FieldList[11]["FieldName"]="PTelephone";
	$FieldList[11]["FieldType"] = "Text";
	$FieldList[12]["FieldText"]="Aracı Payı";
	$FieldList[12]["FieldName"]="PMediatorPortion";
	$FieldList[12]["FieldType"] = "Number";
	$FieldList[13]["FieldText"]="Ücret";
	$FieldList[13]["FieldName"]="PPrice";
	$FieldList[13]["FieldType"] = "Number";
	$FieldList[14]["FieldText"]="Taksit Sayısı";
	$FieldList[14]["FieldName"]="PInstalment";
	$FieldList[14]["FieldType"] = "Number";
	$FieldList[15]["FieldText"]="Ödeme Türü";
	$FieldList[15]["FieldName"]="PPaymentType";
	$FieldList[15]["FieldType"] = "Text";
	$FieldList[15]["FieldValue"]="PAYMENTTYPE";
	$FieldList[16]["FieldText"]="İndirim (%)";
	$FieldList[16]["FieldName"]="PDiscount";
	$FieldList[16]["FieldType"] = "Number";
	$FieldList[17]["FieldText"]="İndirim (Nakit)";
	$FieldList[17]["FieldName"]="PDiscount2";
	$FieldList[17]["FieldType"] = "Number";
	$FieldList[18]["FieldText"]="Peşinat";
	$FieldList[18]["FieldName"]="PTotalPayment";
	$FieldList[18]["FieldType"] = "Number";
	$FieldList[19]["FieldText"]="KDV (%)";
	$FieldList[19]["FieldName"]="PTaxs";
	$FieldList[19]["FieldType"] = "Number";
	$FieldList[20]["FieldText"]="Adresi (Gidiş)";
	$FieldList[20]["FieldName"]="PAddress";
	$FieldList[20]["FieldType"] = "Text";
	$FieldList[21]["FieldText"]="Semt (Gidiş)";
	$FieldList[21]["FieldName"]="PState";
	$FieldList[21]["FieldType"] = "Text";
	$FieldList[22]["FieldText"]="İlçe (Gidiş)";
	$FieldList[22]["FieldName"]="PProvince";
	$FieldList[22]["FieldType"] = "Text";
	$FieldList[23]["FieldText"]="Posta Kodu (Gidiş)";
	$FieldList[23]["FieldName"]="PZipcode";
	$FieldList[23]["FieldType"] = "Text";
	$FieldList[24]["FieldText"]="İl (Gidiş)";
	$FieldList[24]["FieldName"]="PCity";
	$FieldList[24]["FieldType"] = "Text";
	$FieldList[24]["FieldValue"] = "CITY";
	$FieldList[25]["FieldText"]="Adresi (Dönüş)";
	$FieldList[25]["FieldName"]="PAddress2";
	$FieldList[25]["FieldType"] = "Text";
	$FieldList[26]["FieldText"]="Semt (Dönüş)";
	$FieldList[26]["FieldName"]="PState2";
	$FieldList[26]["FieldType"] = "Text";
	$FieldList[27]["FieldText"]="İlçe (Dönüş)";
	$FieldList[27]["FieldName"]="PProvince2";
	$FieldList[27]["FieldType"] = "Text";
	$FieldList[28]["FieldText"]="Posta Kodu (Dönüş)";
	$FieldList[28]["FieldName"]="PZipcode2";
	$FieldList[28]["FieldType"] = "Text";
	$FieldList[29]["FieldText"]="İl (Dönüş)";
	$FieldList[29]["FieldName"]="PCity2";
	$FieldList[29]["FieldType"] = "Text";
	$FieldList[29]["FieldValue"] = "CITY";
	$FieldList[30]["FieldText"]="Gidiş";
	$FieldList[30]["FieldName"]="Going";
	$FieldList[30]["FieldType"] = "Number";
	$FieldList[31]["FieldText"]="Gidiş Başlangıç Saati";
	$FieldList[31]["FieldName"]="GFTimeHours";
	$FieldList[31]["FieldType"] = "Number";
	$FieldList[32]["FieldText"]="Gidiş Başlangıç Dakikası";
	$FieldList[32]["FieldName"]="GFTimeMinutes";
	$FieldList[32]["FieldType"] = "Number";
	$FieldList[33]["FieldText"]="Gidiş Bitiş Saati";
	$FieldList[33]["FieldName"]="GSTimeHours";
	$FieldList[33]["FieldType"] = "Number";
	$FieldList[34]["FieldText"]="Gidiş Bitiş Dakikası";
	$FieldList[34]["FieldName"]="GSTimeMinutes";
	$FieldList[34]["FieldType"] = "Number";
	$FieldList[35]["FieldText"]="Gidiş Başlangıç Tarihi";
	$FieldList[35]["FieldName"]="GFDate";
	$FieldList[35]["FieldType"] = "Date";
	$FieldList[36]["FieldText"]="Gidiş Bitiş Tarihi";
	$FieldList[36]["FieldName"]="GSDate";
	$FieldList[36]["FieldType"] = "Date";
	$FieldList[37]["FieldText"]="Gidiş Mesafesi";
	$FieldList[37]["FieldName"]="GDistance";
	$FieldList[37]["FieldType"] = "Number";
	$FieldList[38]["FieldText"]="Gidiş Pazartesi";
	$FieldList[38]["FieldName"]="GDayMon";
	$FieldList[38]["FieldType"] = "Number";
	$FieldList[39]["FieldText"]="Gidiş Salı";
	$FieldList[39]["FieldName"]="GDayTue";
	$FieldList[39]["FieldType"] = "Number";
	$FieldList[40]["FieldText"]="Gidiş Çarşamba";
	$FieldList[40]["FieldName"]="GDayWed";
	$FieldList[40]["FieldType"] = "Number";
	$FieldList[41]["FieldText"]="Gidiş Perşembe";
	$FieldList[41]["FieldName"]="GDayThu";
	$FieldList[41]["FieldType"] = "Number";
	$FieldList[42]["FieldText"]="Gidiş Cuma";
	$FieldList[42]["FieldName"]="GDayFri";
	$FieldList[42]["FieldType"] = "Number";
	$FieldList[43]["FieldText"]="Gidiş Cumartesi";
	$FieldList[43]["FieldName"]="GDaySat";
	$FieldList[43]["FieldType"] = "Number";
	$FieldList[44]["FieldText"]="Gidiş Pazar";
	$FieldList[44]["FieldName"]="GDaySun";
	$FieldList[44]["FieldType"] = "Number";
	$FieldList[45]["FieldText"]="Dönüş";
	$FieldList[45]["FieldName"]="Returning";
	$FieldList[45]["FieldType"] = "Number";
	$FieldList[46]["FieldText"]="Dönüş Başlangıç Saati";
	$FieldList[46]["FieldName"]="RFTimeHours";
	$FieldList[46]["FieldType"] = "Number";
	$FieldList[47]["FieldText"]="Dönüş Başlangıç Dakikası";
	$FieldList[47]["FieldName"]="RFTimeMinutes";
	$FieldList[47]["FieldType"] = "Number";
	$FieldList[48]["FieldText"]="Dönüş Bitiş Saati";
	$FieldList[48]["FieldName"]="RSTimeHours";
	$FieldList[48]["FieldType"] = "Number";
	$FieldList[49]["FieldText"]="Dönüş Bitiş Dakikası";
	$FieldList[49]["FieldName"]="RSTimeMinutes";
	$FieldList[49]["FieldType"] = "Number";
	$FieldList[50]["FieldText"]="Dönüş Başlangıç Tarihi";
	$FieldList[50]["FieldName"]="RFDate";
	$FieldList[50]["FieldType"] = "Date";
	$FieldList[51]["FieldText"]="Dönüş Bitiş Tarihi";
	$FieldList[51]["FieldName"]="RSDate";
	$FieldList[51]["FieldType"] = "Date";
	$FieldList[52]["FieldText"]="Dönüş Mesafesi";
	$FieldList[52]["FieldName"]="RDistance";
	$FieldList[52]["FieldType"] = "Number";
	$FieldList[53]["FieldText"]="Dönüş Pazartesi";
	$FieldList[53]["FieldName"]="RDayMon";
	$FieldList[53]["FieldType"] = "Number";
	$FieldList[54]["FieldText"]="Dönüş Salı";
	$FieldList[54]["FieldName"]="RDayTue";
	$FieldList[54]["FieldType"] = "Number";
	$FieldList[55]["FieldText"]="Dönüş Çarşamba";
	$FieldList[55]["FieldName"]="RDayWed";
	$FieldList[55]["FieldType"] = "Number";
	$FieldList[56]["FieldText"]="Dönüş Perşembe";
	$FieldList[56]["FieldName"]="RDayThu";
	$FieldList[56]["FieldType"] = "Number";
	$FieldList[57]["FieldText"]="Dönüş Cuma";
	$FieldList[57]["FieldName"]="RDayFri";
	$FieldList[57]["FieldType"] = "Number";
	$FieldList[58]["FieldText"]="Dönüş Cumartesi";
	$FieldList[58]["FieldName"]="RDaySat";
	$FieldList[58]["FieldType"] = "Number";
	$FieldList[59]["FieldText"]="Dönüş Pazar";
	$FieldList[59]["FieldName"]="RDaySun";
	$FieldList[59]["FieldType"] = "Number";
	$FieldList[60]["FieldText"]="Açıklama";
	$FieldList[60]["FieldName"]="PDescription";
	$FieldList[60]["FieldType"] = "Text";
	$FieldList[61]["FieldText"]=0;
	$FieldList[61]["FieldName"]=0;
	$FieldList[61]["FieldType"] = 0;
	$FC = 61;
	$us;

	if($_SESSION["ORGID"] != 0 && 
	($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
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


	if(isset($_POST["PRINTREPORT"]) || isset($_POST["EXCELREPORT"]))
	{
		$Shema = $_POST["Shema"];
		$Field = $_POST["Field"];
		$QueryHeader = $_POST["QueryHeader"];

		if(isset($DoAmount) && $DoAmount == 1){$DoAmount1 = " checked "; $DoAmount2 = "";}
		else{$DoAmount1 = ""; $DoAmount2 = " checked ";}
		
		if($Shema[0] == 0 && $_SESSION["ORGID"] != 0 && 
		($_SESSION["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "Passenger" 
		OR $_SESSION["USERLEVEL"] == "All"
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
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
		
		$s=1; $s2 = 1;
		while($s < $FC)
		{
			$Field[$s2] = $FieldList[$s]["FieldText"];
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
				$QueryHeader = "Org. Araç Yolcu Raporu";
			}
		}
		else
		{
			$Shema[0] = 0;
			$Field[0] = 0;
			$QueryHeader = "Org. Araç Yolcu Raporu";
		}
	}
	 
	if($_SESSION["ORGID"] != 0 && !isset($_POST["PRINTREPORT"]) && !isset($_POST["EXCELREPORT"]))
	{
		print '<link rel="stylesheet" href="javascript/ui.tabs.css" type="text/css" media="print, projection, screen">';
		print '<script src="javascript/jquery-1.2.1.pack.js" type="text/javascript"></script>';
		print '<script src="javascript/ui.tabs.js" type="text/javascript"></script>';
		print
		'
			<script type="text/javascript">
				$(function() {
					$(\'#container-1 ul\').tabs({ fxFade: true, fxSpeed: \'fast\' });
				});
			</script>
		';
		
		echo '<table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td>';			
	
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Org. Araç Yolcu Raporu</strong></legend>";
		
		print '<form target="_blank" method="POST">';
		print "<table width='100%' cellpadding='0' cellspacing='1'><tr>";
		print "<td>";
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
		
		print '<td>';
		print 'Gösterilecek Alanlar:<br/><select name="Field[]" size="5" multiple>';
		if($Field[0] == 0) print '<option value="0" selected>Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 1;
		$FieldTemp = array_count_values ($Field);
		while($i < $FC)
		{
			if(array_key_exists($i,  $FieldTemp)){ print '<option value="'.$i.'" selected>'.$FieldList[$i]["FieldText"].'</option>'; }
			else print '<option value="'.$i.'">'.$FieldList[$i]["FieldText"].'</option>';
			$i++;
		}
		print '</select>';
		print '</td>'; 
		
		print '<td>.</td>';
		print '<td>.</td>';
		
		print '</tr><tr>';
		print '<td colspan="4" align="right">';
		
		print "<br/>Rapor Başlığı: <input type='text' name='QueryHeader' size='50' value='".$QueryHeader."'/><br/><br/>";
		print "Kaydet  (Sorguyu rapor başlığı ile kaydet) <input type='checkbox' name='QuerySave' value='1'/><br/><br/>";
		
		$i = 0; $tabcount=0; $tablimit=9;
		if((($FC-1)% $tablimit) == 0)$index = ($FC-1)/$tablimit;
		else { $index = ($FC-1)/$tablimit;}
		print '<div id="container-1">';
		print '<ul>';
		while($i < $index)
		{
			$i++;
			print '<li><a href="#fragment-'.$i.'"><span>Kriter '.$i.'</span></a></li>';
		}
		print '</ul>';
		
		$i = 1; $innertabcount=1;
		while($i < $FC)
		{
			if(($tabcount%$tablimit)==0)
			{
				$fragment = $tabcount;
				echo '<div id="fragment-'.$innertabcount.'">';
				$innertabcount++;
			}
			
			print $FieldList[$i]["FieldText"].": ";
			
			if($FieldList[$i]["FieldType"] == "Number" || $FieldList[$i]["FieldType"] == "Date")
			{
				print "<select name='X".$FieldList[$i]["FieldName"]."'>";
				if($us["X".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["X".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")print '<option value="Equal" selected>Eşit</option>';
					else print '<option value="Equal">Eşit</option>';
					if($temp == "Bigger")print '<option value="Bigger" selected>Büyük</option>';
					else print '<option value="Bigger">Büyük</option>';
					if($temp == "Smaller")print '<option value="Smaller" selected>Küçük</option>';
					else print '<option value="Smaller">Küçük</option>';
					if($temp == "BiggerEqual")print '<option value="BiggerEqual" selected>Büyük ve Eşit</option>';
					else print '<option value="BiggerEqual">Büyük ve Eşit</option>';
					if($temp == "SmallerEqual")print '<option value="SmallerEqual" selected>Küçük ve Eşit</option>';
					else print '<option value="SmallerEqual">Küçük ve Eşit</option>';
				}
				else
				{
					print '<option value="Equal" selected>Eşit</option>';
					print '<option value="Bigger">Büyük</option>';
					print '<option value="Smaller">Küçük</option>';
					print '<option value="BiggerEqual">Büyük ve Eşit</option>';
					print '<option value="SmallerEqual">Küçük ve Eşit</option>';
					
				};
				print '</select>';

				$numbery = "<select name='Y".$FieldList[$i]["FieldName"]."'>";
				if(isset($us["Y".$FieldList[$i]["FieldName"]]) && $us["Y".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["Y".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")$numbery .= '<option value="Equal" selected>Eşit</option>';
					else $numbery .= '<option value="Equal">Eşit</option>';
					if($temp == "Bigger")$numbery .= '<option value="Bigger" selected>Büyük</option>';
					else $numbery .= '<option value="Bigger">Büyük</option>';
					if($temp == "Smaller")$numbery .= '<option value="Smaller" selected>Küçük</option>';
					else $numbery .= '<option value="Smaller">Küçük</option>';
					if($temp == "BiggerEqual")$numbery .= '<option value="BiggerEqual" selected>Büyük ve Eşit</option>';
					else $numbery .= '<option value="BiggerEqual">Büyük ve Eşit</option>';
					if($temp == "SmallerEqual")$numbery .= '<option value="SmallerEqual" selected>Küçük ve Eşit</option>';
					else $numbery .= '<option value="SmallerEqual">Küçük ve Eşit</option>';
				}
				else
				{
					$numbery .= '<option value="Equal" selected>Eşit</option>';
					$numbery .= '<option value="Bigger">Büyük</option>';
					$numbery .= '<option value="Smaller">Küçük</option>';
					$numbery .= '<option value="BiggerEqual">Büyük ve Eşit</option>';
					$numbery .= '<option value="SmallerEqual">Küçük ve Eşit</option>';
					
				};
				$numbery .= '</select>';
			}
			else if($FieldList[$i]["FieldType"] == "Text")
			{
				print "<select name='X".$FieldList[$i]["FieldName"]."'>";
				if($us["X".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["X".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")print '<option value="Equal" selected>Eşit</option>';
					else print '<option value="Equal">Eşit</option>';
					if($temp == "Like")print '<option value="Like" selected>Benzer</option>';
					else print '<option value="Like">Benzer</option>';
				}
				else
				{
					print '<option value="Equal" selected>Eşit</option>';
					print '<option value="Like">Benzer</option>';
				}
				print '</select>';
			}
			
			if(isset($us[$FieldList[$i]["FieldName"]]))$temp = $us[$FieldList[$i]["FieldName"]]; else $temp = '';
			if(isset($us["YY".$FieldList[$i]["FieldName"]]))$temp2 = $us["YY".$FieldList[$i]["FieldName"]]; else $temp2 = '';
			if($temp != "" || $temp2 != "")
			{
				if($FieldList[$i]["FieldType"] == "Number")
				{
					print " <input type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."'/><br/>";
					print $numbery;
					print " <input type='text' name='YY".$FieldList[$i]["FieldName"]."' value='".$temp2."'/><br/>";
				}
				else
				{
					if($FieldList[$i]["FieldValue"] != "")
					{
						$QueryS = "select * from Transport_Values where Label='".$FieldList[$i]["FieldValue"]."' order by Name";
						ReportComboBoxList($QueryS, $FieldList[$i]["FieldName"], $temp, "Value", "Name"); 
						print "<br/>";
					}
					else
					{
						print " <input type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."'/><br/>";
					}
				}
			}
			else
			{
				if($FieldList[$i]["FieldType"] == "Number")
				{
					print " <input type='text' name='".$FieldList[$i]["FieldName"]."' value=''/><br/>";
					print $numbery; 
					print " <input type='text' name='YY".$FieldList[$i]["FieldName"]."' value=''/><br/>";
				}
				else
				{
					if(isset($FieldList[$i]["FieldValue"]) && $FieldList[$i]["FieldValue"] != "")
					{
						$QueryS = "select * from Transport_Values where Label='".$FieldList[$i]["FieldValue"]."' order by Name";
						ReportComboBoxList($QueryS, $FieldList[$i]["FieldName"], "0", "Value", "Name");
						print "<br/>";
					}
					else
					{
						print " <input type='text' name='".$FieldList[$i]["FieldName"]."' value=''/><br/>";
					}
				}
			}

			$i++;

			if(($tabcount%$tablimit)==($tablimit-1))
			{
				echo '</div>';
			}
			$tabcount++;
		}
		
		if(($tabcount%$tablimit)!=0)
		{
			echo '</div>';
		}
		print '</div>';
		
		
		print '</td>';
		print '</tr><tr>';
		
		print '<td colspan="4" align="center"><input type="submit" name="PRINTREPORT" value="Sorguyu Listele">
		<br/><br/><input type="submit" name="EXCELREPORT" value="Excel Listesi"></td>';
		print "</tr></table>";
		print '</form>';
		
		print "</fieldset>";
		print "</td></tr></table>";
		
		echo '</td>
		  </tr>
		</table>';
	}

	if(isset($_POST["PRINTREPORT"]))
	{
		$query = "select * from Mtbf_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		
		$ResultUser[0]["Name"] = "";

		$PostField = $_POST["Field"];
		
		$querystar = "";
		if($PostField[0] == 0)
		{
			$i = 1;
			
			while($i < $FC)
			{
				$querystar .= $FieldList[$i]["FieldName"];
				if($i != ($FC-1))
				{
					$querystar .= ", ";
				}
				$i++;
			}
		}
		else
		{
			$itemp = count($PostField);
			$i = 0;
			
			while($i < $itemp)
			{
				$querystar .= $FieldList[$PostField[$i]]["FieldName"];
				if($i != ($itemp-1))
				{
					$querystar .= ", ";
				}
				$i++;
			}
		}

		if(isset($_POST["QuerySave"]))
		{
			if(($_POST["QuerySave"] == 1) AND $_POST["QueryHeader"] != "")
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				$name = $_POST["QueryHeader"];
				$serialize = serialize($_POST);
				$query = "insert into Transport_SavedData (ORGID, USERID, Tree, Node, Date, Time, Type, Name, Data) 
				values ('".$_SESSION["ORGID"]."','".$_SESSION["USRID"]."','".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]."','".$URLPE["PageId"]."','".$date."','".$time."','Report','".$name."','".$serialize."')";
				QueryDb($query);
			}
		}

		//ORGANIZASYON SORGUSU BEGIN
		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Yolcu Raporu";
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> ".$QueryHeader."</strong></legend>";
		print "<table width='100%' cellpadding='0' cellspacing='1'><thead><tr>";
		
		if($PostField[0] == 0)
		{
			$i = 1;
			while($i < $FC)
			{
				print '<th class="td1"><strong>'.$FieldList[$i]["FieldText"].'</strong></th>';
				$i++;
			}
		}
		else
		{
			$itemp = count($PostField);
			$i = 0;
			while($i < $itemp)
			{
				print '<th class="td1"><strong>'.$FieldList[$PostField[$i]]["FieldText"].'</strong></th>';
				$i++;
			}
		}
		print '</tr></thead><tbody>';
		
		$i = 1;
		$WhereList[0]["_count"] = 0;
		while($i < $FC)
		{
			$temp = $_POST[$FieldList[$i]["FieldName"]];
			if($temp != "")
			{
				$xtemp = $_POST["X".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					$j = $WhereList[0]["_count"];
					if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					else if($xtemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp."'";
					else if($xtemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp."'";
					else if($xtemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
					else if($xtemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Date")
				{
					$j = $WhereList[0]["_count"];
					$temp = ConvertHtmlToMysqlDate($temp);
					if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					else if($xtemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp."'";
					else if($xtemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp."'";
					else if($xtemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
					else if($xtemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Text")
				{
					if($FieldList[$i]["FieldValue"] != "")
					{
						if($temp != "0")
						{
							$j = $WhereList[0]["_count"];
							if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '".$temp."'";
							else if($xtemp == "Like")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '%".$temp."%'";
							$WhereList[0]["_count"] += 1;
						}
					}
					else
					{
						$j = $WhereList[0]["_count"];
						if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '".$temp."'";
						else if($xtemp == "Like")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '%".$temp."%'";
						$WhereList[0]["_count"] += 1;
					}
				}
			}
			
			if(isset($_POST["YY".$FieldList[$i]["FieldName"]]))$temp2 = $_POST["YY".$FieldList[$i]["FieldName"]]; else $temp2 = '';
			if($temp2 != "")
			{
				$ytemp = $_POST["Y".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					$j = $WhereList[0]["_count"];
					if($ytemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp2."'";
					else if($ytemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp2."'";
					else if($ytemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp2."'";
					else if($ytemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
					else if($ytemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
					$WhereList[0]["_count"] += 1;
				}
			}

			$i++;
		}

		$where = "";
		if($WhereList[0]["_count"] > 0)
		{
			$i = 0;
			while($i < $WhereList[0]["_count"])
			{
				$where .= $WhereList[$i]["Where"];
				
				$i++;
				if($i != ($WhereList[0]["_count"]))$where .= " AND ";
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
				
				if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Passenger" 
				OR $_SESSION["USERLEVEL"] == "Single" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management"))
				{
					if($where != "")$where2 = $where." AND ";
					else $where2 = "";
					
					$query = "SELECT * 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND  ".$where2." `Lock` >= 0 ) order by Node";
					$ResultList = FetchDb2($query);
				}
				else $ResultList[0]["_count"] = 0;
				
				$i = 0;

				if($PostField[0] == 0)
				{
					if($PostField[0] == 0)
					{
						$colspan = ($FC-1);
					}
					else
					{
						$colspan = count($PostField);
					}
					$NodeCurrent = -1;
					
					while($i < $ResultList[0]["_count"])
					{
						if($NodeCurrent != $ResultList[$i]["Node"])
						{
							$querytemp = "select * from ".$Transport_Vehicle." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							$aractext = "";
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext .= "ARAÇ: ".$ResultVehicle[$ti]["VNumberPlate"].", ".$ResultVehicle[$ti]["VMark"]." ".$ResultVehicle[$ti]["VModel"]." "
								.$ResultVehicle[$ti]["VModelYear"]." [ ".$ResultVehicle[$ti]["VCapacity1"]." + ".$ResultVehicle[$ti]["VCapacity2"]." ], "
								.$ResultVehicle[$ti]["VDName"]." ".$ResultVehicle[$ti]["VDSirname"]." ".$ResultVehicle[$ti]["VDTelephone"]."<br/>";
								$ti++;
							}
							
							$querytemp = "select * from ".$Transport_Organization." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext .= "ORGANİZASYON: ".$ResultVehicle[$ti]["OrganizationName"]." ".$ResultVehicle[$ti]["ORoute"]."<br/>";
								$ti++;
							}
							
							if($aractext == "")$aractext = "-------------------------------";
							print "<tr class='td1'><td colspan='".$colspan."'>".$aractext."&nbsp;</td></tr>";						
							
							$NodeCurrent = $ResultList[$i]["Node"];
						}
						else
						{
							;
						}
						
						$ResultCount++;
						if(($ResultCount%2) == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						
						$j = 1;
						while($j < $FC)
						{
							if($FieldList[$j]["FieldType"] == "Date")print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$j]["FieldName"]], ".").'</td>';
							else print '<td>'.$ResultList[$i][$FieldList[$j]["FieldName"]].'</td>';
							$j++;
						}
						
						print '</tr>';
	
						$i++;
					}
				}
				else
				{
					if($PostField[0] == 0)
					{
						$colspan = ($FC-1);
					}
					else
					{
						$colspan = count($PostField);
					}
					$NodeCurrent = -1;
					
					while($i < $ResultList[0]["_count"])
					{
						if($NodeCurrent != $ResultList[$i]["Node"])
						{
							$querytemp = "select * from ".$Transport_Vehicle." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							$aractext = "";
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext .= "ARAÇ: ".$ResultVehicle[$ti]["VNumberPlate"].", ".$ResultVehicle[$ti]["VMark"]." ".$ResultVehicle[$ti]["VModel"]." "
								.$ResultVehicle[$ti]["VModelYear"]." [ ".$ResultVehicle[$ti]["VCapacity1"]." + ".$ResultVehicle[$ti]["VCapacity2"]." ], "
								.$ResultVehicle[$ti]["VDName"]." ".$ResultVehicle[$ti]["VDSirname"]." ".$ResultVehicle[$ti]["VDTelephone"]."<br/>";
								$ti++;
							}
							
							$querytemp = "select * from ".$Transport_Organization." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext .= "ORGANİZASYON: ".$ResultVehicle[$ti]["OrganizationName"]." ".$ResultVehicle[$ti]["ORoute"]."<br/>";
								$ti++;
							}
							
							if($aractext == "")$aractext = "-------------------------------";
							print "<tr class='td1'><td colspan='".$colspan."'>".$aractext."&nbsp;</td></tr>";						
							
							$NodeCurrent = $ResultList[$i]["Node"];
						}
						else
						{
							;
						}
						
						$ResultCount++;
						if(($ResultCount%2) == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						
						$itemp = count($PostField);
						$j = 0;
						while($j < $itemp)
						{
							if($FieldList[$PostField[$j]]["FieldType"] == "Date")print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]], ".").'</td>';
							else print '<td>'.$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]].'</td>';
							$j++;
						}
						print '</tr>';
						$i++;
					}
				}
				
			}
		}
		//ORGANIZASYON SORGUSU END
		
		if($PostField[0] == 0)
		{
			$colspan = ($FC-1);
		}
		else
		{
			$colspan = count($PostField);
		}
		
		print '</tbody><tfoot><tr><td align="center" colspan="'.$colspan.'" class="td1">Toplam Kayıt Sayısı '.$ResultCount.'</td></tr></tfoor>';
		print '</table>';
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if(isset($_POST["EXCELREPORT"]) && $_POST["EXCELREPORT"])
	{
		$query = "select * from Mtbf_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		
		$ResultUser[0]["Name"] = "";

		$PostField = $_POST["Field"];
		
		$querystar = "";
		if($PostField[0] == 0)
		{
			$i = 1;
			while($i < $FC)
			{
				$querystar .= $FieldList[$i]["FieldName"];
				if($i != ($FC-1))
				{
					$querystar .= ", ";
				}
				$i++;
			}
		}
		else
		{
			$itemp = count($PostField);
			$i = 0;
			while($i < $itemp)
			{
				$querystar .= $FieldList[$PostField[$i]]["FieldName"];
				if($i != ($itemp-1))
				{
					$querystar .= ", ";
				}
				$i++;
			}
		}

		if(isset($_POST["QuerySave"]))
		{
			if(($_POST["QuerySave"] == 1) AND $_POST["QueryHeader"] != "")
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				$name = $_POST["QueryHeader"];
				$serialize = serialize($_POST);
				$query = "insert into Transport_SavedData (ORGID, USERID, Tree, Node, Date, Time, Type, Name, Data) 
				values ('".$_SESSION["ORGID"]."','".$_SESSION["USRID"]."','".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]."','".$URLPE["PageId"]."','".$date."','".$time."','Report','".$name."','".$serialize."')";
				QueryDb($query);
			}
		}
		
		$i = 1;
		$WhereList[0]["_count"] = 0;
		while($i < $FC)
		{
			$temp = $_POST[$FieldList[$i]["FieldName"]];
			if($temp != "")
			{
				$xtemp = $_POST["X".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					$j = $WhereList[0]["_count"];
					if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					else if($xtemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp."'";
					else if($xtemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp."'";
					else if($xtemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
					else if($xtemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Date")
				{
					$j = $WhereList[0]["_count"];
					$temp = ConvertHtmlToMysqlDate($temp);
					if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					else if($xtemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp."'";
					else if($xtemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp."'";
					else if($xtemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
					else if($xtemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Text")
				{
					if($FieldList[$i]["FieldValue"] != "")
					{
						if($temp != "0")
						{
							$j = $WhereList[0]["_count"];
							if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '".$temp."'";
							else if($xtemp == "Like")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '%".$temp."%'";
							$WhereList[0]["_count"] += 1;
						}
					}
					else
					{
						$j = $WhereList[0]["_count"];
						if($xtemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '".$temp."'";
						else if($xtemp == "Like")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." like '%".$temp."%'";
						$WhereList[0]["_count"] += 1;
					}
				}
			}
			
			$temp2 = $_POST["YY".$FieldList[$i]["FieldName"]];
			if($temp2 != "")
			{
				$ytemp = $_POST["Y".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					$j = $WhereList[0]["_count"];
					if($ytemp == "Equal")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp2."'";
					else if($ytemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp2."'";
					else if($ytemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp2."'";
					else if($ytemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
					else if($ytemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
					$WhereList[0]["_count"] += 1;
				}
			}

			$i++;
		}
		
		$where = "";
		if($WhereList[0]["_count"] > 0)
		{
			$i = 0;
			while($i < $WhereList[0]["_count"])
			{
				$where .= $WhereList[$i]["Where"];
				
				$i++;
				if($i != ($WhereList[0]["_count"]))$where .= " AND ";
			}
		}		
		
		$ExcelRow = "";
		$k = 0;
		foreach ($Shema as $key => $value)
		{
			if($key == $value)
			{
				;
			}
			else
			{
				if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Passenger" 
				OR $_SESSION["USERLEVEL"] == "Single" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management"))
				{
					if($where != "")$where2 = $where." AND ";
					else $where2 = "";
					
					$query = "SELECT Node, ".$querystar." 
							FROM ".$Transport_Passenger." 
							WHERE ((Tree='".$value."' OR Tree='".(-1*$value)."') AND  ".$where2." `Lock` >= 0 ) ";
					$ResultList = FetchDb2($query);
				}
				else $ResultList[0]["_count"] = 0;

				$i = 0;
				if($PostField[0] == 0)
				{
					if($PostField[0] == 0)
					{
						$colspan = ($FC-1);
					}
					else
					{
						$colspan = count($PostField);
					}
					$NodeCurrent = -1;
					
					while($i < $ResultList[0]["_count"])
					{
						if($NodeCurrent != $ResultList[$i]["Node"])
						{
							$querytemp = "select * from ".$Transport_Vehicle." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							$aractext = "";
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext = "ARAÇ: ".$ResultVehicle[$ti]["VNumberPlate"].", ".$ResultVehicle[$ti]["VMark"]." ".$ResultVehicle[$ti]["VModel"]." "
								.$ResultVehicle[$ti]["VModelYear"]." [ ".$ResultVehicle[$ti]["VCapacity1"]." + ".$ResultVehicle[$ti]["VCapacity2"]." ], "
								.$ResultVehicle[$ti]["VDName"]." ".$ResultVehicle[$ti]["VDSirname"]." ".$ResultVehicle[$ti]["VDTelephone"];
								$ti++;
								
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">".$aractext."</Data></Cell></Row>\n";
								$k++;
							}
							
							$querytemp = "select * from ".$Transport_Organization." where Node='".$ResultList[$i]["Node"]."'";
							$ResultOrganization = FetchDb2($querytemp);
							$ti = 0;
							while($ti < $ResultOrganization[0]["_count"])
							{
								$aractext = "ORGANİZASYON: ".$ResultOrganization[$ti]["OrganizationName"]." ".$ResultOrganization[$ti]["ORoute"];
								$ti++;
								
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">".$aractext."</Data></Cell></Row>\n";
								$k++;
							}
							
							$aracorg = $ResultVehicle[0]["_count"] + $ResultOrganization[0]["_count"];
							if($aracorg == 0)
							{
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">-------------------------------</Data></Cell></Row>\n";
								$k++;
							}
							
							$NodeCurrent = $ResultList[$i]["Node"];
						}
						else
						{
							;
						}
					
						$j = 1;
						$ExcelRow .= "<Row>";
						while($j < $FC)
						{
							if($FieldList[$j]["FieldType"] == "Text")$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i][$FieldList[$j]["FieldName"]]."</Data></Cell>\n";
							else if($FieldList[$j]["FieldType"] == "Date")$ExcelRow .= "<Cell ss:StyleID=\"s24\"><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$j]["FieldName"]], ".")."</Data></Cell>\n";
							else if($FieldList[$j]["FieldType"] == "Number")$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$FieldList[$j]["FieldName"]]."</Data></Cell>\n";
							$j++;
						}
						$ExcelRow .= "</Row>";
	
						$i++;
						$k++;
					}
				}
				else
				{
					if($PostField[0] == 0)
					{
						$colspan = ($FC-1);
					}
					else
					{
						$colspan = count($PostField);
					}
					$NodeCurrent = -1;
						
					while($i < $ResultList[0]["_count"])
					{
						if($NodeCurrent != $ResultList[$i]["Node"])
						{
							$querytemp = "select * from ".$Transport_Vehicle." where Node='".$ResultList[$i]["Node"]."'";
							$ResultVehicle = FetchDb2($querytemp);
							$ti = 0;
							$aractext = "";
							while($ti < $ResultVehicle[0]["_count"])
							{
								$aractext = "ARAÇ: ".$ResultVehicle[$ti]["VNumberPlate"].", ".$ResultVehicle[$ti]["VMark"]." ".$ResultVehicle[$ti]["VModel"]." "
								.$ResultVehicle[$ti]["VModelYear"]." [ ".$ResultVehicle[$ti]["VCapacity1"]." + ".$ResultVehicle[$ti]["VCapacity2"]." ], "
								.$ResultVehicle[$ti]["VDName"]." ".$ResultVehicle[$ti]["VDSirname"]." ".$ResultVehicle[$ti]["VDTelephone"];
								$ti++;
								
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">".$aractext."</Data></Cell></Row>\n";
								$k++;
							}
							
							$querytemp = "select * from ".$Transport_Organization." where Node='".$ResultList[$i]["Node"]."'";
							$ResultOrganization = FetchDb2($querytemp);
							$ti = 0;
							while($ti < $ResultOrganization[0]["_count"])
							{
								$aractext = "ORGANİZASYON: ".$ResultOrganization[$ti]["OrganizationName"]." ".$ResultOrganization[$ti]["ORoute"];
								$ti++;
								
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">".$aractext."</Data></Cell></Row>\n";
								$k++;
							}
							
							$aracorg = $ResultVehicle[0]["_count"] + $ResultOrganization[0]["_count"];
							if($aracorg == 0)
							{
								$ExcelRow .= "<Row><Cell ss:MergeAcross=\"".($colspan-1)."\"><Data ss:Type=\"String\">-------------------------------</Data></Cell></Row>\n";
								$k++;
							}
							
							$NodeCurrent = $ResultList[$i]["Node"];
						}
						else
						{
							;
						}
	
						$itemp = count($PostField);
						$j = 0;
						$ExcelRow .= "<Row>";
						while($j < $itemp)
						{
							if($FieldList[$PostField[$j]]["FieldType"] == "Text")$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]]."</Data></Cell>\n";
							else if($FieldList[$PostField[$j]]["FieldType"] == "Date")$ExcelRow .= "<Cell ss:StyleID=\"s24\"><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]], ".")."</Data></Cell>\n";
							else if($FieldList[$PostField[$j]]["FieldType"] == "Number")$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]]."</Data></Cell>\n";
							$j++;
						}
						$ExcelRow .= "</Row>";
						
						$i++;
						$k++;
					}
				}
			}
		}
		//NAKIT AKISI SORGUSU BEGIN
 //header( "content-type: text/xml" );
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xls"');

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
 <Author>Polimore Transport</Author>
  <LastAuthor>Polimore Transport</LastAuthor>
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
		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Yolcu Raporu";
		print
		"
		  <Worksheet ss:Name=\"".$QueryHeader."\">
		  <Table ss:ExpandedColumnCount=\"60\" ss:ExpandedRowCount=\"".($k+2)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
		  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";
			  
		if($PostField[0] == 0)
		{
			{
				$j = 1;
				print "<Row>";
   				print "<Cell ss:MergeAcross=\"59\" ss:StyleID=\"s23\"><Data ss:Type=\"String\">".$QueryHeader."</Data></Cell>\n";
   				print "</Row>";
				print "<Row ss:StyleID=\"s23\">\n";
				while($j < $FC)
				{
					print "<Cell><Data ss:Type=\"String\">".$FieldList[$j]["FieldText"]."</Data></Cell>\n";
					$j++;
				}
				print "</Row>";
			}
		}
		else
		{
			{	
				$itemp = count($PostField);
				$j = 0;
				print "<Row>";
   				print "<Cell ss:MergeAcross=\"".($itemp-1)."\" ss:StyleID=\"s23\"><Data ss:Type=\"String\">".$QueryHeader."</Data></Cell>";
   				print "</Row>";
				print "<Row ss:StyleID=\"s23\">";
				while($j < $itemp)
				{
					print "<Cell><Data ss:Type=\"String\">".$FieldList[$PostField[$j]]["FieldText"]."</Data></Cell>";
					$j++;
				}
				print "</Row>";
			}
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