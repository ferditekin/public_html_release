<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

?>
<?php
	global $template, $mysqli;
	ConnectDb();
?>
<?php
			if
			(
				(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != "") && 
				($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
			)
			{ 
				if(isset($_POST["ID"]) && isset($_POST["userlevel_".$_POST["ID"]]))
				{
					/*
			  		$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$MID = str_replace(" ", "+",$_POST["ID"]);
					$xorUID = $xorCrypt->decrypt($MID);
					*/

			  		$xorCrypt = $_POST["ID"];
					$MID = $xorCrypt;
					$xorUID = $MID;
					
					if($_POST["userlevel_".$xorUID] == 'Own+One' 
					OR $_POST["userlevel_".$xorUID] == 'Own+Personnel'
					OR $_POST["userlevel_".$xorUID] == 'Own+Management'
					OR $_POST["userlevel_".$xorUID] == 'Single' 
					OR $_POST["userlevel_".$xorUID] == 'All+One' 
					OR $_POST["userlevel_".$xorUID] == 'All+Personnel'
					OR $_POST["userlevel_".$xorUID] == 'All+Management')
					{
						
						if($_POST["ID"] == $_SESSION["ORGID"])
						{
							$_POST["userlevel_".$xorUID] = "All+Management";
						}
						if($_POST["userlevel_".$xorUID] == '0')$_POST["userlevel"] = "Single";
						if($_POST["userlevel_".$xorUID] == "")$_POST["userlevel"] = "Single";
						$query = "update Refund_User set UCOMPANY='".$_POST["CompanyName"]."', UIS='".$_POST["userlevel_".$xorUID]."', UIL='".$_POST["userlevel_".$xorUID]."' where (UID='".$xorUID."' AND ORGID='".$_SESSION["ORGID"]."')";
						$Result = QueryDb($query);
						//echo ' burası '; exit();
					}
				}
			}
			 
			if
			(
				(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != "") && 
				($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
			)
			{
				$str = "select * from Refund_User where (ORGID='".$_SESSION["ORGID"]."' AND (UID != '".$_SESSION["ORGID"]."')) order by UNAME";
				
				$Result = QueryDb($str);

				print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."status_offline.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Personel Yetkileri' /> Personel Yetkileri</strong></legend>";
				print "\n\t<table cellpadding='0' cellspacing='0' style='margin: 0 auto; border: 0px;' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Kullanıcı<br />ID</th>";
				print "\n\t\t\t<th class='tdtree1'>Adı<br />Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>E-Posta</th>";
				print "\n\t\t\t<th class='tdtree1'>Firma<br />Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Yetki<br />Seviyesi</th>";
				print "\n\t\t\t<th class='tdtree1'>Yetki<br />Onayla</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xorUID = $xorCrypt->encrypt($Row["UID"]);
					*/

					$xorCrypt = $Row->UID;
					$xorUID = $xorCrypt;
					
					
					print "\n\t\t<tr>";
					print "\n\t\t\t<td class='td4'>".$Row->UID."</td>";

					print '<td>
							<table width="100%" border="0" cellpadding="0" cellspacing="0" >
							  <tr> 
								<td>
								  <table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
								
									  <td class="Yazi3bold"><b>&nbsp;'.$Row->UNAME.' '.$Row->USIRNAME.' &nbsp;</b></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					print "\n\t\t\t<td class='td4'>".$Row->UIN."</td>";
					print "\n\t\t\t<td colspan='3' class='td1'>";

					print '<form name="form_'.$xorUID.'" id="form_'.$xorUID.'" method="post" style="margin: 0px;" action=""><fieldset>';
					echo "<input type='text' name='CompanyName' size ='8' value='".$Row->UCOMPANY."' />";

					if(!isset($Row->UIL))$userlevel = '0';
					else
					{
						if($Row->UIL != 'Own+One'
						AND $Row->UIL != 'Own+Personnel'
						AND $Row->UIL != 'Own+Management' 
						AND $Row->UIL != 'All+One'
						AND $Row->UIL != 'All+Personnel'
						AND $Row->UIL != 'All+Management')
						{
							$userlevel = 'All+One';
						}
						else $userlevel = $Row->UIL;
					}
					$QueryS = "select * from Refund_Values where (Label = 'USERLEVEL') order by Name";
					ComboBoxList($QueryS, "userlevel_".$xorUID, $userlevel, "Value", "Name");

 					print '<input type="submit" name="SubmitUserLevel" value="Yetki Onayla" />
							<input type="hidden" name="ID" value="'.$xorUID.'" />';
					print "</fieldset></form>";

					echo '</td>';
					print "\n\t\t</tr>";
					print '';
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='6' class='tdtree1' align='center'>Toplam Personel Sayısı = ".$MTBF." </td></tr>";
				print "\n</table>";
				print "</fieldset>";
			}
		?>