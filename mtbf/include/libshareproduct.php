<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td class="FormWhite">
              <?php 
				  	if(isset($_GET["SHAREPRODUCT"]))
					{
						$xorCrypt = new xorCrypt();
						$xorCrypt->set_key($_SESSION["XCRYPT"]);
						$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
						$xordTree = $xorCrypt->decrypt($MID);
						if(is_numeric($xordTree));
						else $xordTree = 0;
			
						$TREENUMBER = -$xordTree;
						$TREENAME = GetTreeName($TREENUMBER);
					}
					
              		print "<fieldset><legend><strong><img src='".$template."comments_add.gif' width='16' height='16' border='0' title='".$_LANG['ShareProduct']." (".$TREENAME["Name"].")' alt='".$_LANG['ShareProduct']." (".$TREENAME["Name"].")' align='absmiddle'> ".$_LANG['ShareProduct']." (".$TREENAME["Name"].")</strong></legend>";
              ?>
              <?php

			if(isset($_GET["SHAREPRODUCT"]))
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
				
				$str = "select * from Mtbf_Components where (Tree='".$TREE."' AND LOGID='".$_SESSION["USRID"]."') order by Name";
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
				$MTBF2 = (float)0.0;
				$FIT = (float)0.0;
				$COST = (float)0.0;
				
				while($Row = mysql_fetch_assoc($Result))
				{
					$MTBF2 += (float)$Row["mtbf"];
					$COST += (float)$Row["COST"];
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

				$T3 = -$xordTree;
				$T4 = GetTreeName($T3);
				$TREE2 = Tree($T3);
				$LOGICTREE = $TREE2;
				$PFTA = FaultTreeStructure($T4["Node"], $LOGICTREE);
				//print_r($PFTA); die();
				if(isset($MTBF))
				{
					if(isset($_GET["COMPONENT"]))
					{
						if($_GET["COMPONENT"] == "ALL")
						{
							$str = "update Mtbf_Tree set MTBF='".$MTBF."' where Node='".$NODE."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set FIT='".$FIT."' where Node='".$NODE."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set COST='".$COST."' where Node='".$NODE."'";
							$Row2 = QueryDb($str);
							$str = "update Mtbf_Tree set PFTA='".$PFTA[$xordTree]["TOTAL"]."' where Node='".$NODE."'";
							$Row2 = QueryDb($str);
						}
					}
				}
				
				print "<h1><code>".$TREENAME["Name"]."</code> : ";
				print $MTBF." Hours</h1>";
				
				$sql = "select UCOMPANY, UCOMPANYSITE from Mtbf_User where UID = '".$_SESSION["USRID"]."'";
				$rst = FetchDb($sql);
				
				$control = 0;
				
				if($MTBF == 0)$control = 1;
				else if($MTBF == "&infin;")$control = 2;
				else if($TREENAME["Name"] == "")$control = 3;
				else if($rst["UCOMPANY"] == "")$control = 4;
				else if($rst["UCOMPANYSITE"] == "")$control = 5;
				else $control = 0;
				
				if($control == 0)
				{				
					$CREATEPAGE = $WEB[$language];
					
					print "<form NAME='Links' ACTION='' METHOD='POST'>Select Category :<br/><select name='category' ID='Links_List' onchange= 'window.open(this.form.category.value, \"_self\")'>";
					foreach($CREATEPAGE as $key => $value)
					{
						if(eregi("Create",$value["Title"]))
						{
							$a = $WEB[$language][$value["Root"]]["Root"];
							$catname = $WEB[$language][$a]["Title"]." >> ";
							$catname .= $value["Title"]."";
							print "<option value='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $value["Node"])."&PM=".$TREENAME["Name"]."&MTBF=".$MTBF."&PFTA=".str_replace("+","*",$PFTA[$xordTree]["TOTAL"])."&COST=".$COST."&SP=OK'>".$catname."</option>";
						}
					}
					print "</select>";
					print "<input type='hidden' name='ProductModel' value='".$TREENAME["Name"]."'/>";
					print "<input type='hidden' name='ProductMTBF' value='".$MTBF."'/>";
					print "<input type='hidden' name='ProductPFTA' value='".str_replace("+","*",$PFTA[$xordTree]["TOTAL"])."'/>";
					print "<input type='hidden' name='ShareType' value='3'/>";
					print "<input type='hidden' name='ShareProduct' value='OK'/>";
					print "<br/><br/><input type='button' name='ShareProduct' value='Share This Product'
					 onclick = 'window.open(this.form.category.value, \"_self\")' ID='Menu_Button'>
					</form>
					<br/><br/><br/><br/>";
				}
				else if($control == 1 || $control == 2)
				{
					print $_LANG['Notice']['87'];
				}
				else if($control == 3)
				{
					print $_LANG['Notice']['88'];
				}
				else if($control == 4 || $control == 5)
				{
					print $_LANG['Notice']['89']." <br/><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&CHANGEINFO=OK'>".$_LANG['Notice']['90']."</a> ".$_LANG['Notice']['91'];
				}
			}
		?>
		<?php
			print "</fieldset>";
		?>
              </td>
          </tr>
        </table>
<br>
