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

					if(isset($_POST["SubmitUserAccept"]))
					{
						$query = "select * from Refund_User where (UID='".$_SESSION["ORGID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
						$Result1 = FetchDb($query);
						$query = "update Refund_User set UIS='".$_SESSION["ORGID"]."', UIL='Single', ORGID='".$_SESSION["ORGID"]."', UCOMPANY='".$Result1->UCOMPANY."' where (UID='".$xorUID."' AND ORGID='0')";
						$Result = QueryDb($query);
						
						//BEGIN CONVERT DATA
						$sql = "update Refund_ACE set ACEORGID='".$_SESSION["ORGID"]."' where ACEUID='".$xorUID."' AND ACEORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_ACR set ACRORGID='".$_SESSION["ORGID"]."' where ACRUID='".$xorUID."' AND ACRORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_ALR set ALRORGID='".$_SESSION["ORGID"]."' where ALRUID='".$xorUID."' AND ALRORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_HAK set HAKORGID='".$_SESSION["ORGID"]."' where HAKUID='".$xorUID."' AND HAKORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_HAT set HATORGID='".$_SESSION["ORGID"]."' where HATUID='".$xorUID."' AND HATORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_INV set INVORGID='".$_SESSION["ORGID"]."' where INVUID='".$xorUID."' AND INVORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_MUO set MUOORGID='".$_SESSION["ORGID"]."' where MUOUID='".$xorUID."' AND MUOORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_OTR set OTRORGID='".$_SESSION["ORGID"]."' where OTRUID='".$xorUID."' AND OTRORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_OUV set OUVORGID='".$_SESSION["ORGID"]."' where OUVUID='".$xorUID."' AND OUVORGID='0'";
						QueryDb($sql);
						$sql = "update Refund_UCS set UCSORGID='".$_SESSION["ORGID"]."' where UCSUID='".$xorUID."' AND UCSORGID='0'";
						QueryDb($sql);
						//END
						
					}
					else if(isset($_POST["SubmitUserCancel"]))
					{
						$query = "update Refund_User set UIS='', UCOMPANY='' where (UID='".$xorUID."' AND ORGID='0')";
						$Result = QueryDb($query);
					}
				}
			}

			if
			(
				(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != "" ) && 
				($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
			)
			{
				$str = "select * from Refund_User where (ORGID=0 AND UCOMPANY = '".$_SESSION["ORGID"]."') order by UNAME";
				$Result = QueryDb($str);
				print '<form name="form_11" id="form_11" method="post" action="" >';
				print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."status_offline.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Personel Kabul' /> Personel Kabul</strong></legend>";
				print "\n\t<table cellpadding='0' cellspacing='0' style='margin: 0 auto; border: 0px;' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Adı<br />Soyadı</th>";
				print "\n\t\t\t<th class='tdtree1'>E-Posta</th>";
				print "\n\t\t\t<th class='tdtree1'>Sisteme<br />Son<br />Giriş<br />Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Listeden<br />Kaldır</th>";
				print "\n\t\t\t<th class='tdtree1'>Personel<br />Onayla</th>";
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
					print '<td>
							<table width="100%" border="0" cellpadding="0" cellspacing="0">
							  <tr> 
								<td>
								  <table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
									  <td class="Yazi2bold"><strong>&nbsp;'.$Row->UNAME.' '.$Row->USIRNAME.' &nbsp;</strong></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					print "\n\t\t\t<td class='td4'>".$Row->UIN."</td>";
					print "\n\t\t\t<td class='td1' align='center'><img src='".$HOSTNAME.$template."info.enabled.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='".$Row->UILA."' title='".$Row->UILA."' /></td>";

					print "\n\t\t\t<td class='td4'>";
					print '<input type="submit" name="SubmitUserCancel" value="Listeden Kaldır" />';
					print "</td>";
					print "\n\t\t\t<td class='td1'>";
 					print '<input type="submit" name="SubmitUserAccept" value="Personel Onayla" />
							<input type="hidden" name="ID" value="'.$xorUID.'" />';
					print "</td>";
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='5' class='tdtree1' align='center'>Kabul Bekleyen Personel Sayısı = ".$MTBF." </td></tr>";
				print "\n</table>";
				print "</fieldset></form>";
			}
		?>