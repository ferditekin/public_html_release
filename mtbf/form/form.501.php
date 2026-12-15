<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>

<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.SealType[0].checked == true)
	{
		document.form1.P1.disabled=false;
		document.form1.P2.disabled=false;
		document.form1.vs.disabled=false;
		document.form1.r0.disabled=false;
		document.form1.ri.disabled=false;
		document.form1.H.disabled=false;

		document.form1.r1.disabled=true;
		document.form1.L.disabled=true;
		document.form1.K1.disabled=true;
	}
	else if(document.form1.SealType[1].checked == true)
	{
		document.form1.r0.disabled=true;
		document.form1.ri.disabled=true;

		document.form1.P1.disabled=false;
		document.form1.P2.disabled=false;
		document.form1.vs.disabled=false;
		document.form1.r1.disabled=false;
		document.form1.L.disabled=false;
		document.form1.H.disabled=false;
		
		document.form1.K1.disabled=true;
	}
	else if(document.form1.SealType[2].checked == true)
	{
		document.form1.r1.disabled=true;
		document.form1.L.disabled=true;
		
		document.form1.K1.disabled=false;
		document.form1.P1.disabled=false;
		document.form1.P2.disabled=false;
		document.form1.vs.disabled=false;
		document.form1.r0.disabled=false;
		document.form1.ri.disabled=false;
		document.form1.H.disabled=false;
	}
	else if(document.form1.SealType[3].checked == true)
	{
		document.form1.r1.disabled=true;
		document.form1.r0.disabled=true;

		document.form1.K1.disabled=false;
		document.form1.P1.disabled=false;
		document.form1.P2.disabled=false;
		document.form1.vs.disabled=false;
		document.form1.ri.disabled=false;
		document.form1.H.disabled=false;
		document.form1.L.disabled=false;
	}
}
</script>
<form onsubmit="ControlFunction();" name="form1" id="form1" method="POST">
  <table border="0" align="center" width="100%" cellpadding="1" cellspacing="1">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 3;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaSEB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaSEB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSEB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="3" class="Yazi1">
        <input type="text" name="ySEB"  value="<?php print $ySEB; ?>" >
      </td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['SealType']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['SealType']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenStaticSeal']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="SealType"  value="1" <?php if($SealType == "") echo "checked"; else if($SealType == 1)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenStaticSeal']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenFlatStaticSeal']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="SealType"  value="2" <?php if($SealType == 2)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenFlatStaticSeal']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenCircularSeal']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="SealType"  value="3" <?php if($SealType == 3)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenCircularSeal']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenFlatCircularSeal']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="SealType"  value="4" <?php if($SealType == 4)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenFlatCircularSeal']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['Qs']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['Qs']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['P1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="P1"  value="<?php echo $P1; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['P1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['P2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="P2"  value="<?php echo $P2; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['P2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['vs']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="vs"  value="<?php echo $vs; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['vs']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['r0']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="r0"  value="<?php echo $r0; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['r0']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['ri']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="ri"  value="<?php echo $ri; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['ri']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['r1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="r1"  value="<?php echo $r1; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['r1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['L9']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="L"  value="<?php echo $L; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['L9']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['K1']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="K1"  value="<?php echo $K1; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['K1']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['H']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="H"  value="<?php echo $H; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['H']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['Qf']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['Qf']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['Qf']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="Qf"  value="<?php echo $Qf; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['Qf']['Desc']; ?></td>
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