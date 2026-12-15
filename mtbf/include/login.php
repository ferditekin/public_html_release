<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template, $securityok;
?>
<form method="post" name="loginid" id="loginid" action="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" >
        <table align="center" cellpadding="10" class="FormWhite">
          <tr>
            <td> <fieldset>
              <legend><strong><img title="<?php echo $_LANG["Authentication"]; ?>" src="<?php print $template; ?>card.gif" width="16" height="16" alt="<?php echo $_LANG["Authentication"]; ?>" align="absmiddle"/>
              <font size="4"><?php echo $_LANG["Authentication"]; ?></font></strong></legend>
              <br/>
              <table border="0" align="center">
                <tr>
                  <td class="FormBlueRight"><font size="3"><?php echo $_LANG["Username"]; ?></font></td>
                  <td> <input type="text" name="UIN"  />
                  </td>
                </tr>
                <tr>
                  <td class="FormBlueRight"><font size="3"><?php echo $_LANG["Password"]; ?></font></td>
                  <td> <input type="password" name="UIP"  />
                  </td>
                </tr>
                <tr>
                  <td class="FormBlueRight"><font size="3"><?php echo $_LANG["SecurityCode"]; ?></font></td>
                  <td> <input type="password" name="security_code" size="4" maxlength="4"  />
                    <img src="<?php print $template; $timeblock = substr("".time()."",0,8);  $_SESSION["BASECONTROLCODE".$timeblock] = true; ?>PolimoreSecurityImages.php?width=100&height=40&characters=4&language=<?php print $_SESSION["LANGUAGE"]; ?>" alt="<?php echo $_LANG['Code']; ?>" title="<?php echo $_LANG['Code']; ?>" align="absmiddle" width="100" height="40" />
					<a href="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>">
                    <img src="<?php print $template; ?>action_refresh.gif" align="absmiddle" border="0" title="<?php echo $_LANG['Refresh']; ?>"/></a></td>
                </tr>
                <tr align="right">
                  <td class="" colspan="2"> <input type="submit" name="Submit" value="<?php echo $_LANG["Login"]; ?>" />
                    <input type="reset" name="Submit2" value="<?php echo $_LANG["Clear"]; ?>"  />
                  </td>
                </tr>
                <tr>
                  <td colspan="2">
						<font color="#FF0000"> ! </font>[ <font color="#FF9900">'</font><font color="#339900"><?php echo $_LANG["Guest"]; ?></font><font color="#FF9900">'</font>
					  <?php echo $_LANG["IsActive"]; ?> ]<br/>
					  <?php echo $_LANG["Username"]; ?>: <?php echo $_LANG["GuestSmall"]; ?>,
					  <?php echo $_LANG["Password"]; ?>: <?php echo $_LANG["GuestSmall"]; ?>
                  </td>
                </tr>
                <?php
				if(isset($securityok))
				{
					if($securityok == 2 || $securityok == 6) echo '<tr align="right"><td class="attension1" colspan="2">Invalid security code, re-try again</td></tr>';
					else if($securityok == 3) echo '<tr align="right"><td class="attension1" colspan="2">Invalid username or password, re-try again</td></tr>';
					else if($securityok == 4) echo '<tr align="right"><td class="attension1" colspan="2">Account in use or session timeout</td></tr>';
					else if($securityok == 5) echo '<tr align="right"><td class="attension1" colspan="2">Your account activation does not completed</td></tr>';
				}
				?>

              </table>
              </fieldset></td>
            <td>
            <table><tr><td>
            <fieldset>
              <legend><a title="<?php echo $_LANG["SignUp"]; ?>" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Register=OK"><img src="<?php print $template; ?>lock_add.gif" width="16" height="16" border="0" alt="<?php echo $_LANG["SignUp"]; ?>" /></a></legend>
              <a title="<?php echo $_LANG["SignUp"]; ?>" class="SectionLink" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Register=OK"><?php echo $_LANG["SignUp"]; ?></a>
			</fieldset>
			</td></tr>
			<tr><td>
			<br/>
			<fieldset>
              <legend><a title="<?php echo $_LANG["ForgotPassword"]; ?>" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Passport=OK"><img src="<?php print $template; ?>lock_break.gif" width="16" height="16" border="0" alt="<?php echo $_LANG["ForgotPassword"]; ?>" /></a></legend>
              <a title="<?php echo $_LANG["ForgotPassword"]; ?>" class="SectionLink" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Passport=OK"><?php echo $_LANG["ForgotPassword"]; ?></a>
              </fieldset>
			<br/>
			</td></tr>
			<tr><td>

			<fieldset>
              <legend><a title="<?php echo $_LANG["Share"]; ?>" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Share=OK"><img src="<?php print $template; ?>group_add.gif" width="16" height="16" border="0" alt="<?php echo $_LANG["Share"]; ?>" /><img src="<?php print $template; ?>comments_add.gif" width="16" height="16" border="0" alt="<?php echo $_LANG["Share"]; ?>" /></a></legend>
              <a title="<?php echo $_LANG["Share"]; ?>" class="SectionLink" href="?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&Share=OK"><?php echo $_LANG["Share"]; ?></a>
              </fieldset>
			<br/></td></tr></table>


</td>
          </tr>
        </table>



        <table align="center" width="500" cellpadding="10" class="FormWhite">
          <tr>
            <td>
<?php
 if(isset($_GET["P"]))
 	{
 		if($URLPE["PageId"] != 0)
 		{
 			$Hint = HelpRandom(); print $Hint["Text"];
 		}
 		else
 		{
 		?>
			<fieldset>
              <legend><strong><img title="<?php echo $_LANG["Product"]; ?>" src="<?php print $template; ?>polimore.24x24.gif" width="24" height="24" alt="<?php echo $_LANG["Product"]; ?>" align="absmiddle"/>
              <?php echo $_LANG["Product"]; ?></strong></legend>


			<table border="0" align="center" width="500">
			<tr>
			<td>
			<?php echo $_LANG["LoginText1"]; ?>
			<hr/>
			<?php echo $_LANG["LoginText2"]; ?>
			
			
			</td>
			</tr>
			<tr>
					<td align="center" valign="middle">
					<!-- 
					<a href='index.php?&WORLD=OK&LANGUAGE=<?php print $_LANG["Lang"]; ?>'><img src='img/polimore.map.1.gif'  height="60" width="120" align="absmiddle" alt="<?php echo $_LANG["LoginZoom"]; ?>" title="<?php echo $_LANG["LoginZoom"]; ?>" border='1' /></a>
					&nbsp;&nbsp;<a href="http://www.download.com/MTBF-Calculator/3000-2064-10664539.html?part=dl-MTBFCalcu&subj=uo&tag=button" target="_blank"><img src="http://www.download.com/i/dl/button/anim_button.gif" alt="<?php echo $_LANG['LoginDownloadCom']; ?>" height="60" width="150" border="0" align="absmiddle" /></a>
					 -->
					 </td>
			</tr>
			</table>
			</fieldset>
 		<?php	
 		}
 	}
 else
 {
?>
			<fieldset>
              <legend><strong><img title="<?php echo $_LANG["Product"]; ?>" src="<?php print $template; ?>polimore.24x24.gif" width="24" height="24" alt="<?php echo $_LANG["Product"]; ?>" align="absmiddle"/>
              <?php echo $_LANG["Product"]; ?></strong></legend>


<table border="0" align="center" width="500">
<tr>
<td>
<?php echo $_LANG["LoginText1"]; ?>
<hr/>
<?php echo $_LANG["LoginText2"]; ?>


</td>
</tr>
<tr>
		<td align="center" valign="middle">
		<!-- 
		<a href='index.php?&WORLD=OK&LANGUAGE=<?php print $_LANG["Lang"]; ?>'><img src='img/polimore.map.1.gif'  height="60" width="120" align="absmiddle" alt="<?php echo $_LANG["LoginZoom"]; ?>" title="<?php echo $_LANG["LoginZoom"]; ?>" border='1' /></a>
		&nbsp;&nbsp;<a href="http://www.download.com/MTBF-Calculator/3000-2064-10664539.html?part=dl-MTBFCalcu&subj=uo&tag=button" target="_blank"><img src="http://www.download.com/i/dl/button/anim_button.gif" alt="<?php echo $_LANG['LoginDownloadCom']; ?>" height="60" width="150" border="0" align="absmiddle" /></a>
		 -->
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
