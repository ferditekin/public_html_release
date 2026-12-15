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
		$_Section = 6;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['F']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="ybFValue"  value="<?php print $ybFValue; ?>" ></td>
		<td class="Yazi1"><?php echo $_LANG['Variable']['F']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['P']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="ybPValue"  value="<?php print $ybPValue; ?>" ></td>
		<td class="Yazi1"><?php echo $_LANG['Variable']['P']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Type']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <select name="piTType" >
          <option value="Gold" <?php if($piTType == "Gold")echo "selected"; ?> >Gold Metalization</option>
          <option value="Aliminum" <?php if($piTType == "Aliminum")echo "selected"; ?> >Aluminum Metalization</option>
        </select>
      </td>
      <td class="Yazi1">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['VS']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['VS']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['VCE']['Symbol1'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTVCE"  value="<?php print $piTVCE; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['VCE']['Desc1']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['VCES']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTVCES"  value="<?php print $piTVCES; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['VCES']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik2"><?php echo $_LANG['Variable']['TJ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['TJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['TC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTTC"  value="<?php print $piTTC; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['TC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ThetaJ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTOJ"  value="<?php print $piTOJ; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ThetaJ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piTPD"  value="<?php print $piTPD; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PD']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiA']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['DF']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="piADuty"  value="<?php print $piADuty; ?>" >
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['DF']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiM']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiM']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiM']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
			$QueryS = "select *  from Mtbf_Ranges Where MSID='6' AND MSSID='7' AND Type='piM' order by Value";
			ComboBoxList($QueryS, "piMValue", $piMValue, "Equ", "Name");
		?>
      </td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['PiM']['Desc1']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiQ']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiQ']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['PiQ']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="2" class="Yazi1">
        <?php
			piQListBox("6", "7", $piQValue);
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