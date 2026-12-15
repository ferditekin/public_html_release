<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.C1Type1.value=="MMIC")
	{
		document.form1.C1Type2.disabled=false;
	}
	else if(document.form1.C1Type1.value=="Digital")
	{
		document.form1.C1Type2.disabled=true;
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
		$_Part = 4;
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
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ElementNumber']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="C1Value"  value="<?php print $C1Value; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Complexity']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiA']['Symbol']." ".$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
		//MMIC or Digital
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='4' AND Name='C1' group by Type";
		ComboBoxList2($QueryS,"C1Type1", $C1Type1, "Type", "Type", "onclick='return ControlFunction()'");

		//digital linaer, PAL....
		$QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='4' AND Type='MMIC' AND SubType='pi_A'";
		ComboBoxList2($QueryS,"C1Type2", $C1Type2, "Equ", "Name", "disabled");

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
      <td class="Yazi1"><input type="text" name="piTEa"  value="<?php print $piTEa; ?>" ></td>
	  <td class="Yazi1"><?php echo $_LANG['Variable']['Ea']['Desc']; ?></td>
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
      <td class="Yazi1"><input type="text" name="C2Pins"  value="<?php print $C2Pins; ?>" ></td>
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