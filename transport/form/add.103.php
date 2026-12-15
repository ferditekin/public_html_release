<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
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
			if(!isset($_POST['department']))$_POST['department']=0;
			if(!isset($_POST['departmentno']))$_POST['departmentno']=0;
			if(!isset($_POST['returning']))$_POST['returning']=0;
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
			$querysaveas =
						'UPDATE Transport_Passenger set  ID="'.$_POST['recordid'].'" , 
						 UIN="'.$_SESSION['USRNM'].'" , Tree="'.((-1) * $temptree).'" , Node="'.$tempnode.'" , `Date`="'.$date.'" , `Time`="'.$time.'" , PName="'.$_POST['name'].'" , PSirname="'.$_POST['sirname'].'" ,
						 RName="'.$_POST['responsiblename'].'" , RSirname="'.$_POST['responsiblesirname'].'" , PStatus="'.$_POST['status'].'" , PDepartment="'.$_POST['department'].'" , PDepartmentNo="'.$_POST['departmentno'].'" , PBloodType="'.$_POST['bloodtype'].'" , PSSN="'.$_POST['ssn'].'" , PEmail="'.$_POST['email'].'" ,
						 PAddress="'.$_POST['address'].'" , PZipcode="'.$_POST['zipcode'].'" , PState="'.$_POST['state'].'" , PProvince="'.$_POST['province'].'" , PCity="'.$_POST['city'].'" ,
						 PAddress2="'.$_POST['address2'].'" , PZipcode2="'.$_POST['zipcode2'].'" , PState2="'.$_POST['state2'].'" , PProvince2="'.$_POST['province2'].'" , PCity2="'.$_POST['city2'].'" ,
						 PTelephone="'.$_POST['telephone'].'" ,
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
						 PPrice="'.$_POST['price'].'" , PInstalment="'.$_POST['instalment'].'" , PPaymentType="'.$_POST['paymenttype'].'" , PTaxs="'.$_POST['taxs'].'" ,
						 PDiscount="'.$_POST['discount'].'" , PDiscount2="'.$_POST['discountcash'].'" , PTotalPayment="'.$_POST['totalpayment'].'" , PDescription="'.$_POST['description'].'"
						 , PMediatorPortion="'.$_POST['mediatorportion'].'"
						 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
						';
						
						ConnectDb();
						$Result = QueryDb($querysaveas);
	
			$error = 0;
			$message = "Farklı kaydetme işlemi tamamlandı.";
		}
	}
	else if($_POST["record"] == "Save")
	{
			$querysave =
					'UPDATE Transport_Passenger set  ID="'.$_POST['recordid'].'" , 
					 UIN="'.$_SESSION['USRNM'].'" , `Date`="'.$date.'" , `Time`="'.$time.'" , PName="'.$_POST['name'].'" , PSirname="'.$_POST['sirname'].'" ,
					 RName="'.$_POST['responsiblename'].'" , RSirname="'.$_POST['responsiblesirname'].'" , PStatus="'.$_POST['status'].'" , PDepartment="'.$_POST['department'].'" , PDepartmentNo="'.$_POST['departmentno'].'" , PBloodType="'.$_POST['bloodtype'].'" , PSSN="'.$_POST['ssn'].'" , PEmail="'.$_POST['email'].'" ,
					 PAddress="'.$_POST['address'].'" , PZipcode="'.$_POST['zipcode'].'" , PState="'.$_POST['state'].'" , PProvince="'.$_POST['province'].'" , PCity="'.$_POST['city'].'" , 
					 PAddress2="'.$_POST['address2'].'" , PZipcode2="'.$_POST['zipcode2'].'" , PState2="'.$_POST['state2'].'" , PProvince2="'.$_POST['province2'].'" , PCity2="'.$_POST['city2'].'" ,
					 PTelephone="'.$_POST['telephone'].'" ,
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
					 PPrice="'.$_POST['price'].'" , PInstalment="'.$_POST['instalment'].'" , PPaymentType="'.$_POST['paymenttype'].'" , PTaxs="'.$_POST['taxs'].'" ,
					 PDiscount="'.$_POST['discount'].'" , PDiscount2="'.$_POST['discountcash'].'" , PTotalPayment="'.$_POST['totalpayment'].'" , PDescription="'.$_POST['description'].'"
					 , PMediatorPortion="'.$_POST['mediatorportion'].'"
					 WHERE ID="'.$_POST["recordid"].'" AND ORGID="'.$_SESSION['ORGID'].'"
					';
					
					//echo ' <br />burası '.$querysave.' <br /> ';
					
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
			$rand = rand(111111111,999999999);

			$query =
					'INSERT INTO `Transport_Passenger` ( `ID2`, `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , `PName` , `PSirname` ,
					`RName` , `RSirname` , `PStatus` , `PDepartment` , `PDepartmentNo` , `PBloodType` , `PSSN` , `PEmail` , `PAddress` , `PZipcode` , `PState` , `PProvince` , `PCity` , `PAddress2` , `PZipcode2` , `PState2` , `PProvince2` , `PCity2` ,
					`PTelephone` , `Going` , `GFTimeHours` ,
					`GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` ,
					`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , `RSDate` ,
					`RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `PPrice` , `PInstalment` , `PPaymentType` ,
					`PDiscount` , `PDiscount2` , `PTotalPayment` , `PTaxs` , `PDescription` , `PMediatorPortion` , `Lock` ) '
							. ' VALUES ('
					.'"'.$rand.'", "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.((-1) * $temptree).'", "'.$tempnode.'", 
					"'.$date.'", "'.$time.'","'.$_POST['name'].'", "'.$_POST['sirname'].'", "'.$_POST['responsiblename'].'", "'.$_POST['responsiblesirname'].'",
					 "'.$_POST['status'].'", "'.$_POST['department'].'", "'.$_POST['departmentno'].'", "'.$_POST['bloodtype'].'", "'.$_POST['ssn'].'", "'.$_POST['email'].'", 
					 "'.$_POST['address'].'", "'.$_POST['zipcode'].'", "'.$_POST['state'].'", "'.$_POST['province'].'", "'.$_POST['city'].'", 
					 "'.$_POST['address2'].'", "'.$_POST['zipcode2'].'", "'.$_POST['state2'].'", "'.$_POST['province2'].'", "'.$_POST['city2'].'", 
					 "'.$_POST['telephone'].'",
					 "'.$_POST['going'].'", "'.$_POST['gftimehours'].'", "'.$_POST['gftimeminutes'].'", "'.$_POST['gstimehours'].'", 
					 "'.$_POST['gstimeminutes'].'", "'.ConvertHtmlToMysqlDate($_POST['gfdate']).'", "'.ConvertHtmlToMysqlDate($_POST['gsdate']).'", 
					 "'.$_POST['gdistance'].'", "'.$_POST['gdaymon'].'", "'.$_POST['gdaytue'].'", "'.$_POST['gdaywed'].'", "'.$_POST['gdaythu'].'", 
					 "'.$_POST['gdayfri'].'", "'.$_POST['gdaysat'].'", "'.$_POST['gdaysun'].'",
					 "'.$_POST['returning'].'", "'.$_POST['rftimehours'].'", "'.$_POST['rftimeminutes'].'", "'.$_POST['rstimehours'].'", 
					 "'.$_POST['rstimeminutes'].'", "'.ConvertHtmlToMysqlDate($_POST['rfdate']).'", "'.ConvertHtmlToMysqlDate($_POST['rsdate']).'", 
					 "'.$_POST['rdistance'].'", "'.$_POST['rdaymon'].'", "'.$_POST['rdaytue'].'", "'.$_POST['rdaywed'].'", 
					 "'.$_POST['rdaythu'].'", "'.$_POST['rdayfri'].'", "'.$_POST['rdaysat'].'", "'.$_POST['rdaysun'].'",
					 "'.$_POST['price'].'", "'.$_POST['instalment'].'", "'.$_POST['paymenttype'].'", "'.$_POST['discount'].'", "'.$_POST['discountcash'].'", 
					 "'.$_POST['totalpayment'].'", "'.$_POST['taxs'].'", "'.$_POST['description'].'", "'.intval($_POST['mediatorportion']).'", "0"
					)
					';
//echo ' <br />burası '.$query; exit();
			ConnectDb();
			$Result = QueryDb($query);
			$error = 0;
			
			$duplicateidquery = 'update `Transport_Passenger` set ID2=ID where ID2="'.$rand.'" AND ORGID= "'.$_SESSION['ORGID'].'" AND
								USERID= "'.$_SESSION['USRID'].'" AND Tree="'.((-1) * $temptree).'" AND Node="'.$tempnode.'" AND
								`Date`="'.$date.'" AND `Time`="'.$time.'" AND PName="'.$_POST['name'].'" AND PSirname="'.$_POST['sirname'].'" AND
								RName="'.$_POST['responsiblename'].'" AND RSirname="'.$_POST['responsiblesirname'].'"';
			$Result = QueryDb($duplicateidquery);
			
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
              
            <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]." &gt;&gt;  "; if($_POST["recordid"] > 0)echo "Düzenle ".RecordIDGeneratorDe("C", $_POST["recordid"]); else echo "Yeni"; ?></strong></legend>
             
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
							/*
							  while (list($k,$v) = each($_POST))
							  {
								if($k != "name" && $k != "sirname" && $k != "ssn" && $k != "telephone" && $k != "description" && $k != "status" &&
								$k != "responsiblename" && $k != "responsiblesirname" && $k != "email" && $k != "address" && $k != "zipcode" && $k != "province" &&
								$k != "state" && $k != "city" && $k != "address2" && $k != "zipcode2" && $k != "province2" &&
								$k != "state2" && $k != "city2" && $k != "department" && $k != "departmentno" && $k != "email" && $k != "bloodtype")$_SESSION["CACHE"][$k] = $v;
							  }
							  unset($_SESSION["CACHE"]["record"]);
							*/

							$excluded = [
								"name", 
								"sirname", 
								"ssn", 
								"telephone", 
								"description", 
								"status", 
								"responsiblename",
								"responsiblesirname",
								"email",
								"address",
								"zipcode",
								"province",
								"state",
								"city",
								"address2",
								"zipcode2",
								"province2",
								"state2",
								"city2",
								"department",
								"departmentno",
								"bloodtype",
							];

							foreach ($_POST as $k => $v) {
								if (!in_array($k, $excluded)) {
									$_SESSION["CACHE"][$k] = $v;
								}
							}

							if(isset($_SESSION["CACHE"]["record"]))unset($_SESSION["CACHE"]["record"]);
							
								if($_POST['recordid'] == 0)
								{
									$query = "select ID, PName, PSirname from Transport_Passenger where (USERID='".$_SESSION['USRID']."' AND Tree='".((-1) * $temptree)."' AND 
									Node='".$tempnode."' AND 
									`Date`='".$date."' AND `Time`='".$time."' AND 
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
												<th><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 203)."&TREENUMBER=".$temptree."&NODENUMBER=".$tempnode."&MOVE=OK&ID=".$QuickResult["ID"]."'><img src='".$template."tree_node2.gif' width='16' height='16' border='0' title='Taşı &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' alt='Taşı &gt;&gt; ".$QuickResult["PName"]." ".$QuickResult["PSirname"]."' /></a></td>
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