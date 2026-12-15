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

			  $moneycheck2 = ($Result["PPrice"] - ($Result["PPrice"] * ($Result["PDiscount"]/100)));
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
		
		if($ResultControl["ID"] > 0 && $Result4[1]["PCheck"]==0 && $Result4[1]["PCancel"]==0 && $Result4[0]["PCheck"]==1)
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
      <table width="100%" border="0" cellpadding="0" cellspacing="0" class="contract" >
        <tr> 
          <td> 
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr> 
                        <td>				
                          <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td> 
								<?php
								$contract = "<div align='center'><span align='center'><b>YOLCU TAŞIMACILIĞI SÖZLEŞMESİ</b><br/></span></div>";
								$contract .= "<div align='right'><span align='center'><b>".RecordIDGeneratorDe("C", $Result["ID"])."</b></span></div>";
								$contract .= "<b>TARAFLAR</b><br/>";
								$contract .= "<b>YOLCU/YOLCUDAN SORUMLU KİŞİ:</b> ".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]."<br/>";
								$school = CheckOrganizationInTree(0, $Result4[0]["PassengerID"]);
								if($school != 0 || $school != "") $contract .= "<b>TAŞIMA İHTİYACI OLAN KURUM/FİRMA:</b> ".$school."<br/>";
								else $contract .= "<b>TAŞIMA İHTİYACI OLAN KURUM/FİRMA:</b> .........................................................<br/>";
								$contract .= "<b>TAŞIMAYI YAPAN FİRMA:</b> ".$Result8["UCOMPANY"]."<br/><br/>";
								$thisyear = date("Y");
								$thismount = date("m");
								if($thismount > 7)
								{
									$donem = $thisyear."-".($thisyear+1);
								}
								else $donem = $thisyear."-".($thisyear+1);

								if($Result["Going"])
								{
									$going = $Result["PAddress"]." ".$Result["PZipcode"]." ".$Result["PState"]."/".$Result["PCity"]." adresinden ".ConvertMysqlToHtmlDate($Result["GFDate"],".")."-".ConvertMysqlToHtmlDate($Result["GSDate"], ".")
									." tarihleri arasında TAŞIMA İHTİYACI OLAN KURUM/FİRMA'ya geliş";
								}
								else $going = "";
								if($Result["Returning"])
								{
									$returning = $Result["PAddress2"]." ".$Result["PZipcode2"]." ".$Result["PState2"]."/".$Result["PCity2"]." adresine ".ConvertMysqlToHtmlDate($Result["RFDate"], ".")."-".ConvertMysqlToHtmlDate($Result["RSDate"], ".")
									." tarihleri arasında TAŞIMA İHTİYACI OLAN KURUM/FİRMA'dan dönüş olarak taşınması işinin düzenlenmesi.";
								}
								else $returning = "";
								
								if($going != "" && $returning != "")
								{
									$ve = "ve";
								}
								else $ve = "";
								
								$contract .= "<b>İŞİN KONUSU</b><br/> ".$donem." Döneminde, ".$Result["PName"]." ".$Result["PSirname"]." yolcusunun kaydının devam ettiği süre içerisinde,
								 taşımacının mesuliyeti altında, belirlenen ücret mukabilinde, yolcunun ".$going." ".$ve." ".$returning."<br/><br/>";
								
								$tasimabedeli = $Result["PPrice"];
								$tasimabedeli = number_format($tasimabedeli,2,'.','');
								$taksitsayisi = $Result["PInstalment"];
								$taksitgunu = ConvertMysqlTodmY($Result4[1]["PDate"]);
								
								$contract .= "<b>SERVİS ÜCRETİ</b><br/> Semtlerin ".$school." olan mesafelerine göre Kısa, Yakın, Orta ve Uzak Çok Uzak mesafe şeklinde fiyatlandırma yapılmaktadır. Bu çerçeve dahilinde
								".$donem." Öğretim yılı taşıma bedeli ".$tasimabedeli." ".$_LANG["MoneyUnit"]." (".MoneyDoubleToText($tasimabedeli).") olup, aylık değil yıllıktır. Bu kapsamda sözleşme ile ".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]." ve ".$Result8["UCOMPANY"]." arasında bir taşımacılık 
								döneminin tamamı için sözleşme yapılmıştır, ücretin taksitler halinde ödenmesi ücretin aylık olduğu manasına gelmemekte olup, ".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]."'e ödeme kolaylığı sağlanması için ".$taksitsayisi." 
								taksit üzerinden taksitlendirme yapılmıştır. Veli hizmet almaktan vazgeçse de kararlaştırılan ücretin tamamını ödemek zorundadır; öğrencinin okul kaydının başka bir okula alınması
								ve bu sebeple hizmet alınamaması bunun tek istisnasıdır. Taksitlerin başlangıç tarihi ".(ConvertMysqlToHtmlDate($Result4[1]["PDate"], "."))." olmak
								üzere her ayın en geç ".($taksitgunu["d"]+0).". gününde
								tahsil edilir. Peşin ödemelerde %5 indirim uygulanır. Fiyatlarımıza KDV dahildir.<br/><br/>";
								
								$contract .= "<b>TAŞIMACININ YÜKÜMLÜLÜKLERİ</b>
								<ul>
								<li>Şirket; servis araçlarını Karayolları Trafik Kanunu ve Okul Servis Araçları Hizmet Yönetmeliğine ve mevcut tüm mevzuatlarıyla hizmet süresince yürürlüğe girecek tüm yasal 
								yükümlülüklere uygun bulundurmayı taahhüt eder. </li>
								<li>Tüm servis araçlarının, Karayolları ve Okul Servis Araçları Hizmet Yönetmeliğine uygun olarak emniyet düzenlemelerinin sağlanması, gerekli donanıma haiz trafik yasa ve 
								kurallarına uygun her türlü tertibata sahip olması esastır ve bu yükümlülükler ".$Result8["UCOMPANY"]." ile araç sürücüleri tarafından yerine getirilecektir. Şirket mevzuat 
								değişikliğine, değişiklik tarihine uymak zorundadır.</li>
								<li>".$Result8["UCOMPANY"]." Okul Servis Araçları Hizmet Yönetmeliğinin değişik maddelerinde öngörülen oku servis taşıtlarına zorunlu mali sorumluluk sigortası, ferdi kaza ve koltuk sigortası yaptırmak zorundadır.</li>
								<li>Araçların sürücü veya sahiplerinin herhangi bir şekilde karıştığı kaza, trafik suçları, yasalarının ihlali gibi hususlarda öğrenciler ve veliler taraf teşkil etmeyecektir.</li>
								<li>Araç içi düzeni sağlamak, öğrencilerin inme ve binmeleri sırasında yardımcı olmak Şirket personelinin sorumluluğunda olup, araç içerisinde görevli personeli (Öğretmen & Personel) yetkilidir.</li>
								<li>Herhangi bir suretle servis aracının arızalanması, sürücünün görevi yapamayacak olması, hava ve yol koşulları ile grev ve benzeri sebeplerle aracın hizmet yapamaması durumunda, öğrencilerin yedek sürücü, 
								yedek araç ve şartname koşullarına uygun kiralık başka bir araçla okula gelmeleri veya dönmeleri sağlanacaktır.</li>
								<li>Aracın iç ve dış temizliğine gerekli özen gösterilecek, aracın her gün temizliği yapılacaktır.</li>
								<li>Taşımacı, servislerde çalışan personelini güvenilir ve tecrübeli kişilerden oluşturacaktır.</li>
								</ul>
								";

								$contract .= "<b>YOLCU/YOLCUDAN SORUMLU KİŞİNİN YÜKÜMLÜLÜKLERİ</b>
								<ul>
								<li>Veli öğrencinin okul ders başlama saatine yetişebilmesi için öğrencinin zamanında hazır olmasını sağlayacaktır. (Bu zaman firma yetkililerince veliye bildirilecektir.)</li>
								<li>Öğrencinin herhangi bir nedenle servise binemeyecek olması halinde mutlaka şirket merkezine, okulda bulunan firma temsilcisine veya servis sürücüsüne en az 1(bir) saat öncesinde haber vermek zorundadır.</li>
								<li>Emniyet kemerinin bağlanması hususuna dikkat edilmelidir.</li>
								<li>Veli adres değişikliğini taşımacıya en az 10 gün önceden yazılı olarak bildirmelidir. Servis değişiklik talepleri ise taşımacının araç kapasitesi durumu göz önüne alınarak değerlendirilir.</li>
								<li>Veli, taşıma ücretinin bir eğitim öğretim yılının tamamı için kararlaştırılmış olduğunu, eğitim öğretim yılı içerisindeki resmi tatil, sömestre tatili ve sair hizmet verilmeyen günler için ücretten mahsup 
								istenemeyeceğini kabul eder. Ücretin taksitlendirilmiş olması aylık olduğu anlamına gelmeyip, sadece ödeme kolaylığı sağlama amacına yöneliktir.</li>
								<li>Velinin hizmet almaktan vazgeçmesi ücret ödememe nedeni değildir. Veli hizmet almaktan vazgeçse de bu sözleşmede kararlaştırılan ücretin tamamından sorumludur. Ancak öğrencinin başka bir okula kayıt aldırması 
								veya doktor raporu ile belgelenmek kaydıyla 30 gün ve üzerinde tedavi gerektiren bir hastalık nedeniyle okula devam edememesi nedeniyle veli hizmet almaktan vazgeçer ve bu durumu 15 gün önceden yazılı olarak 
								bildirir ise, veli toplam ücretin hizmet verilmesi kararlaştırılan toplam gün sayısına bölünmesi suretiyle tespit edilecek günlük ücretin kalan gün sayısı (hizmet alınamayacak gün sayısı) ile çarpımı sonucu tespit 
								edilecek rakam kadar borcundan kurtulur. Bildirimde bulunmaması halinde hizmet alamasa da ücretin tamamını ödemeyi kabul ve taahhüt eder.</li>
								<li>Velisi bulunduğu öğrencinin servis araçlarına verdiği maddi zararları (az yada çok) sebebe bağlı bulunmaksızın, okul idaresince yapılacak incelemede, öğrencinin asli kusuru olduğu tespit edilmesi durumunda, 
								hiçbir itiraz öne sürmeksizin ödemeyi kabul eder.</li>
								</ul>
								";
								
								$contract .= "<b>DİĞER HÜKÜMLER</b><br/>
								Taraflar okulun belirlediği kurallara taşıma süresince uymak, hizmet esasına yakışır davranışlarda bulunmak zorundadır.<br/><br/>";

								$contract .= "<b>UYUŞMAZLIKLAR</b><br/>
								Uyuşmazlıklarda tarafların iyi niyeti yaklaşımları esas olacak, çözümsüzlük halinde Ankara Mahkemeleri ve İcra daireleri yetkili olacaktır.<br/><br/>";
								
								$contract .= "İş bu sözleşme 2(iki) nüsha halinde düzenlenmiş olup ".(date("d.m.Y"))." tarihinde taraflarca imza altına alınmıştır.<br/>";

								echo $contract;

?>
                              </td>
                            </tr>
                          </table>
                          
						</td>
					</tr>
				  </table>
						</td>
					</tr>
				  </table>
            <?php
								if($Result4[0]["PTaxsNo"] != "") $vd = "<br/>VD/No: ".$Result4[0]["PTaxsNo"];
								else $vd = "";
								
								$contract = "<br/><table border='0' cellpadding='0' cellspacing='0'  width='100%' class='FormWhite2'><tr><td align='center'><b>TAŞIMAYI YAPAN FİRMA</b></td><td align='center'><b>YOLCU/YOLCUDAN SORUMLU KİŞİ</b></td></tr>";
								$contract .= "<tr><td valign='top' align='center'>".$Result8["UCOMPANY"]."<br/>".$Result8["CompanyAddress"]."<br/>Tel: ".$Result8["CompanyTelephone"]." Faks: ".$Result8["CompanyFaxs"]."<br/>".$Result8["CompanyTaxsPlace"]." : ".$Result8["CompanyTaxsNo"]."<br/><br/>Sorumlu Personel: ".$Result9["UNAME"]." ".$Result9["USIRNAME"]."<br/>İmza</td><td valign='top' align='center'>".$Result4[0]["PAddress"].$vd."<br/><br/>".$Result4[0]["PName"]." ".$Result4[0]["PSirname"]." <br/>İmza</td></tr>";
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