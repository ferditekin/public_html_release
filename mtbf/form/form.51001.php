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
		$_Part = 101;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaFRB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaFRB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Wb']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Wb"  value="<?php echo $Wb; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Wb']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Wt']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Wt"  value="<?php echo $Wt; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Wt']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['DeltaV']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="DeltaV"  value="<?php echo $DeltaV; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['DeltaV']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Nb']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Nb"  value="<?php echo $Nb; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Nb']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Yb']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Yb"  value="<?php echo $Yb; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Yb']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Ap']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Ap"  value="<?php echo $Ap; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Ap']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['d_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="d"  value="<?php echo $d; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['d_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['MPY']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="MPY"  value="<?php echo $MPY; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['MPY']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CBT']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CBT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CBT']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CBT"  value="<?php echo $CBT; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CBT']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CRD']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CRD']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CRD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CRD"  value="<?php echo $CRD; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CRD']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CSR']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CSR']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Mu_1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Mu"  value="<?php echo $Mu; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Mu_1']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['CT_4']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['CT_4']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CT_4']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CT"  value="<?php echo $CT; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CT_4']['Desc']; ?></td>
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