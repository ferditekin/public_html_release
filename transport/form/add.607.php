<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	if(isset($_POST["query2"]))
	{
		if($_POST["query2"] == "")
		{
			$error = 1;
			$message = "Geçersiz kayıt.";
		}
		else
		{
			ConnectDb();
			
			$addok = 0;
			$addnot = 0;
			for($k = 0; $k < $_POST['querycount']; $k++)
			{
				$CTREE = $_POST['querytree'.($k+2)];
				$CNODE = $_POST['querynode'.($k+2)];
				$CNODENUMBER = $_POST['querynodenumber'.($k+2)];
				$CORG = $_POST['queryorg'.($k+2)];
				$CROUTE = $_POST['queryroute'.($k+2)];
				$CSERVICE = $_POST['queryservice'.($k+2)];
				$CPROC = $_POST['queryproc'.($k+2)];
				
				$tempstring = str_replace(" ", "_", $CTREE);
				$controlquery = "select * from Mtbf_Tree where Name like '".$tempstring."' AND User='".$_SESSION['USRID']."'";
				$controlresult = 0;
				$controlresult = FetchDb($controlquery);
				
				if($controlresult["Node"] != "")
				{
					$NTREE = $controlresult["Node"];
				}
				else
				{
					$tempstringtree = str_replace(" ", "_", $CTREE);
					$tempstring = str_replace(" ", "_", $CTREE);
					//if($CNODENUMBER != "")$tempnodenumber = $CNODENUMBER;
					//else $tempnodenumber = "";
					
					$temprand = rand(1000000000,9999999999);
					$controlquery = "insert into Mtbf_Tree (Name, User, MTBF) Values ('".$tempstring."', '".$_SESSION["USRID"]."', '".$temprand."')";
					$Result = 0;
					$Result = QueryDb($controlquery);
					$controlquery = "update Mtbf_Tree set Tree=-Node , Root=Node where (Tree='0' AND Root='0' AND Name='".$tempstring."' AND MTBF='".$temprand."')";
					$Result = 0;
					$Result = QueryDb($controlquery);
					$controlquery = "select * from Mtbf_Tree where Name = '".$tempstring."' AND User='".$_SESSION['USRID']."' AND MTBF='".$temprand."'";
					$controlresult = 0;
					$controlresult = FetchDb($controlquery);
					$NTREE = $controlresult["Node"];
				}
				
				$tempstring = str_replace(" ", "_", $CNODE);
				$tempstringnode = str_replace(" ", "_", $CNODE);
				
				if($tempstringnode != $tempstringtree)
				{
					$controlquery = "select * from Mtbf_Tree where (Name='".$tempstring."' AND (Tree = '".$NTREE."' OR Tree = '".(-1)*$NTREE."') AND User='".$_SESSION["USRID"]."')";
					$Row = 0;
					$Row = FetchDb($controlquery);
							
					if($Row["Name"] != $tempstring)
					{
						if($CNODENUMBER != "")$tempnodenumber = $CNODENUMBER;
						else $tempnodenumber = "";
						$controlquery = "insert into Mtbf_Tree (Tree, Root, Name, Number, User) values ('".$NTREE."','".$NTREE."','".$tempstring."', '".$tempnodenumber."', '".$_SESSION["USRID"]."')";
						$Result = 0;
						$Result = QueryDb($controlquery);
						$controlquery = "select * from Mtbf_Tree where (Name='".$tempstring."' AND Tree = '".$NTREE."' AND Root = '".$NTREE."' AND User='".$_SESSION["USRID"]."')";
						$controlresult = 0;
						$controlresult = FetchDb($controlquery);
						$NNODE = $controlresult["Node"];
					}
					else
					{
						$NNODE = $Row["Node"];
					}
				}
				else
				{
					$NNODE = $NTREE;
				}
				
				$tempstring = str_replace(" ", "_", $CSERVICE);
				$tempstringservice = str_replace(" ", "_", $CSERVICE);
				
				if($tempstringservice != $tempstringnode && $tempstringservice != "")
				{
					$controlquery = "select * from Mtbf_Tree where (Name='".$tempstring."' AND (Tree = '".$NTREE."' OR Tree = '".(-1)*$NTREE."') AND User='".$_SESSION["USRID"]."')";
					$Row = 0;
					$Row = FetchDb($controlquery);
							
					if($Row["Name"] != $tempstring)
					{
						if($CNODENUMBER != "")$tempnodenumber = $CNODENUMBER;
						else $tempnodenumber = "";
						$controlquery = "insert into Mtbf_Tree (Tree, Root, Name, Number, User) values ('".$NTREE."','".$NNODE."','".$tempstring."', '".$tempnodenumber."','".$_SESSION["USRID"]."')";
						$Result = 0;
						$Result = QueryDb($controlquery);
						$controlquery = "select * from Mtbf_Tree where (Name='".$tempstring."' AND Tree = '".$NTREE."' AND Root = '".$NNODE."' AND User='".$_SESSION["USRID"]."')";
						$controlresult = 0;
						$controlresult = FetchDb($controlquery);
						$NSERVICE = $controlresult["Node"];
					}
					else
					{
						$NSERVICE = $Row["Node"];
					}
				}
				else
				{
					$NSERVICE = $NNODE;
				}
				
				if($NTREE == $NSERVICE)$NTREE = (-1)*($NTREE);
				
				$date = date("Y-m-d");
				$time = date("H:m:s");
				
				$query = "select count(*) from `Transport_Vehicle` where (ORGID='".$_SESSION['ORGID']."' AND USERID='".$_SESSION['USRID']."' AND VDescription like '%".($k+2).":".$CPROC."%' AND VNumberPlate='".$_POST['querycontrol'.($k+2)]."')";
				$ResultCheck = FetchDb($query);
				
				$query = "select count(*) from `Transport_Organization` where ((Tree='".$NTREE."' OR Tree='".(-1*$NTREE)."') AND Node='".$NSERVICE."' AND OrganizationName='".$CORG."' AND ORoute='".$CROUTE."' AND ORGID='".$_SESSION['ORGID']."' AND USERID='".$_SESSION['USRID']."')";
				$ResultCheck2 = FetchDb($query);

				if($ResultCheck["count(*)"] == 0)
				{
					$queryn = str_replace("#", "'", $_POST['query'.($k+2)]);
					$query =
							'INSERT INTO `Transport_Vehicle` ( `ID` , `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
							`VNumberPlate` , `VMark` , `VModel` , `VModelYear` , `VCapacity1` , `VCapacity2` , `VDependent` , `VDName` , `VDSirname` , `VDSSN` , 
							`VDTelephone` , `VDDrivingLicence` , `VDTrafficLicense` , `VServiceNo` , 
							`VAmountType`, `VAmount`, `VTaxs`, `VVoyageBegin`, `VVoyageEnd`, 
							`Going` , `GFTimeHours` , `GFTimeMinutes` , `GSTimeHours` , `GSTimeMinutes` , `GFDate` , `GSDate` , `GDistance` , `GDayMon` , `GDayTue` , `GDayWed` , `GDayThu` , 
							`GDayFri` , `GDaySat` , `GDaySun` , `Returning` , `RFTimeHours` , `RFTimeMinutes` , `RSTimeHours` , `RSTimeMinutes` , `RFDate` , 
							`RSDate` , `RDistance` , `RDayMon` , `RDayTue` , `RDayWed` , `RDayThu` , `RDayFri` , `RDaySat` , `RDaySun` , `VDescription`) 
							VALUES  ('
							.'"", "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.$NTREE.'",
							 "'.$NSERVICE.'", "'.$date.'", "'.$time.'", '.$queryn;

					$Result = QueryDb($query);
					$addok++;
				}
				else
				{
					$addnot++;
				}

				if($ResultCheck2["count(*)"] == 0)
				{
					$query =
							'INSERT INTO `Transport_Organization` ( `ID` , `ORGID` , `USERID` , `UIN` , `Tree` , `Node` , `Date` , `Time` , 
							`OrganizationName` , `ORoute`) 
							VALUES  ('
							.'"", "'.$_SESSION['ORGID'].'", "'.$_SESSION['USRID'].'", "'.$_SESSION['USRNM'].'", "'.$NTREE.'",
							 "'.$NSERVICE.'", "'.$date.'", "'.$time.'", "'.$CORG.'", "'.$CROUTE.'")';
					$Result = QueryDb($query);
				}
			}
			$error = 0;
			$message = "Kayıt aktarma işlemi başarıyla tamamlandı.<br/>(Aktarılan kayıt sayısı ".$addok.", başarısız (yada mevcut) olan kayıt sayısı ".$addnot.")";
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

      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
          <td> 
              <fieldset>
			<legend><strong><?php echo $WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]; ?></strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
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
                            <input name="Input" type="submit" value="&lt;&lt; Geri" />
                            </form>
							<?php } ?>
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