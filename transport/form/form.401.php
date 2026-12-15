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
				//$str = "delete from Transport_OrgOrganization where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				if($_SESSION["ORGID"] == $_SESSION["USRID"]
				OR $_SESSION["USERLEVEL"] == "Organization" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$str = "update Transport_OrgOrganization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
				}
				else 
				{
					$str = "update Transport_OrgOrganization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
				}
				$Result = QueryDb($str);
				
			}

			if($_SESSION["ORGID"] != 0)
			{
				$str = "select * from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' AND `Lock` >= 0) order by OrganizationName";
				$Result = QueryDb($str);

				print "<table cellpadding='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$template."list_users.gif' width='16' height='16' border='0' align='absmiddle'> Organizasyon Listesi</strong></legend>";

				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Organizasyon Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Adres</th>";
				print "\n\t\t\t<th class='tdtree1'>Posta Kodu</th>";
				print "\n\t\t\t<th class='tdtree1'>Semt</th>";
				print "\n\t\t\t<th class='tdtree1'>İlçe</th>";
				print "\n\t\t\t<th class='tdtree1'>İl</th>";
				print "\n\t\t\t<th class='tdtree1'>Telefonu</th>";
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
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000">
										<table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#FFFFFF"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold" bgcolor="#FFCC66"><strong>&nbsp;'.$Row->OrganizationName.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OAddress."</td>";			
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OZipcode."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OProvince."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OState."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OCity."</td>";
					print "\n\t\t\t<td class='".$temclass."'>".$Row->OTelephone."</td>";
					if($Row->ODescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'>"."<img src='".$template."info.enabled.gif' width='16' height='16' border='0' alt='".$Row->ODescription."' title='".$Row->ODescription."' />"."</td>";
					else print "\n\t\t\t<td class='".$temclass."' align='center'>"."<img src='".$template."info.disabled.gif' width='16' height='16' border='0' alt='".$Row->ODescription."' title='".$Row->ODescription."' />"."</td>";
					print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&DELETE=OK&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->OrganizationName."' alt='Sil &gt;&gt; ".$Row->OrganizationName."'></a></td>";
					print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 301)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0'  title='Düzenle &gt;&gt; ".$Row->OrganizationName."' alt='Düzenle &gt;&gt; ".$Row->OrganizationName."'></a></td>";
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}
				
				$MTBF = $MTBF2;
				echo "<tr><td colspan='14' class='tdtree1' align='center'>Toplam Organizasyon Sayısı = ".$MTBF." <br/>";
				print "<a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excellist", $URLPE["PageId"])."&COMPONENT=ORGANIZATION'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='Organizasyon Tanımları >> Excel' alt='Organizasyon Tanımları >> Excel' ></a>";
				echo "</td></tr>";
				print "\n</table>";
				print "</fieldset>";
				print "</td></tr></table>";			
			}
		?>
              </td>
          </tr>
        </table>
<br/>