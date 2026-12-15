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
		$_Section = 8;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaMEDIA']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaMEDIA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['I']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="yMEDIAIValue"  value="<?php print $yMEDIAIValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['I']['Desc1']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiO']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiO']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['%']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piOValue"  value="<?php print $piOValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['%']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['%']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piBValue"  value="<?php print $piBValue; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['%']['Desc1']; ?></td>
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
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiOS']['Desc1']; ?></td>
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