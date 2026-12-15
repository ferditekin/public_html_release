<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<?php
if( isset($_POST['submit']))
{
   if(!isset($_SESSION['security_code']))$_SESSION['security_code'] = rand(1000000000,9999999999)."more";
   if( $_SESSION['security_code'] == $_POST['security_code'] && !empty($_SESSION['security_code'] ) )
   {
		// VALID SECURTY CODE
		echo
		'
			<table align="center" class="FormWhite" width="100%">
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$_LANG["ForgotPassword"].'" src="'.$template.'lock_break.gif" width="16" height="16" alt="'.$_LANG["ForgotPassword"].'" align="absmiddle"/> 
				  '.$_LANG["ForgotPassword"].'</strong></legend>
		';
		echo '<br/><table width="100%" border="0" align="center"><tr><td align="center">';
		echo ResetAccountPassword($_POST['email']);
		echo '</td></tr></table>';
		unset($_SESSION['security_code']);
		echo '</fieldset></td><tr></table>';
   }
   else
   {
   		// INVALID SECURTY CODE BLOCK
		echo
		'
			<table align="center" class="FormWhite" width="100%">
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$_LANG["ForgotPassword"].'" src="'.$template.'lock_break.gif" width="16" height="16" alt="'.$_LANG["ForgotPassword"].'" align="absmiddle"/> 
				  '.$_LANG["ForgotPassword"].'</strong></legend>
		';
		echo '<br/><table width="100%" border="0" align="center"><tr><td align="center">';
		echo '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt"'.$_LANG['Warning'].'" align="absmiddle" /><br/>';
		echo $_LANG['Error']['5']."<br/><br/><br/>";
		echo '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&Passport=OK">'.$_LANG['ForgotPassword'].'</a>';
		echo '</td></tr></table>';
		echo '</fieldset></td><tr></table>';
   }
}
else {

		echo
		'
			<table align="center" class="FormWhite" width="100%">
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$_LANG["ForgotPassword"].'" src="'.$template.'lock_break.gif" width="16" height="16" alt="'.$_LANG["ForgotPassword"].'" align="absmiddle"/> 
				  '.$_LANG["ForgotPassword"].'</strong></legend>
		';
?>

<form method="post">
      <table width="100%" border="0"  align="center">
        <tr>
          <td colspan="2">

            <?php echo $_LANG['Notice']['22']; ?>
			</td></tr>
			<tr><td>
            <fieldset>
				<legend><strong>* <?php echo $_LANG['emailAddress']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td><?php echo $_LANG['Notice']['23']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['emailAddress']; ?>:<br />
						<input type="text"  name="email" size="25" maxlength="50" value="<?php if(isset($_GET['email']))echo $_GET['email']; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</td>
			<td>
			</fieldset>
				<fieldset>
				<legend><strong>* <?php echo $_LANG['SecurityCode']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['9']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Code']; ?>:<br />
						<input id="security_code" name="security_code"  type="text"  alt="Security Code" size="10" maxlength="6"  />
					</td>
                <td valign="middle"> <img src="<?php print $template; $timeblock = substr("".time()."",0,8);  $_SESSION["BASECONTROLCODE".$timeblock] = true; ?>PolimoreSecurityImages.php?width=160&height=40&characters=6" alt="<?php echo $_LANG['Code']; ?>" title="<?php echo $_LANG['Code']; ?>" /> 
                 <a href="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Passport=OK" title="<?php echo $_LANG['Refresh']; ?>"> <img src="<?php print $template; ?>action_refresh.gif" align="absmiddle" border="0" alt="<?php echo $_LANG['Refresh']; ?>"/></a>
                </td>
				</tr>
				</table>
				</fieldset>
			</td>
			<tr><td colspan="2">
            <table border="0" width="100%">
              <tr> 
                <td align="center"> 
				  <input type="hidden" name="LANGUAGE" value="<?php echo $_LANG["Lang"]; ?>" />
                  <input type="submit" name="submit" value="<?php echo $_LANG['ResetPasswordButton']; ?>" />
                  <input name="Reset" type="reset" value="<?php echo $_LANG['ClearButton']; ?>" /></td>
              </tr>
            </table>
          </td>
        </tr></table>		
	</form>
<?php
echo '</fieldset></td><tr></table>';
	}
?>
