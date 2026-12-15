<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<table>
<tr>
<td>
<form name="form1" id="form1" method="post">
        <table cellpadding="0" ><tr><td>
		<fieldset><legend><strong>			
			<img src="<?php print $HOSTNAME.$template; ?>tree_add.gif" width="16" height="16" title="<?php echo $_LANG['AddSystemTree']; ?>" alt="<?php echo $_LANG['AddSystemTree']; ?>" align="absmiddle" /> <?php echo $_LANG['AddSystemTree']; ?></strong></legend>
		<table width="100%" border="0" cellpadding="0" cellspacing="1" >
          <tr> 
                  <td colspan="2" > 
                    <?php
	  		if(isset($_POST["Submit1"]) || isset($_POST["AddTree"]))
			{
				if($_POST["AddTree"] && !eregi(' ',$_POST["AddTree"]) && !eregi('[?]',$_POST["AddTree"]) && 
				!eregi('[*]',$_POST["AddTree"]) && !eregi('[/]',$_POST["AddTree"]) && !eregi('[/]',$_POST["AddTree"]))
				{
					ConnectDb();
					$str = "select * from Mtbf_Tree where (Name='".$_POST["AddTree"]."' AND Tree <= 0 AND User='".$_SESSION["USRID"]."')";
					$Row = FetchDb($str);
					$check1 = 0;
					
					if($Row["Name"] != $_POST["AddTree"])
					{
						if($_POST["AddTreeNumber"] != "")$treenumber = $_POST["AddTreeNumber"];
						else $treenumber = "";
						
						$str = "insert into Mtbf_Tree (Name, User, Number) Values ('".$_POST["AddTree"]."', '".$_SESSION["USRID"]."', '".$treenumber."')";
						$Result = QueryDb($str);
						$str = "update Mtbf_Tree set Tree=-Node , Root=Node where (Tree='0' AND Root='0' AND Name='".$_POST["AddTree"]."')";
						$Result = QueryDb($str);
						$message = $_POST["AddTree"].", yeni şema adı başarıyla oluşturuldu.";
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
			
			$style = "";
			$successtreeicon = '<br /><img src="'.$HOSTNAME.$template.'tree_add.gif" width="16" height="16" alt"'.$_LANG['Success'].'" align="absmiddle" /><br />';
			$warningtreeicon = '<br /><img src="'.$HOSTNAME.$template.'tree_delete.gif" width="16" height="16" alt"'.$_LANG['Warning'].'" align="absmiddle" /><br />';
			if(isset($check1))
			{
				 if($check1 != 1) $style = "class='attension1'";
				 else $style = "class='success1'";
			}
 	    ?>
                    <?php echo $_LANG['Notice']['35']; ?><br /><br /></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo $_LANG['Notice']['36']; ?>:</td>      
            <td > 
              <input type="text" name="AddTree" maxlength="70"  />
              </td>
    </tr>
    <tr> 
                  <td align="left">Şema no: </td>
            <td > 
              <input type="text" name="AddTreeNumber"  />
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
					echo $successtreeicon.$message."<br /><br />";
				}
				else if($check1 == 2)
				{
					echo $warningtreeicon.$message."<br /><br />";
				}
				else if($check1 == 3)
				{
					echo $warningtreeicon.$message."<br /><br />";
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
	  <table cellpadding="0" width="100%"><tr><td>
	  <fieldset><legend><strong>			
			<img src="<?php print $HOSTNAME.$template; ?>tree_select.gif" width="16" height="16" title="<?php echo $_LANG['SelectDeleteSystemTree']; ?>" alt="<?php echo $_LANG['SelectDeleteSystemTree']; ?>" align="absmiddle" /> <?php echo $_LANG['SelectDeleteSystemTree']; ?></strong></legend>
        <table width="100%" border="0" cellpadding="0" cellspacing="1" >
          <tr> 
            <td colspan="2"> 
              <?php
	  	  		if(isset($_POST["Submit5"]) AND isset($_POST["SelectTreeBox"]))
				{
				
					ConnectDb();
					$str2 = "select count(*) from Transport_Organization where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
					$Row3 = FetchDb($str2);

					$str2 = "select count(*) from Transport_Vehicle where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
					$Row4 = FetchDb($str2);

					$str2 = "select count(*) from Transport_Passenger where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
					$Row5 = FetchDb($str2);

					if($Row3["count(*)"] > 0 || $Row4["count(*)"] > 0 || $Row5["count(*)"] > 0)
					{
						$message = $_LANG['Notice']['41'];
						$check2 = 2;
					}
					else
					{
						$str = "delete from Mtbf_Tree where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".-$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						$message = $_LANG['Notice']['42'];
						$check2 = 1;
					}
				}
				
				$style = "";
				if(isset($check2))
				{
					 if($check2 == 1) $style = "class='success1'";
					 else $style = "class='attension1'";
				}
	  		?>
              <?php echo $_LANG['Notice']['37']; ?>
			  <br /><br /><br /></td>
    </tr>
    <tr> 
                  <td align="left"> <?php echo $_LANG['SelectSystemTree']; ?>:</td>      
            <td>
              <?php SelectTreeBox("SelectTreeBox"); ?>
            </td>

    </tr>
    <tr> 
            <td colspan="2" align="right"> 
			<input type="hidden" name="TREEMANAGEMENT" value="OK" />
              <input type="submit" name="Submit3" value="<?php echo $_LANG['SelectSystemTreeButton']; ?>">
        <input type="submit" name="Submit5" value="<?php echo $_LANG['DeleteSystemTreeButton']; ?>">
      </td>

    </tr>
    <tr> 
      <td <?php echo $style; ?> colspan="2" align="center"> 
        <?php
	  		if(isset($check2))
			{
				if($check2 == 1)
				{
					echo $warningtreeicon.$message."<br /><br />";
				}
				else if($check2 == 2)
				{
					echo $warningtreeicon.$message."<br /><br />";
				}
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
if((isset($_POST["Submit3"]) AND isset($_POST["SelectTreeBox"])) OR isset($_POST["Submit4"]) OR isset($_POST["Submit6"]) OR isset($_POST["AddNode"]))
{
?>
<tr><td colspan="2">
<form name="form3" id="form3" method="post">
<table cellpadding="0" width="100%" ><tr><td>
	  <fieldset>
              <legend><strong><img src="<?php print $HOSTNAME.$template; ?>tree_node.gif" width="16" height="16" title="<?php echo $_LANG['AddDeleteTreeNode']; ?>" alt="<?php echo $_LANG['AddDeleteTreeNode']; ?>" align="absmiddle" /> 
              <?php echo $_LANG['AddDeleteTreeNode']; ?></strong></legend>
        <table width="100%" border="0" cellpadding="0" cellspacing="1">
          <tr> 
            <td colspan="2"> 
              <?php
	  	if(isset($_POST["Submit4"]) && isset($_POST["AddNode"]))
		{
			ConnectDb();
			$str = "select * from Mtbf_Tree where (Name='".$_POST["AddNode"]."' AND (Tree = '".$_POST["SelectTreeBox"]."' OR Tree = '".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			if($_POST["AddNode"] == "" || eregi(" ",$_POST["AddNode"]) || eregi("[?]",$_POST["AddNode"]) || eregi("[*]",$_POST["AddNode"])
			|| eregi("[/]",$_POST["AddNode"]) || eregi("[\]",$_POST["AddNode"]))
			{
				$message = $_LANG['Notice']['43'];
				$check = 0;
			}		
			else if($Row["Name"] != $_POST["AddNode"])
			{
				if($_POST["AddNodeNumber"])$nodenumber = $_POST["AddNodeNumber"];
				else $nodenumber = "";
				$str = "insert into Mtbf_Tree (Tree, Root, Name, User, Number) values ('".-$_POST["SelectTreeBox"]."','".$_POST["SelectTreeNodeBox"]."','".$_POST["AddNode"]."', '".$_SESSION["USRID"]."', '".$nodenumber."')";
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
				$message = "Alt bölüm adı boş geçilemez. Lütfen yeniden deneyiniz.";
				$check = 0;
			}
			else if($_POST["AddNode"] == "" || eregi(" ",$_POST["AddNode"]) || eregi("[?]",$_POST["AddNode"]) || eregi("[*]",$_POST["AddNode"])
			|| eregi("[/]",$_POST["AddNode"]) || eregi("[\]",$_POST["AddNode"]))
			{
				$message = $_LANG['Notice']['43'];
				$check = 0;
			}
			else if(!$ccontrol)
			{
				$str = "update Mtbf_Tree set Name='".$_POST["AddNode"]."', Number='".$_POST["AddNodeNumber"]."' where (Node='".$_POST["SelectTreeNodeBox"]."' AND  User='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
				$message = "( ".$_POST["AddNode"]." ) seçmiş olduğunuz bölüm başarıyla değiştirildi.";
				$check = 1;
			}
			else
			{
				$message = "( ".$_POST["AddNode"].") bu alt hesap adı listenizde var. Farklı bir alt bölüm adı yazarak yeniden deneyiniz.";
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

				$str2 = "select count(*) from Transport_Organization where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Node='".(-1)*$_POST["SelectTreeNodeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
				$Row3 = FetchDb($str2);

				$str2 = "select count(*) from Transport_Vehicle where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Node='".(-1)*$_POST["SelectTreeNodeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
				$Row4 = FetchDb($str2);

				$str2 = "select count(*) from Transport_Passenger where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Node='".(-1)*$_POST["SelectTreeNodeBox"]."') AND USERID='".$_SESSION["USRID"]."')";
				$Row5 = FetchDb($str2);
		
				if($Row3["count(*)"] > 0 || $Row4["count(*)"] > 0 || $Row5["count(*)"] > 0)
				{
					$message = $_LANG['Notice']['47'];
					$check = 6;
				}
				else if($Row2['Root'] != $_POST["SelectTreeNodeBox"])
				{
					$str = "delete from Mtbf_Tree where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Tree='".-$_POST["SelectTreeNodeBox"]."' OR Tree='".$_POST["SelectTreeNodeBox"]."') AND User='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					$message = "Alt bölüm başarıyla silindi.";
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
              <input type="hidden" name="SelectTreeBox" value="<?php echo $_POST["SelectTreeBox"]; ?>" />
                    <?php echo $_LANG['Notice']['38']; ?><br /><br /></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo $_LANG['SelectRoot']; ?>:</td>
            <td> 
              <?php
              		$query = "delete from Transport_Log where UID='".$_SESSION["USRID"]."' AND Name='".$_POST["SelectTreeBox"]."' AND Type='TREE'";
					QueryDb($query);
              		SelectTreeNodeBox($_POST["SelectTreeBox"]);
              ?>
            </td>
    </tr>
    <tr> 
            <td align="left"><?php echo $_LANG['NodeName']; ?>:</td>
            <td>
				<input type="text" name="AddNode" maxlength="70"  /> 
            </td>
    </tr>
    <tr> 
            <td align="left">Yeni alt bölüm no:</td>
            <td>
				<input type="text" name="AddNodeNumber"  /> 
            </td>
    </tr>
    <tr> 
            <td colspan="2" align="right">
			<input type="hidden" name="TREEMANAGEMENT" value="OK" />
				<input type="submit" name="Submit4" value="<?php echo $_LANG['AddNodeButton']; ?>" />
				<input type="submit" name="Submit7" value="Değiştir" /> 
				<input type="submit" name="Submit6" value="<?php echo $_LANG['DeleteNodeButton']; ?>" />
            </td>
    </tr>
    <tr> 
      <td colspan="2" align="center" <?php echo $style; ?> > 
        <?php
	  	if(isset($_POST["Submit4"]) || isset($_POST["AddNode"]))
		{
			if($check == 1)
			{
				echo $successtreeicon.$message."<br /><br />";
			}
			else if($check == 0)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
			else if($check == 2)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
		}
		if(isset($_POST["Submit6"]))
		{
			if($check == 3)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
			else if($check == 4)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
			else if($check == 5)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
			else if($check == 6)
			{
				echo $warningtreeicon.$message."<br /><br />";
			}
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