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
		    OR $_SESSION["USERLEVEL"] == "Passenger" 
		    OR $_SESSION["USERLEVEL"] == "All"
		    OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management")
			{
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else $IID = $_GET["ID"];
				$str = "select * from Transport_Passenger where (ID='".$IID."' AND ORGID='".$_SESSION["ORGID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
			else
			{
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else $IID = $_GET["ID"];
				$str = "select * from Transport_Passenger where (ID='".$IID."' AND USERID='".$_SESSION["USRID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
			$RID = $ID;
		  }

		  if($ID != 0)
		  {
        $name = $Result["PName"];
        $sirname = $Result["PSirname"];
        $responsiblename = $Result["RName"];
        $responsiblesirname = $Result["RSirname"];
        $status = $Result["PStatus"];
        $department = $Result["PDepartment"];
        $departmentno = $Result["PDepartmentNo"];
        $bloodtype = $Result["PBloodType"];
        $ssn = $Result["PSSN"];
        $email = $Result["PEmail"];
        $address = $Result["PAddress"];
        $zipcode = $Result["PZipcode"];
        $state = $Result["PState"];
        $province = $Result["PProvince"];
        $city = $Result["PCity"];
        $address2 = $Result["PAddress2"];
        $zipcode2 = $Result["PZipcode2"];
        $state2 = $Result["PState2"];
        $province2 = $Result["PProvince2"];
        $city2 = $Result["PCity2"];
        $telephone = $Result["PTelephone"];
        $price = $Result["PPrice"];
        $instalment = $Result["PInstalment"];
        if($instalment == 0) $mountprice = $Result["PPrice"];
        else $mountprice = $Result["PPrice"]/$instalment;
        $paymenttype = $Result["PPaymentType"];
        $discount = $Result["PDiscount"];
        $discountcash = $Result["PDiscount2"];
        $totalpayment = $Result["PTotalPayment"];
        $taxs = $Result["PTaxs"];
        $description = $Result["PDescription"];
        $mediatorportion = $Result["PMediatorPortion"];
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
          <td> <form name="placeholder" id="placeholder" method="post">
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($EDIT == 1)echo "Düzenle ".RecordIDGeneratorDe("C", $RID); else echo "Yeni"; ?></strong></legend>
               
              <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr><td>Eklemek istediğiniz yolcu bilgilerini tamamladıktan sonra ekle 
              tuşuna basın ve sonra aşamaları takip edin.</td></tr>
              
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Kimlik/Sorumlu Bilgileri</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Yolcunun kimlik bilgilerini ve sorumlu (veli) adını buraya 
                          yazınız.</td></tr>
                            
                            <tr> 
                              <td>Adı</td>
                              <td><input name="name" type="text" id="name" maxlength="25"  value="<?php if(isset($name))echo $name; ?>" /> 
                              </td>
                            </tr>
                            <tr> 
                              <td>Soyadı</td>
                              <td><input name="sirname" type="text" id="sirname" maxlength="25" value="<?php if(isset($sirname))echo $sirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Sorumlu Adı</td>
                              <td><input name="responsiblename" type="text" id="responsiblename" maxlength="25" value="<?php if(isset($responsiblename))echo $responsiblename; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Sorumlu Soyadı</td>
                              <td><input name="responsiblesirname" type="text" id="responsiblesirname" maxlength="25" value="<?php if(isset($responsiblesirname))echo $responsiblesirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Statüsü</td>
                              <td> 
                                <?php 
							   if(!isset($status))$status = '0';
								 $QueryS = "select * from Transport_Values where Label='PSTATUS' order by Name";
								 ComboBoxList($QueryS, "status", $status, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Bölüm/Sınıf</td>
                              <td><input name="department" type="text" id="department" maxlength="60" value="<?php if(isset($department))echo $department; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Bölüm/Sınıf/Sicil No</td>
                              <td><input name="departmentno" type="text" id="departmentno" maxlength="20" value="<?php if(isset($departmentno))echo $departmentno; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Kan Grubu</td>
                              <td> 
                                <?php 
							   if(!isset($bloodtype))$bloodtype = '0';
								 $QueryS = "select * from Transport_Values where Label='BLOODTYPE' order by Name";
								 ComboBoxList($QueryS, "bloodtype", $bloodtype, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>T.C. Kimlik</td>
                              <td><input name="ssn" type="text" id="ssn" maxlength="15" value="<?php if(isset($ssn))echo $ssn; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone" type="text" id="telephone" maxlength="13" value="<?php if(isset($telephone))echo $telephone; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>e-posta</td>
                              <td><input name="email" type="text" id="email" maxlength="70"  value="<?php if(isset($email))echo $email; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Ödeme Bilgileri</strong></legend>
                          
						<table width="100%" border="0" cellpadding="0" cellspacing="0" >
						    <tr><td colspan="2">Ödeme şekli ve planı ile ilgili bilgileri buraya yazınız. 
                          Ödeme tutarını belirledikten sonra ödeme taksitlerini 
                          belirleyebilirsiniz.</td></tr>
						    
                            <tr> 
                              <td>Toplam Ücret</td>
                              <td><input name="price" type="text" id="price"  value="<?php if(isset($price))echo $price; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Aylık Ücret</td>
                              <td><input name="mountprice" type="text" id="mountprice"  value="<?php if(isset($mountprice))echo $mountprice; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Taksit Sayısı</td>
                              <td><input name="instalment" type="text" id="instalment"  value="<?php if(isset($instalment))echo $instalment; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Ödeme Şekli</td>
                              <td> 
                                <?php 
							   if(!isset($paymenttype))$paymenttype = '0';
								 $QueryS = "select * from Transport_Values where Label='PAYMENTTYPE' order by Name";
								 ComboBoxList($QueryS, "paymenttype", $paymenttype, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>İndirim %</td>
                              <td>
								<input name="discount" type="text" id="discount" maxlength="9" value="<?php if(isset($discount))echo $discount; ?>" />
                                % (Yüzde)</td>
                            </tr>
                            <tr> 
                              <td>İndirim Nakit</td>
                              <td>
                                <input name="discountcash" type="text" id="discountcash" maxlength="10" value="<?php if(isset($discountcash))echo $discountcash; ?>" />
                                <?php print $_LANG["MoneyUnit"]; ?> (Nakit)</td>
                            </tr>
                            <tr> 
                              <td>KDV Oranı %</td>
                              <td><input name="taxs" type="text" id="taxs" maxlength="2" value="<?php if(isset($taxs))echo $taxs; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Peşin Ödenen</td>
                              <td><input name="totalpayment" type="text" id="totalpayment" maxlength="10"  value="<?php if(isset($totalpayment))echo $totalpayment; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Aracı Payı (Aylık)</td>
                              <td><input name="mediatorportion" type="text" id="mediatorportion" maxlength="10" value="<?php if(isset($mediatorportion))echo $mediatorportion; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Gidiş Adres Bilgileri</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Buraya ulaşım servisinden yararlanan kişinin adres bilgilerini 
                          yazınız. </td></tr>
                            
                            <tr> 
                              <td>Adres</td>
                              <td><input name="address" type="text" id="address" maxlength="100" value="<?php if(isset($address))echo $address; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Posta Kodu</td>
                              <td><input name="zipcode" type="text" id="zipcode" maxlength="7" value="<?php if(isset($zipcode))echo $zipcode; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Semt</td>
                              <td><input name="province" type="text" id="province" maxlength="40"  value="<?php if(isset($province))echo $province; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İlçe</td>
                              <td><input name="state" type="text" id="state" maxlength="15" value="<?php if(isset($state))echo $state; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İl</td>
                              <td> 
                                <?php 
							   if(!isset($city))$city = 'ANKARA';
								 $QueryS = "select * from Transport_Values where Label='CITY'";
								 ComboBoxList($QueryS, "city", $city, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Dönüş Adres Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Buraya ulaşım servisinden yararlanan kişinin adres bilgilerini 
                          yazınız.</td></tr>
                            
                            <tr> 
                              <td>Adres</td>
                              <td><input name="address2" type="text" id="address2" maxlength="100" value="<?php if(isset($address2))echo $address2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Posta Kodu</td>
                              <td><input name="zipcode2" type="text" id="zipcode2" maxlength="7"  value="<?php if(isset($zipcode2))echo $zipcode2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Semt</td>
                              <td><input name="province2" type="text" id="province2" maxlength="40" value="<?php if(isset($province2))echo $province2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İlçe</td>
                              <td><input name="state2" type="text" id="state2" maxlength="15" value="<?php if(isset($state2))echo $state2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İl</td>
                              <td> 
                                <?php 
							   if(!isset($city2))$city2 = 'ANKARA';
								 $QueryS = "select * from Transport_Values where Label='CITY'";
								 ComboBoxList($QueryS, "city2", $city2, "Value", "Name"); 
							  ?>
                              </td>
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
                              <td width="300">Mesafe</td>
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
                            <tr><td colspan="2">Ulaşım ile ilgili dönüş kayıt detaylarını buraya yazınız.</td></tr>
                            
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
                      <tr> 
                        <td colspan="2">
						<fieldset>
                          <legend><strong>Açıklayıcı Bilgiler</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr><td colspan="2">Bu hizmet ile ilgili açıklayıcı bilgileri buraya ekleyiniz.</td></tr>
                          
                          <tr> 
                              <td>Açıklama</td>
                            <td><textarea name="description" cols="50" rows="3" id="description" ><?php if(isset($description))echo $description; ?></textarea></td>
                          </tr>
                        </table>
                        </fieldset>						
						</td>
                      </tr>
                      <tr> 
                        <td colspan="2" align="center"> 
                          <input name="record" type="hidden" id="record" value="<?php if(isset($record))echo $record; ?>" /> 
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