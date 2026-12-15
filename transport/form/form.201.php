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
if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
{
?>
<?php
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		  if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
		  {
		  	$str = "select * from Transport_Organization where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			//$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			//$Result2 = FetchDb($str2);
			//$COUNT = $Result2["count(*)"];
		  }
	}
	else
	{
		  if((isset($_GET["MOVE"]) && isset($_GET["ID"])))
		  {
		  	$str = "select * from Transport_Organization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
			//$str2 = "select count(*) from Transport_Organization where PassengerID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			//$Result2 = FetchDb($str2);
			//$COUNT = $Result2["count(*)"];
		  }
	}
?>


<?php
	$check0 = '<img src="img/16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="img/16-em-check-1.gif" width="16" height="16" align="absmiddle" />';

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
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("A",$Result["ID"]);  ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Organizasyona Ait Bilgiler</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Organizasyon Adı</strong></td>
                            <td><?php echo $Result["OrganizationName"]; ?> </td>
                          </tr>
                          <tr>  
                            <td><strong>Adres</strong></td>
                            <td> 
                              <?php echo $Result["OAddress"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Posta Kodu</strong></td>
                            <td> 
                              <?php echo $Result["OZipcode"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Semt</strong></td>
                            <td> 
                              <?php echo $Result["OState"]; ?>
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>İl</strong></td>
                            <td> 
                              <?php echo $Result["OCity"]; ?>
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Telefon</strong></td>
                            <td><?php echo $Result["OTelephone"]; ?></td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Güzergah Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Güzergah</strong></td>
                            <td><?php echo $Result["ORoute"]; ?></td>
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
                            <td> <?php echo $Result["OCRName"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Soyadı</strong></td>
                            <td> <?php echo $Result["OCRSirname"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>T.C. Kimlik</strong></td>
                            <td> <?php echo $Result["OCRSSN"]; ?> </td>
                          </tr>
                          <tr> 
                            <td><strong>Telefon</strong></td>
                            <td> <?php echo $Result["OCRTelephone"]; ?> </td>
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
								 $Temp = str_replace("\n", "<br/>", $Result["ODescription"]);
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
                            <?php if($error == 0){ ?>
                            <td> 
                              <?php 
							  $record = "";
						  if($Result["ID"] != 0)
						  {
						  	$kaydet = "Farklı Yere Taşı";
							$record = "MoveAs";
						  }
						  ?>
                              <form method="POST">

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