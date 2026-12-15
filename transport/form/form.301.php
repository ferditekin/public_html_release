<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
		$ID = 0;
		$EDIT = 0;
		if(isset($_POST["recordid"]))
		{
			if($_POST["recordid"] != 0)$EDIT = 1;
		}

		  if(isset($_GET["EDIT"]) && isset($_GET["ID"]))
		  {
		    $EDIT = 1;
		    if($_SESSION["ORGID"] == $_SESSION["USRID"])
			{
				$str = "select * from Transport_OrgOrganization where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
			{
				$str = "select * from Transport_OrgOrganization where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
		  }
		  
		  if($ID != 0)
		  {	  
			$organizationname = $Result["OrganizationName"];
			$ssn2 = $Result["OSSN"];
			$ssn3 = $Result["OSSN2"];
			$taxsno = $Result["OTaxsNo"];
			$address = $Result["OAddress"];
			$zipcode = $Result["OZipcode"];
			$state = $Result["OState"];
			$province = $Result["OProvince"];
			$city = $Result["OCity"];
			$telephone2 = $Result["OTelephone"];
			$name = $Result["ORName"];
			$sirname = $Result["ORSirname"];
			$ssn = $Result["ORSSN"];
			$ssn2 = $Result["OSSN2"];
			$taxsno = $Result["OTaxsNo"];
			$telephone = $Result["ORTelephone"];
			$description = $Result["ODescription"];
			$record = "Edit";
			$recordid = $Result["ID"];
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

?>
<?php
if($_SESSION["ORGID"] != 0)
{
		$EDIT = 0;
		if(isset($_POST["recordid"]))
		{
			if($_POST["recordid"] != 0)$EDIT = 1;
		}
		else if(isset($_GET["EDIT"]) && isset($_GET["ID"]))
		{
			$EDIT = 1;
		}

if(isset($_POST["request_uri"]))$request_uri = $_POST["request_uri"];
else if(isset($_SESSION["REQUEST_URI"]) && ($_SESSION["REQUEST_URI"] != $_SERVER["REQUEST_URI"]))$request_uri = $_SESSION["REQUEST_URI"];
else $request_uri = "";
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post">
              <fieldset>
               <legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; "; if($EDIT == 1)echo "Düzenle"; else echo "Yeni"; ?></strong></legend>
               
              <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td>Tanımlamak istediğiniz organizasyon bilgilerini belirledikten sonra devam tuşuna basınız.</td>
              </tr>
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                      <tr> 
                        <td><fieldset>
                          <legend><strong>Organizasyon Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td colspan="2">Eklemek istediğiniz Firma/Kurum/Şahıs organizasyon bilgilerini yazınız.</td>
                            </tr>
                            <tr> 
                              <td>Adı</td>
                              <td><input name="organizationname" type="text"  id="organizationname" maxlength="42" value="<?php if(isset($organizationname))echo $organizationname; ?>" maxlength="30" /> 
                              </td>
                            </tr>
                            <tr> 
                              <td>Vergi Dairesi ve No</td>
                              <td><input name="taxsno" type="text" id="taxsno" maxlength="70" value="<?php if(isset($taxsno))echo $taxsno; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Sosyal Güvenlik Numarası</td>
                              <td><input name="ssn3" type="text" id="ssn3" maxlength="15" value="<?php if(isset($ssn3))echo $ssn3; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>T.C. Kimlik</td>
                              <td><input name="ssn2" type="text" id="ssn2" maxlength="15" value="<?php if(isset($ssn2))echo $ssn2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Adres</td>
                              <td><input name="address" type="text" id="address" maxlength="42" value="<?php if(isset($address))echo $address; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Posta Kodu</td>
                              <td><input name="zipcode" type="text" id="zipcode" maxlength="6" value="<?php if(isset($zipcode))echo $zipcode; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Semt</td>
                              <td><input name="province" type="text" id="province" maxlength="17" value="<?php if(isset($province))echo $province; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İlçe</td>
                              <td><input name="state" type="text" id="state" maxlength="17"  value="<?php if(isset($state))echo $state; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>İl</td>
                              <td> 
                                <?php 
							  	 if(!isset($city))$city = 'ANKARA';
								 $QueryS = "select * from Transport_Values where Label='CITY'";
								 ComboBoxList($QueryS, "city", $city, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone2" type="text" id="telephone2" maxlength="13" value="<?php if(isset($telephone2))echo $telephone2; ?>" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>İrtibata Geçilecek Kişi</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td colspan="2">Bu organizasyonda öncelikli olarak irtibata geçilecek kişinin bilgilerini buraya yazınız.</td>
                            </tr>
                            <tr> 
                              <td>Adı</td>
                              <td><input name="name" type="text" id="name" maxlength="25" value="<?php if(isset($name))echo $name; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Soyadı</td>
                              <td><input name="sirname" type="text" id="sirname" maxlength="25" value="<?php if(isset($sirname))echo $sirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>TC Kimlik</td>
                              <td><input name="ssn" type="text" id="ssn"  value="<?php if(isset($ssn))echo $ssn; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone" type="text" id="telephone" maxlength="15" value="<?php if(isset($telephone))echo $telephone; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Açıklama</td>
                              <td><textarea name="description" rows="6" id="description" ><?php if(isset($description))echo $description; ?></textarea></td>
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
<?php
};
?>