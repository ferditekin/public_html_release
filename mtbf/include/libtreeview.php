<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
              <?php SystemTreeView("SelectTreeBox"); ?>
              <?php
	    // STRUCTURE
	  	if(isset($_GET["STRUCTURE"]))
		{
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
			$xordNode = $xorCrypt->decrypt($MID);
			if(is_numeric($xordNode));
			else $xordNode = 0;
		
			$TREENUMBER = -$xordNode;
			$TREENAME = GetTreeName($TREENUMBER);

			$TREE = Tree($TREENUMBER);

			print "<table width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."tree_view.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." ".$_LANG['TreeStructure']."' alt='".$TREENAME["Name"]." ".$_LANG['TreeStructure']."' align='absmiddle'> <a name='".str_replace(" ","+",$_GET["TREENUMBER"])."'>".$TREENAME["Name"]."</a> ".$_LANG['TreeStructure']."</strong></legend>";
			
			$strtext = "select NodeText from Mtbf_TreeText where UserID='".$_SESSION["USRID"]."' AND NodeID='".$xordNode."'";
			$ResultText = FetchDb($strtext);
			
			print "<a title='".$TREENAME["Name"]." ".$_LANG['Components']."' class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&COMPONENT=ONE&TREENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&NODENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&COMPONENTNAME=".$TREENAME["Name"]."#".str_replace(" ","+",$_GET["TREENUMBER"])."'>".$TREENAME["Name"].'</a><br/>'.str_replace("\n","<br/>",html_entity_decode($ResultText["NodeText"], ENT_QUOTES));
			
			$i=0;
			while($TREE[$i]["Node"] != 0)
			{
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$xoreNode = $xorCrypt->encrypt($TREE[$i]["Node"]);
			
				$strtext = "select NodeText from Mtbf_TreeText where UserID='".$_SESSION["USRID"]."' AND NodeID='".$TREE[$i]["Node"]."'";
				$ResultText = FetchDb($strtext);
				
				//for($j=0; $j <= $TREE[$i]["High"]; $j++)print "&nbsp;&nbsp;&nbsp;";
				//echo "&#149;";
				print "<p style='margin-left:".(8*($TREE[$i]["High"]))."px;'><a title='".$TREE[$i]["Name"]." ".$_LANG['Components']."' class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ON&TREENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&NODENUMBER=".$xoreNode."&COMPONENTNAME=".$TREE[$i]["Name"]."#".$xoreNode."'>".$TREE[$i]["Name"].'</a><br/>'.str_replace("\n","<br/>",html_entity_decode($ResultText["NodeText"], ENT_QUOTES)).'</p>';
				$i++;
			}
			print "</fieldset>";
			print "</td></tr></table>";
		}
		
	    // PFTA STRUCTURE
	  	if(isset($_GET["PFTASTRUCTURE"]))
		{
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
			$xordNode = $xorCrypt->decrypt($MID);
			if(is_numeric($xordNode));
			else $xordNode = 0;
			
			$TREENUMBER = -$xordNode;
			$TREENAME = GetTreeName($TREENUMBER);

			$TREE = Tree($TREENUMBER);
			
			$LOGICTREE = $TREE;

			$FTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
			$PFTA = 0;
			
			if($TREENAME["LOGIC"] == "VOID")
			{
				$logicsymbol = "<font size='1' color='#F83D12'><code>(".$_LANG['LOGIC']['OR'].")</code></font>";
				$PFTA = $pftasubtotal = $FTA[$TREENAME["Node"]]["TOTAL"];
				$fitsubtotal = $FTA[$TREENAME["Node"]]["FIT"];
				$mtbfsubtotal = $FTA[$TREENAME["Node"]]["MTBF"];
				$costsubtotal = $FTA[$TREENAME["Node"]]["COST"];
			}
			else if($TREENAME["LOGIC"] == "OR" || $TREENAME["LOGIC"] == "AND")
			{
				$logicsymbol = "<font size='1' color='#F83D12'><code>(".$TREENAME["LOGIC"].")</code></font>";
				$PFTA = $pftasubtotal = $FTA[$TREENAME["Node"]]["TOTAL"];
				$fitsubtotal = $FTA[$TREENAME["Node"]]["FIT"];
				$mtbfsubtotal = $FTA[$TREENAME["Node"]]["MTBF"];
				$costsubtotal = $FTA[$TREENAME["Node"]]["COST"];
			}
			else
			{
				$logicsymbol = "<font size='1' color='#F83D12'><code>(".$_LANG['LOGIC']['OR'].")</code></font>";
				$PFTA = $pftasubtotal = $FTA[$TREENAME["Node"]]["TOTAL"];
				$fitsubtotal = $FTA[$TREENAME["Node"]]["FIT"];
				$mtbfsubtotal = $FTA[$TREENAME["Node"]]["MTBF"];
				$costsubtotal = $FTA[$TREENAME["Node"]]["COST"];
			}
			
			$subtotals = "";
			if($mtbfsubtotal != "")$subtotals .= $_LANG["MTBF"]."=".$mtbfsubtotal." ";
			if($pftasubtotal != "")$subtotals .= $_LANG["PFTA"]."=".$pftasubtotal." ";
			if($fitsubtotal != "")$subtotals .= $_LANG["FITShort"]."=".$fitsubtotal." ";
			if($costsubtotal != "")$subtotals .= $_LANG["COST"]."=".$costsubtotal." ";
			
			print "<table width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."pfta_view.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." ".$_LANG['PFTAStructure']."' alt='".$TREENAME["Name"]." ".$_LANG['PFTAStructure']."' align='absmiddle'> <a name='".str_replace(" ","+",$_GET["TREENUMBER"])."'>".$TREENAME["Name"]."</a> ".$_LANG['PFTAStructure']."</strong></legend>";
			print "<a title='".$TREENAME["Name"]." ".$_LANG['Components']."' class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ONE&TREENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&NODENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&COMPONENTNAME=".$TREENAME["Name"]."#".str_replace(" ","+",$_GET["TREENUMBER"])."'>".$TREENAME["Name"].'</a> <font size="1" color="#999999"><code>'.$subtotals.'</code></font><br/>';
			print $logicsymbol."<br/>";

			$i=0;
			while($TREE[$i]["Node"] != 0)
			{
				if($TREE[$i]["LOGIC"] == "VOID")
				{
					$logicsymbol = "<font size='1' color='#F83D12'><code>(".$_LANG['LOGIC']['OR'].")</code></font>";
					$pftasubtotal = $FTA[$TREE[$i]["Node"]]["TOTAL"];
					$fitsubtotal = $FTA[$TREE[$i]["Node"]]["FIT"];
					$mtbfsubtotal = $FTA[$TREE[$i]["Node"]]["MTBF"];
					$costsubtotal = $FTA[$TREE[$i]["Node"]]["COST"];
				}
				else if($TREE[$i]["LOGIC"] == "OR" || $TREE[$i]["LOGIC"] == "AND")
				{
					$logicsymbol = "<font size='1' color='#F83D12'><code>(".$TREE[$i]["LOGIC"].")</code></font>";
					$pftasubtotal = $FTA[$TREE[$i]["Node"]]["TOTAL"];
					$fitsubtotal = $FTA[$TREE[$i]["Node"]]["FIT"];
					$mtbfsubtotal = $FTA[$TREE[$i]["Node"]]["MTBF"];
					$costsubtotal = $FTA[$TREE[$i]["Node"]]["COST"];
				}
				else 
				{
					$logicsymbol = "<font size='1' color='#F83D12'><code>(".$_LANG['LOGIC']['OR'].")</code></font>";
					$pftasubtotal = $FTA[$TREE[$i]["Node"]]["TOTAL"];
					$fitsubtotal = $FTA[$TREE[$i]["Node"]]["FIT"];
					$mtbfsubtotal = $FTA[$TREE[$i]["Node"]]["MTBF"];
					$costsubtotal = $FTA[$TREE[$i]["Node"]]["COST"];
				}

				$subtotals = "";
				if($mtbfsubtotal != "")$subtotals .= $_LANG["MTBF"]."=".$mtbfsubtotal." ";
				if($pftasubtotal != "")$subtotals .= $_LANG["PFTA"]."=".$pftasubtotal." ";
				if($fitsubtotal != "")$subtotals .= $_LANG["FITShort"]."=".$fitsubtotal." ";
				if($costsubtotal != "")$subtotals .= $_LANG["COST"]."=".$costsubtotal." ";
			
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$xoreNode = $xorCrypt->encrypt($TREE[$i]["Node"]);
				
				for($j=0; $j <= $TREE[$i]["High"]; $j++)print "&nbsp;&nbsp;&nbsp;";
				echo "&#149;";
				print "<a title='".$TREE[$i]["Name"]." ".$_LANG['Components']."' class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ON&TREENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&NODENUMBER=".$xoreNode."&COMPONENTNAME=".$TREE[$i]["Name"]."#".$xoreNode."'>".$TREE[$i]["Name"].'</a> <font size="1" color="#999999"><code>'.$subtotals.'</code></font><br/>';
				for($j=0; $j <= $TREE[$i]["High"]; $j++)print "&nbsp;&nbsp;&nbsp;"; print $logicsymbol; print "<br/>"; 
				$i++;
			}
			print "</fieldset>";
			print "</td></tr></table>";
			
			$str = "update Mtbf_Tree set PFTA='".$PFTA."' where Node='".$TREENAME["Node"]."' AND User='".$_SESSION["USRID"]."'";
			$Row2 = QueryDb($str);
			
		}
		  
			// COMPONENT
			if(isset($_GET["DELETE"]))
			{
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["DTREE"]);
				$xordDTree = $xorCrypt->decrypt($MID);
				if(is_numeric($xordDTree));
				else $xordDTree = 0;

				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["DNODE"]);
				$xordDNode = $xorCrypt->decrypt($MID);
				if(is_numeric($xordDNode));
				else $xordDNode = 0;
				
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["DNAME"]);
				$xordDComp = $xorCrypt->decrypt($MID);
				if(is_numeric($xordDComp));
				else $xordDComp = 0;
				
				$str = "delete from Mtbf_Components where (Tree='".$xordDTree."' AND Node='".$xordDNode."' AND ID='".$xordDComp."' AND LOGID='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
			}

			if(isset($_GET["COMPONENT"]))
			{
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
				$xordTree = $xorCrypt->decrypt($MID);
				if(is_numeric($xordTree));
				else $xordTree = 0;
				
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["NODENUMBER"]);
				$xordNode = $xorCrypt->decrypt($MID);
				if(is_numeric($xordNode));
				else $xordNode = 0;
				
				$TREE = $xordTree;
				$NODE = $xordNode;
				$TN = GetTreeName(-$TREE);
				
				if($_GET["COMPONENT"] == "ALL")
				 $str = "select * from Mtbf_Components where (Tree='".$TREE."' AND LOGID='".$_SESSION["USRID"]."') order by Name";
				else
				 $str = "select * from Mtbf_Components where (Node='".$NODE."' AND LOGID='".$_SESSION["USRID"]."')order by Name";
				
				$Result = QueryDb($str);
				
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

				print "<table width='100%'><tr><td>";
				print "<fieldset><legend><strong><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' alt='".$TN["Name"].$NODENAME." ".$_LANG['TreeComponents']."' align='absmiddle'> <a name='".str_replace(" ","+",$_GET["NODENUMBER"])."'>".$TN["Name"].$NODENAME."</a> ".$_LANG['TreeComponents']."</strong></legend>";

				print "\n\t<table align='center' width='100%' cellspacing='1' border='0'>";
				print "\n\t\t<tr>";
				print "\n\t\t\t<th class='td1'>&nbsp;</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['Reference']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['FR']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['PFTA']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['Cost']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['SectionName']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['PartName']."</th>";
				print "\n\t\t\t<th class='td1' width='80'>".$_LANG['DateName']."</th>";
				print "\n\t\t\t<th class='td1'>".$_LANG['TimeName']."</th>";
				print "\n\t\t\t<th class='td1'>&nbsp;</th>";
				print "\n\t\t\t<th class='td1'>&nbsp;</th>";
				print "\n\t\t\t<th class='td1'>&nbsp;</th>";
				print "\n\t</tr>";
				$MTBF2 = (float)0.0;
				$FIT = (float)0.0;
				$COST = (float)0.0;
				$COUNT = 0;
				$rowcolors = "";
				while($Row = mysql_fetch_assoc($Result))
				{
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDTree = $xorCrypt->encrypt($Row["Tree"]);

					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDNode = $xorCrypt->encrypt($Row["Node"]);
					
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDComp = $xorCrypt->encrypt($Row["ID"]);
					
					$strtreetext = "select Name from Mtbf_Tree where (Node='".$Row["Node"]."' AND User='".$_SESSION["USRID"]."')";
					$RowText = FetchDb($strtreetext);
					
					if($COUNT % 2 == 0)$rowcolors = "class='td2'";
					else $rowcolors = "class='td5'";

					print "\n\t\t<tr ".$rowcolors.">";
					
					print "\n\t\t\t<td>
					<a ".$RowText["Name"]." &gt;&gt; ".$Row["Name"]." class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ON&TREENUMBER=".$xoreDTree."&NODENUMBER=".$xoreDNode."&COMPONENTNAME=".$RowText["Name"]."#".$xoreDNode."'><img src='".$template."plugin.gif' align='absmiddle' width='16' height='16' border='0' title='".$RowText["Name"]." &gt;&gt; ".$Row["Name"]."' alt='".$RowText["Name"]." &gt;&gt; ".$Row["Name"]."'></a>
					</td>";
					print "\n\t\t\t<td>".$Row["Name"]."</td>";
					print "\n\t\t\t<td  align='right'>".$Row["mtbf"]."</td>";
					print "\n\t\t\t<td  align='right'>".$Row["PFTA"]."</td>";
					print "\n\t\t\t<td align='right'>".$Row["COST"]."</td>";
					print "\n\t\t\t<td>".$WEB[$URLPE["Language"]][$Row["SECTIONNO"]]["Title"]."</td>";
					print "\n\t\t\t<td>".$WEB[$URLPE["Language"]][$Row["PARTNO"]]["Title"]."</td>";					
					print "\n\t\t\t<td>".$Row["Date"]."</td>";
					print "\n\t\t\t<td>".$Row["Time"]."</td>";
					if($Row["INFO"] != "")print "\n\t\t\t<td align='center'><img src='".$template."info.enabled.gif' align='absmiddle' width='16' height='16' title='".$Row["INFO"]."' alt='".$Row["INFO"]."'></td>";
					else print "\n\t\t\t<td align='center'><img src='".$template."info.disabled.gif' align='absmiddle' width='16' height='16' title='".$Row["INFO"]."' alt='".$Row["INFO"]."'></td>";
					print "\n\t\t\t<th align='center'><a title='".$_LANG['Delete']." ".$Row["Name"]."' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=".$_GET["COMPONENT"]."".$NODENAMELINK."&TREENUMBER=".str_replace(" ","+",$_GET["TREENUMBER"])."&NODENUMBER=".$_GET["NODENUMBER"]."&DELETE=OK&DTREE=".$xoreDTree."&DNODE=".$xoreDNode."&DNAME=".$xoreDComp."#".$_GET["NODENUMBER"]."'><img src='".$template."calculator_delete.gif' width='16' height='16' border='0' alt='".$_LANG['Delete']." ".$Row["Name"]."'></a></td>";
					print "\n\t\t\t<th align='center'><a title='".$_LANG['Edit']." ".$Row["Name"]."' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Row["PARTNO"])."&EDIT=".$xoreDComp."'><img title='".$_LANG['Edit']." ".$Row["Name"]."' src='".$template."calculator_edit.gif' width='16' height='16' border='0' alt='".$_LANG['Edit']." ".$Row["Name"]."'></a></td>";
					print "\n\t\t</tr>";
					$MTBF2 += (float)$Row["mtbf"];
					$COST += $Row["COST"];
					$COUNT++;
				}
				
				if($MTBF2 == 0)
				{
					$MTBF = "&infin;";
					$FIT = 0.0;
				}
				else
				{
					$MTBF = (float)(1000000/($MTBF2));
					$FIT = (1000000/$MTBF);
				}
				
				$TREENUMBER = -$xordTree;
				$TREENAME = GetTreeName($TREENUMBER);
				$TREE = Tree($TREENUMBER);
				$LOGICTREE = $TREE;
				$PFTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
				
				echo "<tr><td colspan='12' class='td1' align='left'> ".$_LANG['ComponentQuantity']." = ".$COUNT." <hr>".$_LANG['MTBFSubTotal']." = ".$PFTA[$NODE]["MTBF"]." ".$_LANG['Hours']." <br/> ".$_LANG["PFTASubTotal"]." = ".$PFTA[$NODE]["TOTAL"]." <br/> ".$_LANG['FITSubTotal']." = ".$PFTA[$NODE]["FIT"]." <br/> ".$_LANG['COSTSubTotal']." = ".$PFTA[$NODE]["COST"]."</td></tr>";
				print "\n</table>";
				if(isset($MTBF))
				{
					if(isset($_GET["COMPONENT"]))
					{
						if($_GET["COMPONENT"] == "ALL")
						{
							$str = "update Mtbf_Tree set MTBF='".$MTBF."' where Node='".$NODE."' AND User='".$_SESSION["USRID"]."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set FIT='".$FIT."' where Node='".$NODE."' AND User='".$_SESSION["USRID"]."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set COST='".$COST."' where Node='".$NODE."' AND User='".$_SESSION["USRID"]."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set PFTA='".$PFTA[$NODE]["TOTAL"]."' where Node='".$NODE."' AND User='".$_SESSION["USRID"]."'";
							$Row2 = QueryDb($str);
						}
					}
				}
					
				print "</fieldset>";
				print "</td></tr></table>";			
			}

		?>
              </td>
          </tr>
        </table>
<br>
