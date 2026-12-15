<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.yPUMPType.value=="Xenon")
	{
		document.form1.yPUMPP.value = "disable";
		document.form1.yPUMPEj.value = "";
		document.form1.yPUMPd.value = "";
		document.form1.yPUMPEj.disabled = false;
		document.form1.yPUMPP.disabled = true;
		document.form1.yPUMPd.disabled = false;
		document.form1.yPUMPL.disabled = false;
		document.form1.yPUMPpiCOOL.disabled = false;
	}
	else if(document.form1.yPUMPType.value=="Krypton")
	{
		document.form1.yPUMPP.value = "";
		document.form1.yPUMPEj.value = "disable";
		document.form1.yPUMPd.value = "disable";
		document.form1.yPUMPEj.disabled = true;
		document.form1.yPUMPP.disabled = false;
		document.form1.yPUMPd.disabled = true;
		document.form1.yPUMPL.disabled = false;
		document.form1.yPUMPpiCOOL.disabled = false;
	}
}
</script>

<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 8;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaMEDIA']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaMEDIA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PPS']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yMEDIAPPSValue"  value="<?php print $yMEDIAPPSValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PPS']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['F']['Symbol3'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yMEDIAFValue"  value="<?php print $yMEDIAFValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['F']['Desc3']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaPUMP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaPUMP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Types']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <select name="yPUMPType"  onclick="ControlFunction()">
          <option value="Xenon" <?php if($yPUMPType == "Xenon")echo "selected"; ?> >Xenon</option>
          <option value="Krypton" <?php if($yPUMPType == "Krypton")echo "selected"; ?> >Krypton</option>
        </select>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ej']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPEj"  value="<?php print $yPUMPEj; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ej']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['P']['Symbol4'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPP"  disabled value="<?php print $yPUMPP; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['P']['Desc4']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['d']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPd"  value="<?php print $yPUMPd; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['d']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['L']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPL"  value="<?php print $yPUMPL; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['L']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['t']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPt"  value="<?php print $yPUMPt; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['t']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiCOOL']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yPUMPpiCOOL"  value="<?php print $yPUMPpiCOOL; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiCOOL']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiC']['Symbol1']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiC']['Desc1']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiC']['Symbol1'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
	   	$QueryS = "select * from Mtbf_Ranges Where MSID='8' AND MSSID='4' AND Type='piC' order by Value";
		ComboBoxList($QueryS, "piCValue", $piCValue, "Equ", "Name");
	   ?>
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiOS']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiOS']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiOS']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
	   	$QueryS = "select * from Mtbf_Ranges Where MSID='8' AND MSSID='2' AND Type='piOS' order by Name";
		ComboBoxList($QueryS, "piOSValue", $piOSValue, "Equ", "Name");
	   ?>
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiOS']['Desc']; ?></td>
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