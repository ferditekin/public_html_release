<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $securityok, $HOSTNAME, $mysqli;
?>
<form method="post" name="loginid" id="loginid" action="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" >
        <table style="margin: 0 auto;" cellpadding="10" class="FormWhite">
          <tr>
            <td> <fieldset>
              <legend><b><img title="<?php echo $_LANG["Authentication"]; ?>" src="<?php print $HOSTNAME.$template; ?>card.gif" width="16" height="16" alt="<?php echo $_LANG["Authentication"]; ?>" style="margin: 0 auto; border: 0px;"/>
              <?php echo $_LANG["Authentication"]; ?></b></legend>
              <br />
              <table style="margin: 0 auto; border: 0px;" >
                <tr>
                  <td class="FormBlueRight"><?php echo $_LANG["Username"]; ?></td>
                  <td> <input type="text" name="UIN"  />
                  </td>
                </tr>
                <tr>
                  <td class="FormBlueRight"><?php echo $_LANG["Password"]; ?></td>
                  <td> <input type="password" name="UIP"  />
                  </td>
                </tr>
                <tr>
                  <td class="FormBlueRight"><?php echo $_LANG["SecurityCode"]; ?></td>
                  <td> <input type="password" name="security_code" size="4" maxlength="4"  />
					<img src="<?php print $HOSTNAME.$template; $timeblock = substr("".time()."",0,8);  $_SESSION["BASECONTROLCODE".$timeblock] = true; ?>PolimoreSecurityImages.php?width=100&amp;height=40&amp;characters=4&amp;language=<?php if(isset($_SESSION["LANGUAGE"]))echo $_SESSION["LANGUAGE"]; ?>" alt="<?php echo $_LANG['Code']; ?>" title="<?php echo $_LANG['Code']; ?>" style="margin: 0 auto; border: 0px;" width="100" height="40" />
					<a href="<?php echo $HOSTNAME; ?>index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>">
                    <img src="<?php print $HOSTNAME.$template; ?>action_refresh.gif" style="margin: 0 auto; border: 0px;" alt="<?php echo $_LANG['Refresh']; ?>"/></a></td>
                </tr>
                <tr align="right">
                  <td class="" colspan="2"> <input type="submit" name="Submit" value="<?php echo $_LANG["Login"]; ?>"  />
                    <input type="reset" name="Submit2" value="<?php echo $_LANG["Clear"]; ?>"  />
                  </td>
                </tr>
                <?php
				if(isset($securityok))
				{
					if($securityok == 2 || $securityok == 6) echo '<tr align="right"><td class="attension1" colspan="2">Geçersiz bir güvenlik kodu girdiniz, lütfen yeniden deneyin.</td></tr>';
					else if($securityok == 3) echo '<tr align="right"><td class="attension1" colspan="2">Kullanıcı adınızı veya şifrenizi yanlış girdiniz, lütfen yeniden deneyin.</td></tr>';
					else if($securityok == 4) echo '<tr align="right"><td class="attension1" colspan="2">Bu hesap şuan, başkası tarafından kullanılıyor<br />veya oturum zaman aşımına uğramış.</td></tr>';
					else if($securityok == 5) echo '<tr align="right"><td class="attension1" colspan="2">Hesabınızın aktivasyon işlemi henüz tamanlanmamış. Lütfen e-postalarınızı kontrol edin.</td></tr>';
				}
				?>

              </table>
              </fieldset></td>
            <td>
            <table><tr><td>
              <fieldset>
              <legend><a title="<?php echo $_LANG["SignUp"]; ?>" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Register=OK"><img src="<?php print $HOSTNAME.$template; ?>lock_add.gif" width="16" height="16" style="border: 0px;" alt="<?php echo $_LANG["SignUp"]; ?>" /></a></legend>
              <a title="<?php echo $_LANG["SignUp"]; ?>" class="SectionLink" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Register=OK"><?php echo $_LANG["SignUp"]; ?></a></fieldset>
              <br /></td></tr>
              <tr><td><fieldset>
              <legend><a title="<?php echo $_LANG["ForgotPassword"]; ?>" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Passport=OK"><img src="<?php print $HOSTNAME.$template; ?>lock_break.gif" width="16" height="16" style="border: 0px;" alt="<?php echo $_LANG["ForgotPassword"]; ?>" /></a> </legend>
              <a title="<?php echo $_LANG["ForgotPassword"]; ?>" class="SectionLink" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Passport=OK"><?php echo $_LANG["ForgotPassword"]; ?></a></fieldset>
              <br /></td></tr>
              <tr><td><fieldset>
              <legend><a title="<?php echo $_LANG["Share"]; ?>" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Share=OK"><img src="<?php print $HOSTNAME.$template; ?>group_add.gif" width="16" height="16" style="border: 0px;" alt="<?php echo $_LANG["Share"]; ?>" /><img src="<?php print $HOSTNAME.$template; ?>comments_add.gif" width="16" height="16" style="border: 0px;" alt="<?php echo $_LANG["Share"]; ?>" /></a></legend>
              <a title="<?php echo $_LANG["Share"]; ?>" class="SectionLink" href="<?php echo $HOSTNAME; ?>?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;Share=OK"><?php echo $_LANG["Share"]; ?></a></fieldset>
            <br /></td></tr>
            </table>
            </td>
          </tr>
        </table>



        <table style="margin: 0 auto; border: 0px;" width="500" cellpadding="10" class="FormWhite">
          <tr>
            <td>
<?php
 if(isset($_GET["P"]))
 	{
 		$Hint = HelpRandom(); print $Hint["Text"]; 
 	}
 else
 {
?>
			<fieldset>
              <legend><b><img title="<?php echo $_LANG["Product"]; ?>" src="<?php print $HOSTNAME.$template; ?>money.gif" width="16" height="16" alt="<?php echo $_LANG["Product"]; ?>" style="margin: 0 auto; border: 0px;" />
              <?php echo $_LANG["Product"]; ?></b></legend>


<table style="margin: 0 auto; border: 0px;" width="500">
<tr>
<td>
<?php echo $_LANG["LoginText1"]; ?>
<hr />
<?php echo $_LANG["LoginText2"]; ?>


</td>
</tr>
</table>
</fieldset>
<?php
 }
?>
</td></tr></table>
</form>
<script type="text/javascript">
	document.loginid.UIN.focus();
</script>