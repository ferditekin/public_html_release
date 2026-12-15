<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	if(isset($_POST["query2"]))
	{
		if($_POST["query2"] == "")
		{
			$error = 1;
			$message = "Geçersiz kayıt.";
		}
		else
		{
			ConnectDb();
			
			
			$addok = 0;
			$addnot = 0;
			for($k = 0; $k < $_POST['querycount']; $k++)
			{
				$date = date("Y-m-d");
				$time = date("H:m:s");
				
				$query = "select count(*) from `Transport_OrgVehicle` where (ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$_POST['querycontrol'.($k+2)]."')";
				$ResultCheck = FetchDb($query);
				
				if($ResultCheck["count(*)"] == 0)
				{
					$queryn = str_replace("#", "'", $_POST['query'.($k+2)]);;
					$query =
							'INSERT INTO `Transport_OrgVehicle` ( `ID` , `ORGID` , `USERID` , `Date` , `Time` , 
							`VNumberPlate` , `VLicenseNo` , `VMark` , `VModel` , `VModelYear` , `VNumber` , `VType` ,  
							`VTrafficLicense` , `VCapacity1` , `VCapacity2` , `VDependent` , `VRName` , `VRSirname` , 
							`VRTaxsNo` , `VRSSN2` , `VRSSN` , `VRTelephone` , `VDescription`)   
							VALUES  ('
							.'"", "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'",
							  "'.$date.'", "'.$time.'", '.$queryn;

					//echo $query."<br/><br/>";
					$query = stripslashes($query);
					$Result = QueryDb($query);
					$addok++;
				}
				else
				{
					$addnot++;
				}
			}
			$error = 0;
			$message = "Kayıt aktarma işlemi başarıyla tamamlandı.<br/>(Aktarılan kayıt sayısı ".$addok.", başarısız (yada mevcut) olan kayıt sayısı ".$addnot.")";
		}
	}
	else
	{
		$error = 2;
		$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
	}
	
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

      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
          <td> 
              <fieldset>
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]; ?></strong></legend>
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
                        </table><br/>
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