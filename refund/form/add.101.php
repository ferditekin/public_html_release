<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	if(isset($_POST["No"])  && isset($_POST["MusteriAdi"]) && $_POST["record"] == "SaveAs")
	{
		if($_POST["No"] == ""  || $_POST["MusteriAdi"] == "")
		{
			$error = 1;
			$message = "Hata: Fatura No ve Müteri Adı: Fatura no ve müşteri adı boş geçilemez.";
		}	
		else
		{
			$querysaveas =
			'UPDATE IGNORE Refund_INV set
			`INVUID2` = "'.$_SESSION["USRID"].'",
			`INVORGID2` = "'.$_SESSION["ORGID"].'",
			`INVFaturaTipi` = "'.$_POST["FaturaTipi"].'",
			`INVFaturaBirimi` = "'.$_POST["FaturaBirimi"].'",
			`INVNo` = "'.$_POST["No"].'",
			`INVMusteriAdi` = "'.$_POST["MusteriAdi"].'",
			`INVFaturaTarihi` = "'.ConvertHtmlToMysqlDate($_POST["FaturaTarihi"]).'",
			`INVFaturaSaati` = "'.$_POST["FaturaSaati"].'",
			`INVFaturaOnayTarihi` = "'.ConvertHtmlToMysqlDate($_POST["FaturaOnayTarihi"]).'",
			`INVFaturaOnaySaati` = "'.$_POST["FaturaOnaySaati"].'",
			`INVFaturaOnayNo` = "'.$_POST["FaturaOnayNo"].'",
			`INVFaturaOnayYeri` = "'.$_POST["FaturaOnayYeri"].'",
			`INVMusteriCikisTarihi` = "'.ConvertHtmlToMysqlDate($_POST["MusteriCikisTarihi"]).'",
			`INVMusteriCikisSaati` = "'.$_POST["MusteriCikisSaati"].'",
			`INVMusteriEPosta` = "'.$_POST["MusteriEPosta"].'",
			`INVUcusKodu` = "'.$_POST["UcusKodu"].'",
			`INVUcusTarihi` = "'.ConvertHtmlToMysqlDate($_POST["UcusTarihi"]).'",
			`INVUcusSaati` = "'.$_POST["UcusSaati"].'",
			`INVUcusTerminali` = "'.$_POST["UcusTerminali"].'",
			`INVUcusUlke` = "'.$_POST["UcusUlke"].'",
			`INVUcusSehir` = "'.$_POST["UcusSehir"].'",
			`INVPasaportNo` = "'.$_POST["PasaportNo"].'",
			`INVACEID` = "'.$_POST["ACEID"].'",
			`INVACEAdi` = "'.$_POST["ACEAdi"].'",
			`INVACRID` = "'.$_POST["ACRID"].'",
			`INVACRAdi` = "'.$_POST["ACRAdi"].'",
			`INVALRID` = "'.$_POST["ALRID"].'",
			`INVALRAdi` = "'.$_POST["ALRAdi"].'",
			`INVMUOID` = "'.$_POST["MUOID"].'",
			`INVMUOAdi` = "'.$_POST["MUOAdi"].'",
			`INVOTRID` = "'.$_POST["OTRID"].'",
			`INVOTRAdi` = "'.$_POST["OTRAdi"].'",
			`INVUCSID` = "'.$_POST["UCSID"].'",
			`INVUCSAdi` = "'.$_POST["UCSAdi"].'",
			`INVKdvOrani` = "'.$_POST["KdvOrani"].'",
			`INVKdvMatrahi` = "'.$_POST["KdvMatrahi"].'",
			`INVKdvTutari` = "'.$_POST["KdvTutari"].'",
			`INVGenelToplam` = "'.$_POST["GenelToplam"].'",
			`INVURCSID` = "0",
			`INVBayiAdi` = "'.$_POST["BayiAdi"].'",
			`INVBayiSube` = "'.$_POST["BayiSube"].'",
			`INVAciklama` = "'.$_POST["Aciklama"].'"
			WHERE INVID="'.$_POST["recordid"].'" AND INVORGID="'.$_SESSION["ORGID"].'" AND ((INVCTRL1=\'0\' AND INVCTRL2=\'0\' AND INVCTRL3=\'0\' AND INVCTRL4=\'0\' AND INVCTRL5=\'0\' AND INVCTRL6=\'0\' AND INVCTRL7=\'0\' AND INVCTRL8=\'0\' AND INVCTRL9=\'0\' AND INVCTRL10=\'0\') OR (INVCTRL1>\'0\' AND INVCTRL2>\'0\' AND INVCTRL3>\'0\' AND INVCTRL4>\'0\' AND INVCTRL5=\'0\' AND INVCTRL7>\'0\' AND INVCTRL9=\'0\' AND INVCTRL10=\'0\'))
			';

			$Result = QueryDb($querysaveas);
	
			$error = 0;
			$message = "Farklı kaydetme işlemi tamamlandı.";
		}
	}
	else if(isset($_POST["No"])  && isset($_POST["MusteriAdi"]) && isset($_POST["record"]))
	{
		if($_POST["No"] == ""  || $_POST["MusteriAdi"] == "")
		{
			$error = 1;
			$message = "Hata: Fatura No ve Müteri Adı: Fatura no ve müteri adı boş geçilemez.";
		}
		else
		{
			$query =
			'INSERT IGNORE INTO Refund_INV (
			`INVUID`,
			`INVORGID`, 
			`INVUID2`,
			`INVORGID2`,
			`INVFaturaTipi`,
			`INVFaturaBirimi`,
			`INVNo`,
			`INVMusteriAdi`,
			`INVFaturaTarihi`,
			`INVFaturaSaati`,
			`INVFaturaOnayTarihi`,
			`INVFaturaOnaySaati`,
			`INVFaturaOnayNo`,
			`INVFaturaOnayYeri`,
			`INVMusteriCikisTarihi`,
			`INVMusteriCikisSaati`,
			`INVMusteriEPosta`,
			`INVUcusKodu`,
			`INVUcusTarihi`,
			`INVUcusSaati`,
			`INVUcusTerminali`,
			`INVUcusUlke`,
			`INVUcusSehir`,
			`INVPasaportNo`,
			`INVACEID`,
			`INVACEAdi`,
			`INVACRID`,
			`INVACRAdi`,
			`INVALRID`,
			`INVALRAdi`,
			`INVMUOID`,
			`INVMUOAdi`,
			`INVOTRID`,
			`INVOTRAdi`,
			`INVUCSID`,
			`INVUCSAdi`,
			`INVKdvOrani`,
			`INVKdvMatrahi`,
			`INVKdvTutari`,
			`INVGenelToplam`,
			`INVURCSID`,

			`INVBayiAdi`,
			`INVBayiSube`,
			`INVAciklama`
			)
			values 
			(
			"'.$_SESSION["USRID"].'",
			"'.$_SESSION["ORGID"].'", 
			"'.$_SESSION["USRID"].'",
			"'.$_SESSION["ORGID"].'",
			"'.$_POST["FaturaTipi"].'",
			"'.$_POST["FaturaBirimi"].'",
			"'.$_POST["No"].'",
			"'.$_POST["MusteriAdi"].'",
			"'.ConvertHtmlToMysqlDate($_POST["FaturaTarihi"]).'",
			"'.$_POST["FaturaSaati"].'",
			"'.ConvertHtmlToMysqlDate($_POST["FaturaOnayTarihi"]).'",
			"'.$_POST["FaturaOnaySaati"].'",
			"'.$_POST["FaturaOnayNo"].'",
			"'.$_POST["FaturaOnayYeri"].'",
			"'.ConvertHtmlToMysqlDate($_POST["MusteriCikisTarihi"]).'",
			"'.$_POST["MusteriCikisSaati"].'",
			"'.$_POST["MusteriEPosta"].'",
			"'.$_POST["UcusKodu"].'",
			"'.ConvertHtmlToMysqlDate($_POST["UcusTarihi"]).'",
			"'.$_POST["UcusSaati"].'",
			"'.$_POST["UcusTerminali"].'",
			"'.$_POST["UcusUlke"].'",
			"'.$_POST["UcusSehir"].'",
			"'.$_POST["PasaportNo"].'",
			"'.$_POST["ACEID"].'",
			"'.$_POST["ACEAdi"].'",
			"'.$_POST["ACRID"].'",
			"'.$_POST["ACRAdi"].'",
			"'.$_POST["ALRID"].'",
			"'.$_POST["ALRAdi"].'",
			"'.$_POST["MUOID"].'",
			"'.$_POST["MUOAdi"].'",
			"'.$_POST["OTRID"].'",
			"'.$_POST["OTRAdi"].'",
			"'.$_POST["UCSID"].'",
			"'.$_POST["UCSAdi"].'",
			"'.$_POST["KdvOrani"].'",
			"'.$_POST["KdvMatrahi"].'",
			"'.$_POST["KdvTutari"].'",
			"'.$_POST["GenelToplam"].'",
			"0",

			"'.$_POST["BayiAdi"].'",
			"'.$_POST["BayiSube"].'",
			"'.$_POST["Aciklama"].'"
			)';

			$Result = QueryDb($query);
			$error = 0;
			$message = "Kayıt işlemi başarıyla tamamlandı.";
		}
	}
	else
	{
		$error = 2;
		$message = "Hata: Fatura No ve Müteri Adı: Fatura no ve müteri adı boş geçilemez.";
	}
	
	$countindex = 0;
	if($error == 0)
	{
		$style = 'class="success1"';
		ReturnOldPage($_POST['request_uri']);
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
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." :  "; if($_POST["recordid"] != 0)echo "Düzenle "; else echo "Yeni"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5">
                    <tr align="center"> 
                      <td> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                        </table><br />
                        <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td>
							
							<?php if($error != 0){ ?>
							<form name="placeholder_101_3" id="placeholder_101_3" method="POST" action="">
                            <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                            <?php 
							$Temp = $_POST;

							foreach ($Temp as $k => $v)
							{
								if ($k !== "node" && $k !== "SAVE" && $k !== "SAVEAS")
								{
									echo '<input name="' . htmlspecialchars($k, ENT_QUOTES, 'UTF-8') . '" type="hidden" value="' . htmlspecialchars($v, ENT_QUOTES, 'UTF-8') . '" />' . "\n";
								}
							}
						  ?>
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form>
						<?php }
						 ?>
						 
							  </td>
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