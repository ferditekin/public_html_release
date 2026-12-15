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

			$querysaveas =
						'UPDATE Transport_Organization set USERID="'.$_SESSION['USRID'].'", Tree="'.(-1)*$_POST["tree"].'", Node="'.$_POST["node"].'"
						 WHERE ID="'.$_POST["recordid"].'"
						';

						ConnectDb();
						$Result = QueryDb($querysaveas);
	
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
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("A", $_POST["recordid"]);  ?></strong></legend>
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
							<input name="request_uri" type="hidden" id="request_uri" value="<?php echo $_POST["request_uri"]; ?>" />
							<input name="MOVE" type="hidden" value="OK" />
							<input name="ID" type="hidden" value="<?php echo $_POST["recordid"]; ?>" />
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
									$query = "select ID, OrganizationName from Transport_Organization where (USERID='".$_SESSION['USRID']."' AND Tree='".(-1)*$_POST['tree']."' AND 
									Node='".$_POST['node']."' AND 
									Date='".$date."' AND Time='".$time."' AND 
									OrganizationName='".$_POST['organizationname']."' AND ORoute='".$_POST['route']."' AND 
									OCRName='".$_POST['name']."' AND OCRSirname='".$_POST['sirname']."' AND 
									OCRSSN='".$_POST['ssn']."' AND OCRTelephone='".$_POST['telephone']."')";
								}
								else
								{
									$query = "select ID, OrganizationName from Transport_Organization where (USERID='".$_SESSION['USRID']."' AND ID='".$_POST['recordid']."')"; 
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
												<td>Gelir/Gider</td>
												<td>Taşı</td>
												<td>Kopyala</td>
												<td>Düzenle</td>
											</tr>
											<tr>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&COA=OK&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Gelir/Gider &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 201)."&TREENUMBER=".$_POST['tree']."&NODENUMBER=".$_POST['node']."&MOVE=OK&ID=".$QuickResult["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Taşı &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&COPYID=".$QuickResult["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Kopyala &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$QuickResult["OrganizationName"]."' alt='Düzenle &gt;&gt; ".$QuickResult["OrganizationName"]."' /></a></td>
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