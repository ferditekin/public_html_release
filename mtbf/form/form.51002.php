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
		$_Section = 12;
		$_Part = 102;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaAC_1']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaAC_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaAC_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yAC"  value="<?php echo $yAC; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaAC_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaBE_3']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaBE_3']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaBE_3']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yBE"  value="<?php echo $yBE; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaBE_3']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaCF']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaCF']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaCF']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yCF"  value="<?php echo $yCF; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaCF']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaCF']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaCF']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ec']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Ec"  value="<?php echo $Ec; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ec']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['t_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="t"  value="<?php echo $t; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['t_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ac']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Ac"  value="<?php echo $Ac; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ac']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['n_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="n"  value="<?php echo $n; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['n_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WV']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="WV"  value="<?php echo $WV; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WV']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['d_2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="d"  value="<?php echo $d; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['d_2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CNP']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CNP"  value="<?php echo $CNP; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CNP']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CT_5']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CT"  value="<?php echo $CT; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CT_5']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaSE_4']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaSE_4']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSE_4']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="ySE"  value="<?php echo $ySE; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaSE_4']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaSP_3']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaSP_3']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSP_3']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="ySP"  value="<?php echo $ySP; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaSP_3']['Desc']; ?></td>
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