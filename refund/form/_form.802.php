<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
	//echo ' burası 0.01 R '; //exit();
?>
<?php
	$Refund_User = "Refund_User";
	$Refund_INV = "Refund_INV";

	$FieldList[0]["FieldText"] = "Tümü";
	$FieldList[0]["FieldName"] = "All";
	$FieldList[0]["FieldType"] = "Text";
	
	$FieldList[1]["FieldText"] = "Fatura No";
	$FieldList[1]["FieldName"] = "INVNo";
	$FieldList[1]["FieldType"] = "Number";
	
	$FieldList[2]["FieldText"] = "Müşteri Adı";
	$FieldList[2]["FieldName"] = "INVMusteriAdi";
	$FieldList[2]["FieldType"] = "Text";
	
	$FieldList[3]["FieldText"] = "Fatura Tarihi";
	$FieldList[3]["FieldName"] = "INVFaturaTarihi";
	$FieldList[3]["FieldType"] = "Date";
	
	$FieldList[4]["FieldText"] = "Fatura Saati";
	$FieldList[4]["FieldName"] = "INVFaturaSaati";
	$FieldList[4]["FieldType"] = "Text";
	
	$FieldList[5]["FieldText"] = "Müşteri Çıkış Tarihi";
	$FieldList[5]["FieldName"] = "INVMusteriCikisTarihi";
	$FieldList[5]["FieldType"] = "Date";

	$FieldList[6]["FieldText"] = "Müşteri Çıkış Saati";
	$FieldList[6]["FieldName"] = "INVMusteriCikisSaati";
	$FieldList[6]["FieldType"] = "Text";
	
	$FieldList[7]["FieldText"] = "Uçuş Şirketi";
	$FieldList[7]["FieldName"] = "INVUCSAdi";
	$FieldList[7]["FieldType"] = "Text";
	
	$FieldList[8]["FieldText"] = "Uçuş Kodu";
	$FieldList[8]["FieldName"] = "INVUcusKodu";
	$FieldList[8]["FieldType"] = "Text";
	
	$FieldList[9]["FieldText"] = "Uçuş Tarihi";
	$FieldList[9]["FieldName"] = "INVUcusTarihi";
	$FieldList[9]["FieldType"] = "Date";
	
	$FieldList[10]["FieldText"] = "Uçuş Saati";
	$FieldList[10]["FieldName"] = "INVUcusSaati";
	$FieldList[10]["FieldType"] = "Text";
	
	$FieldList[11]["FieldText"] = "Uçuş Terminali";
	$FieldList[11]["FieldName"] = "INVUcusTerminali";
	$FieldList[11]["FieldType"] = "Text";
	
	$FieldList[12]["FieldText"] = "Uçuş Ülkesi";
	$FieldList[12]["FieldName"] = "INVUcusUlke";
	$FieldList[12]["FieldType"] = "Text";
	
	$FieldList[13]["FieldText"] = "Uçuş Şehri";
	$FieldList[13]["FieldName"] = "INVUcusSehir";
	$FieldList[13]["FieldType"] = "Text";
	
	$FieldList[14]["FieldText"] = "Pasaport No";
	$FieldList[14]["FieldName"] = "INVPasaportNo";
	$FieldList[14]["FieldType"] = "Number";
	
	$FieldList[15]["FieldText"] = "Acenta İsmi";
	$FieldList[15]["FieldName"] = "INVACEAdi";
	$FieldList[15]["FieldType"] = "Text";

	$FieldList[16]["FieldText"] = "Acenta Rehberi";
	$FieldList[16]["FieldName"] = "INVACRAdi";
	$FieldList[16]["FieldType"] = "Text";
	
	$FieldList[17]["FieldText"] = "Alışveriş Rehberi";
	$FieldList[17]["FieldName"] = "INVALRAdi";
	$FieldList[17]["FieldType"] = "Text";
	
	$FieldList[18]["FieldText"] = "Müşteri Oteli";
	$FieldList[18]["FieldName"] = "INVMUOAdi";
	$FieldList[18]["FieldType"] = "Text";
	
	$FieldList[19]["FieldText"] = "Otel Rehberi";
	$FieldList[19]["FieldName"] = "INVOTRAdi";
	$FieldList[19]["FieldType"] = "Text";
	
	$FieldList[20]["FieldText"] = "KDV Matrahı";
	$FieldList[20]["FieldName"] = "INVKdvMatrahi";
	$FieldList[20]["FieldType"] = "Number";

	$FieldList[21]["FieldText"] = "KDV Oranı";
	$FieldList[21]["FieldName"] = "INVKdvOrani";
	$FieldList[21]["FieldType"] = "Number";
	
	$FieldList[22]["FieldText"] = "KDV Tutarı";
	$FieldList[22]["FieldName"] = "INVKdvTutari";
	$FieldList[22]["FieldType"] = "Number";
	
	$FieldList[23]["FieldText"] = "Genel Toplam";
	$FieldList[23]["FieldName"] = "INVGenelToplam";
	$FieldList[23]["FieldType"] = "Number";
	
	$FieldList[24]["FieldText"] = "Ürün Cinsi";
	$FieldList[24]["FieldName"] = "INVURCAdi";
	$FieldList[24]["FieldType"] = "Text";
	
	$FieldList[25]["FieldText"] = "Fatura Onay No";
	$FieldList[25]["FieldName"] = "INVFaturaOnayNo";
	$FieldList[25]["FieldType"] = "Text";
	
	$FieldList[26]["FieldText"] = "Fatura Onay Tarihi";
	$FieldList[26]["FieldName"] = "INVFaturaOnayTarihi";
	$FieldList[26]["FieldType"] = "Date";
	
	$FieldList[27]["FieldText"] = "Fatura Onay Saati";
	$FieldList[27]["FieldName"] = "INVFaturaOnaySaati";
	$FieldList[27]["FieldType"] = "Text";

	$FieldList[28]["FieldText"] = "Fatura Onay Yeri";
	$FieldList[28]["FieldName"] = "INVFaturaOnayYeri";
	$FieldList[28]["FieldType"] = "Text";
	
	$FieldList[29]["FieldText"] = "Fatura Bayi Adı";
	$FieldList[29]["FieldName"] = "INVBayiAdi";
	$FieldList[29]["FieldType"] = "Text";

	$FieldList[30]["FieldText"] = "Fatura Bayi Şubesi";
	$FieldList[30]["FieldName"] = "INVBayiSube";
	$FieldList[30]["FieldType"] = "Text";

	$FieldList[31]["FieldText"] = "Fatura Hata Sayısı";
	$FieldList[31]["FieldName"] = "INVHATSayac";
	$FieldList[31]["FieldType"] = "Number";
	
	$FieldList[32]["FieldText"] = "1. KONTROL";
	$FieldList[32]["FieldName"] = "INVCTRL1";
	$FieldList[32]["FieldType"] = "Number";
	$FieldList[32]["FieldType2"] = "Boolean";
	
	$FieldList[33]["FieldText"] = "2. KONTROL";
	$FieldList[33]["FieldName"] = "INVCTRL2";
	$FieldList[33]["FieldType"] = "Number";
	$FieldList[33]["FieldType2"] = "Boolean";
	
	$FieldList[34]["FieldText"] = "3. KONTROL";
	$FieldList[34]["FieldName"] = "INVCTRL3";
	$FieldList[34]["FieldType"] = "Number";
	$FieldList[34]["FieldType2"] = "Boolean";
	
	$FieldList[35]["FieldText"] = "4. KONTROL";
	$FieldList[35]["FieldName"] = "INVCTRL4";
	$FieldList[35]["FieldType"] = "Number";
	$FieldList[35]["FieldType2"] = "Boolean";
	
	$FieldList[36]["FieldText"] = "BEKLEME";
	$FieldList[36]["FieldName"] = "INVCTRL6";
	$FieldList[36]["FieldType"] = "Number";
	$FieldList[36]["FieldType2"] = "Boolean";
	
	$FieldList[37]["FieldText"] = "HATA";
	$FieldList[37]["FieldName"] = "INVCTRL7";
	$FieldList[37]["FieldType"] = "Number";
	$FieldList[37]["FieldType2"] = "Boolean";
	
	$FieldList[38]["FieldText"] = "İADE";
	$FieldList[38]["FieldName"] = "INVCTRL8";
	$FieldList[38]["FieldType"] = "Number";
	$FieldList[38]["FieldType2"] = "Boolean";
	
	$FieldList[39]["FieldText"] = "ONAY";
	$FieldList[39]["FieldName"] = "INVCTRL9";
	$FieldList[39]["FieldType"] = "Number";
	$FieldList[39]["FieldType2"] = "Boolean";
	
	$FieldList[40]["FieldText"] = "ARŞİV";
	$FieldList[40]["FieldName"] = "INVCTRL10";
	$FieldList[40]["FieldType"] = "Number";
	$FieldList[40]["FieldType2"] = "Boolean";
	
	$FieldList[41]["FieldText"] = "Açıklama";
	$FieldList[41]["FieldName"] = "INVAciklama";
	$FieldList[41]["FieldType"] = "Text";
	
	$FieldList[42]["FieldText"] = 0;
	$FieldList[42]["FieldName"] = 0;
	$FieldList[42]["FieldType"] = 0;
	$FC=42;
	$us;

	//echo ' burası 1.00 R '; //exit();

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
		isset($_SESSION["ORGID"]) &&
		($_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
	)
	{
		$query = "select UID, UCOMPANY, UNAME, ORGID from ".$Refund_User." where ".UserLevelQuery()." order by UCOMPANY, UNAME";
		$ShemaList = FetchDb2($query);
	}

//echo ' burası 1.01 R '; //exit();

	if(isset($_POST["PRINTREPORT"]) || isset($_POST["PRINTEROUT"]) || isset($_POST["EXCELREPORT"]))
	{
		//echo ' burası 1.011 R '; //exit();

		$Shema = $_POST["Shema"];
		$Shema2;
		$Field = $_POST["Field"];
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
			//echo ' burası '.$ShemaList[0]["_count"]; exit();
			$s=0; $s2 = 0;
			while($s < $ShemaList[0]["_count"])
			{
				//$Shema[$s2] = $ShemaList[$s]["UID"];
				$Shema2[$s2] = $ShemaList[$s]["UID"];
				$s++; $s2++;
			}
			unset($Shema); $Shema = $Shema2;
		}
		else if($Shema[0] == '' && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{
			unset($Shema);
		}
		else if($Shema[0] >= 0 && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
		{
			$s=0; $s2 = 1;
			while($s < $ShemaList[0]["_count"])
			{
				$Shema[$s2] = $ShemaList[$s]["UID"];
				$s++; $s2++;
			}
		}

		
		$s=1; $s2 = 1;
		while($s < $FC)
		{
			$Field[$s2] = $FieldList[$s]["FieldText"];
			$s++; $s2++;
		}

		//echo ' burası 1.012 R '; //exit();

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
				//echo ' burası 0.03 R '; //exit();

				$us = unserialize($Data);
				$Shema = $us["Shema"];
				$Field = $us["Field"];

				$s=1;
				while($s < $FC)
				{
					${$FieldList[$s]['FieldName']} = $us[$FieldList[$s]['FieldName']];
					$temp = 'X'.$FieldList[$s]['FieldName'];
					${$temp} = $us['X'.$FieldList[$s]['FieldName']];
					$s++;
				}
			}
			else
			{
				$Shema[0] = 0;
				$Field[0] = 0;
				$QueryHeader = "Fatura Raporu";
			}
		}
		else
		{
			$Shema[0] = 0;
			$Field[0] = 0;
			$QueryHeader = "Fatura Raporu";

			//echo ' burası 0.05 R '; //exit();
		}
	}
	 
	if
	(
		(isset($_SESSION["ORGID"])) && 
		($_SESSION["ORGID"] != 0 && !isset($_POST["PRINTREPORT"]) && !isset($_POST["PRINTEROUT"]) && !isset($_POST["EXCELREPORT"]))
	)
	{
		//echo ' burası 0.06 R '; //exit();

		//print '<link rel="stylesheet" href="javascript/ui.tabs.css" type="text/css" media="print, projection, screen">';
		//print '<script src="javascript/jquery-1.2.1.pack.js" type="text/javascript"></script>';
		//print '<script src="javascript/ui.tabs.js" type="text/javascript"></script>';
		//print
		//'
		//	<script type="text/javascript">
		//		$(function() {
		//			$(\'#container-1 ul\').tabs({ fxFade: true, fxSpeed: \'fast\' });
		//		});
		//	</script>
		//';
		
		echo '<table border="0" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td >';			
	
		print "<table  width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Fatura Raporu' /> Fatura Raporu</strong></legend>";
		
		print '<form method="post" action="" name="form1" id="form1">';
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr>";
		print "<td colspan='2'>";
		print 'Şema Seçimi:<br/><select name="Shema[]" size="5" multiple="multiple">';
		if($Shema[0] == 0) print '<option value="0" selected="selected">Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 0;
		$ShemaTemp = array_count_values ($Shema);
		while($i < $ShemaList[0]["_count"])
		{
			//echo ' burası 0.07 R '; //exit();

			if($ShemaList[$i]["UID"] != "" && $ShemaList[$i]["UID"] != 0)$treenumber = " ( ".utf8_substr($ShemaList[$i]["UCOMPANY"], 0, 40 )." )";
			else $treenumber = "";
			
			if(array_key_exists($ShemaList[$i]["UID"],  $ShemaTemp))
			{
				if(strlen($ShemaList[$i]["UNAME"]) < 20)$temp = $ShemaList[$i]["UNAME"];
				else $temp = utf8_substr($ShemaList[$i]["UNAME"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["UID"].'" selected="selected">'.$temp.$treenumber.'</option>'; 
			}
			else 
			{
				if(strlen($ShemaList[$i]["UNAME"]) < 20)$temp = $ShemaList[$i]["UNAME"];
				else $temp = utf8_substr($ShemaList[$i]["UNAME"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["UID"].'">'.$temp.$treenumber.'</option>';
			}
			$i++;

			//echo ' burası 0.08 R '; //exit();
		}
		print '</select>';
		print "</td>";
		
		print '<td colspan="2" align="left">';

		//echo ' burası 0.09 R '; //exit();

		print 'Gösterilecek Alanlar:<br/><select name="Field[]" size="5" multiple="multiple">';
		if($Field[0] == 0) print '<option value="0" selected="selected">Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 1;
		$FieldTemp = array_count_values ($Field);
		while($i < $FC)
		{
			if(array_key_exists($i,  $FieldTemp)){ print '<option value="'.$i.'" selected="selected">'.$FieldList[$i]["FieldText"].'</option>'; }
			else print '<option value="'.$i.'">'.$FieldList[$i]["FieldText"].'</option>';
			$i++;
		}
		print '</select>';
		print '</td>'; 
		
		//print '<td></td>';
		//print '<td></td>';
		
		print '</tr>';
		print '<tr><td colspan="4" align="right">';
		print "<br/>Rapor Başlığı: <input type='text' name='QueryHeader' size='40' value='".$QueryHeader."' /> ";
		print "Kaydet  (Sorguyu rapor başlığı ile kaydet) <input type='checkbox' name='QuerySave' value='1' /><br/><br/>";
		print '</td></tr>';

		//print '<tr><td colspan="2" align="right">';
		//echo ' burası 0.10 R '; //exit();

		$i = 0; $tabcount=0; $tablimit=21;
		if((($FC-1)% $tablimit) == 0)$index = ($FC-1)/$tablimit;
		else { $index = ($FC-1)/$tablimit;}
		//print '<div id="container-1">';
		//print '<ul>';
		//while($i < $index)
		//{
		//	$i++;
		//	print '<li><a href="#fragment-'.$i.'"><span>Kriter '.$i.'</span></a></li>';
		//}
		//print '</ul>';
				
		$i = 1; $innertabcount=1;
		print '<tr>';
		while($i < $FC)
		{
			if(($tabcount%$tablimit)==0)
			{
				$fragment = $tabcount;
				//echo '<div id="fragment-'.$innertabcount.'"><hr />';
				print '<td colspan="2" align="right">';
				$innertabcount++;
			}
			
			print $FieldList[$i]["FieldText"].": ";
			
			if($FieldList[$i]["FieldType"] == "Number" || $FieldList[$i]["FieldType"] == "Date")
			{
				print "<select name='X".$FieldList[$i]["FieldName"]."'>";
				if((isset($us["X".$FieldList[$i]["FieldName"]])) && $us["X".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["X".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")print '<option value="Equal" selected="selected">Eşit</option>';
					else print '<option value="Equal">Eşit</option>';
					if($temp == "Bigger")print '<option value="Bigger" selected="selected">Büyük</option>';
					else print '<option value="Bigger">Büyük</option>';
					if($temp == "Smaller")print '<option value="Smaller" selected="selected">Küçük</option>';
					else print '<option value="Smaller">Küçük</option>';
					if($temp == "BiggerEqual")print '<option value="BiggerEqual" selected="selected">Büyük ve Eşit</option>';
					else print '<option value="BiggerEqual">Büyük ve Eşit</option>';
					if($temp == "SmallerEqual")print '<option value="SmallerEqual" selected="selected">Küçük ve Eşit</option>';
					else print '<option value="SmallerEqual">Küçük ve Eşit</option>';
				}
				else
				{
					print '<option value="Equal" selected="selected">Eşit</option>';
					print '<option value="Bigger">Büyük</option>';
					print '<option value="Smaller">Küçük</option>';
					print '<option value="BiggerEqual">Büyük ve Eşit</option>';
					print '<option value="SmallerEqual">Küçük ve Eşit</option>';
					
				};
				print '</select>';

				$numbery = "<select name='Y".$FieldList[$i]["FieldName"]."'>";
				if( (isset($us["Y".$FieldList[$i]["FieldName"]])) && $us["Y".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["Y".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")$numbery .= '<option value="Equal" selected="selected">Eşit</option>';
					else $numbery .= '<option value="Equal">Eşit</option>';
					if($temp == "Bigger")$numbery .= '<option value="Bigger" selected="selected">Büyük</option>';
					else $numbery .= '<option value="Bigger">Büyük</option>';
					if($temp == "Smaller")$numbery .= '<option value="Smaller" selected="selected">Küçük</option>';
					else $numbery .= '<option value="Smaller">Küçük</option>';
					if($temp == "BiggerEqual")$numbery .= '<option value="BiggerEqual" selected="selected">Büyük ve Eşit</option>';
					else $numbery .= '<option value="BiggerEqual">Büyük ve Eşit</option>';
					if($temp == "SmallerEqual")$numbery .= '<option value="SmallerEqual" selected="selected">Küçük ve Eşit</option>';
					else $numbery .= '<option value="SmallerEqual">Küçük ve Eşit</option>';
				}
				else
				{
					$numbery .= '<option value="Equal" selected="selected">Eşit</option>';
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
				if( (isset($us["X".$FieldList[$i]["FieldName"]])) && $us["X".$FieldList[$i]["FieldName"]] != "")
				{
					$temp = $us["X".$FieldList[$i]["FieldName"]];
					if($temp == "Equal")print '<option value="Equal" selected="selected">Eşit</option>';
					else print '<option value="Equal">Eşit</option>';
					if($temp == "Like")print '<option value="Like" selected="selected">Benzer</option>';
					else print '<option value="Like">Benzer</option>';
				}
				else
				{
					print '<option value="Equal" selected="selected">Eşit</option>';
					print '<option value="Like">Benzer</option>';
				}
				print '</select>';
			}
			
			if(isset($us[$FieldList[$i]["FieldName"]]))$temp = $us[$FieldList[$i]["FieldName"]];
			else $temp = '';
			
			if(isset($us["YY".$FieldList[$i]["FieldName"]]))$temp2 = $us["YY".$FieldList[$i]["FieldName"]];
			else $temp2 = '';

			if($FieldList[$i]["FieldType"] == "Number")
			{
				if($FieldList[$i]["FieldType"] == "Number")
				{
					print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
					print $numbery;
					print " <input size='10' type='text' name='YY".$FieldList[$i]["FieldName"]."' value='".$temp2."' /><br/>";
				}
				else
				{
					if($FieldList[$i]["FieldValue"] != "")
					{
						$QueryS = "select * from Refund_Values where Label='".$FieldList[$i]["FieldValue"]."' order by Name";
						ReportComboBoxList($QueryS, $FieldList[$i]["FieldName"], $temp, "Value", "Name"); 
						print "<br/>";
					}
					else
					{
						print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
					}
				}
			}
			else if($FieldList[$i]["FieldType"] == "Date")
			{
				if($FieldList[$i]["FieldType"] == "Date")
				{
					print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
					print $numbery; 
					print " <input size='10' type='text' name='YY".$FieldList[$i]["FieldName"]."' value='".$temp2."' /><br/>";
				}
				else
				{
					if($FieldList[$i]["FieldValue"] != "")
					{
						$QueryS = "select * from Refund_Values where Label='".$FieldList[$i]["FieldValue"]."' order by Name";
						ReportComboBoxList($QueryS, $FieldList[$i]["FieldName"], $temp, "Value", "Name");
						print "<br/>";
					}
					else
					{
						print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
					}
				}
			}
			else if($FieldList[$i]["FieldType"] == "Text")
			{
				if($FieldList[$i]["FieldType"] == "Date")
				{
					print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
				}
				else
				{
					if((isset($FieldList[$i]["FieldValue"])) && $FieldList[$i]["FieldValue"] != "")
					{
						$QueryS = "select * from Refund_Values where Label='".$FieldList[$i]["FieldValue"]."' order by Name";
						ReportComboBoxList($QueryS, $FieldList[$i]["FieldName"], $temp, "Value", "Name");
						print "<br/>";
					}
					else
					{
						print " <input size='10' type='text' name='".$FieldList[$i]["FieldName"]."' value='".$temp."' /><br/>";
					}
				}
			}
			$i++;

			if(($tabcount%$tablimit)==($tablimit-1))
			{
				//echo '</div>';
				echo '</td>';
			}
			$tabcount++;
		}
		
		if(($tabcount%$tablimit)!=0)
		{
			//echo '</div>';
		}

		print '</td></tr>';
		
		print '<tr><td colspan="4" align="center">
		<input type="submit" name="PRINTREPORT" value="Ekrana Listele" />
		<input type="submit" name="PRINTEROUT" value="Kurumsal Çıktı" />
		<input type="submit" name="EXCELREPORT" value="Excel (XML) Dosyası" /></td>';
		print "</tr></table>";
		print '</form>';
		

		//echo ' burası 0.11 R '; //exit();

		print "</fieldset>";
		print "</td></tr></table>";
		
		echo '</td>
		  </tr>
		</table>';
	}

	if(isset($_POST["PRINTREPORT"]) || isset($_POST["PRINTEROUT"]))
	{
		//echo ' burası 0.12 R ';
		$query = "select * from Refund_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		
		$ResultUsers[0]["Name"] = "";

		$PostField = $_POST["Field"];
		
		$querystar = "";

		//echo ' burası 0.13 ';

		//print_r($PostField);

		if($PostField[0] == 0)
		{
			$i = 1;
			
			//echo ' burası 0.14 ';

			while($i < $FC)
			{
				//echo ' burası 0.141 ';

				$querystar .= $FieldList[$i]["FieldName"];
				if($i != ($FC-1))
				{
					$querystar .= ", ";
				}
				$i++;
			}

			//echo ' burası 0.15 ';
		}
		else
		{
			//echo ' burası 0.16 ';

		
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

			//echo ' burası 0.17 '.$FC;
			//print_r($PostField);

		}

		//echo ' burası 0.171 ';

		if(isset($_POST["QuerySave"]))
		{
			//echo ' burası 0.18 ';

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

			//echo ' burası 0.19 ';
		}

		//echo ' burası 0.191 ';

		//ORGANIZASYON SORGUSU BEGIN
		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Fatura Raporu";
		print "<table width='100%' cellpadding='0' cellspacing='0'><tr><td>";
		print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Fatura Raporu' /> ".$QueryHeader."</strong></legend>";
		print "<table width='100%' cellpadding='0' cellspacing='1'><tr>";
		
		//echo ' burası 0.192 ';

		if($PostField[0] == 0)
		{
			$i = 1;
			while($i < $FC)
			{
				print '<th class="td1"><strong>'.$FieldList[$i]["FieldText"].'</strong></th>';
				$i++;
			}

			//echo ' burası 0.193 ';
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

			//echo ' burası 0.194 ';
		}
		print '</tr>';
		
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
					if($FieldList[$i]["FieldType2"] == "Boolean")if(($temp+0) > 0)$temp = 1; else $temp = 0;
					$j = $WhereList[0]["_count"];
					if($xtemp == "Equal")
					{
						if($FieldList[$i]["FieldType2"] == "Boolean")
						{
							if($temp > 0)$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
							else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
						}
						else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					}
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
			
			if(isset($_POST['YY'.$FieldList[$i]['FieldName']]))$temp2 = $_POST['YY'.$FieldList[$i]['FieldName']];
			$temp2 = '';

			if($temp2 != "")
			{
				$ytemp = $_POST["Y".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					if($FieldList[$i]["FieldType2"] == "Boolean")if(($temp2+0) > 0)$temp2 = 1; else $temp2 = 0;
					$j = $WhereList[0]["_count"];
					if($ytemp == "Equal")
					{
						if($FieldList[$i]["FieldType2"] == "Boolean")
						{
							if($temp2 > 0)$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
							else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
						}
						else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp2."'";
					}
					else if($ytemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp2."'";
					else if($ytemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp2."'";
					else if($ytemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
					else if($ytemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Date")
				{
					$temp2 = ConvertHtmlToMysqlDate($_POST["YY".$FieldList[$i]["FieldName"]]);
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
				
				if(1)
				{
					if($where != "")$where2 = $where." AND ";
					else $where2 = "";
					
					$query = "SELECT ".$querystar." 
							FROM ".$Refund_INV." 
							WHERE (INVUID='".$value."' AND ".$where2." INVORGID='".$_SESSION["ORGID"]."') ";  
				}
				$ResultList = FetchDb2($query);

				$i = 0;

				if($PostField[0] == 0)
				{
					while($i < $ResultList[0]["_count"])
					{
						$ResultCount++;
						if(($ResultCount%2) == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						
						$j = 1;
						while($j < $FC)
						{
							if($FieldList[$j]["FieldType"] == "Date")print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$j]["FieldName"]], ".").'</td>';
							else if(isset($FieldList[$j]["FieldType2"]) && $FieldList[$j]["FieldType2"] == "Boolean")
							{
								if($ResultList[$i][$FieldList[$j]["FieldName"]] == 0)print '<td>'.$ResultList[$i][$FieldList[$j]["FieldName"]].'</td>';
								else print '<td>1</td>';
							}
							else print '<td>'.$ResultList[$i][$FieldList[$j]["FieldName"]].'</td>';
							$j++;
						}
						
						print '</tr>';
	
						$i++;
					}
				}
				else
				{
					while($i < $ResultList[0]["_count"])
					{	
						$ResultCount++;
						if(($ResultCount%2) == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						
						$itemp = count($PostField);
						$j = 0;
						while($j < $itemp)
						{
							if($FieldList[$PostField[$j]]["FieldType"] == "Date")
							{
								print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]], ".").'</td>';
							}	
							else if(isset($FieldList[$PostField[$j]]['FieldType2']) && $FieldList[$PostField[$j]]['FieldType2'] == "Boolean")
							{
								if($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]] == 0)print '<td>'.$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]].'</td>';
								else print '<td>1</td>';
							}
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
		
		print '<tr><td align="center" colspan="'.$colspan.'" class="td1">Toplam Kayıt Sayısı '.$ResultCount.'</td></tr>';
		print '</table>';
		print "</fieldset>";
		print "</td></tr></table>";
	}
	
	else if(isset($_POST["EXCELREPORT"]))
	{
		$query = "select * from Refund_User where ORGID='".$_SESSION["ORGID"]."'";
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
				$query = "insert into Refund_SavedData (ORGID, USERID, Tree, Node, Date, Time, Type, Name, Data) 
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
					if($FieldList[$i]["FieldType2"] == "Boolean")if(($temp+0) > 0)$temp = 1; else $temp = 0;
					$j = $WhereList[0]["_count"];
					if($xtemp == "Equal")
					{
						if($FieldList[$i]["FieldType2"] == "Boolean")
						{
							if($temp > 0)$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp."'";
							else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp."'";
						}
						else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp."'";
					}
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
			
			if(isset($_POST["YY".$FieldList[$i]["FieldName"]]))$temp2 = $_POST["YY".$FieldList[$i]["FieldName"]];
			else $temp2 = '';

			if($temp2 != "")
			{
				$ytemp = $_POST["Y".$FieldList[$i]["FieldName"]];
				if($FieldList[$i]["FieldType"] == "Number")
				{
					if($FieldList[$i]["FieldType2"] == "Boolean")if(($temp2+0) > 0)$temp2 = 1; else $temp2 = 0;
					$j = $WhereList[0]["_count"];
					if($ytemp == "Equal")
					{
						if($FieldList[$i]["FieldType2"] == "Boolean")
						{
							if($temp2 > 0)$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
							else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
						}
						else $WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." = '".$temp2."'";
					}
					else if($ytemp == "Bigger")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." > '".$temp2."'";
					else if($ytemp == "Smaller")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." < '".$temp2."'";
					else if($ytemp == "BiggerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." >= '".$temp2."'";
					else if($ytemp == "SmallerEqual")$WhereList[$j]["Where"] = $FieldList[$i]["FieldName"]." <= '".$temp2."'";
					$WhereList[0]["_count"] += 1;
				}
				else if($FieldList[$i]["FieldType"] == "Date")
				{
					$temp2 = ConvertHtmlToMysqlDate($_POST["YY".$FieldList[$i]["FieldName"]]);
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
				
				if(1)
				{
					if($where != "")$where2 = $where." AND ";
					else $where2 = "";
					
					$query = "SELECT ".$querystar." 
							FROM ".$Refund_INV." 
							WHERE (INVUID='".$value."' AND ".$where2." INVORGID='".$_SESSION["ORGID"]."') ";
				}
						
				$ResultList = FetchDb2($query);

				$i = 0;
				if($PostField[0] == 0)
				{
					while($i < $ResultList[0]["_count"])
					{
						$j = 1;
						$ExcelRow .= "<Row>";
						while($j < $FC)
						{
							if($FieldList[$j]["FieldType"] == "Text")$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i][$FieldList[$j]["FieldName"]]."</Data></Cell>\n";
							else if($FieldList[$j]["FieldType"] == "Date")$ExcelRow .= "<Cell ss:StyleID=\"s24\"><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$j]["FieldName"]], ".")."</Data></Cell>\n";
							else if($FieldList[$j]["FieldType2"] == "Boolean")
							{
								if($ResultList[$i][$FieldList[$j]["FieldName"]] == 0)$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$FieldList[$j]["FieldName"]]."</Data></Cell>\n";
								else $ExcelRow .= "<Cell><Data ss:Type=\"Number\">1</Data></Cell>\n";
							}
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
					while($i < $ResultList[0]["_count"])
					{	
						$itemp = count($PostField);
						$j = 0;
						$ExcelRow .= "<Row>";
						while($j < $itemp)
						{
							if($FieldList[$PostField[$j]]["FieldName"] == "INVNo")$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]]."</Data></Cell>\n";
							else if($FieldList[$PostField[$j]]["FieldType"] == "Text")$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]]."</Data></Cell>\n";
							else if($FieldList[$PostField[$j]]["FieldType"] == "Date")$ExcelRow .= "<Cell ss:StyleID=\"s24\"><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]], ".")."</Data></Cell>\n";
							else if(isset($FieldList[$PostField[$j]]["FieldType2"]) && $FieldList[$PostField[$j]]["FieldType2"] == "Boolean")
							{
								if($ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]] == 0)$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i][$FieldList[$PostField[$j]]["FieldName"]]."</Data></Cell>\n";
								else $ExcelRow .= "<Cell><Data ss:Type=\"Number\">1</Data></Cell>\n";
							}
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
if($_POST["QueryHeader"] != "")$xmlfilename = $_POST["QueryHeader"];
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
		if($_POST["QueryHeader"] != "")$QueryHeader = $_POST["QueryHeader"];
		else $QueryHeader = "Fatura Raporu";
		print
		"
		  <Worksheet ss:Name=\"".$QueryHeader."\">
		  <Table ss:ExpandedColumnCount=\"".($FC-1)."\" ss:ExpandedRowCount=\"".($k+2)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
		  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";
			  
		if($PostField[0] == 0)
		{
			{
				$j = 1;
				print "<Row>";
   				print "<Cell ss:MergeAcross=\"".($FC-2)."\" ss:StyleID=\"s23\"><Data ss:Type=\"String\">".$QueryHeader."</Data></Cell>\n";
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