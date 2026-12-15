<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template;
?>
<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;
	
	if(!isset($_POST["name2"]))$_POST["name2"] = "";
	
	if(isset($_POST["name"]))
	{
		if($_POST["name"] != "");
		else $_POST["name"] = $_POST["name2"];
	}
	else $_POST["name"] = $_POST["name2"];

	if(!isset($_POST["numberplate"]) && !isset($_POST["name"]) && !isset($_POST["mark"]) 
	&& !isset($_POST["model"]) && !isset($_POST["type"]) && !isset($_POST["capacity1"]) && !isset($_POST["dependent"]))
	{
		$message = "Hata 1: Plaka No, Marka, Model, Türü, Kapasitesi, Bağlı Olduğu Firma, Adı/Firma Adı boş geçilemez.";
		$error = 1;
	}

	if(isset($_POST["numberplate"]) && isset($_POST["name"]) && isset($_POST["mark"]) 
	&& isset($_POST["model"]) && isset($_POST["type"]) &&  isset($_POST["capacity1"]) && isset($_POST["dependent"]))
	{
		if($_POST["numberplate"] == "")
		{
			$message = "Hata 2: Plaka boş geçilemez.";
			$error = 3;
		}
		else if($_POST["name"] == "")
		{
			$message = "Hata 3: Adı/Firma Adı boş geçilemez.";
			$error = 4;
		}
		else if($_POST["mark"] == "")
		{
			$message = "Hata 5: Marka boş geçilemez.";
			$error = 5;
		}
		else if($_POST["model"] == "")
		{
			$message = "Hata 6: Model boş geçilemez.";
			$error = 6;
		}
		else if($_POST["capacity1"] == "")
		{
			$message = "Hata 7: Kapasite boş geçilemez.";
			$error = 7;
		}
		else if($_POST["dependent"] == "" || $_POST["dependent"] == "0")
		{
			$message = "Hata 8: Bağlı olduğu firma boş geçilemez.";
			$error = 8;
		}
		else if($_POST["type"] == "" || $_POST["type"] == "0")
		{
			$message = "Hata 9: Türü boş geçilemez.";
			$error = 9;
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
              
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($_POST["recordid"] != 0)echo "Düzenle"; else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Araç Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Plaka No</strong></td>
                            <td><?php echo $_POST["numberplate"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Ruhsat No</strong></td>
                            <td><?php echo $_POST["licenseno"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Markası</strong></td>
                            <td><?php echo $_POST["mark"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Modeli</strong></td>
                            <td><?php echo $_POST["model"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Model Yılı</strong></td>
                            <td><?php echo $_POST["modelyear"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Türü</strong></td>
                            <td><?php echo $_POST["type"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Araç No</strong></td>
                            <td><?php echo $_POST["number"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Kapasite</strong></td>
                            <td><?php echo $_POST["capacity1"]; ?> + <?php echo $_POST["capacity2"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Bağlı Olduğu Firma</strong></td>
                            <td><?php echo $_POST["dependent"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Aracın Taşımacılık Yapma Ruhsatı</strong></td>
                            <td> 
                              <?php
							  if(!isset($_POST["checklicense"]))echo $check0;
							  else echo $check1;	
							?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Araç Sahibi Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı/Firma Adı</strong></td>
                            <td><?php echo $_POST["name"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td><?php echo $_POST["sirname"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Vergi Dairesi ve No</strong></td>
                            <td><?php echo $_POST["taxsno"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Sosyal Güvenlik Numarası</strong></td>
                            <td><?php echo $_POST["ssn2"]; ?></td>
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