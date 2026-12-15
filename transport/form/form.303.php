<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<table cellpadding="0" width="100%"><tr><td valign="top">
		<fieldset><legend><strong>Hesap Planı</strong></legend>
<table>
<tr>
<td>
<?php
if($_SESSION["USRID"] == $_SESSION["ORGID"] && $_SESSION["ORGID"]>0)
{
?>
<form name="form1" id="form1" method="post">
        <table cellpadding="0" width="100%"><tr><td valign="top">
		<fieldset><legend><strong>			
			<img src="<?php print $template; ?>coins_add.gif" width="16" height="16" title="Yeni Hesap Planı Ekle" alt="Yeni Hesap Planı Ekle" align="absmiddle" /> Yeni Hesap Planı Ekle</strong></legend>
		<table width="100%" border="0" cellpadding="0" cellspacing="0" >
          <tr> 
                  <td colspan="2" > 
                    <?php
	  		if(isset($_POST["Submit1"]) || isset($_POST["AddTree"]))
			{
				$strcount = substr_count($_POST["AddTree"], " ");
				$strlen = strlen($_POST["AddTree"]);
				if($_POST["AddTree"] && $strcount != $strlen)
				{
					ConnectDb();
					$str = "select * from Transport_COA where (Name='".$_POST["AddTree"]."' AND Tree <= 0 AND User='".$_SESSION["USRID"]."')";
					$Row = FetchDb($str);
					$check1 = 0;
					
					if($Row["Name"] != $_POST["AddTree"])
					{ //echo ' burası exiit row name '; //exit();
						$str = "insert into Transport_COA (Name, User) Values ('".$_POST["AddTree"]."', '".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						$str = "update Transport_COA set Tree=-Node , Root=Node where (Tree='0' AND Root='0' AND Name='".$_POST["AddTree"]."' AND User='".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						$message = $_POST["AddTree"].", yeni hesap planınız listenize eklendi";
						$check1 = 1;
					}
					else
					{
						$message = "( ".$_POST["AddTree"]." ) bu hesap planı listenizde var, lütfen başka bir hesap planını ekleyiniz.";
						$check1 = 2;
					}
				}
				else
				{
					$message = "Hesap planı adı boş geçilemez";
					$check1 = 3;
				}
			}
			
			$style = "";
			$successtreeicon = '<br/><img src="'.$template.'coins_add.gif" width="16" height="16" alt"'.$_LANG['Success'].'" align="absmiddle" /><br/>';
			$warningtreeicon = '<br/><img src="'.$template.'coins_delete.gif" width="16" height="16" alt"'.$_LANG['Warning'].'" align="absmiddle" /><br/>';
			if(isset($check1))
			{
				 if($check1 != 1) $style = "class='attension1'";
				 else $style = "class='success1'";
			}
 	    ?>
                    <?php echo "Oluşturma istediğiniz hesap planı adını yazdıktan sonra yeni hesap planı ekle tuşuna basınız. Hesap planı boş geçilmemelidir."; ?><br/><br/></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Hesap planı adı"; ?>:</td>      
            <td > 
              <input type="text" name="AddTree" maxlength="100" />
              </td>
    </tr>
    <tr>   
            <td colspan="2"  align="right"> 
			  <input type="hidden" name="TREEMANAGEMENT" value="OK" />
              <input type="submit" name="Submit1" value="<?php echo "Yeni hesap planı ekle"; ?>" />
              <input type="reset" name="Submit2" value="<?php echo "Temizle"; ?>" />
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
	  <table cellpadding="0" width="100%" ><tr><td>
	  <fieldset><legend><strong>			
			<img src="<?php print $template ?>coins.gif" width="16" height="16" title="<?php echo "Hesap Planı Seç veya Sil"; ?>" alt="<?php echo "Hesap Planı Seç veya Sil"; ?>" align="absmiddle" /> <?php echo "Hesap Planı Seç veya Sil"; ?></strong></legend>
        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
          <tr> 
            <td colspan="2"> 
              <?php
	  	  		if(isset($_POST["Submit5"]) AND isset($_POST["SelectTreeBox"]))
				{
				
					ConnectDb();
					$str2 = "select count(*) from Transport_COA where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
					$Row3 = FetchDb($str2);

					if($Row3["count(*)"] > 1)
					{
						$message = "Bu hesap planı altında oluşturulmuş alt hesap planları var. Öncelikle Alt hesap planlarını silmelisiniz.";
						$check2 = 2;
					}
					else
					{
						$str = "delete from Transport_COA where ((Tree='".$_POST["SelectTreeBox"]."' OR Tree='".-$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
						$Result = QueryDb($str);
						$message = "Seçilmiş olan hesap planı başarıyla silindi.";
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
              <?php echo "Hesap planına alt hesap planları eklemek için hesap planını listeden seçin ve hesap planı seç tuşuna basınız. Yada silmek istediğiniz hesap planı adını listeden seçtikten sonra hesap planı sil tuşuna basınız."; ?>
			  <br/><br/></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Hesap planı seç"; ?>:</td>      
            <td> 
              <?php SelectCOABox("SelectTreeBox"); ?>
            </td>

    </tr>
    <tr> 
            <td colspan="2" align="right"> 
			<input type="hidden" name="TREEMANAGEMENT" value="OK" />
              <input type="submit" name="Submit3" value="<?php echo "Hesap planı seç"; ?>">
        <input type="submit" name="Submit5" value="<?php echo "Hesap planı sil"; ?>">
      </td>

    </tr>
    <tr> 
      <td <?php echo $style; ?> colspan="2" align="center"> 
        <?php
	  		if(isset($check2))
			{
				if($check2 == 1)
				{
					echo $warningtreeicon.$message."<br/><br/>";
				}
				else if($check2 == 2)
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
</tr>
<tr>
<td colspan="2">

<?php
if((isset($_POST["Submit3"]) AND isset($_POST["SelectTreeBox"])) OR isset($_POST["Submit4"]) OR isset($_POST["Submit6"]) OR isset($_POST["AddNode"]))
{
?>
<form name="form3" id="form3" method="post">
<table cellpadding="0" width="100%" ><tr><td>
	  <fieldset>
              <legend><strong><img src="<?php print $template; ?>coins_add.2.gif" width="16" height="16" title="<?php echo "Hesap Planına Alt Hesap Planı Ekle/Değiştir/Sil"; ?>" alt="<?php echo "Hesap Planına Alt Hesap Planı Ekle/Değiştir/Sil"; ?>" align="absmiddle" /> 
              <?php echo "Hesap Planına Alt Hesap Planı Ekle/Değiştir/Sil"; ?></strong></legend>
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr> 
            <td colspan="2"> 
              <?php
	  	if(isset($_POST["Submit4"]) && isset($_POST["AddNode"]))
		{
			ConnectDb();
			$str = "select * from Transport_COA where (Name='".$_POST["AddNode"]."' AND (Tree = '".$_POST["SelectTreeBox"]."' OR Tree = '".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);

			$strcount = substr_count($_POST["AddNode"], " ");
			$strlen = strlen($_POST["AddNode"]);

			if($_POST["Submit4"] != "");
			else if($_POST["Submit9"] != "")die();

			if($_POST["AddNode"] == "" || $strcount == $strlen)
			{
				$message = "Alt hesap adı boş geçilemez. Lütfen yeniden deneyiniz.";
				$check = 0;
			}		
			else if(isset($Row["Name"]) != $_POST["AddNode"])
			{
				$str = "insert into Transport_COA (Tree, Root, Name, User, Number, Type, P1, P2, P3, P4, Description) values ('".-$_POST["SelectTreeBox"]."','".$_POST["SelectTreeNodeBox"]."','".$_POST["AddNode"]."', '".$_SESSION["USRID"]."', '".$_POST["AddNumber"]."', '".$_POST["AddType"]."', '".$_POST["AddParameter1"]."', '".$_POST["AddParameter2"]."', '".$_POST["AddParameter3"]."', '".$_POST["AddParameter4"]."', '".$_POST["AddDescription"]."')";
				$Result = QueryDb($str);
				$message = "( ".$_POST["AddNode"]." ) yeni alt hesap seçmiş olduğunuz hesap planına başarıyla eklendi.";
				$check = 1;
			}
			else
			{
				$message = "( ".$_POST["AddNode"].") bu alt hesap adı listenizde var. Farklı bir alt hesap adı yazarak yeniden deneyiniz.";
				$check = 2;
			}
		}
	  	else if(isset($_POST["Submit9"]) && isset($_POST["AddNode"]))
		{
			ConnectDb();
			$str = "select * from Transport_COA where (Name!='".$_POST["SelectTreeBox"]."' AND Name='".$_POST["AddNode"]."' AND (Tree = '".$_POST["SelectTreeBox"]."' OR Tree = '".(-1)*$_POST["SelectTreeBox"]."') AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);

			$strcount = substr_count($_POST["AddNode"], " ");
			$strlen = strlen($_POST["AddNode"]);

			if($_POST["AddNode"] == "" || $strcount == $strlen)
			{
				$message = "Alt hesap adı boş geçilemez. Lütfen yeniden deneyiniz.";
				$check = 0;
			}		
			else if($Row["Name"] != $_POST["AddNode"])
			{
				$str = "select * from Transport_COA where (Node='".$_POST["SelectTreeNodeBox"]."' AND  User='".$_SESSION["USRID"]."')";
				$RowOld = FetchDb($str);
				
				if($_POST["AddParameter1"] == "")
				{
					$P1 = $RowOld["P1"];
				}
				else
				{
					$P1 = $_POST["AddParameter1"];
				}
				
				if($_POST["AddParameter2"] == "")
				{
					$P2 = $RowOld["P2"];
				}
				else
				{
					$P2 = $_POST["AddParameter2"];
				}
				
				if($_POST["AddParameter3"] == "")
				{
					$P3 = $RowOld["P3"];
				}
				else
				{
					$P3 = $_POST["AddParameter3"];
				}

				if($_POST["AddParameter4"] == "")
				{
					$P4 = $RowOld["P4"];
				}
				else
				{
					$P4 = $_POST["AddParameter4"];
				}
				
				$str = "update Transport_COA set Name='".$_POST["AddNode"]."', Number='".$_POST["AddNumber"]."', Type='".$_POST["AddType"]."', P1='".$P1."', P2='".$P2."', P3='".$P3."', P4='".$P4."', Description='".$_POST["AddDescription"]."' where (Node='".$_POST["SelectTreeNodeBox"]."' AND  User='".$_SESSION["USRID"]."')";
				$Result = QueryDb($str);
				$message = "( ".$_POST["AddNode"]." ) seçmiş olduğunuz hesap başarıyla değiştirildi.";
				$check = 1;
			}
			else
			{
				$message = "( ".$_POST["AddNode"].") bu alt hesap adı listenizde var. Farklı bir alt hesap adı yazarak yeniden deneyiniz.";
				$check = 2;
			}
		}
		if(isset($_POST["Submit6"]))
		{
			ConnectDb();
			$str = "select * from Transport_COA where (Node = '".$_POST["SelectTreeNodeBox"]."' AND User='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			if($Row["Tree"] == -$Row["Root"] AND $Row["Root"] == $Row["Node"])
			{
				$message = "Seçmiş olduğunuz alt hesap ana hesap planıdır, bu yüzden bu hesap planı silinemez.";
				$check = 4;
			}
			else
			{

				$str1 = "select * from Transport_COA where (Root='".$_POST["SelectTreeNodeBox"]."' AND User='".$_SESSION["USRID"]."')";
				$Row2 = FetchDb($str1);

				if($Row2['Root'] != $_POST["SelectTreeNodeBox"])
				{
					$str = "delete from Transport_COA where ((Node='".$_POST["SelectTreeNodeBox"]."' OR Tree='".-$_POST["SelectTreeNodeBox"]."' OR Tree='".$_POST["SelectTreeNodeBox"]."') AND User='".$_SESSION["USRID"]."')";
					$Result = QueryDb($str);
					$message = "Alt hesap başarıyla silindi.";
					$check = 3;
				}
				else
				{
					$message = "Bu alt hesap planının altında başka alt hesaplar bulunmaktadır. Öncelikle alt hesapların silinmesi gerekmektedir.";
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
                    <?php echo "Yeni alt hesap eklemek için hesabı seçin ve alt hesap adını yazdıktan sonra yeni alt hesap ekle tuşuna başın. Yada silmek istediğiniz alt hesabı seçtikten sonra seçili alt hesap sil tuşuna basın."; ?><br/><br/></td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Hesap seçin"; ?>:</td>
            <td> 
              <?php
              	$query = "delete from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Name='".$_POST["SelectTreeBox"]."' AND Type='COA'";
				//echo '<br /> burası '.$query.' <br />';
				QueryDb($query);
                SelectCOANodeBox($_POST["SelectTreeBox"]); 
              ?>
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Alt hesap adı"; ?>:</td>
            <td>
				<input type="text" name="AddNode" maxlength="100" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Alt hesap kodu"; ?>:</td>
            <td>
				<input type="text" name="AddNumber" maxlength="100" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Alt hesap tipi"; ?>:</td>
            <td>
				<input type="text" name="AddType" maxlength="40" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Alt hesap açıklaması"; ?>:</td>
            <td>
				<input type="text" name="AddDescription" maxlength="250" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Extra 1. Parametre"; ?>:</td>
            <td>
				<input type="text" name="AddParameter1" maxlength="150" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Extra 2. Parametre"; ?>:</td>
            <td>
				<input type="text" name="AddParameter2" maxlength="150" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Extra 3. Parametre"; ?>:</td>
            <td>
				<input type="text" name="AddParameter3" maxlength="150" /> 
            </td>
    </tr>
    <tr> 
                  <td align="left"><?php echo "Extra 4. Parametre"; ?>:</td>
            <td>
				<input type="text" name="AddParameter4" maxlength="150" /> 
            </td>
    </tr>
    <tr> 
            <td colspan="2" align="right">
			<input type="hidden" name="TREEMANAGEMENT" value="OK" />
<input type="submit" name="Submit4" value="<?php echo "Yeni alt hesap ekle"; ?>" />
<input type="submit" name="Submit9" value="<?php echo "Değiştir"; ?>" />
              <input type="submit" name="Submit6" value="<?php echo "Alt hesap sil"; ?>" /> 
            </td>
    </tr>
    <tr> 
      <td colspan="2" align="center" <?php echo $style; ?> > 
        <?php
	  	if(isset($_POST["Submit4"]) || isset($_POST["AddNode"]))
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
	  	else if(isset($_POST["Submit9"]) || isset($_POST["AddNode"]))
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
		if(isset($_POST["Submit6"]))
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
	  ?>
      </td>
    </tr>
  </table>
   </fieldset>
 </td></tr></table>
</form>
<?php
if((isset($_POST["Submit3"]) || isset($_POST["Submit4"]) || isset($_POST["Submit9"]) || isset($_POST["Submit6"])))
{
	  	if(1)
		{

			$TREENUMBER = $_POST["SelectTreeBox"];
			
			if($_SESSION["ORGID"] == $_SESSION["USRID"])
			{
				$TREENAME = GetCOATreeName($TREENUMBER);
				//$query = "delete from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Name='".$TREENUMBER."' AND Type='COA'";
				//QueryDb($query);
			}
			
			print "<table cellpadding='0' width='100%'><tr><td>";
			print "<fieldset><legend><strong><img src='".$template."coins.gif' width='16' height='16' border='0' title='".$TREENAME["Name"]." Hesap Planı' alt='".$TREENAME["Name"]." Hesap Planı' align='absmiddle'> ".$TREENAME["Name"]." Hesap Planı</strong></legend>";
			
			print "<table border='0' cellpadding='0' cellspacing='0'>";
			print "<tr>";
			print "<td class='td2'>Alt Hesaplar</td>";
			print "</tr>";
			print "<tr><td>";
			print $TREENAME["Name"].'<br>';
			print "</td>";
			print "</tr>";
			if($_SESSION["ORGID"] == $_SESSION["USRID"])
			{
				$TREE = COATree($TREENUMBER);
			}
			
			$i=0;
			
			while($TREE[$i]["Node"] != 0)
			{
				print "<tr><td>";
				for($j=0; $j <= $TREE[$i]["High"]; $j++)print "&nbsp;&nbsp;&nbsp;";
				echo "&#149;";
				if($TREE[$i]["Type"] != "")$type = " ( ".$TREE[$i]["Type"]." )";
				else $type = "";
				if($TREE[$i]["P1"] != "" || $TREE[$i]["P2"] != "" || $TREE[$i]["P3"] != "" || $TREE[$i]["P4"] != "")
				{
					$extraparameter = "[";
					if($TREE[$i]["P1"] != "")
					{
						$extraparameter .= " P1=".$TREE[$i]["P1"];
					}
					if($TREE[$i]["P2"] != "")
					{
						$extraparameter .= " P2=".$TREE[$i]["P2"];
					}
					if($TREE[$i]["P3"] != "")
					{
						$extraparameter .= " P3=".$TREE[$i]["P3"];
					}
					if($TREE[$i]["P4"] != "")
					{
						$extraparameter .= " P4=".$TREE[$i]["P4"];
					}
					$extraparameter .= "]";				
				}
				else $extraparameter = "";
				
				print $TREE[$i]["Number"]." ".$TREE[$i]["Name"].$type.' '.$extraparameter.'<br>';
				print "</td>";
				print "</tr>";
				$i++;
			}
			print "</table>";
			print "</fieldset>";
			print "</td></tr></table>";
		}
}
?>
<?php
}
?>
<?php
}
?>
</td>
</tr>
</table>
</fieldset></td>
</tr>
</table>
