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
		$_Part = 5;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['TNC']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TNC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Tree']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><?php SelectTreeBoxSelected("SystemTree", $SystemTree); ?></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Tree']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiF2']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiF2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CircuitType']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
	  <?php 
	 	 $QueryS = "select * from Mtbf_Ranges where MSID='5' AND MSSID='5' AND Unitary='PiFCircuitType'";
	 	 ComboBoxList($QueryS, "piFCircuitType", $piFCircuitType, "Name", "Name"); 
	  ?>
      </td>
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