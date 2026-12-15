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
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";

	if($_SESSION["ORGID"] != 0 && 
	($_SESSION["ORGID"] == $_SESSION["USRID"]
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management"))
	{
		$query = "select t1.Tree, t1.Name, t2.ORGID from ".$Mtbf_Tree." AS t1, ".$Mtbf_User." AS t2 where ( t1.User = t2.UID AND  t1.Tree < 0 AND t2.ORGID='".$_SESSION["ORGID"]."')";
		$ShemaList = FetchDb2($query);
	}
	else if($_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != $_SESSION["USRID"])
	{
		$query = "select * from Mtbf_Tree where (Tree < 0 AND User='".$_SESSION["USRID"]."')";
		$ShemaList = FetchDb2($query);
	}


	if(isset($_POST["PRINTREPORT"]) || isset($_POST["EXCELREPORT"]))
	{
		$DateStart = $_POST["DateStart"];
		$DateEnd = $_POST["DateEnd"];
		$DoAmount = $_POST["DoAmount"];
		$Shema = $_POST["Shema"];

		if($DoAmount == 1){$DoAmount1 = " checked "; $DoAmount2 = "";}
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
	}
	else
	{
		$DateStart = date("d.m.Y");
		$DateEndDay = date("d");
		$DateEndMonth = date("m");
		$DateEndYear = date("Y");
		$DoAmount = 1;
		
		$DateEndDay += 1;
		if($DateEndDay < 10)$DateEndDay = "0".$DateEndDay;
		 
		if($DateEndDay == 31)
		{
			$DateEndDay = "01";
			if($DateEndMonth == 12)
			{
				$DateEndMonth = "01";
				$DateEndYear += 1; 
			}
		}
		
		$DateEnd = $DateEndDay.".".$DateEndMonth.".".$DateEndYear;
		$Shema[0] = 0;

		if($DoAmount == 1){$DoAmount1 = " checked "; $DoAmount2 = "";}
		else{$DoAmount1 = ""; $DoAmount2 = " checked ";}

	}
	 
	if($_SESSION["ORGID"] != 0 && !isset($_POST["PRINTREPORT"]) && !isset($_POST["EXCELREPORT"]))
	{
		echo '<table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
		  <tr> 
			<td>';			
	
		print "<table cellpadding='0'  width='100%'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."money.gif' width='16' height='16' border='0' align='absmiddle'> Nakit Akışı Parametreleri</strong></legend>";
		
		print '<form action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "blank", $URLPE["PageId"]).'" target="_blank" method="POST">';
		print "<table  width='100%'><tr>";
		print "<td>";
		print 'Şema Seçimi:<br/><select name="Shema[]" size="5" multiple>';
		if($Shema[0] == 0) print '<option value="0" selected>Tümü</option>';
		else print '<option value="0">Tümü</option>';
		$i = 0;
		$ShemaTemp = array_count_values ($Shema);
		while($i < $ShemaList[0]["_count"])
		{
			if(array_key_exists($ShemaList[$i]["Tree"],  $ShemaTemp))
			{
				if(strlen($ShemaList[$i]["Name"]) < 20)$temp = $ShemaList[$i]["Name"];
				else $temp = utf8_substr($ShemaList[$i]["Name"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["Tree"].'" selected>'.$temp.'</option>';
			}
			else 
			{
				if(strlen($ShemaList[$i]["Name"]) < 20)$temp = $ShemaList[$i]["Name"];
				else $temp = utf8_substr($ShemaList[$i]["Name"],0,20)."...";
				print '<option value="'.$ShemaList[$i]["Tree"].'">'.$temp.'</option>';
			}
			$i++;
		}
		
		print '</select>';
		print "</td>";
		print '<td>Başlanğıç Tarihi:<br/><input name="DateStart" type="text" id="DateStart" value="'.$DateStart.'" size="8"></td>';
		print '<td>Bitiş Tarihi:<br/><input name="DateEnd" type="text" id="DateEnd" value="'.$DateEnd.'" size="8"></td>';
		print '<td> Tarih Türü:<br/>';
		
		print '<select name="paymentdate" id="paymentdate">';
		print '<option value="0">Tarih Türü Seçiniz';
		print '</option>';
		print '<option value="1">İşlem Tarihi';
		print '</option>';
		print '<option value="2">Taksit Tarihi';
		print '</option>';
		print '</select>';
		
		print '<br/>';
		print 'Yolcu Statüsü:<br/>';
		if(!isset($pstatus))$pstatus = '0';
			$QueryS = "select * from Transport_Values where Label='PSTATUS' Order by Name";
			//ComboBoxList($QueryS, "pstatus", '0', "Value", "Name");
			ListBox($QueryS, "pstatus", '0', "Value", "Name");
		print '<br/>';
		print 'Sözleşme Türü:<br/>';
		if(!isset($paymenttype))$paymenttype = '0';
			$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE' Order by Name";
			ComboBoxList($QueryS, "paymenttype1", '0', "Value", "Name");
		print '<br/>';
		print 'Ödeme Türü:<br/>';
		if(!isset($paymenttype))$paymenttype = '0';
			$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE2' Order by Name";
			ListBox($QueryS, "paymenttype", '0', "Value", "Name");
		print '</td>';
		print '<td>';
			
			print '<br/>';
		print '<input type="radio" name="DoAmount" value="1" '.$DoAmount1.'>
				Gerçekleşmiş';
		
		print '<br/>';
		print '<input type="radio" name="DoAmount" value="2" '.$DoAmount2.'>
		Gerçekleşmemiş<br/>
		<input type="radio" name="DoAmount" value="3" '.''.'>
				Kalan Miktar (Bakiye)<br/><br/><br/><br/>';
		print '<input type="checkbox" name="Other1" value="1" />
				Dış Uygulamaya Aktar<br/>';
		print '<input type="checkbox" name="Other2" value="1" />
				Cari Olarak Aktar';		
		print '<br/></td>';
		print '</tr><tr>';
		print '<td colspan="4" align="center"><input type="submit" name="PRINTREPORT" value="Nakit Akışını Listele">
		<br/><br/><input type="submit" name="EXCELREPORT" value="Excel/XML Listesi"></td>';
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

		$k = 0;
		while($k < $ResultUsers[0]["_count"])
		{
			$ResultUser[$ResultUsers[$k]["UID"]]["Name"] = $ResultUsers[$k]["UNAME"]." ".$ResultUsers[$k]["USIRNAME"];
			$ResultUser[$ResultUsers[$k]["UID"]]["e-mail"] = $ResultUsers[$k]["UIN"];
			$k++;
		}
		
		$NAKIT = 0;
		$KREDIKARTI = 0;
		$TOPLAMODEME = 0;
		$TOPLAMODENECEK = 0;
		
		//NAKIT AKISI SORGUSU BEGIN
		print "<table cellpadding='0' width='100%'><tr><td>";
		print "<fieldset><legend><strong><img src='".$template."money.gif' width='16' height='16' border='0' align='absmiddle'> Nakit Akışı Listesi</strong></legend>";
		print '<table width="100%"><thead><tr>';
		print '<th class="td1"><strong>Referans No</strong></th>';
		print '<th class="td1"><strong>Ödemeyi Yapan</strong></th>';
		print '<th class="td1"><strong>Yolcu</strong></th>';
		print '<th class="td1"><strong>T.C. Kimlik</strong></th>';
		print '<th class="td1"><strong>Telefon</strong></th>';
		print '<th class="td1"><strong>Yolcu Statüsü</strong></th>';
		print '<th class="td1"><strong>Sözleşme Türü</strong></th>';
		print '<th class="td1"><strong>Tahsilatı Yapan</strong></th>';
		if($DoAmount ==1 || $DoAmount == 2)
		{
			print '<th class="td1"><strong>Tahsilat Tarihi</strong></th>';
			print '<th class="td1"><strong>Ödeme Türü</strong></th>';
			print '<th class="td1"><strong>Ödemenin Aktarıldığı Hesap</strong></th>';
			print '<th class="td1"><strong>Taksit Sayısı</strong></th>';
			print '<th class="td1"><strong>Taksit Tarihi</strong></th>';
			print '<th class="td1"><strong>Taksit Miktarı</strong></th>';
			print '<th class="td1"><strong>Ödenen Tutar</strong></th>';
		}
		else if($DoAmount == 3)
		{
			print '<th class="td1"><strong>Bitiş Tarihi</strong></th>';
			print '<th class="td1"><strong>Toplam Ödenecek</strong></th>';
			print '<th class="td1"><strong>Toplam Ödenen</strong></th>';
			print '<th class="td1"><strong>Toplam Kalan</strong></th>';
		}

		print '</thead><tbody></tr>';

		foreach ($Shema as $key => $value)
		{
			$rowtitlequery = "select Name from Mtbf_Tree where Node='".(-1)*$value."'";
			$rowtitleresult = FetchDb($rowtitlequery);
			
			$roworgquery = "select OrganizationName from Transport_Organization where Tree='".(-1)*$value."' AND ORGID='".$_SESSION["ORGID"]."'";
			$roworgresult = FetchDb($roworgquery);
			
			$Date1 = ConvertHtmlToMysqlDate($DateStart);
			$Date2 = ConvertHtmlToMysqlDate($DateEnd);
			if($key == $value)
			{
				;
			}
			else if($DoAmount ==1 || $DoAmount == 2 || $DoAmount == 3)
			{
				if($_POST["paymentdate"] != "0")
				{
					if($_POST["paymentdate"] == "2")
					{
						$wheredate = " AND t2.PDate>='".$Date1."' AND t2.PDate<='".$Date2." '";
					}
					else
					{
						$wheredate = " AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2." '";
					}
				}
				else
				{
					$wheredate = " AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2." '";
				}
				
				if($DoAmount == 3)
				{
					$wheredate = " AND ((t1.GFDate>='".$Date1."' AND t1.GFDate<='".$Date2."') OR (t1.RFDate>='".$Date1."' AND t1.RFDate<='".$Date2."')) ";
				}
				
				if($_POST["pstatus"] != NULL)
				{
					$templist = $_POST["pstatus"];
					$templistc = 0;
					$templistf = 0;
					$wherestatus = "";
					foreach($templist as $key3 => $value3)
					{
						if($value3 == '0')
						{
							$templistc = 1;
						}
						
						if($templistf == 0)
						{
							$templistf = 1;
							$wherestatus .= "(t1.PStatus like '".$value3."'";
						}
						else
						{
							$wherestatus .= " OR t1.PStatus like '".$value3."'";
						}
					}

					$wherestatus = " AND ".$wherestatus.") ";
					if($templistc == 1)$wherestatus = "";
				}
				else
				{
					$wherestatus = "";
				}
				
				if($_POST["paymenttype"] != NULL)
				{
					$templist = $_POST["paymenttype"];
					$templistc = 0;
					$templistf = 0;
					$wherepayment = "";
					foreach($templist as $key3 => $value3)
					{
						if($value3 == '0')
						{
							$templistc = 1;
						}
						
						if($templistf == 0)
						{
							$templistf = 1;
							$wherepayment .= "(t2.PPaymentType like '".$value3."'";
						}
						else
						{
							$wherepayment .= " OR t2.PPaymentType like '".$value3."'";
						}
					}

					$wherepayment = " AND ".$wherepayment.") ";
					if($templistc == 1)$wherepayment = "";
				}
				else
				{
					$wherepayment = "";
				}
				
				if($_POST["paymenttype1"] != "0")
				{
					$wherepayment2 = " AND t1.PPaymentType like '".$_POST["paymenttype1"]."' ";
				}
				else
				{
					$wherepayment2 = "";
				}
				
				/*
				if($DoAmount == 1)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=1 OR t2.PCancel=1) ".$wherepayment." ".$wherepayment2." ".$wherestatus.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 2)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=0 AND t2.PCancel=0) ".$wherepayment2." ".$wherestatus.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 3)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.GFDate, t1.RFDate, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID
							AND t1.Lock >= 0 ".$wherepayment2." ".$wherestatus." ".$wheredate.") order by t2.PassengerID, t2.POrder";
				}
				*/

				if($DoAmount == 1)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=1 OR t2.PCancel=1)) order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 2)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=0 AND t2.PCancel=0)) order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 3)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.GFDate, t1.RFDate, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID
							AND t1.Lock >= 0 ".$wheredate.") order by t2.PassengerID, t2.POrder";
				}


				//echo ' <br />burası '.$query.' <br />';
				$ResultList = FetchDb2($query);

				
				
				if($DoAmount ==1 || $DoAmount == 2)
				{
					if($ResultList[0]["_count"] > 0)print "<tr><td colspan='15' class='td2'>".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</td></tr>";
					
					$i = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
						
						if($i%2 == 0)print '<tr class="td5">';
						else print '<tr class="td2">';
						print '<td>'.$ResultList[$i]["PassengerID"].'</td>';
						print '<td>'.$ResultList[$i]["Name2"].' '.$ResultList[$i]["Sirname2"].'</td>';
						print '<td>'.$ResultList[$i]["PName"].' '.$ResultList[$i]["PSirname"].'</td>';
						print '<td>'.$ResultList[$i]["PSSN"].'</td>';
						print '<td>'.$telephone.'</td>';
						print '<td>'.$ResultList[$i]["PStatus"].'</td>';
						print '<td>'.$ResultList[$i]["PPaymentType"].'</td>';
						print '<td>'.$ResultUser[$ResultList[$i]["UID"]]["Name"].'</td>';
						print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".").'</td>';
						print '<td>'.$ResultList[$i]["PType2"].'</td>';
						print '<td>'.$ResultList[$i]["CBNo"].'</td>';
						if($ResultList[$i]["POrder"] == 0)print '<td>Peşinat</td>';
						else
						{
							if($ResultList[$i]["PCheck"])print '<td>'.$ResultList[$i]["POrder"].'. Taksit</td>';
							else if($ResultList[$i]["PCancel"])print '<td>'.$ResultList[$i]["POrder"].'. Mazeret</td>';
							else print '<td>'.$ResultList[$i]["POrder"].'. Taksit</td>';
						}
						print '<td>'.ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".").'</td>';
						print '<td align="right">'.$ResultList[$i]["PPayment"].' '.$_LANG["MoneyUnit"].'</td>';
						print '<td align="right">'.$ResultList[$i]["PAmount"].' '.$_LANG["MoneyUnit"].'</td>';
						print '</tr>';
	
						if($ResultList[$i]["PType2"] != "")
						{
							//if(isset($NAKITLIST));
							//else $NAKITLIST = '';

							if( !isset ($NAKITLIST[$ResultList[$i]["PType2"]]))$NAKITLIST[$ResultList[$i]["PType2"]] = 0;
							$NAKITLIST[$ResultList[$i]["PType2"]] += $ResultList[$i]["PAmount"];
						}
						else $NAKITLIST["Belirsiz"] += $ResultList[$i]["PAmount"];
						
						$TOPLAMODEME += $ResultList[$i]["PAmount"];
						$TOPLAMODENECEK += $ResultList[$i]["PPayment"];
						$i++;
					}
				}
				else if($DoAmount == 3)
				{
					if($ResultList[0]["_count"] > 0)print "<tr><td colspan='12' class='td2'>".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</td></tr>";
					
					if($ResultList[0]["_count"] > 0)
					{
						$sozlesmeno = $ResultList[0]["PassengerID"];
						$TD1 = $ResultList[0]["PDate"];
						$TD2 = $ResultList[0]["PDate"];
					}
					else
					{
						$sozlesmeno = 0;
						$TD1 = "";
						$TD2 = "";
					}
					$i = 0;
					$T = 0;
					$TA = 0;
					$K = 0;
					$m = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
						
						if($sozlesmeno != $ResultList[$i]["PassengerID"])
						{
							$TDTEMP1 = $TD1;
							$TDTEMP2 = $TD2;
							$TD1 = $ResultList[$i]["PDate"];
							$TD2 = $ResultList[$i]["PDate"];
							$sozlesmeno = $ResultList[$i]["PassengerID"];
							if($m%2 == 0){ print '<tr class="td5">'; $m++;}
							else { print '<tr class="td2">'; $m++;}
							print '<td>'.$ResultList[($i-1)]["PassengerID"].'</td>';
							print '<td>'.$ResultList[($i-1)]["Name2"].' '.$ResultList[($i-1)]["Sirname2"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PName"].' '.$ResultList[($i-1)]["PSirname"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PSSN"].'</td>';
							print '<td>'.$telephone.'</td>';
							print '<td>'.$ResultList[($i-1)]["PStatus"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PPaymentType"].'</td>';
							print '<td>'.$ResultUser[$ResultList[($i-1)]["UID"]]["Name"].'</td>';
							print '<td>'.ConvertMysqlToHtmlDate($TDTEMP2, ".").'</td>';
							//$T = ($T - $K);
							print '<td align="right">'.($T).' '.$_LANG["MoneyUnit"].'</td>';
							print '<td align="right">'.($TA).' '.$_LANG["MoneyUnit"].'</td>';
							print '<td align="right">'.($T-$TA).' '.$_LANG["MoneyUnit"].'</td>';
							print '</tr>';

							$TOPLAMODEME += $TA;
							$TOPLAMODENECEK += $T;
							$T = 0;
							$TA = 0;
							$K = 0;
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
									
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
									
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{  
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						else
						{
							$TD2 = $ResultList[$i]["PDate"];
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}

						$i++;
					}
						if($ResultList[0]["_count"] > 0)
						{
							if($ResultList[($i-1)]["PTelephone2"] != "")$telephone = $ResultList[($i-1)]["PTelephone2"];
							else if($ResultList[($i-1)]["PTelephone1"] != "")$telephone = $ResultList[($i-1)]["PTelephone1"];
							else if($ResultList[($i-1)]["PTelephone3"] != "")$telephone = $ResultList[($i-1)]["PTelephone3"];
							else $telephone = "";
						
							if($m%2 == 0){ print '<tr class="td5">'; $m++;}
							else { print '<tr class="td2">'; $m++;}
							print '<td>'.$ResultList[($i-1)]["PassengerID"].'</td>';
							print '<td>'.$ResultList[($i-1)]["Name2"].' '.$ResultList[($i-1)]["Sirname2"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PName"].' '.$ResultList[($i-1)]["PSirname"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PSSN"].'</td>';
							print '<td>'.$telephone.'</td>';
							print '<td>'.$ResultList[($i-1)]["PStatus"].'</td>';
							print '<td>'.$ResultList[($i-1)]["PPaymentType"].'</td>';
							print '<td>'.$ResultUser[$ResultList[($i-1)]["UID"]]["Name"].'</td>';
							print '<td>'.ConvertMysqlToHtmlDate($TD2, ".").'</td>';
							//$T = ($T - $K);
							print '<td align="right">'.($T).' '.$_LANG["MoneyUnit"].'</td>';
							print '<td align="right">'.($TA).' '.$_LANG["MoneyUnit"].'</td>';
							print '<td align="right">'.($T-$TA).' '.$_LANG["MoneyUnit"].'</td>';
							print '</tr>';
							$TOPLAMODEME += $TA;
							$TOPLAMODENECEK += $T;
						}
				}
				
			}
		}
		//NAKIT AKISI SORGUSU END
		if($DoAmount ==3)
		{
			print '</tbody><tfoot><tr><td align="center" colspan="12" class="td1">
			Toplam Ödenmesi Gereken = '.$TOPLAMODENECEK.' '.$_LANG["MoneyUnit"].', Toplam Ödenen = '.$TOPLAMODEME.' '.$_LANG["MoneyUnit"].', Toplam Kalan = '.($TOPLAMODENECEK-$TOPLAMODEME).' '.$_LANG["MoneyUnit"].'</td></tr></tfoot>';
		}
		else
		{
			$NAKITLER = "";
			if(isset($NAKITLIST) && $NAKITLIST != "")
			{
				
				foreach($NAKITLIST as $key => $value)
				{
					$NAKITLER .= $key." = ".$value." ".$_LANG["MoneyUnit"]." "; 
				}
			}
			print '</tbody><tfoot><tr><td align="center" colspan="15" class="td1">'.$NAKITLER.'<br/>
			Toplam Ödenmesi Gereken = '.$TOPLAMODENECEK.' '.$_LANG["MoneyUnit"].', Toplam Ödenen = '.$TOPLAMODEME.' '.$_LANG["MoneyUnit"].'</td></tr></tfoot>';
		}
		print '</table>';
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if(isset($_POST["EXCELREPORT"]) && $_POST["EXCELREPORT"] != '')
	{
		$query = "select * from Mtbf_User where ORGID='".$_SESSION["ORGID"]."'";
		$ResultUsers = FetchDb2($query);
		
		$ResultUser[0]["Name"] = "";
		
		$k = 0;
		while($k < $ResultUsers[0]["_count"])
		{
			$ResultUser[$ResultUsers[$k]["UID"]]["Name"] = $ResultUsers[$k]["UNAME"]." ".$ResultUsers[$k]["USIRNAME"];
			$ResultUser[$ResultUsers[$k]["UID"]]["e-mail"] = $ResultUsers[$k]["UIN"];
			$k++;
		}
		
		$ExcelRow = "";
		$k = 0;

		foreach ($Shema as $key => $value)
		{
			$rowtitlequery = "select Name from Mtbf_Tree where Node='".(-1)*$value."'";
			$rowtitleresult = FetchDb($rowtitlequery);
			
			$roworgquery = "select OrganizationName from Transport_Organization where Tree='".(-1)*$value."' AND ORGID='".$_SESSION["ORGID"]."'";
			$roworgresult = FetchDb($roworgquery);
		
			$Date1 = ConvertHtmlToMysqlDate($DateStart);
			$Date2 = ConvertHtmlToMysqlDate($DateEnd);
			if($key == $value)
			{
				;
			}
			else
			{
				if($_POST["paymentdate"] != "0")
				{
					if($_POST["paymentdate"] == "2")
					{
						$wheredate = " AND t2.PDate>='".$Date1."' AND t2.PDate<='".$Date2." '";
					}
					else
					{
						$wheredate = " AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2." '";
					}
				}
				else
				{
					$wheredate = " AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2." '";
				}
				
				if($DoAmount == 3)
				{
					$wheredate = " AND ((t1.GFDate>='".$Date1."' AND t1.GFDate<='".$Date2."') OR (t1.RFDate>='".$Date1."' AND t1.RFDate<='".$Date2."')) ";
				}
				
				if($_POST["pstatus"] != NULL)
				{
					$templist = $_POST["pstatus"];
					$templistc = 0;
					$templistf = 0;
					$wherestatus = "";
					foreach($templist as $key3 => $value3)
					{
						if($value3 == '0')
						{
							$templistc = 1;
						}
						
						if($templistf == 0)
						{
							$templistf = 1;
							$wherestatus .= "(t1.PStatus like '".$value3."'";
						}
						else
						{
							$wherestatus .= " OR t1.PStatus like '".$value3."'";
						}
					}

					$wherestatus = " AND ".$wherestatus.") ";
					if($templistc == 1)$wherestatus = "";
				}
				else
				{
					$wherestatus = "";
				}
				
				if($_POST["paymenttype"] != NULL)
				{
					$templist = $_POST["paymenttype"];
					$templistc = 0;
					$templistf = 0;
					$wherepayment = "";
					foreach($templist as $key3 => $value3)
					{
						if($value3 == '0')
						{
							$templistc = 1;
						}
						
						if($templistf == 0)
						{
							$templistf = 1;
							$wherepayment .= "(t2.PPaymentType like '".$value3."'";
						}
						else
						{
							$wherepayment .= " OR t2.PPaymentType like '".$value3."'";
						}
					}

					$wherepayment = " AND ".$wherepayment.") ";
					if($templistc == 1)$wherepayment = "";
				}
				else
				{
					$wherepayment = "";
				}
				
				if($_POST["paymenttype1"] != "0")
				{
					$wherepayment2 = " AND t1.PPaymentType like '".$_POST["paymenttype1"]."' ";
				}
				else
				{
					$wherepayment2 = "";
				}
				
				if(isset($_POST["Other1"]))$Others = 1;
				else $Others = 0;
				
				if(isset($_POST["Other2"]))$Others2 = 1;
				else $Others2 = 0;
				
				if($DoAmount == 1)
				{
					if($Others AND ($_POST["paymenttype1"] == "Kredi Kartı" || $_POST["paymenttype1"] == "Mailorder"))
					{
						$whereorder = "PassengerID, POrder";
					}
					else
					{
						$whereorder = "t2.PName, t2.POrder";
					}
					
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t1.GFDate, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t1.PInstalment, t1.PTaxs, t2.PName as Name2,  t2.Node as NodeCOA, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=1 OR t2.PCancel=1) ".$wherepayment." ".$wherepayment2." ".$wherestatus.") order by ".$whereorder;
				}
				else if($DoAmount == 2)
				{
					if($Others AND ($_POST["paymenttype1"] == "Kredi Kartı" || $_POST["paymenttype1"] == "Mailorder"))
					{
						$whereorder = "PassengerID, POrder";
					}
					else
					{
						$whereorder = "t2.PName, t2.POrder";
					}
					
					$query = "SELECT t1.ID, t1.PSSN, t1.PStatus, t1.GFDate, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t1.PInstalment, t1.PTaxs, t2.PName as Name2, t2.Node as NodeCOA, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID ".$wheredate."
							AND t1.Lock >= 0 AND (t2.PCheck=0 AND t2.PCancel=0) ".$wherepayment2." ".$wherestatus.") order by ".$whereorder;
				}
				else if($DoAmount == 3)
				{
					$query = "SELECT t1.ID, t1.PSSN, t1.GFDate, t1.RFDate, t1.PStatus, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t1.PInstalment, t1.PTaxs, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3, t2.PAddress
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID
							AND t1.Lock >= 0 ".$wherepayment2." ".$wherestatus." ".$wheredate.") order by t2.PassengerID, t2.POrder";
				}
						
				$ResultList = FetchDb2($query);

				if(($DoAmount == 1 || $DoAmount == 2) AND !$Others)
				{
					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<Row><Cell ss:MergeAcross=\"11\"><Data ss:Type=\"String\">".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</Data></Cell></Row>\n";
						$k++;
					}
					
					$i = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
					
						$ExcelRow .= "<Row>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PassengerID"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["Name2"]." ".$ResultList[$i]["Sirname2"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PName"]." ".$ResultList[$i]["PSirname"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PSSN"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$telephone."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PStatus"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PPaymentType"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultUser[$ResultList[$i]["UID"]]["Name"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["PType2"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["CBNo"]."</Data></Cell>";
						if($ResultList[$i]["POrder"] == 0)$ExcelRow .= "<Cell><Data ss:Type=\"String\">Peşinat</Data></Cell>";
						else
						{
							if($ResultList[$i]["PCheck"])$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["POrder"].". Taksit</Data></Cell>";
							else if($ResultList[$i]["PCancel"])$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["POrder"].". Mazeret</Data></Cell>";
							else $ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[$i]["POrder"].". Taksit</Data></Cell>";
						}
						$ExcelRow .= "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".")."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i]["PPayment"]."</Data></Cell>";
						$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".$ResultList[$i]["PAmount"]."</Data></Cell>";
						$ExcelRow .= "</Row>";
	
						$i++;
						$k++;
					}
				}
				else if(($DoAmount == 1 || $DoAmount == 2) AND $Others AND ($_POST["paymenttype1"] == "Kredi Kartı"))
				{ // XML KREDİ KARTI ÖDEMELERİ
					$ExcelRow .= "<?phpxml version='1.0' encoding='iso-8859-9'?>\n<ARP_VOUCHERS>\n";
					$ExcelRowTemp = "";
					$ExcelRowCtrl = $ResultList[0]["PassengerID"];
					$ExcelRowTotal = 0;
					$i = 0;
					$innercount = 0;
					while($i < $ResultList[0]["_count"])
					{
						if(1)
						{
							$XXX = $ResultList[$i]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[$i]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID, OrganizationName from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[$i]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
							
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($ResultList[$i]["GFDate"],2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[$i]["PPaymentType"] == "Kredi Kartı" OR $ResultList[$i]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							$XX8 = $ResultList[$i]["PInstalment"];
							$XX9 = ($XX7 - ($XX7 * $ResultList[$i]["PTaxs"]/100));
							$XX10 = ($XX7 * $ResultList[$i]["PTaxs"]/100);
							if($XX8 != 0)$XX11 = $XX9/$XX8;
							else $XX11 = 0;
							$XX12 = $ResultList[$i]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							$XX14 = $resultscname["OrganizationName"];
							$XX15 = $ResultList[$i]["PAmount"];
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$sql = "select * from Transport_COA where Node='".$ResultList[$i]["NodeCOA"]."'";
							$resultp1 = FetchDb($sql);
							
							$XX16 = $resultp1["P3"];
							$XX17 = $resultp1["P4"];
							
							if($ResultList[$i]["POrder"] == 0)$XX18 = "PEŞİNAT";
							else $XX18 = "TAHSİLAT";
							
							if(($ResultList[$i]["PAmount"] > 0))
							{
							$innercount++;
							$ExcelRowTemp .= "
										          <PAYMENT>
										            <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".")."</DATE>
										            <MODULENR>5</MODULENR>
										            <SIGN>1</SIGN>
										            <TRCODE>70</TRCODE>
										            <TOTAL>".$XX15."</TOTAL>
										            <PROCDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</PROCDATE>
										            <TRRATE>1</TRRATE>
										            <MODIFIED>1</MODIFIED>
										            <DATA_REFERENCE>0</DATA_REFERENCE>
										            <DISCOUNT_DUEDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".")."</DISCOUNT_DUEDATE>
										            <PAY_NO>".$innercount."</PAY_NO>
										            <BANK_PAY_DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</BANK_PAY_DATE>
										            <BANKACC_CODE>".$XX16."</BANKACC_CODE>
										            <PAYMENT_TYPE>4</PAYMENT_TYPE>
										            <DISCTRLIST></DISCTRLIST>
										            <DISCTRDELLIST>4</DISCTRDELLIST>
										            <NET_TOTAL>".$ResultList[$i]["PAmount"]."</NET_TOTAL>
										            <REPAYPLN_APPLIED>1</REPAYPLN_APPLIED>
										            <REPAYPLAN_CODE>".$XX16."-1".$XX4."</REPAYPLAN_CODE>
										            <POS_TERMINAL_NUMBER> </POS_TERMINAL_NUMBER>
										          </PAYMENT>
							";
							$ExcelRowTotal += $ResultList[$i]["PAmount"];
							
							}
							
							if(($ExcelRowCtrl != $ResultList[($i+1)]["PassengerID"]))
							{
							$ExcelRowCtrl = $ResultList[($i+1)]["PassengerID"];
							$ExcelRow .= "
										  <ARP_VOUCHER DBOP=\"INS\" >
										    <NUMBER>".$XXX."</NUMBER>
										    <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</DATE>
										    <TYPE>70</TYPE>
										    <NOTES1>".$ResultList[$i]["PName"]." ".$ResultList[$i]["PSirname"]." , ".$ResultList[$i]["Name2"]." ".$ResultList[$i]["Sirname2"]." ".$ResultList[$i]["POrder"].". TAKSİTLİ KREDİ KARTI TAHSİLATI</NOTES1>
										    <TOTAL_CREDIT>".$ExcelRowTotal."</TOTAL_CREDIT>
										    <GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>
										    <CURRSEL_TOTALS>1</CURRSEL_TOTALS>
										    <DATA_REFERENCE>1</DATA_REFERENCE>
										    <TRANSACTIONS>
										      <TRANSACTION>
										        <ARP_CODE>120.".$XX3.".".$XXX."</ARP_CODE>
										        <GL_CODE1>120.20.".$XX1.".".$XX2."</GL_CODE1>
										        <GL_CODE2>".$XX17."</GL_CODE2>
										        <TRANNO>".$XXX."</TRANNO>
										        <CREDIT>".$ExcelRowTotal."</CREDIT>
										        <TC_XRATE>1</TC_XRATE>
										        <TC_AMOUNT>".$ExcelRowTotal."</TC_AMOUNT>
										        <PAYMENT_LIST>
							";
							
							if($innercount<10)$innercount = "0".$innercount;
							
							$ExcelRowTemp = str_replace("<REPAYPLAN_CODE>".$XX16."-1".$XX4."</REPAYPLAN_CODE>","<REPAYPLAN_CODE>".$XX16."-1".$innercount."</REPAYPLAN_CODE>", $ExcelRowTemp);
							$ExcelRow .= $ExcelRowTemp;
							$ExcelRow .= "
										        </PAYMENT_LIST>
										        <DATA_REFERENCE>14</DATA_REFERENCE>
										        <PROJECT_CODE>".$XX6."</PROJECT_CODE>
										        <AFFECT_RISK>1</AFFECT_RISK>
										        <ORGLOGOID></ORGLOGOID>
										      </TRANSACTION>
										    </TRANSACTIONS>
										    <ARP_CODE>120.".$XX3.".".$XXX."</ARP_CODE>
										    <BANKACC_CODE>".$XX16."</BANKACC_CODE>
										    <BNGL_CODE>".$XX17."</BNGL_CODE>
										    <PROJECT_CODE>".$XX6."</PROJECT_CODE>
										    <AFFECT_RISK>0</AFFECT_RISK>
										    <POS_TERMINAL_NR> </POS_TERMINAL_NR>
										  </ARP_VOUCHER>
							";
							
							$ExcelRowTemp = "";
							$ExcelRowTotal = 0;
							$innercount = 0;
							
							}
							

						}	
							$i++;
							$k++;
					}
					$ExcelRow .= "</ARP_VOUCHERS>\n";
					
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/xml');
					header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xml"');
					
					$temp = mb_convert_encoding($ExcelRow, 'ISO-8859-9', 'UTF-8');
					
					print $temp;
					die();
				}
				else if(($DoAmount == 1 || $DoAmount == 2) AND $Others AND ($_POST["paymenttype1"] == "Mailorder"))
				{ // XML MAIL ORDER ÖDEMELERİ
					$ExcelRow .= "<?phpxml version='1.0' encoding='iso-8859-9'?>\n<ARP_VOUCHERS>\n";
					$ExcelRowTemp = "";
					$ExcelRowCtrl = $ResultList[0]["PassengerID"];
					$ExcelRowTotal = 0;
					$i = 0;
					while($i < $ResultList[0]["_count"])
					{
						if(1)
						{
							$XXX = $ResultList[$i]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[$i]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID, OrganizationName from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[$i]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
							
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($ResultList[$i]["GFDate"],2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[$i]["PPaymentType"] == "Kredi Kartı" OR $ResultList[$i]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							$XX8 = $ResultList[$i]["PInstalment"];
							$XX9 = ($XX7 - ($XX7 * $ResultList[$i]["PTaxs"]/100));
							$XX10 = ($XX7 * $ResultList[$i]["PTaxs"]/100);
							if($XX8 != 0)$XX11 = $XX9/$XX8;
							else $XX11 = 0;
							$XX12 = $ResultList[$i]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							$XX14 = $resultscname["OrganizationName"];
							$XX15 = $ResultList[$i]["PAmount"];
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$sql = "select * from Transport_COA where Node='".$ResultList[$i]["NodeCOA"]."'";
							$resultp1 = FetchDb($sql);
							
							$XX16 = $resultp1["P3"];
							$XX17 = $resultp1["P4"];
							
							if($ResultList[$i]["POrder"] == 0)$XX18 = "PEŞİNAT";
							else $XX18 = "TAHSİLAT";
							
							if(($ResultList[$i]["PAmount"] > 0))
							{
							$ExcelRowTemp .= "
										          <PAYMENT>
										            <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".")."</DATE>
										            <MODULENR>5</MODULENR>
										            <SIGN>1</SIGN>
										            <TRCODE>70</TRCODE>
										            <TOTAL>".$XX15."</TOTAL>
										            <PROCDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</PROCDATE>
										            <TRRATE>1</TRRATE>
										            <MODIFIED>1</MODIFIED>
										            <DATA_REFERENCE>0</DATA_REFERENCE>
										            <DISCOUNT_DUEDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PDate"], ".")."</DISCOUNT_DUEDATE>
										            <PAY_NO>1</PAY_NO>
										            <BANK_PAY_DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</BANK_PAY_DATE>
										            <BANKACC_CODE>".$XX16."</BANKACC_CODE>
										            <PAYMENT_TYPE>4</PAYMENT_TYPE>
										            <DISCTRLIST></DISCTRLIST>
										            <DISCTRDELLIST>4</DISCTRDELLIST>
										            <NET_TOTAL>".$ResultList[$i]["PAmount"]."</NET_TOTAL>
										            <REPAYPLN_APPLIED>1</REPAYPLN_APPLIED>
										            <REPAYPLAN_CODE>".$XX16."-1".$XX4."</REPAYPLAN_CODE>
										            <POS_TERMINAL_NUMBER> </POS_TERMINAL_NUMBER>
										          </PAYMENT>
							";
							$ExcelRowTotal += $ResultList[$i]["PAmount"];
							}
							
							if(($ResultList[$i]["PAmount"] > 0))
							{
							//$ExcelRowCtrl = $ResultList[($i+1)]["PassengerID"];
							$ExcelRow .= "
										  <ARP_VOUCHER DBOP=\"INS\" >
										    <NUMBER>".$XXX."</NUMBER>
										    <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</DATE>
										    <TYPE>70</TYPE>
										    <NOTES1>".$ResultList[$i]["PName"]." ".$ResultList[$i]["PSirname"]." , ".$ResultList[$i]["Name2"]." ".$ResultList[$i]["Sirname2"]." ".$ResultList[$i]["POrder"].". MAILORDER ".$XX18."</NOTES1>
										    <TOTAL_CREDIT>".$ExcelRowTotal."</TOTAL_CREDIT>
										    <GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>
										    <CURRSEL_TOTALS>1</CURRSEL_TOTALS>
										    <DATA_REFERENCE>1</DATA_REFERENCE>
										    <TRANSACTIONS>
										      <TRANSACTION>
										        <ARP_CODE>120.".$XX3.".".$XXX."</ARP_CODE>
										        <GL_CODE1>120.20.".$XX1.".".$XX2."</GL_CODE1>
										        <GL_CODE2>".$XX17."</GL_CODE2>
										        <TRANNO>".$XXX."</TRANNO>
										        <CREDIT>".$ExcelRowTotal."</CREDIT>
										        <TC_XRATE>1</TC_XRATE>
										        <TC_AMOUNT>".$ExcelRowTotal."</TC_AMOUNT>
										        <PAYMENT_LIST>
							";
							$ExcelRow .= $ExcelRowTemp;
							$ExcelRow .= "
										        </PAYMENT_LIST>
										        <DATA_REFERENCE>14</DATA_REFERENCE>
										        <PROJECT_CODE>".$XX6."</PROJECT_CODE>
										        <AFFECT_RISK>1</AFFECT_RISK>
										        <ORGLOGOID></ORGLOGOID>
										      </TRANSACTION>
										    </TRANSACTIONS>
										    <ARP_CODE>120.".$XX3.".".$XXX."</ARP_CODE>
										    <BANKACC_CODE>".$XX16."</BANKACC_CODE>
										    <BNGL_CODE>".$XX17."</BNGL_CODE>
										    <PROJECT_CODE>".$XX6."</PROJECT_CODE>
										    <AFFECT_RISK>0</AFFECT_RISK>
										    <POS_TERMINAL_NR> </POS_TERMINAL_NR>
										  </ARP_VOUCHER>
							";
							
							$ExcelRowTemp = "";
							$ExcelRowTotal = 0;
							}
							

						}	
							$i++;
							$k++;
					}
					$ExcelRow .= "</ARP_VOUCHERS>\n";
					
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/xml');
					header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xml"');
					
					$temp = mb_convert_encoding($ExcelRow, 'ISO-8859-9', 'UTF-8');
					
					print $temp;
					die();
				}
				else if(($DoAmount == 1 || $DoAmount == 2) AND $Others)
				{ //XML NAKİT ÖDEMELERİ
					$ExcelRow .= "<?phpxml version='1.0' encoding='iso-8859-9'?>\n<SD_TRANSACTIONS>\n";
					$i = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PAmount"] > 0)
						{
							$XXX = $ResultList[$i]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[$i]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID, OrganizationName from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[$i]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
							
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($ResultList[$i]["GFDate"],2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[$i]["PPaymentType"] == "Kredi Kartı" OR $ResultList[$i]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[$i]["PInstalment"] < 10)$XX4 = "0".$ResultList[$i]["PInstalment"];
								else $XX4 = $ResultList[$i]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							$XX8 = $ResultList[$i]["PInstalment"];
							$XX9 = ($XX7 - ($XX7 * $ResultList[$i]["PTaxs"]/100));
							$XX10 = ($XX7 * $ResultList[$i]["PTaxs"]/100);
							if($XX8 != 0)$XX11 = $XX9/$XX8;
							else $XX11 = 0;
							$XX12 = $ResultList[$i]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							$XX14 = $resultscname["OrganizationName"];
							$XX15 = $ResultList[$i]["PAmount"];
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							if($ResultList[$i]["POrder"] == 0)$XX18 = "PEŞİNATI";
							else $XX18 = "TAHSİLATI";
							
							$ExcelRow .= "
							  <SD_TRANSACTION DBOP=\"INS\" >
							    <TYPE>11</TYPE>
							    <SD_CODE>02.".$XX1."</SD_CODE>
							    <SD_CODE_CROSS></SD_CODE_CROSS>
							    <SD_NUMBER_CROSS></SD_NUMBER_CROSS>
							    <CROSS_DATA_REFERENCE>11</CROSS_DATA_REFERENCE>
							    <NUMBER>".$XXX."</NUMBER>
							    <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</DATE>
							    <MASTER_TITLE>".$ResultList[$i]["Name2"]." ".$ResultList[$i]["Sirname2"]." (".$XX14.")</MASTER_TITLE>
							    <DESCRIPTION>".$ResultList[$i]["PName"]." ".$ResultList[$i]["PSirname"].", NAKDEN ".$ResultList[$i]["POrder"].". TAKSİT ".$XX18."</DESCRIPTION>
							    <AMOUNT>".$XX15."</AMOUNT>
							    <TC_XRATE>1</TC_XRATE>
							    <TC_AMOUNT>".$XX15."</TC_AMOUNT>
							    <DATA_REFERENCE>3</DATA_REFERENCE>
							    <ATTACHMENT_ARP>
							      <TRANSACTION>
							        <ARP_CODE>120.".$XX3.".".$XXX."</ARP_CODE>
							        <GL_CODE1>120.20.".$XX1.".".$XX2."</GL_CODE1>
							        <GL_CODE2>100.01</GL_CODE2>
							        <DESCRIPTION>".$ResultList[$i]["PName"]." ".$ResultList[$i]["PSirname"].", NAKDEN ".$ResultList[$i]["POrder"].". TAKSİT ".$XX18."</DESCRIPTION>
							        <CREDIT>".$XX15."</CREDIT>
							        <TC_XRATE>1</TC_XRATE>
							        <TC_AMOUNT>".$XX15."</TC_AMOUNT>
							        <PAYMENT_LIST>
							          <PAYMENT>
							            <DATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</DATE>
							            <MODULENR>10</MODULENR>
							            <SIGN>1</SIGN>
							            <TRCODE>1</TRCODE>
							            <TOTAL>".$XX15."</TOTAL>
							            <PROCDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</PROCDATE>
							            <TRRATE>1</TRRATE>
							            <DATA_REFERENCE>0</DATA_REFERENCE>
							            <DISCOUNT_DUEDATE>".ConvertMysqlToHtmlDate($ResultList[$i]["PRDate"], ".")."</DISCOUNT_DUEDATE>
							            <PAY_NO>1</PAY_NO>
							            <DISCTRDELLIST>0</DISCTRDELLIST>
							          </PAYMENT>
							        </PAYMENT_LIST>
							        <AFFECT_RISK>0</AFFECT_RISK>
							        <ORGLOGOID></ORGLOGOID>
							      </TRANSACTION>
							    </ATTACHMENT_ARP>
							  </SD_TRANSACTION>
							";
						}
						
						$i++;
						$k++;
					}
					$ExcelRow .= "</SD_TRANSACTIONS>\n";
					
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/xml');
					header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xml"');
					
					$temp = mb_convert_encoding($ExcelRow, 'ISO-8859-9', 'UTF-8');
					
					print $temp;
					die();
					
				}
				else if($DoAmount == 3 AND !$Others)
				{
					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<Row><Cell ss:MergeAcross=\"9\"><Data ss:Type=\"String\">".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</Data></Cell></Row>\n";
						$k++;
					}
					
					if($ResultList[0]["_count"] > 0)
					{
						$sozlesmeno = $ResultList[0]["PassengerID"];
						$TD1 = $ResultList[0]["PDate"];
						$TD2 = $ResultList[0]["PDate"];
					}
					else
					{
						$sozlesmeno = 0;
						$TD1 = "";
						$TD2 = "";
					}
					$i = 0;
					$T = 0;
					$TA = 0;
					$K = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
						
						if($sozlesmeno != $ResultList[$i]["PassengerID"])
						{
							$TDTEMP1 = $TD1;
							$TDTEMP2 = $TD2;
							$TD1 = $ResultList[$i]["PDate"];
							$TD2 = $ResultList[$i]["PDate"];
							$sozlesmeno = $ResultList[$i]["PassengerID"];
							
							$ExcelRow .= "<Row>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PassengerID"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PSSN"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$telephone."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PStatus"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PPaymentType"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultUser[$ResultList[($i-1)]["UID"]]["Name"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($TDTEMP2, ".")."</Data></Cell>";
							//$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["CBNo"]."</Data></Cell>";
							//$T = ($T - $K);
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($T)."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($TA)."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($T-$TA)."</Data></Cell>";
							$ExcelRow .= "</Row>";
							
							$T = 0;
							$TA = 0;
							$K = 0;
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
									
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
									
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{  
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						else
						{
							$TD2 = $ResultList[$i]["PDate"];
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						$i++;
						$k++;
					}
						if($ResultList[0]["_count"] > 0)
						{
							if($ResultList[($i-1)]["PTelephone2"] != "")$telephone = $ResultList[($i-1)]["PTelephone2"];
							else if($ResultList[($i-1)]["PTelephone1"] != "")$telephone = $ResultList[($i-1)]["PTelephone1"];
							else if($ResultList[($i-1)]["PTelephone3"] != "")$telephone = $ResultList[($i-1)]["PTelephone3"];
							else $telephone = "";
						
							$ExcelRow .= "<Row>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PassengerID"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PSSN"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$telephone."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PStatus"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["PPaymentType"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultUser[$ResultList[($i-1)]["UID"]]["Name"]."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($TD2, ".")."</Data></Cell>";
							//$ExcelRow .= "<Cell><Data ss:Type=\"String\">".$ResultList[($i-1)]["CBNo"]."</Data></Cell>";
							//$T = ($T - $K);
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($T)."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($TA)."</Data></Cell>";
							$ExcelRow .= "<Cell><Data ss:Type=\"Number\">".($T-$TA)."</Data></Cell>";
							$ExcelRow .= "</Row>";
						}
				}
				else if($DoAmount == 3 AND $Others AND !$Others2)
				{
					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<?phpxml version=\"1.0\" encoding=\"iso-8859-9\"?>
						<SALES_ORDERS>\n";
						$k++;
					}
					
					if($ResultList[0]["_count"] > 0)
					{
						$sozlesmeno = $ResultList[0]["PassengerID"];
						$TD1 = $ResultList[0]["PDate"];
						$TD2 = $ResultList[0]["PDate"];
					}
					else
					{
						$sozlesmeno = 0;
						$TD1 = "";
						$TD2 = "";
					}
					$i = 0;
					$T = 0;
					$TA = 0;
					$K = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
						
						if($sozlesmeno != $ResultList[$i]["PassengerID"])
						{
							$TDTEMP1 = $TD1;
							$TDTEMP2 = $TD2;
							$TD1 = $ResultList[$i]["PDate"];
							$TD2 = $ResultList[$i]["PDate"];
							$sozlesmeno = $ResultList[$i]["PassengerID"];
							
							$XXX = $ResultList[($i-1)]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[($i-1)]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[($i-1)]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
						
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($TDTEMP1,2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[($i-1)]["PPaymentType"] == "Kredi Kartı" OR $ResultList[($i-1)]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							//$XX8 = $ResultList[($i-1)]["PInstalment"];
							$XX8 = 9;
							//$XX9 = ($XX7 - ($XX7 * $ResultList[($i-1)]["PTaxs"]/100));
							$XX9 = round(($XX7 / (($ResultList[($i-1)]["PTaxs"]+100)/100)),2);
							//$XX10 = ($XX7 * $ResultList[($i-1)]["PTaxs"]/100);
							$XX10 = round(($XX7 -$XX9),2);
							if($XX8 != 0)$XX11 = round(($XX9/$XX8),5);
							else $XX11 = 0;
							$XX12 = $ResultList[($i-1)]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$ExcelRow .= "<ORDER_SLIP DBOP=\"INS\" >\n";
							$ExcelRow .= "<NUMBER>".$ResultList[($i-1)]["PassengerID"]."</NUMBER>\n";
							$ExcelRow .= "<DATE>".$XX13."</DATE>\n";
							$ExcelRow .= "<ARP_CODE>120.".$XX3.".".$ResultList[($i-1)]["PassengerID"]."</ARP_CODE>\n";
							$ExcelRow .= "<GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>\n";
							$ExcelRow .= "<TOTAL_DISCOUNTED>".$XX9."</TOTAL_DISCOUNTED>\n";
							$ExcelRow .= "<TOTAL_VAT>".$XX10."</TOTAL_VAT>\n";
							$ExcelRow .= "<TOTAL_GROSS>".$XX9."</TOTAL_GROSS>\n";
							$ExcelRow .= "<TOTAL_NET>".$XX7."</TOTAL_NET>\n";
							$ExcelRow .= "<NOTES1>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"].", ".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]."</NOTES1>\n";
							$ExcelRow .= "<PAYMENT_CODE>".$XX5."</PAYMENT_CODE>\n";
							$ExcelRow .= "<PAYDEFREF>1</PAYDEFREF>\n";
							$ExcelRow .= "<ORDER_STATUS>4</ORDER_STATUS>\n";
							$ExcelRow .= "<CURRSEL_TOTAL>1</CURRSEL_TOTAL>\n";
							$ExcelRow .= "<DATA_REFERENCE>1</DATA_REFERENCE>\n";
							$ExcelRow .= "<TRANSACTIONS>\n";
							$ExcelRow .= "<TRANSACTION>
									        <TYPE>0</TYPE>
									        <MASTER_CODE>".$XX6."</MASTER_CODE>
									        <GL_CODE1>600.20.01.".$XX1.".".$XX2."</GL_CODE1>
									        <GL_CODE2>391.01.02</GL_CODE2>
									        <QUANTITY>".$XX8."</QUANTITY>
									        <PRICE>".$XX11."</PRICE>
									        <TOTAL>".$XX9."</TOTAL>
									        <VAT_RATE>".$XX12."</VAT_RATE>
									        <VAT_AMOUNT>".$XX10."</VAT_AMOUNT>
									        <VAT_BASE>".$XX9."</VAT_BASE>
									        <TRANS_DESCRIPTION>TAŞIMA BEDELİ (".$ResultList[($i-1)]["PStatus"].")</TRANS_DESCRIPTION>
									        <UNIT_CODE>ADET</UNIT_CODE>
									        <UNIT_CONV1>1</UNIT_CONV1>
									        <UNIT_CONV2>1</UNIT_CONV2>
									        <TOTAL_NET>".$XX9."</TOTAL_NET>
									        <DATA_REFERENCE>1</DATA_REFERENCE>
									        <PROJECT_CODE>".$XX6."</PROJECT_CODE>
									        <PRCLISTREF>1</PRCLISTREF>
									      </TRANSACTION>
										 ";
							$ExcelRow .= "</TRANSACTIONS>\n";
							$ExcelRow .= "<WITH_PAYMENT>1</WITH_PAYMENT>\n";
							$ExcelRow .= "<PROJECT_CODE>".$XX6."</PROJECT_CODE>\n";
							$ExcelRow .= "<AFFECT_RISK>0</AFFECT_RISK>\n";
							$ExcelRow .= "</ORDER_SLIP>\n";
							
							$T = 0;
							$TA = 0;
							$K = 0;
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
									
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
									
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{  
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						else
						{
							$TD2 = $ResultList[$i]["PDate"];
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						$i++;
						$k++;
					}
						if($ResultList[0]["_count"] > 0)
						{
							if($ResultList[($i-1)]["PTelephone2"] != "")$telephone = $ResultList[($i-1)]["PTelephone2"];
							else if($ResultList[($i-1)]["PTelephone1"] != "")$telephone = $ResultList[($i-1)]["PTelephone1"];
							else if($ResultList[($i-1)]["PTelephone3"] != "")$telephone = $ResultList[($i-1)]["PTelephone3"];
							else $telephone = "";

							$XXX = $ResultList[($i-1)]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[($i-1)]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[($i-1)]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
						
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($TDTEMP1,2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[($i-1)]["PPaymentType"] == "Kredi Kartı" OR $ResultList[($i-1)]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;

							$XX7 = $T;
							//$XX8 = $ResultList[($i-1)]["PInstalment"];
							$XX8 = 9;
							//$XX9 = ($XX7 - ($XX7 * $ResultList[($i-1)]["PTaxs"]/100));
							$XX9 = round(($XX7 / (($ResultList[($i-1)]["PTaxs"]+100)/100)),2);
							//$XX10 = ($XX7 * $ResultList[($i-1)]["PTaxs"]/100);
							$XX10 = round(($XX7 -$XX9),2);
							if($XX8 != 0)$XX11 = round(($XX9/$XX8),5);
							else $XX11 = 0;
							$XX12 = $ResultList[($i-1)]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$ExcelRow .= "<ORDER_SLIP DBOP=\"INS\" >\n";
							$ExcelRow .= "<NUMBER>".$ResultList[($i-1)]["PassengerID"]."</NUMBER>\n";
							$ExcelRow .= "<DATE>".$XX13."</DATE>\n";
							$ExcelRow .= "<ARP_CODE>120.".$XX3.".".$ResultList[($i-1)]["PassengerID"]."</ARP_CODE>\n";
							$ExcelRow .= "<GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>\n";
							$ExcelRow .= "<TOTAL_DISCOUNTED>".$XX9."</TOTAL_DISCOUNTED>\n";
							$ExcelRow .= "<TOTAL_VAT>".$XX10."</TOTAL_VAT>\n";
							$ExcelRow .= "<TOTAL_GROSS>".$XX9."</TOTAL_GROSS>\n";
							$ExcelRow .= "<TOTAL_NET>".$XX7."</TOTAL_NET>\n";
							$ExcelRow .= "<NOTES1>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"].", ".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]."</NOTES1>\n";
							$ExcelRow .= "<PAYMENT_CODE>".$XX5."</PAYMENT_CODE>\n";
							$ExcelRow .= "<PAYDEFREF>1</PAYDEFREF>\n";
							$ExcelRow .= "<ORDER_STATUS>4</ORDER_STATUS>\n";
							$ExcelRow .= "<CURRSEL_TOTAL>1</CURRSEL_TOTAL>\n";
							$ExcelRow .= "<DATA_REFERENCE>1</DATA_REFERENCE>\n";
							$ExcelRow .= "<TRANSACTIONS>\n";
							$ExcelRow .= "<TRANSACTION>
									        <TYPE>0</TYPE>
									        <MASTER_CODE>".$XX6."</MASTER_CODE>
									        <GL_CODE1>600.20.01.".$XX1.".".$XX2."</GL_CODE1>
									        <GL_CODE2>391.01.02</GL_CODE2>
									        <QUANTITY>".$XX8."</QUANTITY>
									        <PRICE>".$XX11."</PRICE>
									        <TOTAL>".$XX9."</TOTAL>
									        <VAT_RATE>".$XX12."</VAT_RATE>
									        <VAT_AMOUNT>".$XX10."</VAT_AMOUNT>
									        <VAT_BASE>".$XX9."</VAT_BASE>
									        <TRANS_DESCRIPTION>TAŞIMA BEDELİ (".$ResultList[($i-1)]["PStatus"].")</TRANS_DESCRIPTION>
									        <UNIT_CODE>ADET</UNIT_CODE>
									        <UNIT_CONV1>1</UNIT_CONV1>
									        <UNIT_CONV2>1</UNIT_CONV2>
									        <TOTAL_NET>".$XX9."</TOTAL_NET>
									        <DATA_REFERENCE>1</DATA_REFERENCE>
									        <PROJECT_CODE>".$XX6."</PROJECT_CODE>
									        <PRCLISTREF>1</PRCLISTREF>
									      </TRANSACTION>
										 ";
							$ExcelRow .= "</TRANSACTIONS>\n";
							$ExcelRow .= "<WITH_PAYMENT>1</WITH_PAYMENT>\n";
							$ExcelRow .= "<PROJECT_CODE>".$XX6."</PROJECT_CODE>\n";
							$ExcelRow .= "<AFFECT_RISK>0</AFFECT_RISK>\n";
							$ExcelRow .= "</ORDER_SLIP>\n";
						}
					$ExcelRow .= "</SALES_ORDERS>\n";
					
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/xml');
					header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xml"');
					
					$temp = mb_convert_encoding($ExcelRow, 'ISO-8859-9', 'UTF-8');
					
					print $temp;
					die();
						
				}
				else if($DoAmount == 3 AND $Others)
				{
					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<?phpxml version=\"1.0\" encoding=\"iso-8859-9\"?>
						<AR_APS>\n";
						$k++;
					}
					
					if($ResultList[0]["_count"] > 0)
					{
						$sozlesmeno = $ResultList[0]["PassengerID"];
						$TD1 = $ResultList[0]["PDate"];
						$TD2 = $ResultList[0]["PDate"];
					}
					else
					{
						$sozlesmeno = 0;
						$TD1 = "";
						$TD2 = "";
					}
					$i = 0;
					$T = 0;
					$TA = 0;
					$K = 0;
					while($i < $ResultList[0]["_count"])
					{
						if($ResultList[$i]["PTelephone2"] != "")$telephone = $ResultList[$i]["PTelephone2"];
						else if($ResultList[$i]["PTelephone1"] != "")$telephone = $ResultList[$i]["PTelephone1"];
						else if($ResultList[$i]["PTelephone3"] != "")$telephone = $ResultList[$i]["PTelephone3"];
						else $telephone = "";
						
						if($sozlesmeno != $ResultList[$i]["PassengerID"])
						{
							$TDTEMP1 = $TD1;
							$TDTEMP2 = $TD2;
							$TD1 = $ResultList[$i]["PDate"];
							$TD2 = $ResultList[$i]["PDate"];
							$sozlesmeno = $ResultList[$i]["PassengerID"];
							
							$XXX = $ResultList[($i-1)]["PassengerID"];
							$sql = "select OrganizationName from Transport_Organization where Node='".$ResultList[($i-1)]["Node"]."' limit 0,1";
							$resultscname = FetchDbl($sql);
							$sql = "select ID, OrganizationName from Transport_OrgOrganization where (OrganizationName='".$resultscname["OrganizationName"]."' AND ORGID='".$_SESSION["ORGID"]."') limit 0,1";
							$resultscname = FetchDbl($sql);
							
							$sql = "select * from Mtbf_Tree where Node='".$ResultList[($i-1)]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
						
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($TDTEMP1,2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[($i-1)]["PPaymentType"] == "Kredi Kartı" OR $ResultList[($i-1)]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							$XX8 = $ResultList[($i-1)]["PInstalment"];
							$XX9 = ($XX7 - ($XX7 * $ResultList[($i-1)]["PTaxs"]/100));
							$XX10 = ($XX7 * $ResultList[($i-1)]["PTaxs"]/100);
							if($XX8 != 0)$XX11 = $XX9/$XX8;
							else $XX11 = 0;
							$XX12 = $ResultList[($i-1)]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							$XX14 = $resultscname["OrganizationName"];
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$tempa1 = $ResultList[($i-1)]["PAddress"];
							$tempa2 = utf8_substr($tempa1, 0, 45);
							$tempa1 = utf8_substr($tempa1, 45, 250);
							
							$ExcelRow .= "
							  <AR_AP DBOP=\"INS\" >
							    <ACCOUNT_TYPE>3</ACCOUNT_TYPE>
							    <CODE>120.".$XX3.".".$ResultList[($i-1)]["PassengerID"]."</CODE>
							    <TITLE>".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]." (".$XX14.")</TITLE>
							    <ADDRESS1>".$tempa2."</ADDRESS1>
							    <ADDRESS2>".$tempa1."</ADDRESS2>
							    <DISTRICT></DISTRICT>
							    <TOWN></TOWN>
							    <CITY></CITY>
							    <TELEPHONE1>".$ResultList[($i-1)]["PTelephone1"]."</TELEPHONE1>
							    <TELEPHONE2>".$ResultList[($i-1)]["PTelephone2"]."</TELEPHONE2>
							    <TAX_ID>".$ResultList[($i-1)]["PSSN"]."</TAX_ID>
							    <CONTACT>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</CONTACT>
							    <DATA_REFERENCE>5</DATA_REFERENCE>
							    <RISKFACT_CHQ>1</RISKFACT_CHQ>
							    <RISKFACT_PROMNT>1</RISKFACT_PROMNT>
							    <GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>
							    <CL_ORD_FREQ>1</CL_ORD_FREQ>
							    <INVOICE_PRNT_CNT>1</INVOICE_PRNT_CNT>
							    <ORGLOGOID></ORGLOGOID>
							    <APPL_DATEXT_1015>
							      <Velisi>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</Velisi>
							      <Okulu>".$XX1."</Okulu>
							      <Donemi>".$XX2."</Donemi>
							    </APPL_DATEXT_1015>
							  </AR_AP>
							";
							
							$T = 0;
							$TA = 0;
							$K = 0;
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
									
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
									
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{  
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						else
						{
							$TD2 = $ResultList[$i]["PDate"];
							if($ResultList[$i]["PCheck"] == 1 && $ResultList[$i]["PCancel"] == 0)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PPayment"] - $ResultList[$i]["PAmount"]);
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 1)
							{ 
								if($ResultList[$i]["PPayment"] == $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] < $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PPayment"];
									$TA += $ResultList[$i]["PAmount"];
									$K += ($ResultList[$i]["PAmount"] - $ResultList[$i]["PPayment"]);
								}
							}
							else if($ResultList[$i]["PCheck"] == 0 && $ResultList[$i]["PCancel"] == 0)
							{
								$T += $ResultList[$i]["PPayment"];
								$TA += $ResultList[$i]["PAmount"];
							}
						}
						$i++;
						$k++;
					}
						if($ResultList[0]["_count"] > 0)
						{
							if($ResultList[($i-1)]["PTelephone2"] != "")$telephone = $ResultList[($i-1)]["PTelephone2"];
							else if($ResultList[($i-1)]["PTelephone1"] != "")$telephone = $ResultList[($i-1)]["PTelephone1"];
							else if($ResultList[($i-1)]["PTelephone3"] != "")$telephone = $ResultList[($i-1)]["PTelephone3"];
							else $telephone = "";

							$sql = "select * from Mtbf_Tree where Node='".$ResultList[($i-1)]["Tree"]."'";
							$resultscname2 = FetchDb($sql);
						
							$XX1 = $resultscname2["Number"];
							$XX2 = substr($TDTEMP1,2,2);
							$XX3 = "2".$XX1.$XX2;
							
							if($ResultList[($i-1)]["PPaymentType"] == "Kredi Kartı" OR $ResultList[($i-1)]["PPaymentType"] == "Mailorder")
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "TA".$XX4;
							}
							else
							{
								if($ResultList[($i-1)]["PInstalment"] < 10)$XX4 = "0".$ResultList[($i-1)]["PInstalment"];
								else $XX4 = $ResultList[($i-1)]["PInstalment"];
								$XX5 = "CA".$XX4;
							}
							
							$XX6 = "O".$XX1.$XX2;
							
							$XX7 = $T;
							$XX8 = $ResultList[($i-1)]["PInstalment"];
							$XX9 = ($XX7 - ($XX7 * $ResultList[($i-1)]["PTaxs"]/100));
							$XX10 = ($XX7 * $ResultList[($i-1)]["PTaxs"]/100);
							if($XX8 != 0)$XX11 = $XX9/$XX8;
							else $XX11 = 0;
							$XX12 = $ResultList[($i-1)]["PTaxs"];
							
							$XX13 = ConvertMysqlToHtmlDate($TD1, ".");
							$XX14 = $resultscname["OrganizationName"];
							if($XX1 < 10)$XX1 = "0".$XX1;
							
							$tempa1 = $ResultList[($i-1)]["PAddress"];
							$tempa2 = utf8_substr($tempa1, 0, 45);
							$tempa1 = utf8_substr($tempa1, 45, 250);
							
							$ExcelRow .= "
							  <AR_AP DBOP=\"INS\" >
							    <ACCOUNT_TYPE>3</ACCOUNT_TYPE>
							    <CODE>120.".$XX3.".".$ResultList[($i-1)]["PassengerID"]."</CODE>
							    <TITLE>".$ResultList[($i-1)]["PName"]." ".$ResultList[($i-1)]["PSirname"]." (".$XX14.")</TITLE>
							    <ADDRESS1>".$tempa2."</ADDRESS1>
							    <ADDRESS2>".$tempa1."</ADDRESS2>
							    <DISTRICT></DISTRICT>
							    <TOWN></TOWN>
							    <CITY></CITY>
							    <TELEPHONE1>".$ResultList[($i-1)]["PTelephone1"]."</TELEPHONE1>
							    <TELEPHONE2>".$ResultList[($i-1)]["PTelephone2"]."</TELEPHONE2>
							    <TAX_ID>".$ResultList[($i-1)]["PSSN"]."</TAX_ID>
							    <CONTACT>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</CONTACT>
							    <DATA_REFERENCE>5</DATA_REFERENCE>
							    <RISKFACT_CHQ>1</RISKFACT_CHQ>
							    <RISKFACT_PROMNT>1</RISKFACT_PROMNT>
							    <GL_CODE>120.20.".$XX1.".".$XX2."</GL_CODE>
							    <CL_ORD_FREQ>1</CL_ORD_FREQ>
							    <INVOICE_PRNT_CNT>1</INVOICE_PRNT_CNT>
							    <ORGLOGOID></ORGLOGOID>
							    <APPL_DATEXT_1015>
							      <Velisi>".$ResultList[($i-1)]["Name2"]." ".$ResultList[($i-1)]["Sirname2"]."</Velisi>
							      <Okulu>".$XX1."</Okulu>
							      <Donemi>".$XX2."</Donemi>
							    </APPL_DATEXT_1015>
							  </AR_AP>
							";
						}
					$ExcelRow .= "</AR_APS>\n";
					
					header('Pragma: public');
					header('Expires: 0');
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Content-Type: application/xml');
					header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xml"');
					
					$temp = mb_convert_encoding($ExcelRow, 'ISO-8859-9', 'UTF-8');
					
					print $temp;
					die();
						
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
  </Styles>
  <?php		
		
		if($DoAmount == 1 || $DoAmount == 2)
		{
			print
			"
			 	<Worksheet ss:Name=\"Nakit Akışı\">
			 	<Table ss:ExpandedColumnCount=\"17\" ss:ExpandedRowCount=\"".($k+1)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			 	<Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";
				print "<Row ss:StyleID=\"s23\">";
				print "<Cell><Data ss:Type=\"String\">Referans No</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödemeyi Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">T.C Kimlik</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu Statüsü</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Sözleşme Türü</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Tahsilatı Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Tahsilat Tarihi</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödeme Türü</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödemenin Aktarıldığı Hesap</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Taksit Sayısı</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Taksit Tarihi</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Taksit Miktarı</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödenen Tutar</Data></Cell>";
				print "</Row>";
		}
		else if($DoAmount == 3)
		{
			print
			"
			 	<Worksheet ss:Name=\"Nakit Akışı\">
			 	<Table ss:ExpandedColumnCount=\"14\" ss:ExpandedRowCount=\"".($k+1)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			 	<Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";

				print "<Row ss:StyleID=\"s23\">";
				print "<Cell><Data ss:Type=\"String\">Referans No</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödemeyi Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">T.C. Kimlik</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu Statüsü</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Sözleşme Türü</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Tahsilatı Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Bitiş Tarihi</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Toplam Ödenecek</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Toplam Ödenen</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Toplam Kalan</Data></Cell>";
				print "</Row>";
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