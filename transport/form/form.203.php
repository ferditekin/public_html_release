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
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		  if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$COUNT = $Result2["count(*)"];
		  }
	}
	else
	{
		  if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["USRID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$COUNT = $Result2["count(*)"];
		  }
	}
?>

<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;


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
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("C",$Result["ID"]);  ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Kimlik/Sorumlu Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adı</strong></td>
                            <td>
                              <?php echo $Result["PName"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td>
                              <?php echo $Result["PSirname"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Sorumlu Adı</strong></td>
                            <td>
                              <?php echo $Result["RName"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Sorumlu Soyadı</strong></td>
                            <td>
                              <?php echo $Result["RSirname"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Statusu</strong></td>
                            <td>
                              <?php echo $Result["PStatus"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bölüm/Sınıf</strong></td>
                            <td>
                              <?php echo $Result["PDepartment"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bölüm/Sınıf/Sicil No</strong></td>
                            <td>
                              <?php echo $Result["PDepartmentNo"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Kan Grubu</strong></td>
                            <td>
                              <?php echo $Result["PBloodType"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td>
                              <?php echo $Result["PSSN"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td>
                              <?php echo $Result["PTelephone"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>e-posta</strong></td>
                            <td>
                              <?php echo $Result["PEmail"]; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Odeme Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Ücret</strong></td>
                            <td> 
                              <?php
									$Temp = number_format($Result["PPrice"],2,',','.');
									echo $Temp;
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Aylık Ücret</strong></td>
                            <td> 
                              <?php
							  		if($Result["PInstalment"] > 0)$aylikucret = ($Result["PPrice"] / $Result["PInstalment"]);
									else $aylikucret = $Result["PPrice"];
									$Temp = number_format($aylikucret,2,',','.');
									echo $Temp;
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Taksit Sayısı</strong></td>
                            <td> 
                              <?php echo $Result["PInstalment"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Ödeme Şekli</strong></td>
                            <td> 
                              <?php echo $Result["PPaymentType"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İndirim %</strong></td>
                            <td> 
                              <?php echo $Result["PDiscount"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İndirim Nakit (<?php print $_LANG["MoneyUnit"]; ?>)</strong></td>
                            <td> 
                              <?php echo $Result["PDiscount2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Oranı %</strong></td>
                            <td>
                              <?php echo $Result["PTaxs"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Peşin Ödenen</strong></td>
                            <td> 
                              <?php 
									$Temp = number_format($Result["PTotalPayment"],2,',','.');
									echo $Temp;
								?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Aracı Payı (Aylık)</strong></td>
                            <td> 
                              <?php echo $Result["PMediatorPortion"]; ?>
                            </td>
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
                            <td> 
                              <?php echo $Result["PAddress"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> 
                              <?php echo $Result["PZipcode"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> 
                              <?php echo $Result["PProvince"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td> 
                              <?php echo $Result["PState"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> 
                              <?php echo $Result["PCity"]; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Dönüş Adres Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Adres</strong></td>
                            <td> 
                              <?php echo $Result["PAddress2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> 
                              <?php echo $Result["PZipcode2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> 
                              <?php echo $Result["PProvince2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İlçe</strong></td>
                            <td> 
                              <?php echo $Result["PState2"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> 
                              <?php echo $Result["PCity2"]; ?>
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
                          <tr>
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
                    <tr> 
                      <td colspan="2"><fieldset>
                        <legend><strong>Açıklayıcı Bilgiler</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              <?php
								 $Temp = str_replace("\n", "<br/>", $Result["PDescription"]);
								 echo $Temp; 
								?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td colspan="2" align="center"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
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
						  	$kaydet = "Yolcu Kayıdını Taşı";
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