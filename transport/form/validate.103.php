<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template;
?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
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

<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;
	if(!isset($_POST["name"]) && !isset($_POST["sirname"]) && !isset($_POST["sirname"]))
	{
		$message = "Hata 1: İsim, soyisim ve T.C. kimlik boş geçilemez.";
		$error = 1;
	}

	if(isset($_POST["name"]) && isset($_POST["sirname"]) && isset($_POST["sirname"]))
	{

		if(isset($_POST["price"]))
		{
			if($_POST["price"]>0)
			{
				if(isset($_POST["instalment"]))
				{
					if($_POST["instalment"] == 0 || $_POST["instalment"] == "")
					{
						$_POST["mountprice"] = $_POST["price"];
					}
					else
					{
						$_POST["mountprice"] = ($_POST["price"] / $_POST["instalment"]);
					}
				}
				else
				{
					$_POST["mountprice"] = $_POST["price"];
				}
			}
			else
			{
				if($_POST["mountprice"]>0)
				{
					if(isset($_POST["instalment"]))
					{
						if($_POST["instalment"] == 0 || $_POST["instalment"] == "")
						{
							$_POST["price"] = $_POST["mountprice"];
						}
						else
						{
							$_POST["price"] = $_POST["mountprice"] * $_POST["instalment"];
						}
					}
					else
					{
						$_POST["price"] = $_POST["mountprice"];
					}
				}
			}
			
		}	
		else
		{
			if($_POST["mountprice"]>0)
			{
				if(isset($_POST["instalment"]))
				{
					if($_POST["instalment"] == 0 || $_POST["instalment"] == "")
					{
						$_POST["price"] = $_POST["mountprice"];
					}
					else
					{
						$_POST["price"] = $_POST["mountprice"] * $_POST["instalment"];
					}
				}
				else
				{
					$_POST["price"] = $_POST["mountprice"];
				}
			}
			
		}
		
	
		
		if($_POST["name"] == "")
		{
			$message = "Hata 2: İsim boş geçilemez.";
			$error = 3;
		}
		else if($_POST["sirname"] == "")
		{
			$message = "Hata 3: İsim boş geçilemez.";
			$error = 4;
		}
		else if($_POST["ssn"] == "")
		{
			$message = "Hata 5: T.C. kimlik boş geçilemez.";
			$error = 5;
		}
		else if (preg_match('/[^0-9]/', $_POST["ssn"]))
		{
			$message = "Hata 6: T.C Kimlik sayılardan olumalıdır.";
			$error = 6;
		}
		else if($_POST["status"] == "0" || $_POST["status"]== "")
		{
			$message = "Hata 8: Statü belirlemelisiniz.";
			$error = 8;
		}
		else if(($_POST["city"] == "0" || $_POST["city"] == "") && $_POST["going"])
		{
			$message = "Hata 9: Gidiş için şehir belirlemelisiniz.";
			$error = 9;
		}
		else if(($_POST["city2"] == "0" || $_POST["city2"] == "") && $_POST["returning"])
		{
			$message = "Hata 18: Dönüş için şehir belirlemelisiniz.";
			$error = 9;
		}
		else if($_POST["telephone"] == "0" || $_POST["telephone"] == "")
		{
			$message = "Hata 10: Telefon numarası girmelisiniz.";
			$error = 10;
		}
		else if (preg_match('/[^0-9]/', $_POST["telephone"]))
		{
			$message = "Hata 11: Telefon numarası rakamlardan oluşmalıdır.";
			$error = 11;
		}
		else if($_POST["state"] == "0" || $_POST["state"] == "")
		{
			$message = "Hata 13: Semt boş geçilemez.";
			$error = 13;
		}
		else if($_POST["address"] == "0" || $_POST["address"] == "")
		{
			$message = "Hata 14: Adres boş geçilemez.";
			$error = 14;
		}
		else if (preg_match('/[^0-9]/', $_POST["price"]))
		{
			$message = "Hata 15: Ücret rakamlardan olusmalıdır. Virgül içermez, nokta içerebilir.";
			$error = 15;
		}
		else if (preg_match('/[^0-9]/', $_POST["instalment"]))
		{
			$message = "Hata 16: Taksit sayısı rakamlardan oluşmalıdır. Virgül içermez, nokta içerebilir.";
			$error = 16;
		}
		else if($_POST["paymenttype"] == "0")
		{
			$message = "Hata 18: Ödeme türü boş geçilemez.";
			$error = 17;
		}
		else if (preg_match('/[^0-9]/', $_POST["totalpayment"]))
		{
			$message = "Hata 19: Toplam ödeme rakamlardan oluşmalıdır.";
			$error = 17;
		}
	}

	if($_POST["instalment"] == 0)
	{
		$_POST["instalment"] = 1;
	}

	if($_POST["instalment"] == "")
	{
		$_POST["instalment"] = 1;
	}
	
	if(!isset($_POST["discount"]))
	{
		if(isset($_POST["discountcash"]))
		{
			if($_POST["discountcash"] > 0)
			{
				$_POST["discount"] = 0;
			}
			
		}
	}
	else if(isset($_POST["discount"]))
	{
		if($_POST["discount"] > 0)
		{
			$_POST["discountcash"] = 0;
		}
		else if($_POST["discountcash"] > 0)
		{
			$_POST["discount"] = 0;
		}
		else
		{
			$_POST["discount"] = 0;
			$_POST["discountcash"] = 0;
		}
	}


	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}
	
	if(isset($_POST["going"]) && isset($_POST["returning"]) && $_POST["address2"] == "" && $_POST["zipcode2"] == "" && $_POST["province2"]=="" && $_POST["state2"]=="")
	{
		$_POST["address2"] = $_POST["address"];
		$_POST["zipcode2"] = $_POST["zipcode"];
		$_POST["province2"] = $_POST["province"];
		$_POST["state2"] = $_POST["state"];
		$_POST["city2"] = $_POST["city"];
	}
	if(isset($_POST["going"]) && isset($_POST["returning"]) && $_POST["address"] == "" && $_POST["zipcode"] == "" && $_POST["province"]=="" && $_POST["state"]=="")
	{
		$_POST["address"] = $_POST["address2"];
		$_POST["zipcode"] = $_POST["zipcode2"];
		$_POST["province"] = $_POST["province2"];
		$_POST["state"] = $_POST["state2"];
		$_POST["city"] = $_POST["city2"];
	}
	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle  ".RecordIDGeneratorDe("C", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Kimlik/Sorumlu Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td><?php echo $_POST["name"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td> <?php echo $_POST["sirname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Sorumlu Adı</strong></td>
                            <td> <?php echo $_POST["responsiblename"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Sorumlu Soyadı</strong></td>
                            <td> <?php echo $_POST["responsiblesirname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Statusu</strong></td>
                            <td> <?php echo $_POST["status"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bölüm/Sınıf</strong></td>
                            <td> <?php echo $_POST["department"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bölüm/Sınıf/Sicil No</strong></td>
                            <td> <?php echo $_POST["departmentno"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Kan Grubu</strong></td>
                            <td> <?php echo $_POST["bloodtype"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td> <?php echo $_POST["ssn"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td> <?php echo $_POST["telephone"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>e-posta</strong></td>
                            <td> <?php echo $_POST["email"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Ödeme Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Ücret</strong></td>
                            <td> 
							<?php
							if (isset($_POST["price"]) && $_POST["price"] !== '') {
								// Virgül girildiyse noktaya çevir ve sayısal değere dönüştür
								$hamFiyat = str_replace(',', '.', $_POST["price"]);
								
								if (is_numeric($hamFiyat)) {
									$Temp = number_format((float)$hamFiyat, 2, ',', '.');
									echo $Temp . " ₺";
								} else {
									echo "Geçersiz fiyat formatı.";
								}
							}
							?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Aylık Ücret</strong></td>
                            <td> 
							<?php
							if (isset($_POST["mountprice"]) && $_POST["mountprice"] !== '') {
								// Virgül girildiyse noktaya çevir ve sayısal değere dönüştür
								$hamFiyat = str_replace(',', '.', $_POST["mountprice"]);
								
								if (is_numeric($hamFiyat)) {
									$Temp = number_format((float)$hamFiyat, 2, ',', '.');
									echo $Temp . " ₺";
								} else {
									echo "Geçersiz fiyat formatı.";
								}
							}
							?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Taksit Sayısı</strong></td>
                            <td> <?php echo $_POST["instalment"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Ödeme Şekli</strong></td>
                            <td> <?php echo $_POST["paymenttype"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İndirim % (Yüzde)</strong></td>
                            <td> <?php echo $_POST["discount"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İndirim Nakit (<?php print $_LANG["MoneyUnit"]; ?>)</strong></td>
                            <td> <?php echo $_POST["discountcash"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Oranı %</strong></td>
                            <td> <?php echo $_POST["taxs"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Peşin Ödenen</strong></td>
                            <td> 

							<?php
							if (isset($_POST["totalpayment"]) && $_POST["totalpayment"] !== '') {
								// Virgül girildiyse noktaya çevir ve sayısal değere dönüştür
								$hamFiyat = str_replace(',', '.', $_POST["totalpayment"]);
								
								if (is_numeric($hamFiyat)) {
									$Temp = number_format((float)$hamFiyat, 2, ',', '.');
									echo $Temp . " ₺";
								} else {
									echo "Geçersiz fiyat formatı.";
								}
							}
							?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Aracı Payı (Aylık)</strong></td>
                            <td> <?php echo $_POST["mediatorportion"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Gidiş Adres Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adres</strong></td>
                            <td> <?php echo $_POST["address"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> <?php echo $_POST["zipcode"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> <?php echo $_POST["province"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td> <?php echo $_POST["state"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> <?php echo $_POST["city"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Dönüş Adres Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adres</strong></td>
                            <td> <?php echo $_POST["address2"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> <?php echo $_POST["zipcode2"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> <?php echo $_POST["province2"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td> <?php echo $_POST["state2"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> <?php echo $_POST["city2"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Gidiş</strong>
                        <?php 
						  if(!isset($_POST["going"]))echo $check0;
						  else
						  {
						  	if($_POST["going"] == 0) echo $check0;
						  	else echo $check1;
						  }
						  // <input name="going" type="checkbox" id="going" value="" />
						  ?>
                        </legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Başlangıç Saati</strong></td>
                            <td> <?php echo $_POST["gftimehours"]; ?> : <?php echo $_POST["gftimeminutes"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> <?php echo $_POST["gstimehours"]; ?> : <?php echo $_POST["gstimeminutes"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> <?php echo $_POST["gfdate"];
								?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> <?php echo $_POST["gsdate"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> <?php echo $_POST["gdistance"]; ?> Km</td>
                          </tr>
                          <tr> 
                            <td colspan="2">Pts 
                              <?php 
							  if(!isset($_POST["gdaymon"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaymon"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaymon" type="checkbox" id="gdaymon" value="" />
							  ?>
                              Sal 
                              <?php 
							  if(!isset($_POST["gdaytue"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaytue"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaytue" type="checkbox" id="gdaytue" value="" />
							  ?>
                              Car 
                              <?php 
							  if(!isset($_POST["gdaywed"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaywed"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaywed" type="checkbox" id="gdaywed" value="" />
							  ?>
                              Per 
                              <?php 
							  if(!isset($_POST["gdaythu"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaythu"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaythu" type="checkbox" id="gdaythu" value="" />
							  ?>
                              Cum 
                              <?php 
							  if(!isset($_POST["gdayfri"]))echo $check0;
							  else
							  {
							  	if($_POST["gdayfri"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdayfri" type="checkbox" id="gdayfri" value="" />
							  ?>
                              Cts 
                              <?php 
							  if(!isset($_POST["gdaysat"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaysat"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaysat" type="checkbox" id="gdaysat" value="" />
							  ?>
                              Pzr 
                              <?php 
							  if(!isset($_POST["gdaysun"]))echo $check0;
							  else
							  {
							  	if($_POST["gdaysun"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="gdaysun" type="checkbox" id="gdaysun" value="" /> 
							  ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Dönüş</strong>
                        <?php 
						  if(!isset($_POST["returning"]))echo $check0;
						  else
						  {
						  	if($_POST["returning"] == 0)echo $check0;
						  	else echo $check1;
						  }
						  // <input name="returning" type="checkbox" id="returning" value="" />
						  ?>
                        </legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Başlangıç Saati</strong></td>
                            <td> <?php echo $_POST["rftimehours"]; ?> : <?php echo $_POST["rftimeminutes"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> <?php echo $_POST["rstimehours"]; ?> : <?php echo $_POST["rstimeminutes"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> <?php echo $_POST["rfdate"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> <?php echo $_POST["rsdate"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> <?php echo $_POST["rdistance"]; ?> Km</td>
                          </tr>
                          <tr> 
                            <td colspan="2">Pts 
                              <?php 
							  if(!isset($_POST["rdaymon"]))echo $check0;
							  else
							  {
							  	if($_POST["rdaymon"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaymon" type="checkbox" id="rdaymon" value="" />
							  ?>
                              Sal 
                              <?php 
							  if(!isset($_POST["rdaytue"]))echo $check0;
							  else
							  {
							  	if($_POST["rdaytue"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaytue" type="checkbox" id="rdaytue" value="" />
							  ?>
                              Car 
                              <?php 
							  if(!isset($_POST["rdaywed"]))echo $check0;
							  else
							  {
							  	if($_POST["rdaywed"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaywed" type="checkbox" id="rdaywed" value="" />
							  ?>
                              Per 
                              <?php 
							  if(!isset($_POST["rdaythu"]))echo $check0;
							  else
							  {
							  	if($_POST["rdaythu"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaythu" type="checkbox" id="rdaythu" value="" />
							  ?>
                              Cum 
                              <?php 
							  if(!isset($_POST["rdayfri"]))echo $check0;
							  else
							  {
							  	if($_POST["rdayfri"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdayfri" type="checkbox" id="rdayfri" value="" />
							  ?>
                              Cts 
                              <?php 
							  if(!isset($_POST["rdaysat"]))echo $check0;
							  else
							  {
							  	if($_POST["rdaysat"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaysat" type="checkbox" id="rdaysat" value="" />
							  ?>
                              Pzr 
                              <?php 
							  if(!isset($_POST["rdaysun"]))echo $check0;
							  else
							  {	
							  	if($_POST["rdaysun"] == 0)echo $check0;
							  	else echo $check1;
							  }
							  // <input name="rdaysun" type="checkbox" id="rdaysun" value="" /> 
							  ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td colspan="2"><fieldset>
                        <legend><strong>Açıklayıcı Bilgiler</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              <?php
								 $Temp = str_replace("\n", "<br/>", $_POST["description"]);
								 echo $Temp; 
								?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td colspan="2" align="center"> 
                        <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>> 
                              <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
                        <br/> <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td> <form method="post">
                                <input name="record" type="hidden" id="record" value="Edit" />
                                <?php 
                                  $inputs = '';
                                  foreach ($_POST as $k => $v) {
                                      if ($k !== 'VALIDATE') {
                                          if (is_array($v)) {
                                              foreach ($v as $item) {
                                                  $safeKey = htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8');
                                                  $safeVal = htmlspecialchars((string)$item, ENT_QUOTES, 'UTF-8');
                                                  $inputs .= '<input name="' . $safeKey . '[]" type="hidden" value="' . $safeVal . '" />';
                                              }
                                          } else {
                                              $safeKey = htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8');
                                              $safeVal = htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
                                              $inputs .= '<input name="' . $safeKey . '" type="hidden" value="' . $safeVal . '" />';
                                          }
                                      }
                                  }
                                  echo $inputs;
						  ?>
                                 <input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form></td>
                            <?php if($error == 0){ ?>
                            <td> 
                              <?php 
						  if($_POST["recordid"] != 0)
						  {
						  	$kaydet = "Farklı Yere Kaydet";
							$_POST["record"] = "SaveAs";
						  }
						  else
						  {
						  	$kaydet = "Kaydet";
							$_POST["record"] = "Edit";
						  }
						  ?>
                              <form method="post">
                                <?php 
						  	print $inputs;
						  ?>
                                <?php SelectTreeBoxScript("tree"); ?>
                                <select name="node">
                                  <option value="0" selected >Bölüm seç...</option>
                                </select>
                                <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                              </form></td>
                            <?php } ?>
                            <?php if($_POST["recordid"] != 0 && $error == 0){ ?>
                            <td> <form method="post">
                                <?php 
						  	print $inputs;
						  ?>
                                <input name="record" type="hidden" id="record" value="Save" />
                                <input name="Input" type="submit" value="Kaydet" />
                                <input name="SAVEAS" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                              </form></td>
                            <?php } ?>
                          </tr>
                        </table></td>
                    </tr>

                  </table></td>
              </tr>
            </table>
            </fieldset>
			
			</td>
        </tr>
      </table>