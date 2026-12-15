<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	if(isset($_POST["tree"])  && isset($_POST["node"]) && $_POST["record"] == "MoveAs")
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Farklı kaydetme işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{ 
			$querymoveas =
						'UPDATE Transport_Passenger set  USERID="'.$_SESSION['USRID'].'", Node='.$_POST['node'].', Tree='.(-1)*$_POST['tree'].'
						 WHERE ID="'.$_POST["recordid"].'"
						';
						ConnectDb();
						$Result = QueryDb($querymoveas);
	
			$error = 0;
			$message = "Farklı kaydetme işlemi tamamlandı.";
		}
	}
	else
	{
		$error = 2;
		$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
	}
	
	if($error == 0)
	{
		$style = 'class="success1"';
		ReturnOldPage($_POST['request_uri']);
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
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("C", $_POST["recordid"]);  ?></strong></legend>
             
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5">
                    <tr align="center"> 
                      <td> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
                          <tr> 
                            <td <?php echo $style; ?>>
							  <?php echo $message; ?>
                            </td>
                          </tr>
                        </table><br/>
                        <table border="0" cellspacing="1" cellpadding="1">
                          <tr> 
                            <td>
							
							<?php if($error != 0){ ?>
							<form method="POST">
                            <input name="record" type="hidden" id="record" value="<?php echo $_POST["record"]; ?>" />
                                <input name="MOVE" type="hidden" value="OK" />
								<input name="ID" type="hidden" value="<?php echo $_POST["recordid"]; ?>" />
								<input name="request_uri" type="hidden" id="request_uri" value="<?php echo $_POST["request_uri"]; ?>" />
								<input name="Input" type="submit" value="&lt;&lt; Geri" />
                              </form>
							  
						
						<?php }
						 ?>
						 
						 <?php
						  if($error == 0)
						  {
								foreach ($_POST as $k => $v)
								{
									$_SESSION["CACHE"][$k] = $v;
								}
								unset($_SESSION["CACHE"]["record"]);
							  
						  								if($_POST['recordid'] == 0)
								{
									$query = "select ID, PName, PSirname from Transport_Passenger where (USERID='".$_SESSION['USRID']."' AND Tree='".(-1)*$_POST['tree']."' AND 
									Node='".$_POST['node']."' AND 
									Date='".$date."' AND Time='".$time."' AND 
									PName='".$_POST['name']."' AND PSirname='".$_POST['sirname']."' AND 
									RName='".$_POST['responsiblename']."' AND RSirname='".$_POST['responsiblesirname']."' AND 
									PSSN='".$_POST['ssn']."' AND PTelephone='".$_POST['telephone']."')";
								}
								else
								{
									$query = "select ID, PName, PSirname from Transport_Passenger where (USERID='".$_SESSION['USRID']."' AND ID='".$_POST['recordid']."')"; 
								}
								
								$QuickResult = FetchDb($query);
								
								if(isset($QuickResult["ID"]))
								{
									if($QuickResult["ID"] > 0)
									{
										echo "
										<fieldset>
										<legend><strong>Kısa Erişim</strong></legend>
										<table>
											<tr>
												<td>Fatura</td>
												<td>Taşı</td>
												<td>Kopyala</td>
												<td>Düzenle</td>
											</tr>
											<tr>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&COA=OK&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' alt='Gelir &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 203)."&TREENUMBER=".$_POST['tree']."&NODENUMBER=".$_POST['node']."&MOVE=OK&ID=".$QuickResult["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' alt='Taşı &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&COPYID=".$QuickResult["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' alt='Kopyala &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 103)."&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' alt='Düzenle &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' /></a></td>
											</tr>
										</table>
										</fieldset>
										  ";
									}
								}
						  }
						 ?>
							  </td>
                          </tr>
                        </table></td>
                    </tr>
                  </table></td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>