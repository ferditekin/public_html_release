<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<?php
if(isset($_SESSION["USRNM"]))
{
if(isset($_GET['Registered']))
{
	echo '<table width="100%" border="0"><tr><td align="center" valign="top">';
	echo '		  <fieldset><legend>
		  <strong><img src="'.$template.'status_online_blue.gif" width="16" height="16" alt="'.$_LANG["ChangeInfo"].'" align="absmiddle" /> '.$_LANG["ChangeInfo"].'</strong>
		  </legend>';
	ActivateNewAccount($_GET['Registered']);
	echo '</fieldset></td></tr></table>';
}
else if( isset($_POST['submit']))
{
   if( 1 )
   {
   		if(!isset($_POST['password'])) $_POST['password'] = "";
		if(!isset($_POST['passwordconfirm'])) $_POST['passwordconfirm'] = "";
		if(!isset($_POST['uname'])) $_POST['uname'] = "";
		if(!isset($_POST['usirname'])) $_POST['usirname'] = "";
		if(!isset($_POST['company'])) $_POST['company'] = "";
		if(!isset($_POST['companysite'])) $_POST['companysite'] = "";		
		// CHANGE INFORMATION
		echo '<table width="100%" border="0"><tr><td align="center" valign="top">';
		echo '		  <fieldset><legend>
		  <strong><img src="'.$template.'status_online_blue.gif" width="16" height="16" alt="'.$_LANG["ChangeInfo"].'" align="absmiddle" /> '.$_LANG["ChangeInfo"].'</strong>
		  </legend>';
		echo ChangeInformation($_POST['email'], $_POST['password'], $_POST['passwordconfirm'], $_POST['uname'], $_POST['usirname'], $_POST['company'], $_POST['companysite']);
		echo '</fieldset></td></tr></table>';
		unset($_SESSION['security_code']);
   }
}
else {
?>

<?php
	ConnectDb();
	$str = "select * from Mtbf_User where (UID='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
?>
<form method="post">
 <fieldset><legend>
		  <strong><img src="<?php print $template; ?>status_online_blue.gif" width="16" height="16" alt="<?php echo $_LANG["ChangeInfo"]; ?>" title="<?php echo $_LANG["ChangeInfo"]; ?>" align="absmiddle" /> <?php echo $_LANG["ChangeInfo"]; ?></strong>
		  </legend>
      <table width="100%" border="0">
		<tr>
		<td colspan="2">
		    <br /><?php echo $_LANG['Notice']['33']; ?>

		</td>
		</tr>
        <tr>
          <td>
            <fieldset>
				<legend><strong>* <?php echo $_LANG['Name']; ?></strong></legend>
				<table cellspacing="3" border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['2']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Name']; ?>:<br />
						<input type="text"  name="uname" size="15" maxlength="50" value="<?php echo $Row["UNAME"]; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Sirname']; ?>:<br />
						<input type="text"  name="usirname" size="15" maxlength="50" value="<?php echo $Row["USIRNAME"]; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
			
			</td>
			<td>
            
            <fieldset>
				<legend><strong>* <?php echo $_LANG['emailAddress']; ?></strong></legend>
				<table cellspacing="3" border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['3']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['4']; ?>:<br />
						<input type="text"  name="xemail" maxlength="50" disabled value="<?php echo $Row["UIN"]; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['5']; ?>:<br />
						<input type="text"  name="xemailconfirm" disabled maxlength="50" value="<?php echo $Row["UIN"]; ?>" dir="ltr" />
					</td>
				</tr>
				</table>
			</fieldset>
			
			</td></tr>
			
			<tr>
			<td>
			
            <fieldset>
				<legend><strong><?php echo $_LANG['Company']; ?></strong></legend>
				<table cellspacing="3" border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['34']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Name']; ?>:<br />
						<input type="text"  name="company" size="15" maxlength="50" value="<?php echo $Row["UCOMPANY"]; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['WebSite']; ?>:<br />
						<input type="text"  name="companysite" size="15" maxlength="50" value="<?php echo $Row["UCOMPANYSITE"]; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
			
			</td>
			<td>
			
			<fieldset>
				<legend><strong><?php echo $_LANG['Password']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['28']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['6']; ?>:<br />
						<input type="password"  name="password" maxlength="50" value="" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['7']; ?>:<br />
						<input type="password"  name="passwordconfirm" maxlength="50" value="" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
			
			</td></tr>
			<tr>
			<td colspan="2">
			
			<br />
            <table cellspacing="3" border="0" width="100%">
              <tr> 
                <td align="center"> 
				  <input type="hidden" name="email" value="<?php echo $Row["UIN"]; ?>" dir="ltr" />
				  <input type="hidden" name="CHANGEINFO" value="OK" />
				  <input type="hidden" name="LANGUAGE" value="<?php echo $_LANG["Lang"]; ?>" />
                  <input type="submit" name="submit" value="<?php echo $_LANG['ChangeInfoButton']; ?>" />
                  <input name="Reset" type="reset" value="<?php echo $_LANG['ClearButton']; ?>" /></td>
              </tr>
            </table>
		  </td>
        </tr></table>
        </fieldset>
	</form>
<?php
	}
}
?>
