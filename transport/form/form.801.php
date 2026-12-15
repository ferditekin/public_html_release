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
            <td>
<?php  
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				$str = "delete from Transport_SavedData where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
			}
			 
			if($_SESSION["ORGID"] != 0)
			{				
				$str = "select * from Transport_SavedData where (USERID='".$_SESSION["USRID"]."') order by Name";
				
				$Result = QueryDb($str);

				print "<table cellpadding='0'  cellspacing='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$template."report_magnify.gif' width='16' height='16' border='0' align='absmiddle'> Kayıtlı Rapor Listesi</strong></legend>";

				print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='tdtree1'>Rapor Başlığı</th>";
				print "\n\t\t\t<th class='tdtree1'>Rapor Bölümü</th>";
				print "\n\t\t\t<th class='tdtree1'>Rapor Kayıt Tarihi</th>";
				print "\n\t\t\t<th class='tdtree1'>Sil</th>";
				print "\n\t\t\t<th class='tdtree1'>Rapora Git</th>";
				print "\n\t</tr>";
				$MTBF2 = 0;
				while($Row = $Result->fetch_object())
				{
					print "\n\t\t<tr>";
					print "\n\t\t\t<td class='td2'>".$Row->Name."</td>";
					print "\n\t\t\t<td class='td1'>".$WEB[$URLPE["Language"]][$Row->Node]["Title"]."</td>";
					print "\n\t\t\t<td class='td2'>".ConvertMysqlToHtmlDate($Row->Date, ".")."</td>";
					print "\n\t\t\t<td class='td1' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&DELETE=OK&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->Name."' alt='Sil &gt;&gt; ".$Row->Name."'></a></td>";
					print "\n\t\t\t<td class='td1' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Row->Node)."&EDIT=OK&SAVEDQUERY=".$Row->ID."'><img src='".$template."report_magnify.gif' width='16' height='16' border='0' title='Rapora Git &gt;&gt; ".$Row->Name."' alt='Rapora Git &gt;&gt; ".$Row->Name."'></a></td>";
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