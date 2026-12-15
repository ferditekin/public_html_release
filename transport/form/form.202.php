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
if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
{
?>
<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Transport_Vehicle where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
		ConnectDb();
		$Result = FetchDb($str);
		$ID = $Result["ID"];
	}
	else
	{
		$str = "select * from Transport_Vehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
		ConnectDb();
		$Result = FetchDb($str);
		$ID = $Result["ID"];
	}

	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}

if(isset($_POST["request_uri"]))$request_uri = $_POST["request_uri"];
else if(isset($_SESSION["REQUEST_URI"]) && ($_SESSION["REQUEST_URI"] != $_SERVER["REQUEST_URI"]))$request_uri = $_SESSION["REQUEST_URI"];
else $request_uri = "";
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("B",$Result["ID"]);  ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Araç Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Plaka No</strong></td>
                            <td>
                              <?php echo $Result["VNumberPlate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Marka</strong></td>
                            <td> 
                              <?php echo $Result["VMark"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Modeli</strong></td>
                            <td> 
                              <?php echo $Result["VModel"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Model Yılı</strong></td>
                            <td> 
                              <?php echo $Result["VModelYear"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Kapasite</strong></td>
                            <td> 
                              <?php echo $Result["VCapacity1"]." + ".$Result["VCapacity2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bağlı Olduğu Yer</strong></td>
                            <td> 
                              <?php echo $Result["VDependent"]; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Servis Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Servis No</strong></td>
                            <td>
                              <?php echo $Result["VServiceNo"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              <?php
								 $Temp = str_replace("\n", "<br/>", $Result["VDescription"]);
								 echo $Temp; 
								?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Araç Masrafları</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Tahmini Toplam Masraf</strong></td>
                            <td>
                              <?php if(isset($Result["VEstimateExpense"])) echo $Result["VEstimateExpense"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Masraflar Toplamı</strong></td>
                            <td>
                              <?php if(isset($Result["VTotalExpense"])) echo $Result["VTotalExpense"]; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Araç Şöförü Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td>
                              <?php echo $Result["VDName"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td>
                              <?php echo $Result["VDSirname"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td>
                              <?php echo $Result["VDSSN"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td>
                              <?php echo $Result["VDTelephone"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Ehliyet Türü</strong></td>
                            <td>
                              <?php echo $Result["VDDrivingLicence"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Taşımacılık Aracı Kullanabilir Ruhsatı</strong></td>
                            <td> 
                              <?php
							  if($Result["VDTrafficLicense"] == 0)echo $check0;
							  else echo $check1;	
							?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Gidiş 
                        <?php 
						  if(($Result["Going"] == 0))echo $check0;
						  else echo $check1;
						  // <input name="going" type="checkbox" id="going" value="" />
						  ?>
                        </strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Başlangıç Saati</strong></td>
                            <td> 
                              <?php echo $Result["GFTimeHours"]; ?>
                              : 
                              <?php echo $Result["GFTimeMinutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> 
                              <?php echo $Result["GSTimeHours"]; ?>
                              : 
                              <?php echo $Result["GSTimeMinutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> 
                              <?php echo $Result["GFDate"];
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> 
                              <?php echo $Result["GSDate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> 
                              <?php echo $Result["GDistance"]; ?>
                              Km</td>
                          </tr>
                          <tr> 
                            <td colspan="2">Pts 
                              <?php 
							  if(($Result["GDayMon"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaymon" type="checkbox" id="gdaymon" value="" />
							  ?>
                              Sal 
                              <?php 
							  if(($Result["GDayTue"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaytue" type="checkbox" id="gdaytue" value="" />
							  ?>
                              Çar 
                              <?php 
							  if(($Result["GDayWed"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaywed" type="checkbox" id="gdaywed" value="" />
							  ?>
                              Per 
                              <?php 
							  if(($Result["GDayThu"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaythu" type="checkbox" id="gdaythu" value="" />
							  ?>
                              Cum 
                              <?php 
							  if(($Result["GDayFri"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdayfri" type="checkbox" id="gdayfri" value="" />
							  ?>
                              Cts 
                              <?php 
							  if(($Result["GDaySat"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaysat" type="checkbox" id="gdaysat" value="" />
							  ?>
                              Pzr 
                              <?php 
							  if(($Result["GDaySun"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaysun" type="checkbox" id="gdaysun" value="" /> 
							  ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Dönüş 
                        <?php 
						  if(($Result["Returning"] == 0))echo $check0;
						  else echo $check1;
						  // <input name="going" type="checkbox" id="going" value="" />
						  ?>
                        </strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Başlangıç Saati</strong></td>
                            <td> 
                              <?php echo $Result["RFTimeHours"]; ?>
                              : 
                              <?php echo $Result["RFTimeMinutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Saati</strong></td>
                            <td> 
                              <?php echo $Result["RSTimeHours"]; ?>
                              : 
                              <?php echo $Result["RSTimeMinutes"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Başlangıç Tarihi</strong></td>
                            <td> 
                              <?php echo $Result["RFDate"];
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bitiş Tarihi</strong></td>
                            <td> 
                              <?php echo $Result["RSDate"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Mesafe</strong></td>
                            <td> 
                              <?php echo $Result["RDistance"]; ?>
                              Km</td>
                          </tr>
                          <tr> PDescription Lock 
                            <td colspan="2">Pts 
                              <?php 
							  if(($Result["RDayMon"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaymon" type="checkbox" id="gdaymon" value="" />
							  ?>
                              Sal 
                              <?php 
							  if(($Result["RDayTue"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaytue" type="checkbox" id="gdaytue" value="" />
							  ?>
                              Çar 
                              <?php 
							  if(($Result["RDayWed"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaywed" type="checkbox" id="gdaywed" value="" />
							  ?>
                              Per 
                              <?php 
							  if(($Result["RDayThu"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaythu" type="checkbox" id="gdaythu" value="" />
							  ?>
                              Cum 
                              <?php 
							  if(($Result["RDayFri"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdayfri" type="checkbox" id="gdayfri" value="" />
							  ?>
                              Cts 
                              <?php 
							  if(($Result["RDaySat"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaysat" type="checkbox" id="gdaysat" value="" />
							  ?>
                              Pzr 
                              <?php 
							  if(($Result["RDaySun"] == 0))echo $check0;
							  else echo $check1;
							  // <input name="gdaysun" type="checkbox" id="gdaysun" value="" /> 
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

                            <?php if($error == 0){ ?>
                            <td> 
                              <?php 
						  $record = "";
						  if($Result["ID"] != 0)
						  {
						  	$kaydet = "Araç Kayıdını Taşı";
							$record = "MoveAs";
						  }
						  ?>
                              <form method="POST">
                                <?php 
						  	//print $inputs;
						  ?>
                                <?php SelectTreeBoxScript("tree"); ?>
                                <select name="node">
                                  <option value="0" selected >Bölüm seç...</option>
                                </select>
								<input name="recordid" type="hidden" id="recordid" value="<?php echo $Result["ID"]; ?>" />
                                <input name="record" type="hidden" id="record" value="<?php echo $record; ?>" />
								<input name="request_uri" type="hidden" id="request_uri" value="<?php echo $request_uri; ?>" />
								<input name="SAVEAS" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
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
<?php
}
?>