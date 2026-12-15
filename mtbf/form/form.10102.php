<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.MType1.value == "MOS: EEPROM")
	{
		document.form1.yCYCA1Type.disabled=false;
		document.form1.yCYCA2Type.disabled=false;
		document.form1.yCYCB1Type.disabled=false;
		document.form1.yCYCB2Type.disabled=false;
		document.form1.yCYCpiECC.disabled=false;
		document.form1.yCYCA1Value.disabled=false;
	}
	else
	{
		document.form1.yCYCA1Type.disabled=true;
		document.form1.yCYCA2Type.disabled=true;
		document.form1.yCYCB1Type.disabled=true;
		document.form1.yCYCB2Type.disabled=true;
		document.form1.yCYCpiECC.disabled=true;
		document.form1.yCYCA1Value.disabled=true;
	}



}

</script>

<form onsubmit="control()" name="form1" id="form1" method="POST">
  <table border="0" align="center" cellpadding="1" cellspacing="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 5;
		$_Part = 2;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['C1']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['C1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['MemorySize'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="MSize"  value="<?php print $MSize; ?>"></td>
	  <td class="Yazi1"><?php echo $_LANG['Variable']['KiloBytes']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='2' AND Name='C1' group by SubType";
		ComboBoxList2($QueryS,"MType1",$MType1, "SubType", "SubType","onclick=\"ControlFunction()\"");
	  	?>
      </td>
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
      <td class="Yazi1"><input type="text" name="piTEa"  value="<?php print $piTEa; ?>"></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ea']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['TJ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTTC"  value="<?php print $piTTC; ?>"></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ThetaJ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTOJ"  value="<?php print $piTOJ; ?>"></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ThetaJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTPD"  value="<?php print $piTPD; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PD']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['C2']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['C2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['C2Type']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='9' AND Name='C2'";
		ComboBoxList($QueryS, "C2Type", $C2Type, "Equ", "Type");
	    ?>
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['C2Type']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PinNumber']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="C2Pins"  value="<?php print $C2Pins; ?>"></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PinNumber']['Desc']; ?></td>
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
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['LambdaCYC']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaCYC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ProgrammingCycles']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yCYCA1Value"  disabled value="<?php print $yCYCA1Value; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ProgrammingCycles']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['A1']['Symbol']." ".$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><input type="text" name="yCYCA1Type"  disabled value="<?php print $yCYCA1Type; ?>"></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['A2']['Symbol']." ".$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><input type="text" name="yCYCA2Type"  disabled value="<?php print $yCYCA2Type; ?>" ></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['B1']['Symbol']." ".$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><input type="text" name="yCYCB1Type"  disabled value="<?php print $yCYCB1Type; ?>" ></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['B2']['Symbol']." ".$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><input type="text" name="yCYCB2Type"  disabled value="<?php print $yCYCB2Type; ?>" ></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiECC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='2' AND Type='yCYC' AND SubType='piECC'";
		ComboBoxList2($QueryS, "yCYCpiECC", $yCYCpiECC, "Equ","Name", "disabled");
		?>
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiECC']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='10' AND Type='Quality Factors'";
		ComboBoxList($QueryS, "piQValue", $piQValue, "Equ","Name");
	   ?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiL']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiL']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Years']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><input type="text" name="YearValue"  value="<?php print $YearValue; ?>" ></td>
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
