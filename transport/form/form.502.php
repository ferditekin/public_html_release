<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
			if($_SESSION["ORGID"] != "" AND ($_SESSION["ORGID"] == $_SESSION["USRID"]
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management"))
			{
				if(isset($_POST["ID"]))
				{
					if(isset($_POST["SubmitUserAccept"]))
					{
						$query = "select * from Mtbf_User where (UID='".$_SESSION["ORGID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
						$Result1 = FetchDb($query);
						$query = "update Mtbf_User set UIS='".$_SESSION["ORGID"]."', UIL='Single', ORGID='".$_SESSION["ORGID"]."', UCOMPANY='".$Result1["UCOMPANY"]."' where (UID='".$_POST["ID"]."' AND ORGID='0')";
						$Result = QueryDb($query);
						$query = "update Transport_Passenger set ORGID='".$_SESSION["ORGID"]."' where (USERID='".$_POST["ID"]."' AND ORGID='0')";
						$Result = QueryDb($query);
						$query = "update Transport_Payment set ORGID='".$_SESSION["ORGID"]."' where (UID='".$_POST["ID"]."' AND ORGID='0')";
						$Result = QueryDb($query);
					}
					else if(isset($_POST["SubmitUserCancel"]))
					{
						$query = "update Mtbf_User set UIS='', UCOMPANY='' where (UID='".$_POST["ID"]."' AND ORGID='0')";
						$Result = QueryDb($query);
					}
				}
			}
			 
			if($_SESSION["ORGID"] != "" AND ($_SESSION["ORGID"] == $_SESSION["USRID"]
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management"))
			{
				$str = "select * from Mtbf_User where (ORGID=0 AND UCOMPANY = '".$_SESSION["ORGID"]."') order by UNAME";
				$Result = QueryDb($str);
				print "<fieldset><legend><strong><img src='".$template."status_offline.gif' width='16' height='16' border='0' align='absmiddle'> Personel Kabul</strong></legend>";
				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Adı Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kullanıcı Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Sisteme Son Giriş Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Listeden Kaldır</th>";
				print "\n\t\t\t<th class='tdtree1'>Personel Onayla</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					print '<form name="form1" style="margin: 0px;" method="post" >';
					print "\n\t\t<tr>";
					print '<td>
							<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
							  <tr> 
								<td bordercolor="#000000">
								  <table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
									  <td width="4" valign="bottom" bgcolor="999999"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
									  <td class="Yazi3bold"><strong>&nbsp;'.$Row->UNAME.' '.$Row->USIRNAME.' &nbsp;</strong></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					print "\n\t\t\t<th class='td4'>".$Row->UIN."</th>";
					print "\n\t\t\t<td class='td1'>".$Row->UILA."</td>";

					print "\n\t\t\t<td class='td4'>";
					print '<input type="submit" name="SubmitUserCancel" value="Listeden Kaldır">';
					print "</td>";
					print "\n\t\t\t<td class='td1'>";
 					print '<input type="submit" name="SubmitUserAccept" value="Personel Onayla">
							<input type="hidden" name="ID" value="'.$Row->UID.'">';
					print "</td>";

					print "\n\t\t</tr>";
					print '</form>';
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='5' class='tdtree1' align='center'>Toplam Personel Sayısı = ".$MTBF." </td></tr>";
				print "\n</table>";
					
				print "</fieldset>";
			}
		?>
<br>