<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	global $template, $HOSTNAME;

			if(!isset($_POST['gdaymon']))$_POST['gdaymon']=0;
			if(!isset($_POST['gdaytue']))$_POST['gdaytue']=0;
			if(!isset($_POST['gdaywed']))$_POST['gdaywed']=0;
			if(!isset($_POST['gdaythu']))$_POST['gdaythu']=0;
			if(!isset($_POST['gdayfri']))$_POST['gdayfri']=0;
			if(!isset($_POST['gdaysat']))$_POST['gdaysat']=0;
			if(!isset($_POST['gdaysun']))$_POST['gdaysun']=0;
			if(!isset($_POST['rdaymon']))$_POST['rdaymon']=0;
			if(!isset($_POST['rdaytue']))$_POST['rdaytue']=0;
			if(!isset($_POST['rdaywed']))$_POST['rdaywed']=0;
			if(!isset($_POST['rdaythu']))$_POST['rdaythu']=0;
			if(!isset($_POST['rdayfri']))$_POST['rdayfri']=0;
			if(!isset($_POST['rdaysat']))$_POST['rdaysat']=0;
			if(!isset($_POST['rdaysun']))$_POST['rdaysun']=0;
			if(!isset($_POST['going']))$_POST['going']=0;
			if(!isset($_POST['returning']))$_POST['returning']=0;
			if(!isset($_POST['checklicense']))$_POST['checklicense']=0;
 			$date = date("Y-m-d");
			$time = date("H:m:s");
			if(isset($_POST['tree']))$temptree = $_POST['tree']; else $temptree = '';
			if(isset($_POST['node']))$tempnode = $_POST['node']; else $tempnode = '';
			
	if(isset($_POST["tree"])  && isset($_POST["node"]) && $_POST["record"] == "SaveAs")
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Farklı kaydetme işlemi için organizasyon ve bölüm seçmelisiniz.";
		}	
		else
		{ 
			if($_POST['gsdate'] == "" || $_POST['gsdate'] == "00.00.0000")$_POST['gsdate'] = "31.12.9999";
			if($_POST['rsdate'] == "" || $_POST['rsdate'] == "00.00.0000")$_POST['rsdate'] = "31.12.9999";
			$querysaveas =
						'UPDATE Transport_Vehicle set ID="'.$_POST['recordid'].'" , 
						 UIN="'.$_SESSION['USRNM'].'" , `Tree`="'.((-1) * $temptree).'" , `Node`="'.$tempnode.'" , `Date`="'.$date.'" , `Time`="'.$time.'" , VDName="'.$_POST['name'].'" , VDSirname="'.$_POST['sirname'].'" ,
						 VDDrivingLicence="'.$_POST['drivinglicence'].'" , VDTrafficLicense="'.$_POST['checklicense'].'" , VDSSN="'.$_POST['ssn'].'" ,
						 VDTelephone="'.$_POST['telephone'].'" ,  VMark="'.$_POST['mark'].'" , VModel="'.$_POST['model'].'" , VModelYear="'.$_POST['modelyear'].'" , VCapacity1="'.(intval($_POST['capacity1'])).'" , VCapacity2="'.(intval($_POST['capacity2'])).'" ,
						 VDependent="'.$_POST['dependent'].'" , VServiceNo="'.$_POST['serviceno'].'" ,
						 VAmountType="'.$_POST['amounttype'].'" , VAmount="'.$_POST['amount'].'" , 
						 VTaxs="'.$_POST['taxs'].'" , VVoyageBegin="'.$_POST['voyagebegin'].'" , VVoyageEnd="'.$_POST['voyageend'].'" ,
						 Going="'.$_POST['going'].'" , GFTimeHours="'.$_POST['gftimehours'].'" ,
						 GFTimeMinutes="'.$_POST['gftimeminutes'].'" , GSTimeHours="'.$_POST['gstimehours'].'" , GSTimeMinutes="'.$_POST['gstimeminutes'].'" ,
						 GFDate="'.ConvertHtmlToMysqlDate($_POST['gfdate']).'" , GSDate="'.ConvertHtmlToMysqlDate($_POST['gsdate']).'" , GDistance="'.$_POST['gdistance'].'" , GDayMon="'.$_POST['gdaymon'].'" , GDayTue="'.$_POST['gdaytue'].'" , 
						 GDayWed="'.$_POST['gdaywed'].'" , GDayThu="'.$_POST['gdaythu'].'" ,
						 GDayFri="'.$_POST['gdayfri'].'" , GDaySat="'.$_POST['gdaysat'].'" ,
						 GDaySun="'.$_POST['gdaysun'].'" ,
						 `Returning`="'.$_POST['returning'].'" , RFTimeHours="'.$_POST['rftimehours'].'" ,
						 RFTimeMinutes="'.$_POST['rftimeminutes'].'" , RSTimeHours="'.$_POST['rstimehours'].'" , RSTimeMinutes="'.$_POST['rstimeminutes'].'" ,
						 RFDate="'.ConvertHtmlToMysqlDate($_POST['rfdate']).'" , RSDate="'.ConvertHtmlToMysqlDate($_POST['rsdate']).'" , RDistance="'.$_POST['rdistance'].'" , RDayMon="'.$_POST['rdaymon'].'" , RDayTue="'.$_POST['rdaytue'].'" , 
						 RDayWed="'.$_POST['rdaywed'].'" , RDayThu="'.$_POST['rdaythu'].'" ,
						 RDayFri="'.$_POST['rdayfri'].'" , RDaySat="'.$_POST['rdaysat'].'" ,
						 RDaySun="'.$_POST['rdaysun'].'" ,				 
						 VDescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';

						//echo ' <br /> burası querysaveas '.$querysaveas.' <br />';
						ConnectDb();
						$Result = QueryDb($querysaveas);
	
			$error = 0;
			$message = "Farklı kaydeme işlemi tamamlandı.";
		}
	}
	else if($_POST["record"] == "Save")
	{
			if($_POST['gsdate'] == "" || $_POST['gsdate'] == "00.00.0000")$_POST['gsdate'] = "31.12.9999";
			if($_POST['rsdate'] == "" || $_POST['rsdate'] == "00.00.0000")$_POST['rsdate'] = "31.12.9999";
			$querysave =
						'UPDATE Transport_Vehicle set VNumberPlate="'.$_POST['numberplate'].'", ID="'.$_POST['recordid'].'" , 
						 UIN="'.$_SESSION['USRNM'].'" , `Date`="'.$date.'" , `Time`="'.$time.'" , VDName="'.$_POST['name'].'" , VDSirname="'.$_POST['sirname'].'" ,
						 VDDrivingLicence="'.$_POST['drivinglicence'].'" , VDTrafficLicense="'.$_POST['checklicense'].'" , VDSSN="'.$_POST['ssn'].'" ,
						 VDTelephone="'.$_POST['telephone'].'" ,  VMark="'.$_POST['mark'].'" , VModel="'.$_POST['model'].'" , VModelYear="'.$_POST['modelyear'].'" , VCapacity1="'.(intval($_POST['capacity1']) ).'" , VCapacity2="'.(intval($_POST['capacity2']) ).'" ,
						 VDependent="'.$_POST['dependent'].'" , VServiceNo="'.$_POST['serviceno'].'" ,
						 VAmountType="'.$_POST['amounttype'].'" , VAmount="'.$_POST['amount'].'" , 
						 VTaxs="'.$_POST['taxs'].'" , VVoyageBegin="'.$_POST['voyagebegin'].'" , VVoyageEnd="'.$_POST['voyageend'].'" ,
						 Going="'.$_POST['going'].'" , GFTimeHours="'.$_POST['gftimehours'].'" ,
						 GFTimeMinutes="'.$_POST['gftimeminutes'].'" , GSTimeHours="'.$_POST['gstimehours'].'" , GSTimeMinutes="'.$_POST['gstimeminutes'].'" ,
						 GFDate="'.ConvertHtmlToMysqlDate($_POST['gfdate']).'" , GSDate="'.ConvertHtmlToMysqlDate($_POST['gsdate']).'" , GDistance="'.$_POST['gdistance'].'" , GDayMon="'.$_POST['gdaymon'].'" , GDayTue="'.$_POST['gdaytue'].'" , 
						 GDayWed="'.$_POST['gdaywed'].'" , GDayThu="'.$_POST['gdaythu'].'" ,
						 GDayFri="'.$_POST['gdayfri'].'" , GDaySat="'.$_POST['gdaysat'].'" ,
						 GDaySun="'.$_POST['gdaysun'].'" ,
						 `Returning`="'.$_POST['returning'].'" , RFTimeHours="'.$_POST['rftimehours'].'" ,
						 RFTimeMinutes="'.$_POST['rftimeminutes'].'" , RSTimeHours="'.$_POST['rstimehours'].'" , RSTimeMinutes="'.$_POST['rstimeminutes'].'" ,
						 RFDate="'.ConvertHtmlToMysqlDate($_POST['rfdate']).'" , RSDate="'.ConvertHtmlToMysqlDate($_POST['rsdate']).'" , RDistance="'.$_POST['rdistance'].'" , RDayMon="'.$_POST['rdaymon'].'" , RDayTue="'.$_POST['rdaytue'].'" , 
						 RDayWed="'.$_POST['rdaywed'].'" , RDayThu="'.$_POST['rdaythu'].'" ,
						 RDayFri="'.$_POST['rdayfri'].'" , RDaySat="'.$_POST['rdaysat'].'" ,
						 RDaySun="'.$_POST['rdaysun'].'" ,				 
						 VDescription="'.$_POST['description'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';
					//echo ' <br /> burası querysave '.$querysave.' <br />';
					ConnectDb();
					$Result = QueryDb($querysave);
					
		$error = 0;
		$message = "Olduğu yere kaydetme işlemi tamamlandı.";
	}
	else if(isset($_POST["tree"])  && isset($_POST["node"]) && isset($_POST["record"]))
	{
		if($_POST["tree"] == 0  || $_POST["node"] == 0)
		{
			$error = 1;
			$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
		}
		else
		{
			$date = date("Y-m-d");
			$time = date("H:m:s");
			if($_POST['gsdate'] == "" || $_POST['gsdate'] == "00.00.0000")$_POST['gsdate'] = "31.12.9999";
			if($_POST['rsdate'] == "" || $_POST['rsdate'] == "00.00.0000")$_POST['rsdate'] = "31.12.9999";

			$query =
					'INSERT INTO `Transport_Vehicle` (`ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `VNumberPlate` , `VMark` , `VModel` , `VModelYear` ,
					`VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , `VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense`, `VServiceNo` ,
					`VAmountType` , `VAmount` , `VTaxs`, `VVoyageBegin` , `VVoyageEnd` ,
					`Going` , `GFTimeHours` , `GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` ,
					`GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , `GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` ,
					`RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` ,
					`RDayFri` , `RDaySat` , `RDaySun` , `VDescription` , `Lock` ) 
					VALUES  ('
					.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.((-1) * $temptree).'",
					 "'.$tempnode.'", "'.$date.'", "'.$time.'","'.$_POST['numberplate'].'", "'.$_POST['mark'].'",
					 "'.$_POST['model'].'", "'.$_POST['modelyear'].'", "'.intval($_POST['capacity1']).'",
					 "'.intval($_POST['capacity2']).'", "'.$_POST['dependent'].'", "'.$_POST['name'].'", "'.$_POST['sirname'].'",
					 "'.$_POST['ssn'].'",
					 "'.$_POST['telephone'].'", "'.$_POST['drivinglicence'].'", "'.$_POST['checklicense'].'" ,"'.$_POST['serviceno'].'",
					 "'.$_POST['amounttype'].'", "'.$_POST['amount'].'", "'.$_POST['taxs'].'" ,"'.$_POST['voyagebegin'].'", "'.$_POST['voyageend'].'", 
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
			//echo ' <br /> burası '.$query;
			ConnectDb();
			$Result = QueryDb($query);
			$error = 0;
			$message = "Kayıt işlemi başarıyla tamamlandı.";
		}
	}
	else
	{
		$error = 2;
		$message = "Kayıt işlemi için organizasyon ve bölüm seçmelisiniz.";
	}
	
	$countindex = 0;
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
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle ".RecordIDGeneratorDe("B", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
             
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
                            <?php 
								$excluded = ["node", "SAVE", "SAVEAS"];

								foreach ($_POST as $k => $v) {
									if (!in_array($k, $excluded)) {
										$safeKey = htmlspecialchars((string)$k, ENT_QUOTES, 'UTF-8');
										$safeVal = htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
										echo '<input name="' . $safeKey . '" type="hidden" value="' . $safeVal . '" />' . "\n";
									}
								}

								unset($_SESSION["CACHE"]["record"]);
					  
						  ?>
                                <input name="Input" type="submit" value="&lt;&lt; Geri" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                              </form>
							  
						
						<?php }
						 ?>
						 
						 <?php
						  if($error == 0)
						  {
							$excluded = [
								"name", 
								"sirname", 
								"ssn", 
								"telephone", 
								"description", 
								"route", 
								"serviceno", 
								"drivinglicence", 
								"checklicense"
							];

							foreach ($_POST as $k => $v) {
								if (!in_array($k, $excluded)) {
									$_SESSION["CACHE"][$k] = $v;
								}
							}

							if(isset($_SESSION["CACHE"]["record"]))unset($_SESSION["CACHE"]["record"]);

								if($_POST['gsdate'] == "" || $_POST['gsdate'] == "00.00.0000")$_POST['gsdate'] = "31.12.9999";
								if($_POST['rsdate'] == "" || $_POST['rsdate'] == "00.00.0000")$_POST['rsdate'] = "31.12.9999";
								
								$query =
								'INSERT INTO `Transport_Vehicle` ( `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `VNumberPlate` , `VMark` , `VModel` , `VModelYear` ,
								`VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , `VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense`, `VServiceNo` ,
								`Going` , `GFTimeHours` , `GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` ,
								`GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , `GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` ,
								`RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` ,
								`RDayFri` , `RDaySat` , `RDaySun` , `VDescription` , `Lock` ) 
								VALUES  ('
								.'"'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.((-1) * intval($temptree)).'",
								 "'.$tempnode.'", "'.$date.'", "'.$time.'","'.$_POST['numberplate'].'", "'.$_POST['mark'].'",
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
							  
								if($_POST['recordid'] == 0)
								{
									$query = "select ID, VNumberPlate from Transport_Vehicle where (USERID='".$_SESSION['USRID']."' AND `Tree`='".((-1) * $temptree)."' AND 
									`Node`='".$tempnode."' AND 
									`Date`='".$date."' AND `Time`='".$time."' AND 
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