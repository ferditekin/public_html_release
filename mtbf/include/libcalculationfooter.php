<?php
$result = round($result,7);
$result  = number_format($result,7,'.','');
global $_SESSION, $template;
if($_POST["CEDIT"] > 0)
{
	ConnectDb();
	$str = "select * from Mtbf_Components where (ID='".$_POST["CEDIT"]."' AND LOGID='".$_SESSION["USRID"]."')";
	$RESULTQUERY = FetchDb($str); 

	echo "<br><h2>".$_LANG['OldResult']." = ";
	echo $RESULTQUERY["mtbf"]." <small>".$_LANG['FailuresHours']."</small></h2>";
	
	echo "<h2>".$_LANG['NewResult']." = ";
	echo $result." <small>".$_LANG['FailuresHours']."</small></h2>";
}
else
{
	echo "<br><h2>".$_LANG['Result']." = ";
	echo $result." <small>".$_LANG['FailuresHours']."</small></h2>";
}
?>

      <form name="form1" method="post">
	  <table border="0"><tr><td>
	  <fieldset><legend><strong><?php echo $_LANG['Result']; ?></strong></legend>
      <?php
	  	if(isset($result) && !eregi("N",$result) && !eregi("-",$result))
		{
	  ?>	  
	              <table>
                    <tr> 
          <td><?php echo $_LANG['Result']; ?></td>
          <td><?php echo $result." <small>".$_LANG['FailuresHours']."</small>"; ?></td>
        </tr>
        <tr> 
          <td><?php echo $_LANG['SystemTree']; ?></td>
          <td><?php
          		SelectTreeBoxScript("tree");
          		if($_POST["CEDIT"] > 0)
          		{
          			if($_POST["tree"] == 0 || $_POST["node"] == 0)
          			{
	          			$str = "select Name from Mtbf_Tree where User='".$_SESSION["USRID"]."' AND Node='".$RESULTQUERY["Tree"]."'";
	          			$RESULTTREE = FetchDb($str);
	          			echo $RESULTTREE["Name"];
          			}
          			else
          		    {
	          			$str = "select Name from Mtbf_Tree where User='".$_SESSION["USRID"]."' AND Node='".(-1)*$_POST["tree"]."'";
	          			$RESULTTREE = FetchDb($str);
	          			echo $RESULTTREE["Name"];
          			}
          		}
          	  ?></td>
        </tr>
        <tr> 
          <td><?php echo $_LANG["TreeNodes"]; ?></td>
          <td><select name="node">
             <option value="0" selected >Select tree's node...</option>
            </select>
            <?php
          		if($_POST["CEDIT"] > 0)
          		{
          			if($_POST["tree"] == 0 || $_POST["node"] == 0)
          			{	
          				$str = "select Name from Mtbf_Tree where User='".$_SESSION["USRID"]."' AND Node='".$RESULTQUERY["Node"]."'";
          				$RESULTTREE = FetchDb($str);
          				echo $RESULTTREE["Name"];
          			}
          			else
          			{
          				$str = "select Name from Mtbf_Tree where User='".$_SESSION["USRID"]."' AND Node='".$_POST["node"]."'";
          				$RESULTTREE = FetchDb($str);
          				echo $RESULTTREE["Name"];
          			}
          		}
          		
          		if($_POST["CEDIT"] > 0)
          		{
          			$CompName = $RESULTQUERY["Name"];
          			$CompCost = $RESULTQUERY["COST"];
          			$CompPFTA = $RESULTQUERY["PFTA"];
          			$CompInfo = $RESULTQUERY["INFO"];
          		}
          		else
          		{
          			$CompName = "";
          			$CompInfo = "";
          		}
            ?>
             </td>
        </tr>
        <tr> 
          <td><?php echo $_LANG["ComponentName"]; ?></td>
                        <td>
						<input name="CompName" type="text" id="CompName" maxlength="140" value="<?php if($_POST["CompName"] == "")echo $CompName; else echo $_POST["CompName"]; ?>"></td>
        </tr>
        <tr> 
          <td><?php echo $_LANG["ComponentPFTA"]; ?></td>
                        <td>
		<input name="CompPFTA" type="text" id="CompPFTA" maxlength="140" value="<?php if($_POST["CompPFTA"] == "")echo $CompPFTA; else echo $_POST["CompPFTA"]; ?>"></td>
        </tr>
        <tr> 
          <td><?php echo $_LANG["ComponentCost"]; ?></td>
                        <td>
		<input name="CompCost" type="text" id="CompCost" maxlength="140" value="<?php if($_POST["CompCost"] == "")echo $CompCost; else echo $_POST["CompCost"]; ?>"></td>
        </tr>
        <tr> 
          <td>Description</td>
                        <td>
<textarea name="CompInfo" rows="4" id="CompInfo"><?php if($_POST["CompInfo"] == "")echo $CompInfo; else echo $_POST["CompInfo"]; ?></textarea></td>
        </tr>
        <tr align="center"> 
          <td colspan="2">
            <input type="hidden" name="RESULT" value="<?php echo $result; ?>">
            
            <input type="hidden" name="CEDIT" value="<?php if($_POST["CEDIT"] > 0)print $_POST["CEDIT"]; else print "0"; ?>">
			<input type="hidden" name="SECTION" value="<?php echo $_POST["SECTION"]; ?>">
			<input type="hidden" name="PART" value="<?php echo $_POST["PART"]; ?>">
			<input type="hidden" name="SECTIONNO" value="<?php echo $_POST["SECTIONNO"]; ?>">
			<input type="hidden" name="PARTNO" value="<?php echo $_POST["PARTNO"]; ?>">
			<input type="hidden" name="ADD1" value="OK">
			<input type="hidden" name="PHPSESSID" value="<?php echo $_REQUEST['PHPSESSID']; ?>" >		  
		  <input type="submit" name="Submit" value="<?php if($_POST["CEDIT"] > 0)echo $_LANG['UpdateResultButton']; else echo $_LANG['AddResultButton']; ?>">
<?php
						 $inputs = ""; 
						  while (list($k,$v) = each($_POST))
						  {				  
							if($k != "node" && $k != "tree" && $k != "CompInfo" && $k != "CompName" &&  $k != "CompCost" && $k != "CompPFTA" && $k != "RESULT" && $k != "LOG" && $k != "SECTION" && $k != "PART" && $k != "SECTIONNO" && $k != "ADD1" && $k != "PHPSESSID" && $k != "Submit")
								$inputs .= '<input name="'.$k.'" type="hidden" value="'.$v.'" />'."\n";

						  }
						  echo $inputs;
?>		  
		  </td>
        </tr>
            <?php
            $TREECTRL2 = 0;
            $TREECTRL1 = 0;
	  	if(isset($_POST["CompName"]))
		{
			ConnectDb();
			$CTREE		= -1 * $_POST["tree"];
			$CNODE		= $_POST["node"];
			$CNAME		= $_POST["CompName"];
			$CINFO		= $_POST["CompInfo"];
			$CCOST		= $_POST["CompCost"];
			$CPFTA		= $_POST["CompPFTA"];
			$CINFO = strip_tags($CINFO,"");
			$CINFO = substr($CINFO, 0, 1024);
			$CRESULT	= $_POST["RESULT"];
			

			if($_POST["CEDIT"] > 0)
			{
				if($CNAME && !eregi(" ", $CNAME))
				{ 
					if($CTREE == 0 || $CNODE == 0)
					{ 
						$str = "select Tree from Mtbf_Components where ID='".$_POST["CEDIT"]."'";
						$Row1 = FetchDb($str);
						$temptree = $Row1["Tree"];
						$temptree1 = $Row1["Tree"];
						$tempnode = $Row1["Node"];
					}
					else
					{ 
						$str = "select Tree from Mtbf_Components where ID='".$_POST["CEDIT"]."'";
						$Row1 = FetchDb($str);
						$temptree = $CTREE;
						$tempnode = $CNODE;
						$temptree1 = $Row1["Tree"];
					}
					
					$str = "select ID from Mtbf_Components where Tree='".$temptree."' AND Name='".$CNAME."' AND ID != '".$_POST["CEDIT"]."'";
					$Row2 = FetchDb($str);
				
					$Today = date("Y-m-d");
					$Time  = date("H:i:s");
					
					if($Row2["ID"] != "")
					{
						echo "<tr><td align='center' bgcolor='#FF0000'  colspan='2'><br/><img src='".$template."plugin_delete.gif' width='16' height='16'><br/>".$_LANG['Error']['9']."<br/><br/></td></tr>";
					}
					else if($CTREE == 0 || $CNODE == 0)
					{
						$TREECTRL2 = $temptree;
						$str = "update Mtbf_Components set SECTIONNO='".$WEB[$language][$page]["Root"]."', PARTNO='".$page."', SECTION='".$WEB[$language][$WEB[$language][$page]['Root']]['Title']."', PART='".$WEB[$language][$page]['Title']."', Date='".$Today."', Time='".$Time."', Name='".$CNAME."', mtbf='".$CRESULT."', COST='".$CCOST."', PFTA='".$CPFTA."', USER='".$_SESSION["USRNM"]."', LOG='".$LOGTEXT."', INFO='".$CINFO."' where LOGID='".$_SESSION["USRID"]."' AND ID='".$_POST["CEDIT"]."'";
						$Row = QueryDb($str);
						echo "<tr><td align='center' bgcolor='#FFFF00' colspan='2'><br/><img src='".$template."plugin_error.gif' width='16' height='16'><br/>".$CNAME."<br/>".$_LANG['Error']['7']."<br/><br/></td></tr>";
					}
					else
					{
						$TREECTRL1 = $temptree1;
						$TREECTRL2 = $temptree;
						$str = "update Mtbf_Components set Tree='".$temptree."', Node='".$tempnode."', SECTIONNO='".$WEB[$language][$page]["Root"]."', PARTNO='".$page."', SECTION='".$WEB[$language][$WEB[$language][$page]['Root']]['Title']."', PART='".$WEB[$language][$page]['Title']."', Date='".$Today."', Time='".$Time."', Name='".$CNAME."', mtbf='".$CRESULT."', COST='".$CCOST."', PFTA='".$CPFTA."', USER='".$_SESSION["USRNM"]."', LOG='".$LOGTEXT."', INFO='".$CINFO."' where LOGID='".$_SESSION["USRID"]."' AND ID='".$_POST["CEDIT"]."'";
						$Row = QueryDb($str);
						echo "<tr><td align='center' bgcolor='#FFFF00' colspan='2'><br/><img src='".$template."plugin_error.gif' width='16' height='16'><br/>".$CNAME."<br/>".$_LANG['Error']['8']."<br/><br/></td></tr>";
					}
				}
				else
				{
					echo "<tr><td align='center' bgcolor='#FF0000'  colspan='2'><br/><img src='".$template."plugin_delete.gif' width='16' height='16'><br/>".$_LANG['Error']['3']."<br/><br/></td></tr>";
				}
			}
			else
			{
				if($CTREE == 0 && $CNODE == 0)
				{
					echo "<tr><td align='center' bgcolor='#FF0000'  colspan='2'><br/><img src='".$template."plugin_delete.gif' width='16' height='16'><br/>You must select system tree and tree's node<br/><br/></td></tr>";
				}
				else if($CNAME && !eregi(" ", $CNAME))
				{
					$Today = date("Y-m-d");
					$Time  = date("H:i:s");
					$str = "select Node from Mtbf_Components where Tree='".$CTREE."' AND LOGID='".$_SESSION["USRID"]."' AND Name='".$CNAME."'";
					$Row = FetchDb($str);
					if($Row["Node"])
					{
						//ConnectDb();
						//$str = "update Mtbf_Components set SECTIONNO='".$_POST["SECTIONNO"]."', PARTNO='".$_POST["PARTNO"]."', SECTION='".$_POST["SECTION"]."', PART='".$_POST["PART"]."', Date='".$Today."', Time='".$Time."', mtbf='".$CRESULT."', USER='".$_SESSION["USRNM"]."', LOG='".$LOGTEXT."' where Tree='".$CTREE."' AND Node='".$CNODE."' AND Name='".$CNAME."'";
						//$Row = QueryDb($str);
						echo "<tr><td align='center' bgcolor='#FF0000' colspan='2'><br/><img src='".$template."plugin_error.gif' width='16' height='16'><br/>".$CNAME."<br/>".$_LANG['Error']['10']."<br/><br/></td></tr>";
					}
					else
					{
						$TREECTRL2 = $CTREE;
						$str = "insert into Mtbf_Components ( `LOGID` , `Tree` , `Node` , `Name` , `SECTION` , `PART` , `Date` , `Time` , `mtbf` , `COST`, `PFTA`, `USER` , `LOG` , `SECTIONNO` , `PARTNO` ,  `INFO` ) 
								values ('".$_SESSION["USRID"]."','".$CTREE."', '".$CNODE."', '".$CNAME."' , '".$WEB[$language][$WEB[$language][$page]['Root']]['Title']."', '".$WEB[$language][$page]['Title']."', '".$Today."', '".$Time."', '".$CRESULT."', '".$CCOST."', '".$CPFTA."', '".$_SESSION["USRNM"]."', '".$LOGTEXT."', '".$WEB[$language][$page]["Root"]."', '".$page."', '".$CINFO."')";
						$Row = QueryDb($str);
						
						echo "<tr><td align='center' bgcolor='#00FF00'  colspan='2'><br/><img src='".$template."plugin_add.gif' width='16' height='16'><br/>".$CNAME."<br/>".$_LANG['Error']['2']."<br/><br/></td></tr>";
					}
				}
				else
				{
					echo "<tr><td align='center' bgcolor='#FF0000'  colspan='2'><br/><img src='".$template."plugin_delete.gif' width='16' height='16'><br/>".$_LANG['Error']['3']."<br/><br/></td></tr>";
				}
			}
		}
	  ?>		  
      </table>
      <?php
	  	}
		else
		{
			echo $_LANG['Notice']['52'];
		}

		if($TREECTRL1 != 0)
		{
			UpdateTreeTotal($TREECTRL1);
		}
		
		if($TREECTRL2 != 0)
		{
			UpdateTreeTotal($TREECTRL2);
		}
	  ?>
	  </fieldset>
	  </td></tr></table>
	  </form>
	  </td>
  </tr>
</table>
</fieldset>
</td></tr></table>
