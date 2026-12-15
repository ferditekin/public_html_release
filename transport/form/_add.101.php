<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template;

			if(!isset($_POST['name']))$_POST['name']=0;
			if(!isset($_POST['sirname']))$_POST['sirname']=0;
			if(!isset($_POST['ssn']))$_POST['ssn']=0;
			if(!isset($_POST['telephone']))$_POST['telephone']=0;
			if(!isset($_POST['description']))$_POST['description']=0;
 			$date = date("Y-m-d");
			$time = date("H:m:s");
			if(isset($_POST['tree']))$temptree = $_POST['tree']; else $temptree = '';
			if(isset($_POST['node']))$tempnode = $_POST['node']; else $tempnode = '';

	if(isset($_POST["tree"])  && isset($_POST["node"]) && $_POST["record"] == "SaveAs")
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Farklı kaydetme işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{ 

			$querysaveas =
						'UPDATE Transport_Organization set  ID="'.$_POST['recordid'].'" ,
						 UIN="'.$_SESSION['USRNM'].'" , `Tree`="'.(-1 * $temptree).'" , `Node`="'.$tempnode.'" , `Date`="'.$date.'" , `Time`="'.$time.'" ,
						 OrganizationName="'.$_POST['organizationname'].'" , ORoute="'.$_POST['route'].'" , OAddress="'.$_POST['address'].'" ,
						 OZipcode="'.$_POST['zipcode'].'" , OProvince="'.$_POST['province'].'" , OState="'.$_POST['state'].'" ,
						 OCity="'.$_POST['city'].'" ,  OTelephone="'.$_POST['telephone2'].'" , OCRName="'.$_POST['name'].'" , OCRSirname="'.$_POST['sirname'].'" , 
						 OCRSSN="'.$_POST['ssn'].'" ,
						 OCRTelephone="'.$_POST['telephone'].'" , ODescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';

						//ConnectDb();
						$Result = QueryDb($querysaveas);
	
			$error = 0;
			$message = "Farklı kaydetme işlemi tamamlandı.";
		}
	}
	else if($_POST["record"] == "Save")
	{
			$querysave =
						'UPDATE Transport_Organization set ID="'.$_POST['recordid'].'" ,
						 UIN="'.$_SESSION['USRNM'].'" , `Date`="'.$date.'" , `Time`="'.$time.'" ,
						 OrganizationName="'.$_POST['organizationname'].'" , ORoute="'.$_POST['route'].'" , OAddress="'.$_POST['address'].'" ,
						 OZipcode="'.$_POST['zipcode'].'" , OProvince="'.$_POST['province'].'" , OState="'.$_POST['state'].'" ,
						 OCity="'.$_POST['city'].'" ,  OTelephone="'.$_POST['telephone2'].'" , OCRName="'.$_POST['name'].'" , OCRSirname="'.$_POST['sirname'].'" , 
						 OCRSSN="'.$_POST['ssn'].'" ,
						 OCRTelephone="'.$_POST['telephone'].'" , ODescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';
					
					//ConnectDb();
					$Result = QueryDb($querysave);
					
		$error = 0;
		$message = "Olduğu yere kaydetme işlemi tamamlandı.";
	}
	else if(isset($_POST["tree"])  && isset($_POST["node"]) && isset($_POST["record"]))
	{ 
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
		}
		else
		{
			$date = date("Y-m-d");
			$time = date("H:m:s");

			$query =
					'INSERT INTO `Transport_Organization` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `OrganizationName` ,  `ORoute` , `OAddress` , 
					`OZipcode` , `OProvince` , `OState` , `OCity` , `OTelephone` , `OCRName` , `OCRSirname` , 
					`OCRSSN` , `OCRTelephone` , `ODescription` , `Lock` ) 
					VALUES  ('
					.' "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.((-1) * $temptree).'",
					 "'.$tempnode.'", "'.$date.'", "'.$time.'", "'.$_POST['organizationname'].'", "'.$_POST['route'].'", "'.$_POST['address'].'",
					 "'.$_POST['zipcode'].'", "'.$_POST['province'].'", "'.$_POST['state'].'",
					 "'.$_POST['city'].'", "'.$_POST['telephone2'].'", "'.$_POST['name'].'", "'.$_POST['sirname'].'",
					 "'.$_POST['ssn'].'",
					 "'.$_POST['telephone'].'", "'.$_POST['description'].'", "0"
					)
					';

//echo ' <br /> burası '.$query;

			//ConnectDb();
			$Result = QueryDb($query);
			$error = 0;
			$message = "Kayıt işlemi başarıyla tamamlandı.";
		}
	}
	else
	{
		$error = 2;
		$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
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
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle ".RecordIDGeneratorDe("A", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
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
                        </table><br/>
                        <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td>
							
							<?php if($error != 0){ ?>
							<form name="formedit1" id="formedit1" action="" method="post">
                            <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                            <?php 
							$inputs = '';

							foreach ($_POST as $k => $v) {
								if ($k !== "VALIDATE") {
									$safeKey = htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8');
									$safeVal = htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
									
									$inputs .= '<input name="' . $safeKey . '" type="hidden" value="' . $safeVal . '" />';
								}
							}

							echo $inputs;
						  
						  if(isset($_SESSION["CACHE"]["record"]))unset($_SESSION["CACHE"]["record"]);
					  
						  ?>
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form>
							  
						
						<?php }
						 ?>
						 
						 <?php
						  if($error == 0)
						  {
								$excluded = [
									"name", 
									"sirname", 
									"ssn", 
									"telephone", 
									"description", 
									"route", 
									"route2", 
									"organizationname"
								];

								foreach ($_POST as $k => $v) {
									if (!in_array($k, $excluded, true)) {
										$_SESSION["CACHE"][$k] = $v;
									}
								}

							  unset($_SESSION["CACHE"]["record"]);
							
							if($_POST['recordid'] == 0)
							{
								$query = "select * from Transport_Organization where (USERID='".$_SESSION['USRID']."' AND `Tree`='".(-1)*$temptree."' AND 
								Node='".$tempnode."' AND 
								`Date`='".$date."' AND `Time`='".$time."' AND 
								OrganizationName='".$_POST['organizationname']."' AND ORoute='".$_POST['route']."' AND 
								OCRName='".$_POST['name']."' AND OCRSirname='".$_POST['sirname']."' AND 
								OCRSSN='".$_POST['ssn']."' AND OCRTelephone='".$_POST['telephone']."')";
							}
							else
							{
								$query = "select * from Transport_Organization where (USERID='".$_SESSION['USRID']."' AND ID='".$_POST['recordid']."')"; 
							}
							
							$QuickResult = FetchDb($query);
							
							if(isset($QuickResult["ID"]))
							{
								if($QuickResult["ID"] > 0)
								{
									echo "
									<fieldset>
									<legend><strong>Kısa Erişim</strong></legend>
									<table>
										<tr>
											<td>Gelir/Gider</td>
											<td>Taşı</td>
											<td>Kopyala</td>
											<td>Düzenle</td>
										</tr>
										<tr>
											<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&COA=OK&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Gelir/Gider &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
											<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 201)."&TREENUMBER=".$temptree."&NODENUMBER=".$tempnode."&MOVE=OK&ID=".$QuickResult["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Taşı &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
											<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&COPYID=".$QuickResult["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Kopyala &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
											<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Düzenle &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
										</tr>
									</table>
									</fieldset>
									  ";
								}
							}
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