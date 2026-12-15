<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");
	global $template, $URLPE;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
          <tr> 
            <td>
              <?php
			// COMPONENT DELETE
			if(isset($_GET["DELETE"]))
			{
				if($_GET["DELETE"] == "VEHICLE")
				{
					$str = "delete from Transport_Vehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					//if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//else $str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					$str = "delete from Transport_VehicleExpense where (VehicleID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "PASSENGER")
				{
					$str = "delete from Transport_Passenger where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					//if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Passenger set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//else $str = "update Transport_Passenger set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					$str = "delete from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "ORGANIZATION")
				{
					$str = "delete from Transport_Organization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					//if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//else $str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					$str = "delete from Transport_OrganizationExpense where (OrganizationID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "VEHICLESTATIC")
				{
					$str = "delete from Transport_OrgVehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					//if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//else $str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_VehicleExpense where (VehicleID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "ORGANIZATIONSTATIC")
				{
					$str = "delete from Transport_OrgOrganization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					//if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					//else $str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_OrganizationExpense where (OrganizationID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
			}
			
			// COMPONENT RECOVERY
			if(isset($_GET["RECOVERY"]))
			{
				if($_GET["RECOVERY"] == "VEHICLE")
				{
					//$str = "delete from Transport_Vehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Vehicle set `Lock` = '0' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Vehicle set `Lock` = '0' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_VehicleExpense where (VehicleID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["RECOVERY"] == "PASSENGER")
				{
					//$str = "delete from Transport_Passenger where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Passenger set `Lock` = '0' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Passenger set `Lock` = '0' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["RECOVERY"] == "ORGANIZATION")
				{
					//$str = "delete from Transport_Organization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_Organization set `Lock` = '0' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Organization set `Lock` = '0' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_OrganizationExpense where (OrganizationID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["RECOVERY"] == "VEHICLESTATIC")
				{
					//$str = "delete from Transport_OrgVehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_OrgVehicle set `Lock` = '0' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_OrgVehicle set `Lock` = '0' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_VehicleExpense where (VehicleID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["RECOVERY"] == "ORGANIZATIONSTATIC")
				{
					//$str = "delete from Transport_OrgOrganization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"])$str = "update Transport_OrgOrganization set `Lock` = '0' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_OrgOrganization set `Lock` = '0' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_OrganizationExpense where (OrganizationID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
			}
			 
			$treelist = "select * from Mtbf_Tree where (User='".$_SESSION["USRID"]."')";
			$ResultTreeList = FetchDb2($treelist);
			$ti = 0;

			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='Silinmiş Ögeler' alt='Silinmiş Ögeler' align='absmiddle'> Silinmiş Ögeler</strong></legend>";

			print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0'  width='100%'>";
			print "\n\t\t<tr>";
			print "\n\t\t\t<th class='tdtree1'>Kayıt Adı</th>";
			print "\n\t\t\t<th class='tdtree1'>Kayıt Detayı</th>";
			print "\n\t\t\t<th class='tdtree1'>Kayıt Türü</th>";
			print "\n\t\t\t<th class='tdtree1'>Şema Adı</th>";
			print "\n\t\t\t<th class='tdtree1'>Şema Alt Bölümü</th>";
			print "\n\t\t\t<th class='tdtree1'>Kaydı Kurtar</th>";
			print "\n\t\t\t<th class='tdtree1'>Kaydı Sil</th>";
			print "\n\t</tr>";

			$recyclecount = 0;
			while($ti < $ResultTreeList[0]["_count"])
			{
				if(1)
				{
				 $strnode = "select * from Mtbf_Tree where (User='".$_SESSION["USRID"]."')";
				 $str = "select * from Transport_Passenger where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by PName";
				 $strcount = "select count(*) from Transport_Passenger where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by PName";
				 $str2 = "select * from Transport_Vehicle where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by VNumberPlate";
				 $str2count = "select count(*) from Transport_Vehicle where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by VNumberPlate";
				 $str3 = "select * from Transport_Organization where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by OrganizationName";
				 $str3count = "select count(*) from Transport_Organization where (Tree='".$ResultTreeList[$ti]["Node"]."' AND USERID='".$_SESSION["USRID"]."'  AND `Lock` < 0) order by OrganizationName";
				 $str4 = "select * from Transport_OrgVehicle where (USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by VNumberPlate";
				 $str4count = "select count(*) from Transport_OrgVehicle where (USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by VNumberPlate";
				 $str5 = "select * from Transport_OrgOrganization where (USERID='".$_SESSION["USRID"]."' AND `Lock` < 0) order by OrganizationName";
				 $str5count = "select count(*) from Transport_OrgOrganization where (USERID='".$_SESSION["USRID"]."'  AND `Lock` < 0) order by OrganizationName";

				}
				
				// ORGANIZASYON
				$Result = QueryDb($str3);
				$ResultCount = FetchDb($str3count);
				
				$ResultNode = FetchDb2($strnode);
				
				$inode = 0;
				while($inode < $ResultNode[0]["_count"])
				{
					$lenght = strlen($ResultNode[$inode]["Name"]);
					if($lenght > 20)$ResultNode[$inode]["Name"] = utf8_substr($ResultNode[$inode]["Name"], 0, 20)."...";
					$NODELIST[$ResultNode[$inode]["Node"]] = $ResultNode[$inode]["Name"];
					$inode++;
				}
				
				
				if(isset($_GET["COMPONENTNAME"]))
				{
					$NODENAME = " &gt;&gt; ".$_GET["COMPONENTNAME"]." ";
					$NODENAMELINK = "&COMPONENTNAME=".$_GET["COMPONENTNAME"];
				}
				else
				{
					$NODENAME = " ";
					$NODENAMELINK ="";
				}
				
				$TN["Name"] = $ResultTreeList[$ti]["Name"];
				$ti++;

				if($ResultCount["count(*)"] > 0)
				{
					while($Row = mysql_fetch_assoc($Result))
					{
						print "\n\t\t<tr>";
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#FFCC66"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row["OrganizationName"].' - '.$Row["ORoute"].'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						$titlealt = $Row["OAddress"]." ".$Row["OState"].", ".$Row["OCity"].", ".$Row["OTelephone"].", ".$Row["OCRName"]." ".$Row["OCRSirname"].", ".$Row["OCRTelephone"];
						print "\n\t\t\t<th class='td4'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
						print "\n\t\t\t<th class='td4'>Güzergah</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Tree"]]."</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Node"]]."</th>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&RECOVERY=ORGANIZATION&ID=".$Row["ID"]."'><img src='".$template."layout_recovery.gif' width='16' height='16' border='0' alt='Kurtar &gt;&gt; ".$Row["OrganizationName"]." - ".$Row["ORoute"]."'></a></td>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&DELETE=ORGANIZATION&ID=".$Row["ID"]."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row["OrganizationName"]." - ".$Row["ORoute"]."'></a></td>";
						print "\n\t\t</tr>";
						$recyclecount++;

					}
					
				}
				//ARAC
				$Result = QueryDb($str2);
				$ResultCount = FetchDb($str2count);
				
				if(isset($_GET["COMPONENTNAME"]))
				{
					$NODENAME = " &gt;&gt; ".$_GET["COMPONENTNAME"]." ";
					$NODENAMELINK = "&COMPONENTNAME=".$_GET["COMPONENTNAME"];
				}
				else
				{
					$NODENAME = " ";
					$NODENAMELINK ="";
				}

				if($ResultCount["count(*)"] > 0)
				{

					while($Row = mysql_fetch_assoc($Result))
					{
						print "\n\t\t<tr>";
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#0000ff"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row["VNumberPlate"].'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						$titlealt = $Row["VMark"]." ".$Row["VModel"].", ".$Row["VServiceNo"].", ".$Row["VCapacity1"]." + ".$Row["VCapacity2"].", ".$Row["VDName"]." ".$Row["VDSirname"].", ".$Row["VDTelephone"];
						print "\n\t\t\t<th class='td4'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
						print "\n\t\t\t<th class='td4'>Araç</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Tree"]]."</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Node"]]."</th>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&RECOVERY=VEHICLE&ID=".$Row["ID"]."'><img src='".$template."layout_recovery.gif' width='16' height='16' border='0' alt='Kurtar &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&DELETE=VEHICLE&ID=".$Row["ID"]."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
						print "\n\t\t</tr>";
						$recyclecount++;
						
					}
					
				}
				
				// YOLCU
				$Result = QueryDb($str);
				$ResultCount = FetchDb($strcount);
				
				if(isset($_GET["COMPONENTNAME"]))
				{
					$NODENAME = " &gt;&gt; ".$_GET["COMPONENTNAME"]." ";
					$NODENAMELINK = "&COMPONENTNAME=".$_GET["COMPONENTNAME"];
				}
				else
				{
					$NODENAME = " ";
					$NODENAMELINK ="";
				}

				if($ResultCount["count(*)"] > 0)
				{

					while($Row = mysql_fetch_assoc($Result))
					{
						print "\n\t\t<tr>";
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#F83D12"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row["PName"]." ".$Row["PSirname"].'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						$titlealt = $Row["RName"]." ".$Row["RSirname"].", ".$Row["PAddress"].", ".$Row["PProvince"].", ".$Row["PState"].", ".$Row["PCity"].", ".$Row["PTelephone"].", ".$Row["PStatus"].", ".$Row["PPrice"]."YTL ";
						print "\n\t\t\t<th class='td4'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
						print "\n\t\t\t<th class='td4'>Yolcu</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Tree"]]."</th>";
						print "\n\t\t\t<th class='td4'>".$NODELIST[$Row["Node"]]."</th>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&RECOVERY=PASSENGER&ID=".$Row["ID"]."'><img src='".$template."layout_recovery.gif' width='16' height='16' border='0' alt='Kurtar &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
						print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&DELETE=PASSENGER&ID=".$Row["ID"]."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
						print "\n\t\t</tr>";
						$recyclecount++;
					}
					
				}
				
			}
				
			// ORGANIZASYON TANIMI
			$Result = QueryDb($str5);
			$ResultCount = FetchDb($str5count);
			
			if(isset($_GET["COMPONENTNAME"]))
			{
				$NODENAME = " &gt;&gt; ".$_GET["COMPONENTNAME"]." ";
				$NODENAMELINK = "&COMPONENTNAME=".$_GET["COMPONENTNAME"];
			}
			else
			{
				$NODENAME = " ";
				$NODENAMELINK ="";
			}

			if($ResultCount["count(*)"] > 0)
			{
				while($Row = mysql_fetch_assoc($Result))
				{
					print "\n\t\t<tr>";
					print '<td >
							<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
							  <tr> 
								<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
									  <td width="4" valign="bottom" bgcolor="#FFFFFF"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
									  <td class="Yazi3bold" bgcolor="#FFCC66"><strong>&nbsp;'.$Row["OrganizationName"].'&nbsp;</strong></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					$titlealt = $Row["OTaxNo"].", ".$Row["OSSN"].", ".$Row["OSSN2"].", ".$Row["OAddress"]." ".$Row["OState"].", ".$Row["OCity"].", ".$Row["OTelephone"].", ".$Row["OCRName"]." ".$Row["OCRSirname"].", ".$Row["OCRTelephone"];
					print "\n\t\t\t<th class='td4'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
					print "\n\t\t\t<th class='td4'>Organizasyon Tanımı</th>";
					print "\n\t\t\t<th class='td4'> - </th>";
					print "\n\t\t\t<th class='td4'> - </th>";
					print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&RECOVERY=ORGANIZATIONSTATIC&ID=".$Row["ID"]."'><img src='".$template."layout_recovery.gif' width='16' height='16' border='0' alt='Kurtar &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
					print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&DELETE=ORGANIZATIONSTATIC&ID=".$Row["ID"]."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
					print "\n\t\t</tr>";
					$recyclecount++;
				}
			}

			// ARAC TANIMI
			$Result = QueryDb($str4);
			$ResultCount = FetchDb($str4count);
			
			if(isset($_GET["COMPONENTNAME"]))
			{
				$NODENAME = " &gt;&gt; ".$_GET["COMPONENTNAME"]." ";
				$NODENAMELINK = "&COMPONENTNAME=".$_GET["COMPONENTNAME"];
			}
			else
			{
				$NODENAME = " ";
				$NODENAMELINK ="";
			}

			if($ResultCount["count(*)"] > 0)
			{
				while($Row = mysql_fetch_assoc($Result))
				{
					print "\n\t\t<tr>";
					print '<td >
							<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
							  <tr> 
								<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
									<tr> 
									  <td width="4" valign="bottom" bgcolor="#FFFFFF"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
									  <td class="Yazi3boldwhite" bgcolor="#0000ff"><strong>&nbsp;'.$Row["VNumberPlate"].'&nbsp;</strong></td>
									</tr>
								  </table></td>
							  </tr>
							</table>
							</td>';
					$titlealt = $Row["VLicenseNo"].", ".$Row["VMark"]." ".$Row["VModel"].", ".$Row["VModelYear"].", ".$Row["VServiceNo"].", ".$Row["VCapacity1"]." + ".$Row["VCapacity2"].", ".$Row["VDName"]." ".$Row["VDSirname"].", ".$Row["VDTelephone"];
					print "\n\t\t\t<th class='td4'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
					print "\n\t\t\t<th class='td4'>Araç Tanımı</th>";
					print "\n\t\t\t<th class='td4'> - </th>";
					print "\n\t\t\t<th class='td4'> - </th>";
					print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&RECOVERY=VEHICLESTATIC&ID=".$Row["ID"]."'><img src='".$template."layout_recovery.gif' width='16' height='16' border='0' alt='Kurtar &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
					print "\n\t\t\t<th class='td1'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&RECYCLEBIN=OK&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."&DELETE=VEHICLESTATIC&ID=".$Row["ID"]."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' alt='Sil &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
					print "\n\t\t</tr>";
					$recyclecount++;
				}
			}
	
			print "<tr><td colspan='7' class='tdtree1' align='center'>Silinmiş Öğeler Toplamı: ".$recyclecount."</td></tr>";
			print "\n</table>";

			print "</fieldset>";
			print "</td></tr></table>";
?>
              </td>
          </tr>
        </table>