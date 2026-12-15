<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template;
?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
?>

function setCities(chooser)
{
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
</script>

<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';
  if(isset($_POST['tree']))$temptree = $_POST['tree']; else $temptree = '';
  if(isset($_POST['tree0']))$temptree2 = $_POST['tree0']; else $temptree2 = '';
	if(isset($_POST['node']))$tempnode = $_POST['node']; else $tempnode = '';
  if(isset($_POST['node0']))$tempnode2 = $_POST['node0']; else $tempnode2 = '';

	if(isset($_POST["tree"])  && isset($_POST["node"]))
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0 || $_POST["tree0"] == 0  || $_POST["node0"] == 0)
		{
			$error = 1;
			$message = "Şema alt bölümü taşıma işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{
			$error = 0;
			$message = "Şema alt bölümü taşıma işlemi başarıyla tamamlandı.";
			$querymoveP =
						'UPDATE Transport_Passenger set  
						 Tree="'.((-1) * $temptree).'" , Node="'.$tempnode.'"
						 where USERID="'.$_SESSION['USRID'].'" AND
						 Tree="'.((-1) * $temptree2).'" AND Node="'.$tempnode2.'"
						 ';
			$ResultP = QueryDb($querymoveP);
			
			$querymoveV =
						'UPDATE Transport_Vehicle set  
						 Tree="'.((-1) * $temptree).'" , Node="'.$tempnode.'"
						 where USERID="'.$_SESSION['USRID'].'" AND
						 Tree="'.((-1) * $temptree2).'" AND Node="'.$tempnode2.'"
						 ';
			$ResultV = QueryDb($querymoveV);
			
			$querymoveO =
						'UPDATE Transport_Organization set  
						 Tree="'.((-1) * $temptree).'" , Node="'.$temptree.'"
						 where USERID="'.$_SESSION['USRID'].'" AND
						 Tree="'.((-1) * $temptree2).'" AND Node="'.$tempnode2.'"
						 ';
			$ResultO = QueryDb($querymoveO);
		}
	}
	
	if($error == 0)
	{
		$style = 'class="success1"';
	}
	else
	{
		$style = 'class="attension1"';
	}
	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."  (2. Aşama)"; ?></strong></legend> Kayıtların taşınacağı şema alt bölümünü seçiniz.
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
            <tr>
            <td><br/><br/>
            <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                        </table>
            </td>
            </tr>
                    <tr> 
                      <td colspan="2" align="center"> 
                        <br/> <table border="0" cellspacing="1" cellpadding="1">
                          <tr>
                          <td>
                          <?php if($error == 1){ ?>
                          <form method="POST">
                          		<input name="tree" type="hidden" value="<?php if(isset($_POST["tree0"]))echo $_POST["tree0"];  ?>" />
                                <input name="node" type="hidden" value="<?php if(isset($_POST["node0"]))echo $_POST["node0"];  ?>" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form>
                          </td>
                           <?php } ?>
                          <?php if($error == 0){ ?>
                          <td> 
                          
                          	<?php
						                $sqltree0 = "select * from Mtbf_Tree where Node='".((-1) * $temptree2)."'";
                          	$resulttree0 = FetchDb($sqltree0);
                          	$sqlnode0 = "select * from Mtbf_Tree where Node='".($tempnode2)."'";
                          	$resultnode0 = FetchDb($sqlnode0);
						  	            
                            //if(isset($resulttree0["Name"]) && isset($resultnode0["Name"]))
                            echo '<br />Kayıtların ALINACAĞI yer : '.$resulttree0["Name"]." / ".$resultnode0["Name"];
                            ?>
						  	 
                            <?php
                          	$sqltree = "select * from Mtbf_Tree where Node='".((-1) * $temptree)."'";
                          	$resulttree = FetchDb($sqltree);
                          	$sqlnode = "select * from Mtbf_Tree where Node='".($tempnode)."'";
                          	$resultnode = FetchDb($sqlnode);	
                          	
                            //if(isset($resulttree["Name"]) && isset($resultnode["Name"]))
                             echo '<br />TAŞINACAĞI yer : '.$resulttree["Name"]." / ".$resultnode["Name"];
                            ?>
						              </td>
                          <?php } ?>
                          </tr>
                        </table>
                      </td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>