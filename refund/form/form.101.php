<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

  global $template, $mysqli;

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
		  	OR $_SESSION["USERLEVEL"] == "All+One"
		  	OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management")
			{ 
        /*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["ID"]);
				$xorINVID = $xorCrypt->decrypt($MID);
        */

				$xorCrypt = $_GET["ID"];
				$MID = $xorCrypt;
				$xorINVID = $MID;
				
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else { $IID = $xorINVID; };
				$str = "select * from Refund_INV where (INVID='".$IID."' AND INVORGID='".$_SESSION["ORGID"]."' AND ((INVCTRL1='0' AND INVCTRL2='0' AND INVCTRL3='0' AND INVCTRL4='0' AND INVCTRL5='0' AND INVCTRL6='0' AND INVCTRL7='0' AND INVCTRL8='0' AND INVCTRL9='0' AND INVCTRL10='0') OR (INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL7>'0' AND INVCTRL9='0' AND INVCTRL10='0')))";
				//ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result->INVID;				
			}
			else
			{
        /*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["ID"]);
				$xorINVID = $xorCrypt->decrypt($MID);
        */

				$xorCrypt = $_GET["ID"];
				$MID = $xorCrypt;
				$xorINVID = $MID;
				
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else $IID = $xorINVID;
				$str = "select * from Refund_INV where (INVID='".$IID."' AND INVUID='".$_SESSION["USRID"]."' AND ((INVCTRL1='0' AND INVCTRL2='0' AND INVCTRL3='0' AND INVCTRL4='0' AND INVCTRL5='0' AND INVCTRL6='0' AND INVCTRL7='0' AND INVCTRL8='0' AND INVCTRL9='0' AND INVCTRL10='0') OR (INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL7>'0' AND INVCTRL9='0' AND INVCTRL10='0')))";
				//ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result->INVID;
			}
			$RID = $ID;
		  }
		  
		  if($ID != 0)
		  {
        $temp = (array) $Result; 

        foreach ($temp as $key => $value)
        {
            $variableName = str_replace('INV', '', $key);
            $$variableName = $value;
        }

        $record = "Edit";
        $recordid = $Result->INVID;

        foreach ($_POST as $k => $v)
        {
            if ($v !== null && $v !== '')
            {
                $$k = $v;
            }
        }
        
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
			  ;
		  }
		  else
		  {
        extract($_POST, EXTR_SKIP);
		  }

if(isset($_POST["request_uri"]))$request_uri = $_POST["request_uri"];
else if((isset($_SESSION["REQUEST_URI"]) != ''))$request_uri = $_SESSION["REQUEST_URI"];
else $request_uri = "";

?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder_101_1" id="placeholder_101_1" method="post" action="" >
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." : "; if($EDIT == 1)echo "Düzenle "; else echo "Yeni"; ?></strong></legend>
               
              <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr><td>Fatura bilgisi ekle.</td></tr>
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Müşteri Fatura Bilgisi</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Müşteriye ait fatura bilgilerini ekleyiniz.</td></tr>
                            <tr>
                              <td>Fatura No</td>
                              <td><input name="No" type="text" id="No" maxlength="20"  value="<?php if(isset($No))echo $No; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Müşteri Adı</td>
                              <td><input name="MusteriAdi" type="text" id="MusteriAdi" maxlength="40"  value="<?php if(isset($MusteriAdi))echo $MusteriAdi; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Pasaport No</td>
                              <td><input name="PasaportNo" type="text" id="PasaportNo" maxlength="40"  value="<?php if(isset($PasaportNo))echo $PasaportNo; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Tarihi</td>
                              <td><input name="FaturaTarihi" type="text" id="FaturaTarihi" maxlength="10"  value="<?php if(isset($FaturaTarihi))echo ConvertMysqlToHtmlDate($FaturaTarihi, ".");else print date("d.m.Y"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Saati</td>
                              <td><input name="FaturaSaati" type="text" id="FaturaSaati" maxlength="8"  value="<?php if(isset($FaturaSaati))echo $FaturaSaati;else print date("H:m:s"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Müşteri Çıkış Tarihi</td>
                              <td><input name="MusteriCikisTarihi" type="text" id="MusteriCikisTarihi" maxlength="10"  value="<?php if(isset($MusteriCikisTarihi))echo ConvertMysqlToHtmlDate($MusteriCikisTarihi, ".");else print date("d.m.Y"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Müşteri Çıkış Saati</td>
                              <td><input name="MusteriCikisSaati" type="text" id="MusteriCikisSaati" maxlength="8"  value="<?php if(isset($MusteriCikisSaati))echo $MusteriCikisSaati;else print date("H:m:s"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Müşteri E-Posta</td>
                              <td><input name="MusteriEPosta" type="text" id="MusteriEPosta" maxlength="100"  value="<?php if(isset($MusteriEPosta))echo $MusteriEPosta; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Bayi Adı</td>
                              <td><input name="BayiAdi" type="text" id="BayiAdi" maxlength="50"  value="<?php if(isset($BayiAdi))echo $BayiAdi; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Bayi Şubesi</td>
                              <td><input name="BayiSube" type="text" id="BayiSube" maxlength="50"  value="<?php if(isset($BayiSube))echo $BayiSube; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Müşteri Ucuş Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr><td colspan="2">Müşteri uçuş bilgileri ekle.</td></tr>  
                            <tr>
                              <td>Uçuş Şirketi</td>
                              <td><input name="UCSAdi" type="text" id="UCSAdi" maxlength="150"  value="<?php if(isset($UCSAdi))echo $UCSAdi; ?>" /><br />
                              <?php

                  if(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != '')$orgid_temp = $_SESSION["ORGID"];
                  else $orgid_temp = 0;

							  	if(isset($UCSID));
									else $UCSID = 0;

									$QueryS = "select UCSAdi, UCSID from Refund_UCS where (UCSORGID='".$orgid_temp."') group by UCSAdi";
									ComboBoxList3($QueryS, "UCSID", $UCSID, "Hazır listeden seçiniz.","UCSID", "UCSAdi", "");
							  ?>
                              </td>
                            </tr>
                            <tr>
                              <td>Uçuş Kodu</td>
                              <td><input name="UcusKodu" type="text" id="UcusKodu" maxlength="30"  value="<?php if(isset($UcusKodu))echo $UcusKodu; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Uçuş Terminali</td>
                              <td><input name="UcusTerminali" type="text" id="UcusTerminali" maxlength="150"  value="<?php if(isset($UcusTerminali))echo $UcusTerminali; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Uçuş Tarihi</td>
                              <td><input name="UcusTarihi" type="text" id="UcusTarihi" maxlength="10"  value="<?php if(isset($UcusTarihi))echo ConvertMysqlToHtmlDate($UcusTarihi, ".");else print date("d.m.Y"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Uçuş Saati</td>
                              <td><input name="UcusSaati" type="text" id="UcusSaati" maxlength="8"  value="<?php if(isset($UcusSaati))echo $UcusSaati;else print date("H:m:s"); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Uçuş Ülkesi</td>
                              <td><input name="UcusUlke" type="text" id="UcusUlke" maxlength="150"  value="<?php if(isset($UcusUlke))echo $UcusUlke; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Uçuş Şehri</td>
                              <td><input name="UcusSehir" type="text" id="UcusSehir" maxlength="150"  value="<?php if(isset($UcusSehir))echo $UcusSehir; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Müşteri İlişkileri Bilgileri</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Müşteriye ait ilişkili bilgileri ekle. </td></tr>
                            <tr>
                              <td>Acenta</td>
                              <td><input name="ACEAdi" type="text" id="ACEAdi" maxlength="150"  value="<?php if(isset($ACEAdi))echo $ACEAdi; ?>" /><br />
                              <?php
							  	if(isset($ACEID));
									else $ACEID = 0;
									$QueryS = "select ACEID, ACEAdi from Refund_ACE where (ACEORGID='".$orgid_temp."') group by ACEAdi";
									ComboBoxList3($QueryS, "ACEID", $ACEID, "Hazır listeden seçiniz.", "ACEID", "ACEAdi");
							  ?>
                              </td>
                            </tr>
                            <tr>
                              <td>Acenta Rehberi</td>
                              <td><input name="ACRAdi" type="text" id="ACRAdi" maxlength="150"  value="<?php if(isset($ACRAdi))echo $ACRAdi; ?>" /><br />
                              <?php
							  	if(isset($ACRID));
									else $ACRID = 0;
									$QueryS = "select CONCAT(ACRAdi, ' ', ACRAcentaAdi) as ACRAdi2, ACRID from Refund_ACR where (ACRORGID='".$orgid_temp."') group by ACRAcentaAdi, ACRAdi";
									ComboBoxList3($QueryS, "ACRID", $ACRID, "Hazır listeden seçiniz.", "ACRID", "ACRAdi2");
							  ?>
                              </td>
                            </tr>
                            <tr>
                              <td>Alışveriş Rehberi</td>
                              <td><input name="ALRAdi" type="text" id="ALRAdi" maxlength="150"  value="<?php if(isset($ALRAdi))echo $ALRAdi; ?>" /><br />
                              <?php
							  	if(isset($ALRID));
									else $ALRID = 0;
									$QueryS = "select CONCAT(ALRAdi, ' ', ALRMagazaAdi) as ALRAdi2, ALRID from Refund_ALR where (ALRORGID='".$orgid_temp."') group by ALRMagazaAdi, ALRAdi";
									ComboBoxList3($QueryS, "ALRID", $ALRID, "Hazır listeden seçiniz.", "ALRID", "ALRAdi2");
							  ?>
                              </td>
                            </tr>
                            <tr>
                              <td>Müşteri Oteli</td>
                              <td><input name="MUOAdi" type="text" id="MUOAdi" maxlength="150"  value="<?php if(isset($MUOAdi))echo $MUOAdi; ?>" /><br />
                              <?php
							  	if(isset($MUOID));
									else $MUOID = 0;
									$QueryS = "select MUOID, MUOAdi from Refund_MUO where (MUOORGID='".$orgid_temp."') group by MUOAdi";
									ComboBoxList3($QueryS, "MUOID", $MUOID, "Hazır listeden seçiniz.", "MUOID", "MUOAdi");
							  ?>
                              </td>
                            </tr>
                            <tr>
                              <td>Oteli Rehberi</td>
                              <td><input name="OTRAdi" type="text" id="OTRAdi" maxlength="150"  value="<?php if(isset($OTRAdi))echo $OTRAdi; ?>" /><br />
                              <?php
							  	if(isset($OTRID));
									else $OTRID = 0;
									$QueryS = "select CONCAT(OTRAdi, ' ', OTROtelAdi) as OTRAdi2, OTRID from Refund_OTR where (OTRORGID='".$orgid_temp."') group by OTROtelAdi, OTRAdi";
									ComboBoxList3($QueryS, "OTRID", $OTRID, "Hazır listeden seçiniz.", "OTRID", "OTRAdi2");
							  ?>
                              </td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Fatura Bilgileri</strong></legend> 
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Faturaya ait kdv ve genel toplam bilgilerini ekle.</td></tr>
                            <tr>
                              <td>Fatura Tipi</td>
                              <td><input name="FaturaTipi" type="text" id="FaturaTipi" maxlength="25"  value="<?php if(isset($FaturaTipi))echo $FaturaTipi; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Para Birimi</td>
                              <td>
                              <?php
							  	if(isset($FaturaBirimi));
									else $FaturaBirimi = "TRL";
									$QueryS = "select Name from Refund_Values where (Label='MONEYTYPE') group by Name";
									ComboBoxList($QueryS, "FaturaBirimi", $FaturaBirimi, "Name", "Name");
							  ?> 
                             </td>
                            </tr>
                            <tr>
                              <td>KDV Oranı</td>
                              <td><input name="KdvOrani" type="text" id="KdvOrani" maxlength="25"  value="<?php if(isset($KdvOrani))echo $KdvOrani; ?>" /></td>
                            </tr>
                            <tr>
                              <td>KDV Matrahı</td>
                              <td><input name="KdvMatrahi" type="text" id="KdvMatrahi" maxlength="25"  value="<?php if(isset($KdvMatrahi))echo $KdvMatrahi; ?>" /></td>
                            </tr>
                            <tr>
                              <td>KDV Tutarı</td>
                              <td><input name="KdvTutari" type="text" id="KdvTutari" maxlength="25"  value="<?php if(isset($KdvTutari))echo $KdvTutari; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Genel Toplam</td>
                              <td><input name="GenelToplam" type="text" id="GenelToplam" maxlength="25"  value="<?php if(isset($GenelToplam))echo $GenelToplam; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Tescil Tarihi</td>
                              <td><input name="FaturaOnayTarihi" type="text" id="FaturaOnayTarihi" maxlength="25"  value="<?php if(isset($FaturaOnayTarihi))echo ConvertMysqlToHtmlDate($FaturaOnayTarihi, "."); ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Tescil Saati</td>
                              <td><input name="FaturaOnaySaati" type="text" id="FaturaOnaySaati" maxlength="25"  value="<?php if(isset($FaturaOnaySaati))echo $FaturaOnaySaati; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Tescil No</td>
                              <td><input name="FaturaOnayNo" type="text" id="FaturaOnayNo" maxlength="25"  value="<?php if(isset($FaturaOnayNo))echo $FaturaOnayNo; ?>" /></td>
                            </tr>
                            <tr>
                              <td>Fatura Tescil Yeri</td>
                              <td><input name="FaturaOnayYeri" type="text" id="FaturaOnayYeri" maxlength="25"  value="<?php if(isset($FaturaOnayYeri))echo $FaturaOnayYeri; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Açıklama</td>
                              <td><textarea name="Aciklama" rows="4" cols="20" id="Aciklama"><?php if(isset($Aciklama))echo $Aciklama; ?></textarea></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr align="center"> 
                        <td colspan="2"> <input name="record" type="hidden" id="record" value="<?php if(isset($record))echo $record; ?>" /> 
                          <input name="recordid" type="hidden" id="recordid" value="<?php if(isset($recordid))echo $recordid; ?>" />
						              <input name="request_uri" type="hidden" id="request_uri" value="<?php if(isset($request_uri))echo $request_uri; ?>" />
						              <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                          <input name="Input" type="submit" value="Sonraki aşamaya geç" /> 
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