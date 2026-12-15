<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	$check0 = '<img src="img/16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="img/16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki açamaya geçebilirsiniz.";
	$error = 0;
	if(!isset($_POST["organizationname"]) && !isset($_POST["address"]) && !isset($_POST["zipcode"]) 
	&& !isset($_POST["state"]) && !isset($_POST["zipcode"]) 
	&& !isset($_POST["city"]) && !isset($_POST["telephone"]))
	{
		$message = "Hata 1: Plaka No, Marka, Model, Türü, Kapasitesi, Bağlı Olduğu Firma, Adı/Firma Adı boş geçilemez.";
		$error = 1;
	}

	if(isset($_POST["organizationname"]) && isset($_POST["address"]) && isset($_POST["zipcode"]) 
	&& isset($_POST["state"]) && isset($_POST["zipcode"]) 
	&& isset($_POST["city"]) && isset($_POST["telephone"]))
	{
		if($_POST["organizationname"] == "")
		{
			$message = "Hata 2: Organizasyon adı boş geçilemez.";
			$error = 3;
		}
		else if($_POST["address"] == "")
		{
			$message = "Hata 3: Adres boş geçilemez.";
			$error = 4;
		}
		else if($_POST["state"] == "")
		{
			$message = "Hata 6: Semt boş geçilemez.";
			$error = 6;
		}
		else if($_POST["city"] == "" || $_POST["city"] == "0")
		{
			$message = "Hata 7: Şehir boş geçilemez.";
			$error = 7;
		}
		else if($_POST["telephone2"] == "")
		{
			$message = "Hata 8: Organizasyon telefonu boş geçilemez.";
			$error = 8;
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
      <table width="100%" border="0" cellpadding="10" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
			 <legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($_POST["recordid"] != 0)echo "Düzenle"; else echo "Yeni"; ?></strong></legend>
          
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Organizasyon Bilgileri</strong></legend>
						            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td><?php echo $_POST["organizationname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Vergi Dairesi ve No</strong></td>
                            <td><?php echo $_POST["taxsno"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Sosyal Güvenlik Numarası</strong></td>
                            <td><?php echo $_POST["ssn3"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td><?php echo $_POST["ssn2"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Adres</strong></td>
                            <td><?php echo $_POST["address"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td><?php echo $_POST["zipcode"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td><?php echo $_POST["province"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td><?php echo $_POST["state"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Şehir</strong></td>
                            <td><?php echo $_POST["city"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td><?php echo $_POST["telephone2"]; ?></td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Sorumlu Bilgileri</strong></legend>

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
                            <td><strong>TC Kimlik</strong></td>
                            <td><?php echo $_POST["ssn"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td><?php echo $_POST["telephone"]; ?></td>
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
                    </tr>
                    <tr align="center"> 
                      <td colspan="2"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>> 
                              <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
                        <br/> 
                        <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td> <form method="POST">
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
						  	$kaydet = "Kaydı Güncelle";
							$_POST["record"] = "Update";
						  }
						  else
						  {
						  	$kaydet = "Kaydet";
							$_POST["record"] = "Edit";
						  }
						  ?>
                              <form method="POST">
                                <?php 
						  	print $inputs;
						  ?>
                                <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                              </form></td>
                            <?php } ?>
                            <?php if($_POST["recordid"] != 0 && $error == 0){ ?>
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