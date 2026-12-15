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
				$str = "select * from Transport_OrgVehicle where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
			else
			{
				$str = "select * from Transport_OrgVehicle where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				ConnectDb();
				$Result = FetchDb($str);
				$ID = $Result["ID"];
			}
		  }
		  
		  
		  if($ID != 0)
		  {	  
			$numberplate = $Result["VNumberPlate"];
			$licenseno = $Result["VLicenseNo"];
			$mark = $Result["VMark"];
			$model = $Result["VModel"];
			$modelyear = $Result["VModelYear"];
			$checklicense = $Result["VTrafficLicense"];
			$type = $Result["VType"];
			$number = $Result["VNumber"];
			$capacity1 = $Result["VCapacity1"];
			$capacity2 = $Result["VCapacity2"];
			$dependent = $Result["VDependent"];
			$name = $Result["VRName"];
			$sirname = $Result["VRSirname"];
			$ssn = $Result["VRSSN"];
			$ssn2 = $Result["VRSSN2"];
			$taxsno = $Result["VRTaxsNo"];
			$telephone = $Result["VRTelephone"];
			$description = $Result["VDescription"];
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
          	    <td>Tanımlamak istediğiniz araç bilgilerini belirledikten sonra devam tuşuna basınız.</td>
        	  </tr>              
              <tr> 
                <td>
                  <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                      <tr> 
                        <td valign="top"><fieldset>
                          <legend><strong>Araç Bilgileri</strong></legend>
                           
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td colspan="2">Araç bilgi ve özelliklerini yazınız.</td>
                            </tr>
                            <tr> 
                              <td>Plaka No</td>
                              <td><input name="numberplate" type="text" maxlength="13" id="numberplate" value="<?php if(isset($numberplate))echo $numberplate; ?>" maxlength="10" /> 
                              </td>
                            </tr>
                            <tr> 
                              <td>Ruhsat No</td>
                              <td><input name="licenseno" type="text" id="licenseno" maxlength="20" value="<?php if(isset($licenseno))echo $licenseno; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Markası</td>
                              <td><input name="mark" type="text" id="mark" maxlength="25" value="<?php if(isset($mark))echo $mark; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Modeli</td>
                              <td><input name="model" type="text" id="model" maxlength="25" value="<?php if(isset($model))echo $model; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Model Yılı</td>
                              <td><input name="modelyear" type="text" id="modelyear" maxlength="10" value="<?php if(isset($modelyear))echo $modelyear; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Türü</td>
                              <td> 
                                <?php 
							  	 if(!isset($type))$type = '0';
								 $QueryS = "select * from Transport_Values where Label='VEHICLE' order by Name";
								 ComboBoxList($QueryS, "type", $type, "Value", "Name"); 
							  ?>
                              </td>
                            </tr>
                            <tr> 
                              <td>Araç No</td>
                              <td><input name="number" type="text" id="number" maxlength="20" value="<?php if(isset($number))echo $number; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Kapasite</td>
                              <td><input name="capacity1" type="text" id="capacity1" size="2" maxlength="4"  value="<?php if(isset($capacity1))echo $capacity1; ?>" />
                                + 
                                <input name="capacity2" type="text" id="capacity2" size="2" maxlength="4"  value="<?php if(isset($capacity2))echo $capacity2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Bağlı Olduğu Yer</td>
                              <td> 
                                <?php 
							  	 if(!isset($dependent))$dependent = '0';
								 $QueryS = "select * from Transport_Values where Label='VEHICLEDEPENDENT' order by Name";
								 ComboBoxList($QueryS, "dependent", $dependent, "Value", "Name"); 
							  ?>
                            </tr>
                            <tr> 
                              <td>Aracın Taşımacılık Yapma Ruhsatı</td>
							  <?php
							  $default = "";
							  if(isset($checklicense))
							  {
							  	if($checklicense=="1")
							  	{
									$default = "checked";
								}
								else
								{
									$default = "";
								}
							  }
							  ?>
                              <td><input name="checklicense" type="checkbox" id="checklicense" <?php echo $default; ?>  value="1" /></td>
                            </tr>
                          </table>
                          </fieldset></td>
                        <td><fieldset>
                          <legend><strong>Araç Sahibinin Bilgileri</strong></legend>
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td colspan="2">Araç ruhsatının kim üzerine kayıtlı olduğunu buraya 
                          yazınız. Araç firma üzerine kayıtlı ise firma adı bölümünü 
                          doldurmanız yeterlidir.</td>
                            </tr>
                            <tr> 
                              <td>Adı/Firma Adı</td>
                              <td><input name="name" type="text" id="name" maxlength="42" value="<?php if(isset($name))echo $name; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Hazır Adı/Firma Adı</td>
                              <td>
							  <?php
							  		if(isset($name)) $name2 = $name;
									else $name2 = "";
									$QueryS = "select VRName from Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."') group by VRName";
									ComboBoxList($QueryS, "name2", $name2, "VRName", "VRName");							  
							  ?>
							  </td>
                            </tr>
                            <tr> 
                              <td>Soyadı</td>
                              <td><input name="sirname" type="text" id="sirname" maxlength="25" value="<?php if(isset($sirname))echo $sirname; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Vergi Dairesi ve No</td>
                              <td><input name="taxsno" type="text" id="taxsno" maxlength="70" value="<?php if(isset($taxsno))echo $taxsno; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Sosyal Güvenlik Numarası</td>
                              <td><input name="ssn2" type="text" id="ssn2" maxlength="15" value="<?php if(isset($ssn2))echo $ssn2; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>T.C. Kimlik</td>
                              <td><input name="ssn" type="text" id="ssn" maxlength="15" value="<?php if(isset($ssn))echo $ssn; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Telefon</td>
                              <td><input name="telephone" type="text" id="telephone" maxlength="13" value="<?php if(isset($telephone))echo $telephone; ?>" /></td>
                            </tr>
                            <tr> 
                              <td>Açıklama</td>
                              <td><textarea name="description" rows="9" id="description" ><?php if(isset($description))echo $description; ?></textarea></td>
                            </tr>
                          </table>
                          </fieldset></td>
                      </tr>
                      <tr align="center"> 
                        <td colspan="2"><br/> <input name="record" type="hidden" id="record" value="<?php if(isset($record))echo $record; ?>" /> 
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