<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $URLPE, $template;
	$successtreeicon = '<br/><img src="'.$template.'tree_add.gif" width="16" height="16" alt="'.$_LANG['Success'].'" align="absmiddle" /><br/>';
	$warningtreeicon = '<br/><img src="'.$template.'tree_delete.gif" width="16" height="16" alt="'.$_LANG['Warning'].'" align="absmiddle" /><br/>';
	$subcontrolnode = 1;
?>
<table>
<tr>
<td>
<form name="form1" id="form1" method="post">
        <table class="FormWhite" width="100%"><tr><td>
		<fieldset><legend><strong>			
			<img src="<?php print $template; ?>tree_add.gif" width="16" height="16" title="<?php echo $_LANG['AddSystemTree']; ?>" alt="<?php echo $_LANG['AddSystemTree']; ?>" align="absmiddle" /> <?php echo $_LANG['AddSystemTree']; ?></strong></legend>
		<table width="100%" border="0">
          <tr> 
                  <td colspan="2" > 
                    <?php
	  		if(isset($_POST["Submit1"]) || isset($_POST["AddTree"]))
			{
				if($_POST["AddTree"] && !eregi(" ",$_POST["AddTree"]))
				{
					ConnectDb();
					$str = "select * from Mtbf_Tree where (Name='".$_POST["AddTree"]."' AND Tree <= 0 AND User='".$_SESSION["USRID"]."')";
					$Row = FetchDb($str);
					$check1 = 0;
					
					if($Row["Name"] != $_POST["AddTree"])
					{
						$str = "insert into Mtbf_Tree (Name, User) Values ('".$_POST["AddTree"]."', '".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						$str = "update Mtbf_Tree set Tree=-Node , Root=Node, LOGIC='".$_POST["LogicSymbol"]."' where (Tree='0' AND Root='0' AND Name='".$_POST["AddTree"]."')";
						$Result = QueryDb($str);
						$message = $_POST["AddTree"].", ".$_LANG['Notice']['110'];
						$check1 = 1;
					}
					else
					{
						$message = "( ".$_POST["AddTree"]." ) ".$_LANG['Notice']['39'];
						$check1 = 2;
					}
				}
				else
				{
					$message = $_LANG['Notice']['40'];
					$check1 = 3;
				}
			}
			
			if(isset($_POST["Submit1"]) || isset($_POST["AddTree"]))
			{
				$style = "";

				if(isset($check1))
				{
					 if($check1 != 1) $style = "class='attension1'";
					 else $style = "class='success1'";
				}
			}
 	    ?>
                    <?php echo $_LANG['Notice']['35']; ?><br/><br/></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo $_LANG['Notice']['36']; ?>:</td>      
            <td > 
              <input type="text" name="AddTree"  maxlength="30" />
              </td>
    </tr>
    <tr> 
            <td align="left"><?php echo $_LANG['LogicSymbol']; ?>:</td>      
            <td >
            	<select name="LogicSymbol">
            		<option value="VOID"><?php echo $_LANG['LOGIC']['VOID']; ?></option>
            		<option value="AND"><?php echo $_LANG['LOGIC']['AND']; ?></option>
            		<option value="OR"><?php echo $_LANG['LOGIC']['OR']; ?></option>
            		<option value="NOT" disabled><?php echo $_LANG['LOGIC']['NOT']; ?></option>
            		<option value="NAND" disabled><?php echo $_LANG['LOGIC']['NAND']; ?></option>
            		<option value="NOR" disabled><?php echo $_LANG['LOGIC']['NOR']; ?></option>
            		<option value="XOR" disabled><?php echo $_LANG['LOGIC']['XOR']; ?></option>
            		<option value="XNOR" disabled><?php echo $_LANG['LOGIC']['XNOR']; ?></option>
            	</select>
            </td>
    </tr>
    <tr>   
            <td colspan="2"  align="right"> 
			  <input type="hidden" name="TREEMANAGEMENT" value="OK" />
              <input type="submit" name="Submit1" value="<?php echo $_LANG['AddSystemTreeButton']; ?>" />
              <input type="reset" name="Submit2" value="<?php echo $_LANG['ClearButton']; ?>" />
              </td>
    </tr>

    <tr> 
 
            <td colspan="2" <?php echo $style; ?> align="center">
              <?php
			if(isset($check1))
			{
				if($check1 == 1)
				{
					echo $successtreeicon.$message."<br/><br/>";
				}
				else if($check1 == 2)
				{
					echo $warningtreeicon.$message."<br/><br/>";
				}
				else if($check1 == 3)
				{
					echo $warningtreeicon.$message."<br/><br/>";
				}
			}
		?>
           </td>
    </tr>
  </table>
  </fieldset>
  </td></tr></table>  
</form> 
</td>
<td>
      <form name="form2" id="form2" method="post">
	  <table class="FormWhite" width="100%"><tr><td>
	  <fieldset><legend><strong>			
			<img src="<?php print $template; ?>tree_select.gif" width="16" height="16" title="<?php echo $_LANG['SelectDeleteSystemTree']; ?>" alt="<?php echo $_LANG['SelectDeleteSystemTree']; ?>" align="absmiddle" /> <?php echo $_LANG['SelectDeleteSystemTree']; ?></strong></legend>
        <table width="100%" border="0" cellspacing="1">
          <tr> 
            <td colspan="2"> 
              <?php
	  	  		if(isset($_POST["Submit5"]) AND isset($_POST["SelectTreeBox"]))
				{
				
					ConnectDb();
					
					$str2 = "select count(*) from Mtbf_Components where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND LOGID='".$_SESSION["USRID"]."')";
					$Row3 = FetchDb($str2);
					
					if($Row3["count(*)"] > 0)
					{
						$message = $_LANG['Notice']['41'];
						$check2 = 2;
					}
					else
					{
						$str = "select Node from Mtbf_Tree where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
						$Result = FetchDb2($str);
						foreach($Result as $key => $value)
						{
							$strtext = "delete from Mtbf_TreeText where (NodeID='".$value["Node"]."' AND UserID='".$_SESSION["USRID"]."')";
							$ResultText = QueryDb($strtext);
						}
						
						$Result == NULL;
						$str = "delete from Mtbf_Tree where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*($_POST["SelectTreeBox"])."') AND User='".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						
						$Result == NULL;
						$str = "delete from Mtbf_Log where (Name='".$_POST["SelectTreeBox"]."' AND UID='".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						
						$message = $_LANG['Notice']['42'];
						$check2 = 1;
					}
					
					$style = "";
					if(isset($check2))
					{
						 if($check2 == 1) $style = "class='success1'";
						 else $style = "class='attension1'";
					}
				}
	  		?>
	  		
            <?php
	  	  		if(isset($_POST["SubmitCopy"]) AND isset($_POST["SelectTreeBox"]))
				{
					ConnectDb();
					
					$TREENUMBER = $_POST["SelectTreeBox"];
					$TREENAME = GetTreeName($TREENUMBER);
		
					$TREE = Tree($TREENUMBER);
					
					$str = "select * from Mtbf_Tree where ((Tree='".$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
					$Result = FetchDb($str);
					$strlen = strlen($Result["Name"]);
					if($strlen > 25)$TREEROOT["Name"] = substr($Result["Name"],0,25)."_".rand(100,999);
					else $TREEROOT["Name"] = $Result["Name"]."_".rand(100,999);
					
					$TREEROOT["LOGIC"] = $Result["LOGIC"];
					$TREEROOT["Node"] = $Result["Node"];
					$TREEROOT["Rand"] = "-".rand(10000000,99999999);
					
					$str = "insert into Mtbf_Tree (Name, User, MTBF) Values ('".$TREEROOT["Name"]."', '".$_SESSION["USRID"]."','".$TREEROOT["Rand"]."')";
					$Result = QueryDb($str);
					$str = "update Mtbf_Tree set Tree=-Node , Root=Node, LOGIC='".$TREEROOT["LOGIC"]."' where (Tree='0' AND Root='0' AND Name='".$TREEROOT["Name"]."' AND MTBF='".$TREEROOT["Rand"]."')";
					$Result = QueryDb($str);
					$str = "select * from Mtbf_Tree where (Name='".$TREEROOT["Name"]."' AND MTBF='".$TREEROOT["Rand"]."')";
					$Result = FetchDb($str);
					
					$TREEROOT["OldNode"] = $TREEROOT["Node"];
					
					//ROOT COMPONENT COPY
					$querymoveV =
					'INSERT INTO Mtbf_Components (`LOGID`, `Tree`, `Node`, `Name`, `SECTION`, `PART`, `Date`, `Time`, `mtbf`, `PFTA`, `COST`, `USER`, `LOG`, `SECTIONNO`, `PARTNO`, `INFO`)
					SELECT
							
					move.LOGID, '.$Result["Node"].', '.$Result["Node"].', move.Name, move.SECTION, move.PART, move.Date, move.Time, move.mtbf, move.PFTA, move.COST, move.USER, move.LOG, move.SECTIONNO, move.PARTNO, move.INFO
							
					FROM Mtbf_Components as move
					where move.Node="'.$TREEROOT["Node"].'" AND LOGID="'.$_SESSION['USRID'].'"
					ON DUPLICATE KEY UPDATE Tree="'.$Result["Node"].'", Node="'.$Result["Node"].'";
					';
					//ROOT COMPONENT COPY
					
					//NODE TEXT COPY
					$ResultText = NULL;
					$str = "select NodeText from Mtbf_TreeText where (NodeID = '".$TREEROOT["Node"]."' AND UserID='".$_SESSION["USRID"]."')";
					$ResultText = FetchDb($str);
					
					$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$Result["Node"]."', '".$_SESSION["USRID"]."', '".$ResultText["NodeText"]."')";
					$Result2 = QueryDb($str);
					//NODE TEXT COPY

							
					$ResultV = QueryDb($querymoveV);
					
					$TREEROOT["Node"] = $Result["Node"];
					
					$TREEEY = $TREEEX = $TREE;
					
					foreach($TREEEY as $key => $value)
					{
						if($TREEROOT["OldNode"] == $value["Root"])
						{
							$TREEEX[$key]["OldRoot"] = $value["Root"];
							$TREEEX[$key]["Root"] = $TREEROOT["Node"];
						}
						
						if($TREEEX[$key]["Node"] != 0)
						{
							$TREEEX[$key]["OldTree"] = $TREEEX[$key]["Tree"];
							$TREEEX[$key]["Tree"] = $TREEROOT["Node"];
						}
					}
					
					$TREEEY = $TREEEX;
					foreach($TREEEY as $key => $value)
					{
						if($value["Node"] != 0)
						{
							$str = "insert into Mtbf_Tree (Tree, Root, Name, User, LOGIC) Values ('".$TREEEX[$key]["Tree"]."', '".$TREEEX[$key]["Root"]."', '".$TREEEX[$key]["Name"]."', '".$_SESSION["USRID"]."','".$TREEEX[$key]["LOGIC"]."')";
							$Result = QueryDb($str);
							
							$str = "select * from Mtbf_Tree where (Tree='".$TREEEX[$key]["Tree"]."' AND Root='".$TREEEX[$key]["Root"]."' AND Name='".$TREEEX[$key]["Name"]."')";
							$Result = FetchDb($str);
							
							$TREEEZ = $TREEEX;
							foreach($TREEEZ as $key1 => $value1)
							{
								if($TREEEX[$key]["Node"] == $TREEEX[$key1]["Root"])
								{
									$TREEEX[$key1]["OldRoot"] = $TREEEX[$key1]["Root"];
									$TREEEX[$key1]["Root"] = $Result["Node"];
								}
							}
							
							//NODE COMPONENT COPY
							$querymoveV =
							'INSERT INTO Mtbf_Components (`LOGID`, `Tree`, `Node`, `Name`, `SECTION`, `PART`, `Date`, `Time`, `mtbf`, `PFTA`, `COST`, `USER`, `LOG`, `SECTIONNO`, `PARTNO`, `INFO`)
							SELECT
							
							move.LOGID, '.$TREEEX[$key]["Tree"].', '.$Result["Node"].', move.Name, move.SECTION, move.PART, move.Date, move.Time, move.mtbf, move.PFTA, move.COST, move.USER, move.LOG, move.SECTIONNO, move.PARTNO, move.INFO
							
							FROM Mtbf_Components as move
							where move.Node="'.$TREEEX[$key]["Node"].'" AND LOGID="'.$_SESSION['USRID'].'"
							ON DUPLICATE KEY UPDATE Tree="'.$TREEEX[$key]["Tree"].'", Node="'.$Result["Node"].'";
							';
							
							$ResultV = QueryDb($querymoveV);
							//NODE COMPONENT COPY
							
							//NODE TEXT COPY
							$ResultText = NULL;
							$str = "select NodeText from Mtbf_TreeText where (NodeID = '".$TREEEX[$key]["Node"]."' AND UserID='".$_SESSION["USRID"]."')";
							$ResultText = FetchDb($str);
							
							$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$Result["Node"]."', '".$_SESSION["USRID"]."', '".$ResultText["NodeText"]."')";
							$Result2 = QueryDb($str);
							//NODE TEXT COPY
							
							$TREEEX[$key]["Node"] = $Result["Node"];
						}
					}
					
					$check2 = 1;
					$style = "";
					if(isset($check2))
					{
						 if($check2 == 1) $style = "class='success1'";
						 else $style = "class='attension1'";
					}
					
					$message = $_LANG['Notice']['99']." ".$TREEROOT["Name"];
					
					UpdateTreeTotal($TREEROOT["Node"]);
				}
				
				echo $_LANG['Notice']['37'];
	  		?>
              
			  <br/><br/></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo $_LANG['SelectSystemTree']; ?>:</td>      
            <td> 
              <?php SelectTreeBox("SelectTreeBox"); ?>
            </td>

    </tr>
    <tr> 
            <td colspan="2" align="right" width="800"> 
			<input type="hidden" name="TREEMANAGEMENT" value="OK" />
            <input type="submit" name="Submit3" value="<?php echo $_LANG['SelectSystemTreeButton']; ?>">
            <input type="submit" name="SubmitCopy" value="<?php echo $_LANG['CopySystemTreeButton']; ?>">
        	<input type="submit" name="Submit5" value="<?php echo $_LANG['DeleteSystemTreeButton']; ?>">
      </td>

    </tr>
        <?php
	  		if(isset($check2) AND (isset($_POST["Submit5"])))
			{
				if($check2 == 1)
				{
					echo '<tr><td '.$style.' colspan="2" align="center">';
					echo $warningtreeicon.$message."<br/><br/></td></tr>";
				}
				else if($check2 == 2)
				{
					echo '<tr><td '.$style.' colspan="2" align="center">';
					echo $warningtreeicon.$message."<br/><br/></td></tr>";
				}
			}
			else if(isset($check2) AND isset($_POST["SubmitCopy"]))
			{
				if($check2 == 1)
				{
					echo '<tr><td '.$style.' colspan="2" align="center">';
					echo $successtreeicon.$message."<br/><br/></td></tr>";
				}
			}
	  ?>
  </table>
  </fieldset>
 </td></tr></table>  
</form>
</td></tr>

<?php
if((isset($_POST["Submit3"]) AND isset($_POST["SelectTreeBox"])) OR isset($_POST["Submit4"]) OR isset($_POST["Submit6"] ) OR isset($_POST["AddNode"]) OR isset($_POST["MoveCopyFrom"]) OR isset($_POST["SelectNewSystem"]) OR isset($_POST["CopyComponents"]) OR isset($_POST["MoveComponents"]) OR isset($_POST["CopyNodes"]) OR isset($_POST["MoveNodes"]))
{
?>
<tr>
<td colspan="2">
<form name="form3" id="form3" method="post">
<table  class="FormWhite" width="100%"><tr><td>
	  <fieldset>
              <legend><strong><img src="<?php print $template; ?>tree_node.gif" width="16" height="16" title="<?php echo $_LANG['AddDeleteTreeNode']; ?>" alt="<?php echo $_LANG['AddDeleteTreeNode']; ?>" align="absmiddle" /> 
              <?php echo $_LANG['AddDeleteTreeNode']; ?></strong></legend>
        <table width="100%" border="0" cellspacing="1">
          <tr> 
            <td colspan="2"> 
	<?php if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]) AND !isset($_POST["CopyComponents"]) AND !isset($_POST["CopyComponents"]) AND !isset($_POST["MoveComponents"]) AND !isset($_POST["CopyNodes"]) AND !isset($_POST["MoveNodes"]))
	{
	?>
        <?php
	  	if(isset($_POST["Submit4"]) && isset($_POST["AddNode"]))
		{
			ConnectDb();
			$str = "select * from Mtbf_Tree where (Name='".$_POST["AddNode"]."' AND (Tree = '".$_POST["SelectTreeBox"]."' OR Tree = '".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			if($_POST["AddNode"] == "" || eregi(" ",$_POST["AddNode"]) || eregi("[?]",$_POST["AddNode"]) || eregi("[*]",$_POST["AddNode"])
			|| eregi("[/]",$_POST["AddNode"]) || eregi("[\]",$_POST["AddNode"]))
			{
				$message = $_LANG['Notice']['84'];
				$check = 0;
			}
			else if($Row["Name"] != $_POST["AddNode"])
			{
				$textcontrolcount = "-".rand(1000000,9999999);
				$str = "insert into Mtbf_Tree (Tree, Root, Name, LOGIC, User, MTBF) values ('".-$_POST["SelectTreeBox"]."', '".$_POST["SelectTreeNodeBox"]."', '".$_POST["AddNode"]."', '".$_POST["LogicSymbol"]."', '".$_SESSION["USRID"]."', '".$textcontrolcount."')";
				$Result = QueryDb($str);
				
				$Result = NULL;
				$str = "select Node from Mtbf_Tree where (Name='".$_POST["AddNode"]."' AND Tree = '".(-1)*$_POST["SelectTreeBox"]."' AND User='".$_SESSION["USRID"]."' AND LOGIC='".$_POST["LogicSymbol"]."' AND MTBF='".$textcontrolcount."')";
				$Result = FetchDb($str);
				
				$addtext = strip_tags($_POST["AddText"]);
				$addtext = strip_html_tags($addtext);
				$addtext = htmlentities($addtext, ENT_QUOTES);
				$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$Result["Node"]."', '".$_SESSION["USRID"]."', '".$addtext."')";
				$Result2 = QueryDb($str);
				
				$str = "update Mtbf_Tree set MTBF='' where (Node='".$Result["Node"]."' AND  User='".$_SESSION["USRID"]."' AND MTBF='".$textcontrolcount."')";
				$Result = QueryDb($str);
				
				$message = "( ".$_POST["AddNode"]." ) ".$_LANG['Notice']['44'];
				$check = 1;
			}
			else
			{
				$message = "( ".$_POST["AddNode"].") ".$_LANG['Notice']['45'];
				$check = 2;
			}
		}
	  	else if(isset($_POST["Submit7"]) && isset($_POST["AddNode"]))
		{
			ConnectDb();
			$str = "select Tree from Mtbf_Tree where ( Node = '".$_POST["SelectTreeNodeBox"]."' AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			
			$Row2["count(*)"] = 0;
			$Row3["count(*)"] = 0;

			if($Row["Tree"] < 0)
			{
				$str = "select count(*) from Mtbf_Tree where (Name='".$_POST["AddNode"]."' AND Tree != '".$_POST["SelectTreeBox"]."' AND Tree < '0' AND User='".$_SESSION["USRID"]."')";
				$Row2 = FetchDb($str);
			}
			
			$str = "select count(*) from Mtbf_Tree where (Name='".$_POST["AddNode"]."' AND Node != '".$_POST["SelectTreeNodeBox"]."' AND (Tree = '".$_POST["SelectTreeBox"]."' OR Tree = '".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
			$Row3 = FetchDb($str);

			
			$ccontrol = $Row3["count(*)"] + $Row2["count(*)"];

			$strcount = substr_count($_POST["AddNode"], " ");
			$strlen = strlen($_POST["AddNode"]);

			if($_POST["AddNode"] == "" || $strcount == $strlen)
			{
				$message = $_LANG['Notice']['43'];
				$check = 0;
			}
			else if($_POST["AddNode"] == "" || eregi(" ",$_POST["AddNode"]) || eregi("[?]",$_POST["AddNode"]) || eregi("[*]",$_POST["AddNode"])
			|| eregi("[/]",$_POST["AddNode"]) || eregi("[\]",$_POST["AddNode"]))
			{
				$message = $_LANG['Notice']['84'];
				$check = 0;
			}
			else if(!$ccontrol)
			{
				$str = "update Mtbf_Tree set Name='".$_POST["AddNode"]."', LOGIC='".$_POST["LogicSymbol"]."'  where (Node='".$_POST["SelectTreeNodeBox"]."' AND  User='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
				$message = "( ".$_POST["AddNode"]." ) ".$_LANG['Notice']['85'];
				$check = 1;

				$str= "select ID from Mtbf_TreeText where UserID='".$_SESSION["USRID"]."' AND NodeID='".$_POST["SelectTreeNodeBox"]."'";
				$Result2 = FetchDb($str);
				
				if($Result2["ID"] == "")
				{
					$addtext = strip_tags($_POST["AddText"]);
					$addtext = strip_html_tags($addtext);
					$addtext = htmlentities($addtext, ENT_QUOTES);
					$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$_POST["SelectTreeNodeBox"]."', '".$_SESSION["USRID"]."', '".$addtext."')";
					$Result2 = QueryDb($str);
				}
				else
				{
					$Result2 = NULL;
					$addtext = strip_tags($_POST["AddText"]);
					$addtext = strip_html_tags($addtext);
					$addtext = htmlentities($addtext, ENT_QUOTES);
					$str = "update Mtbf_TreeText set NodeText='".$addtext."' where (NodeID='".$_POST["SelectTreeNodeBox"]."' AND UserID='".$_SESSION["USRID"]."')";
					$Result2 = QueryDb($str);
				}
				

			}
			else
			{
				$message = "( ".$_POST["AddNode"].") ".$_LANG['Notice']['86'];
				$check = 2;
			}
		}
		if(isset($_POST["Submit6"]))
		{
			ConnectDb();
			$str = "select * from Mtbf_Tree where (Node = '".$_POST["SelectTreeNodeBox"]."' AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			if($Row["Tree"] == -$Row["Root"] AND $Row["Root"] == $Row["Node"])
			{
				$message = $_LANG['Notice']['46'];
				$check = 4;
			}
			else
			{
				$str1 = "select * from Mtbf_Tree where (Root='".$_POST["SelectTreeNodeBox"]."' AND User='".$_SESSION["USRID"]."')";
				$Row2 = FetchDb($str1);
				
				$str2 = "select count(*) from Mtbf_Components where (Node='".$_POST["SelectTreeNodeBox"]."' AND LOGID='".$_SESSION["USRID"]."')";
				$Row3 = FetchDb($str2);
		
				if($Row3["count(*)"] > 0)
				{
					$message = $_LANG['Notice']['47'];
					$check = 6;
				}
				else if($Row2['Root'] != $_POST["SelectTreeNodeBox"])
				{
					$str = "delete from Mtbf_Tree where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Tree='".-$_POST["SelectTreeNodeBox"]."' OR Tree='".$_POST["SelectTreeNodeBox"]."') AND User='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					
					$str = "delete from Mtbf_TreeText where (NodeID='".$_POST["SelectTreeNodeBox"]."' AND UserID='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					
					$message = $_LANG['Notice']['103'];
					$check = 3;
				}
				else
				{
					$message = $_LANG['Notice']['48'];
					$check = 5;
				}
			}
		}
		
		if(isset($check))
		{
			 if($check == 1 || $check == 3) $style = "class='success1'";
			 else $style = "class='attension1'";
		}
	  ?>
	<?php
	}
	else
	{
		$check = 10;
		if($_POST["STEP"] == 2)$message = $_LANG['Step']." 2 / 4<br/>".$_LANG['Notice']['100'];
		else if($_POST["STEP"] == 3)$message = $_LANG['Step']." 3 / 4<br/>".$_LANG['Notice']['101'];
		else if($_POST["STEP"] == 4)$message = $_LANG['Step']." 4 / 4<br/>".$_LANG['Notice']['102'];
		
		if($_POST["STEP"] == 4)
		{
			$treefrom = $_POST["TREEFROM"];
			$nodefrom = $_POST["NODEFROM"];
			$treeto = $_POST["SelectTreeBox"];
			$nodeto = $_POST["SelectTreeNodeBox"];
			
			if(isset($_POST["CopyComponents"]))
			{
				$querymoveV =
				'INSERT INTO Mtbf_Components (`LOGID`, `Tree`, `Node`, `Name`, `SECTION`, `PART`, `Date`, `Time`, `mtbf`, `PFTA`, `COST`, `USER`, `LOG`, `SECTIONNO`, `PARTNO`, `INFO`)
				SELECT
				
				move.LOGID, '.($treeto * -1).', '.$nodeto.', move.Name, move.SECTION, move.PART, move.Date, move.Time, move.mtbf, move.PFTA, move.COST, move.USER, move.LOG, move.SECTIONNO, move.PARTNO, move.INFO
				
				FROM Mtbf_Components as move
				where move.Node="'.$nodefrom.'" AND LOGID="'.$_SESSION['USRID'].'"
				ON DUPLICATE KEY UPDATE Tree="'.($treeto * -1).'", Node="'.$nodeto.'";
				';
				
				$Result = QueryDb($querymoveV);
				$message = $_LANG['Step']." 4 / 4<br/>".$_LANG['Notice']['104'];
			}
			else if(isset($_POST["MoveComponents"]))
			{
				$querymoveV = 'UPDATE Mtbf_Components set Tree="'.($treeto * -1).'", Node="'.$nodeto.'" where Node="'.$nodefrom.'" AND LOGID="'.$_SESSION['USRID'].'"';
				$Result = QueryDb($querymoveV);
				
				$message = $_LANG['Step']." 4 / 4<br/>".$_LANG['Notice']['105'];
			}
			else if(isset($_POST["CopyNodes"]))
			{
				$TREEM = Tree($treefrom);

				$ti = 0;
				$tctrl = 0;
				
				if($nodefrom == ($treefrom * -1))
				{
					$TREEC[$ti]["Root"] = ($treefrom * -1);
					$TREEC[$ti]["Node"] = ($nodefrom);
					
					$str = "select * from Mtbf_Tree Where (Node='".$nodefrom."' AND User='".$_SESSION['USRID']."')";
					$ResultNodeName = FetchDb($str);
					$TREEC[$ti]["Name"] = $ResultNodeName["Name"];
					$TREEC[$ti]["LOGIC"] = $ResultNodeName["LOGIC"];
					
					if($nodefrom == $nodeto)$subcontrolnode = 0;
					$ti++;
					$tctrl = 1;
					$hctrl = 0;
				}
				
				foreach($TREEM as $keyt => $valuet)
				{
					if($nodefrom == $valuet["Node"])
					{
						$tctrl = 1;
						$hctrl = $valuet["High"];
					}

					if($nodefrom != $valuet["Node"])
					{
						if($hctrl >= $valuet["High"])
						{
							$tctrl = 2; 
						}
					}

					if($tctrl == 1 AND $valuet["Node"] != 0)
					{
						if($valuet["Node"] == $nodeto)$subcontrolnode = 0;
						$TREEC[$ti]["Root"] = $valuet["Root"];
						$TREEC[$ti]["Node"] = $valuet["Node"];
						$TREEC[$ti]["Name"] = $valuet["Name"];
						$TREEC[$ti]["LOGIC"] = $valuet["LOGIC"];
						$ti++;
					}
				}
				
				if($subcontrolnode)
				{
					$TREEC1 = $TREEC;
					
					foreach($TREEC as $keyy => $valuey)
					{
						if($keyy == 0)
						{
							$TREEC1[0]["NewRoot"] = $nodeto;
							$TREEC1[0]["NewNode"] = -1 * rand(1000000,9999999);
							$str = "insert into Mtbf_Tree (Tree, Root, Name, LOGIC, User, MTBF) values ('".(-1 * $treeto)."','".$nodeto."','".$TREEC1[0]["Name"]."', '".$TREEC1[0]["LOGIC"]."', '".$_SESSION["USRID"]."', '".$TREEC1[0]["NewNode"]."')";
							QueryDb($str);
							$str = "select Node from Mtbf_Tree where (Tree='".(-1 * $treeto)."' AND Root='".$nodeto."' AND Name='".$TREEC1[0]["Name"]."' AND LOGIC='".$TREEC1[0]["LOGIC"]."' AND MTBF='".$TREEC1[0]["NewNode"]."' AND User='".$_SESSION["USRID"]."')";
							$tempresult = FetchDb($str);
							$TREEC1[0]["NewNode"] = $tempresult["Node"];
							
							$querymoveV =
							'INSERT INTO Mtbf_Components (`LOGID`, `Tree`, `Node`, `Name`, `SECTION`, `PART`, `Date`, `Time`, `mtbf`, `PFTA`, `COST`, `USER`, `LOG`, `SECTIONNO`, `PARTNO`, `INFO`)
							SELECT
							
							move.LOGID, '.($treeto * -1).', '.$TREEC1[0]["NewNode"].', move.Name, move.SECTION, move.PART, move.Date, move.Time, move.mtbf, move.PFTA, move.COST, move.USER, move.LOG, move.SECTIONNO, move.PARTNO, move.INFO
							
							FROM Mtbf_Components as move
							where move.Node="'.$TREEC1[0]["Node"].'" AND LOGID="'.$_SESSION['USRID'].'"
							ON DUPLICATE KEY UPDATE Tree="'.($treeto * -1).'", Node="'.$TREEC1[0]["NewNode"].'";
							';
							
							$Result = QueryDb($querymoveV);
							
							$Result = NULL;
							$str = "select NodeText from Mtbf_TreeText where (NodeID = '".$TREEC1[0]["Node"]."' AND UserID='".$_SESSION["USRID"]."')";
							$Result = FetchDb($str);
							
							$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$TREEC1[0]["NewNode"]."', '".$_SESSION["USRID"]."', '".$Result["NodeText"]."')";
							$Result2 = QueryDb($str);
						}
						else
						{
							$tempr = $TREEC1;
							foreach($tempr as $keytemp => $valuetemp)
							{
								if($TREEC1[$keyy]["Root"] == $valuetemp["Node"])
								{
									$TREEC1[$keyy]["NewRoot"] = $valuetemp["NewNode"];
									$TREEC1[$keyy]["NewNode"] = -1 * rand(1000000,9999999);
									$str = "insert into Mtbf_Tree (Tree, Root, Name, LOGIC, User, MTBF) values ('".(-1 * $treeto)."','".$TREEC1[$keyy]["NewRoot"]."','".$TREEC1[$keyy]["Name"]."', '".$TREEC1[$keyy]["LOGIC"]."', '".$_SESSION["USRID"]."', '".$TREEC1[$keyy]["NewNode"]."')";
									QueryDb($str);
									$str = "select Node from Mtbf_Tree where (Tree='".(-1 * $treeto)."' AND Root='".$TREEC1[$keyy]["NewRoot"]."' AND Name='".$TREEC1[$keyy]["Name"]."' AND LOGIC='".$TREEC1[$keyy]["LOGIC"]."' AND MTBF='".$TREEC1[$keyy]["NewNode"]."' AND User='".$_SESSION["USRID"]."')";
									$tempresult = FetchDb($str);
									$TREEC1[$keyy]["NewNode"] = $tempresult["Node"];
									
									$querymoveV =
									'INSERT INTO Mtbf_Components (`LOGID`, `Tree`, `Node`, `Name`, `SECTION`, `PART`, `Date`, `Time`, `mtbf`, `PFTA`, `COST`, `USER`, `LOG`, `SECTIONNO`, `PARTNO`, `INFO`)
									SELECT
									
									move.LOGID, '.($treeto * -1).', '.$TREEC1[$keyy]["NewNode"].', move.Name, move.SECTION, move.PART, move.Date, move.Time, move.mtbf, move.PFTA, move.COST, move.USER, move.LOG, move.SECTIONNO, move.PARTNO, move.INFO
									
									FROM Mtbf_Components as move
									where move.Node="'.$TREEC1[$keyy]["Node"].'" AND LOGID="'.$_SESSION['USRID'].'"
									ON DUPLICATE KEY UPDATE Tree="'.($treeto * -1).'", Node="'.$TREEC1[$keyy]["NewNode"].'";
									';
									
									$Result = QueryDb($querymoveV);
									
									$Result = NULL;
									$str = "select NodeText from Mtbf_TreeText where (NodeID = '".$TREEC1[$keyy]["Node"]."' AND UserID='".$_SESSION["USRID"]."')";
									$Result = FetchDb($str);
									
									$str = "insert into Mtbf_TreeText (NodeID, UserID, NodeText) values ('".$TREEC1[$keyy]["NewNode"]."', '".$_SESSION["USRID"]."', '".$Result["NodeText"]."')";
									$Result2 = QueryDb($str);
								}
							}
						}
					}

					$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND (Name='".$treeto."') AND Type='TREE'";
					QueryDb($query);
					
					UpdateTreeTotal(($treeto * -1));
					
					$message = $_LANG['Step']." 4 / 4<br/>".$_LANG['Notice']['106'];
				}
				else
				{
					$message = $_LANG['Notice']['107'];
				}
			}
			else if(isset($_POST["MoveNodes"]))
			{
				$TREEM = Tree($treefrom);

				$ti = 0;
				$tctrl = 0;
				
				if($nodefrom == ($treefrom * -1))
				{
					$TREEC[$ti]["Root"] = ($treefrom * -1);
					$TREEC[$ti]["Node"] = ($nodefrom);
					if($nodefrom == $nodeto)$subcontrolnode = 0;
					$ti++;
					$tctrl = 1;
					$hctrl = 0;
				}
				
				foreach($TREEM as $keyt => $valuet)
				{
					if($nodefrom == $valuet["Node"])
					{
						$tctrl = 1;
						$hctrl = $valuet["High"];
					}

					if($nodefrom != $valuet["Node"])
					{
						if($hctrl >= $valuet["High"])
						{
							$tctrl = 2; 
						}
					}

					if($tctrl == 1 AND $valuet["Node"] != 0)
					{
						if($valuet["Node"] == $nodeto)$subcontrolnode = 0;
						$TREEC[$ti]["Root"] = $valuet["Root"];
						$TREEC[$ti]["Node"] = $valuet["Node"];
						$ti++;
					}
				}
				
				if($subcontrolnode)
				{
					$querymoveV = 'UPDATE Mtbf_Tree set Tree="'.($treeto * -1).'", Root="'.$nodeto.'" where Node="'.$nodefrom.'" AND User="'.$_SESSION['USRID'].'"';
					$Result = QueryDb($querymoveV);
					
					foreach($TREEC as $keyy => $valuey)
					{
						$querymoveV = 'UPDATE Mtbf_Tree set Tree="'.($treeto * -1).'" where Node="'.$valuey["Node"].'" AND User="'.$_SESSION['USRID'].'"';
						$Result = QueryDb($querymoveV);
						
						$querymoveV = 'UPDATE Mtbf_Components set Tree="'.($treeto * -1).'" where Node="'.$valuey["Node"].'" AND LOGID="'.$_SESSION['USRID'].'"';
						$Result = QueryDb($querymoveV);
					}
					
					$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND (Name='".$treeto."' OR Name='".$treefrom."') AND Type='TREE'";
					QueryDb($query);
					
					UpdateTreeTotal(($treeto * -1));
					UpdateTreeTotal($treefrom * -1);
					
					$message = $_LANG['Step']." 4 / 4<br/>".$_LANG['Notice']['108'];
				}
				else
				{
					$message = $_LANG['Notice']['109'];
				}
			}
		}

		if(isset($check))
		{
			 if($_POST["STEP"] == 2) $style = "class='alert1'";
			 else if($_POST["STEP"] == 3) $style = "class='alert1'";
			 else if($_POST["STEP"] == 4) $style = "class='success1'";
			 else $style = "class='attension1'";
			 if($subcontrolnode == 0)
			 {
			 	$style = "class='attension1'";
			 }
		}
	}
	?>
              <input type="hidden" name="SelectTreeBox" value="<?php echo $_POST["SelectTreeBox"]; ?>" />
                    <?php echo $_LANG['Notice']['38']; ?><br/><br/></td>
    </tr>
    <tr> 
    	<td align="left">
    		<?php 
    			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
    			{
    				echo $_LANG['SelectRoot'].":";
    			}
    			else if(isset($_POST["MoveCopyFrom"]))
    			{
    				echo $_LANG['Notice']['100'].":";
    			}
    			else if(isset($_POST["SelectNewSystem"]))
    			{
    				echo $_LANG['Notice']['101'].":";
    			}
    		?>
    	</td>
        <td> 
            <?php
				if(!isset($_POST["MoveCopyFrom"]))
				{
					$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Name='".$_POST["SelectTreeBox"]."' AND Type='TREE'";
					QueryDb($query);
					SelectTreeNodeBox($_POST["SelectTreeBox"]);
				}
				else
				{
					SelectTreeBox("SelectTreeBox");
				}
        	?>
		</td>
    </tr>
    <tr> 
            <td align="left">
            <?php
			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
			{
				echo $_LANG['NodeName'].":";
			}
            ?>
            </td>
            <td>
            <?php
			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
			{
				echo '<input type="text" name="AddNode"  maxlength="40" />';
			}
            ?>
            </td>
    </tr>
    <tr> 
            <td align="left">
            <?php
			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
			{
            	echo $_LANG['LogicSymbol'].':';
			}
            ?>
            </td>      
            <td >
                <?php
            	if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
            	{
            	?>
            	<select name="LogicSymbol">
            		<option value="VOID"><?php echo $_LANG['LOGIC']['VOID']; ?></option>
            		<option value="AND"><?php echo $_LANG['LOGIC']['AND']; ?></option>
            		<option value="OR"><?php echo $_LANG['LOGIC']['OR']; ?></option>
            		<option value="NOT" disabled><?php echo $_LANG['LOGIC']['NOT']; ?></option>
            		<option value="NAND" disabled><?php echo $_LANG['LOGIC']['NAND']; ?></option>
            		<option value="NOR" disabled><?php echo $_LANG['LOGIC']['NOR']; ?></option>
            		<option value="XOR" disabled><?php echo $_LANG['LOGIC']['XOR']; ?></option>
            		<option value="XNOR" disabled><?php echo $_LANG['LOGIC']['XNOR']; ?></option>
            	</select>
            	<?php
				}
            	?>
            </td>
    </tr>
    <tr>
            <td align="left">
            <?php
			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
			{
				echo $_LANG['NodeText'].":";
			}
            ?>
            </td>
            <td>
            <?php
			if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
			{
				echo '<textarea Name="AddText" rows="2" cols="80"></textarea>';
			}
            ?>
            </td>
    </tr>
    <tr> 
            <td colspan="2" align="right">
            <?php
            if(!isset($_POST["MoveCopyFrom"]) AND !isset($_POST["SelectNewSystem"]))
            {
            ?>
				<input type="hidden" name="TREEMANAGEMENT" value="OK" />
				<input type="hidden" name="STEP" value="2" />
				<input type="submit" name="Submit4" value="<?php echo $_LANG['AddNodeButton']; ?>" />
				<input type="submit" name="Submit7" value="<?php echo $_LANG['ChangeNodeButton']; ?>" />
				<input type="submit" name="MoveCopyFrom" value="<?php echo $_LANG['CopyOrMoveFrom']; ?>" />
	            <input type="submit" name="Submit6" value="<?php echo $_LANG['DeleteNodeButton']; ?>" />
            <?php
			}
			else if(!isset($_POST["SelectNewSystem"]))
			{
            ?>
	            <input type="hidden" name="TREEFROM" value="<?php print $_POST["SelectTreeBox"]; ?>" />
	            <input type="hidden" name="STEP" value="3" />
	            <input type="hidden" name="NODEFROM" value="<?php print $_POST["SelectTreeNodeBox"]; ?>" />
				<input type="hidden" name="TREEMANAGEMENT" value="OK" />
				<input type="submit" name="SelectNewSystem" value="<?php echo $_LANG['SelectSystemTreeButton']; ?>" />
				<input type="submit" name="CANCELCOPY" value="<?php echo $_LANG['CancelButton']; ?>" />
            <?php
			}
			else if(isset($_POST["SelectNewSystem"]))
			{
            ?>
	            <input type="hidden" name="TREEFROM" value="<?php print $_POST["TREEFROM"]; ?>" />
	            <input type="hidden" name="STEP" value="4" />
	            <input type="hidden" name="NODEFROM" value="<?php print $_POST["NODEFROM"]; ?>" />
				<input type="hidden" name="TREEMANAGEMENT" value="OK" />
				<input type="submit" name="CopyComponents" value="<?php echo $_LANG['CopyComponents']; ?>" />
				<input type="submit" name="MoveComponents" value="<?php echo $_LANG['MoveComponents']; ?>" />
				<input type="submit" name="CopyNodes" value="<?php echo $_LANG['CopyNodes']; ?>" />
				<input type="submit" name="MoveNodes" value="<?php echo $_LANG['MoveNodes']; ?>" />
				<input type="submit" name="CANCELCOPY" value="<?php echo $_LANG['CancelButton']; ?>" />
            <?php
			}
            ?>
            </td>
    </tr>
    <tr> 
      <td colspan="2" align="center" <?php echo $style; ?> > 
        <?php
	  	if(isset($_POST["Submit4"]) || isset($_POST["Submit7"]))
		{
			if($check == 1)
			{
				echo $successtreeicon.$message."<br/><br/>";
			}
			else if($check == 0)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
			else if($check == 2)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
		}
		else if(isset($_POST["Submit6"]))
		{
			if($check == 3)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
			else if($check == 4)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
			else if($check == 5)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
			else if($check == 6)
			{
				echo $warningtreeicon.$message."<br/><br/>";
			}
		}
		else if(isset($_POST["MoveCopyFrom"]) || isset($_POST["SelectNewSystem"]) || isset($_POST["CopyComponents"])  || isset($_POST["MoveComponents"]) || isset($_POST["CopyNodes"]) || isset($_POST["MoveNodes"]))
		{
			if($subcontrolnode == 1)echo $successtreeicon.$message."<br/><br/>";
			else echo $warningtreeicon.$message."<br/><br/>";
		}
	  ?>
      </td>
    </tr>
  </table>
   </fieldset>
 </td></tr></table>
</form>
</td></tr>
<?php
}
?>
</table>
