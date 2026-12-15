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
		  	if(isset($_SESSION["ORGID"]) && ($_SESSION["ORGID"] == $_SESSION["USRID"] 
		  	OR $_SESSION["USERLEVEL"] == "Organization" 
		  	OR $_SESSION["USERLEVEL"] == "All"
		  	OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management"))
			{
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else $IID = $_GET["ID"];
				if(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != 0 && $_SESSION["ORGID"] != '')$str = "select * from Transport_Organization where (`ID`=".$IID." AND `ORGID`='".$_SESSION["ORGID"]."')";
				else $str = '';
				ConnectDb();
				$Result = FetchDb($str);

				if(isset($Result))$ID = $Result["ID"];
				else $ID = 0;
			}
			else
			{
				if(isset($_GET["COPYID"]))$IID = $_GET["COPYID"];
				else $IID = $_GET["ID"];

				if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != 0 && $_SESSION["USRID"] != '')$str = "select * from Transport_Organization where (`ID`=".$IID." AND `USERID`='".$_SESSION["USRID"]."')";
				else $str = '';
				
				ConnectDb();
				$Result = FetchDb($str);

				if(isset($Result))$ID = $Result["ID"];
				else $ID = 0;
				//$ID = $Result["ID"];
			}
			$RID = $ID;
		  }
		  
		  
		  if($ID != 0)
		  {
			$organizationname = $Result["OrganizationName"];
			$name = $Result["OCRName"];
			$sirname = $Result["OCRSirname"];
			$ssn = $Result["OCRSSN"];
			$telephone = $Result["OCRTelephone"];
			$route = $Result["ORoute"];
			$description = $Result["ODescription"];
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


if(isset($_POST["request_uri"])) $request_uri = $_POST["request_uri"];
else if(isset($_SESSION["REQUEST_URI"]) && ($_SESSION["REQUEST_URI"] != $_SERVER["REQUEST_URI"])) $request_uri = $_SESSION["REQUEST_URI"];
else $request_uri = "";

?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder"  method="post">
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($EDIT == 1)echo "Düzenle ".RecordIDGeneratorDe("A", $RID); else echo "Yeni"; ?></strong></legend>
               
              <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr><td>Eklemek istediğiniz organizasyon bilgilerini tamamladıktan sonra 
              ekle tuşuna basın ve sonra aşamaları takip edin.</td></tr>
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Organizasyon Seçimi</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Bağlı bulunduğunuz firmaya ait organizasyon seçiniz.</td></tr>
                            <tr> 
                              <td>Organizasyon Adı</td>
                              <td> 
                                <?php 
								if(isset($_SESSION["ORGID"]))
								{
									$query = "select count(ORGID) from Transport_OrgOrganization where (`ORGID`=".$_SESSION["ORGID"]." AND `ORGID` != 0 AND `Lock` >= 0)";
									ConnectDb();
									$Result2 = FetchDb($query);
									if(isset($Result2['count(ORGID)']) )
									{
									//echo ' burası 1'; exit();
										if(!isset($organizationname))$organizationname = '0';
										$QueryS = "select * from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0 AND `Lock` >= '0')";
										ComboBoxList($QueryS, "organizationname", $organizationname, "OrganizationName", "OrganizationName");
									} 
								}	
								else
								{
									$query = '';
									echo "Sisteme kayitli hic organizasyonunuz yok. Oncelikle tanimla bollumunden organizasyon tanimi yapmalisiniz. [".$Result2['count(ORGID)']."] ";
									echo '<input name="organizationname" type="hidden" id="organizationname" value="0" />';

								};

	  							?>
                              </td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Güzergah Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr><td colspan="2">Organizasyona ait güzergah bilgilerini buraya yazınız. Güzergah metin alanını boş bırakıp, listede yer alan güzergahlardan seçim yapabilirsiniz.</td></tr>  
                            <tr> 
                              <td>Güzergah</td>
                              <td><input name="route" type="text" id="route" maxlength="40" value="<?php if(isset($route))echo $route; ?>" />
						  </td>
                            </tr>
                            <tr> 
                              <td>Hazır Güzergahlar</td>
                              <td>
							  <?php
							  		if(isset($route)) $route2 = $route;
									else $route2 = "";
									$QueryS = "select * from Transport_Organization where (ORGID='".$_SESSION["ORGID"]."') group by ORoute";
									ComboBoxList($QueryS, "route2", $route2, "ORoute", "ORoute");							  
							  ?>
							  </td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Organizasyon Güzergah Sorumlusu</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Bu organizasyondan sorumlu kişiye ait 
                          bilgileri buraya yazınız. </td></tr>
                            <tr>
                              <td>Adı</td>
                              <td><input name="name" type="text" id="name" maxlength="25"  value="<?php if(isset($name))echo $name; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Soyadı</td>
                              <td><input name="sirname" type="text" id="sirname" maxlength="25" value="<?php if(isset($sirname))echo $sirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>T.C. Kimlik</td>
                              <td><input name="ssn" type="text" id="ssn" maxlength="15" value="<?php if(isset($ssn))echo $ssn; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone" type="text" id="telephone" maxlength="13" value="<?php if(isset($telephone))echo $telephone; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Açıklayıcı Bilgiler</strong></legend> 
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr><td colspan="2">Organizasyon ve güzergaha ait açıklayıcı bilgileri buraya 
                          yazınız.</td></tr>
                            <tr> 
                              <td>Açıklama</td>
                              <td><textarea name="description" rows="8" id="description"><?php if(isset($description))echo $description; ?></textarea></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr align="center"> 
                        <td colspan="2"> <input name="record" type="hidden" id="record" value="<?php if(isset($record))echo $record; ?>" /> 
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