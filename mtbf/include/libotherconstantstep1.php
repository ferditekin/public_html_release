<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	require_once("include/libsql.php");
	require_once("include/libserializecomp.php");
?>
<script language="JavaScript">
function ControlFunction1()
{
	if(document.form1.chk1.checkbox==true)
		document.form1.chk2.checkbox=true;
	else if(document.form1.chk1.checkbox==false)
		document.form1.chk2.checkbox=true;
}

</script>
<form name="form1" id="form1" method="POST">
  <table border="0" align="center" cellspacing="1" cellpadding="1" width="100%">
    <tr>
      <th colspan="2" align="center" class="Baslik1" bgcolor="#FFCC66" valign="top">
        <?php
		ConnectDb();
		$QueryS = "select * from Mtbf_User where UID='".$_SESSION["USRID"]."'";
		$Result2 = FetchDb($QueryS);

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
      <th colspan="2" align="center" class="Baslik2" bgcolor="#FF0000" valign="top">&lambda;<sub>p</sub> 
              = <?php echo $WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?></th>
    </tr>
    <tr>
      <td colspan="2" class="AraBaslik1"><?php echo $_LANG['Variable']['LambdaP']['Symbol']." ".$_LANG['Variable']['Arrow']." ".$WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?></td>
    </tr>
    <tr>
      <td align="right" class="Degisken"><?php echo $WEB[$language][$WEB[$language][$page]["Root"]]["Title"]; ?><?php echo $_LANG['Variable']['Equal']; ?></td>
      <td class="Yazi1">
        <?php
	   	$QueryS = "select * from Mtbf_Constants Where (MSID='".$WEB[$language][$page]["Root"]."' AND UID!='".$_SESSION["USRID"]."' AND SHARE!='0' ) order by Name";
		ComboBoxList3($QueryS, "ConstantID", $ConstantID, "ID", "Model", "enabled");
	    ?>
      </td>
    </tr>
    <tr>
      <td align="right" colspan="2" class="Baslik2">&nbsp;</td>
    </tr>
    <tr>
      <td align="center" class="Baslik1" colspan="2">
        <input type="submit" name="Submit" value="<?php if($CEDIT > 0)echo $_LANG['UpdateButton']; else echo $_LANG['CalculateButton']; ?>" >
        <input type="hidden" name="CEDIT" value="<?php if($CEDIT > 0)echo $CEDIT; else echo "0"; ?>" >
        <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" >
		<input type="hidden" name="Language" value="<?php echo $_LANG['Lang']; ?>" >
        <input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" >
      </td>
    </tr>
  </table>
</form>
