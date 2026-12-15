<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	global $template;

	if(isset($_POST["querycount"]))
	{
		if($_POST["querycount"] <= 0)
		{
			$error = 1;
			$message = "Fatura aktarımı için listede veri olması gereklidir.";
		}
		else
		{
			ConnectDb();
			
			if(isset($_POST['Organization']))
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_POST['Organization']);
				$xorUID = $xorCrypt->decrypt($MID);
				*/

				$xorCrypt = $_POST['Organization'];
				$MID = $xorCrypt;
				$xorUID = $MID;
				
				$str = "select COUNT(*) as LAST from Refund_User where UID='".$xorUID."' AND ORGID='".$_SESSION["ORGID"]."'";
				$ResultAktarim = FetchDb($str);
				
				if($ResultAktarim->LAST == 1)
				{
					$AktarimUID = $xorUID;
				}
				else
				{
					$AktarimUID = $_SESSION["USRID"];
				}
				
			}
			else
			{
				$AktarimUID = $_SESSION["USRID"];
			}

			$bayi = strip_html_tags($_POST['ExtraCO']);
			$sube = strip_html_tags($_POST['ExtraCC']);
			
			if($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management")
			{
				if(isset($_POST['ExtraArchive']))
				{
					if($_POST['ExtraArchive'] == "OK")
					{
						$arsiv1 = '
						, `INVCTRL1`
						, `INVCTRL2`
						, `INVCTRL3`
						, `INVCTRL4`
						, `INVCTRL9`
						, `INVCTRL10`
						, `INVCTRL11`
						, `INVCTRLT2`
						, `INVCTRLT4`
						, `INVCTRLT6`
						, `INVCTRLT7`
						, `INVCTRLT8`
						, `INVCTRLT9`
						, `INVCTRLT10`
						';
						$arsiv2 = 
						'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.(-1)*$_SESSION['USRID'].'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						';
					}
					else
					{
						$arsiv1 = "";
						$arsiv2 = "";
					}
				}
			}
			else
			{
				$arsiv1 = "";
				$arsiv2 = "";
			}
			
			for($k = 0; $k < $_POST['querycount']; $k++)
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				
				$queryn = str_replace("#", "'", $_POST['query'.($k+2)]);
				$query =
			'insert into Refund_INV (
			`INVUID`,
			`INVORGID`, 
			`INVUID2`,
			`INVORGID2`, 
			`INVNo`,
			`INVMusteriAdi`,
			`INVFaturaTarihi`,
			`INVMusteriCikisTarihi`,
			`INVUcusTarihi`,
			`INVUCSAdi`,
			`INVUcusKodu`,
			`INVUcusSaati`,
			`INVUcusTerminali`,
			`INVFaturaOnayYeri`,
			`INVUcusUlke`,
			`INVUcusSehir`,
			`INVPasaportNo`,
			`INVACEAdi`,
			`INVACRAdi`,
			`INVALRAdi`,
			`INVOTRAdi`,
			`INVMUOAdi`,
			`INVFaturaOnayNo`,
			`INVFaturaOnayTarihi`,
			`INVKdvMatrahi`,
			`INVKdvTutari`,
			`INVGenelToplam`,
			`INVFaturaTipi`,
			`INVKdvOrani`,
			`INVBayiAdi`,
			`INVBayiSube`,
			`INVAciklama`
			'.$arsiv1.'
			)
			values   ( \''.$AktarimUID.'\', \''.$_SESSION['ORGID'].'\', \''.$AktarimUID.'\', \''.$_SESSION['ORGID'].'\', '.$queryn.' '.$arsiv2.')';
				
				$query = stripslashes($query);
				$Result = QueryDb($query);
				
				if($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					if(isset($_POST['ExtraArchive']))
					{
						if($_POST['ExtraArchive'] == "OK")
						{
							$sql = "select * from Refund_INV where (
							INVCTRL1='".$AktarimUID."' AND 
							INVCTRL2='".$AktarimUID."' AND
							INVCTRL3='".$AktarimUID."' AND
							INVCTRL4='".$AktarimUID."' AND
							INVCTRL9='".$AktarimUID."' AND
							INVCTRL10='".$AktarimUID."' AND
							INVCTRL11='".(-1)*$_SESSION['USRID']."' AND
							INVORGID='".$_SESSION["ORGID"]."')";
							
							$ResultINV1 = NULL;
							$ResultINV1 = FetchDb2($sql);
							
							for($ii = 0; $ii < $ResultINV1[0]["_count"]; $ii++)
							{
								/*
								$xorCrypt = NULL;
								$xorCrypt = new xorCrypt();
								$xorCrypt->set_key($_SESSION["XCRYPT"]);
								$CurrentID = $xorCrypt->encrypt($ResultINV1[$ii]["INVID"]);
								*/
								
								$xorCrypt = $ResultINV1[$ii]["INVID"];
								$CurrentID = $xorCrypt;

								InvoiceCopy($CurrentID);
								
								$sql = "update Refund_INV set INVCTRL11='0' where INVID='".$ResultINV1[$ii]["INVID"]."'";
								$Resultii = QueryDb($sql);
							}
						}
					}
				}
			}
			$error = 0;
			$message = "Sorunsuz kayıtların aktarım işlemi başarıyla tamamlandı.<br />";
		}
	}
	else
	{
		$error = 2;
		$message = "Sorunsuz faturaların aktarımı için listede veri olması gereklidir<br />.";
	}
	
	//SORUNSUZLAR
	if(isset($_POST["querycount2"]) AND isset($_POST['ExtraNOT']))
	{
	if(isset($_POST['ExtraNOT']) == "OK")
	{
		if($_POST["querycount2"] <= 0)
		{
			$error2 = 1;
			$message2 = "Sorunlu faturaların aktarımı için listede veri olması gereklidir.";
		}
		else
		{
			ConnectDb();
			
			if(isset($_POST['Organization']))
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_POST['Organization']);
				$xorUID = $xorCrypt->decrypt($MID);
				*/

				$xorCrypt = $_POST['Organization'];
				$MID = $xorCrypt;
				$xorUID = $MID;
				
				$str = "select COUNT(*) as LAST from Refund_User where UID='".$xorUID."' AND ORGID='".$_SESSION["ORGID"]."'";
				$ResultAktarim = FetchDb($str);
				
				if($ResultAktarim->LAST == 1)
				{
					$AktarimUID = $xorUID;
				}
				else
				{
					$AktarimUID = $_SESSION["USRID"];
				}
				
			}
			else
			{
				$AktarimUID = $_SESSION["USRID"];
			}

			$bayi = strip_html_tags($_POST['ExtraCO']);
			$sube = strip_html_tags($_POST['ExtraCC']);
			
			if($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management")
			{
				if(isset($_POST['ExtraArchive']))
				{
					if($_POST['ExtraArchive'] == "OK")
					{
						$arsiv1 = '
						, `INVCTRL1`
						, `INVCTRL2`
						, `INVCTRL3`
						, `INVCTRL4`
						, `INVCTRL9`
						, `INVCTRL10`
						, `INVCTRL11`
						, `INVCTRLT2`
						, `INVCTRLT4`
						, `INVCTRLT6`
						, `INVCTRLT7`
						, `INVCTRLT8`
						, `INVCTRLT9`
						, `INVCTRLT10`
						';
						$arsiv2 = 
						'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.$AktarimUID.'\'
						, \''.(-1)*$_SESSION['USRID'].'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						, \''.date("Y-m-d").'\'
						';
					}
					else
					{
						$arsiv1 = "";
						$arsiv2 = "";
					}
				}
			}
			else
			{
				$arsiv1 = "";
				$arsiv2 = "";
			}
			
			for($k = 0; $k < $_POST['querycount2']; $k++)
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				
				$queryn = str_replace("#", "'", $_POST['xquery'.($k+2)]);
				$query =
			'insert into Refund_INV (
			`INVUID`,
			`INVORGID`, 
			`INVUID2`,
			`INVORGID2`, 
			`INVNo`,
			`INVMusteriAdi`,
			`INVFaturaTarihi`,
			`INVMusteriCikisTarihi`,
			`INVUcusTarihi`,
			`INVUCSAdi`,
			`INVUcusKodu`,
			`INVUcusSaati`,
			`INVUcusTerminali`,
			`INVFaturaOnayYeri`,
			`INVUcusUlke`,
			`INVUcusSehir`,
			`INVPasaportNo`,
			`INVACEAdi`,
			`INVACRAdi`,
			`INVALRAdi`,
			`INVOTRAdi`,
			`INVMUOAdi`,
			`INVFaturaOnayNo`,
			`INVFaturaOnayTarihi`,
			`INVKdvMatrahi`,
			`INVKdvTutari`,
			`INVGenelToplam`,
			`INVFaturaTipi`,
			`INVKdvOrani`,
			`INVBayiAdi`,
			`INVBayiSube`,
			`INVAciklama`
			'.$arsiv1.'
			)
			values   ( \''.$AktarimUID.'\', \''.$_SESSION['ORGID'].'\', \''.$AktarimUID.'\', \''.$_SESSION['ORGID'].'\', '.$queryn.' '.$arsiv2.')';
				
				$query = stripslashes($query);
				$Result = QueryDb($query);
				
				if($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					if(isset($_POST['ExtraArchive']))
					{
						if($_POST['ExtraArchive'] == "OK")
						{
							$sql = "select * from Refund_INV where (
							INVCTRL1='".$AktarimUID."' AND 
							INVCTRL2='".$AktarimUID."' AND
							INVCTRL3='".$AktarimUID."' AND
							INVCTRL4='".$AktarimUID."' AND
							INVCTRL9='".$AktarimUID."' AND
							INVCTRL10='".$AktarimUID."' AND
							INVCTRL11='".(-1)*$_SESSION['USRID']."' AND
							INVORGID='".$_SESSION["ORGID"]."')";
							
							$ResultINV1 = NULL;
							$ResultINV1 = FetchDb2($sql);
							
							for($ii = 0; $ii < $ResultINV1[0]["_count"]; $ii++)
							{
								/*
								$xorCrypt = NULL;
								$xorCrypt = new xorCrypt();
								$xorCrypt->set_key($_SESSION["XCRYPT"]);
								$CurrentID = $xorCrypt->encrypt($ResultINV1[$ii]["INVID"]);
								*/

								$xorCrypt = $ResultINV1[$ii]["INVID"];
								$CurrentID = $xorCrypt;
				
								InvoiceCopy($CurrentID);
								
								$sql = "update Refund_INV set INVCTRL11='0' where INVID='".$ResultINV1[$ii]["INVID"]."'";
								$Resultii = QueryDb($sql);
							}
						}
					}
				}
			}
			$error2 = 0;
			$message2 = "Sorunlu kayıtların aktarım işlemi başarıyla tamamlandı.";
		}
	}
	}
	else
	{
		$error2 = 2;
		$message2 = "Sorunlu faturaların aktarımı için listede veri olması gereklidir.";
	}
	
	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}
	
	if($error2 == 0)
	{
		$style2 = 'class="success1"';
	}
	else
	{
		$style2 = 'class="attension1"';
	}
 ?>	

      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
          <td> 
              <fieldset>
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." : ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                    <tr align="center"> 
                      <td> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                          <?php 
                          if(isset($_POST['ExtraNOT']))
                          if(($_POST['ExtraNOT'] == "OK"))
                          {
                          ?>
                          <tr> 
                            <td <?php echo $style2; ?>>
							  <?php echo $message2; ?>
                            </td>
                          </tr>
                          <?php
							}
                          ?>
                        </table><br />
                        <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td>
							<?php if($error != 0){ ?>
							<form method="POST">
                            <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                            <input name="Input" type="submit" value="&lt;&lt; Geri" />
                            </form>
							<?php } ?>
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