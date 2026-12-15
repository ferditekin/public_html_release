<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>

<script language="JavaScript">
function ControlFunction()
{

	if(document.form1.ConductorType[0].checked == true)
	{
		document.form1.CPF.disabled=true;
		document.form1.C1.disabled=true;
		document.form1.CV.disabled=true;

		document.form1.V.disabled=false;
		document.form1.I.disabled=false;
		document.form1.N.disabled=false;
		document.form1.M.disabled=false;
	}
	else if(document.form1.ConductorType[1].checked == true)
	{
		document.form1.CPF.disabled=true;
		document.form1.C1.disabled=false;
		document.form1.CV.disabled=false;

		document.form1.V.disabled=true;
		document.form1.I.disabled=true;
		document.form1.N.disabled=true;
		document.form1.M.disabled=true;
	}
	else if(document.form1.ConductorType[2].checked == true)
	{
		document.form1.CPF.disabled=false;
		document.form1.C1.disabled=false;
		document.form1.CV.disabled=false;

		document.form1.V.disabled=true;
		document.form1.I.disabled=true;
		document.form1.N.disabled=true;
		document.form1.M.disabled=true;
	}
	else if(document.form1.ConductorType[3].checked == true)
	{
		document.form1.CPF.disabled=true;
		document.form1.C1.disabled=false;
		document.form1.CV.disabled=false;

		document.form1.V.disabled=true;
		document.form1.I.disabled=true;
		document.form1.N.disabled=true;
		document.form1.M.disabled=true;
	}
}
</script>
<form onsubmit="ControlFunction();" name="form1" id="form1" method="POST">
  <table border="0" align="center" width="100%" cellpadding="1" cellspacing="1">
    <tr>
      <th colspan="3" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		$_Section = 5;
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
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaSOB']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaSOB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaSOB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td colspan="3" class="Yazi1">
        <input type="text" name="ySOB"  value="<?php print $ySOB; ?>" >
      </td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CT']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CT"  value="<?php echo $CT; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CT']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaP_2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yP"  value="<?php echo $yP; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaP_2']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['ConductorType']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['ConductorType']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenConductorA']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="ConductorType"  value="1" <?php if($ConductorType == "") echo "checked"; else if($ConductorType == 1)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenConductorA']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenConductorB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="ConductorType"  value="2" <?php if($ConductorType == 2)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenConductorB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenConductorC']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="ConductorType"  value="3" <?php if($ConductorType == 3)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenConductorC']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['WhenConductorD']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input onClick="ControlFunction();" type="radio" name="ConductorType"  value="4" <?php if($ConductorType == 4)echo "checked"; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['WhenConductorD']['Desc']; ?></td>
    </tr>
    <tr>
      <td colspan="3" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaC_2']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$_LANG['Variable']['LambdaC_2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['LambdaCB']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="yCB"  value="<?php echo $yCB; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['LambdaCB']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['V']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="V"  value="<?php echo $V; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['V']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['I_2']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="I"  value="<?php echo $I; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['I_2']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['N']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="N"  value="<?php echo $N; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['N']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['M']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="M"  value="<?php echo $M; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['M']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CV']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CV"  value="<?php echo $CV; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CV']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['C1_3']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="C1"  value="<?php echo $C1; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['C1_3']['Desc']; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $_LANG['Variable']['CPF']['Symbol'].$_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1"><input type="text" name="CPF"  value="<?php echo $CPF; ?>" ></td>
      <td class="Yazi1"><?php echo $_LANG['Variable']['CPF']['Desc']; ?></td>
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