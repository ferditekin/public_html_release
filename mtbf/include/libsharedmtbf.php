<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

global $template;
if(isset($_GET["SHAREDMTBF"]) && isset($_GET["ID"]))
{
	if(isset($_SESSION["USRID"]))$userid = $_SESSION["USRID"];
	else $userid = 0;
	$query = "select * from Mtbf_Constants where 
	(SHARE='2'AND ID='".$_GET["ID"]."') OR 
	((SHARE='2' OR SHARE='1') AND ID='".$_GET["ID"]."' AND '".$userid."') OR
	(ID='".$_GET["ID"]."' AND UID='".$userid."')";
	$Result = FetchDb($query);
	
	$query = "select count(*) from Mtbf_ConstantStat where (ConstantID='".$_GET["ID"]."' AND INFO !='')";
	$ResultComments = FetchDb($query);
	
	if($ResultComments["count(*)"] != 0)
	{
		$query = "select * from Mtbf_ConstantStat where (ConstantID='".$_GET["ID"]."' AND INFO !='')";
		$ResultCommentsAll = FetchDb2($query);
	}

?>
      <table cellspacing="0" width="100%"><tr><td>
	  <fieldset>
              
            <legend><strong><img src="<?php print $template; ?>brick.gif" width="16" height="16" align="absmiddle" alt="Component" title="Component"/> 
            <span class="Yazi2"><?php print $_LANG['Components']; ?></span></strong></legend>
			
          <table cellpadding="3" class="Yazi2" width="100%">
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
                <?php if($Result["MTBF"] == 0)print "&#8734;"; else echo $Result["MTBF"]; print " Hours"; ?>
              </td>
              <td><strong><?php print $_LANG["FailuresRate"]; ?>:</strong><br /> 
                <?php if($Result["MTBF"] == 0)print "0"; else print (1000000/$Result["MTBF"]); print " Failures / 10<sup>6</sup> Hours"; ?>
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
					// echo $ProductInformation; 
					?>
              </td>
            </tr>
            <tr valign="top"> 
              <td><strong><?php print $_LANG["ProductPFTA"] ?>:</strong><br /> 
              </td>
              <td> 
                <?php print $Result["PFTA"]; ?>
              </td>
            </tr>
            <tr valign="top"> 
              <td><strong><?php print $_LANG["ProductCost"] ?>:</strong><br /> 
              </td>
              <td> 
                <?php print $Result["ProductCost"]; ?>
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
            <tr> 
              <td colspan="2"> 
                <?php
					 if($ResultComments["count(*)"] != 0)
					 {
					?>
                <fieldset>
                <legend><?php print $_LANG["Comments"]; ?></legend>
                <table width="100%" cellspacing="5">
                  <tr> 
                    <td align="right"><?php print $_LANG["Comments"]; ?>: </td>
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
				?>
              </td>
            </tr>
          </table>
		</fieldset>
		</td></tr></table>
      <?php
}
?>
<br />
