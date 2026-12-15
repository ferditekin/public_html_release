<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;

if($_SESSION["USRID"] != 14 && $_SESSION["USRID"] != 25)
{
?>
<?php
	$query = "select * from Mtbf_User where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0)";
	ConnectDb();
	$error = -1;
	$Result = FetchDb2($query);
	if($Result[0]["_count"] > 0)
	{
		$ULIST[0]["Name"] = "";
		$i = 0;
		while($i < $Result[0]["_count"])
		{
			if($Result[$i]["UID"] == $Result[$i]["ORGID"])
			{
				$ULIST["-".$Result[$i]["UID"]]["Name"] = $Result[$i]["UCOMPANY"];
			}
			$ULIST[$Result[$i]["UID"]]["Name"] = $Result[$i]["UNAME"]." ".$Result[$i]["USIRNAME"];
			$i++;
		}
	}
?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
<?php
if(isset($_GET["MID"]))
{
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["USRID"]);
	$MID = str_replace(" ", "+",$_GET["MID"]);
	$MID = $xorCrypt->decrypt($MID);
	
	$query = "select * from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND ID='".$MID."')";
	$ResultQM = FetchDb($query);

if($ResultQM["Readed"] == 0)
{
	$query = "update Mtbf_Message set Readed='1' where ID='".$ResultQM["ID"]."'";
	QueryDb($query);
}
?>
			<fieldset>                    
                  <legend><strong><?php print '<img src="'.$template.'email_go.gif" align="absmiddle" title="'.$_LANG["MessageOutbox"].'" alt="'.$_LANG["MessageOutbox"].'" /> '; ?><?php print $_LANG["MessageOutbox"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr> 
                <td><strong><?php print $_LANG["From"]; ?>:</strong>
                <?php
					$sql = "select UNAME, ORGID, UID from Mtbf_User where UID='".$ResultQM["MFrom"]."'";
					$ResultGonderenKisi = FetchDb($sql);
					
					$sql = "select Name from Mtbf_Group where ORGID='".$ResultGonderenKisi["ORGID"]."'";
					$ResultGonderenGrup = FetchDb($sql);
					
                echo $ResultGonderenGrup["Name"]." : ".$ResultGonderenKisi["UNAME"]; ?><br/>
				<strong><?php print $_LANG["To"]; ?>:</strong>
                <?php
				if($ResultQM["MTo"] < 0)
				{
					$sql = "select Name from Mtbf_Group where ORGID='".($ResultQM["MTo"]*-1)."'";
					$ResultGonderenGrup = FetchDb($sql);
					
					echo $ResultGonderenGrup["Name"]."<br/>";
				}
				else
				{
					$sql = "select UNAME, ORGID, UID from Mtbf_User where UID='".$ResultQM["MTo"]."'";
					$ResultGonderenKisi = FetchDb($sql);
					
					$sql = "select Name from Mtbf_Group where ORGID='".$ResultGonderenKisi["ORGID"]."'";
					$ResultGonderenGrup = FetchDb($sql);
					
					echo $ResultGonderenGrup["Name"]." : ".$ResultGonderenKisi["UNAME"]."<br/>";
				}
				?>
				<strong><?php print $_LANG["Date"]; ?>:</strong>
				<?php echo ConvertMysqlToHtmlDate($ResultQM["MDate"], ".")." ".$ResultQM["MTime"]; ?><br/>
				<strong><?php print $_LANG["Subject"]; ?>:</strong>
				<?php echo $ResultQM["Subject"]; ?><br/><br/>
				<?php
				$Metin = str_replace("\n", "<br/>", $ResultQM["Message"]);
				echo $Metin."<br/><br/>"; 
				?><br/>
				</td>
              </tr>
            </table>
                          </fieldset>
<?php
}
else if(isset($_GET["DID"]))
{
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["USRID"]);
	$DID = str_replace(" ", "+",$_GET["DID"]);
	$DID = $xorCrypt->decrypt($DID);
	
	$query = "update Mtbf_Message set Box='Deleted' where (ID='".$DID."' AND UID='".$_SESSION["USRID"]."')";
	QueryDb($query);
}
?>

	<?php 
		// BEGIN GELEN MESAJLAR
		$querym = "select * from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send') order by ID DESC";
		$ResultM = FetchDb2($querym);
		// END GELEN MESAJLAR
	?>

		<fieldset>                    
                  <legend><strong><?php print '<img src="'.$template.'email_go.gif" align="absmiddle" title="'.$_LANG["MessageOutbox"].'" alt="'.$_LANG["MessageOutbox"].'" /> '; ?><?php print $_LANG["MessageOutbox"]; ?></strong></legend>

            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr class="tdtree1"> 
                <td><strong><?php print $_LANG["Status"]; ?></strong></td>
                <td><strong><?php print $_LANG["To"]; ?></strong></td>
                <td><strong><?php print $_LANG["Subject"]; ?></strong></td>
                <td><strong><?php print $_LANG["Date"]; ?></strong></td>
                <td><strong><?php print $_LANG["Delete"]; ?></strong></td>
                <td><strong><?php print $_LANG["Replay"]; ?></strong></td>
                <td><strong><?php print $_LANG["Read"]; ?></strong></td>
              </tr>
              <?php
			  	$qouta = 50;
				if($ResultM[0]["_count"] > $qouta)
				{
					$query = "select * from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send') order by ID DESC limit ".$qouta.",1";
					$ResultD = FetchDbl($query);
					$query = "delete from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send' AND ID < ".$ResultD["ID"].")";
					QueryDb($query);
				}

			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
			  		if($ResultM[$i]["Readed"] != 0)echo '<tr>';
					else echo '<tr bgcolor="#DDDDDD">';
					
					$QMessage = utf8_substr($ResultM[$i]["Message"],0,50);
					
					if($ResultM[$i]["Readed"] == 0)echo '<td><img src="'.$template.'mail.send.gif" width="16" height="16" alt="'.$_LANG["Unread"].'" title="'.$_LANG["Unread"].'"></td>';
					else echo '<td><img src="'.$template.'mail.read.black.gif" width="16" height="16" alt="'.$_LANG["Readed"].'" title="'.$_LANG["Readed"].'"></td>';
					
					if($ResultM[$i]["MTo"] < 0)
					{
						$sql = "select Name from Mtbf_Group where ORGID='".($ResultM[$i]["MTo"]*-1)."'";
						$ResultGonderenGrup = FetchDb($sql);
						
						$alici = $ResultGonderenGrup["Name"];
					}
					else
					{
						$sql = "select UNAME, ORGID, UID from Mtbf_User where UID='".$ResultM[$i]["MTo"]."'";
						$ResultGonderenKisi = FetchDb($sql);
							
						$sql = "select Name from Mtbf_Group where ORGID='".$ResultGonderenKisi["ORGID"]."'";
						$ResultGonderenGrup = FetchDb($sql);
						
						$alici = $ResultGonderenGrup["Name"]." : ".$ResultGonderenKisi["UNAME"];
					}
					
					echo '<td>'.$alici.'</td>';

					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["USRID"]);
					$To = $xorCrypt->encrypt($ResultM[$i]["MTo"]);

					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["USRID"]);
					$DID = $xorCrypt->encrypt($ResultM[$i]["ID"]);
					
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["USRID"]);
					$MID = $xorCrypt->encrypt($ResultM[$i]["ID"]);
					
					if(strlen($ResultM[$i]["Subject"]) > 30)$Sub = utf8_substr($ResultM[$i]["Subject"], 0, 27)."...";
					else $Sub = $ResultM[$i]["Subject"];
					echo '<td>'.$Sub.'</td>';
					echo '<td>'.ConvertMysqlToHtmlDate($ResultM[$i]["MDate"], ".").' '.$ResultM[$i]["MTime"].'</td>';
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MOUTBOX&DID='.$DID.'"><img src="'.$template.'16-em-cross.gif" width="16" height="16" border="0" alt="'.$_LANG["Delete"].' >> '.$QMessage.'" title="'.$_LANG["Delete"].' >> '.$QMessage.'"></a></td>';
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MCOMPOSE&REPLAY='.$To.'"><img src="'.$template.'comment_edit.gif" width="16" height="16" border="0" alt="'.$_LANG["Replay"].' >> '.$QMessage.'" title="'.$_LANG["Replay"].' >> '.$QMessage.'"></a></td>';
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MOUTBOX&MID='.$MID.'"><img src="'.$template.'newspaper_go.gif" width="16" height="16" border="0" alt="'.$_LANG["Read"].' >> '.$QMessage.'" title="'.$_LANG["Read"].' >> '.$QMessage.'"></a></td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
                          </fieldset>	

			</td>
        </tr>
      </table>
<?php
}
else
print "Access denied.";
?>
