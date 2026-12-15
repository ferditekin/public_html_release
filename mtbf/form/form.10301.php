<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.ybValue.value=="-1" || document.form1.ybValue.value=="-2")
	{
		document.form1.ybPValue.value = "";
		document.form1.ybFValue.value = "";
		document.form1.ybPValue.disabled = false;
		document.form1.ybFValue.disabled = false;
	}
	else
	{
		document.form1.ybPValue.value = "";
		document.form1.ybFValue.value = "";
		document.form1.ybPValue.disabled = true;
		document.form1.ybFValue.disabled = true;
	}
}

</script>

<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 7;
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
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1" colspan="2">
        <?php
	   	$QueryS = "select * from Mtbf_Ranges Where MSID='7' AND MSSID='1' AND Type='yb' order by Type";
		ComboBoxList2($QueryS, "ybValue", $ybValue, "Equ", "Name","onclick='ControlFunction()'");
	   ?>
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['P']['Symbol1'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="ybPValue"  disabled value="<?php print $ybPValue; ?>" ></td>
	  <td class="Yazi1"><?php echo $_LANG['Variable']['P']['Desc1']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['F']['Symbol1'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="ybFValue"  disabled value="<?php print $ybFValue; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['F']['Desc1']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['PiL']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['PiL']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Years']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <input type="text" name="YearValue"  value="<?php print $YearValue; ?>" ></td>
      <td class="Yazi1"> <?php echo $_LANG['Variable']['Years']['Desc']; ?></td>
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