<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template;

	if(isset($_POST["tree"])  && isset($_POST["node"]) && $_POST["record"] == "MoveAs")
	{
		if(isset($_POST['tree']))$temptree = $_POST['tree']; else $temptree = '';
		if(isset($_POST['node']))$tempnode = $_POST['node']; else $tempnode = '';

		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Farklı kaydetme işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{ 
			$querysaveas =
						'UPDATE Transport_Vehicle set `USERID`='.$_SESSION['USRID'].', `Tree`='.(-1)*$_POST["tree"].' , `Node`='.$_POST["node"].'
						 WHERE ID='.$_POST["recordid"].'
						';

						//echo ' <br />burası '.$querysaveas.' <br /> ';
						ConnectDb();
						$Result = QueryDb($querysaveas);
	
			$error = 0;
			$message = "Farklı kaydeme işlemi tamamlandı.";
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
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt; ".RecordIDGeneratorDe("B", $_POST["recordid"]);  ?></strong></legend>
             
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
							<form method="post">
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
							  
						  		if(!isset($_POST['gsdate']) || $_POST['gsdate'] == "" || $_POST['gsdate'] == "00.00.0000")$_POST['gsdate'] = "31.12.9999";
								if(!isset($_POST['rsdate']) || $_POST['rsdate'] == "" || $_POST['rsdate'] == "00.00.0000")$_POST['rsdate'] = "31.12.9999";
								
								/*
								$query =
								'INSERT INTO `Transport_Vehicle` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `VNumberPlate` , `VMark` , `VModel` , `VModelYear` ,
								`VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , `VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense`, `VServiceNo` ,
								`Going` , `GFTimeHours` , `GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` ,
								`GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , `GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` ,
								`RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` ,
								`RDayFri` , `RDaySat` , `RDaySun` , `VDescription` , `Lock` ) 
								VALUES
								('
								.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.((-1) * $temptree).'",
								 "'.($tempnode).'", "'.$date.'", "'.$time.'","'.$_POST['numberplate'].'", "'.$_POST['mark'].'",
								 "'.$_POST['model'].'", "'.$_POST['modelyear'].'", "'.intval($_POST['capacity1']).'",
								 "'.intval($_POST['capacity2']).'", "'.$_POST['dependent'].'", "'.$_POST['name'].'", "'.$_POST['sirname'].'",
								 "'.$_POST['ssn'].'",
								 "'.$_POST['telephone'].'", "'.$_POST['drivinglicence'].'", "'.$_POST['checklicense'].'" ,"'.$_POST['serviceno'].'",
								 "'.$_POST['going'].'", "'.$_POST['gftimehours'].'", "'.$_POST['gftimeminutes'].'", "'.$_POST['gstimehours'].'",
								 "'.$_POST['gstimeminutes'].'", "'.ConvertHtmlToMysqlDate($_POST['gfdate']).'", "'.ConvertHtmlToMysqlDate($_POST['gsdate']).'",
								 "'.$_POST['gdistance'].'", "'.$_POST['gdaymon'].'", "'.$_POST['gdaytue'].'", "'.$_POST['gdaywed'].'",
								 "'.$_POST['gdaythu'].'", "'.$_POST['gdayfri'].'", "'.$_POST['gdaysat'].'", "'.$_POST['gdaysun'].'",
								 "'.$_POST['returning'].'", "'.$_POST['rftimehours'].'", "'.$_POST['rftimeminutes'].'", "'.$_POST['rstimehours'].'",
								 "'.$_POST['rstimeminutes'].'", "'.ConvertHtmlToMysqlDate($_POST['rfdate']).'", "'.ConvertHtmlToMysqlDate($_POST['rsdate']).'",
								 "'.$_POST['rdistance'].'", "'.$_POST['rdaymon'].'", "'.$_POST['rdaytue'].'", "'.$_POST['rdaywed'].'",
								 "'.$_POST['rdaythu'].'", "'.$_POST['rdayfri'].'", "'.$_POST['rdaysat'].'", "'.$_POST['rdaysun'].'",
								 "'.$_POST['description'].'", "0"
								)
								';
								*/
							  
								if($_POST['recordid'] == 0)
								{
									$query = "select ID, VNumberPlate from Transport_Vehicle where (USERID='".$_SESSION['USRID']."' AND Tree='".((-1) * $temptree)."' AND 
									Node='".$tempnode."' AND 
									Date='".$date."' AND Time='".$time."' AND 
									VNumberPlate='".$_POST['numberplate']."' AND VServiceNo='".$_POST['serviceno']."' AND 
									VDName='".$_POST['name']."' AND VDSirname='".$_POST['sirname']."' AND 
									VDSSN='".$_POST['ssn']."' AND VDTelephone='".$_POST['telephone']."')";
								}
								else
								{
									$query = "select ID, VNumberPlate from Transport_Vehicle where (USERID='".$_SESSION['USRID']."' AND ID='".$_POST['recordid']."')"; 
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
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&COA=OK&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."table.gif' width='16' height='16' border='0' title='Gelir/Gider &gt;&gt; ".$QuickResult["VNumberPlate"]."' alt='Gelir/Gider &gt;&gt; ".$QuickResult["VNumberPlate"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 202)."&TREENUMBER=".$temptree."&NODENUMBER=".$tempnode."&MOVE=OK&ID=".$QuickResult["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$QuickResult["VNumberPlate"]."' alt='Taşı &gt;&gt; ".$QuickResult["VNumberPlate"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&COPYID=".$QuickResult["ID"]."'><img src='".$template."copy.gif' width='16' height='16' border='0' title='Kopyala &gt;&gt; ".$QuickResult["VNumberPlate"]."' alt='Kopyala &gt;&gt; ".$QuickResult["VNumberPlate"]."' /></a></td>
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 102)."&EDIT=OK&ID=".$QuickResult["ID"]."'><img src='".$template."layout_edit.gif' width='16' height='16' border='0' title='Düzenle &gt;&gt; ".$QuickResult["VNumberPlate"]."' alt='Düzenle &gt;&gt; ".$QuickResult["VNumberPlate"]."' /></a></td>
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