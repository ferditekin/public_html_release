<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<script type="text/javascript">

function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) &amp;&amp; (node.type=="text"))  {return false;}
}

document.onkeypress = stopRKey;

</script>

<?php
$error = -1;
if(isset($_POST["Send"]))
{
	$_POST["Subject"] = strip_tags($_POST["Subject"]);
	$_POST["Message"] = strip_tags($_POST["Message"]);
	$error = 0;
	if($_POST["To"] == "")
	{
		$To = 0;
		$error = 1;
		$Msg = "Hata 1: Kime gidecegi belli olmayan mesaj";
	}
	else if($_SESSION["USRID"] == "")
	{
		$From = 0;
		$error = 2;
		$Msg = "Hata 2: Kimin gönderdiği belli olmayan mesaj";
	}
	else if($_POST["Subject"] == "")
	{
		$Subject = 0;
		$error = 3;
		$Msg = "Hata 3: Konu başlığı olmayan mesaj";
	}
	else if($_POST["Message"] == "")
	{
		$Message = 0;
		$error = 4;
		$Msg = "Hata 4: Mesaj metni olmayan mesaj";
	}
	else if($_POST["To"] == 0)
	{
		$Message = 0;
		$error = 5;
		$Msg = "Hata 5: Mesaj bölümü şimdilik kullanımınıza kapalı";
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
	}
	
	if($error == 0)
	{
		if($To < 0)
		{
			$query = "select * from Refund_User where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != '0')";
			$ResultL = FetchDb2($query);
			
			$j=0;
			while($j < $ResultL[0]["_count"])
			{
				$insertincoming = "insert into Refund_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$ResultL[$j]["UID"]."', 
				'".$ResultL[$j]["UID"]."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Receive')";
				QueryDb($insertincoming);
				
				$j++;
			}
			
			$insertgoing = "insert into Refund_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$_SESSION["USRID"]."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Send')";
			QueryDb($insertgoing);
			$Msg = "Mesajınız gönderildi.";
		}
		else
		{
			$insertgoing = "insert into Refund_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$_SESSION["USRID"]."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Send')";
			
			$insertincoming = "insert into Refund_Message (RID, UID, MTo, MFrom, MDate, MTime, Subject, Message, Box) values ('".$Reply."', '".$To."', 
			'".$To."', '".$From."', '".$Date."', '".$Time."', '".$Subject."', '".$Message."', 'Receive')";
			
			QueryDb($insertgoing);
			QueryDb($insertincoming);
			
			$Msg = "Mesajınız gönderildi.";
			
		}
	}
}
?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post" action="" >
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]; ?></strong></legend>
               
			  
						<fieldset>
                          <legend><strong>Mesaj</strong></legend>
                          
                          
              <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                <tr> 
                  <td><fieldset>
                          <legend><strong>Kime</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td> 
                                <?php 
								$query = "select * from Refund_User where ".UserLevelQueryMessage();
								ConnectDb();
								
								$Result = FetchDb2($query);
								if($Result[0]["_count"] > 0)
								{
									$i = 0;
									echo "<select name='To' id='To' >";
									while($i < $Result[0]["_count"])
									{
										if($Result[$i]["UID"] == $Result[$i]["ORGID"])
										{
											echo "<option value='-".$Result[$i]["UID"]."'>".$Result[$i]["UCOMPANY"]."</option>";
										}

										echo "<option value='".$Result[$i]["UID"]."'>".$Result[$i]["UNAME"]." ".$Result[$i]["USIRNAME"]."</option>";

										$i++;
									}
									echo "</select>";
								} 
								else
								{
									echo "Sistemde firma tanımlarınız eksik yapılmış yada herhangi bir firmaya bağlı değilsiniz.";
									echo '<input name="To" type="hidden" id="To" value="0" />';
								}
	  							?>
                              </td>
                            </tr>
                          </table>
                          </fieldset>
						  
						<fieldset>
                          <legend><strong>Konu Başlığı</strong></legend>
                          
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
                          
                    <legend><strong>Metin</strong></legend>
                          
                          <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                            <tr> 
                              <td> 
                                <?php 
									echo '<textarea name="Message" cols="50" rows="10" id="Message"></textarea>';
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
											echo '<tr><td style="background-color: #00FF00;">';
											echo $Msg;
											echo "</td></tr>";

										}
										else
										{
											echo '<tr><td style="background-color: #FF0000;">';
											echo $Msg;
											echo "</td></tr>";
										}
									}
	  							?>				
				<tr><td><br />
                                <?php
									echo '<input name="Reply" type="hidden" id="Reply" value="0" />'; 
									echo '<input name="Send" type="submit" id="Send" value="Gönder" />';
	  							?>				
				</td></tr>
              </table>
                          </fieldset>			
              </fieldset>
			</form>
			</td>
        </tr>
      </table>