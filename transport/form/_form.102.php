<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<link rel="stylesheet" type="text/css" href="javascript/epoch_styles.css" />
<script type="text/javascript" src="javascript/epoch_classes.js"></script>
<script type="text/javascript">
var dp_cal,dp_cal2,dp_cal3,dp_cal3;
window.onload = function ()
{
	dp_cal  = new Epoch('epoch_popup','popup',document.getElementById('popup_container'));
	dp_cal2  = new Epoch('epoch_popup','popup',document.getElementById('popup_container2'));
	dp_cal3  = new Epoch('epoch_popup','popup',document.getElementById('popup_container3'));
	dp_cal4  = new Epoch('epoch_popup','popup',document.getElementById('popup_container4'));
};
</script>
<?php
		$ID = 0;
		$EDIT = 0;
		$RID="";
		if(isset($_POST["recordid"]))
		{
			if($_POST["recordid"] != 0)
			{
				$EDIT = 1;
				$RID = $_POST["recordid"];
			}
		}
 
		  if(isset($_GET["EDIT"]) && (isset($_GET["ID"]) || isset($_GET["COPYID"])))
		  {
        $EDIT = 1;
        if($_SESSION["ORGID"] == $_SESSION["USRID"] 
        OR $_SESSION["USERLEVEL"] == "Vehicle" 
        OR $_SESSION["USERLEVEL"] == "All"
        OR $_SESSION["USERLEVEL"] == "All+Personnel"
        OR $_SESSION["USERLEVEL"] == "All+Management")
        {
          if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
          else $IID = $_GET["ID"];
          $str = "select * from Transport_Vehicle where (ID='".$IID."' AND ORGID='".$_SESSION["ORGID"]."')";
          ConnectDb();
          $Result = FetchDb($str);
          $ID = $Result["ID"];
        }
        else
        {
          if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
          else $IID = $_GET["ID"];
          $str = "select * from Transport_Vehicle where (ID='".$IID."' AND USERID='".$_SESSION["USRID"]."')";
          ConnectDb();
          $Result = FetchDb($str);
          $ID = $Result["ID"];
        }
        $RID = $ID;
		  }
		  
		  
		  if($ID != 0)
		  {
        $numberplate = $Result["VNumberPlate"];
        $serviceno = $Result["VServiceNo"];
        $amounttype = $Result["VAmountType"];
        $amount = $Result["VAmount"];
        $taxs = $Result["VTaxs"];
        $voyagebegin = $Result["VVoyageBegin"];
        $voyageend = $Result["VVoyageEnd"];
        $name = $Result["VDName"];
        $sirname = $Result["VDSirname"];
        $ssn = $Result["VDSSN"];
        $telephone = $Result["VDTelephone"];
        $drivinglicence = $Result["VDDrivingLicence"];
        $checklicense = $Result["VDTrafficLicense"];
        if(isset($Result["VEstimateExpense"]))$estimateexpense = $Result["VEstimateExpense"]; else $estimateexpense = 0;
        if(isset($Result["VTotalExpense"]))$totalexpense = $Result["VTotalExpense"]; else $totalexpense = 0;
        $description = $Result["VDescription"];
        $going = $Result["Going"];
        $gdistance = $Result["GDistance"];
        $gftimehours = $Result["GFTimeHours"];
        $gftimeminutes = $Result["GFTimeMinutes"];
        $gstimehours = $Result["GSTimeHours"];
        $gstimeminutes = $Result["GSTimeMinutes"];
        $gfdate = ConvertMysqlToHtmlDate($Result["GFDate"],".");
        $gsdate = ConvertMysqlToHtmlDate($Result["GSDate"],".");
        $gdaymon = $Result["GDayMon"];
        $gdaytue = $Result["GDayTue"];
        $gdaywed = $Result["GDayWed"];
        $gdaythu = $Result["GDayThu"];
        $gdayfri = $Result["GDayFri"];
        $gdaysat = $Result["GDaySat"];
        $gdaysun = $Result["GDaySun"];
        $returning = $Result["Returning"];
        $rdistance = $Result["RDistance"];
        $rftimehours = $Result["RFTimeHours"];
        $rftimeminutes = $Result["RFTimeMinutes"];
        $rstimehours = $Result["RSTimeHours"];
        $rstimeminutes = $Result["RSTimeMinutes"];
        $rfdate = ConvertMysqlToHtmlDate($Result["RFDate"],".");
        $rsdate = ConvertMysqlToHtmlDate($Result["RSDate"],".");
        $rdaymon = $Result["RDayMon"];
        $rdaytue = $Result["RDayTue"];
        $rdaywed = $Result["RDayWed"];
        $rdaythu = $Result["RDayThu"];
        $rdayfri = $Result["RDayFri"];
        $rdaysat = $Result["RDaySat"];
        $rdaysun = $Result["RDaySun"];
        $record = "Edit";
        $recordid = $Result["ID"];
        if(isset($_GET["COPYID"]))
        {
          if($_GET["COPYID"] > 0)
          {
            $recordid = 0;
            $ID = 0;
            $RID = 0;
            $EDIT = 0;
          }
        }
		  }
		  else if(!isset($_POST["record"]))
		  {
        if(isset($_SESSION["CACHE"]))
        {
          $cache = $_SESSION["CACHE"];
          extract($cache, EXTR_SKIP);
          $record = "New";
          $recordid = "0";
          
        }
		  }
		  else
		  {
				$cache = $_POST;
				extract($cache, EXTR_SKIP);
		  }

if(isset($_POST["request_uri"]))$request_uri = $_POST["request_uri"];
else if(isset($_SESSION["REQUEST_URI"]) && ($_SESSION["REQUEST_URI"] != $_SERVER["REQUEST_URI"]))$request_uri = $_SESSION["REQUEST_URI"];
else $request_uri = "";
?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder"  id="placeholder" method="post">
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($EDIT == 1)echo "Düzenle ".RecordIDGeneratorDe("B", $RID); else echo "Yeni"; ?></strong></legend>
              
              <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr><td>Eklemek istediğiniz araç bilgilerini tamamladıktan sonra ekle 
              tuşuna basın ve sonra aşamaları takip edin.</td></tr>
              
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Araç Seçimi</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Bağlı bulunduğunuz firmaya ait araç seçiniz.</td></tr>
                            
                            <tr> 
                              <td>Plaka No</td>
                              <td> 
                                <?php 
								$query = "SELECT count(ORGID) FROM Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0 AND `Lock` >= '0')";
								ConnectDb();
								
								$Result = FetchDb($query);
								if($Result['count(ORGID)'] != 0)
								{
									if(!isset($numberplate))$numberplate = '1';
									$QueryS = "select VRName, VRSirname, VNumberPlate, CONCAT(VNumberPlate, ' > ', VRName , ' ', VRSirname) as VN2 from Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0 AND `Lock` >= '0') order by VNumberPlate";
									ComboBoxList($QueryS, "numberplate", $numberplate, "VNumberPlate", "VN2");
								} 
								else
								{
									echo "Sisteme kayitli hic araciniz yok. Oncelikle tanimla bollumunden arac tanimi yapmalisiniz.";
									echo '<input name="numberplate" type="hidden" id="numberplate" value="0" />';
								}
	  							?>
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
                           <tr><td colspan="2">Araca ait servis bilgilerini buraya yazınız. </td></tr>
                           
                            <tr> 
                              <td>Servis No</td>
                              <td><input name="serviceno" type="text" id="serviceno" maxlength="15"  value="<?php if(isset($serviceno))echo $serviceno; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Yevmiye Türü</td>
                              <td>
                                <?php
									if(isset($amounttype))
									{
										if($amounttype == 1) $vatype = 1;
										else if($amounttype == 2) $vatype = 2;
										else if($amounttype == 3) $vatype = 3;
										else if($amounttype == 4) $vatype = 4;
										else if($amounttype == 5) $vatype = 5;
										else  $vatype = 1;
									}
									else $vatype = 1;
								?>
                                Günlük: 
                                <input name="amounttype" type="radio" id="amounttype" value="1" <?php if($vatype == 1)echo "checked"; ?> />
                                Haftalık: 
                                <input name="amounttype" type="radio" id="amounttype" value="2" <?php if($vatype == 2)echo "checked"; ?> />
                                <br/>Aylık: 
                                <input name="amounttype" type="radio" id="amounttype" value="3" <?php if($vatype == 3)echo "checked"; ?> />
                                Yıllık: 
                                <input name="amounttype" type="radio" id="amounttype" value="4" <?php if($vatype == 4)echo "checked"; ?> />
                                <br/>Dönemlik: 
                                <input name="amounttype" type="radio" id="amounttype" value="5" <?php if($vatype == 5)echo "checked"; ?> />
								</td>
                            </tr>
                            <tr> 
                              <td>Yevmiye Miktarı</td>
                              <td><input name="amount" type="text" id="amount"  value="<?php if(isset($amount))echo $amount; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Yeymiye KDV</td>
                              <td><input name="taxs" type="text" id="taxs"  value="<?php if(isset($taxs))echo $taxs; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Servis Başlanğıc Durumu</td>
                              <td>
							  	<?php
									if(isset($voyagebegin))
									{
										if($voyagebegin == 1) $vbdefault = 1;
										else if($voyagebegin == 0) $vbdefault = 0;
										else  $vbdefault = 1;
									}
									else $vbdefault = 1;
								?>
							  	Tam sefer: <input name="voyagebegin" type="radio" id="voyagebegin" value="1" <?php if($vbdefault == 1)echo "checked"; ?> />
								Yarım sefer: <input name="voyagebegin" type="radio" id="voyagebegin" value="0" <?php if($vbdefault == 0)echo "checked"; ?> />
							  </td>
                            </tr>
                            <tr>
							  	<?php
									if(isset($voyageend))
									{
										if($voyageend == 1) $vedefault = 1;
										else if($voyageend == 0) $vedefault = 0;
										else  $vbdefault = 1;
									}
									else $vedefault = 1;
								?>
                              <td>Servis Bitiş Durumu</td>
                              <td>
							  	Tam sefer: <input name="voyageend" type="radio" id="voyageend"  value="1" <?php if($vedefault == 1)echo "checked"; ?> />
								Yarım sefer: <input name="voyageend" type="radio" id="voyageend" value="0" <?php if($vedefault == 0)echo "checked"; ?> />
							  </td>
                            </tr>
                            <tr> 
                              <td>Açıklama</td>
                              <td><textarea name="description" id="description"><?php if(isset($description))echo $description; ?></textarea></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Araç Şöförü Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Hizmet sırasında aracı kullanan söföre ait bilgileri 
                          buraya yazınız.</td></tr>
                            
                            <tr> 
                              <td>Hazır Liste</td>
                              <td>
                              <?php
							  		//if(isset($route)) $route2 = $route;
									//else $route2 = "";
									$route2 = "";
									$QueryS = "select CONCAT(VDName , ' ', VDSirname) as VN2, ID from Transport_Vehicle where (ORGID='".$_SESSION["ORGID"]."') group by VN2";
									ComboBoxList($QueryS, "driverlist", $route2, "ID", "VN2");
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Adı</td>
                              <td><input name="name" type="text" id="name" maxlength="25" value="<?php if(isset($name))echo $name; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Soyadı</td>
                              <td><input name="sirname" type="text" id="sirname" maxlength="25" value="<?php if(isset($sirname))echo $sirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>T.C. Kimlik</td>
                              <td><input name="ssn" type="text" id="ssn" maxlength="15" value="<?php if(isset($ssn))echo $ssn; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone" type="text" id="telephone" maxlength="13"  value="<?php if(isset($telephone))echo $telephone; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Ehliyet Türü</td>
                              <td> 
                                <?php 
							  	 if(!isset($drivinglicence))$drivinglicence = '0';
								 $QueryS = "select * from Transport_Values where Label='DRIVINGLICENCE' order by Name";
								 ComboBoxList($QueryS, "drivinglicence", $drivinglicence, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Taşımacılık Aracı Kullanabilir Ruhsatı</td>
                              <?php
							  $default = "";
							  if(isset($checklicense))
							  {
							  	if($checklicense=="1")
							  	{
									$default = "checked";
								}
								else
								{
									$default = "";
								}
							  }
							  ?>
                              <td><input name="checklicense" type="checkbox" id="checklicense" <?php echo $default; ?>  value="1" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Gidiş</strong>
                          <input name="going" type="checkbox" id="going" value="1" <?php if(isset($going)){if($going == 1)echo "checked";} ?> />
                          </legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Ulaşım ile ilgili gidiş kayıt detaylarını buraya yazınız.</td></tr>
                            
                            <tr> 
                              <td>Mesafe</td>
                              <td> 
                                <?php 
								if(!isset($gdistance))$gdistance = '1';
	 	 						$QueryS = "select * from Transport_Values where Label='DISTANCE' order by id";
	 							ComboBoxList($QueryS, "gdistance", $gdistance, "Value", "Name"); 
	  							?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Başlangıç Saati</td>
                              <td> 
                                <?php 
								if(!isset($gftimehours))$gftimehours = '7';
	 	 						$QueryS = "select * from Transport_Values where Label='HOURS' order by Name";
	 							ComboBoxList($QueryS, "gftimehours", $gftimehours, "Value", "Name"); 
	  							?>
                                : 
                                <?php 
								if(!isset($gftimeminutes))$gftimeminutes = '0';
	 	 						$QueryS = "select * from Transport_Values where Label='MINUTES' order by Name";
	 							ComboBoxList($QueryS, "gftimeminutes", $gftimeminutes, "Value", "Name"); 
	  							?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Bitiş Saati</td>
                              <td> 
                                <?php 
								if(!isset($gstimehours))$gstimehours = '8';
	 	 						$QueryS = "select * from Transport_Values where Label='HOURS' order by Name";
	 							ComboBoxList($QueryS, "gstimehours", $gstimehours, "Value", "Name"); 
	  							?>
                                : 
                                <?php 
								if(!isset($gstimeminutes))$gstimeminutes = '0';
	 	 						$QueryS = "select * from Transport_Values where Label='MINUTES' order by Name";
	 							ComboBoxList($QueryS, "gstimeminutes", $gstimeminutes, "Value", "Name"); 
	  							?>
                            </tr>
                            <tr> 
                              <td>Başlangıç Tarihi</td>
                              <td> <input id="popup_container" name="gfdate" type="text" value="<?php if(isset($gfdate))echo $gfdate; ?>" /> 
                              </td>
                            </tr>
                            <tr> 
                              <td>Bitiş Tarihi</td>
                              <td><input id="popup_container2" name="gsdate" type="text" maxlength="10"  value="<?php if(isset($gsdate))echo $gsdate; ?>" /></td>
                            </tr>
                            <tr> 
                              <td colspan="2">Pts 
                                <input name="gdaymon" type="checkbox" id="gdaymon" value="1" <?php if(isset($gdaymon)){if($gdaymon == 1)echo "checked";} ?> />
                                Sal 
                                <input name="gdaytue" type="checkbox" id="gdaytue" value="1" <?php if(isset($gdaytue)){if($gdaytue == 1)echo "checked";} ?> />
                                Çar 
                                <input name="gdaywed" type="checkbox" id="gdaywed" value="1" <?php if(isset($gdaywed)){if($gdaywed == 1)echo "checked";} ?> />
                                Per 
                                <input name="gdaythu" type="checkbox" id="gdaythu" value="1" <?php if(isset($gdaythu)){if($gdaythu == 1)echo "checked";} ?> />
                                Cum 
                                <input name="gdayfri" type="checkbox" id="gdayfri" value="1" <?php if(isset($gdayfri)){if($gdayfri == 1)echo "checked";} ?> />
                                Cts 
                                <input name="gdaysat" type="checkbox" id="gdaysat" value="1" <?php if(isset($gdaysat)){if($gdaysat == 1)echo "checked";} ?> />
                                Pzr 
                                <input name="gdaysun" type="checkbox" id="gdaysun" value="1" <?php if(isset($gdaysun)){if($gdaysun == 1)echo "checked";} ?> /> 
                              </td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Dönüş</strong> 
                          <input name="returning" type="checkbox" id="returning" value="1" <?php if(isset($returning)){if($returning == 1)echo "checked";} ?> />
                          </legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Ulaşım ile ilgili dönüs kayıt detaylarını buraya yazınız. </td></tr>
                            
                            <tr> 
                              <td>Mesafe</td>
                              <td> 
                                <?php 
								if(!isset($rdistance))$rdistance = '1';
	 	 						$QueryS = "select * from Transport_Values where Label='DISTANCE' order by id";
	 							ComboBoxList($QueryS, "rdistance", $rdistance, "Value", "Name"); 
	  							?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Başlangıç Saati</td>
                              <td> 
                                <?php 
								if(!isset($rftimehours))$rftimehours = '17';
	 	 						$QueryS = "select * from Transport_Values where Label='HOURS' order by Name";
	 							ComboBoxList($QueryS, "rftimehours", $rftimehours, "Value", "Name"); 
	  							?>
                                : 
                                <?php 
								if(!isset($rftimeminutes))$rftimeminutes = '0';
	 	 						$QueryS = "select * from Transport_Values where Label='MINUTES' order by Name";
	 							ComboBoxList($QueryS, "rftimeminutes", $rftimeminutes, "Value", "Name"); 
	  							?>
                            </tr>
                            <tr> 
                              <td>Bitiş Saati</td>
                              <td> 
                                <?php 
								if(!isset($rstimehours))$rstimehours = '18';
	 	 						$QueryS = "select * from Transport_Values where Label='HOURS' order by Name";
	 							ComboBoxList($QueryS, "rstimehours", $rstimehours, "Value", "Name"); 
	  							?>
                                : 
                                <?php 
								if(!isset($rstimeminutes))$rstimeminutes = '0';
	 	 						$QueryS = "select * from Transport_Values where Label='MINUTES' order by Name";
	 							ComboBoxList($QueryS, "rstimeminutes", $rstimeminutes, "Value", "Name"); 
	  							?>
                            </tr>
                            <tr> 
                              <td>Başlangıç Tarihi</td>
                              <td><input name="rfdate" type="text" id="popup_container3" maxlength="10"  value="<?php if(isset($rfdate))echo $rfdate; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Bitiş Tarihi</td>
                              <td><input name="rsdate" type="text" id="popup_container4" maxlength="10"  value="<?php if(isset($rsdate))echo $rsdate; ?>" /></td>
                            </tr>
                            <tr> 
                              <td colspan="2">Pts 
                                <input name="rdaymon" type="checkbox" id="rdaymon" value="1" <?php if(isset($rdaymon)){if($rdaymon == 1)echo "checked";} ?> />
                                Sal 
                                <input name="rdaytue" type="checkbox" id="rdaytue" value="1" <?php if(isset($rdaytue)){if($rdaytue == 1)echo "checked";} ?> />
                                Çar 
                                <input name="rdaywed" type="checkbox" id="rdaywed" value="1" <?php if(isset($rdaywed)){if($rdaywed == 1)echo "checked";} ?> />
                                Per 
                                <input name="rdaythu" type="checkbox" id="rdaythu" value="1" <?php if(isset($rdaythu)){if($rdaythu == 1)echo "checked";} ?> />
                                Cum 
                                <input name="rdayfri" type="checkbox" id="rdayfri" value="1" <?php if(isset($rdayfri)){if($rdayfri == 1)echo "checked";} ?> />
                                Cts 
                                <input name="rdaysat" type="checkbox" id="rdaysat" value="1" <?php if(isset($rdaysat)){if($rdaysat == 1)echo "checked";} ?> />
                                Pzr 
                                <input name="rdaysun" type="checkbox" id="rdaysun" value="1" <?php if(isset($rdaysun)){if($rdaysun == 1)echo "checked";} ?> /> 
                              </td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr align="center"> 
                        <td colspan="2"> <input name="record" type="hidden" id="record" value="<?php if(isset($record))echo $record; ?>" /> 
                          <input name="recordid" type="hidden" id="recordid" value="<?php if(isset($recordid))echo $recordid; ?>" /> 
                          <input name="request_uri" type="hidden" id="request_uri" value="<?php if(isset($request_uri))echo $request_uri; ?>" /> 
                          <input name="Input" type="submit" value="Sonraki aşamaya geç" />
                          <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                          <input name="Input2" type="reset" value="Temizle" /> 
                        </td>
                      </tr>
                    </table></td>
              </tr>
            </table>
            </fieldset>
			</form>
			</td>
        </tr>
      </table>