<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	require_once("include/PolimoreTennis.php");
?>
<?php
	global $template, $URLPE;
?>
<?php
if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Passenger" 
					OR $_SESSION["USERLEVEL"] == "Single" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
{
?>
<?php
		$ID = 0;
		$error = 0;
		$check = 0;

		  if((isset($_GET["EDIT"]) && isset($_GET["ID"])) || isset($_GET["Bill"]) )
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			$str9 = "select * from Mtbf_User where UID='".$_SESSION["USRID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			$str8 = "select * from Mtbf_User where UID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$Result9 = FetchDb($str9);
			$Result8 = FetchDb($str8);
			$COUNT = $Result2["count(*)"];
		  }

		  //if($COUNT == 0)
		  {
			$name = $Result["PName"];
			$passengerid = $Result["ID"];
			$sirname = $Result["PSirname"];
			$responsiblename = $Result["RName"];
			$responsiblesirname = $Result["RSirname"];
			$address = $Result["PAddress"];
			$zipcode = $Result["PZipcode"];
			$state = $Result["PState"];
			$city = $Result["PCity"];
			$addressfull = $address." ".$zipcode." ".$state."/".$city;
			if(isset($_POST["instalmentdate"])) $gfdate = ConvertHtmlToMysqlDate($_POST["instalmentdate"]);
			else if($Result["GFDate"] != "0000-00-00" && $Result["Going"])$gfdate = $Result["GFDate"];
			else if($Result["RFDate"] != "0000-00-00" && $Result["Returning"])$gfdate = $Result["RFDate"];
			else $gfdate = date("y-m-d");
			$instalmentdate = ConvertMysqlToHtmlDate($gfdate,".");
			$telephone = $Result["PTelephone"];
			//$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
			$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
			$price = $price - $Result["PDiscount2"];
			$instalment = $Result["PInstalment"];
			$paymenttype = $Result["PPaymentType"];
			$taxs = $Result["PTaxs"];
			$date = date("Y-m-d");
			if($instalment<=0)
			{
				$mountprice = $price;
				$instalment = 1;
			}
			else
			{
				$mountprice = $price/$instalment;
			}

			$totaldiscount = ($Result["PPrice"] - $price);

			$paymenttype = $Result["PPaymentType"];
			$discount = $Result["PDiscount"];
			$totalpayment = $Result["PTotalPayment"];

			if($responsiblename != "")
			{
				$bname = $responsiblename;
				$bsirname = $responsiblesirname;
			}
			else
			{
				$bname = $name;
				$bsirname = $sirname;
			}

			$len = strlen($gfdate);
			$j = 0;
			$p = 0;
			$parse[0] = "";
			$parse[1] = "";
			$parse[2] = "";
			while ($j < $len)
			{
				if($gfdate[$j] != "-")
				{
					$parse[$p] .= $gfdate[$j];
				}
				else
				{
					$p++;
				}
				$j++;
			}

			$year = $parse[0];
			$mount = $parse[1];
			$day = $parse[2];

			$pesinat = $Result["PTotalPayment"];
		  }

		  if(isset($_POST["Bill"]) && $COUNT == 0)
		  {
		  	  
			  $bankname = $_POST["bankname"];
			  $cardno = Backhand("".$Result["ID"]."", $_POST["cardno"]);
			  $cardno = base64_encode($cardno);
			  $validdate = Backhand("".$Result["ID"]."", $_POST["validdate"]);
			  $validdate = base64_encode($validdate);
			  $securityno = Backhand("".$Result["ID"]."", $_POST["securityno"]);
			  $securityno = base64_encode($securityno);
			  $taxsno = $_POST["taxsno"];
			  $addressfull = $_POST["addressfull"];
			  if($_POST["bname"] != "")$bname = $_POST["bname"];
			  if($_POST["bsirname"] != "")$bsirname = $_POST["bsirname"];

			  $check = 0;
			  $moneycheck = 0.0;
			  $moneycheck = $Result["PTotalPayment"];
			  for($i=1; $i<=$Result["PInstalment"]; $i++)
			  {
				 if($_POST["orderno"][$i] == "")
				 {
					$check++;
				 }
				 $moneycheck += ($_POST["mountno"][$i]);
			  }

			  if($check > 0)
			  {
				$message = "Onay numaraları boş geçilemez.";
				$error = 1;
			  }

			  $moneycheck2 = 0.0;

			  //$moneycheck2 = ($Result["PPrice"] - ($Result["PPrice"] * ($Result["PDiscount"]/100)));
			  $moneycheck2 = ($Result["PPrice"] - ($Result["PPrice"] * ($Result["PDiscount"]/100)));
			  $moneycheck2 = $moneycheck2 - $Result["PDiscount2"];
			  $a = round($moneycheck, 10);
			  $b = round($moneycheck2, 10);
			  
			  if($a > $b)
			  {
			  	$check = 1;
				$message = "Taksit miktarları ile toplam ödenecek miktar arasında fark var.";
			  }			
			  if($a < $b)
			  {
			  	$check = 2;
				$message = "Taksit miktarları ile toplam ödenecek miktar arasında fark var.";
			  }  

			  if($check == 0)
			  {
				
				$query = "";
				$artan = ($price - (number_format($mountprice,2,'.','')*10));
				for($i=1;$i<=$instalment;$i++)
				{
					if($pesinat >= $mountprice)
					{
						$mp = 0;
						$pesinat = $pesinat - $mountprice;
					}
					else if($pesinat > 0)
					{
						if($artan != 0)
						{
							$mp = $mountprice - $pesinat + $artan;
						}
						else $mp = $mountprice - $pesinat;
						$pesinat = 0;
					}
					else $mp = $mountprice;
					
					$query1 = 
					"
						INSERT INTO `Transport_Payment` ( `ID` , `PRType` , `PRDate` , `PassengerID` , `UID` , `ORGID` , `POrder` , `PNo` , `PCheck` , `PCancel` , `PName` , `PSirname` , `PDate` , `PBName` , `PBNo` , `PBValidDate` , `PBSecurityCode` , `CBName` , `CBNo` , `PPayment` , `PAmount` , `PTaxs` , `PTaxsNo`, `PAddress`, `PDescription` , `Lock` ) 
						VALUES (
						'', '".$paymenttype."', '".$date."', '".$passengerid."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$i."', '".$_POST["orderno"][$i]."', '0', '0', '".$bname."', '".$bsirname."', '".$year."-".$mount."-".$day."', '".$bankname."', '".$cardno."', '".$validdate."', '".$securityno."', '', '', '".$_POST["mountno"][$i]."', '0', '".$taxs."', '".$taxsno."', '".$addressfull."', '', '0'
						)
					";
					
					$Result3 = QueryDb($query1);
					$query .= $query1;
					
					if($mount == 12)
					{
						$mount = 1;
						$year++;
					}
					else
					{
						$mount++;
					}
					
				}
					$query1 = 
					"
						INSERT INTO `Transport_Payment` ( `ID` , `PRType` , `PRDate` , `PassengerID` , `UID` , `ORGID` , `POrder` , `PNo` , `PCheck` , `PCancel` , `PName` , `PSirname` , `PDate` , `PBName` , `PBNo` , `PBValidDate` , `PBSecurityCode` , `CBName` , `CBNo` , `PPayment` , `PAmount` , `PTaxs` , `PTaxsNo`, `PAddress`, `PDescription` , `Lock` ) 
						VALUES (
						'', '".$paymenttype."', '".$date."', '".$passengerid."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '0', '', '0', '0', '".$bname."', '".$bsirname."', '".$date."', '".$bankname."', '".$cardno."', '".$validdate."', '".$securityno."', '', '', '".$Result["PTotalPayment"]."', '0', '".$taxs."', '".$taxsno."', '".$addressfull."', '', '0'
						)
					";				
				$Result3 = QueryDb($query1);
				$query .= $query1;
			  }
		  }		  

		  if((isset($_GET["EDIT"]) && isset($_GET["ID"])) || isset($_GET["Bill"]) )
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$COUNT = $Result2["count(*)"];
		  }
		  
		  if($COUNT == 0)
		  {
		  
			  if($COUNT == 0)
			  {
				$name = $Result["PName"];
				$passengerid = $Result["ID"];
				$sirname = $Result["PSirname"];
				$responsiblename = $Result["RName"];
				$responsiblesirname = $Result["PName"];
				$address = $Result["PAddress"];
				$zipcode = $Result["PZipcode"];
				$state = $Result["PState"];
				$city = $Result["PCity"];
				if(isset($_POST["instalmentdate"])) $gfdate = ConvertHtmlToMysqlDate($_POST["instalmentdate"]);
				else if($Result["GFDate"] != "0000-00-00" && $Result["Going"])$gfdate = $Result["GFDate"];
				else if($Result["RFDate"] != "0000-00-00" && $Result["Returning"])$gfdate = $Result["RFDate"];
				else $gfdate = date("y-m-d");
				$instalmentdate = ConvertMysqlToHtmlDate($gfdate,".");
				$telephone = $Result["PTelephone"];
				//$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
				$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
				$price = $price - $Result["PDiscount2"];
				$instalment = $Result["PInstalment"];
				$paymenttype = $Result["PPaymentType"];
				$taxs = $Result["PTaxs"];
				$date = date("Y-m-d");
				if($instalment<=0)
				{
					$mountprice = $price;
					$instalment = 1;
				}
				else
				{
					$mountprice = $price/$instalment;
				}
	
				$totaldiscount = ($Result["PPrice"] - $price);
	
				$paymenttype = $Result["PPaymentType"];
				$discount = $Result["PDiscount"];
				$totalpayment = $Result["PTotalPayment"];
				
				if($responsiblename != "")
				{
					$bname = $responsiblename;
					$bsirname = $responsiblesirname;
				}
				else
				{
					$bname = $name;
					$bsirname = $sirname;
				}
				
				$len = strlen($gfdate);
				$j = 0;
				$p = 0;
				$parse[0] = "";
				$parse[1] = "";
				$parse[2] = "";
				while ($j < $len)
				{
					if($gfdate[$j] != "-")
					{
						$parse[$p] .= $gfdate[$j];
					}
					else
					{
						$p++;
					}
					$j++;
				}
				
				$year = $parse[0];
				$mount = $parse[1];
				$day = $parse[2];
				
				$pesinat = $Result["PTotalPayment"];
			  }
			  
			  $str = "select * from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."') order by POrder";
			  ConnectDb();
			  $Result4 = FetchDb2($str);
		}
		else
		{
			$str = "select * from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."') order by POrder";
			ConnectDb();
			$Result4 = FetchDb2($str);
		}
		
		if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
						OR $_SESSION["USERLEVEL"] == "Passenger" 
						OR $_SESSION["USERLEVEL"] == "All"
						OR $_SESSION["USERLEVEL"] == "All+Personnel"
						OR $_SESSION["USERLEVEL"] == "All+Management"))
		{
			$str = "select * from Transport_Passenger where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"];
			ConnectDb();
			$ResultControl = FetchDb($str);
		}
		else
		{
			$str = "select * from Transport_Passenger where (ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND USERID = ".$_SESSION["USRID"].")";
			ConnectDb();
			$ResultControl = FetchDb($str);
		}
		
		if($ResultControl["ID"] > 0  && $Result4[0]["PCheck"]==1)
		{
			$coacontrol = 1;
		}
		else
		{
			$coacontrol = 0;
		}

?>

<?php if($COUNT == 0 AND $coacontrol)
{ // first bill order form
?>
<?php
} // first bill order form
else if($coacontrol)
{// second bill order form
?>
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" class="contract">
                            <tr> 
                              <td> 
								<?php
								if($Result4[0]["PTaxsNo"] != "") $vd = "<br/>VD/No: ".$Result4[0]["PTaxsNo"];
								else $vd = "";
								
								$sontaksittarihi = $Result4[$Result4[0]["_count"]-1]["PDate"];
								$sontaksittarihi = ConvertMysqlToHtmlDate($sontaksittarihi, ".");
								//$toplammiktar = ($Result["PPrice"] - ($Result["PPrice"] * $Result["PDiscount"]/100));
								$toplammiktar = ($Result["PPrice"] - ($Result["PPrice"] * $Result["PDiscount"]/100));
								$toplammiktar = $toplammiktar - $Result["PDiscount2"];
								$kalanmiktar = $toplammiktar - $Result4[0]["PAmount"];
								if($Result4[0]["PCardType"] ==1)$kartcinsi = "Visa";
								else if($Result4[0]["PCardType"] ==2)$kartcinsi = "Eurocard";
								else if($Result4[0]["PCardType"] ==3)$kartcinsi = "Mastercard";

								$addr = "";
								if($Result4[0]["PTelephone1"] != "")
								{
									$addr .= "<b>Ev Telefonu:</b> ".$Result4[0]["PTelephone1"];
								}
								if($Result4[0]["PTelephone2"] != "")
								{
									if($Result4[0]["PTelephone1"] != "")$addr .= ", ";
									$addr .= "<b>İş Telefonu:</b> ".$Result4[0]["PTelephone2"];
								}
								if($Result4[0]["PTelephone3"] != "")
								{
									if($Result4[0]["PTelephone1"] != "" || $Result4[0]["PTelephone2"] != "")$addr .= ",";
									$addr .= "<b>Cep Telefonu:</b> ".$Result4[0]["PTelephone3"];
								}

								$secno = str_pad("", strlen($Result4[0]["PBSecurityCode"]),"*");
								$seckartno = substr((Forehand("".$Result["ID"]."", base64_decode($Result4[0]["PBNo"]))),0,5);
								$seckartno = str_pad($seckartno, strlen(Forehand("".$Result["ID"]."", base64_decode($Result4[0]["PBNo"]))),"*");
								$secdate = str_pad("",strlen($Result4[0]["PBValidDate"]),"*");
								
								$contract = "<div align='center'><span align='center'><b>TAAHHÜTNAME ve ÖDEME PLANI ÖRNEĞİ<br/>(ÖRNEK AMACIYLA HAZIRLANMIŞTIR GERÇEĞİNİN YERİNE KULLANILAMAZ)</b><br/><br/></span></div>";
								$contract .= "<div align='right'><span align='center'><b>".RecordIDGeneratorDe("C", $Result["ID"])."</b><br/><br/></span></div>";
								$contract .= "<table border='0' cellpadding='0' cellspacing='0'  width='100%'>";
								$contract .= "<tr><td><b>BORÇLUNUN</b></td><td> </td></tr>";
								$contract .= "<tr><td><b>Kart Sahibinin Adı Soyadı</b></td><td>: ".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]."</td></tr>";
								if($Result4[0]["PName2"])$contract .= "<tr><td><b>Ek Sahibinin Adı Soyadı</b></td><td>: ".$Result4[0]["PName2"]." ".$Result4[0]["PSirname2"]."</td></tr>";
								$contract .= "<tr><td><b>Kart Cinsi</b></td><td>: ".$kartcinsi."</td></tr>";
								$contract .= "<tr><td><b>Kart No</b></td><td>: ".$seckartno."</b></td></tr>";
								$contract .= "<tr><td><b>Son Kullanma Tarihi</b></td><td>: ".$secdate."</td></tr>";
								$contract .= "<tr><td><b>Güvenlik Şifre No</b></td><td>: ".$secno."</td></tr>";
								$contract .= "<tr><td><b>Banka Adı</b></td><td>: ".$Result4[0]["PBName"]."</td></tr>";
								if($Result4[0]["PAddress"])$contract .= "<tr><td><b>Ev Adresi</b></td><td>: ".$Result4[0]["PAddress"]."</td></tr>";
								if($Result4[0]["PAddress2"])$contract .= "<tr><td><b>İş Adresi</b></td><td>: ".$Result4[0]["PAddress2"]."</td></tr>";
								$contract .= "<tr><td colspan='2'>".$addr."<br/><br/></td></tr>";
								$contract .= "</table>";
								
								if($Result4[0]["PAmount"] > 0)
								{
									$pesinatmetin = "(".MoneyDoubleToText($Result4[0]["PAmount"]).")";
								}
								else $pesinatmetin = "";
								
								$contract .= "<table border='0' cellpadding='0' cellspacing='0'  width='100%'>";
								$contract .= "<tr><td align='justify'>".$Result8["UCOMPANY"]." firmasından ".$toplammiktar." ".$_LANG["MoneyUnit"]." (".MoneyDoubleToText($toplammiktar).") tutarında ".$Result["PName"]." ".$Result["PSirname"]." için yolcu taşıma hizmeti aldım/alacağım. Peşinat olan ".$Result4[0]["PAmount"]." ".$_LANG["MoneyUnit"]."'yi ".$pesinatmetin." kredi kartım ile/nakit olarak ödedim.
								Bakiye kalan  ".$kalanmiktar." ".$_LANG["MoneyUnit"]."'yi (".MoneyDoubleToText($kalanmiktar).") aşağıdaki tarihlerde ve tutarlarda kredi kartımdan tahsil etmenizi rica ederim.</td></tr>";
								$contract .= "</table>";

								$contract .= "<table cellpadding='1' cellspacing='1' bordercolor='#000000' align='center'>";
								$contract .= "<tr>";
								$contract .= "<td align='center'><br/><b>Ödeme Tarihi</b></td>";
								$contract .= "<td align='center'><br/><b>Ödeme Tutarı</b></td>";
								$contract .= "<td align='center'><br/><b>Ödenen</b></td>";
								$contract .= "</tr>";
								
								if($Result4[0]["PCheck"])
								{
									$kalan = $Result4[0]["PPayment"] - $Result4[0]["PAmount"];
									$contract .= "<tr>";
									$contract .= "<td><s>Ödenen Peşinat ".ConvertMysqlToHtmlDate($Result4[0]["PDate"], ".")."</s></td>";
									$contract .= "<td align='right'>".$Result4[0]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
									$contract .= "<td align='right'>".$Result4[0]["PAmount"]." ".$_LANG["MoneyUnit"]."</td>";
									$contract .= "</tr>";
								}
								else
								{
									$contract .= "<tr>";
									$contract .= "<td><s>Ödenen Peşinat ".ConvertMysqlToHtmlDate($Result4[0]["PDate"], ".")."</s></td>";
									$contract .= "<td align='right'><s>".$Result4[0]["PPayment"]." ".$_LANG["MoneyUnit"]."</s></td>";
									$contract .= "<td align='right'>".$Result4[0]["PAmount"]." ".$_LANG["MoneyUnit"]."</td>";
									$contract .= "</tr>";
								}
								
								for($i=1;$i<$Result4[0]["_count"];$i++)
								{
									if($Result4[$i]["PCheck"] || $Result4[$i]["PCancel"])
									{
										$kalan = $Result4[$i]["PPayment"] - $Result4[$i]["PAmount"];
										$contract .= "<tr>";
										$contract .= "<td><s>".$Result4[$i]["POrder"].". Taksit, ".ConvertMysqlToHtmlDate($Result4[$i]["PDate"],".")."</s></td>";
										$contract .= "<td align='right'>".$Result4[$i]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
										$contract .= "<td align='right'>".$Result4[$i]["PAmount"]." ".$_LANG["MoneyUnit"]."</td>";
										$contract .= "</tr>";
									}
									else
									{
										//$kalan = $Result4[$i]["PPayment"] - $Result4[$i]["PAmount"];
										$contract .= "<tr>";
										$contract .= "<td>".$Result4[$i]["POrder"].". Taksit, ".ConvertMysqlToHtmlDate($Result4[$i]["PDate"],".")."</td>";
										$contract .= "<td align='right'>".$Result4[$i]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
										$contract .= "<td align='right'>".$Result4[$i]["PAmount"]."</td>";
										$contract .= "</tr>";
									}
								}
								/*
								$contract .= "<tr>";
								$contract .= "<td>Ödenen Peşinat ".ConvertMysqlToHtmlDate($Result4[0]["PDate"], ".")."</td>";
								$contract .= "<td align='right'>".$Result4[0]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
								$contract .= "</tr>";
								for($i=1;$i<$Result4[0]["_count"];$i++)
								{
									$contract .= "<tr>";
									$contract .= "<td>".$Result4[$i]["POrder"].". Taksit, ".ConvertMysqlToHtmlDate($Result4[$i]["PDate"],".")."</td>";
									$contract .= "<td align='right'>".$Result4[$i]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
									$contract .= "</tr>";
								}
								*/	

								$contract .= "</table>";

								$contract .= "<table cellpadding='0' cellspacing='0' align='center' width='100%' ><tr><td align='justify'>";
								$contract .= "<br/>Yukarıda belirtilen taksitler için, yazılı ödeme tarihlerinde kredi kartı hesabıma borç olarak kayıt edilmesini aşağıdaki sözleşme şartları dahilinde kabul ve taahhüt ederim.";
								$contract .= "<ol>";
								$contract .= "<li>Ödeme tarihinden birinin kredi kartınızın son kullanma tarihinden sonra olması durumunda kartınızın geçerlilik tarihi bitiminde ilgili banka tarafından
								otomatikman verileceği varsayımından hareketle bu ödeme emri hazırlanmıştır. Kredi kartının herhangi bir sebeple yenilenmesi halinde aşağıda belirtilen
								telefon veya fax numaralarına haber vermeniz taksit borcunuz varsa ödeme yapmanız gerekmektedir.</li>";
								$contract .= "<li>Kredi kartınızın son ödeme tarihinden önce çalınma, kaybolma vesaire gibi nedenlerle iptali söz konusu olduğunda lütfen aşağıdaki numaralara bilgi veriniz.</li>";
								$contract .= "<li>Kredi kartı hesabınızdan provizyon alınmadığında veya herhangi bir şekilde kredi kartınızdan tarafımıza ödeme yapılmaması halinde kalan taksitlerin
								tamamının bir ihtar veya ihbara gerek kalmaksızın muaccel hale geleceğini kart sahibi (borçlu) kabul etmiştir. Ayrıca muaccel hale gelen borç miktarı üzerinden aylık %5 temerrüt faizini 
								yine muaccel hale gelen borç miktarının %10'u oranında cezai şart ve yeni miktar üzerinden %10 avukatlık ücretini ödeyeceğini kart sahibi borçlu kabul ve taahhüt eder.</li>";
								$contract .= "<li>Taşıma ücreti bir eğitim öğretim yılının tamamı için kararlaştırılmış olduğunu, eğitim öğretim yılı içerisindeki resmi tatil, sömestre tatili ve sair hizmet verilmeyen 
								günler içinücretten mahsup istenemeyeceğini kabul ederim. (Ücretin taksitlendirilmiş olması aylık olduğu anlamına gelmeyip, sadece ödeme kolaylığı sağlama amacına yöneliktir.)</li>";
								$contract .= "<li>Velinin/Vasisin/Sorumlunun hizmet almaktan vazgeçmesi ücret ödememe nedeni değildir. Veli/Vasis/Sorumlu hizmet almaktan vazgeçse de bu sözleşmede kararlaştırılan ücretin tamamından sorumludur. Ancak yolcunun başka bir
								Kuruma/Firmaya kayıt aldırması veya doktor raporu ile belgelenmek kaydıyla 30 gün ve üzerinde tedavi gerektiren bir hastalık nedeniyle okula devam edememesi nedeniyle veli hizmet almaktan vazgeçer ve bu durumu 15 gün önceden yazılı olarak
								bildirir ise, veli/vasis/sorumlu toplam ücretin hizmet verilmesi kararlaştırılan toplam gün sayısına bölünmesi suretiyle tespit edilecek günlük ücretin kalan gün sayısı
								(hizmet alınamayacak gün sayısı) ile çarpımı sonucu tespit edilecek rakam kadar borcundan kurtulur. Bildirimde bulunmaması halinde hizmet alamasa da ücretin
								tamamını ödemeyi kabul ve taahhüt eder.</li>";
								$contract .= "<li>Velisi bulunduğu öğrencinin servis araçlarına verdiği maddi zararları (az yada çok)sebebe bağlı bulunmaksızın, okul idaresince yapılacak incelemede,
								öğrencinin asli kusuru olduğu tesbit edilmesi durumunda, hiçbir itiraz öne sürmeksizin ödemeyi kabul eder.</li>";
								$contract .= "<li>Tebligat adresleri kart sahibi (borçlunun) bildirdiği ".$addressfull." adresidir, ve daha sonra yapılacak adres değişikliklerini kart sahibi en geç bir hafta içerisinde yazılı olarak satıcı firmaya bildirmek zorundadır.</li>";
								$contract .= "<li>Doğacak ihtilaf halinde ANKARA Mahkemeleri ve Adliyesi yetkilidir.</li>";
								$contract .= "<li>Kart sahibi borçlunun toplam borcu ".$kalanmiktar." ".$_LANG["MoneyUnit"]."'dir (".MoneyDoubleToText($kalanmiktar)."). Bu borcu bu sözleşme dahilinde kart sahibi (borçlu) kayıtsız şartsız ödemeyi kabul ve taahhüt eder.</li>";
								$contract .= "</ol>";
								$contract .= "</td></tr></table><br/>";

								$contract .= "<table border='0' cellpadding='0' cellspacing='0'  width='100%'><tr align='center'><td><b>TAŞIMAYI YAPAN FİRMA</b></td><td><b>YOLCU/YOLCUDAN SORUMLU KART SAHİBİ (BORÇLU)</b><br/></td></tr>";
								$contract .= "<tr align='center'><td valign='top'>".$Result8["UCOMPANY"]."<br/>".$Result8["CompanyAddress"]."<br/>Tel: ".$Result8["CompanyTelephone"]." Faks: ".$Result8["CompanyFaxs"]."<br/>".$Result8["CompanyTaxsPlace"]." : ".$Result8["CompanyTaxsNo"]."<br/><br/>Sorumlu Personel: ".$Result9["UNAME"]." ".$Result9["USIRNAME"]."<br/>Imza</td><td valign='top'>".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]."<br/>".date("d.m.Y")."<br/>Imza</td></tr>";
								$contract .= "</table>";
								echo $contract;
?>
			</td>
        </tr>
      </table>
<?php
}
}
?>