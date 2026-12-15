<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
          <tr> 
            <td >
<?php  
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				//$str = "delete from Transport_OrgVehicle where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				if($_SESSION["ORGID"] == $_SESSION["USRID"]
				OR $_SESSION["USERLEVEL"] == "Vehicle" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$str = "update Transport_OrgVehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				}
				else
				{
					$str = "update Transport_OrgVehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
				}
				$Result = QueryDb($str);
				
			}
			 
			if($_SESSION["ORGID"] != 0)
			{				
				$str = "select ID, VNumberPlate, VRName, VRSirname, VRTelephone, VDependent, VMark, VCapacity1, VCapacity2, VDescription from Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."' AND `Lock` >= 0) order by VDependent, VRName";
				$Result = QueryDb($str);

				print "<table cellpadding='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$template."car.gif' width='16' height='16' border='0' align='absmiddle'> Araç Listesi</strong></legend>";
				print "\n\t<table align='center' cellpadding='0' cellspacing='0' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Plaka No</th>";
				print "\n\t\t\t<th class='tdtree1'>Adı/Firma Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Telefon</th>";
				print "\n\t\t\t<th class='tdtree1'>Bağlı Olduğu Yer</th>";
				print "\n\t\t\t<th class='tdtree1'>Marka</th>";
				print "\n\t\t\t<th class='tdtree1'>Kapasite</th>";
				print "\n\t\t\t<th class='tdtree1'>&nbsp;</th>";
				print "\n\t\t\t<th class='tdtree1'>&nbsp;</th>";
				print "\n\t\t\t<th class='tdtree1'>&nbsp;</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				$irowcolor = 0;
				while($Row = $Result->fetch_object())
				{
					if($irowcolor % 2 == 0)$temclass = "tdgrey";
					else $temclass = "tdlightgrey";
					$irowcolor++;
					
					print "\n\t\t<tr>";
						print '<td>
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000">
										<table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#FFFFFF"><font size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3boldwhite" bgcolor="#0000FF"><strong>&nbsp;'.$Row->VNumberPlate.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
					print "\n\t\t\t<td class='$temclass'>".$Row->VRName." ".$Row->VRSirname."</td>";
					print "\n\t\t\t<td class='$temclass'>".$Row->VRTelephone."</td>";
					print "\n\t\t\t<td class='$temclass'>".$Row->VDependent."</td>";
					print "\n\t\t\t<td class='$temclass'>".$Row->VMark."</td>";			
					print "\n\t\t\t<td class='$temclass'>".$Row->VCapacity1." + ".$Row->VCapacity2."</td>";
					if($Row->VDescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' title='".$Row->VDescription."' alt='".$Row->VDescription."' /></td>";
					else print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.disabled.gif' width='16' height='16' border='0' title='".$Row->VDescription."' alt='".$Row->VDescription."' /></td>";
					print "\n\t\t\t<td class='$temclass'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&DELETE=OK&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->VNumberPlate."' alt='Sil &gt;&gt; ".$Row->VNumberPlate."'></a></td>";
					print "\n\t\t\t<td class='$temclass'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 302)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row->VNumberPlate."' alt='Düzenle &gt;&gt; ".$Row->VNumberPlate."'></a></td>";
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}
				$MTBF = $MTBF2;
				echo "<tr><th colspan='14' class='tdtree1'>Toplam Araç Sayısı = ".$MTBF." <br/>";
				print "<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excellist", $URLPE["PageId"])."&USERID=".$_SESSION['USRID']."&COMPONENT=VEHICLE'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='Araç Tanımları >> Excel' alt='Araç Tanımları >> Excel' ></a>";
				echo "</th></tr>";
				print "\n</table>";

				print "</fieldset>";
				print "</td></tr></table>";			
			}
		?>
              </td>
          </tr>
        </table>
<br/>