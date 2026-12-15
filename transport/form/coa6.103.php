<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template, $URLPE, $HOSTNAME;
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
		  	  require_once("include/PolimoreTennis.php");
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
		
		if($ResultControl["ID"] > 0 && $Result4[0]["PCheck"]==1)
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
								$senetmeglag = $toplammiktar - $Result4[0]["PAmount"];
								if($Result4[0]["PCardType"] ==1)$kartcinsi = "Visa";
								else if($Result4[0]["PCardType"] ==2)$kartcinsi = "Eurocard";
								else if($Result4[0]["PCardType"] ==3)$kartcinsi = "Mastercard";

								$thisyear = date("Y");
								$thismount = date("m");
								if($thismount > 7)
								{
									$donem = $thisyear."-".($thisyear+1);
								}
								else $donem = $thisyear."-".($thisyear+1);
								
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

								$contract = "<br/><table><tr><td  align='justify'><div align='center'><span align='center'><b>TAAHHÜTNAME ve ÖDEME PLANI ÖRNEĞİ<br/>(ÖRNEK AMACIYLA HAZIRLANMIŞTIR GERÇEĞİNİN YERİNE KULLANILAMAZ)</b><br/><br/></span></div>";
								
								$ogrenciadi = $Result["PName"]." ".$Result["PSirname"];
								
								$contract .= "<div align='right'><span align='center'><b>".RecordIDGeneratorDe("C", $Result["ID"])."</b><br/><br/></span></div>";
								$contract .= "Velisi/Vasisi/Sorumlusu bulunduğum ".$ogrenciadi." isimli yolcumun ".$donem." dönemi boyunca Kuruma/Firmaya taşınması hizmeti 
								karşılığı olarak aşağıda belirtilen taksit tutarlarını ödeme tarihinde bu sözleşme ile ".$Result8["UCOMPANY"]."'ne aşağıda belirtilen 
								özel maddelere riayet ederek ödemeyi kabul ve taahüt ederim.
								<br/><br/>";
								$contract .= "<ol>";
								$contract .= "<li>Taşıma ücreti ".$donem." döneminin tamamı için kararlaştırılmış olduğunu, dönem içerisindeki resmi tatil, sömestre tatili 
								ve sair hizmet verilmeyen günler için ücretten mahsup istenmeyeceğini kabul ederim. (Ücretim taksitlendirilmiş olması aylık olduğu anlamına gelmeyip, 
								sadece ödeme kolaylığı sağlama amacına yöneliktir.)</li>";
								$contract .= "<li>Velinin/Vasisin/Sorumlunun hizmet almaktan vazgeçmesi ücret ödememe nedeni değildir. Veli/Vasis/Sorumlu hizmet almaktan vazgeçse de bu sözleşmede kararlaştırılan 
								ücretin tamamından sorumludur. Ancak yolcunun başka bir Kuruma/Firmaya geçmesi veya doktor raporu ile belgelenmek kaydıyla 30 gün ve üzerinde 
								tedavi gerektiren bir hastalık nedeniyle okula devam edememesi nedeniyle Veli/Vasis/Sorumlu hizmet almaktan vazgeçer ve bu durumu 15 gün önceden yazılı olarak 
								bildirir ise, Veli/Vasis/Sorumlu toplam ücretin hizmet verilmesi kararlaştırılan toplam gün sayısına bölünmesi suretiyle tespit edilecek günlük ücretin kalan 
								gün sayısı (hizmet alınamayacak gün sayısı) ile çarpımı sonucu tespit edilecek rakam kadar borcundan kurtulur. Bildirimde bulunmaması halinde 
								hizmet alamasa da ücretin tamamını ödemeyi kabul ve taahhüt eder.</li>";
								$contract .= "<li>Veli/Vasis/Sorumlu bulunduğum yolcunun servis araçlarına verdiği maddi zararları (az yada çok) sebebe bağlı olmaksızın ve hiçbir 
								itiraz etmeden ödemeyi kabul ve taahhüt ederim.</li>";
								$contract .= "</ol>";
								$contract .= "Taşıma ücreti karşılığı olarak ".$instalment." adet toplam ".$senetmeglag." ".$_LANG["MoneyUnit"]." (".MoneyDoubleToText($senetmeglag).") meblağlı senet tanzim olunmuş ve ".$Result8["UCOMPANY"]."'ne 
								teslim edilmiştir. Aşağıda belirtilen taksitlerin ikisinin üst üste veya senet bedelinin %20'sine karşılık gelen taksitin zamanında ödenmemesi halinde ".$Result8["UCOMPANY"]."'nin 
								senedi vadeyi beklemeksizin icraya koymasına muvafakat ederim; aşağıda belirtilen taksit tutarlarını zamanında ödemeyi kabul ve taahhüt ederim.<br/><br/>";
								$contract .= "İş bu senet üzerindeki beyan ettiğim adres bilgileri doğrudur. Değişiklikleri 10 gün içerisinde yazılı olarak bildireceğim. Aksi takdirde yapılacak 
								her türlü tebligatı geçerli sayacağımı kabul beyan ve taahhüt ederim.<br/><br/></td></tr></table>";

								$contract .= "<table cellpadding='1' cellspacing='1' bordercolor='#000000' align='center'>";
								$contract .= "<tr>";
								$contract .= "<td align='center'><b>Ödeme Tarihi</b></td>";
								$contract .= "<td align='center'><b>Ödeme Tutarı</b></td>";
								$contract .= "<td align='center'><b>Ödenen</b></td>";
								$contract .= "</tr>";
								
								$kalan = 0;
								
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

								$contract .= "</table><br/>";

								

								$contract .= "<table border='0' cellpadding='0' cellspacing='0'  width='100%'><tr align='center'><td><b>TAŞIMAYI YAPAN FİRMA</b></td><td><b>YOLCU/YOLCUDAN SORUMLU KİŞİ (BORÇLU)</b><br/></td></tr>";
								$contract .= "<tr align='center'><td valign='top'>".$Result8["UCOMPANY"]."<br/>".$Result8["CompanyAddress"]."<br/>Tel: ".$Result8["CompanyTelephone"]." Faks: ".$Result8["CompanyFaxs"]."<br/>".$Result8["CompanyTaxsPlace"]." : ".$Result8["CompanyTaxsNo"]."<br/><br/>Sorumlu Personel: ".$Result9["UNAME"]." ".$Result9["USIRNAME"]."<br/></td><td valign='top'>".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]."<br/>".date("d.m.Y")."<br/></td></tr>";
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