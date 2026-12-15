<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;

if($_SESSION["USRID"] != 14 && $_SESSION["USRID"] != 25)
{
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
<?php
$ErrorCount = 0;
if(isset($_POST["Update"]))
{
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$CurrentID = str_replace(" ", "+",$_POST["CurrentID"]);
	$CurrentID = $xorCrypt->decrypt($CurrentID);
	
	$Title = $_POST["Title"];
	
	$Company = $_POST["Company"];
	$CompanyWebSite = $_POST["CompanyWebSite"];
	$StartDate = ConvertHtmlToMysqlDate($_POST["StartDate"]);
	$StartTime = $_POST["StartTime"];
	$EndDate = ConvertHtmlToMysqlDate($_POST["EndDate"]);
	$EndTime = $_POST["EndTime"];
	
	if($EndDate < $StartDate)$EndDate = $StartDate;
	
	$MessageText = $_POST["MessageText"];
	$addtext = strip_tags($MessageText);
	$addtext = strip_html_tags($addtext);
	$addtext = htmlentities($addtext, ENT_QUOTES);
	$MessageText = $addtext;
	
	if($Title == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = $_LANG['Notice']['111'];
	}
	else if($Company == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = $_LANG['Notice']['112'];
	}
	else if($CompanyWebSite == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = $_LANG['Notice']['113'];
	}
	else if($MessageText == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = $_LANG['Notice']['114'];
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = $_LANG['Notice']['115'];
		
		$sql = "update Mtbf_Eventboard set Title=\"".$Title."\", StartDate=\"".$StartDate."\", StartTime=\"".$StartTime."\", EndDate=\"".$EndDate."\", 
		EndTime=\"".$EndTime."\", CompanyName=\"".$Company."\", CompanySite=\"".$CompanyWebSite."\", InvitationMessage=\"".$MessageText."\" 
		where ID=\"".$CurrentID."\" AND UserID=\"".$_SESSION["USRID"]."\"";
		$ResultUpdate = QueryDb($sql);
		
		$ResultEvent = NULL;
		$sql = "select StartDate, EndDate from Mtbf_Eventboard where UserID='".$_SESSION["USRID"]."' AND ID='".$CurrentID."'";
		$ResultEvent = FetchDb($sql);
		
		if($ResultEvent["StartDate"] == "0000-00-00")
		{
			$sql = "update Mtbf_Eventboard set StartDate=\"".$ResultEvent["EndDate"]."\", EndDate=\"".$ResultEvent["EndDate"]."\" 
			where ID=\"".$CurrentID."\" AND UserID=\"".$_SESSION["USRID"]."\"";
			$ResultUpdate = QueryDb($sql);
		}
		else if($ResultEvent["EndDate"] == "0000-00-00")
		{
			$sql = "update Mtbf_Eventboard set StartDate=\"".$ResultEvent["StartDate"]."\", EndDate=\"".$ResultEvent["StartDate"]."\" 
			where ID=\"".$CurrentID."\" AND UserID=\"".$_SESSION["USRID"]."\"";
			$ResultUpdate = QueryDb($sql);
		}
	}
}
else if(isset($_POST["Create"]))
{
	$Title = $_POST["Title"];
	
	$Company = $_POST["Company"];
	$CompanyWebSite = $_POST["CompanyWebSite"];
	$StartDate = ConvertHtmlToMysqlDate($_POST["StartDate"]);
	$StartTime = $_POST["StartTime"];
	$EndDate = ConvertHtmlToMysqlDate($_POST["EndDate"]);
	$EndTime = $_POST["EndTime"];
	
	if($EndDate < $StartDate)$EndDate = $StartDate;
	
	$MessageText = $_POST["MessageText"];
	$addtext = strip_tags($MessageText);
	$addtext = strip_html_tags($addtext);
	$addtext = htmlentities($addtext, ENT_QUOTES);
	$MessageText = $addtext;
	
	if($Title == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = $_LANG['Notice']['111'];
	}
	else if($Company == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = $_LANG['Notice']['112'];
	}
	else if($CompanyWebSite == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = $_LANG['Notice']['113'];
	}
	else if($MessageText == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = $_LANG['Notice']['114'];
	}
	else
	{
		$ErrorCount = -2;
		$ErrorMessage = $_LANG['Notice']['116'];
		
		$sql = "select ORGID, UID from Mtbf_User where UID='".$_SESSION["USRID"]."'";
		$ResultGonderenKisi = FetchDb($sql);
		$EventControl = rand(1000000,9999999); //EventControl
		
		$sql = "insert into Mtbf_Eventboard (`UserID` , `GroupID` , `Title` , `StartDate` , `StartTime` , `EndDate` , `EndTime` , `CompanyName` , `CompanySite` , `InvitationMessage` , `EventControl`) 
		values (\"".$ResultGonderenKisi["UID"]."\", \"".$ResultGonderenKisi["ORGID"]."\", \"".$Title."\", \"".$StartDate."\", \"".$StartTime."\", \"".$EndDate."\", 
		\"".$EndTime."\", \"".$Company."\", \"".$CompanyWebSite."\", \"".$MessageText."\", \"".$EventControl."\") ";
		$ResultUpdate = QueryDb($sql);
		
		$ResultEvent = NULL;
		$sql = "select StartDate, EndDate from Mtbf_Eventboard where UserID='".$_SESSION["USRID"]."' AND EventControl='".$EventControl."'";
		$ResultEvent = FetchDb($sql);
		
		if($ResultEvent["StartDate"] == "0000-00-00")
		{
			$sql = "update Mtbf_Eventboard set StartDate=\"".$ResultEvent["EndDate"]."\", EndDate=\"".$ResultEvent["EndDate"]."\" 
			where ID=\"".$CurrentID."\" AND UserID=\"".$_SESSION["USRID"]."\"";
			$ResultUpdate = QueryDb($sql);
		}
		else if($ResultEvent["EndDate"] == "0000-00-00")
		{
			$sql = "update Mtbf_Eventboard set StartDate=\"".$ResultEvent["StartDate"]."\", EndDate=\"".$ResultEvent["StartDate"]."\" 
			where ID=\"".$CurrentID."\" AND UserID=\"".$_SESSION["USRID"]."\"";
			$ResultUpdate = QueryDb($sql);
		}
	}
}


if(isset($_GET["REID"]))
{
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$REID = str_replace(" ", "+",$_GET["REID"]);
	$REID = $xorCrypt->decrypt($REID);
	
	$query = "select * from Mtbf_Eventboard where (ID='".$REID."')";
	$ResultQE = FetchDb($query);
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$template.'calendar_view_day.gif" align="absmiddle" title="'.$_LANG["Eventboard"].'" alt="'.$_LANG["Eventboard"].'" /> '; ?><?php print $_LANG["Eventboard"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr> 
                <td>
				<?php echo "<h1>".html_entity_decode($ResultQE["Title"], ENT_QUOTES)."</h1>"; ?>
				
				<table width="100%"><tr valign="top"><td>
				<span class="Eventboard"><?php echo ConvertMysqlToHtmlDate($ResultQE["StartDate"], ".")." "; ?></span> <?php echo $ResultQE["StartTime"]; ?>
				<br/>
				<span class="Eventboard"><?php echo ConvertMysqlToHtmlDate($ResultQE["EndDate"], ".")." "; ?></span> <?php echo $ResultQE["EndTime"]; ?>
				
				</td><td>
				
				<strong><?php print $_LANG["From"]; ?>:</strong>
                <?php
					$sql = "select UNAME, ORGID, UID from Mtbf_User where UID='".$ResultQE["UserID"]."'";
					$ResultGonderenKisi = FetchDb($sql);
				
					$sql = "select Name from Mtbf_Group where ORGID='".$ResultGonderenKisi["ORGID"]."'";
					$ResultGonderenGrup = FetchDb($sql);
					
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["USRID"]);
					$To = $xorCrypt->encrypt($ResultQE["UserID"]);
				echo '<a class="table_a_ttext1lb" href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MCOMPOSE=OK&REPLAY='.$To.'" title="'.$_LANG["SendNewMessage"].'">'.$ResultGonderenGrup["Name"].' : '.$ResultGonderenKisi["UNAME"].' <img src="'.$template.'comment_edit.gif" width="16" height="16" border="0" alt="'.$_LANG["Replay"].' >> '.$ResultGonderenGrup["Name"].' : '.$ResultGonderenKisi["UNAME"].'" title="'.$_LANG["Replay"].' >> '.$ResultGonderenGrup["Name"].' : '.$ResultGonderenKisi["UNAME"].'"></a>';
                //echo $ResultGonderenGrup["Name"]." : ".$ResultGonderenKisi["UNAME"]; 
                ?>
                <br/>
                <?php echo "<strong>".$_LANG["CompanyName"].":</strong> ".$ResultQE["CompanyName"]; ?><br/>
                <?php echo "<strong>".$_LANG["CompanyWebSite"].":</strong> ".$ResultQE["CompanySite"]; ?><br/>
				
				</td></tr></table>
				<?php
				$Metin = "<hr/><br/>".str_replace("\n", "<br/>", html_entity_decode($ResultQE["InvitationMessage"], ENT_QUOTES));
				echo $Metin."<br/><br/><br/><br/><br/><br/>";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&EVENTBOARD=OK";
				?>
				
				<?php
				if($ErrorCount == 0)
				{
					;
				}
				else if($ErrorCount > 0)
				{
					print "<table width='100%'><tr><td class='attension1'>".$ErrorMessage."</td></tr></table><br/>";
				}
				else
				{
					print "<table width='100%'><tr><td class='success1'>".$ErrorMessage."</td></tr></table><br/>";
				}
				?>
				
				<form method="POST" action="<?php print $Action; ?>" >
					<input type="submit" value="<?php print $_LANG["Eventboard"]; ?>" name="<?php print $_LANG["Eventboard"]; ?>">
				</form>

				</td>
              </tr>
            </table>
          </fieldset>
          </td></tr></table>
<?php
}
else if(isset($_GET["DEID"]))
{
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$DEID = str_replace(" ", "+",$_GET["DEID"]);
	$DEID = $xorCrypt->decrypt($DEID);
	
	$query = "delete from Mtbf_Eventboard where (ID='".$DEID."' AND UserID='".$_SESSION["USRID"]."')";
	QueryDb($query);
}
?>

<?php
if(!isset($_GET["REID"]))
{
?>
<script type="text/javascript">
var rowVisible = true;
function toggleDisplay(tbl) {
   var tblRows = tbl.rows;
   for (i = 0; i < tblRows.length; i++)
   {
      if (tblRows[i].className != "CreateEventboardHead")
      {
         tblRows[i].style.display = (rowVisible) ? "none" : "";
      }
   }
   rowVisible = !rowVisible;
}
</script>

<table id="theTable" border="0" width="100%">
   <tr class="CreateEventboardHead">
      <td><?php print $_LANG["CreateEvent"]; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
		<?php
			if($ErrorCount == 0)
			{
				;
			}
			else if($ErrorCount > 0)
			{
				print "<table width='100%'><tr><td class='attension1'>".$ErrorMessage."</td></tr></table><br/>";
			}
			else
			{
				print "<table width='100%'><tr><td class='success1'>".$ErrorMessage."</td></tr></table><br/>";
			}
		?>
      
      </td>
   </tr>
   <tr>
      <td class="CreateEventboardBody">
      
		<?php
		if(isset($_GET["EEID"]))
		{
			echo '<script type="text/javascript">
			toggleDisplay(document.getElementById(\'theTable\'));
			</script>';
			
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$EEID = str_replace(" ", "+",$_GET["EEID"]);
			$EEID = $xorCrypt->decrypt($EEID);
	
			$sql = "select * from Mtbf_Eventboard where UserID='".$_SESSION["USRID"]."' AND ID='".$EEID."'";
			$ResultEvent = FetchDb($sql);
			
			$Title = $ResultEvent["Title"];
			$Company = $ResultEvent["CompanyName"];
			$CompanyWebSite = $ResultEvent["CompanySite"];
			$StartDate = ConvertMysqlToHtmlDate($ResultEvent["StartDate"], ".");
			$StartTime = $ResultEvent["StartTime"];
			$EndDate = ConvertMysqlToHtmlDate($ResultEvent["EndDate"], ".");
			$EndTime = $ResultEvent["EndTime"];
			$MessageText = $ResultEvent["InvitationMessage"];
			
			
			
			if($ResultEvent["ID"] != "")
			{
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["ID"]);
				$EditButton = "Update";
				$SubmitButton = "Update";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&EVENTBOARD=OK&REID=".$CurrentID;
			}
			else
			{
				$CurrentID = 0; $EditButton = "Create";
				$SubmitButton = "Create";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&EVENTBOARD=OK";
			}
		}
		else
		{
			$sql = "select UNAME, ORGID, UID, UCOMPANY, UCOMPANYSITE from Mtbf_User where UID='".$_SESSION["USRID"]."'";
			$ResultGonderenKisi = FetchDb($sql);

			$Title = "";
			$Company = $ResultGonderenKisi["UCOMPANY"];
			$CompanyWebSite = $ResultGonderenKisi["UCOMPANYSITE"];
			$StartDate = date("d.m.Y");
			$StartTime = date("H:m:s");
			$EndDate = date("d.m.Y");
			$EndTime = date("H:m:s");
			$MessageText = $ResultEvent["InvitationMessage"];
			$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&EVENTBOARD=OK";
			$EditButton = "Create";
			$SubmitButton = "Create";
		}
		?>
	  <form method="POST" action="<?php print $Action; ?>" >
      <table>
      <tr>
      <td><?php print $_LANG["Title"]; ?>:</td>
      <td><input type="text" value="<?php print $Title; ?>" name="Title"></td>
      </tr>
      <tr>
      <td><?php print $_LANG["CompanyName"]; ?>:</td>
      <td><input type="text" value="<?php print $Company; ?>" name="Company"></td>
      </tr>
      <tr>
      <td><?php print $_LANG["CompanyWebSite"]; ?>:</td>
      <td><input type="text" value="<?php print $CompanyWebSite; ?>" name="CompanyWebSite"></td>
      </tr>
      <tr>
      <td><?php print $_LANG["StartDate"]; ?> - <?php print $_LANG["StartTime"]; ?>:</td>
      <td><input type="text" value="<?php print $StartDate; ?>" name="StartDate"> - <input type="text" value="<?php print $StartTime; ?>" name="StartTime"></td>
      </tr>
      <tr>
      <td><?php print $_LANG["EndDate"]; ?> - <?php print $_LANG["EndTime"]; ?>:</td>
      <td><input type="text" value="<?php print $EndDate; ?>" name="EndDate"> - <input type="text" value="<?php print $EndTime; ?>" name="EndTime"></td>
      </tr>
      <tr>
      <td><?php print $_LANG["Text"]; ?>:</td>
      <td><textarea rows="4" cols="80" name="MessageText"><?php print html_entity_decode($MessageText, ENT_QUOTES); ?></textarea>
      <input type="hidden" value="<?php print $CurrentID; ?>" name="CurrentID">
      <input type="hidden" value="OK" name="<?php print $SubmitButton; ?>">
      </td>
      </tr>
      <tr>
      <td colspan="2" align="center"><input type="submit" value="<?php print $EditButton; ?>" name="AddEvent"></td>
      </tr>
      </table>
      </form>
      
      </td>
   </tr>
</table>

<script type="text/javascript">
	toggleDisplay(document.getElementById('theTable'));
</script><br/>




	<?php 
		// BEGIN BENİM GELEN MESAJLARI
		$querym = "select * from Mtbf_Eventboard where (UserID='".$_SESSION["USRID"]."') order by StartDate ASC";
		$ResultM = FetchDb2($querym);
		// END BENİM GELEN MESAJLARI
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$template.'calendar_view_month.gif" align="absmiddle" title="'.$_LANG["MyCompanyEvent"].'" alt="'.$_LANG["MyCompanyEvent"].'" /> '; ?><?php print $_LANG["MyCompanyEvent"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong><?php print $_LANG["Status"]; ?></strong></td>
                <td><strong><?php print $_LANG["CompanyName"]; ?></strong></td>
                <td><strong><?php print $_LANG["Title"]; ?></strong></td>
                <td><strong><?php print $_LANG["StartDate"]; ?></strong></td>
                <td><strong><?php print $_LANG["EndDate"]; ?></strong></td>
                <td><strong><?php print $_LANG["Delete"]; ?></strong></td>
                <td><strong><?php print $_LANG["Edit"]; ?></strong></td>
                <td><strong><?php print $_LANG["Read"]; ?></strong></td>
              </tr>
              <?php
              
              $nowdate = date("Y-m-d");
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr bgcolor="#DDDDDD">';
					else echo '<tr>';
					
					if($nowdate > $ResultM[$i]["EndDate"])echo "<td>"." ".$_LANG['Pass']." "."</td>";
					else if($nowdate >= $ResultM[$i]["StartDate"] AND $nowdate <= $ResultM[$i]["EndDate"])echo "<td>"." ".$_LANG['Now']." "."</td>";
					else echo "<td>"." ".$_LANG['Future']." "."</td>";
					
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["ID"]);
					
					echo "
					<td>".$ResultM[$i]["CompanyName"]."</td>
					<td>".$ResultM[$i]["Title"]."</td>
					<td>".ConvertMysqlToHtmlDate($ResultM[$i]["StartDate"], ".")."</td>
					<td>".ConvertMysqlToHtmlDate($ResultM[$i]["EndDate"], ".")."</td>";
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK&DEID='.$EID.'"><img src="'.$template.'calendar_delete.gif" width="16" height="16" border="0" alt="'.$_LANG["Delete"].' >> '.$ResultM[$i]["Title"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["Title"].'"></a></td>';
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK&EEID='.$EID.'"><img src="'.$template.'calendar_edit.gif" width="16" height="16" border="0" alt="'.$_LANG["Edit"].' >> '.$ResultM[$i]["Title"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["Title"].'"></a></td>';
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK&REID='.$EID.'"><img src="'.$template.'calendar_view_day.gif" width="16" height="16" border="0" alt="'.$_LANG["Read"].' >> '.$ResultM[$i]["Title"].'" title="'.$_LANG["Read"].' >> '.$ResultM[$i]["Title"].'"></a></td>';

					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
          </fieldset>
	<?php
		// BEGIN DİĞERLERİNİN GELEN MESAJLARI
		$ResultM = NULL;
		$nowdated = date("d");
		$nowdatem = date("m");
		$nowdateY = date("Y");
		$nowdate = date("Y-m-d");
		
		if(($nowdatem+0) == 13){ $nowdatem = 1; $nowdateY = $nowdateY + 1; }
		else { $nowdatem = $nowdatem + 1; }
		
		if($nowdatem < 10)$nowdatem = "0".$nowdatem;
		
		$nowdate2 = $nowdateY."-".$nowdatem."-".$nowdated;
		
		$querym = "select * from Mtbf_Eventboard where (UserID !='".$_SESSION["USRID"]."' AND ((StartDate >= '".$nowdate."' AND StartDate <= '".$nowdate2."') OR (EndDate >= '".$nowdate."' AND EndDate <= '".$nowdate2."') )) order by StartDate ASC";
		$ResultM = FetchDb2($querym);
		// END DİĞERLERİNİN GELEN MESAJLARI
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$template.'calendar_view_month.gif" align="absmiddle" title="'.$_LANG["OtherCompanyEvent"].'" alt="'.$_LANG["OtherCompanyEvent"].'" /> '; ?><?php print $_LANG["OtherCompanyEvent"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong><?php print $_LANG["Status"]; ?></strong></td>
                <td><strong><?php print $_LANG["CompanyName"]; ?></strong></td>
                <td><strong><?php print $_LANG["Title"]; ?></strong></td>
                <td><strong><?php print $_LANG["StartDate"]; ?></strong></td>
                <td><strong><?php print $_LANG["EndDate"]; ?></strong></td>
                <td><strong><?php print $_LANG["Read"]; ?></strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr bgcolor="#DDDDDD">';
					else echo '<tr>';
					
					if($nowdate >= $ResultM[$i]["StartDate"])echo "<td>"." ".$_LANG['Now']." "."</td>";
					else echo "<td>"." ".$_LANG['Future']." "."</td>";
					
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["ID"]);
					
					echo "
					<td>".$ResultM[$i]["CompanyName"]."</td>
					<td>".$ResultM[$i]["Title"]."</td>
					<td>".ConvertMysqlToHtmlDate($ResultM[$i]["StartDate"], ".")."</td>
					<td>".ConvertMysqlToHtmlDate($ResultM[$i]["EndDate"], ".")."</td>";
					echo '<td><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK&REID='.$EID.'"><img src="'.$template.'calendar_view_day.gif" width="16" height="16" border="0" alt="'.$_LANG["Read"].' >> '.$ResultM[$i]["Title"].'" title="'.$_LANG["Read"].' >> '.$ResultM[$i]["Title"].'"></a></td>';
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
}
else
print "Access denied.";
?>
