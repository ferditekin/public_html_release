<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
        <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tr> 
            <td>
<?php  
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				$str = "delete from Refund_SavedData where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
			}
			 
			if(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != 0)
			{				
				$str = "select * from Refund_SavedData where (USERID='".$_SESSION["USRID"]."') order by Name";
				
				$Result = QueryDb($str);

				print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='Kayıtlı Sorgu Listesi' /> Kayıtlı Sorgu Listesi</strong></legend>";

				print "\n\t<table cellpadding='0' cellspacing='1' style='margin: 0 auto; border: 0px;' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Sorgu Başlığı</th>";
				print "\n\t\t\t<th class='tdtree1'>Rapor Bölümü</th>";
				print "\n\t\t\t<th class='tdtree1'>Sorgu Kayıt Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Sil</th>";
				print "\n\t\t\t<th class='tdtree1'>Sorguya Git</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					print "\n\t\t<tr>";
					print "\n\t\t\t<td class='td2'>".$Row->Name."</td>";
					print "\n\t\t\t<td class='td1'>".$WEB[$URLPE["Language"]][$Row->Node]["Title"]."</td>";
					print "\n\t\t\t<td class='td2'>".ConvertMysqlToHtmlDate($Row->Date, ".")."</td>";
					print "\n\t\t\t<td class='td1' align='center'><a href=''.$HOSTNAME.'index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;DELETE=OK&amp;ID=".$Row->ID."'><img src='".$HOSTNAME.$template."layout_delete.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='Sil : ".$Row->Name."' alt='Sil : ".$Row->Name."' /></a></td>";
					print "\n\t\t\t<td class='td1' align='center'><a href=''.$HOSTNAME.'index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Row->Node)."&amp;EDIT=OK&amp;SAVEDQUERY=".$Row->ID."'><img src='".$HOSTNAME.$template."report_magnify.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='Rapora Git : ".$Row->Name."' alt='Rapora Git : ".$Row->Name."' /></a></td>";
					print "\n\t\t</tr>";
					$MTBF2 += 1;
				}

				$MTBF = $MTBF2;
				echo "<tr><th colspan='5' class='tdtree1' align='center'>Toplam Kayıtlı Rapor Sayısı = ".$MTBF." ";
				echo "</th></tr>";
				print "\n</table>";

				print "</fieldset>";
				print "</td></tr></table>";			
			}
		?>
              </td>
          </tr>
        </table>