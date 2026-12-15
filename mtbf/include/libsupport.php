<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<?php
	ConnectDb();		  	
	$str = "select * from Mtbf_User where (UID='".$_SESSION["USRID"]."')";
	$result1 = FetchDb($str);
	
	$organization = $result1["UCOMPANY"];
	$userid = $result1["UID"];
	$email = $result1["UIN"];
	$uname = $result1["UNAME"]." ".$result1["USIRNAME"];
	$name = $result1["UNAME"];
	$sirname = $result1["USIRNAME"];
	$telephone = $_POST["telephone"];
	$ip = $_SERVER['REMOTE_ADDR'];
	$error = -1;
	
	if(isset($_POST["controlkey"]))
	{
		$supportkey = rand(1000000000,9999999999);
	}
	else
	{
		$supportkey = rand(1000000000,9999999999);
	}
	
	if(isset($_POST["sendmysupport"]))
	{
		if($_POST["supporttext"] == "")
		{
			$error = 1;
			$message = $_LANG['Notice']['54'];
		}
		else
		{
			$supporttext = strip_tags($_POST["supporttext"]);
			if($supporttext == "")
			{
				$error = 1;
				$message = $_LANG['Notice']['54'];
			}
			else
			{
				$error = 0;
				$message = $_LANG['Notice']['55'];
			}
			
			$date = date("Y-m-d");
			$time = date("H:m:s");
			$controlkey = $_POST["controlkey"];
			$ORGID = $organizationid;
			$UID = $userid;
				
			$str = "select count(*) from Mtbf_Support where Text=\"".$supporttext."\" AND Date='".$date."' AND IP='".$ip."' AND UID='".$UID."'";
			$result3 = FetchDb($str);
			
			if($result3["count(*)"] == 0)
			{
				$str = "insert into Mtbf_Support (SupportKey, UID, Date, Time, Company, IP, Name, Sirname,  Email, Telephone, Text) 
				values ('".$supportkey."', '".$UID."', '".$date."', '".$time."', '".$organization."', '".$ip."', '".$name."', '".$sirname."', '".$email."',
				'".$telephone."', \"".$supporttext."\")";
				$result4 = QueryDb($str);

$mailtext = "Dear ".$name." ".$sirname.",\n\n".ConvertMysqlToHtmlDate($date, ".").", we have received your message with ".$supportkey." support number. If it really needed, we return back to you.\n 
========================================\nSUPPORT CENTER : MTBF \nMESSAGE ID : ".$supportkey."\nMESSAGE DETAIL :\n----------------------------------------\n".$supporttext."\n========================================
\n\nBest Regards\n\n\n\nSupport\nPolimore Team";
				
				
				mail($email, "Support Center (No:".$supportkey.")", $mailtext,
				"MIME-Version: 1.0\r\n"
				."Content-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Priority: 1\r\nX-MSMail-Priority: High\r\n"
				."From: support@mtbf.polimore.com\r\n"
				."Bcc: info@mtbf.polimore.com\r\n"
				."Reply-To: support@mtbf.polimore.com\r\n"
				."X-Mailer: PHP/"
				. phpversion()
				."\r\nX-originating-IP: ".$_SERVER["REMOTE_ADDR"]."\r\n");
								

				//print $mailtext;
				$error = 0;
				$message = $_LANG['Notice']['55'];
			}
			else
			{
				$error = 2;
				$message = $_LANG['Notice']['56'];
			}
		}
	}

?>
<form  method="POST" name="support" id="support">
      <table width="100%" border="0" class="FormWhite">
        <tr> 
          <td> 
            <fieldset>
            <legend><img src="<?php print $template; ?>wrench_orange.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG["SupportCenter"]; ?>" title="<?php print $_LANG["SupportCenter"]; ?>"> <strong><?php print $_LANG["SupportCenter"]; ?></strong></legend>
			<?php print $_LANG['Notice']['57']; ?><br/><br/>
				<table width="100%" border="0" class="FormWhite">
					<tr>
						<td valign="top" width="100"><?php print $_LANG["SupportNumber"]; ?> *</td>
						<td valign="top"><input name="sp" type="text" id="sp" disabled value="<?php print $supportkey; ?>" /></td>
					</tr>
					<tr>
						<td valign="top"><?php print $_LANG["Company"]; ?> *</td>
						<td valign="top"><input name="organizationname" type="text" id="organizationname" disabled value="<?php print $organization; ?>" /></td>
					</tr>
					<tr>
						<td valign="top"><?php print $_LANG["Name"]; ?> *</td>
						<td valign="top"><input name="uname" type="text" id="uname" disabled value="<?php print $uname; ?>" /></td>
					</tr>
					<tr>
						<td valign="top"><?php print $_LANG['emailAddress']; ?> *</td>
						<td valign="top"><input name="email" type="text" id="email" disabled value="<?php print $email; ?>" /></td>
					</tr>
					<tr>
						<td valign="top"><?php print $_LANG["Telephone"]; ?></td>
						<td valign="top"><input name="telphone" type="text" id="telephone" maxlength="31" /></td>
					</tr>
					<tr>
						<td valign="top"> <?php print $_LANG["Message"]; ?> *</td>
						<td valign="top"><textarea cols="40" rows="15" name="supporttext" wrap="virtual"></textarea></td>
					</tr>
					
					<?php 
						if($error == -1)
						{
							;
						}
						else if($error == 0)
						{
							print "<tr><td colspan=2' align='center' class='success1'>".$message."</td></tr>";
						}
						else if($error > 0)
						{
							print "<tr><td colspan=2' align='center' class='attension1'>".$message."</td></tr>";
						}
					?>
					<tr>
						<td colspan="2" align="center"><br/>
						<input name="controlkey" type="hidden" id="controlkey"  value="<?php print $supportkey; ?>" />
						<input name="sendmysupport" type="submit" id="sendmysupport"  value="<?php print $_LANG["SendMessage"]; ?>" />
						<input name="clearsupport" type="reset" id="clearsupport"  value="<?php print $_LANG["Clear"]; ?>" />
						</td>
					</tr>
				</table>
			</fieldset>
			</td>
        </tr>
      </table>
</form>
