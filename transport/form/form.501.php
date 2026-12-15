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
				//require_once("include/libsql.php");
				
				if(isset($_POST["userlevel"]) && isset($_POST["ID"]))
				{
					if($_POST["userlevel"] == "Passenger" 
					OR $_POST["userlevel"] == 'Vehicle' 
					OR $_POST["userlevel"] == 'Organization' 
					OR $_POST["userlevel"] == 'All' 
					OR $_POST["userlevel"] == 'Single'
					OR $_POST["userlevel"] == 'All+Personnel'
					OR $_POST["userlevel"] == 'All+Management')
					{
						if($_POST["ID"] == $_SESSION["ORGID"])
						{
							$_POST["userlevel"] = "All+Management";
						}
						if($_POST["userlevel"] == '0')$_POST["userlevel"] = "Single";
						if($_POST["userlevel"] == "")$_POST["userlevel"] = "Single";
						if($_SESSION["USERLEVEL"] == "All+Personnel" && $_POST["userlevel"] == "All+Management")$_POST["userlevel"] = "Single";
						$query = "update Mtbf_User set UIS='".$_POST["userlevel"]."', UIL='".$_POST["userlevel"]."' where (UID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
						$Result = QueryDb($query);
					}
				}
			}
			 
			if($_SESSION["ORGID"] != "" AND ($_SESSION["ORGID"] == $_SESSION["USRID"]
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management"))
			{
				//require_once("include/libsql.php");
				
				$str = "select * from Mtbf_User where (ORGID='".$_SESSION["ORGID"]."' AND (UID != '".$_SESSION["ORGID"]."')) order by UNAME";
				
				$Result = QueryDb($str);

				print "<fieldset><legend><strong><img src='".$template."status_offline.gif' width='16' height='16' border='0' align='absmiddle' /> Personel Yetkileri</strong></legend>";
				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Adı Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kullanıcı Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Sisteme Son Giriş Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Yetki Seviyesi</th>";
				print "\n\t\t\t<th class='tdtree1'>Yetki Onayla</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					print '<form name="form1" method="post" style="margin: 0px;">';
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
					if(!isset($Row->UIL))$userlevel = '0';
					else
					{
						if($Row->UIL != 'Passenger' 
						AND $Row->UIL != 'Vehicle' 
						AND $Row->UIL != 'Organization' 
						AND $Row->UIL != 'All'
						AND $Row->UIL != 'All+Personnel'
						AND $Row->UIL != 'All+Management')
						{
							$userlevel = 'Single';
						}
						else $userlevel = $Row->UIL;
					}
					$QueryS = "select * from Transport_Values where (Label = 'USERLEVEL') order by Name";
					ComboBoxList($QueryS, "userlevel", $userlevel, "Value", "Name");
					print "</td>";
					print "\n\t\t\t<td class='td1'>";
 					print '<input type="submit" name="SubmitUserLevel" value="Yetki Onayla">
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