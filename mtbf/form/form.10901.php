<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{
	if(document.form1.allValue.value=="CSR" || document.form1.allValue.value=="CWR")
	{

		document.form1.piSRValue.disabled = false;
		document.form1.endis.value = "active";
	}
	else
	{
		document.form1.endis.value = "deactive";
		document.form1.piSRValue.disabled = true;

	}
}
</script>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 13;
		$_Part = 1;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['RatedTemperatureType']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <select name="ybType" >
          <option value="85C" <?php if($ybType == "85C")echo "selected"; ?> >85C</option>
          <option value="125C" <?php if($ybType == "125C")echo "selected"; ?> >125C</option>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TA']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="ybTAValue"  value="<?php print $ybTAValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TA']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiC']['Symbol3']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiC']['Desc3']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiC']['Symbol3'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='13' AND MSSID='1' AND Type='piC' order by Equ";
			ComboBoxList($QueryS, "piCValue", $piCValue, "Equ", "Name");
		?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiL']['Symbol1']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiL']['Desc1']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiL']['Symbol1'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <select name="piLType" >
          <option value="Resistive" <?php if($piLType == "Resistive")echo "selected"; ?> >Resistive</option>
          <option value="Inductive" <?php if($piLType == "Inductive")echo "selected"; ?> >Inductive</option>
          <option value="Lamp" <?php if($piLType == "Lamp")echo "selected"; ?> >Lamp</option>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['OperatingLoadCurrent']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piLOLCValue"  value="<?php print $piLOLCValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['OperatingLoadCurrent']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['RatedResistiveLoadCurrent']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piLRRLCValue"  value="<?php print $piLRRLCValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['RatedResistiveLoadCurrent']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='13' AND MSSID='1' AND Type='piQ' order by Equ";
			ComboBoxList($QueryS, "piQValue", $piQValue, "Equ", "Name");
		?>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaCYC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <input type="text" name="yCYCValue"  value="<?php print $yCYCValue; ?>" >
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiE']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiE']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiE']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
			piEListBox($piEValue);
		?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiF']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiF']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiF']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='13' AND MSSID='1' AND Type='piF' order by Name";
			ComboBoxList($QueryS, "piFValue", $piFValue, "Equ", "Name");
		?>
      </td>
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