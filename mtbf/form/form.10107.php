<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.C1Type2.value=="Digital")
	{
		document.form1.openinfo.value="Gates";
	}
	else if(document.form1.C1Type2.value=="Linear")
	{
		document.form1.openinfo.value="Transistors";
	}
	else if(document.form1.C1Type2.value=="PLA/PAL")
	{
		document.form1.openinfo.value="Gates";
	}
	else if(document.form1.C1Type2.value=="Microprocessor")
	{
		document.form1.openinfo.value="Bits";
	}
	else return true;
}

</script>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
       <?php
		$_Section = 5;
		$_Part = 7;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['NC']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['NC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['NC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="NCValue"  value="<?php print $NCValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['NC']['Desc2']; ?></td>
    </tr>
    <tr>
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['C11andC21']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['C11andC21']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['N1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="N1Value"  value="<?php print $N1Value; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['N1']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['C12andC22']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['C12andC22']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['N2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="N2Value"  value="<?php print $N2Value; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['N2']['Desc']; ?></td>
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
      <td class="Yazi1">
        <input type="text" name="C2Pins"  value="<?php print $C2Pins; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PinNumber']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiT1']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiT1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Devices']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
	  <?php 
	 	 $QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='1' AND Unitary='PiTDevices'";
	 	 ComboBoxList($QueryS, "piTDevices1", $piTDevices1, "Name", "Type"); 
	  ?>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ea']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="piTEa"  disabled value="0.8"></td>
	  <td class="Yazi1"><?php echo $_LANG['Variable']['Ea']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['TJ1']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TJ1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TC1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTTC"  value="<?php print $piTTC; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TC1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ThetaJ1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTOJ"  value="<?php print $piTOJ; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ThetaJ1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PD1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTPD"  value="<?php print $piTPD; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PD1']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiT2']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiT2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Devices']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
	  <?php 
	 	 $QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='1' AND Unitary='PiTDevices'";
	 	 ComboBoxList($QueryS, "piTDevices2", $piTDevices2, "Name", "Type"); 
	  ?>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ea']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTEa2"  disabled value="0.55">
      </td>
	  <td class="Yazi1"><?php echo $_LANG['Variable']['Ea']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['TJ2']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TJ2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TC2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTTC2"  value="<?php print $piTTC2; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TC2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ThetaJ2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTOJ2"  value="<?php print $piTOJ2; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ThetaJ1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PD2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTPD2"  value="<?php print $piTPD2; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PD2']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['PiW']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiW']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiW']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="textfield"  value="1" disabled>
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiW']['Desc2']; ?></td>
    </tr>
    <tr>
      <td class="AraBaslik2" colspan="3"><?php echo $_LANG['Variable']['D']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['D']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['AvgDeviceDataRate']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <input type="text" name="AvgValue"  value="<?php print $AvgValue; ?>" >
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['MfgMaxRatedDataRate']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <input type="text" name="MfgValue"  value="<?php print $MfgValue; ?>" >
      </td>
    </tr>
    <tr>
      <td class="AraBaslik2" colspan="3"><?php echo $_LANG['Variable']['R/W']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['R/W']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Number']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="RWValue"  value="<?php print $RWValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['R/W']['Desc']; ?></td>
    </tr>
    <tr>
      <td class="AraBaslik1" colspan="3"><?php echo $_LANG['Variable']['PiD']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiD']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['D']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1"><?php echo $_LANG['Variable']['D']['Desc']; ?></td>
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiL']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiL']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Years']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <input type="text" name="YearValue"  value="<?php print $YearValue; ?>" >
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