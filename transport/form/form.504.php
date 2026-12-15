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
				if(isset($_POST["ID"]) && isset($_SESSION["USRID"]) && isset($_POST["transferuserid"]))
				{
					$query = "select * from Mtbf_User where UIN='".$_POST["transferuserid"]."'";
					$tempresult	= FetchDb($query);
					
					if(isset($tempresult['UIN']))$transferuserid = $tempresult['UID'];
					if($transferuserid == '')$transferuserid = 0;
					
					//if(isset($_POST["transferuserid"])) $transferuserid = $_POST["transferuserid"];
					//else if(!isset($_POST["transferuserid"]))$transferuserid = $_SESSION["USRID"];
					//if($transferuserid == '') $transferuserid = 0;

					//if($_POST["transferuserid"] == '')$_POST["transferuserid"] = $_SESSION["USRID"];
					
					$tree1 = intval($_POST["usertree"]);
					$tree2 = intval($_POST["usertree"]) * (-1);
					

					
					//$query = "update MTBF_User set ORGID='0', UIL='Guest', UCOMPANY='".$_SESSION["ORGID"]."' where (UID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
					$query = "update Mtbf_Tree set User='".$transferuserid."' where (User='".$_POST["ID"]."' AND (Tree='".$tree1."' OR Tree='".$tree2."'))";
					$Result = QueryDb($query);
					//echo $query."<br/>";
					//$query = "update Transport_OrgOrganization set USERID='".$_POST["transferuserid"]."' where (USERID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
					$query = "update Transport_Organization set USERID='".$transferuserid."' where ((Tree='".$tree1."' OR Tree='".$tree2."') AND USERID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					$Result = QueryDb($query);
					//echo $query."<br/>";
					//$query = "update Transport_OrganizationExpense set UID='".$_POST["transferuserid"]."' where (UID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
					//$query = "update Transport_OrgVehicle set USERID='".$_POST["transferuserid"]."' where (USERID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
					$query = "update Transport_Vehicle set USERID='".$transferuserid."' where ((Tree='".$tree1."' OR Tree='".$tree2."') AND USERID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					$Result = QueryDb($query);
					//echo $query."<br/>";
					//$query = "update Transport_VehicleExpense set UID='".$_POST["transferuserid"]."' where (UID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
					$query = "update Transport_Passenger set USERID='".$transferuserid."' where ((Tree='".$tree1."' OR Tree='".$tree2."') AND USERID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					$Result = QueryDb($query);
					//echo $query."<br/>";
					//$query = "update Transport_Payment set UID='".$_POST["transferuserid"]."' where (UID='".$_POST["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//$Result = QueryDb($query);
					//echo $query."<br/>";
				}
			}
			 
			if($_SESSION["ORGID"] != "" AND ($_SESSION["ORGID"] == $_SESSION["USRID"]
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management"))
			{				
				$str = "select * from Mtbf_User where (ORGID='".$_SESSION["ORGID"]."') order by UNAME";
				
				$Result = QueryDb($str);
				print "<fieldset><legend><strong><img src='".$template."tree_component.gif' width='16' height='16' border='0' align='absmiddle'> Şema Taşıma İşlemi</strong></legend>";

				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Adı Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>E-Mail</th>";
				print "\n\t\t\t<th class='tdtree1'>Sisteme Son Giriş Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Şemanın Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Şemanın Taşınacağı Kullanıcı</th>";
				print "\n\t\t\t<th class='tdtree1'>Şemayı Taşı</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					print '<form name="form'.$MTBF2.'" method="post" style="margin: 0px;">';
					print "\n\t\t<tr>";
					print '<td>
							<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
							  <tr> 
								<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
									  <td width="4" valign="bottom" bgcolor="999999"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
									  <td class="Yazi3bold"><strong>'.$Row->UNAME.' '.$Row->USIRNAME.'</strong></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					print "\n\t\t\t<td class='td4' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' alt='".$Row->UIN."' title='".$Row->UIN."' /></td>";
					print "\n\t\t\t<td class='td1' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' alt='".$Row->UILA."' title='".$Row->UILA."' /></td>";

					
					$TempTree = SelectUserTreeBox("usertree", $Row->UID);
					print "\n\t\t\t<td class='td1'>".$TempTree["Result"]."</td>";
					
					print "\n\t\t\t<td class='td4'>";
					if(!isset($Row->UID))$transferuserid = '0';
					else $transferuserid = $Row->UID;

					$QueryS = "select count(*) from Mtbf_User where ((ORGID = '".$_SESSION["ORGID"]."') AND UID != '".$Row->UID."') order by UIN";
					$R1 = FetchDb($QueryS);
					if($R1["count(*)"] != 0)
					{
						$QueryS = "select * from Mtbf_User where ((ORGID = '".$_SESSION["ORGID"]."') AND UID != '".$Row->UID."') order by UIN";
						ComboBoxList($QueryS, "transferuserid", $transferuserid, "UID", "UIN");
					}

					print "</td>";
					print "\n\t\t\t<td class='td1'>";
 					if ($TempTree["Count"] != 0 && $R1["count(*)"] != 0)print '<input type="submit" name="SubmitUserCancel" value="Kayıtları Devret">
							<input type="hidden" name="ID" value="'.$Row->UID.'">';
						   
					print "</td>";

					print "\n\t\t</tr>";
					print '</form>';
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='6' class='tdtree1' align='center'>Toplam Personel Sayısı = ".$MTBF." </td></tr>";
				print "\n</table>";
					
				print "</fieldset>";
			}
		?>