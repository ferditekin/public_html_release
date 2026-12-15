<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(	document.form1.ypValue.value=="Microwave Firrite: Isolators & Circulators (<= 100W)" ||
		document.form1.ypValue.value=="Microwave Ferrite: Isolators & Circulators (> 100W)" ||
		document.form1.ypValue.value=="Microwave Ferrite: Shifter (Latching)" ||
		document.form1.ypValue.value=="Dummy Loads: 100W to <= 1000W" ||
		document.form1.ypValue.value=="Dummy Loads: < 100W" ||
		document.form1.ypValue.value=="Dummy Loads: > 1000W" ||
		document.form1.ypValue.value=="Dummy Loads: Terminations")
	{
		document.form1.piEValue.disabled=false;
	}
	else if(document.form1.ypValue.value=="Microwave Elements: Attenuators")
	{

	}
	else document.form1.piEValue.disabled=true;

	if(document.form1.ypValue.value=="Microwave Elements: Attenuators")
	{

		document.form1.piPPValue.value="";
		document.form1.piSAPDValue.value="";
		document.form1.piSRPValue.value="";

		document.form1.piQValue.disabled=false;
		document.form1.piPPValue.disabled=false;
		document.form1.piSAPDValue.disabled=false;
		document.form1.piSRPValue.disabled=false;

	}
	else
	{
		document.form1.piPPValue.value="disable";
		document.form1.piSAPDValue.value="disable";
		document.form1.piSRPValue.value="disable";

		document.form1.piQValue.disabled=true;
		document.form1.piPPValue.disabled=true;
		document.form1.piSAPDValue.disabled=true;
		document.form1.piSRPValue.disabled=true;
	}

}

</script>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="2" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 23;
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
      <th colspan="2" align="center" class="Baslik2" bgcolor="#FF0000" valign="top"><?php echo $_LANG["Formula"][$_Section][$_Part]; ?></th>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaB']['Symbol'].$_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
	   	$QueryS = "select * from Mtbf_Ranges Where MSID='23' AND MSSID='1' AND Type='yp' order by Name";
		ComboBoxList2($QueryS, "ypValue", $ypValue, "Name", "Name", "onclick='ControlFunction()'");
	   ?>
      </td>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['PiE']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiE']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiE']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
			piEListBox2($piEValue);
		?>
      </td>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
	   	$QueryS = "select * from Mtbf_Ranges Where MSID='9' AND MSSID='1' AND Type='piQ' order by Name";
		ComboBoxList2($QueryS, "piQValue", $piQValue, "Equ", "Name", "disabled");
	   ?>
      </td>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiP']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piPPValue"  disabled value="<?php print $piPPValue; ?>" >
      </td>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ActualPower']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piSAPDValue"  disabled value="<?php print $piSAPDValue; ?>" >
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['RatedPower']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piSRPValue"  disabled value="<?php print $piSRPValue; ?>" >
      </td>
    </tr>
    <tr>
      <td align="right" colspan="2" class="Baslik2">&nbsp;</td>
    </tr>
    <tr>
      <td align="center" class="Baslik1" colspan="2">
        <input type="submit" name="Submit" value="<?php if($CEDIT > 0)echo $_LANG['UpdateButton']; else echo $_LANG['CalculateButton']; ?>" >
        <input type="hidden" name="CEDIT" value="<?php if($CEDIT > 0)echo $CEDIT; else echo "0"; ?>" >
        <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" >
		<input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" >
        <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" >
      </td>
    </tr>
  </table>
</form>