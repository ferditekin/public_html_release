<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
			if(!isset($_POST['name']))$_POST['name']=0;
			if(!isset($_POST['organizationname']))$_POST['organizationname']=0;
			if(!isset($_POST['sirname']))$_POST['sirname']=0;
			if(!isset($_POST['telephone']))$_POST['telephone']=0;
			if(!isset($_POST['state']))$_POST['state']=0;
			if(!isset($_POST['city']))$_POST['city']=0;
			if(!isset($_POST['telephone2']))$_POST['telephone2']=0;
			if(!isset($_POST['description']))$_POST['description']=0;
			if(!isset($_POST['taxsno']))$_POST['taxsno']=0;
			if(!isset($_POST['ssn3']))$_POST['ssn3']=0;
			if(!isset($_POST['ssn2']))$_POST['ssn2']=0;
			if(!isset($_POST['province']))$_POST['province']=0;
 			$date = date("Y-m-d");
			$time = date("H:m:s");
			
	if(isset($_POST["organizationname"]) && $_POST["record"] == "Update")
	{
		$query = "select count(*) from Transport_OrgOrganization where (ID!='".$_POST["recordid"]."' AND ORGID!='0' AND ORGID='".$_SESSION['ORGID']."' AND OrganizationName='".$_POST['organizationname']."')";
		ConnectDb();
		$Result = FetchDb($query);
		
		if($_POST["recordid"] == 0)
		{
			$error = 1;
			$message = "Hata 1: Kayıt numaralarında problem var bu şekilde kayıt yapamazsınız.";
		}	
		else if($Result["count(*)"] != 0)
		{
			$error = 2;
			$message = "Hata 2: Bu isimde organizasyon adı sistemde mevcut.";
		}	
		else
		{ 
						$queryupdate =
						'UPDATE Transport_OrgOrganization set USERID="'.$_SESSION['USRID'].'" ,
						 `Date`="'.$date.'" , `Time`="'.$time.'" , 
						 OrganizationName="'.$_POST['organizationname'].'" , OTaxsNo="'.$_POST['taxsno'].'" , OSSN2="'.$_POST['ssn3'].'" ,
						 OSSN="'.$_POST['ssn2'].'" , OAddress="'.$_POST['address'].'" ,
						 OZipcode="'.$_POST['zipcode'].'" , OProvince ="'.$_POST['province'].'" , OState ="'.$_POST['state'].'" , OCity="'.$_POST['city'].'" ,
						 OTelephone ="'.$_POST['telephone2'].'" ,
						 ORName="'.$_POST['name'].'" , ORSirname ="'.$_POST['sirname'].'" ,
						 ORSSN ="'.$_POST['ssn'].'" , ORTelephone ="'.$_POST['telephone'].'" , 
						 ODescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';

						ConnectDb();
						$Result = QueryDb($queryupdate);
	
			$error = 0;
			$message = "Güncelleme işlemi tamamlandı.";
		}
	}
	else if(isset($_POST["organizationname"]) && isset($_POST["record"]))
	{
		$query = "select count(*) from Transport_OrgOrganization where (ORGID!='0' AND ORGID='".$_SESSION['ORGID']."' AND OrganizationName='".$_POST['organizationname']."')";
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
			$message = "Hata 4: Bu isimde organizasyon adı sistemde mevcut.";
		}
		else
		{
		
			$query =
					'INSERT INTO `Transport_OrgOrganization` ( `ORGID` , `USERID` , `Date` , `Time` , `OrganizationName` , `OTaxsNo` , `OSSN2` , `OSSN` , `OAddress` , `OZipcode` ,
					`OProvince` , `OState` , `OCity` , `OTelephone` , `ORName` , `ORSirname` , `ORSSN` , `ORTelephone` , `ODescription` , `Lock`) '
					. ' VALUES ('
					.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$date.'", "'.$time.'", "'.$_POST['organizationname'].'", "'.$_POST['taxsno'].'", "'.$_POST['ssn2'].'", "'.$_POST['ssn2'].'",
					 "'.$_POST['address'].'", "'.$_POST['zipcode'].'",
					 "'.$_POST['province'].'", "'.$_POST['state'].'", "'.$_POST['city'].'", "'.$_POST['telephone2'].'", "'.$_POST['name'].'",
					 "'.$_POST['sirname'].'", "'.$_POST['ssn'].'", "'.$_POST['telephone'].'", "'.$_POST['description'].'", "0" )
					';

			ConnectDb();
			$Result = QueryDb($query);
			$error = 0;
			$message = "Kayıt işlemi başarıyla tamamlandı.";
		}
	}
	else
	{
		$error = 4;
		$message = "Hata 4: Kayıt işleminde problem var işlem tamamlanamadı.";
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
									"organizationname", 
									"taxsno", 
									"ssn3", 
									"ssn2", 
									"ssn", 
									"address", 
									"zipcode", 
									"province",
									"state",
									"city",
									"telephone2",
									"name",
									"sirname",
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