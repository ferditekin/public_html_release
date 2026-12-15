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
				if(isset($_POST["ID"]))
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

					if(!isset($_POST["transferuserid_".$xorUID]))$_POST["transferuserid_".$xorUID] = $_SESSION["USRID"];
					if(isset($_POST["transferuserid_".$xorUID]) && $_POST["transferuserid_".$xorUID] == '')$_POST["transferuserid_".$xorUID] = $_SESSION["USRID"];
					
					$query = "update Refund_User set UIS='', ORGID='0', UIL='Single', UCOMPANY='".$_SESSION["ORGID"]."' where (UID='".$xorUID."' AND ORGID='".$_SESSION["ORGID"]."')";
					$Result = QueryDb($query);
					
					//BEGIN CONVERT DATA
					$sql = "update Refund_ACE set ACEUID='".$_POST["transferuserid_".$xorUID]."' where ACEUID='".$xorUID."' AND ACEORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_ACR set ACRUID='".$_POST["transferuserid_".$xorUID]."' where ACRUID='".$xorUID."' AND ACRORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_ALR set ALRUID='".$_POST["transferuserid_".$xorUID]."' where ALRUID='".$xorUID."' AND ALRORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_HAK set HAKUID='".$_POST["transferuserid_".$xorUID]."' where HAKUID='".$xorUID."' AND HAKORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_HAT set HATUID='".$_POST["transferuserid_".$xorUID]."' where HATUID='".$xorUID."' AND HATORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_INV set INVUID='".$_POST["transferuserid_".$xorUID]."' where INVUID='".$xorUID."' AND INVORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_MUO set MUOUID='".$_POST["transferuserid_".$xorUID]."' where MUOUID='".$xorUID."' AND MUOORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_OTR set OTRUID='".$_POST["transferuserid_".$xorUID]."' where OTRUID='".$xorUID."' AND OTRORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_OUV set OUVUID='".$_POST["transferuserid_".$xorUID]."' where OUVUID='".$xorUID."' AND OUVORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					$sql = "update Refund_UCS set UCSUID='".$_POST["transferuserid_".$xorUID]."' where UCSUID='".$xorUID."' AND UCSORGID='".$_SESSION["ORGID"]."'";
					QueryDb($sql);
					//END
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
				print "<fieldset><legend><b><img src='".$HOSTNAME.$template."status_offline.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Personel İptal' /> Personel İptal</b></legend>";
				print "\n\t<table cellpadding='0' cellspacing='0' style='margin: 0 auto; border: 0px;' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Kullanıcı<br />ID</th>";
				print "\n\t\t\t<th class='tdtree1'>Adı<br />Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>E-Posta</th>";
				print "\n\t\t\t<th class='tdtree1'>Sisteme<br />Son<br />Giriş<br />Tarihi</th>";
				//print "\n\t\t\t<th class='tdtree1'>Kayıtların Aktarılacağı Kullanıcı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kayıtları<br />Devret</th>";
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
							<table width="100%" border="0" cellpadding="0" cellspacing="0">
							  <tr> 
								<td><table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr>
									  <td class="Yazi3bold"><b>'.$Row->UNAME.' '.$Row->USIRNAME.'</b></td>
									</tr>
								  </table>
								</td>
							  </tr>
							</table>
							</td>';
					print "\n\t\t\t<td class='td4'>".$Row->UIN."</td>";
					print "\n\t\t\t<td class='td1' align='center'><img src='".$HOSTNAME.$template."info.enabled.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='".$Row->UILA."' title='".$Row->UILA."' /></td>";

					//print "\n\t\t\t<td class='td4'>";
					//print "</td>";
					print "\n\t\t\t<td class='td1'>";

					print "<form name='form_".$xorUID."' id='form_".$xorUID."' method='post' style='margin: 0px;' action='' ><fieldset>";

					if(!isset($Row->UID))$transferuserid = '0';
					else $transferuserid = $Row->UID;
					
					$QueryS = "select * from Refund_User where ((ORGID = '".$_SESSION["ORGID"]."') ) order by UIN";
					ComboBoxList($QueryS, "transferuserid_".$xorUID, $Row->UID, "UID", "UIN");

					
 					print '<input type="submit" name="SubmitUserCancel" value="Aktar ve İptal" />
							<input type="hidden" name="ID" value="'.$xorUID.'" />';
					print '</fieldset></form>';
					
					print "</td>";			
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='5' class='tdtree1' align='center'>Toplam Personel Sayısı = ".$MTBF." </td></tr>";
				print "\n</table>";
				print "</fieldset>";
			}
		?>