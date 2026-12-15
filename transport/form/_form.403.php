<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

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
		print '<td> Sözleşme Türü:<br/>';
		if(!isset($paymenttype))$paymenttype = '0';
			$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE' Order by Name";
			ComboBoxList($QueryS, "paymenttype1", '0', "Value", "Name");
		print '<br/>';
		print 'Ödeme Türü:<br/>';
		if(!isset($paymenttype))$paymenttype = '0';
			$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE2' Order by Name";
			ComboBoxList($QueryS, "paymenttype", '0', "Value", "Name");
		print '</td>';
		print '<td>';
			
			print '<br/>';
		print '<input type="radio" name="DoAmount" value="1" '.$DoAmount1.'>
				Gerçekleşmiş';
		
		print '<br/>';
		print '<input type="radio" name="DoAmount" value="2" '.$DoAmount2.'>
		Gerçekleşmemiş<br/>
		<input type="radio" name="DoAmount" value="3" '.$DoAmount3.'>
				Kalan Miktar</td>';
		print '</tr><tr>';
		print '<td colspan="4" align="center"><input type="submit" name="PRINTREPORT" value="Nakit Akışını Listele">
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
				if($_POST["paymenttype"] != "0")
				{
					$wherepayment = " AND t2.PPaymentType like '".$_POST["paymenttype"]."' ";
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
				
				if($DoAmount == 1)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2."'
							AND t1.Lock >= 0 AND (t2.PCheck=1 OR t2.PCancel=1) ".$wherepayment." ".$wherepayment2.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 2)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID AND t2.PDate>='".$Date1."' AND t2.PDate<='".$Date2."'
							AND t1.Lock >= 0 AND (t2.PCheck=0 AND t2.PCancel=0) ".$wherepayment2.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 3)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID
							AND t1.Lock >= 0 ".$wherepayment2.") order by t2.PassengerID, t2.POrder";
				}
						
				$ResultList = FetchDb2($query);

				
				
				if($DoAmount ==1 || $DoAmount == 2)
				{
					if($ResultList[0]["_count"] > 0)print "<tr><td colspan='14' class='td2'>".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</td></tr>";
					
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
							if($NAKITLIST["".$ResultList[$i]["PType2"].""] == "")$NAKITLIST["".$ResultList[$i]["PType2"].""] = 0;
							$NAKITLIST["".$ResultList[$i]["PType2"].""] += $ResultList[$i]["PAmount"];
						}
						else $NAKITLIST["Belirsiz"] += $ResultList[$i]["PAmount"];
						
						$TOPLAMODEME += $ResultList[$i]["PAmount"];
						$TOPLAMODENECEK += $ResultList[$i]["PPayment"];
						$i++;
					}
				}
				else if($DoAmount == 3)
				{
					if($ResultList[0]["_count"] > 0)print "<tr><td colspan='11' class='td2'>".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</td></tr>";
					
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
			print '</tbody><tfoot><tr><td align="center" colspan="11" class="td1">
			Toplam Ödenmesi Gereken = '.$TOPLAMODENECEK.' '.$_LANG["MoneyUnit"].', Toplam Ödenen = '.$TOPLAMODEME.' '.$_LANG["MoneyUnit"].', Toplam Kalan = '.($TOPLAMODENECEK-$TOPLAMODEME).' '.$_LANG["MoneyUnit"].'</td></tr></tfoot>';
		}
		else
		{
			if($NAKITLIST != "")
			{
				$NAKITLER = "";
				foreach($NAKITLIST as $key => $value)
				{
					$NAKITLER .= $key." = ".$value." ".$_LANG["MoneyUnit"]." "; 
				}
			}
			print '</tbody><tfoot><tr><td align="center" colspan="14" class="td1">'.$NAKITLER.'<br/>
			Toplam Ödenmesi Gereken = '.$TOPLAMODENECEK.' '.$_LANG["MoneyUnit"].', Toplam Ödenen = '.$TOPLAMODEME.' '.$_LANG["MoneyUnit"].'</td></tr></tfoot>';
		}
		print '</table>';
		print "</fieldset>";
		print "</td></tr></table>";
	}
	else if($_POST["EXCELREPORT"])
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
				if($_POST["paymenttype"] != "0")
				{
					$wherepayment = " AND t2.PPaymentType like '".$_POST["paymenttype"]."' ";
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
				
				if($DoAmount == 1)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID AND t2.PRDate>='".$Date1."' AND t2.PRDate<='".$Date2."'
							AND t1.Lock >= 0 AND (t2.PCheck=1 OR t2.PCancel=1) ".$wherepayment." ".$wherepayment2.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 2)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID AND t2.PDate>='".$Date1."' AND t2.PDate<='".$Date2."'
							AND t1.Lock >= 0 AND (t2.PCheck=0 AND t2.PCancel=0) ".$wherepayment2.") order by t2.PName, t2.POrder";
				}
				else if($DoAmount == 3)
				{
					$query = "SELECT t1.ID, t1.PSSN, t2.PassengerID, t1.PPaymentType, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.Lock, t2.PName as Name2, t2.PSirname as Sirname2, t2.UID, t2.PDate, t2.PRDate, t2.PCheck, t2.PCancel, 
							t2.PPayment, t2.PAmount, t2.PPaymentType as PType2, t2.CBNo, t2.POrder, t2.PTelephone2, t2.PTelephone1, t2.PTelephone3
							FROM ".$Transport_Passenger." AS t1, ".$Transport_Payment." AS t2
							
							WHERE ((t1.Tree='".$value."' OR t1.Tree='".(-1*$value)."') AND t1.ID = t2.PassengerID
							AND t1.Lock >= 0 ".$wherepayment2.") order by t2.PassengerID, t2.POrder";
				}
						
				$ResultList = FetchDb2($query);

				if($DoAmount == 1 || $DoAmount == 2)
				{
					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<Row><Cell ss:MergeAcross=\"10\"><Data ss:Type=\"String\">".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</Data></Cell></Row>\n";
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
				else if($DoAmount == 3)
				{

					if($ResultList[0]["_count"] > 0)
					{
						$ExcelRow .= "<Row><Cell ss:MergeAcross=\"8\"><Data ss:Type=\"String\">".$roworgresult["OrganizationName"]." (".$rowtitleresult["Name"].")</Data></Cell></Row>\n";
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
									$T += $ResultList[$i]["PAmount"];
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
								else if($ResultList[$i]["PAmount"] < $ResultList[$i]["PPayment"])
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
									$T += $ResultList[$i]["PAmount"];
									$TA += $ResultList[$i]["PAmount"];
								}
								else if($ResultList[$i]["PPayment"] > $ResultList[$i]["PAmount"])
								{
									$T += $ResultList[$i]["PAmount"];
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
								else if($ResultList[$i]["PAmount"] < $ResultList[$i]["PPayment"])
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
			 	<Table ss:ExpandedColumnCount=\"16\" ss:ExpandedRowCount=\"".($k+1)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			 	<Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";
				print "<Row ss:StyleID=\"s23\">";
				print "<Cell><Data ss:Type=\"String\">Referans No</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödemeyi Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">T.C Kimlik</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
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
			 	<Table ss:ExpandedColumnCount=\"13\" ss:ExpandedRowCount=\"".($k+1)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			 	<Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";

				print "<Row ss:StyleID=\"s23\">";
				print "<Cell><Data ss:Type=\"String\">Referans No</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Ödemeyi Yapan</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Yolcu</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">T.C. Kimlik</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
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