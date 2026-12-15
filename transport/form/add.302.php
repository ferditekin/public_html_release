<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
			if(!isset($_POST['sirname']))$_POST['sirname']=0;
			if(!isset($_POST['licenseno']))$_POST['licenseno']=0;
			if(!isset($_POST['modelyear']))$_POST['modelyear']=0;
			if(!isset($_POST['trafficlicense']))$_POST['trafficlicense']=0;
			if(!isset($_POST['mark']))$_POST['mark']=0;
			if(!isset($_POST['model']))$_POST['model']=0;
			if(!isset($_POST['telephone']))$_POST['telephone']=0;
			if(!isset($_POST['description']))$_POST['description']=0;
			if(!isset($_POST['ssn']))$_POST['ssn']=0;
			if(!isset($_POST['ssn2']))$_POST['ssn2']=0;
			if(!isset($_POST['taxsno']))$_POST['taxsno']=0;
			if(!isset($_POST['capacity2']))$_POST['capacity2']=0;
			if(!isset($_POST['type']))$_POST['type']=0;
			if(!isset($_POST['checklicense']))$_POST['checklicense']=0;
			
 			$date = date("Y-m-d");
			$time = date("H:m:s");
			
	if(isset($_POST["numberplate"]) && $_POST["record"] == "Update")
	{
		$query = "select count(*) from Transport_OrgVehicle where (ID!='".$_POST["recordid"]."' AND ORGID!='0' AND ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$_POST['numberplate']."')";
		ConnectDb();
		$Result = FetchDb($query);
			
		if($_POST["recordid"] == 0)
		{
			$error = 1;
			$message = "Hata 1: Kayıt numarında problem var bu şekilde kayıt yapamazsınız.";
		}
		else if($Result["count(*)"] != 0)
		{
			$error = 2;
			$message = "Hata 2: Bu kayıt plakalı araç sistemde mevcut.";
		}
		else
		{ 
			$queryupdate =
						'UPDATE Transport_OrgVehicle set USERID="'.$_SESSION['USRID'].'" ,
						 `Date`="'.$date.'" , `Time`="'.$time.'" , 
						 VNumberPlate="'.$_POST['numberplate'].'" , VLicenseNo="'.$_POST['licenseno'].'" , VMark="'.$_POST['mark'].'" , 
						 VModel="'.$_POST['model'].'" , VModelYear="'.$_POST['modelyear'].'" , VTrafficLicense="'.$_POST['checklicense'].'" ,
						 VType ="'.$_POST['type'].'" , VNumber="'.$_POST['number'].'" , VCapacity1 ="'.intval($_POST['capacity1']).'" ,
						 VCapacity2="'.intval($_POST['capacity2']).'" , VDependent ="'.$_POST['dependent'].'" ,
						 VRName ="'.$_POST['name'].'" , VRSirname ="'.$_POST['sirname'].'" ,
						 VRSSN ="'.$_POST['ssn'].'" , VRSSN2 ="'.$_POST['ssn2'].'" , VRTaxsNo ="'.$_POST['taxsno'].'" , VRTelephone ="'.$_POST['telephone'].'" , VDescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';

						ConnectDb();
						$Result = QueryDb($queryupdate);
	
			$error = 0;
			$message = "Güncelleme işlemi tamamlandı.";
		}
	}
	else if(isset($_POST["numberplate"]) && isset($_POST["record"]))
	{
		$query = "select count(*) from Transport_OrgVehicle where (ORGID!='0' AND ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$_POST['numberplate']."')";
		ConnectDb();
		$Result = FetchDb($query);
		
		
		if($_POST["recordid"] != 0)
		{
			$error = 3;
			$message = "Hata 3: Kayıt numaralarında problem var bu şekilde kayıt yapamazsınız.";
		}
		else if($Result["count(*)"] != 0)
		{
			$error = 4;
			$message = "Hata 4: Bu kayıt plakalı araç sistemde mevcut.";
		}
		else
		{

			$query =
					'INSERT INTO `Transport_OrgVehicle` ( `ORGID` , `USERID` , `Date` , `Time` , `VNumberPlate` , `VLicenseNo` , `VMark` , `VModel` , `VModelYear` , `VTrafficLicense` ,
					`VType` , `VNumber` , `VCapacity1` , `VCapacity2` , `VDependent` , `VRName` , `VRSirname` , `VRSSN` , `VRSSN2` , `VRTaxsNo` , `VRTelephone` , `VDescription`, `Lock` ) '
					. ' VALUES ('
					.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$date.'", "'.$time.'", 
					 "'.$_POST['numberplate'].'", "'.$_POST['licenseno'].'", "'.$_POST['mark'].'", "'.$_POST['model'].'", "'.$_POST['modelyear'].'", "'.$_POST['checklicense'].'",
					 "'.$_POST['type'].'", "'.$_POST['number'].'", "'.intval($_POST['capacity1']).'", "'.intval($_POST['capacity2']).'",
					 "'.$_POST['dependent'].'", "'.$_POST['name'].'",
					 "'.$_POST['sirname'].'", "'.$_POST['ssn'].'", "'.$_POST['ssn2'].'", "'.$_POST['taxsno'].'", "'.$_POST['telephone'].'", "'.$_POST['description'].'", "0" )
					';
//echo ' <br />burası : '.$query.' <br />';
			ConnectDb();
			$Result = QueryDb($query);
			$error = 0;
			$message = "Kayıt işlemi başarıyla tamamlandı.";
		}
	}
	else
	{
		$error = 5;
		$message = "Hata 5: Kayıt işleminde problem var işlem tamamlanamadı.";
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
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($_POST["recordid"] != 0)echo "Düzenle"; else echo "Yeni"; ?></strong></legend>
             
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
                            <?php 
								$excluded = ["node", "SAVE", "SAVEAS"];

								foreach ($_POST as $k => $v) {
									if (!in_array($k, $excluded)) {
										$safeKey = htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8');
										$safeVal = htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
										echo '<input name="' . $safeKey . '" type="hidden" value="' . $safeVal . '" />' . "\n";
									}
								}

								unset($_SESSION["CACHE"]["record"]);
					  
						  ?>
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                              </form>
							  
						
						<?php }
						 ?>
						 
						 <?php
						  if($error == 0)
						  {
								$excluded = [
									"numberplate", 
									"licenseno", 
									"mark", 
									"model", 
									"modelyear", 
									"type", 
									"number", 
									"capacity1",
									"capacity2",
									"dependent",
									"checklicense",
									"name",
									"name2",
									"sirname",
									"taxsno",
									"ssn2",
									"ssn",
									"telephone",
									"description"
								];

								foreach ($_POST as $k => $v) {
									if (!in_array($k, $excluded, true)) {
										$_SESSION["CACHE"][$k] = $v;
									}
								}

							  unset($_SESSION["CACHE"]["record"]);
						  }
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