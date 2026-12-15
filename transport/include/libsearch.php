<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");
	global $template, $URLPE;
?>
        <table border="0" cellpadding="0" cellspacing="0" width="100%">
          <tr> 
            <td >
			<fieldset><legend><strong><img src='<?php print $template; ?>search.gif' width='16' height='16' border='0' title='Ara' alt='Ara' align='absmiddle'> Ara</strong></legend>
			<table>
				<tr>
					<td>
						<form action="index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&SEARCH=OK" method="POST">
						  <input name="search" type="text" id="search" value="<?php if(isset($_POST["search"]))echo $_POST["search"]; ?>">
						  <input type="submit" name="SearchButton" value="Ara">
						</form>
					</td>
				</tr>
			</table>
			</fieldset>
			</td>
		  </tr>
		</table>

        <table border="0" align="center" cellpadding="0" cellspacing="0" width="100%">
          <tr> 
            <td>
              <?php
			 
			$treelist = "select * from Mtbf_Tree where (User='".$_SESSION["USRID"]."')";
			$ResultTreeList = FetchDb2($treelist);
			$ti = 0;

			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."search_result.gif' width='16' height='16' border='0' title='Arama Sonuçları' alt='Arama Sonuçları' align='absmiddle'> Arama Sonuçları</strong></legend>";

			$ln = strlen($_POST["search"]);
			$irowcolor = 0;
			if($ln)
			{
				print "\n\t<table align='center' cellpadding='0' cellspacing='1' width='100%' border='0'>";
				print "\n\t\t<thead><tr>";
				print "\n\t\t\t<th class='tdtree1'>Kayıt Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kayıt Detayı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kayıt Türü</th>";
				print "\n\t\t\t<th class='tdtree1'>Şema Adı</th>";
				print "\n\t\t\t<th class='tdtree1'>Şema Alt Bölümü</th>";
				print "\n\t\t\t<th class='tdtree1'>Fatura</th>";
				print "\n\t\t\t<th class='tdtree1'>Taşı</th>";
				print "\n\t\t\t<th class='tdtree1'>Kopyala</th>";
				print "\n\t\t\t<th class='tdtree1'>Düzenle</th>";
				print "\n\t</tr></thead><tbody>";
	
				$recyclecount = 0;
	
				//while($ti < $ResultTreeList[0]["_count"])
				{
					if(1)
					{
					$SQ = $_POST["search"]; 
					$where = " AND (ID='".$SQ."')";
					$where1 = " AND (ID='".$SQ."' OR PName like '%".$SQ."%' OR PSirname like '%".$SQ."%' OR RName like '%".$SQ."%' OR RSirname like '%".$SQ."%' OR PProvince like '".$SQ."' OR PProvince2 like '".$SQ."' OR PState like '".$SQ."' OR PState2 like '".$SQ."' OR PCity like '".$SQ."' OR PCity2 like '".$SQ."' OR PDescription like '%".$SQ."%')"; 
					$where2 = " AND (ID='".$SQ."' OR VNumberPlate like '".$SQ."' OR VDName like '%".$SQ."%' OR VDSirname like '%".$SQ."%' OR VDescription like '%".$SQ."%')"; 
					$where3 = " AND (ID='".$SQ."' OR OrganizationName like '".$SQ."' OR ORoute like '%".$SQ."%' OR ODescription like '%".$SQ."%')";
					$where4 = " AND (ID='".$SQ."' OR VNumberPlate like '".$SQ."' OR VRName like '%".$SQ."%' OR VRSirname like '%".$SQ."%' OR VDescription like '%".$SQ."%')";
					$where5 = " AND (ID='".$SQ."' OR OrganizationName like '".$SQ."' OR ORName like '%".$SQ."%' OR ORSirname like '%".$SQ."%' OR ODescription like '%".$SQ."%')";

					 $strnode = "select * from Mtbf_Tree where (User='".$_SESSION["USRID"]."')";
					 $str = "select * from Transport_Passenger where (USERID='".$_SESSION["USRID"]."' ".$where1.")";
					 $strcount = "select count(*) from Transport_Passenger where (USERID='".$_SESSION["USRID"]."' ".$where1.")";
					 $str2 = "select * from Transport_Vehicle where (USERID='".$_SESSION["USRID"]."' ".$where2.")";
					 $str2count = "select count(*) from Transport_Vehicle where (USERID='".$_SESSION["USRID"]."' ".$where2.")";
					 $str3 = "select * from Transport_Organization where (USERID='".$_SESSION["USRID"]."' ".$where3.")";
					 $str3count = "select count(*) from Transport_Organization where (USERID='".$_SESSION["USRID"]."' ".$where3.")";
					 $str4 = "select * from Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."' ".$where4.")";
					 $str4count = "select count(*) from Transport_OrgVehicle where (ORGID='".$_SESSION["ORGID"]."' ".$where4.")";
					 $str5 = "select * from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' ".$where5.")";
					 $str5count = "select count(*) from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' ".$where5.")";
					 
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
							if($irowcolor % 2 == 0)$temclass = "tdgrey";
							else $temclass = "tdlightgrey";
							$irowcolor++;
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
							print "\n\t\t\t<th class='".$temclass."'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
							print "\n\t\t\t<th class='".$temclass."'>Güzergah</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ALL&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Tree"]."'>".$NODELIST[$Row["Tree"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ONE&COMPONENTNAME=".$NODELIST[$Row["Node"]]."&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."'>".$NODELIST[$Row["Node"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&COA=OK&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$Row["OrganizationName"]."' alt='Gelir/Gider &gt;&gt; ".$Row["OrganizationName"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 201)."&MOVE=OK&ID=".$Row["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row["OrganizationName"]."' alt='Taşı &gt;&gt; ".$Row["OrganizationName"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&COPYID=".$Row["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row["OrganizationName"]."' alt='Kopyala &gt;&gt; ".$Row["OrganizationName"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row["OrganizationName"]."' alt='Düzenle &gt;&gt; ".$Row["OrganizationName"]."'></a></td>";						
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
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
							if($irowcolor % 2 == 0)$temclass = "tdgrey";
							else $temclass = "tdlightgrey";
							$irowcolor++;

							print "\n\t\t<tr>";
							print '<td >
									<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
									  <tr> 
										<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
											<tr> 
											  <td width="4" valign="bottom" bgcolor="#0000ff"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
											  <td class="Yazi3bold"><strong>&nbsp;'.$Row["VNumberPlate"].' '.$Row["VDName"].' '.$Row["VDSirname"].'&nbsp;</strong></td>
											</tr>
										  </table></td>
									  </tr>
									</table>
									</td>';
							$titlealt = $Row["VMark"]." ".$Row["VModel"].", ".$Row["VServiceNo"].", ".$Row["VCapacity1"]." + ".$Row["VCapacity2"].", ".$Row["VDName"]." ".$Row["VDSirname"].", ".$Row["VDTelephone"];
							print "\n\t\t\t<th class='".$temclass."'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
							print "\n\t\t\t<th class='".$temclass."'>Araç</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ALL&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Tree"]."'>".$NODELIST[$Row["Tree"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ONE&COMPONENTNAME=".$NODELIST[$Row["Node"]]."&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."'>".$NODELIST[$Row["Node"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&COA=OK&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Masraflar &gt;&gt; ".$Row["VNumberPlate"]."' alt='Masraflar &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 202)."&MOVE=OK&ID=".$Row["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row["VNumberPlate"]."' alt='Taşı &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&COPYID=".$Row["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row["VNumberPlate"]."' alt='Kopyala &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row["VNumberPlate"]."' alt='Düzenle &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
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
							if($irowcolor % 2 == 0)$temclass = "tdgrey";
							else $temclass = "tdlightgrey";
							$irowcolor++;
							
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
							print "\n\t\t\t<th class='".$temclass."'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
							print "\n\t\t\t<th class='".$temclass."'>Yolcu</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ALL&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Tree"]."'>".$NODELIST[$Row["Tree"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&COMPONENT=ONE&COMPONENTNAME=".$NODELIST[$Row["Node"]]."&TREENUMBER=".$Row["Tree"]."&NODENUMBER=".$Row["Node"]."'>".$NODELIST[$Row["Node"]]."</a></th>";
							else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&COA=OK&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."' alt='Gelir &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 203)."&MOVE=OK&ID=".$Row["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."' alt='Taşı &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&COPYID=".$Row["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."' alt='Kopyala &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
							if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."' alt='Düzenle &gt;&gt; ".$Row["PName"]." ".$Row["PSirname"]."'></a></td>";
							else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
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
						if($irowcolor % 2 == 0)$temclass = "tdgrey";
						else $temclass = "tdlightgrey";
						$irowcolor++;
							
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
						print "\n\t\t\t<th class='".$temclass."'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
						print "\n\t\t\t<th class='".$temclass."'>Organizasyon Tanımı</th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."'>--</a></th>";
						else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."'>--</a></th>";
						else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 301)."&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row["OrganizationName"]."' alt='Düzenle &gt;&gt; ".$Row["OrganizationName"]."'></a></td>";
						else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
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
						if($irowcolor % 2 == 0)$temclass = "tdgrey";
						else $temclass = "tdlightgrey";
						$irowcolor++;
						
						print "\n\t\t<tr>";
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#FFFFFF"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3boldwhite" bgcolor="#0000ff"><strong>&nbsp;'.$Row["VNumberPlate"].' '.$Row["VRName"].' '.$Row["VRSirname"].'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						$titlealt = $Row["VLicenseNo"].", ".$Row["VMark"]." ".$Row["VModel"].", ".$Row["VModelYear"].", ".$Row["VServiceNo"].", ".$Row["VCapacity1"]." + ".$Row["VCapacity2"].", ".$Row["VDName"]." ".$Row["VDSirname"].", ".$Row["VDTelephone"];
						print "\n\t\t\t<th class='".$temclass."'> <img src='".$template."page_white_text.gif' width='16' height='16' border='0' title='".$titlealt."' alt='".$titlealt."'> </th>";
						print "\n\t\t\t<th class='".$temclass."'>Araç Tanımı</th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 402)."'>--</a></th>";
						else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 402)."'>--</a></th>";
						else print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row["USERID"]."&RECYCLEBIN=OK'>Silinmiş Ögeler</a></th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						if($Row["Lock"] != -1)print "\n\t\t\t<th class='".$temclass."'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 302)."&EDIT=OK&ID=".$Row["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' alt='Duzenle &gt;&gt; ".$Row["VNumberPlate"]."'></a></td>";
						else print "\n\t\t\t<th class='".$temclass."'>&nbsp;</th>";
						print "\n\t\t</tr>";
						$recyclecount++;
					}
				}
		
				print "</tbody><tfoot><tr><td colspan='9' class='tdtree1' align='center'>Arama Sonucu: ".$recyclecount."</td></tr></tfoot>";
				print "\n</table>";
			}
			else
			{
				echo "Arama kriteri boş geçilemez";
			}

			print "</fieldset>";
			print "</td></tr></table>";
?>
              </td>
          </tr>
        </table>