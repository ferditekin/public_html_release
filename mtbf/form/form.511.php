<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>

<script language="JavaScript">
function ControlFunction()
{
	;
}
</script>
<form onsubmit="ControlFunction();" name="form1" id="form1" method="POST">
  <table border="0" align="center" width="100%" cellpadding="1" cellspacing="1">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 13;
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
      <th colspan="3" align="center" class="Baslik2" bgcolor="#FF0000" valign="top"><?php echo $_LANG["FormulaMechanic"][$_Section][$_Part]; ?></th>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaC']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSH_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="ySH"  value="<?php echo $ySH; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaSH_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaBE_4']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yBE"  value="<?php echo $yBE; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaBE_4']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaCA_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yCA"  value="<?php echo $yCA; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaCA_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaVA_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yVA"  value="<?php echo $yVA; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaVA_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSE_5']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="ySE"  value="<?php echo $ySE; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaSE_5']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaDC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yDC"  value="<?php echo $yDC; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaDC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" colspan="3" class="Baslik2">&nbsp;</td>
    </tr>
    <tr>
      <td align="center" class="Baslik1" colspan="3">
        <input type="submit" name="Submit" value="<?php if($CEDIT > 0)echo $_LANG['UpdateButton']; else echo $_LANG['CalculateButton']; ?>" >
        <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" >
		<input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" >
		<input type="hidden" name="CEDIT" value="<?php if($CEDIT > 0)echo $CEDIT; else echo "0"; ?>" >
        <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" >
      </td>
    </tr>
  </table>
</form>