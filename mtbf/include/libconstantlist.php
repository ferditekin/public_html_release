<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

global $template, $URLPE;

if(isset($_POST["AddComment"]))
{
	$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_POST["ConstantID"]."' AND UID='".$_SESSION["USRID"]."')";
	$ResultComment = FetchDb($query);
	if($ResultComment["count(*)"] == 0)
	{
		$Good = 0; $Bad = 0; $Spam = 0;
		if($_POST["gbs"] == 1)$Good = 1;
		else if($_POST["gbs"] == 2)$Bad = 1;
		else if($_POST["gbs"] == 3)$Spam = 1;
		
		$CommentInfo = strip_tags($_POST["CommentInfo"], "");
		$CommentInfo = substr($CommentInfo, 0, 1024);

		$DateStat = date("Y-d-m");
		$query = "insert into Mtbf_ConstantStat (ConstantID, UID, DateStat, Good, Bad, Spam, INFO) values
		 ('".$_POST["ConstantID"]."', '".$_SESSION["USRID"]."', '".$DateStat."', '".$Good."', '".$Bad."', '".$Spam."', '".$CommentInfo."')";
		$Result = QueryDb($query);
		
		$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_POST["ConstantID"]."' AND Good='1')";
		$RG =  FetchDb($query);
		$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_POST["ConstantID"]."' AND Bad='1')";
		$RB =  FetchDb($query);
		$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_POST["ConstantID"]."' AND Spam='1')";
		$RS =  FetchDb($query);
		
		$query = "update Mtbf_Constants Set Good='".$RG["count(*)"]."', Bad='".$RB["count(*)"]."', Spam='".$RS["count(*)"]."' Where ID='".$_POST["ConstantID"]."'";
		$ResultGBS = QueryDb($query);
	}
}

if(isset($_POST["DeleteConstantID"]))
{
	//echo "silinecek birseyler var.";
	$query = "delete from Mtbf_Constants where (UID='".$_SESSION["USRID"]."' AND ID='".$_POST["DeleteConstantID"]."')";
	$Result = QueryDb($query);
	$query = "delete from Mtbf_ConstantStat where (ConstantID='".$_POST["DeleteConstantID"]."' AND UID='".$_SESSION["USRID"]."')";
	$Result = QueryDb($query);
}
else if(isset($_POST["DetailMyConstantID"]))
{
	//echo "benim gosterecegim birseyler var.";
	$query = "select * from Mtbf_Constants where ((UID='".$_SESSION["USRID"]."' OR SHARE='1' OR SHARE='2') AND ID='".$_POST["DetailMyConstantID"]."')";
	$Result = FetchDb($query);
	
	$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_POST["DetailMyConstantID"]."' AND UID='".$_SESSION["USRID"]."')";
	$ResultComments = FetchDb($query);
	
	if($ResultComments["count(*)"] != 0)
	{
		$query = "select * from Mtbf_ConstantStat where (ConstantID='".$_POST["DetailMyConstantID"]."' AND UID='".$_SESSION["USRID"]."')";
		$ResultCommentsOne = FetchDb($query);
	
		$query = "select * from Mtbf_ConstantStat where (ConstantID='".$_POST["DetailMyConstantID"]."' AND UID!='".$_SESSION["USRID"]."' AND INFO !='')";
		$ResultCommentsAll = FetchDb2($query);
	}
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>
	  <fieldset>
            <legend><strong><img src="<?php print $template; ?>brick.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG['Components']; ?>" title="<?php print $_LANG['Components']; ?>"/> 
            <span class="Yazi2"><?php print $_LANG['Components']; ?></span></strong></legend>
			<table width="100%" class="Yazi2" border="0" cellpadding="0" cellspacing="0">
              <tr valign="top"> 
                <td colspan="2"><strong><?php print $_LANG["FamilyName"]; ?>:</strong><br /> 
                  <?php echo $Result["Name"]; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["PartNumberModelName"]; ?>:</strong><br /> 
                  <?php echo $Result["Model"]; ?>
                </td>
                <td><strong><?php print $_LANG["ModelYear"]; ?>:</strong><br /> 
                  <?php echo $Result["ModelYear"]; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["MTBF"] ?>:</strong><br /> 
                  <?php echo $Result["MTBF"]." Hours"; ?>
                </td>
                <td><strong><?php print $_LANG["FailuresRate"]; ?>:</strong><br /> 
                  <?php echo (1000000/$Result["MTBF"])." Failures / 10<sup>6</sup> Hours"; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td colspan="2"><strong><?php print $_LANG["ComponentWebSite"]; ?>:</strong><br /> 
                  <?php echo $Result["ProductSite"]; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td colspan="2"><strong><?php print $_LANG["Information"]; ?>:</strong><br /> 
                  <?php
					$Temp2 = strip_tags($Result["INFO"],"");
					$Temp2 = substr($Temp2, 0, 1024);
					$Temp = str_replace("\n", "<br/>", $Temp2);
					
					echo $Temp; 
					?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["ProductCost"]; ?>:</strong><br />
                </td>
                <td>
                  <?php
					echo $Result["ProductCost"]; 
				  ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["ProductPFTA"]; ?>:</strong><br />
                </td>
                <td>
                  <?php
					echo $Result["PFTA"]; 
				  ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["CompanyName"]; ?>:</strong></td>
                <td> 
                  <?php echo $Result["CompanyName"]; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["CompanyWebSite"]; ?>:</strong></td>
                <td> 
                  <?php echo $Result["CompanySite"]; ?>
                </td>
              </tr>
              <tr valign="top"> 
                <td><strong><?php print $_LANG["ShareTypes"]; ?>:</strong></td>
                <td> 
                  <?php
						if($Result["SHARE"] == 0)echo $_LANG["MyConstant"];
						else if($Result["SHARE"] == 1)echo $_LANG["OtherConstant"];
						else if($Result["SHARE"] == 2)echo $_LANG["AllInternet"];
					?>
                </td>
              </tr>
              <tr> 
                <td colspan="2"> 
                  <?php
				if(isset($ResultComments))
				{
					if($ResultComments["count(*)"] == 0)
					{
					?>
                  <fieldset>
                  <legend><?php print $_LANG["AddComment"]; ?></legend>
                  <?php echo '<form action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'" method="post">'; ?>
                  <?php echo '<input type="hidden" name="DetailMyConstantID" value="'.$Result["ID"].'" >'; ?>
                  <?php echo '<input type="hidden" name="ConstantID" value="'.$Result["ID"].'" >'; ?>
                  <textarea cols="40" rows="4" name="CommentInfo"></textarea>
                  <br />
                  <?php print $_LANG["Max1024CharacterPlease"]; ?><br />
                  <br />
                  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr align="right"> 
                      <td><img src="<?php print $template; ?>emoticon_smile.gif" alt="<?php print $_LANG["Good"]; ?>" title="<?php print $_LANG["Good"]; ?>" width="16" height="16" align="absmiddle" /> 
                        <input name="gbs" type="radio" value="1" checked="checked" /> 
                        <br /> <img src="<?php print $template; ?>emoticon_unhappy.gif" alt="<?php print $_LANG["Bad"]; ?>" title="<?php print $_LANG["Bad"]; ?>" width="16" height="16" align="absmiddle" /> 
                        <input type="radio" name="gbs" value="2" /> <br /> <img src="<?php print $template; ?>bug-medium.gif" alt="<?php print $_LANG["Spam"]; ?>" title="<?php print $_LANG["Spam"]; ?>" width="14" height="14" align="absbottom" /> 
                        <input type="radio" name="gbs" value="3" /> </td>
                      <td> <input type="submit" name="AddComment" value="<?php print $_LANG["Add"]; ?>" /></td>
                    </tr>
                  </table></form>
                  </fieldset>
                  <?php
					 }
					 else if($ResultComments["count(*)"] != 0)
					 {
					?>
                  <fieldset>
                  <legend><?php print $_LANG["Comments"]; ?></legend>
                  <table width="100%" border="0" cellpadding="0" cellspacing="0">
                    <tr> 
                      <td align="right"><?php print $_LANG["YourComment"]; ?>: </td>
                      <td> 
                        <?php
					  	if($ResultCommentsOne["Good"] == 1) $gbsimage = '<img src="'.$template.'emoticon_smile.gif" alt="'.$_LANG["Good"].'" title="'.$_LANG["Good"].'" width="16" height="16" align="absmiddle" />';
						else if($ResultCommentsOne["Bad"] == 1) $gbsimage = '<img src="'.$template.'emoticon_unhappy.gif" alt="'.$_LANG["Bad"].'" title="'.$_LANG["Bad"].'" width="16" height="16" align="absmiddle" />';
						else if($ResultCommentsOne["Spam"] == 1) $gbsimage = '<img src="'.$template.'bug-medium.gif" alt="'.$_LANG["Spam"].'" title="'.$_LANG["Spam"].'" width="16" height="16" align="absmiddle" />';
					  
					  	echo $gbsimage." ";						
						echo $ResultCommentsOne["INFO"] ?>
                      </td>
                    </tr>
                    <tr> 
                      <td colspan="2"><hr /></td>
                    </tr>
                    <tr> 
                      <td align="right"><?php print $_LANG["OtherComments"]; ?>: </td>
                      <td> 
                        <?php
					  	$i = 0;
					  	while($i < $ResultCommentsAll[0]["_count"])
						{
							if($ResultCommentsAll[$i]["Good"] == 1) $gbsimage = '<img src="'.$template.'emoticon_smile.gif" alt="'.$ResultCommentsAll[$i]["INFO"].'" title="'.$ResultCommentsAll[$i]["INFO"].'" width="16" height="16" align="absmiddle" />';
							else if($ResultCommentsAll[$i]["Bad"] == 1) $gbsimage = '<img src="'.$template.'emoticon_unhappy.gif" alt="'.$ResultCommentsAll[$i]["INFO"].'" title="'.$ResultCommentsAll[$i]["INFO"].'" width="16" height="16" align="absmiddle" />';
							else if($ResultCommentsAll[$i]["Spam"] == 1) $gbsimage = '<img src="'.$template.'bug-medium.gif" alt="'.$ResultCommentsAll[$i]["INFO"].'" title="'.$ResultCommentsAll[$i]["INFO"].'" width="16" height="16" align="absmiddle" />';

							echo $gbsimage;

							$i++;
						}
					  ?>
                      </td>
                    </tr>
                  </table>
                  </fieldset>
                  <?php
					 }
				}
				?>
                </td>
              </tr>
            </table>
		</fieldset>
		</td></tr></table>
<?php
}
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>
	  <fieldset>
              
            <legend><strong><img src="<?php print $template; ?>bricks.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG["MyComponent"]; ?>" title="<?php print $_LANG["MyComponent"]; ?>"/> 
            <span class="Yazi2"><?php print $_LANG["MyComponent"]; ?> 
            </span></strong></legend>
              <table class="Yazi2" width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr align="center"> 
                  
                <td class="td2"><?php print $_LANG["FamilyName"]; ?><br /> </td>
                <td class="td2"><?php print $_LANG["PartNumberModelName"]; ?><br /> </td>
                  <td class="td2"><?php print $_LANG["MTBF"] ?></td>
                  <td class="td2"><?php print $_LANG["CompanyName"] ?></td>
                  <td class="td2"><?php print $_LANG["SectionText"] ?></td>
                  <td class="td2"><?php print $_LANG["ProductCost"] ?></td>
                <td class="td2"><?php print $_LANG["ComponentInformation"]; ?></td>
                  <td class="td2"><?php print $_LANG["ShareTypes"] ?></td>
                  <td class="td2"><?php print $_LANG["Good"] ?><br />
                    <?php print $_LANG["Bad"] ?><br />
                    <?php print $_LANG["Spam"] ?></td>
                  <td class="td2"><?php print $_LANG["Delete"] ?></td>
                <td class="td2"><?php print $_LANG["Edit"] ?></td>
                <td class="td2"><?php print $_LANG["Detail"] ?></td>
                </tr>
                <?php
					$query = "select * from Mtbf_Constants where (UID='".$_SESSION["USRID"]."' AND MSID='".$WEB[$language][$page]["Root"]."') order by SHARE, Model";
					$Result1 = FetchDb2($query);
				$i = 0;
				while($i < $Result1[0]["_count"])
				{
                	echo '<tr>'; 
                  	echo '<td>'.$Result1[$i]["Name"].'&nbsp;</td>';
                  	echo '<td class="td1">'.$Result1[$i]["Model"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["MTBF"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["CompanyName"].'&nbsp;</td>';
                  	echo '<td>'.$WEB[$URLPE["Language"]][$Result1[$i]["MSID"]]["Title"].'&nbsp;</td>';
                  	echo '<td align="right">'.$Result1[$i]["ProductCost"].'&nbsp;</td>';
                  	echo '<td align="center"><img src="'.$template.'16-message-info.2.gif" width="16" height="16" title="'.$Result1[$i]["INFO"].'" alt="'.$Result1[$i]["INFO"].'"/></td>';
                  	echo '<td align="center">';
						if($Result1[$i]["SHARE"] == 0)echo '<img src="'.$template.'user_suit.gif" width="16" height="16" alt="'.$_LANG["MyConstant"].'" title="'.$_LANG["MyConstant"].'" /><br />';
						else if($Result1[$i]["SHARE"] == 1)echo  '<img src="'.$template.'group.gif" width="16" height="16" alt="'.$_LANG["OtherConstant"].'" title="'.$_LANG["OtherConstant"].'" /> <br />';
						else if($Result1[$i]["SHARE"] == 2)echo  '<img src="'.$template.'world.gif" width="16" height="16" alt="'.$_LANG["AllInternet"].'" title="'.$_LANG["AllInternet"].'" />';
					echo '</td>';
                  	
					echo '<td align="center">';
						$good = $Result1[$i]["Good"];
						$bad = $Result1[$i]["Bad"];
						$spam = $Result1[$i]["Spam"];
						$gbstotal = (4*$good - 1*$bad - 0.5*$spam);
						$gbsinfo = $_LANG["TotalGood"].": ".$good.", \n".$_LANG["TotalBad"].": ".$bad.", \n".$_LANG["TotalSpam"].": ".$spam;
						if($gbstotal >= 0)echo '<img src="'.$template.'emoticon_smile.gif" width="16" height="16" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" /><br />';
						else if(($bad*4) >= $spam)echo '<img src="'.$template.'emoticon_unhappy.gif" width="16" height="16" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" /><br />';
						else echo '<img src="'.$template.'bug-medium.gif" width="14" height="14" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" />';
					echo '</td>';
                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'" method="post">';
						echo '<input type="hidden" name="DeleteConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="image" name="DELETECONSTANT" value="OK" alt="'.$_LANG["Delete"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Delete"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_delete.gif">';
						echo '</form>';
					echo '</td>';
                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["MSSID"]).'" method="post">';
						echo '<input type="hidden" name="ConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="hidden" name="ProductName" value="'.$Result1[$i]["Name"].'" >';
						echo '<input type="hidden" name="ProductModel" value="'.$Result1[$i]["Model"].'" >';
						echo '<input type="hidden" name="ProductMTBF" value="'.$Result1[$i]["MTBF"].'" >';
						echo '<input type="hidden" name="ProductSite" value="'.$Result1[$i]["ProductSite"].'" >';
						echo '<input type="hidden" name="CompanyName" value="'.$Result1[$i]["CompanyName"].'" >';
						echo '<input type="hidden" name="CompanySite" value="'.$Result1[$i]["CompanySite"].'" >';
						echo '<input type="hidden" name="ProductPFTA" value="'.$Result1[$i]["PFTA"].'" >';
						echo '<input type="hidden" name="ProductCost" value="'.$Result1[$i]["ProductCost"].'" >';
						echo '<input type="hidden" name="ShareType" value="'.$Result1[$i]["SHARE"].'" >';
						echo '<input type="hidden" name="ProductInformation" value="'.$Result1[$i]["INFO"].'" >';
						echo '<input type="hidden" name="ProductFailures" value="'.(1000000/$Result1[$i]["MTBF"]).'" >';
						//echo '<input type="hidden" name="CREATE" value="CREATE" >';
						echo '<input type="hidden" name="SECTIONNO" value="'.$Result1[$i]["MSID"].'" >';
						//echo '<input type="hidden" name="PARTNO" value="'.$Result1[$i]["MSSID"].'" >';
						echo '<input type="image" name="EDITCONSTANT" value="OK" alt="'.$_LANG["Edit"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Edit"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_edit.gif">';
						echo '</form>';
					echo '</td>';
                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'" method="post">';
						echo '<input type="hidden" name="DetailMyConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="image" name="DETAILCONSTANT" value="OK" alt="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_go.gif">';
						echo '</form>';
					echo '</td>';
                	echo '</tr>';
					$i++;
				}
				?>
                <tr> 
                  
                <td colspan="12" class="td2"> 
                  <?php echo $_LANG['Notice']['79']." : ".$i; ?>
                </td>
                </tr>
                <?php 
				if(isset($error))
				{
					if($error==0)$style = "class='success1'";
					else $style = "class='attension1'";
					
					if(!isset($error2) && $error != 0)
					{
						echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
					else if(isset($error2))
					{
						if($error2 == 0)echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
						else echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
				}
				?>
              </table>
		</fieldset>
		</td></tr></table>      <br />
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td>
			 <fieldset>
            <legend><strong><img src="<?php print $template; ?>bricks.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG["OtherComponent"]; ?>" title="<?php print $_LANG["OtherComponent"]; ?>"/> 
            <span class="Yazi2"><?php print $_LANG["OtherComponent"]; ?></span></strong></legend>
            <table class="Yazi2" width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr align="center"> 
                <td class="td2"><?php print $_LANG["FamilyName"]; ?><br /> </td>
                <td class="td2"><?php print $_LANG["PartNumberModelName"]; ?></td>
                <td class="td2"><?php print $_LANG["MTBF"] ?></td>
                <td class="td2"><?php print $_LANG["CompanyName"]; ?></td>
                <td class="td2"><?php print $_LANG["SectionText"] ?></td>
                <td class="td2"><?php print $_LANG["ProductCost"] ?></td>
                <td class="td2"><?php print $_LANG["ComponentInformation"] ?></td>
                <td class="td2"><?php print $_LANG["ShareTypes"] ?></td>
                <td class="td2"><?php print $_LANG["Good"] ?><br />
                  <?php print $_LANG["Bad"] ?><br />
                  <?php print $_LANG["Spam"] ?> </td>
                <td class="td2"><?php print $_LANG["Detail"] ?></td>
              </tr>
              <?php
					$query = "select * from Mtbf_Constants where ((SHARE='1' OR SHARE='2') AND UID!='".$_SESSION["USRID"]."' AND MSID='".$WEB[$language][$page]["Root"]."') order by SHARE, Model";
					$Result1 = FetchDb2($query);
				$i = 0;
				while($i < $Result1[0]["_count"])
				{
                	echo '<tr>'; 
                  	echo '<td>'.$Result1[$i]["Name"].'&nbsp;</td>';
                  	echo '<td class="td1">'.$Result1[$i]["Model"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["MTBF"].'&nbsp;</td>';
                  	echo '<td>'.$Result1[$i]["CompanyName"].'&nbsp;</td>';
                  	echo '<td>'.$WEB[$URLPE["Language"]][$Result1[$i]["MSID"]]["Title"].'&nbsp;</td>';
                  	echo '<td align="right">'.$Result1[$i]["ProductCost"].'&nbsp;</td>';
                  	echo '<td align="center"><img src="'.$template.'16-message-info.2.gif" width="16" height="16" title="'.$Result1[$i]["INFO"].'" alt="'.$Result1[$i]["INFO"].'"/></td>';
                  	echo '<td align="center">';
						if($Result1[$i]["SHARE"] == 0)echo '<img src="'.$template.'user_suit.gif" width="16" height="16" alt="'.$_LANG["MyConstant"].'" title="'.$_LANG["MyConstant"].'" /><br />';
						else if($Result1[$i]["SHARE"] == 1)echo  '<img src="'.$template.'group.gif" width="16" height="16" alt="'.$_LANG["OtherConstant"].'" title="'.$_LANG["OtherConstant"].'" /> <br />';
						else if($Result1[$i]["SHARE"] == 2)echo  '<img src="'.$template.'world.gif" width="16" height="16" alt="'.$_LANG["AllInternet"].'" title="'.$_LANG["AllInternet"].'" />';
					echo '</td>';
                  	
					echo '<td align="center">';
						$good = $Result1[$i]["Good"];
						$bad = $Result1[$i]["Bad"];
						$spam = $Result1[$i]["Spam"];
						$gbstotal = (4*$good - 1*$bad - 0.5*$spam);
						$gbsinfo = $_LANG["TotalGood"].": ".$good.", \n".$_LANG["TotalGood"].": ".$bad.", \n".$_LANG["TotalGood"].": ".$spam;
						if($gbstotal >= 0)echo '<img src="'.$template.'emoticon_smile.gif" width="16" height="16" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" /><br />';
						else if(($bad*4) >= $spam)echo '<img src="'.$template.'emoticon_unhappy.gif" width="16" height="16" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" /><br />';
						else echo '<img src="'.$template.'bug-medium.gif" width="14" height="14" alt="'.$gbsinfo.'" title="'.$gbsinfo.'" />';
					echo '</td>';
                  	echo '<td align="center">';
						echo '<form style="MARGIN: 0cm 0cm 0pt" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'" method="post">';
						echo '<input type="hidden" name="DetailMyConstantID" value="'.$Result1[$i]["ID"].'" >';
						echo '<input type="image" name="DETAILCONSTANT" value="OK" alt="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" title="'.$_LANG["Detail"].' >> '.$Result1[$i]["Model"].'" border="0" src="'.$template.'brick_go.gif">';
						echo '</form>';
					echo '</td>';
                	echo '</tr>';
					$i++;
				}
				?>
              <tr> 
                <td colspan="10" class="td2"> 
                  <?php echo $_LANG['Notice']['80'].": ".$i; ?>
                </td>
              </tr>
              <?php 
				if(isset($error))
				{
					if($error==0)$style = "class='success1'";
					else $style = "class='attension1'";
					
					if(!isset($error2) && $error != 0)
					{
						echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
					else if(isset($error2))
					{
						if($error2 == 0)echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
						else echo '<tr align="center" '.$style.' ><td colspan="2">'.$message.'</td></tr>';
					}
				}
				?>
            </table>
            </fieldset></td>
        </tr>
      </table> 
