<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $template;
	if($_POST["ConstantID"] != 0)
	{
		$ProductModel = $_POST["ProductModel2"];
		$ProductModel = strip_tags($ProductModel,"");		
	}
	else
	{
		$ProductModel = $_POST["ProductModel"];
		$ProductModel = strip_tags($ProductModel,"");
	}
	$ProductName = $_POST["ProductName"];
	$ProductName = strip_tags($ProductName,"");
	$ProductModelYear = $_POST["ProductModelYear"];
	$ProductModelYear = strip_tags($ProductModelYear,"");
	$ProductFailures = $_POST["ProductFailures"];
	$ProductMTBF = $_POST["ProductMTBF"];
	$ProductSite = $_POST["ProductSite"];
	$ProductCost = (double)$_POST["ProductCost"];
	$ProductPFTA = (double)$_POST["ProductPFTA"];
	$ProductSite = strip_tags($ProductSite,"");
	$ProductInformation = $_POST["ProductInformation"];
	$ShareType = $_POST["ShareType"];
	$ConstantID = $_POST["ConstantID"];
	$QueryS = "select * from Mtbf_User where UID='".$_SESSION["USRID"]."'";
	$Result2 = FetchDb($QueryS);

	$QueryS = "select * from Mtbf_Constants where (UID='".$_SESSION["USRID"]."' AND Model='".$ProductModel."')";
	$Result3 = FetchDb($QueryS);
	
	$QueryS = "select count(*) from Mtbf_Constants where (UID='".$_SESSION["USRID"]."' AND Model='".$ProductModel."' AND ID!='".$ConstantID."')";
	$Result4 = FetchDb($QueryS);
	//print $QueryS;
	
	$CompanyName = $Result2["UCOMPANY"];
	$CompanySite = $Result2["UCOMPANYSITE"];
	
	if($ProductMTBF < 0 || $ProductMTBF == "")
	{
		if($ProductFailures > 0)
		{
			$ProductMTBF = (1000000/$ProductFailures);
		}
	}
	
	if($ProductMTBF > 0 && $ProductMTBF != "")
	{
		$ProductFailures = (1000000/$ProductMTBF);
	}
	
	if($ProductName == "")
	{
		$error = 1;
		$message = $_LANG['Notice']['69'];
	}
	else if($ProductModel == "")
	{
		$error = 2;
		$message = $_LANG['Notice']['70'];
	}
	else if($ProductMTBF <= 0)
	{
		$error = 3;
		$message = $_LANG['Notice']['71'];
	}
	else if($CompanyName == "")
	{
		$error = 4;
		$message = $_LANG['Notice']['72'];
	}
	else if($CompanySite == "")
	{
		$error = 5;
		$message = $_LANG['Notice']['73'];
	}
	else if($ProductInformation == "")
	{
		$error = 6;
		$message = $_LANG['Notice']['74'];
	}
	else if($Result3["Model"] == $ProductModel && $ConstantID == 0)
	{
		$error = 7;
		$message = "(".$ProductModel.") ".$_LANG['Notice']['75'];
	}
	else if($Result4["count(*)"] != 0 && $ConstantID != 0)
	{
		$error = 8;
		$message = $Result4["count(*)"].$ConstantID."(".$ProductModel.") ".$_LANG['Notice']['76'];
	}
	else
	{
		$error = 0;
		if($ConstantID == 0)$message = $_LANG['Notice']['77'];
		else if($ConstantID != 0)$message = $_LANG['Notice']['78'];
	}
	
	if(isset($_POST["CREATEPRODUCT"]))
	{
		if($error == 0)
		{
			$error2=0;
			if($ConstantID == 0)
			{
				$DateAdd = date("Y-m-d");
				$DateUpdate = date("Y-m-d");
				$QueryS = "insert into Mtbf_Constants (MSID, MSSID, UID, DateAdd, DateUpdate, Name, Model, ModelYear, CompanyName, CompanySite, ProductSite, ProductCost, MTBF, PFTA, SHARE, INFO)
				values ('".$WEB[$language][$page]["Root"]."', '".$WEB[$language][$page]["Node"]."', '".$_SESSION["USRID"]."', '".$DateAdd."', '".$DateUpdate."',
				'".$ProductName."', '".$ProductModel."', '".$ProductModelYear."', '".$CompanyName."', '".$CompanySite."', '".$ProductSite."', '".$ProductCost."', '".$ProductMTBF."', '".$ProductPFTA."', '".$ShareType."', '".$ProductInformation."')";
				$Result4 = QueryDb($QueryS);
				//print $QueryS;
			}
			else if($ConstantID != 0 && $ConstantID != "")
			{
				$DateUpdate = date("Y-m-d");
				$QueryS = "update Mtbf_Constants set DateUpdate='".$DateUpdate."', Name='".$ProductName."', ModelYear='".$ProductModelYear."', CompanyName='".$CompanyName."', CompanySite='".$CompanySite."',
				ProductSite='".$ProductSite."', ProductCost='".$ProductCost."', MTBF='".$ProductMTBF."', PFTA='".$ProductPFTA."', SHARE='".$ShareType."', INFO='".$ProductInformation."' where ID='".$ConstantID."'";
				$Result4 = QueryDb($QueryS);
				//print $QueryS;
			}
		}
		else $error2 = $error;
	}
?>	  
<form name="form1" id="form1" method="POST" >
      <table width="100%"><tr><td>
	  <fieldset>
              <legend><strong><img src="<?php print $template; ?>brick_add.gif" width="16" height="16" alt="<?php print $_LANG['Component']; ?>" title="<?php print $_LANG['Component']; ?>" align="absmiddle" /> 
              <span class="Yazi2"><?php print $_LANG['Component']; ?> 
              <?php
					if(isset($error) && isset($error2))
					{
						echo $ProductModel." : ".$ProductMTBF." ".$_LANG["Hours"];
					}			  
			  ?>
              </span></strong></legend>
              <table  width="100%" class="Yazi2">
                <tr valign="top"> 
                  <td colspan="2"><strong><?php print $_LANG["FamilyName"]; ?>:</strong><br /> 
                    <?php echo $ProductName; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td><strong><?php print $_LANG["PartNumberModelName"]; ?>:</strong><br /> 
                    <?php echo $ProductModel; ?>
                  </td>
                  <td><strong><?php print $_LANG["ModelYear"]; ?>:</strong><br /> 
                    <?php echo $ProductModelYear; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td><strong><?php print $_LANG['MTBF']; ?>:</strong><br /> 
                    <?php echo $ProductMTBF." Hours"; ?>
                  </td>
                  <td><strong><?php print $_LANG["FailuresRate"]; ?>:</strong><br /> 
                    <?php echo $ProductFailures." ".$_LANG["Failures"]." / 10<sup>6</sup> Hours"; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td colspan="2"><strong><?php print $_LANG["ProductPFTA"]; ?>:</strong><br /> 
                    <?php echo $ProductPFTA; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td colspan="2"><strong><?php print $_LANG["ProductCost"]; ?>:</strong><br /> 
                    <?php echo $ProductCost; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td colspan="2"><strong><?php print $_LANG["ComponentWebSite"]; ?>:</strong><br /> 
                    <?php echo $ProductSite; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td colspan="2"><strong><?php print $_LANG["Information"]; ?>:</strong><br /> 
                    <?php
					$Temp2 = strip_tags($ProductInformation,"");
					$Temp2 = substr($Temp2, 0, 1024);
					$Temp = str_replace("\n", "<br/>", $Temp2);
					
					echo $Temp; 
					// echo $ProductInformation; 
					?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td><strong><?php print $_LANG["CompanyName"]; ?>:</strong></td>
                  <td> 
                    <?php echo $CompanyName; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td><strong><?php print $_LANG["ComponentWebSite"]; ?>:</strong></td>
                  <td> 
                    <?php echo $CompanySite; ?>
                  </td>
                </tr>
                <tr valign="top"> 
                  <td><strong><?php print $_LANG["ShareTypes"]; ?>:</strong></td>
                  <td> 
                    <?php $_LANG["Section"][$_POST["SECTIONNO"]]; 
						if($ShareType == 0)echo $_LANG["AddMyConstant"]." ( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )";
						else if($ShareType == 1)echo $_LANG["AddOtherConstant"]." ( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )";
						else if($ShareType == 2)echo $_LANG["PublishInTheInternet"]." ( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )";
					?>
                  </td>
                </tr>
                <tr align="center"> 
                  <td colspan="2"> 
                    <?php
						if(isset($error) && !isset($error2))
						{
							if($error == 0)
							{
								print "<br/><br/>";
								echo '<input name="GoToBack" type="submit" value="'.$_LANG["GoToBack"].'" /> ';
								echo '<input name="Input2" type="submit" value="'.$_LANG["IAmAcceptingThisDeclaration"].'" />';
								print "<br/><br/>";
							}
							else
							{
								print "<br/><br/>";
								echo '<input name="GoToBack" type="submit" value="'.$_LANG["GoToBack"].'" />';
								print "<br/><br/>";
							}
						}
						if(isset($error2))
						{
							if($error2 >0)
							{
								print "<br/><br/>";
								echo '<input name="GoToBack" type="submit" value="'.$_LANG["GoToBack"].'" />';
								print "<br/><br/>";
							}
						}
					?>
                    <input type="hidden" name="ProductName" value="<?php echo $ProductName; ?>"> 
                    <input type="hidden" name="ProductModel" value="<?php echo $ProductModel; ?>"> 
					<input type="hidden" name="ProductModel2" value="<?php echo $ProductModel; ?>"> 
					<input type="hidden" name="ProductModelYear" value="<?php echo $ProductModelYear; ?>"> 
                    <input type="hidden" name="ProductFailures" value="<?php echo $ProductFailures; ?>"> 
                    <input type="hidden" name="ProductMTBF" value="<?php echo $ProductMTBF; ?>">
                    <input type="hidden" name="ProductPFTA" value="<?php echo $ProductPFTA; ?>">
                    <input type="hidden" name="ProductCost" value="<?php echo $ProductCost; ?>"> 
                    <input type="hidden" name="ProductSite" value="<?php echo $ProductSite; ?>"> 
                    <input type="hidden" name="ProductInformation" value="<?php echo $Temp2; ?>"> 
                    <input type="hidden" name="ShareType" value="<?php echo $_POST["ShareType"]; ?>"> 
                    <input type="hidden" name="SECTIONNO" value="<?php echo $_POST["SECTIONNO"]; ?>"> 
                    <input type="hidden" name="CREATEPRODUCT" value="CREATEPRODUCT"> 
                    <input type="hidden" name="PARTNO" value="<?php echo $_POST["PARTNO"]; ?>">	
                    <input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" > 
                    <input type="hidden" name="ConstantID" value="<?php echo $ConstantID; ?>"> 
                    <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" > 
                  </td>
                </tr>
                <?php 
				if(isset($error))
				{
					if($error==0)$style = "class='success1'";
					else $style = "class='attension1'";
					
					if(!isset($error2) && $error != 0)
					{
						echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
					else if(isset($error2))
					{
						if($error2 == 0)echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
						else echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
				}
				?>
              </table>
		</fieldset>
		</td></tr></table>
      </form>
