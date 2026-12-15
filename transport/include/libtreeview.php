<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template;
	ConnectDb();

	$TOTALAMOUNTOFMONEY1 = 0;
	$TOTALAMOUNTOFMONEY2 = 0;
	$TOTALAMOUNTOFMONEY3 = 0;
	$TOTALAMOUNTOFMONEY4 = 0;
?>
       <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
              <?php 
			  if($_SESSION["ORGID"] == $_SESSION["USRID"] 
			  OR $_SESSION["USERLEVEL"] == "Passenger" 
			  OR $_SESSION["USERLEVEL"] == "Vehicle" 
			  OR $_SESSION["USERLEVEL"] == "Organization" 
			  OR $_SESSION["USERLEVEL"] == "All"
			  OR $_SESSION["USERLEVEL"] == "All+Personnel"
			  OR $_SESSION["USERLEVEL"] == "All+Management")
			  {
			  	if(isset($_GET["USERID"]))SystemTreeViewAll($_GET["USERID"]);
				else SystemTreeViewAll("");
			  }
			  else
			  {
			  	SystemTreeView("SelectTreeBox");
			  }
			  
			  ?>
              <?php
	    // STRUCTURE
	  	if(isset($_GET["STRUCTURE"]))
		{

			$TREENUMBER = -$_GET["TREENUMBER"];
			
			if($_SESSION["ORGID"] == $_SESSION["USRID"] 
			OR $_SESSION["USERLEVEL"] == "Passenger" 
			OR $_SESSION["USERLEVEL"] == "Vehicle" 
			OR $_SESSION["USERLEVEL"] == "Organization" 
			OR $_SESSION["USERLEVEL"] == "All"
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management")
			{
				$TREENAME = GetTreeNameAll($TREENUMBER);
			}
			else
			{
				$TREENAME = GetTreeName($TREENUMBER);
			}
			
			print "<table width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."tree_view.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." ".$_LANG['TreeStructure']."' alt='".$TREENAME["Name"]." ".$_LANG['TreeStructure']."' align='absmiddle' /> <a name='A".$_GET["TREENUMBER"]."'>".$TREENAME["Name"]."</a> ".$_LANG['TreeStructure']."</strong></legend>";
			print "<table width='100%'>";
			print "<tr align='center'>";
			print "<td class='tdtree2'>Şema Yapısı</td>";
			print "<td class='tdtree2'>Bilgi</td>";
			print "<td class='tdtree2'>Organizasyon <a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=ORGANIZATIONALL&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><br/><img src='".$template."page_white_excel.gif' width='16' height='16' align='absmiddle' border='0' title='".$TREENAME["Name"]." >> Organizasyon >> Excel' alt='".$TREENAME["Name"]." >> Organizasyon >> Excel' /></a></td>";
			print "<td class='tdtree2'>Araç <a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=VEHICLEALL&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><br/><img src='".$template."page_white_excel.gif' width='16' height='16' align='absmiddle' border='0' title='".$TREENAME["Name"]." >> Araç >> Excel' alt='".$TREENAME["Name"]." >> Araç >> Excel' /></a></td>";
			print "<td class='tdtree2'>Yolcu <a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."USERID=".$TREENAME["User"]."&COMPONENT=PASSENGERALL&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><br/><img src='".$template."page_white_excel.gif' width='16' height='16' align='absmiddle' border='0' title='".$TREENAME["Name"]." >> Yolcu >> Excel' alt='".$TREENAME["Name"]." >> Yolcu >> Excel' /></a></td>";
			print "<td class='tdtree2'>Hepsi</td>";
			print "</tr>";
			print "<tr><td>";
			if($TREENAME["Number"] != "" && $TREENAME["Number"] != 0)$treenumber = " ( ".$TREENAME["Number"]." )";
			else $treenumber = "";
			
			$datevehicle = date("Y-m-d");
			$queryvehicle = "select * from Transport_Vehicle where (`Node` = ".$TREENAME["Number"]." AND `Lock` >= 0 AND  (`GSDate` >= ".$datevehicle." OR `RSDate` >= ".$datevehicle."))";
			$resultvehicle = FetchDb($queryvehicle);
			if(isset($resultvehicle["Going"]) && $resultvehicle["Going"] == 1)$goingvehicle = ", Gidiş";
			else $goingvehicle = "";
			if(isset($resultvehicle["Returning"]) && $resultvehicle["Returning"] == 1)$returningvehicle = ", Dönüş";
			else $returningvehicle = "";
			if(isset($resultvehicle["VAmount"]) && $resultvehicle["VAmount"])$amountvehicle = ", ".$resultvehicle["VAmount"]." ".$_LANG["MoneyUnit"];
			else $amountvehicle = "";
			$queryorganization = "select * from Transport_Organization where (`Node`=".$TREENAME["Number"]." AND `Lock` >= 0)";
			$resultorganization = FetchDb($queryorganization);
			
			print "<a title='".$TREENAME["Name"]." >> ".$_LANG['Components']."' class='tdtree3' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=ONE&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."&COMPONENTNAME=".$TREENAME["Name"]."#A".$_GET["TREENUMBER"]."' />".$TREENAME["Name"].$treenumber.'</a><br>';
			print "</td>";
			
			if(isset($resultorganization["ORoute"]) && isset($resultvehicle["VDName"]) && isset($resultvehicle["VDSirname"]) && isset($resultvehicle["VNumberPlate"]))
			{
				print "<td class='SmallFontGrey'>".$resultorganization["ORoute"]." ".$resultvehicle["VDName"]." ".$resultvehicle["VDSirname"]." ".$resultvehicle["VNumberPlate"].$amountvehicle.$goingvehicle.$returningvehicle."</td>";
			}
			else print "<td class='SmallFontGrey'>".$amountvehicle.$goingvehicle.$returningvehicle."</td>";
			
			print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=ORGANIZATION&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." >> Organizasyon >> Excel' alt='".$TREENAME["Name"]." >> Organizasyon >> Excel' /></a></td>";
			print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=VEHICLE&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." >> Araç >> Excel' alt='".$TREENAME["Name"]." >> Araç >> Excel' /></a></td>";
			print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=PASSENGER&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." >> Yolcu >> Excel' alt='".$TREENAME["Name"]." >> Yolcu >> Excel' /></a></td>";
			print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREENAME["User"]."&COMPONENT=ONE&TREENUMBER=".$_GET["TREENUMBER"]."&NODENUMBER=".$_GET["TREENUMBER"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." >> Hepsi >> Excel' alt='".$TREENAME["Name"]." >> Hepsi >> Excel' /></a></td>";
			print "</tr>";
			if($_SESSION["ORGID"] == $_SESSION["USRID"] 
			OR $_SESSION["USERLEVEL"] == "Passenger" 
			OR $_SESSION["USERLEVEL"] == "Vehicle" 
			OR $_SESSION["USERLEVEL"] == "Organization" 
			OR $_SESSION["USERLEVEL"] == "All"
			OR $_SESSION["USERLEVEL"] == "All+Personnel"
			OR $_SESSION["USERLEVEL"] == "All+Management")
			{
				$TREE = TreeAll($TREENUMBER);
			}
			else
			{
				$TREE = Tree($TREENUMBER);
			}
			
			$i=0;
			
			while($TREE[$i]["Node"] != 0)
			{
				
				
				if($TREE[$i]["Number"] != "" && $TREE[$i]["Number"] != 0)$nodenumber = "( ".$TREE[$i]["Number"]." ) ";
				else $nodenumber = "";
				
				$datevehicle = date("Y-m-d");
				$queryvehicle = "select * from Transport_Vehicle where (`Node`=".$TREE[$i]["Node"]." AND `Lock` >= 0 AND (`GSDate` >= ".$datevehicle." OR `RSDate` >= ".$datevehicle."))";
				
				$resultvehicle = FetchDb($queryvehicle);
				if(isset($resultvehicle["Going"]) && $resultvehicle["Going"] == 1)$goingvehicle = ", Gidiş";
				else $goingvehicle = "";
				if(isset($resultvehicle["Returning"]) && $resultvehicle["Returning"] == 1)$returningvehicle = ", Dönüş";
				else $returningvehicle = "";
				if(isset($resultvehicle["VAmount"]) && $resultvehicle["VAmount"])$amountvehicle = ", ".$resultvehicle["VAmount"]." ".$_LANG["MoneyUnit"];
				else $amountvehicle = "";

				$queryorganization = "select * from `Transport_Organization` where (Node='".$TREE[$i]["Node"]."' AND `Lock` >= 0)";
				$resultorganization = FetchDb($queryorganization);
				
				print "<tr><td>";
				for($j=0; $j <= $TREE[$i]["High"]; $j++)print "&nbsp;&nbsp;&nbsp;";
				echo "&#149;";
				print "<a title='".$TREE[$i]["Name"]." >> ".$_LANG['Components']."' class='tdtree3' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$TREE[$i]["User"]."&COMPONENT=ONE&TREENUMBER=".(-1)*$TREENUMBER."&NODENUMBER=".$TREE[$i]["Node"]."&COMPONENTNAME=".$TREE[$i]["Name"]."#A".$TREE[$i]["Tree"]."' />".$nodenumber.$TREE[$i]["Name"].'</a><br>';
				print "</td>";

				if(isset($resultorganization["ORoute"]) && isset($resultvehicle["VDName"]) && isset($resultvehicle["VDSirname"]) && isset($resultvehicle["VNumberPlate"]))
				{	
					print "<td class='MiddleFontGrey'>".$resultorganization["ORoute"]." ".$resultvehicle["VDName"]." ".$resultvehicle["VDSirname"]." ".$resultvehicle["VNumberPlate"].$amountvehicle.$goingvehicle.$returningvehicle."</td>";
				}
				else print "<td class='SmallFontGrey'>".$amountvehicle.$goingvehicle.$returningvehicle."</td>";
				
				print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREE[$i]["User"]."&COMPONENT=ORGANIZATION&TREENUMBER=".$TREE[$i]["Node"]."&NODENUMBER=".$TREE[$i]["Node"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREE[$i]["Name"]." >> Organizasyon >> Excel' alt='".$TREE[$i]["Name"]." >> Organizasyon >> Excel' /></a></td>";
				print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREE[$i]["User"]."&COMPONENT=VEHICLE&TREENUMBER=".$TREE[$i]["Node"]."&NODENUMBER=".$TREE[$i]["Node"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREE[$i]["Name"]." >> Araç >> Excel' alt='".$TREE[$i]["Name"]." >> Araç >> Excel' /></a></td>";
				print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREE[$i]["User"]."&COMPONENT=PASSENGER&TREENUMBER=".$TREE[$i]["Node"]."&NODENUMBER=".$TREE[$i]["Node"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREE[$i]["Name"]." >> Yolcu >> Excel' alt='".$TREE[$i]["Name"]." >> Yolcu >> Excel' /></a></td>";
				print "<td align='center'><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$TREE[$i]["User"]."&COMPONENT=ONE&TREENUMBER=".$TREE[$i]["Node"]."&NODENUMBER=".$TREE[$i]["Node"]."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$TREE[$i]["Name"]." >> Hepsi >> Excel' alt='".$TREE[$i]["Name"]." >> Hepsi >> Excel' /></a></td>";
				print "</tr>";
				$i++;
			}
			print "</table>";
			print "</fieldset>";
			print "</td></tr></table>";
		}
		  
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				if($_GET["DELETE"] == "VEHICLE")
				{
					//$str = "delete from Transport_Vehicle where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")$str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Vehicle set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_VehicleExpense where (VehicleID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "PASSENGER")
				{
					//$str = "delete from Transport_Passenger where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Passenger" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")$str = "update Transport_Passenger set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Passenger set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}
				else if($_GET["DELETE"] == "ORGANIZATION")
				{
					//$str = "delete from Transport_Organization where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Organization" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")$str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
					else $str = "update Transport_Organization set `Lock` = '-1' where (ID='".$_GET["ID"]."' AND USERID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					//$str = "delete from Transport_OrganizationExpense where (OrganizationID='".$_GET["ID"]."' AND UID='".$_SESSION["USRID"]."')";
					//$Result = QueryDb($str);
				}			
			}
			 
			if(isset($_GET["COMPONENT"]))
			{
				$TREE = $_GET["TREENUMBER"];
				$NODE = $_GET["NODENUMBER"];

				if($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Passenger" 
				OR $_SESSION["USERLEVEL"] == "Vehicle" 
				OR $_SESSION["USERLEVEL"] == "Organization" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$TN = GetTreeNameAll(-$TREE);
					$TempUserID = GetTreeUserID(-$TREE);
				}
				else
				{
					$TN = GetTreeName(-$TREE);
					$TempUserID = $_SESSION["USRID"];
				}
				
				if($_GET["COMPONENT"] == "ALL")
				{
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Passenger" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str = "select 
						*
						from Transport_Passenger where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by PName";
						$strcount = "select count(*) from Transport_Passenger where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by PName";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str = "select 
						*
						from Transport_Passenger where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by PName";
						$strcount = "select count(*) from Transport_Passenger where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by PName";
					}
					else
					{
						$str = "select 
						*
						from Transport_Passenger where 0";
						$strcount = "select count(*) from Transport_Passenger where 0";
					}

					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str2 = "select 
						* 
						from Transport_Vehicle where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by VNumberPlate";
						$str2count = "select count(*) from Transport_Vehicle where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by VNumberPlate";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str2 = "select 
						* 
						from Transport_Vehicle where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by VNumberPlate";
						$str2count = "select count(*) from Transport_Vehicle where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by VNumberPlate";
					}
					else
					{
						$str2 = "select 
						*
						from Transport_Vehicle where 0";
						$str2count = "select count(*) from Transport_Vehicle where 0";
					}
					
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Organization" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str3 = "select 
						*
						from Transport_Organization where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by OrganizationName";
						$str3count = "select count(*) from Transport_Organization where (Tree='".$TREE."' AND USERID='".$TempUserID."'  AND `Lock` >= 0) order by OrganizationName";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str3 = "select 
						*
						from Transport_Organization where (Tree='".$TREE."' AND USERID='".$TempUserID."' AND `Lock` >= 0) order by OrganizationName";
						$str3count = "select count(*) from Transport_Organization where (Tree='".$TREE."' AND USERID='".$TempUserID."'  AND `Lock` >= 0) order by OrganizationName";	
					}
					else
					{
						$str3 = "select 
						*
						from Transport_Organization where 0";
						$str3count = "select count(*) from Transport_Organization where 0";	
					}
				}
				else
				{
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Passenger" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str = "select 
						*
						from Transport_Passenger where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by PName";
						$strcount = "select count(*) from Transport_Passenger where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by PName";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str = "select 
						*
						from Transport_Passenger where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by PName";
						$strcount = "select count(*) from Transport_Passenger where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by PName";
					}
					else
					{
						$str = "select 
						*
						from Transport_Passenger where 0";
						$strcount = "select count(*) from Transport_Passenger where 0";
					}

					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str2 = "select 
						* 
						from Transport_Vehicle where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by VNumberPlate";
						$str2count = "select count(*) from Transport_Vehicle where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by VNumberPlate";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str2 = "select 
						* 
						from Transport_Vehicle where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by VNumberPlate";
						$str2count = "select count(*) from Transport_Vehicle where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by VNumberPlate";
					}
					else
					{
						$str2 = "select 
						* 
						from Transport_Vehicle where 0";
						$str2count = "select count(*) from Transport_Vehicle where 0";
					}
					
					if($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Organization" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management")
					{
						$str3 = "select 
						*
						from Transport_Organization where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by OrganizationName";
						$str3count = "select count(*) from Transport_Organization where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by OrganizationName";
					}
					else if($TempUserID == $_SESSION["USRID"])
					{
						$str3 = "select 
						*
						from Transport_Organization where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by OrganizationName";
						$str3count = "select count(*) from Transport_Organization where (Node='".$NODE."' AND USERID='".$TempUserID."' AND `Lock` >= 0)order by OrganizationName";
					}
					else
					{
						$str3 = "select 
						*
						from Transport_Organization where 0";
						$str3count = "select count(*) from Transport_Organization where 0";
					}
				}

				// ORGANIZASYON
				$Result = QueryDb($str3);
				$ResultCount = FetchDb($str3count);
				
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
					print "<table width='100%'><tr><td>";
					print "<fieldset><legend><strong><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' alt='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' align='absmiddle'/> Organizayon ve Guzergahlar ( <a name='A".$TN["Node"]."'>".$TN["Name"]."</a>".$NODENAME." )</strong></legend>";
	
					print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
					print "\n\t\t<tr>";
					print "\n\t\t\t<th class='thyellow'>Organizasyon Adı</th>";
					print "\n\t\t\t<th class='thyellow'>Güzergah</th>";
					print "\n\t\t\t<th class='thyellow'>Sorumlu Adı</th>";
					print "\n\t\t\t<th class='thyellow'>Telefon</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t\t\t<th class='thyellow'>&nbsp;</th>";
					print "\n\t</tr>";
					$OC = 0;
					$OIncome0 = 0;
					$OIncome1 = 0;
					$OrganizationCount = 0;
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
										  <td width="4" valign="bottom" bgcolor="#FFCC66"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row->OrganizationName.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						print "\n\t\t\t<td class='".$temclass."'>".$Row->ORoute."</th>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->OCRName." ".$Row->OCRSirname."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->OCRTelephone."</th>";
						if($Row->ODescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' title='".$Row->ODescription."' alt='".$Row->ODescription."' /></td>";
						else print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.disabled.gif' width='16' height='16' border='0' alt='".$Row->ODescription."' title='".$Row->ODescription."' /></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row->USERID."&COMPONENT=".$_GET["COMPONENT"]."".$NODENAMELINK."&TREENUMBER=".$TREE."&NODENUMBER=".$NODE."&DELETE=ORGANIZATION&LANGUAGE=".$_LANG["Lang"]."&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' alt='Sil &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&COA=OK&EDIT=OK&ID=".$Row->ID."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' alt='Gelir/Gider &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 201)."&MOVE=OK&ID=".$Row->ID."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' alt='Taşı &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&COPYID=".$Row->ID."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' alt='Kopyala &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Duzenle &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' alt='Duzenle &gt;&gt; ".$Row->OrganizationName." ".$Row->ORoute."' /></a></td>";
						print "\n\t\t</tr>";
						$OC++;
					
						$strorganizationexpense1 = "select sum(OAmount) from Transport_OrganizationExpense where (OrganizationID='".$Row->ID."' AND OIncome=0)";
						$ResultOrganizationExpense1 = FetchDb($strorganizationexpense1);
						$OIncome0 +=  $ResultOrganizationExpense1["sum(OAmount)"];
					
						$strorganizationexpense2 = "select sum(OAmount) from Transport_OrganizationExpense where (OrganizationID='".$Row->ID."' AND OIncome=1)";
						$ResultOrganizationExpense2 = FetchDb($strorganizationexpense2);
						$OIncome1 +=  $ResultOrganizationExpense2["sum(OAmount)"];
					}
					
					
					$MTBF = $OC;
					$TOTALAMOUNTOFMONEY1 += $OIncome1;
					$TOTALAMOUNTOFMONEY2 += $OIncome0;
					$TOTALAMOUNTOFMONEY4 += $OIncome1;
					echo "<tr><th colspan='10' class='thyellow'>Toplam Organizasyon Giderleri = ".number_format(round($OIncome0,2),2,'.',',')." ".$_LANG["MoneyUnit"].",  Toplam Organizasyon Gelirleri = ".number_format(round($OIncome1,2),2,'.',',')." ".$_LANG["MoneyUnit"].", Toplam Organizasyon Güzergahı Sayısı = ".$MTBF."</th></tr>";
					print "\n</table>";
						
					print "</fieldset>";
					print "</td></tr></table>";			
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
					print "<table width='100%'><tr><td>";
					print "<fieldset><legend><strong><img src='".$template."/tree_component.gif' width='16' height='16' border='0' title='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' alt='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' align='absmiddle'> Araçlar ( <a name='A".$TN["Node"]."' />".$TN["Name"]."</a>".$NODENAME." )</strong></legend>";
	
					print "\n\t<table align='center' cellpadding='0' cellspacing='1' width='100%' border='0'>";
					print "\n\t\t<tr>";
					print "\n\t\t\t<th class='thblue' width='100'>Plaka No</th>";
					print "\n\t\t\t<th class='thblue'>Şoför Adı</th>";
					print "\n\t\t\t<th class='thblue'>Telefon</th>";
					print "\n\t\t\t<th class='thblue'>Marka</th>";
					print "\n\t\t\t<th class='thblue'>Servis No</th>";
					print "\n\t\t\t<th class='thblue'>Kapasite</th>";
					print "\n\t\t\t<th class='thblue'>Gidiş</th>";
					print "\n\t\t\t<th class='thblue'>Dönüş</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t\t\t<th class='thblue'>&nbsp;</th>";
					print "\n\t</tr>";
					$MTBF2 = (float)0.0;
					$KM2 = 0;
					$KMGOING = 0;
					$KMRETURNING = 0;
					$TotalExpense = 0;
					$VehicleCount = 0;
					$VIncome0 = 0;
					$VIncome1 = 0;
					$ndate = date("Y-m-d");
					$irowcolor = 0;
					while($Row = $Result->fetch_object())
					{
						if($irowcolor % 2 == 0)$temclass = "tdgrey";
						else $temclass = "tdlightgrey";
						$irowcolor++;
						
						print "\n\t\t<tr>";
						if($ndate <= $Row->GSDate || $ndate <= $Row->RSDate)
						{
						print '<td>
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000">
										<table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#0000FF"><font size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row->VNumberPlate.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						}
						else
						{
						print '<td>
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000">
										<table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#0000FF"><font  size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bggrey" ><strong>&nbsp;'.$Row->VNumberPlate.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						}
						print "\n\t\t\t<td class='".$temclass."'>".$Row->VDName." ".$Row->VDSirname."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->VDTelephone."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->VMark."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->VServiceNo."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->VCapacity1." + ".$Row->VCapacity2."</td>";	
						if($Row->Going)
						{
							$clockdate = ConvertMysqlToHtmlDate($Row->GFDate, ".")." - ". ConvertMysqlToHtmlDate($Row->GSDate, ".");
							$clocktime = ConvertIntToTime($Row->GFTimeHours).":".ConvertIntToTime($Row->GFTimeMinutes)." - ".ConvertIntToTime($Row->GSTimeHours).":".ConvertIntToTime($Row->GSTimeMinutes);
							print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."/clock.gif' width='16' height='16' align='absmiddle' border='0' title='".$clockdate." \n ".$clocktime." \n".$Row->GDistance." Km' alt='".$clockdate."\n".$clocktime."\n".$Row->GDistance." Km' /></td>";
						}
						else print "\n\t\t\t<td class='".$temclass."'>&nbsp;</td>";
						if($Row->Returning)
						{
							$clockdate = ConvertMysqlToHtmlDate($Row->RFDate, ".")." - ". ConvertMysqlToHtmlDate($Row->RSDate, ".");
							$clocktime = ConvertIntToTime($Row->RFTimeHours).":".ConvertIntToTime($Row->RFTimeMinutes)." - ".ConvertIntToTime($Row->RSTimeHours).":".ConvertIntToTime($Row->RSTimeMinutes);
							print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."clock.gif' width='16' height='16' align='absmiddle' border='0' title='".$clockdate." \n".$clocktime." \n".$Row->RDistance." Km' alt='".$clockdate."\n".$clocktime."\n".$Row->RDistance." Km' /></td>";
						}
						else print "\n\t\t\t<td class='".$temclass."'>&nbsp;</td>";
						if($Row->VDescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' title='".$Row->VDescription."' alt='".$Row->VDescription."' /></td>";
						else print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.disabled.gif' width='16' height='16' border='0' title='".$Row->VDescription."' alt='".$Row->VDescription."' /></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row->USERID."&COMPONENT=".$_GET["COMPONENT"]."".$NODENAMELINK."&TREENUMBER=".$TREE."&NODENUMBER=".$NODE."&DELETE=VEHICLE&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->VNumberPlate."' alt='Sil &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&COA=OK&EDIT=OK&ID=".$Row->ID."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$Row->VNumberPlate."' alt='Gelir/Gider &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 202)."&MOVE=OK&ID=".$Row->ID."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row->VNumberPlate."' alt='Taşı &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&COPYID=".$Row->ID."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row->VNumberPlate."' alt='Kopyala &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", 102)."&COA3=OK&EDIT=OK&ID=".$Row->ID."' target='_blank'><img src='".$template."arac.4.17x16.gif' width='17' height='16' border='0'  title='Haraket Fişi &gt;&gt; ".$Row->VNumberPlate."' alt='Haraket Fişi &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0'  title='Düzenle &gt;&gt; ".$Row->VNumberPlate."' alt='Düzenle &gt;&gt; ".$Row->VNumberPlate."' /></a></td>";
						print "\n\t\t</tr>";
										
						$strvehicleexpense1 = "select sum(VEAmount) from Transport_VehicleExpense where (VehicleID='".$Row->ID."' AND VEIncome=0)";
						$ResultVehicleExpense1 = FetchDb($strvehicleexpense1);
						$VIncome0 +=  $ResultVehicleExpense1["sum(VEAmount)"];
					
						$strvehicleexpense2 = "select sum(VEAmount) from Transport_VehicleExpense where (VehicleID='".$Row->ID."' AND VEIncome=1)";
						$ResultVehicleExpense2 = FetchDb($strvehicleexpense2);
						$VIncome1 +=  $ResultVehicleExpense2["sum(VEAmount)"];
	
						$tempGDistance = intval(str_replace(' km', '', $Row->GDistance));
						$tempRDistance = intval(str_replace(' km', '', $Row->RDistance));

						if($Row->Going)$KMGOING += intval($tempGDistance);
						if($Row->Returning)$KMRETURNING += intval($tempRDistance);
						$VehicleCount++;
					}
					
					$TOTALAMOUNTOFMONEY1 += $VIncome1;
					$TOTALAMOUNTOFMONEY2 += $VIncome0;
					$TOTALAMOUNTOFMONEY4 += $VIncome1;
					echo "<tr><th colspan='15' class='thblue'>Toplam Araç Giderleri = ".number_format(round($VIncome0,2),2,'.',',')." ".$_LANG["MoneyUnit"].", Toplam Araç Gelirleri = ".number_format(round($VIncome1,2),2,'.',',')." ".$_LANG["MoneyUnit"].", Toplam Gidiş Mesafesi ".$KMGOING.", Toplam Dönüş Mesafesi ".$KMRETURNING." Km<br/>Toplam Araç Sayısı ".$VehicleCount."</th></tr>";
					print "\n</table>";
						
					print "</fieldset>";
					print "</td></tr></table>";
				}
				
				// YOLCU
				$Result = QueryDb($str);
				$ResultCount = FetchDb($strcount);
				$ROUTES["Count"] = 0;
				$ROUTES2["Count"] = 0;
				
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
					print "<table width='100%'><tr><td>";
					//print "<a name='".$TN["Node"]."' />ss";
					//print "<a name='".$TN["Name"]."' />";
					print "<fieldset><legend><strong><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' alt='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' align='absmiddle'> Yolcular ( <a name='A".$TN["Node"]."'>".$TN["Name"]."</a>".$NODENAME." )</strong></legend>";
					print "\n\t<table align='center' cellpadding='0' cellspacing='1' border='0' width='100%'>";
					print "\n\t\t<tr>";
					print "\n\t\t\t<th class='thred'>Adı Soyadı</th>";
					print "\n\t\t\t<th class='thred'>T.C. Kimlik</th>";
					print "\n\t\t\t<th class='thred'>Sorumlu Adı Soyadı</th>";
					print "\n\t\t\t<th class='thred'>Telefon</th>";
					print "\n\t\t\t<th class='thred'>Statü</th>";
					print "\n\t\t\t<th class='thred'>Gidiş</th>";
					print "\n\t\t\t<th class='thred'>Dönüş</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t\t\t<th class='thred'>&nbsp;</th>";
					print "\n\t</tr>";
					$MTBF2 = (float)0.0;
					$P2 = 0;
					$MP = 0;
					$INDIRIMLIK = 0;
					$KASATOPLAM = 0;
					$thisday = date("d");
					$thismount = date("m");
					$thisyear = date("Y");
					$thisdate = date("Y-m-d");
					$ndate = date("Y-m-d");
					$irowcolor = 0;
					while($Row = $Result->fetch_object())
					{
						if($irowcolor % 2 == 0)$temclass = "tdgrey";
						else $temclass = "tdlightgrey";
						$irowcolor++;
						
						print "\n\t\t<tr>";
						if($ndate <= $Row->GSDate || $ndate <= $Row->RSDate)
						{
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#F83D12"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bold"><strong>&nbsp;'.$Row->PName." ".$Row->PSirname.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						}
						else
						{
						print '<td >
								<table width="100%" border="1" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
								  <tr> 
									<td bordercolor="#000000"><table width="100%" border="0" cellspacing="0" cellpadding="0">
										<tr> 
										  <td width="4" valign="bottom" bgcolor="#F83D12"><font color="#FFFFFF" size="0" face="Arial, Helvetica, sans-serif">&nbsp;&nbsp;</font></td>
										  <td class="Yazi3bggrey"><strong>&nbsp;'.$Row->PName." ".$Row->PSirname.'&nbsp;</strong></td>
										</tr>
									  </table></td>
								  </tr>
								</table>
								</td>';
						}
						print "\n\t\t\t<td class='".$temclass."'>".$Row->PSSN."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->RName." ".$Row->RSirname."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->PTelephone."</td>";
						print "\n\t\t\t<td class='".$temclass."'>".$Row->PStatus."</td>";
						
						if($Row->Going)
						{
							$clockdate = ConvertMysqlToHtmlDate($Row->GFDate, ".")." - ". ConvertMysqlToHtmlDate($Row->GSDate, ".");
							$clocktime = ConvertIntToTime($Row->GFTimeHours).":".ConvertIntToTime($Row->GFTimeMinutes)." - ".ConvertIntToTime($Row->GSTimeHours).":".ConvertIntToTime($Row->GSTimeMinutes);
							$address = $Row->PAddress." ".$Row->PProvince." ".$Row->PState." ".$Row->PCity;
							print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."/clock.gif' width='16' height='16' align='absmiddle' border='0' title='".$address." \n ".$clockdate." \n ".$clocktime." \n".$Row->GDistance." Km' alt='".$clockdate."\n".$clocktime."\n".$Row->GDistance." Km' /></td>";
						}
						else print "\n\t\t\t<td class='".$temclass."'>&nbsp;</td>";
						if($Row->Returning)
						{
							$clockdate = ConvertMysqlToHtmlDate($Row->RFDate, ".")." - ". ConvertMysqlToHtmlDate($Row->RSDate, ".");
							$clocktime = ConvertIntToTime($Row->RFTimeHours).":".ConvertIntToTime($Row->RFTimeMinutes)." - ".ConvertIntToTime($Row->RSTimeHours).":".ConvertIntToTime($Row->RSTimeMinutes);
							$address = $Row->PAddress2." ".$Row->PProvince2." ".$Row->PState2." ".$Row->PCity2;
							print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."clock.gif' width='16' height='16' align='absmiddle' border='0' title='".$address." \n ".$clockdate." \n".$clocktime." \n".$Row->RDistance." Km' alt='".$clockdate."\n".$clocktime."\n".$Row->RDistance." Km' /></td>";
						}
						else print "\n\t\t\t<td class='".$temclass."' align='center'>&nbsp;</td>";
						if($Row->PDescription != "")print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.enabled.gif' width='16' height='16' border='0' title='".$Row->PDescription."' alt='".$Row->PDescription."' /></td>";
						else print "\n\t\t\t<td class='".$temclass."' align='center'><img src='".$template."info.disabled.gif' width='16' height='16' border='0' alt='".$Row->PDescription."' /></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$Row->USERID."&COMPONENT=".$_GET["COMPONENT"]."".$NODENAMELINK."&TREENUMBER=".$TREE."&NODENUMBER=".$NODE."&DELETE=PASSENGER&ID=".$Row->ID."'><img src='".$template."layout_delete.gif' width='16' height='16' border='0' title='Sil &gt;&gt; ".$Row->PName." ".$Row->PSirname."' alt='Sil &gt;&gt; ".$Row->PName." ".$Row->PSirname."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&COA=OK&EDIT=OK&ID=".$Row->ID."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir &gt;&gt; ".$Row->PName." ".$Row->PSirname."' alt='Gelir &gt;&gt; ".$Row->PName." ".$Row->PSirname."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 203)."&MOVE=OK&ID=".$Row->ID."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$Row->PName." ".$Row->PSirname."' alt='Taşı &gt;&gt; ".$Row->PName." ".$Row->PSirname."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&COPYID=".$Row->ID."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$Row->PName." ".$Row->PSirname."' alt='Kopyala &gt;&gt; ".$Row->PName." ".$Row->PSirname."' /></a></td>";
						print "\n\t\t\t<td class='".$temclass."' align='center'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&ID=".$Row->ID."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$Row->PName." ".$Row->PSirname."' alt='Düzenle &gt;&gt; ".$Row->PName." ".$Row->PSirname."' /></a></td>";
						print "\n\t\t</tr>";
						$MTBF2 += (float)$Row->PPrice;
						
						$ROUTES[$Row->PState]["Name"] = $Row->PState;
						if(!isset($ROUTES[$Row->PState]["Count"])){ $ROUTES[$Row->PState]["Count"] = 1; $ROUTES["Count"]++; }
						else $ROUTES[$Row->PState]["Count"] += 1;
						
						if($Row->PProvince != "")
						{
							$ROUTES2[$Row->PProvince]["Name"] = $Row->PProvince;
							if(!isset($ROUTES2[$Row->PProvince]["Count"])){ $ROUTES2[$Row->PProvince]["Count"] = 1; $ROUTES2["Count"]++; }
							else $ROUTES2[$Row->PProvince]["Count"] += 1;
						}
						
						$currentdate = $Row->GSDate;
						$passdate = $Row->GFDate;
						$cdate = ConvertMysqlTodmY($currentdate);
						$passdate = ConvertMysqlTodmY($Row->GFDate);
						
						if(($cdate["Y"] == $thisyear) && ($cdate["m"] == $thismount) && ($cdate["d"] >= $thisday))
						{
							$carryx = 0;
							if(($passdate["Y"] == $thisyear) && ($passdate["m"] == $thismount))
							{
								$carryx = $passdate["d"];
							}
							
							$carry = $cdate["d"] + 0 - $carryx;
							$MPTemp = ($Row->PMediatorPortion * ($carry/31));
							$MPTemp = number_format($MPTemp ,2,'.','');
							$MP += $MPTemp;
						}
						else if($thisdate < $currentdate)
						{
							$MP += $Row->PMediatorPortion;
						}
						else
						{
							if($cdate["Y"] < $thisyear)
							{
								;
							}
							else if($cdate["m"] < $thismount)
							{
								;
							}
							else
							{
								$carryx = 0;
								if(($passdate["Y"] == $thisyear) && ($passdate["m"] == $thismount))
								{
									$carryx = $passdate["d"];
								}
	
								$carry = $cdate["d"] + 0 - $carryx;
								$MPTemp = ($Row->PMediatorPortion * ($carry/31));
								$MPTemp = number_format($MPTemp ,2,'.','');
								$MP += $MPTemp;
							}
						}
						$INDIRIMLIKTEMP = $Row->PPrice - ($Row->PPrice * $Row->PDiscount/100);
						$INDIRIMLIKTEMP = $INDIRIMLIKTEMP - $Row->PDiscount2;
						$INDIRIMLIKTEMP = $MPTemp = number_format($INDIRIMLIKTEMP ,2,'.','');
						$INDIRIMLIK += $INDIRIMLIKTEMP;
						$KASATOPLAMTEMP = PassengerSafeBox($Row->ID);
						$KASATOPLAM += $KASATOPLAMTEMP;
						$P2++;
					}
					
					$MTBF = $MTBF2;
					$i = 0;
					$routetext = "";
					foreach($ROUTES as $key => $value)
					{
						if($key != "Count")$routetext .= " (".$ROUTES[$key]["Name"].":".$ROUTES[$key]["Count"].")";
					}
					
					$i = 0;
					$routetext2 = "";
					foreach($ROUTES2 as $key => $value)
					{
						if($key != "Count")$routetext2 .= " (".$ROUTES2[$key]["Name"].":".$ROUTES2[$key]["Count"].")";
					}
					
					
					$TOTALAMOUNTOFMONEY1 += $KASATOPLAM;
					$TOTALAMOUNTOFMONEY4 += $INDIRIMLIK;

					echo "<tr><th colspan='13' class='thred'>İndirimsiz Kazanç = ".number_format(round($MTBF,2),2,'.',',')." ".$_LANG["MoneyUnit"].", İndirimli Kazanç = ".number_format(round($INDIRIMLIK,2),2,'.',',')." ".$_LANG["MoneyUnit"].", Kasa Toplamı = ".number_format(round($KASATOPLAM,2),2,'.',',')." ".$_LANG["MoneyUnit"]."<br/> Toplam Aracı Payı= ".$MP." ".$_LANG["MoneyUnit"].", Toplam Yolcu Sayısı ".$P2." Kişi<br/>".$routetext."<br/><br/>".$routetext2."</th></tr>";
					print "\n</table>";
					print "</fieldset>";
					print "</td></tr></table>";
				}
				else
				{
					;
				}

				if($_GET["COMPONENT"] == "ALL" AND
				($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Single" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management"))
				{
					$text = (number_format(round($TOTALAMOUNTOFMONEY4,2),2,'.',','))." / ".number_format(round(($TOTALAMOUNTOFMONEY1-$TOTALAMOUNTOFMONEY2),2),2,'.',',');
					$sql = "select MTBF from Mtbf_Tree where Node='".$NODE."'";
					$RowC = FetchDb($sql);
					
					if($RowC["MTBF"] != $text)
					{
						$str = "update Mtbf_Tree set MTBF='".$text."' where Node='".$NODE."'";
						$Row2 = QueryDb($str);
					}
				}
			}
?>
              </td>
          </tr>
        </table>