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
		document.form1.endis.value = "enable";
	}
	else
	{
		document.form1.endis.value = "disable";
		document.form1.piSRValue.disabled = true;

	}
}
</script>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 10;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaMEDIA']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaMEDIA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ResistorStyles']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='10' AND MSSID='1' AND SubType='Capacitor Style' group by Name ";
			ComboBoxList2($QueryS, "allValue", $allValue, "Name", "Name", "onclick='ControlFunction()'");
		?>
      </td>
      <td class="Yazi1">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CapacitorAmbientTemperature']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTTValue"  value="<?php print $piTTValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CapacitorAmbientTemperature']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiC']['Symbol2']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiC']['Desc2']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['C']['Symbol2'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piCCValue"  value="<?php print $piCCValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['C']['Desc2']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiV']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiV']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['OperatingVoltage']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piVOVValue"  value="<?php print $piVOVValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['OperatingVoltage']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['RatedVoltage']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piVRVValue"  value="<?php print $piVRVValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['RatedVoltage']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiSR']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiSR']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CircuitResistance']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='10' AND MSSID='1' AND Type='piSR2' order by Equ";
			ComboBoxList2($QueryS, "piSRValue", $piSRValue, "Equ", "Name", "disabled");
		?>
        <input type="text" name="endis" id="endis" class="FlatButton" value="deactive" disabled></td>
        <td class="Yazi1"><?php echo $_LANG['Variable']['CircuitResistance']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
			$QueryS = "select * from Mtbf_Ranges Where MSID='10' AND MSSID='1' AND Type='piQ' order by Name";
			ComboBoxList($QueryS, "piQValue", $piQValue, "Equ", "Name");
		?>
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