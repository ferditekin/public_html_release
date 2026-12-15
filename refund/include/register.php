<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $mysqli;
?>
<?php

if(isset($_GET['Registered']))
{
	echo
	'
        <table class="FormWhite" width="100%">
          <tr>
            <td><fieldset>
              <legend><strong><img title="'.$_LANG["SignUp"].'" src="'.$HOSTNAME.$template.'lock_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["SignUp"].'" /> 
              '.$_LANG["SignUp"].'</strong></legend>
	';	
	
	echo '<br /><table width="100%" border="0" style="margin: 0 auto; border: 0px;"><tr><td align="center">';
	ActivateNewAccount($_GET['Registered']);
	echo '</td></tr></table>';
	echo '</fieldset></td></tr></table>';
}
else if( isset($_POST['submit']))
{
   if(!isset($_SESSION['security_code']))$_SESSION['security_code'] = rand(10000000,99999999)."more";

   if( $_SESSION['security_code'] == $_POST['security_code'] && !empty($_SESSION['security_code'] ) )
   {
		echo
		'
			<table width="100%" class="FormWhite">
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$_LANG["SignUp"].'" src="'.$HOSTNAME.$template.'lock_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["SignUp"].'" /> 
				  '.$_LANG["SignUp"].'</strong></legend>
		';
		echo '<br /><table width="100%" style="margin: 0 auto; border: 0px;"><tr><td align="center">';
		
		$tmpcreate = CreateNewAccountMail($_POST['email'], $_POST['emailconfirm'], $_POST['password'], $_POST['passwordconfirm'], $_SESSION['security_code'], $_POST['uname'], $_POST['usirname']);
		if($tmpcreate == '')echo  "Zorunlu alanlar boş geçilemez.";
		else echo $tmpcreate;

		echo '</td></tr></table>';
		echo '</fieldset></td></tr></table>';
		unset($_SESSION['security_code']);
   }
   else
   {
		echo
		'
			<table  width="100%" class="FormWhite">
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$_LANG["SignUp"].'" src="'.$HOSTNAME.$template.'lock_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="'.$_LANG["SignUp"].'" /> 
				  '.$_LANG["SignUp"].'</strong></legend>
		';
		echo '<br /><table width="100%" style="margin: 0 auto; border: 0px;"><tr><td align="center">';
		echo '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG['Warning'].'" title="'.$_LANG['Warning'].'" style="margin: 0 auto; border: 0px;" /><br />';
		echo $_LANG['Error']['4']."<br /><br /><br />";
		echo '<a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;Register=OK&amp;LANGUAGE='.$_LANG["Lang"].'">'.$_LANG["Return"].'</a>';
		echo '</td></tr></table>';
		echo '</fieldset></td></tr></table>';
   }
}
else {
?>
	<form method="post" action="" name="form2" id="form2">
        <table  width="100%" class="FormWhite">
          <tr>
            <td> <fieldset>
              <legend><strong><img title="<?php echo $_LANG["SignUp"]; ?>" src="<?php print $HOSTNAME.$template; ?>lock_add.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="<?php echo $_LANG["SignUp"]; ?>" /> 
              <?php echo $_LANG["SignUp"]; ?></strong></legend>

      <table width="100%" border="0">
        <tr>
          <td colspan="2"> 
            <br /><?php echo $_LANG['Notice']['1']; ?>
			</td>
		</tr>
		<tr>
		<td>

            <fieldset>
				<legend><strong>* <?php echo $_LANG['Name']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['2']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Name']; ?>:<br />
						<input type="text"  name="uname" size="15" maxlength="50" value="<?php if(isset($_GET['uname']))echo $_GET['uname']; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Sirname']; ?>:<br />
						<input type="text"  name="usirname" size="15" maxlength="50" value="<?php if(isset($_GET['usirname']))echo $_GET['usirname']; ?>" dir="ltr" />
					</td>
				</tr>
				</table>
			</fieldset>
		</td>
		<td>
            <fieldset>
				<legend><strong>* <?php echo $_LANG['emailAddress']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['3']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['4']; ?>:<br />
						<input type="text"  name="email" size="15" maxlength="50" value="<?php if(isset($_GET['email']))echo $_GET['email']; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['5']; ?>:<br />
						<input type="text"  name="emailconfirm" size="15" maxlength="50" value="<?php if(isset($_GET['emailconfirm']))echo $_GET['emailconfirm']; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
		</td></tr>
		<tr>
		<td>
			<fieldset>
				<legend><strong>* <?php echo $_LANG['Password']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['8']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['6']; ?>:<br />
						<input type="password"  name="password" size="15" maxlength="50" value="" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['7']; ?>:<br />
						<input type="password"  name="passwordconfirm" size="15" maxlength="50" value="" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
		</td>
		<td>
				<fieldset>
				<legend><strong>* <?php echo $_LANG['SecurityCode']; ?></strong></legend>
				<table border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['9']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Code']; ?>:<br />
						<input id="security_code" name="security_code"  type="text" size="10" maxlength="4" alt="Security Code" />
					</td>
                <td valign="middle"> <img src="<?php print $HOSTNAME.$template; $timeblock = substr("".time()."",0,8);  $_SESSION["BASECONTROLCODE".$timeblock] = true; ?>PolimoreSecurityImages.php?width=160&amp;height=40&amp;characters=4" alt="<?php echo $_LANG['Code']; ?>" title="<?php echo $_LANG['Code']; ?>" /> 
                 <a href="<?php echo $HOSTNAME; ?>index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Register=OK" title="<?php echo $_LANG['Refresh']; ?>"> <img src="<?php print $HOSTNAME.$template; ?>action_refresh.gif" style="margin: 0 auto; border: 0px;" alt="<?php echo $_LANG['Refresh']; ?>" /></a>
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
                  <input type="submit" name="submit" value="<?php echo $_LANG['RegistrationButton']; ?>" />
                  <input name="Reset" type="reset" value="<?php echo $_LANG['ClearButton']; ?>" />
				</td>
              </tr>
            </table>
          </td>
        </tr></table>
		
</fieldset></td></tr></table>				
	</form>
<?php
}
?>