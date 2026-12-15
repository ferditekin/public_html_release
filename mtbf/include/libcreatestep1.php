<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");
?>
<?php
	if(isset($_GET["SP"]))
	{
		if(isset($_GET["PM"]))
		{
			$_POST["ProductModel"] = $_GET["PM"];
		}
		if(isset($_GET["MTBF"]))
		{
			$_POST["ProductMTBF"] = $_GET["MTBF"];
		}
		if(isset($_GET["PFTA"]))
		{
			$_POST["ProductPFTA"] = $_GET["PFTA"];
		}

		$_POST["ProductName"] = $WEB[$language][$WEB[$language][$URLPE["PageId"]]["Root"]]["Title"];
		$_POST["ShareType"] = 2;
		$_POST["ProductModelYear"] = date("d.m.Y");
		$_POST["ProductPFTA"] = str_replace("*","+",$_GET["PFTA"]);
		$_POST["ProductCost"] = $_GET["COST"];
	}

?>
<script language="JavaScript">
function ControlFunction1()
{
	if(document.form1.chk1.checkbox==true)
		document.form1.chk2.checkbox=true;
	else if(document.form1.chk1.checkbox==false)
		document.form1.chk2.checkbox=true;
}

</script>
<form name="form1" id="form1"  method="POST">
        <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
          <tr> 
            <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top"> 
              <?php
		ConnectDb();
		$QueryS = "select * from Mtbf_User where UID='".$_SESSION["USRID"]."'";
		$Result2 = FetchDb($QueryS);
		
		if(isset($_POST["ConstantID"]))
		{
			$ID = $_POST["ConstantID"];
		}
		else
		{
			$ID = 0;
		}
		
		print $WEB[$language][$page]["Title"];
		
		?>
		<input type="hidden" name="ConstantID" value="<?php echo $ID; ?>"> 
        <input type="hidden" name="SECTION" value="<?php echo $WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?>">
        <input type="hidden" name="PART" value="<?php echo $WEB[$language][$page]["Title"]; ?>">
        <input type="hidden" name="SECTIONNO" value="<?php echo $WEB[$language][$page]["Root"]; ?>">
        <input type="hidden" name="PARTNO" value="<?php echo $WEB[$language][$page]["Node"] ?>">
          </tr>
          <tr> 
            <th colspan="3" align="center" class="Baslik2" bgcolor="#FF0000" valign="top">&lambda;<sub>p</sub> 
              = N &lambda;<sub>C</sub> ( <?php echo $Result2["UCOMPANY"]." - ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?> )</th>
          </tr>
          <tr> 
            <td colspan="3" class="AraBaslik1">N &rarr; &nbsp;<?php print $_LANG["ComponentName2"]; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["FamilyName"]; ?> = </td>
            <td class="Yazi1"> <input name="ProductName" type="text"  value="<?php if(isset($_POST["ProductName"]))echo $_POST["ProductName"]; ?>"> 
            </td>
            <td class="Yazi1"><?php print $_LANG['Notice']['58']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["PartNumberModelName"]; ?>=</td>
            <td class="Yazi1"> <input name="ProductModel" type="text"  value="<?php if(isset($_POST["ProductModel"]))echo $_POST["ProductModel"]; ?>"> 
            </td>
            <td class="Yazi1"><?php print $_LANG['Notice']['59']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["ModelYear"]; ?> =</td>
            <td class="Yazi1"> <input name="ProductModelYear" type="text"  value="<?php if(isset($_POST["ProductModelYear"]))echo $_POST["ProductModelYear"]; ?>"> 
            </td>
            <td class="Yazi1"><?php print $_LANG['Notice']['60']; ?></td>
          </tr>
          <tr> 
            <td colspan="3" class="AraBaslik1">&lambda;<sub>C</sub> &rarr; &nbsp;<?php print $_LANG["ConstantMTBFFailuresRate"]; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["ConstantMTBF"]; ?> = </td>
            <td colspan="2" class="Yazi1">
                <input name="ProductMTBF" type="text"  value="<?php if(isset($_POST["ProductMTBF"]))echo $_POST["ProductMTBF"]; ?>">
              Hours</td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["FailuresRate"]; ?> = </td>
            <td colspan="2" class="Yazi1"> <input name="ProductFailures" type="text"  value="<?php if(isset($_POST["ProductFailures"]))echo $_POST["ProductFailures"]; ?>">
              <?php print $_LANG["Failures"]; ?> / 10<sup>6</sup> <?php print $_LANG["Hours"]; ?> (<?php print $_LANG['Notice']['61']; ?>)</td>
          </tr>
          <tr> 
            <td colspan="3" class="AraBaslik1"><?php print $_LANG["Information"]; ?> &rarr; &nbsp; <?php print $_LANG["ComponentInformation"]; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["CompanyName"]; ?> = </td>
            <td class="Yazi1"><?php echo $Result2["UCOMPANY"]; ?>&nbsp;</td>
            <td class="Yazi1"> <?php print $_LANG['Notice']['62']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["CompanyWebSite"]; ?> = </td>
            <td class="Yazi1"><?php echo $Result2["UCOMPANYSITE"]; ?>&nbsp; 
            </td>
            <td class="Yazi1"> <?php print $_LANG['Notice']['63']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["ProductPFTA"]; ?> = </td>
            <td class="Yazi1"> <input name="ProductPFTA" type="text"  value="<?php if(isset($_POST["ProductPFTA"]))echo $_POST["ProductPFTA"]; ?>"> 
            </td>
            <td class="Yazi1"> <?php print $_LANG['Notice']['98']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["ProductCost"]; ?> = </td>
            <td class="Yazi1"> <input name="ProductCost" type="text"  value="<?php if(isset($_POST["ProductCost"]))echo $_POST["ProductCost"]; ?>"> 
            </td>
            <td class="Yazi1"> <?php print $_LANG['Notice']['83']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["ComponentWebSite"]; ?> = 
            </td>
            <td class="Yazi1"> <input type="text" name="ProductSite"  value="<?php if(isset($_POST["ProductSite"]))echo $_POST["ProductSite"]; ?>"> 
            </td>
            <td class="Yazi1"><?php print $_LANG['Notice']['64']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken">* <?php print $_LANG["ComponentInformation"]; ?>
              = </td>
            <td class="Yazi1"> <textarea name="ProductInformation" cols="35" rows="5" ><?php if(isset($_POST["ProductInformation"]))echo $_POST["ProductInformation"]; ?></textarea> 
            </td>
            <td class="Yazi1"><?php print $_LANG['Notice']['65']; ?></td>
          </tr>
          <tr> 
            <td colspan="3" class="AraBaslik1"><?php print $_LANG["Share"]; ?> &rarr; &nbsp;<?php print $_LANG["ShareTypes"]; ?> </td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["MyConstant"]; ?> = </td>
            <td class="Yazi1"><input name="ShareType" type="radio" value="0" <?php if(isset($_POST["ShareType"])){ if($_POST["ShareType"]==0)echo 'checked="checked"'; }else echo 'checked="checked"';  ?> />
              <?php print $_LANG["AddMyConstant"]; ?> <?php echo "( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )"; ?></td>
            <td class="Yazi1"><?php print $_LANG['Notice']['66']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["OtherConstant"]; ?> = </td>
            <td class="Yazi1"><input type="radio" name="ShareType" value="1" <?php if(isset($_POST["ShareType"])){ if($_POST["ShareType"]==1)echo 'checked="checked"'; } ?> />
              <?php print $_LANG["AddOtherConstant"]; ?> <?php echo "( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )"; ?></td>
            <td class="Yazi1"><?php print $_LANG['Notice']['67']; ?></td>
          </tr>
          <tr> 
            <td align="right" class="Degisken"><?php print $_LANG["AllInternet"]; ?> = </td>
            <td class="Yazi1"><input type="radio" name="ShareType" value="2" <?php if(isset($_POST["ShareType"])){ if($_POST["ShareType"]==2)echo 'checked="checked"'; } ?> />
              <?php print $_LANG["PublishInTheInternet"]; ?> <?php echo "( ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]." )"; ?></td>
            <td class="Yazi1"><?php print $_LANG['Notice']['68']; ?> </td>
          </tr>
          <tr> 
            <td align="right" colspan="3" class="Baslik2"><a name="Result"/>&nbsp;</td>
          </tr>
          <tr> 
            <td align="center" class="Baslik1" colspan="3">
			  <?php
			  	if($ID == 0)echo '<input type="submit" name="CREATE" value="'.$_LANG['CreateButton'].'" >';
			  	else echo '<input type="submit" name="CREATE" value="'.$_LANG['UpdateButton'].'" >';
			  ?> 
              <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" > 
              <input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" > 
              <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" > 
			  <input type="hidden" name="ProductModel2" value="<?php echo $_POST["ProductModel"]; ?>" > 
            </td>
          </tr>
        </table>
</form>
