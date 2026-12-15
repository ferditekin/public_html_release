<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<?php
$error = -1;
if(isset($_POST["Send"]))
{
	$_POST["Subject"] = strip_tags($_POST["Subject"]);
	$_POST["Message"] = strip_tags($_POST["Message"]);
	
	$error = 0;
	if($_POST["To"] == '0')
	{
		$To = 0;
		$error = 1;
		$Msg = $_LANG['Notice']['92'];
	}
	else if($_SESSION["USRID"] == "")
	{
		$From = 0;
		$error = 2;
		$Msg = $_LANG['Notice']['93'];
	}
	else if($_POST["Subject"] == "")
	{
		$Subject = 0;
		$error = 3;
		$Msg = $_LANG['Notice']['94'];
	}
	else if($_POST["Message"] == "")
	{
		$Message = 0;
		$error = 4;
		$Msg = $_LANG['Notice']['95'];
	}
	else
	{
		$Reply = $_POST["Reply"];
		$To = $_POST["To"];
		$From = $_SESSION["USRID"];
		$Subject = strip_tags($_POST["Subject"]);
		$Message = strip_tags($_POST["Message"]);
		$Date = date("Y-m-d");
		$Time = date("H:m:s");

		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["USRID"]);
		$To = $xorCrypt->decrypt($To);
	}
	
	if($error == 0)
	{
		if($To < 0)
		{
			$query = "select ORGID, List from Mtbf_Group where ORGID='".($To*-1)."'";
			$ResultL = FetchDb($query);
			$MailUser = "";
			
			$temp = explode(",",$ResultL["List"]);
			
			foreach($temp as $key => $value)
			{
				if($value != "")
				{
					$insertincoming = "insert into Mtbf_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$value."', 
					'".$value."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Receive')";
					QueryDb($insertincoming);
					
					$sql = "select UIN from Mtbf_User where UID='".$value."'";
					$ResultMail = FetchDb($sql);
					$MailUser .= $ResultMail["UIN"].", ";
				}
			}
			
			$insertgoing = "insert into Mtbf_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$_SESSION["USRID"]."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Send')";
			QueryDb($insertgoing);
			$Msg = $_LANG['Notice']['96'];
		}
		else
		{
			$insertgoing = "insert into Mtbf_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$_SESSION["USRID"]."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Send')";
			
			$insertincoming = "insert into Mtbf_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$To."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Receive')";
			
			QueryDb($insertgoing);
			QueryDb($insertincoming);

			$sql = "select UIN from Mtbf_User where UID='".$To."'";
			$ResultMail = FetchDb($sql);
			$MailUser .= $ResultMail["UIN"].", ";
			
			$Msg = $_LANG['Notice']['96'];
		}
		
		if($MailUser != "")
		{
			$sql = "select UNAME, ORGID from Mtbf_User where UID='".$_SESSION["USRID"]."'";
			$ResultOwner = FetchDb($sql);
			$sql = "select Name from Mtbf_Group where ORGID='".$ResultOwner["ORGID"]."'";
			$ResultGroup = FetchDb($sql);
			$MailUser .= " info@mtbf.polimore.com";
			$mailsubject = "Message (MTBF Calculator)";
$mailtext =
$ResultGroup["Name"].' : '.$ResultOwner["UNAME"].' sent a new message to you. Check your message box, please.

Secure message delivery report.

Info MTBF
Polimore Team
';
mail("info@polimore.com", $mailsubject, $mailtext,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: ".$MailUser."\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());
		}
	}
}

if($_SESSION["USRID"] != 14 && $_SESSION["USRID"] != 25)
{
?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post">
              <fieldset>
              <legend><strong><?php print '<img src="'.$template.'email_edit.gif" align="absmiddle" title="'.$_LANG["ComposeNewMessage"].'" alt="'.$_LANG["ComposeNewMessage"].'" /> '; ?><?php echo $_LANG["ComposeNewMessage"]; ?></strong></legend>
               
			  
						<fieldset>
                          <legend><strong><?php print $_LANG["Message"]; ?></strong></legend>
                          
                          
              <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                <tr> 
                  <td><fieldset>
                          <legend><strong><?php print $_LANG["To"]; ?></strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td> 
    <?php 

    ConnectDb();
	//MAILLIST BEGIN
	$query = "select ORGID, Name, List from Mtbf_Group where 1 order by Name";
	$ResultList = QueryDb($query);
	
	
	if(isset($_GET["REPLAY"]))
	{
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["USRID"]);
		$_GET["REPLAY"] = str_replace(" ", "+",$_GET["REPLAY"]);
		$replayid = $xorCrypt->decrypt($_GET["REPLAY"]);
	}
	else $replayid = 0;
	
	
	print "<select name='To' id='To' >\n";
	if($replayid == 0)print "<option selected value='0'>"."Select group or individual recipients"."</option>\n";
	else print "<option value='0'>".$_LANG['Notice']['97']."</option>\n";
	while($Row = mysql_fetch_assoc($ResultList))
	{
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["USRID"]);
		$cryid = $xorCrypt->encrypt(($Row["ORGID"]*-1));
		
		if($replayid == ($Row["ORGID"]*-1))print "<option selected value='".$cryid."'>".$Row["Name"]."</option>\n";
		else print "<option value='".$cryid."'>".$Row["Name"]."</option>\n";
		$temp = explode(",",$Row["List"]);
		foreach($temp as $key => $value)
		{
			if($value != '')
			{
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["USRID"]);
				$cryid = $xorCrypt->encrypt($value);
				
				$query = "select UID, UNAME from Mtbf_User where UID='".$value."'";
				$ResultUser = FetchDb($query);
				if($replayid == $value)print "<option selected value='".$cryid."'> ˙ ".$ResultUser["UNAME"]."</option>\n";
				else print "<option value='".$cryid."'> ˙ ".$ResultUser["UNAME"]."</option>\n";
			}
		}
		
	}
	echo "</select>\n";
	//MAILLIST BEGIN
	
	?>
                              </td>
                            </tr>
                          </table>
                          </fieldset>
						  
						<fieldset>
                          <legend><strong><?php print $_LANG["Subject"]; ?></strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0"  >
                            <tr> 
                              <td> 
                                <?php 
									echo '<input name="Subject" type="text" id="Subject" maxlength="50"  size="50" value="" />';
	  							?>
                              </td>
                            </tr>
                          </table>
                          </fieldset>						  

					<fieldset>
                          
                    <legend><strong><?php print $_LANG["MessageText"]; ?></strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td> 
                                <?php 
									echo '<textarea name="Message" cols="90" rows="10" id="Message"></textarea>';
	  							?>
                              </td>
                            </tr>
                          </table>
                          </fieldset>
  
						  </td>
                </tr>
                                <?php 
									if($error >= 0)
									{
										if($error == 0)
										{
											echo "<tr><td bgcolor='#00FF00'>";
											echo $Msg;
											echo "</td></tr>";

										}
										else
										{
											echo "<tr><td bgcolor='#FF0000'>";
											echo $Msg;
											echo "</td></tr>";
										}
									}
	  							?>				
				<tr><td><br/>
                                <?php
									echo '<input name="Reply" type="hidden" id="Reply" value="0" />'; 
									echo '<input name="Send" type="submit" id="Send" value="'.$_LANG["SendNewMessage"].'" />';
	  							?>				
				</td></tr>
              </table>
                          </fieldset>			
              </fieldset>
			</form>
			</td>
        </tr>
      </table>
<?php
}
else
print "Access denied.";
?>
