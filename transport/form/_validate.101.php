<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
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
	$check0 = '<img src="img/16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="img/16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;

	if(!isset($_POST["route2"]))$_POST["route2"] = "";
	
	if(isset($_POST["route"]))
	{
		if($_POST["route"] != "");
		else $_POST["route"] = $_POST["route2"];
	}
	else $_POST["route"] = $_POST["route2"];
	
	if(!isset($_POST["organizationname"]) && !isset($_POST["route"]))
	{
		$message = "Hata 1: Organizasyon adı ve güzergah boş geçilemez.";
		$error = 1;
	}

	if(isset($_POST["organizationname"]) && isset($_POST["route"]))
	{
		if($_POST["organizationname"] == "" || $_POST["organizationname"] == "0")
		{
			$message = "Hata 2: Organizasyon adı boş geçilemez.";
			$error = 3;
		}
		else if($_POST["route"] == "")
		{
			$message = "Hata 3: Güzergah boş geçilemez.";
			$error = 4;
		}

		if($_POST["organizationname"] != "" && $_POST["organizationname"] != "0")
		{
			$query = "select OrganizationName, OAddress, OZipcode, OProvince, OState, OCity, OTelephone, ID from Transport_OrgOrganization where (OrganizationName='".$_POST["organizationname"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			ConnectDb();
			$Result = FetchDb($query);
			$address = $Result["OAddress"];
			$zipcode = $Result["OZipcode"];
			$province = $Result["OProvince"];
			$state = $Result["OState"];
			$city = $Result["OCity"];
			$telephone2 = $Result["OTelephone"];
		}
		else
		{
			$address = "";
			$zipcode = "";
			$state = "";
			$city = "";
			$telephone2 = "";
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
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle ".RecordIDGeneratorDe("A", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Organizasyona Ait Bilgiler</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Organizasyon Adı</strong></td>
                            <td><?php echo $_POST["organizationname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Adres</strong></td>
                            <td> 
                              <?php echo $address; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> 
                              <?php echo $zipcode; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> 
                              <?php echo $province; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td> 
                              <?php echo $state; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> 
                              <?php echo $city; ?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Telefon</strong></td>
                            <td><?php echo $telephone2; ?></td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Güzergah Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Güzergah</strong></td>
                            <td><?php echo $_POST["route"]; ?></td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Sorumlu Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td> <?php echo $_POST["name"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td> <?php echo $_POST["sirname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td> <?php echo $_POST["ssn"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td> <?php echo $_POST["telephone"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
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
                            <td> <form name="formedit1" id="formedit1" action="" method="post">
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
                                <input name="Input" type="submit" value="Geri" />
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
                              <form name="formedit2" id="formedit2" action="" method="post">
                              <?php 
                                print $inputs;
                              ?>
                              <?php SelectTreeBoxScript("tree");  ?>
                               
                              <select name="node">
                                  <option value="" >Bölüm seç...</option>
                              </select>                                

                                <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="address" type="hidden" value="<?php echo $address; ?>" />
                                <input name="zipcode" type="hidden" value="<?php echo $zipcode; ?>" />
								                <input name="province" type="hidden" value="<?php echo $province; ?>" />
                                <input name="state" type="hidden" value="<?php echo $state; ?>" />
                                <input name="city" type="hidden" value="<?php echo $city; ?>" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="telephone2" type="hidden" value="<?php echo $telephone2; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
                              </form></td>
                            <?php } ?>
                            <?php if($_POST["recordid"] != 0 && $error == 0){ ?>
                            <td> <form name="formedit3" id="formedit3" action="" method="post">
                                <?php 
						  	print $inputs;
						  ?>
                                <input name="record" type="hidden" id="record" value="Save" />
                                <input name="address" type="hidden" value="<?php echo $address; ?>" />
                                <input name="zipcode" type="hidden" value="<?php echo $zipcode; ?>" />
                                <input name="province" type="hidden" value="<?php echo $province; ?>" />
								                <input name="state" type="hidden" value="<?php echo $state; ?>" />
                                <input name="city" type="hidden" value="<?php echo $city; ?>" />
                                <input name="SAVEAS" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="telephone2" type="hidden" value="<?php echo $telephone2; ?>" />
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