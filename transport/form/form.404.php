<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td class="FormWhite">
<?php
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				//$str = "delete from Transport_Organization where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				if($_SESSION["ORGID"] == $_SESSION["USRID"]
				OR $_SESSION["USERLEVEL"] == "Organization" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				}
				else 
				{
					$str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
				}
				$Result = QueryDb($str);
				
			}
			 
			if($_SESSION["ORGID"] != 0)
			{				
				$str = "select * from Transport_Organization where (ORGID='".$_SESSION["ORGID"]."' AND `Lock` >= 0) order by OrganizationName";
				
				$Result = QueryDb($str);

				print "<table cellpadding='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$template."arrow_inout.gif' width='16' height='16' border='0' align='absmiddle'> Organizasyon/Güzergah Listesi</strong></legend>";
				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Organizasyon Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Güzergah</th>";
				print "\n\t\t\t<th class='tdtree1'>Sorumlu Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Sorumlu Telefonu</th>";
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
										  <td width="4" valign="bottom" bgcolor="#FFCC66"><font size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3boldwhite" bgcolor="#FFFFFF"><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&COMPONENT=ON&TREENUMBER='.$Row->Tree.'&NODENUMBER='.$Row->Node.'&COMPONENTNAME='.$Row->OrganizationName.'"><strong>&nbsp;'.$Row->OrganizationName.'&nbsp;</strong></a></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
					print "\n\t\t\t<td class='".$temclass."'>".$Row->ORoute."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OCRName." ".$Row->OCRSirname."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OCRTelephone."</td>";
					if($Row->ODescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' title='".$Row->ODescription."' alt='".$Row->ODescription."' /></td>";
					else print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.disabled.gif' width='16' height='16' border='0' title='".$Row->ODescription."' alt='".$Row->ODescription."' /></td>";
					print "\n\t\t\t<td class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&DELETE=OK&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row->OrganizationName."'></a></td>";
					print "\n\t\t\t<td class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' alt='Duzenle &gt;&gt; ".$Row->OrganizationName."'></a></td>";
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='14' class='tdtree1' align='center'>Toplam Organizasyon Sayısı = ".$MTBF."</td></tr>";
				print "\n</table>";
					
				print "</fieldset>";
				print "</td></tr></table>";			
			}
		?>
              </td>
          </tr>
        </table>
<br/>