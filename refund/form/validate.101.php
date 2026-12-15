<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	global $template, $mysqli;

  $check0 = '<img src="'.$HOSTNAME.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$HOSTNAME.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

	$message = "Devam etmek için bir sonraki aşamaya geçebilirsiniz.";
	$error = 0;

	if(!isset($_POST["No"]))
	{
		$message = "Hata : Fatura No : Fatura numarasi boş geçilemez.";
		$error = 1;
	}
	else if(!isset($_POST["MusteriAdi"]))
	{
		$message = "Hata : Müşteri Adı : Müşteri adı boş geçilemez.";
		$error = 2;
	}
	
	if(isset($_POST["No"]))
	{
		if($_POST["No"] == "")
		{
			$message = "Hata : Fatura No : Fatura numarasi boş geçilemez.";
			$error = 1;
		}
	}
	
	if(isset($_POST["MusteriAdi"]))
	{
		if($_POST["MusteriAdi"] == "")
		{
			$message = "Hata : Müşteri Adı : Müşteri adı boş geçilemez.";
			$error = 2;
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
	
	if($_POST["UCSID"] != "")
	{
		$ResultS = NULL;
		$sql = "select UCSAdi from Refund_UCS where UCSID='".$_POST["UCSID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["UCSAdi"] = $ResultS->UCSAdi;
	}
	
	if($_POST["ACEID"] != "")
	{
		$ResultS = NULL;
		$sql = "select ACEAdi from Refund_ACE where ACEID='".$_POST["ACEID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["ACEAdi"] = $ResultS->ACEAdi;
	}
	
	if($_POST["ACRID"] != "")
	{
		$ResultS = NULL;
		$sql = "select ACRAdi from Refund_ACR where ACRID='".$_POST["ACRID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["ACRAdi"] = $ResultS->ACRAdi;
	}
	
	if($_POST["ALRID"] != "")
	{
		$ResultS = NULL;
		$sql = "select ALRAdi from Refund_ALR where ALRID='".$_POST["ALRID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["ALRAdi"] = $ResultS->ALRAdi;
	}
	
	if($_POST["MUOID"] != "")
	{
		$ResultS = NULL;
		$sql = "select MUOAdi from Refund_MUO where MUOID='".$_POST["MUOID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["MUOAdi"] = $ResultS->MUOAdi;
	}
	
	if($_POST["OTRID"] != "")
	{
		$ResultS = NULL;
		$sql = "select OTRAdi from Refund_OTR where OTRID='".$_POST["OTRID"]."'";
		$ResultS = FetchDb($sql);
		$_POST["OTRAdi"] = $ResultS->OTRAdi;
	}
	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." :  "; if($_POST["recordid"] != 0)echo "Düzenle "; else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri Fatura Bilgisi</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura No</strong></td>
                            <td><?php echo $_POST["No"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Adı</strong></td>
                            <td> 
                              <?php echo $_POST["MusteriAdi"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Pasaport No</strong></td>
                            <td> 
                              <?php echo $_POST["PasaportNo"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tarihi</strong></td>
                            <td> 
                              <?php echo $_POST["FaturaTarihi"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Saati</strong></td>
                            <td> 
                              <?php echo $_POST["FaturaSaati"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Çıkış Tarihi</strong></td>
                            <td> 
                              <?php echo $_POST["MusteriCikisTarihi"]; ?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri Çıkış Saati</strong></td>
                            <td>
                              <?php echo $_POST["MusteriCikisSaati"]; ?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri E-Posta</strong></td>
                            <td>
                              <?php echo $_POST["MusteriEPosta"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Bayi Adı</strong></td>
                            <td> 
                              <?php echo $_POST["BayiAdi"]; ?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Bayi Şubesi</strong></td>
                            <td>
                              <?php echo $_POST["BayiSube"]; ?>
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Müşteri Uçuş Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr>
                            <td><strong>Uçuş Şirketi</strong></td>
                            <td><?php echo $_POST["UCSAdi"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Kodu</strong></td>
                            <td><?php echo $_POST["UcusKodu"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Terminali</strong></td>
                            <td><?php echo $_POST["UcusTerminali"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Tarihi</strong></td>
                            <td><?php echo $_POST["UcusTarihi"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Saati</strong></td>
                            <td><?php echo $_POST["UcusSaati"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Ülkesi</strong></td>
                            <td><?php echo $_POST["UcusUlke"]; ?></td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Şehri</strong></td>
                            <td><?php echo $_POST["UcusSehir"]; ?></td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri İlişkileri Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Acenta</strong></td>
                            <td> <?php echo $_POST["ACEAdi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Acenta Rehberi</strong></td>
                            <td> <?php echo $_POST["ACRAdi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Alışveriş Rehberi</strong></td>
                            <td> <?php echo $_POST["ALRAdi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Oteli</strong></td>
                            <td> <?php echo $_POST["MUOAdi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Oteli Rehberi</strong></td>
                            <td> <?php echo $_POST["OTRAdi"]; ?> </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Fatura Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura Tipi</strong></td>
                            <td> <?php echo $_POST["FaturaTipi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Para Birimi</strong></td>
                            <td> <?php echo $_POST["FaturaBirimi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Oranı</strong></td>
                            <td> <?php echo $_POST["KdvOrani"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Matrahı</strong></td>
                            <td> <?php echo $_POST["KdvMatrahi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Tutarı</strong></td>
                            <td> <?php echo $_POST["KdvTutari"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Genel Toplam</strong></td>
                            <td> <?php echo $_POST["GenelToplam"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Tarihi</strong></td>
                            <td> <?php echo $_POST["FaturaOnayTarihi"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Saati</strong></td>
                            <td> <?php echo $_POST["FaturaOnaySaati"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil No</strong></td>
                            <td> <?php echo $_POST["FaturaOnayNo"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Yeri</strong></td>
                            <td> <?php echo $_POST["FaturaOnayYeri"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              <?php
								               $Temp = str_replace('\n', '<br />', $_POST["Aciklama"]);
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
                            <td <?php echo $style; ?> > 
                              <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
                        <br /> <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td> 
                              
                            <form name="placeholder_101_2" id="placeholder_101_2" method="post" action="" >
                              <fieldset>
                                <!-- <input name="record" type="hidden" id="record" value="Edit" /> -->
                                <?php 
                                $inputs = ""; 
                                foreach ($_POST as $k => $v) 
                                {
                                    // Sadece adı "VALIDATE" olmayanları işle
                                    if ($k !== "VALIDATE") {
                                        // Güvenlik için anahtar ve değerleri filtrele
                                        $safe_k = htmlspecialchars($k, ENT_QUOTES, 'UTF-8');
                                        $safe_v = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
                                        
                                        $inputs .= '<input name="' . $safe_k . '" type="hidden" value="' . $safe_v . '" />' . "\n";
                                    }
                                }
                                print $inputs;
						                    ?>
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                                </fieldset>
                            </form>
                          </td>
                            <?php if($error == 0){ ?>
                            <td> 
                              <?php 
                                if($_POST["recordid"] != '' && $_POST["recordid"] != 0)
                                {
                                  $kaydet = "Güncelle";
                                  $_POST["record"] = "SaveAs";
                                }
                                else
                                {
                                  $kaydet = "Kaydet";
                                  $_POST["record"] = "Edit";
                                }
                              ?>
                              <form name="placeholder_101_3" id="placeholder_101_3" method="post" action="" >
                              <fieldset>
                                <?php 
						  	                  print $inputs;
						                    ?>
                                <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="SAVE" type="hidden" value="<?php echo $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="<?php echo $kaydet; ?>" />
                              </fieldset>
                              </form></td>
                            <?php } ?>
                            <?php if($_POST["recordid"] != 0 && $error == 0){ ?>
                            <td> </td>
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