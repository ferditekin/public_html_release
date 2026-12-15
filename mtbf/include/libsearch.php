<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");
	global $template, $URLPE;
?>

     <table width="100%"><tr><td>
	  <fieldset>
              
            <legend><strong><img src="<?php print $template; ?>search_result.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG["Search"]; ?>" title="<?php print $_LANG["Search"]; ?>"/> 
            <span class="Yazi2"><?php print $_LANG["Search"]; ?> 
            </span></strong></legend>
              <table class="Yazi2" width="100%">
                <tr align="center"> 
                <td class="td2"><?php print $_LANG["Name"]; ?><br /> </td>
                  <td class="td2"><?php print $_LANG["MTBF"] ?></td>
                  <td class="td2"><?php print $_LANG["Company"] ?></td>
                  <td class="td2"><?php print $_LANG["PartText"]."/".$_LANG["SystemTree"]; ?></td>
                  
                <td class="td2"><?php print $_LANG["Information"]; ?></td>
                  <td class="td2"><?php print $_LANG["RecordType"] ?></td>
                <td class="td2"><?php print $_LANG["Detail"] ?></td>
                </tr>

            <?php
            $len = strlen ($_POST["SearchKey"]);
            if($len < 2){ $control=0; $error = 1; $message = $_LANG['Notice']['81'];}
            else $control = 1;
            if($control)
			{
				$j = 0;
				$query = "select * from Mtbf_Components where (Name like '%".$_POST["SearchKey"]."%' 
				OR INFO like '%".$_POST["SearchKey"]."%' 
				) AND LOGID='".$_SESSION["USRID"]."' order by Name";
				$Result1 = FetchDb2($query);
					
				$i = 0;
				while($i < $Result1[0]["_count"])
				{
                	echo '<tr>'; 
                  	echo '<td class="td1">'.$Result1[$i]["Name"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["mtbf"].'&nbsp;</td>';
                  	echo '<td>-&nbsp;</td>';
                  	
                  	echo '<td>';
                  	$TREE = GetNodeName($Result1[$i]["Node"]);
                  	if($TREE["Tree"] < 0)$TREE["Tree"] = $TREE["Tree"]* -1;
                  	
                  	$TREE2 = GetNodeName($TREE["Tree"]);
                  	
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDTree = $xorCrypt->encrypt($TREE2["Node"]);
                  	
					print "<a class='SectionLink' title='".$TREE2["Name"]."' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&STRUCTURE=OK&TREENUMBER=".$xoreDTree."#".$xoreDTree."'>".$TREE2["Name"]."</a>";
                  	
                  	print " / ";
                  	$NODE = GetNodeName($Result1[$i]["Node"]);
                  	
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDNode = $xorCrypt->encrypt($NODE["Node"]);
                  	
                  	print "<a title='".$NODE["Name"]." ".$_LANG['Components']."' class='SectionLink' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ON&TREENUMBER=".$xoreDTree."&NODENUMBER=".$xoreDNode."&COMPONENTNAME=".$NODE["Name"]."#".$xoreDNode."'>".$NODE["Name"].'</a>';
                  	
                  	print '&nbsp;';
                  	
                  	print '</td>';
                  	
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xoreDComp = $xorCrypt->encrypt($Result1[$i]["ID"]);
                  	
                  	echo '<td align="center"><img src="'.$template.'16-message-info.2.gif" width="16" height="16" title="'.$Result1[$i]["INFO"].' ('.$WEB[$URLPE["Language"]][$Result1[$i]["PARTNO"]]["Title"].')" alt="'.$Result1[$i]["INFO"].' ('.$WEB[$URLPE["Language"]][$Result1[$i]["PARTNO"]]["Title"].')"/></td>';
                  	echo '<td align="center">';
					echo '<img src="'.$template.'menu.3.gif" width="16" height="16" alt="'.$Result1[$i]["Name"].'" title="'.$Result1[$i]["Name"].'" /><br />';
					echo '</td>';
                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["PARTNO"]).'&EDIT='.$xoreDComp.'" method="post">';
						echo '<input type="hidden" name="DetailMyConstantID" value="'.$xoreDComp.'" >';
						echo '<input type="image" name="DETAILCONSTANT" value="OK" alt="'.$_LANG["Detail"].' >> '.$Result1[$i]["Name"].'" title="'.$_LANG["Detail"].' >> '.$Result1[$i]["Name"].'" border="0" src="'.$template.'calculator_edit.gif">';
						echo '</form>';
					echo '</td>';
                	echo '</tr>';
					$i++; $j++;
				}
				
				$query = "select * from Mtbf_Constants where (Name like '%".$_POST["SearchKey"]."%' 
				OR Model like '%".$_POST["SearchKey"]."%' OR INFO like '%".$_POST["SearchKey"]."%' 
				 OR CompanyName like '%".$_POST["SearchKey"]."%') AND SHARE='0' AND UID='".$_SESSION["USRID"]."' order by SHARE, Model";
				$Result1 = FetchDb2($query);
				
				$i = 0;
				while($i < $Result1[0]["_count"])
				{
                	echo '<tr>'; 
                  	echo '<td class="td1">'.$Result1[$i]["Model"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["MTBF"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["CompanyName"].'&nbsp;</td>';
                  	echo '<td>'.$WEB[$URLPE["Language"]][$Result1[$i]["MSID"]]["Title"].'&nbsp;</td>';
                  	echo '<td align="center"><img src="'.$template.'16-message-info.2.gif" width="16" height="16" title="'.$Result1[$i]["INFO"].'" alt="'.$Result1[$i]["INFO"].'"/></td>';
                  	echo '<td align="center">';
						if($Result1[$i]["SHARE"] == 0)echo '<img src="'.$template.'user_suit.gif" width="16" height="16" alt="'.$_LANG["MyConstant"].'" title="'.$_LANG["MyConstant"].'" /><br />';
						else if($Result1[$i]["SHARE"] == 1)echo  '<img src="'.$template.'group.gif" width="16" height="16" alt="'.$_LANG["OtherConstant"].'" title="'.$_LANG["OtherConstant"].'" /> <br />';
						else if($Result1[$i]["SHARE"] == 2)echo  '<img src="'.$template.'world.gif" width="16" height="16" alt="'.$_LANG["AllInternet"].'" title="'.$_LANG["AllInternet"].'" />';
					echo '</td>';
                  	

                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", ($Result1[$i]["MSSID"]+1)).'" method="post">';
						echo '<input type="hidden" name="DetailMyConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="image" name="DETAILCONSTANT" value="OK" alt="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_go.gif">';
						echo '</form>';
					echo '</td>';
                	echo '</tr>';
					$i++; $j++;
				}

				$query = "select * from Mtbf_Constants where (Name like '%".$_POST["SearchKey"]."%' 
				OR Model like '%".$_POST["SearchKey"]."%' OR INFO like '%".$_POST["SearchKey"]."%' 
				 OR CompanyName like '%".$_POST["SearchKey"]."%') AND SHARE!='0' order by SHARE, Model";
				$Result1 = FetchDb2($query);
				
				$i = 0;
				while($i < $Result1[0]["_count"])
				{
                	echo '<tr>'; 
                  	echo '<td class="td1">'.$Result1[$i]["Model"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["MTBF"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["CompanyName"].'&nbsp;</td>';
                  	echo '<td>'.$WEB[$URLPE["Language"]][$Result1[$i]["MSID"]]["Title"].'&nbsp;</td>';
                  	echo '<td align="center"><img src="'.$template.'16-message-info.2.gif" width="16" height="16" title="'.$Result1[$i]["INFO"].'" alt="'.$Result1[$i]["INFO"].'"/></td>';
                  	echo '<td align="center">';
						if($Result1[$i]["SHARE"] == 0)echo '<img src="'.$template.'user_suit.gif" width="16" height="16" alt="'.$_LANG["MyConstant"].'" title="'.$_LANG["MyConstant"].'" /><br />';
						else if($Result1[$i]["SHARE"] == 1)echo  '<img src="'.$template.'group.gif" width="16" height="16" alt="'.$_LANG["OtherConstant"].'" title="'.$_LANG["OtherConstant"].'" /> <br />';
						else if($Result1[$i]["SHARE"] == 2)echo  '<img src="'.$template.'world.gif" width="16" height="16" alt="'.$_LANG["AllInternet"].'" title="'.$_LANG["AllInternet"].'" />';
					echo '</td>';
                  	

                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", ($Result1[$i]["MSSID"]+1)).'" method="post">';
						echo '<input type="hidden" name="DetailMyConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="image" name="DETAILCONSTANT" value="OK" alt="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_go.gif">';
						echo '</form>';
					echo '</td>';
                	echo '</tr>';
					$i++; $j++;
				}


			}
			?>
                <tr> 
                  
                <td colspan="7" class="td2"> 
                  <?php echo $_LANG['Notice']['82']." : ".($j+0); ?>
                </td>
                </tr>
                <?php 
				if(isset($error))
				{
					if($error==0)$style = "class='success1'";
					else $style = "class='attension1'";
					
					if(!isset($error2) && $error != 0)
					{
						echo '<tr align="center" '.$style.' ><td colspan="7">'.$message.'</td></tr>';
					}
				}
				?>
              </table>
		</fieldset>
		</td></tr></table>      <br />

