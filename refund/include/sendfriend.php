<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $HOSTNAME, $template;
?>
<?php
if( isset($_POST['submit']))
{
   if(!isset($_SESSION['security_code']))$_SESSION['security_code'] = rand(10000000,99999999)."more";

   if( $_SESSION['security_code'] == $_POST['security_code'] && !empty($_SESSION['security_code'] ) )
   {
		// VALID SECURTY CODE
		echo
		'
			<table style="margin: 0 auto; border: 0px;" class="FormWhite" width="100%">
			  <tr>
				<td><fieldset>
				  <legend><strong>
				  <img src="'.$HOSTNAME.$template.'group_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /><img src="'.$HOSTNAME.$template.'comments_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /> 
				  '.$_LANG["Share"].'</strong></legend>
		';
		echo '<br /><table width="100%" style="margin: 0 auto; border: 0px;"><tr><td align="center">';
		echo SendToFriend($_POST['emailu'], $_POST['email'], "");
		echo '</td></tr></table>';
		unset($_SESSION['security_code']);
		echo '</fieldset></td></tr></table>';
   }
   else
   {
		// INVALID SECURTY CODE BLOCK
		echo
		'
			<table style="margin: 0 auto; border: 0px;" class="FormWhite" width="100%">
			  <tr>
				<td><fieldset>
				  <legend><strong>
				  <img src="'.$HOSTNAME.$template.'group_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /><img src="'.$HOSTNAME.$template.'comments_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /> 
				  '.$_LANG["Share"].'</strong></legend>
		';
		echo '<br /><table width="100%" style="margin: 0 auto; border: 0px;"><tr><td align="center">';
		echo '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG['Warning'].'" style="margin: 0 auto; border: 0px;" /><br />';
		echo $_LANG['Error']['6']."<br /><br /><br />";
		echo '<a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;Share=OK">'.$_LANG["Return"].'</a>';
		echo '</td></tr></table>';
		echo '</fieldset></td></tr></table>';
   }
}
else {

		echo
		'
			<table style="margin: 0 auto; border: 0px;" class="FormWhite" width="100%" >
			  <tr>
				<td><fieldset>
				  <legend><strong>
				  <img src="'.$HOSTNAME.$template.'group_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /><img src="'.$HOSTNAME.$template.'comments_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["Share"].'" /> 
				  '.$_LANG["Share"].'</strong></legend>
		';
?>

	<form method="post" action="" name="form8" id="form8" >
      <table width="100%" style="margin: 0 auto; border: 0px;">
        <tr>
          <td colspan="2">
            <?php echo $_LANG['Notice']['24']; ?> 
		  </td>
		</tr>
		<tr>
		<td>
            <fieldset>
				<legend><strong>* <?php echo $_LANG['emailAddress']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['25']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['fromemail']; ?>:<br />
						<input type="text"  name="emailu"  size="17" maxlength="50" value="<?php if(isset($_GET['emailu']))echo $_GET['emailu']; ?>" dir="ltr" />
					</td>				
					<td>
						<?php echo $_LANG['toemail']; ?>:<br />
						<input type="text"  name="email" size="17" maxlength="50" value="<?php if(isset($_GET['email']))echo $_GET['email']; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
		</td>
		<td>
			<fieldset>
				<legend><strong>* <?php echo $_LANG['SecurityCode']; ?></strong></legend>
				<table  border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['9']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Code']; ?>:<br />
						<input id="security_code"  name="security_code" type="text" maxlength="4" size="10" alt="Security Code" />
					</td>
                <td valign="middle"> <img src="<?php print $HOSTNAME.$template; $timeblock = substr("".time()."",0,8); $_SESSION["BASECONTROLCODE".$timeblock] = true; ?>PolimoreSecurityImages.php?width=160&amp;height=40&amp;characters=4" alt="<?php echo $_LANG['Code']; ?>" title="<?php echo $_LANG['Code']; ?>"/> 
                 <a href="<?php echo $HOSTNAME; ?>index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>>&amp;Share=OK" title="<?php echo $_LANG['Refresh']; ?>"> <img src="<?php print $HOSTNAME.$template; ?>action_refresh.gif" style="margin: 0 auto; border: 0px;" alt="<?php echo $_LANG['Refresh']; ?>" title="<?php echo $_LANG['Refresh']; ?>"/></a>
                </td>
				</tr>
				
				</table>
			</fieldset>
			</td></tr>
			<tr>
			<td colspan="2">
            <table border="0" width="100%">
              <tr> 
                <td align="center">
				  <input type="hidden" name="LANGUAGE" value="<?php echo $_LANG["Lang"]; ?>" />
                  <input type="submit" name="submit" value="<?php echo  $_LANG['SendFriendButton']; ?>" />
                  <input name="Reset" type="reset" value="<?php echo $_LANG['ClearButton']; ?>" /></td>
              </tr>
            </table>
          </td>
        </tr></table>		
	</form>
<?php
echo '</fieldset></td></tr></table>';
	}
?>