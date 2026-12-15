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
		$_Section = 8;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaGB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaGB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaGB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yGB"  value="<?php echo $yGB; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaGB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CGV']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CGV"  value="<?php echo $CGV; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CGV']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CGS']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CGS']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Vo']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Vo"  value="<?php echo $Vo; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Vo']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Vd']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Vd"  value="<?php echo $Vd; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Vd']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['k_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="k"  value="<?php echo $k; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['k_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CGP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CGP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LO']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="LO"  value="<?php echo $LO; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LO']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="LD"  value="<?php echo $LD; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LD']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['k2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="k2"  value="<?php echo $k2; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['k2']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CGA']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CGA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['AE']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="AE"  value="<?php echo $AE; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['AE']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CGL']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CGL']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['VO_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="VO2"  value="<?php echo $VO2; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['VO_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['VL_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="VL2"  value="<?php echo $VL2; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['VL_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CGT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CGT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['To_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="To"  value="<?php echo $To; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['To_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ts_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Ts"  value="<?php echo $Ts; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ts_1']['Desc']; ?></td>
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