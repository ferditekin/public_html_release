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
if($_POST["name"] == "")
{
	if($_POST["driverlist"] != "")
	{
		$str = "select * from Transport_Vehicle where (ORGID='".$_SESSION["ORGID"]."' AND ID = '".$_POST["driverlist"]."')";
		$driver = FetchDb($str);
		
		if((isset($driver["VDName"]) && !isset($_POST["name"])) && $driver["VDName"] != "") $_POST["name"] = $driver["VDName"];
		
		if((!isset($_POST["sirname"]) && isset($driver["VDSirname"])) && $driver["VDSirname"] != "")$_POST["sirname"] = $driver["VDSirname"];
		
		if((isset($driver["VDSSN"]) && !isset($_POST["ssn"])) && $driver["VDSSN"] != "")$_POST["ssn"] = $driver["VDSSN"];
		
		if((isset($driver["VDTelephone"]) && !isset($_POST["telephone"])) && $driver["VDTelephone"] != "")$_POST["telephone"] = $driver["VDTelephone"];		
		
	}
}

	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;
	if(!isset($_POST["name"]) && !isset($_POST["sirname"]) && !isset($_POST["numberplate"]))
	{
		$message = "Hata 1: İsim, soyisim ve plaka numarası kimlik boş geçilemez.";
		$error = 1;
	}

			$mark = "";
			$model = "";
			$modelyear = "";
			$capacity1 = "";
			$capacity2 = "";
			$dependent = "";

	if(isset($_POST["name"]) && isset($_POST["sirname"]) && isset($_POST["numberplate"]))
	{
		if($_POST["name"] == "")
		{
			$message = "Hata 2: İsim boş geçilemez.";
			$error = 3;
		}
		else if($_POST["sirname"] == "")
		{
			$message = "Hata 3: Soyisim boş geçilemez.";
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
		else if($_POST["drivinglicence"] == "0" || $_POST["drivinglicence"]== "")
		{
			$message = "Hata 8: Ehliyet türü belirlemelisiniz.";
			$error = 8;
		}
		else if($_POST["telephone"] == "0" || $_POST["telephone"] == "")
		{
			$message = "Hata 10: Telefon numarası girmelisiniz.";
			$error = 10;
		}
		else if(preg_match('/[^0-9]/', $_POST["telephone"]))
		{
			$message = "Hata 11: Telefon numarası rakamlardan oluşmalıdır.";
			$error = 11;
		}
		else if($_POST["serviceno"] == "")
		{
			$message = "Hata 12: Servis numarası boş geçilemez.";
			$error = 12;
		}
		if($_POST["numberplate"] == "" || $_POST["numberplate"] == "0")
		{
			$message = "Hata 15: Plaka boş geçilemez.";
			$error = 15;
		}
		
		if($_POST["numberplate"] != "" && $_POST["numberplate"] != "0")
		{
			$query = "select * from Transport_OrgVehicle where (VNumberPlate='".$_POST["numberplate"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			ConnectDb();
			$Result = FetchDb($query);
			if(isset($Result["VMark"]))$mark = $Result["VMark"];
			if(isset($Result["VModel"]))$model = $Result["VModel"];
			if(isset($Result["VModelYear"]))$modelyear = $Result["VModelYear"];
			if(isset($Result["VCapacity1"]))$capacity1 = $Result["VCapacity1"];
			if(isset($Result["VCapacity2"]))$capacity2 = $Result["VCapacity2"];
			if(isset($Result["VDependent"]))$dependent = $Result["VDependent"];
		}
		else
		{
			$mark = "";
			$model = "";
			$modelyear = "";
			$capacity1 = "";
			$capacity2 = "";
			$dependent = "";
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
	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle ".RecordIDGeneratorDe("B", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Araç Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Plaka No</strong></td>
                            <td><?php echo $_POST["numberplate"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Marka</strong></td>
                            <td> 
                              <?php echo $mark; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Modeli</strong></td>
                            <td> 
                              <?php echo $model; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Model Yılı</strong></td>
                            <td> 
                              <?php echo $modelyear; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Kapasite</strong></td>
                            <td> 
                              <?php echo $capacity1." + ".$capacity2; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bağlı Olduğu Yer</strong></td>
                            <td> 
                              <?php echo $dependent; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td>&nbsp;</td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Servis Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Servis No</strong></td>
                            <td> <?php echo $_POST["serviceno"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Yevmiye Türü</strong></td>
                            <td>
								<?php
									if($_POST["amounttype"] == 1)echo "Günlük";
									else if($_POST["amounttype"] == 2)echo "Haftalık";
									else if($_POST["amounttype"] == 3)echo "Aylık";
									else if($_POST["amounttype"] == 4)echo "Yıllık";
									else if($_POST["amounttype"] == 5)echo "Dönemlik";
								?>
							</td>
                          </tr>
                          <tr> 
                            <td><strong>Yevmiye Miktarı</strong></td>
                            <td> <?php echo $_POST["amount"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Yeymiye KDV</strong></td>
                            <td> <?php echo $_POST["taxs"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Servis Başlanğıc Durumu</strong></td>
                            <td>
								<?php
								if($_POST["voyagebegin"] == 1)echo "Tam Sefer";
						  		else if($_POST["voyagebegin"] == 0)echo "Yarım Sefer";
								?>
							</td>
                          </tr>
                          <tr> 
                            <td><strong>Servis Bitiş Durumu</strong></td>
                            <td>
								<?php
								if($_POST["voyageend"] == 1)echo "Tam Sefer";
						  		else if($_POST["voyageend"] == 0)echo "Yarım Sefer";
								?>
							</td>
                          </tr>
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
                      <td><fieldset>
                        <legend><strong>Araç Şöförü Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td><?php echo $_POST["name"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td><?php echo $_POST["sirname"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td><?php echo $_POST["ssn"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td><?php echo $_POST["telephone"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Ehliyet Türü</strong></td>
                            <td><?php echo $_POST["drivinglicence"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Taşımacılık Aracı Kullanabilir Ruhsatı</strong></td>
                            <td> 
                              <?php
							  if(!isset($_POST["checklicense"]))echo $check0;
							  else echo $check1;	
							?>
                            </td>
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
                            <td> 
                              <?php echo $_POST["gftimehours"]; ?>
                              : 
                              <?php echo $_POST["gftimeminutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> 
                              <?php echo $_POST["gstimehours"]; ?>
                              : 
                              <?php echo $_POST["gstimeminutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> 
                              <?php echo $_POST["gfdate"];
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> 
                              <?php if($_POST["gsdate"] == "" || $_POST["gsdate"] == "00.00.0000"){$_POST["gsdate"] = "31.12.9999";} echo $_POST["gsdate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> 
                              <?php echo $_POST["gdistance"]; ?>
                              Km</td>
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
                            <td> 
                              <?php echo $_POST["rftimehours"]; ?>
                              : 
                              <?php echo $_POST["rftimeminutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> 
                              <?php echo $_POST["rstimehours"]; ?>
                              : 
                              <?php echo $_POST["rstimeminutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> 
                              <?php echo $_POST["rfdate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> 
                              <?php if($_POST["rsdate"] == "" || $_POST["rsdate"] == "00.00.0000"){$_POST["rsdate"] = "31.12.9999";} echo $_POST["rsdate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> 
                              <?php echo $_POST["rdistance"]; ?>
                              Km</td>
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
                    <tr align="center"> 
                      <td colspan="2"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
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
                              <?php SelectTreeBoxScript("tree");  ?>
                               
                              <select name="node">
                                  <option value="" >Bölüm seç...</option>
                              </select>   

                                <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="capacity1" type="hidden" value="<?php echo $capacity1; ?>" />
                                <input name="capacity2" type="hidden" value="<?php echo $capacity2; ?>" />
                                <input name="mark" type="hidden" value="<?php echo $mark; ?>" />
                                <input name="model" type="hidden" value="<?php echo $model; ?>" />
                                <input name="modelyear" type="hidden" value="<?php echo $modelyear; ?>" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="dependent" type="hidden" value="<?php echo $dependent; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
                              </form></td>
                            <?php } ?>
                            <?php if($_POST["recordid"] != 0 && $error == 0){ ?>
                            <td> <form  method="post">
                                <?php 
						  	print $inputs;
						  ?>
                                <input name="record" type="hidden" id="record" value="Save" />
                                <input name="capacity1" type="hidden" value="<?php echo $capacity1; ?>" />
                                <input name="capacity2" type="hidden" value="<?php echo $capacity2; ?>" />
                                <input name="mark" type="hidden" value="<?php echo $mark; ?>" />
                                <input name="model" type="hidden" value="<?php echo $model; ?>" />
                                <input name="modelyear" type="hidden" value="<?php echo $modelyear; ?>" />
                                <input name="SAVEAS" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="dependent" type="hidden" value="<?php echo $dependent; ?>" />
                                <input name="Input" type="submit" value="Kaydet" />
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