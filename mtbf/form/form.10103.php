<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
       <?php
		$_Section = 5;
		$_Part = 3;
		ConnectDb();

		print $WEB[$language][$page]["Title"];
		
		?>
        <input type="hidden" name="SECTION" value="<?php echo $WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?>">
        <input type="hidden" name="PART" value="<?php echo $WEB[$language][$page]["Title"]; ?>">
        <input type="hidden" name="SECTIONNO" value="<?php echo $WEB[$language][$page]["Root"]; ?>">
        <input type="hidden" name="PARTNO" value="<?php echo $WEB[$language][$page]["Node"] ?>">
      </th>
    </tr>
    <tr>
      <th colspan="3" align="center" class="Baslik2" bgcolor="#FF0000" valign="top"><?php echo $_LANG["Formula"][$_Section][$_Part]; ?></th>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaBD']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaBD']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PartTypes']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='3' AND Type='yBD'";
		ComboBoxList($QueryS,"PartType1", $PartType1, "Equ", "Name");
	  	?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaMFG']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaMFG']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="Degisken" align="right"><?php echo $_LANG['Variable']['ManufacturingProcess']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
	  	$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='3' AND Type='piMFG'";
		ComboBoxList($QueryS, "piMFGType", $piMFGType, "Equ", "Name");
	  ?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiCD']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiCD']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="Degisken"><?php echo $_LANG['Variable']['ChipArea']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="AValue"  value="<?php print $AValue; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ChipArea']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="Degisken"><?php echo $_LANG['Variable']['FeaturedSize']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="XSValue"  value="<?php print $XSValue; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['FeaturedSize']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Devices']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
	  <?php 
	 	 $QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='1' AND Unitary='PiTDevices'";
	 	 ComboBoxList($QueryS, "piTDevices", $piTDevices, "Name", "Type"); 
	  ?>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ea']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2"><input type="text" name="piTEa"  value="<?php print $piTEa; ?>" ></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['TJ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTTC"  value="<?php print $piTTC; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ThetaJ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTOJ"  value="<?php print $piTOJ; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ThetaJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTPD"  value="<?php print $piTPD; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PD']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaBP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaBP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PackagePinNumber']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="PinsValue"  value="<?php print $PinsValue; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PackagePinNumber']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiE']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiE']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiE']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
			piEListBox($piEValue);
		?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='10' AND Type='Quality Factors'";
		ComboBoxList($QueryS, "piQValue", $piQValue, "Equ","Name")
	   ?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiPT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiPT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PackageTypes']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
	  	$QueryS = "select SubType from Mtbf_Ranges where MSID='5' AND MSSID='3' AND Type='piPT' group by SubType";
		ComboBoxList($QueryS, "piPTType1", $piPTType1, "SubType", "SubType");

	  	$QueryS = "select Name from Mtbf_Ranges where MSID='5' AND MSSID='3' AND Type='piPT' group by Name";
		ComboBoxList($QueryS, "piPTType2", $piPTType2, "Name", "Name");
	  ?>
      </td>
    </tr>
    <tr>
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['LambdaEOS']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaEOS']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['VTH']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="VTHValue"  value="<?php print $VTHValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['VTH']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" colspan="3" class="Baslik2">&nbsp;</td>
    </tr>
    <tr>
      <td align="center" class="Baslik1" colspan="3">
        <input type="submit" name="Submit" value="<?php if($CEDIT > 0)echo $_LANG['UpdateButton']; else echo $_LANG['CalculateButton']; ?>" >
        <input type="hidden" name="CEDIT" value="<?php if($CEDIT > 0)echo $CEDIT; else echo "0"; ?>" >
        <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" >
		<input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" >
        <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" >
      </td>
    </tr>
  </table>
</form>