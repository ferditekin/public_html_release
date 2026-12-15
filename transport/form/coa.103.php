<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
	require_once("include/PolimoreTennis.php");
?>
<?php
	global $template, $CMOUNT;
?>
<link rel="stylesheet" type="text/css" href="javascript/epoch_styles.css" />
<script type="text/javascript" src="javascript/epoch_classes.js"></script>
<script type="text/javascript">

var dp_cal,dp_cal2,dp_cal3,dp_cal3;
window.onload = function ()
{
	dp_cal  = new Epoch('epoch_popup','popup',document.getElementById('popup_container'));	
};
</script>
<script type="text/javascript">
var regiondb1 = new Object()
<?php
SelectCOATreeNodeBoxScript("regiondb1");
?>
function setCOA1(chooser) {
    var newElem;
    var where = (navigator.appName == "Microsoft Internet Explorer") ? -1 : null;
    var cityChooser = chooser.form.elements["coanode1"];
    while (cityChooser.options.length) {
        cityChooser.remove(0);
    }
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb1[choice];
    newElem = document.createElement("option");
    newElem.text = "Alt hesap türü seç...";
    newElem.value = "";
    cityChooser.add(newElem, where);
    if (choice != "") {
        for (var i = 0; i < db.length; i++) {
            newElem = document.createElement("option");
            newElem.text = db[i].text;
            newElem.value = db[i].value;
            cityChooser.add(newElem, where);
        }
    }
}
</script>
<script type="text/javascript">
var regiondb2 = new Object()
<?php
SelectCOATreeNodeBoxScript("regiondb2");
?>
function setCOA2(chooser) {
    var newElem;
    var where = (navigator.appName == "Microsoft Internet Explorer") ? -1 : null;
    var cityChooser = chooser.form.elements["coanode2"];
    while (cityChooser.options.length) {
        cityChooser.remove(0);
    }
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb1[choice];
    newElem = document.createElement("option");
    newElem.text = "Alt hesap türü seç...";
    newElem.value = "";
    cityChooser.add(newElem, where);
    if (choice != "") {
        for (var i = 0; i < db.length; i++) {
            newElem = document.createElement("option");
            newElem.text = db[i].text;
            newElem.value = db[i].value;
            cityChooser.add(newElem, where);
        }
    }
}
</script>
<?php
	$pesinattables1["OK"] = 0;
	$pesinattables2["OK"] = 0;
		$ID = 0;
		$error = 0;
		$check = 0;

		  if(isset($_POST["submitpesinatok"]))
		  {
		  	if(isset($_POST["paymenttype"]))
			{
				if($_POST["paymenttype"] == "0")
				{
					$check = 10;
					$message = "Hata: Ödeme türü seçmelisiniz.";
				}
				else
				{
					if(isset($_POST["coatree1"]) && isset($_POST["coanode1"]))
					{
						if($_POST["coatree1"] != 0 && $_POST["coanode1"] != 0)
						{
							$TreeNumber = $_POST["coatree1"];
							$NodeNumber = $_POST["coanode1"];
							$query = "select * from Transport_COA where Node='".(-1)*$TreeNumber."'";
							$ResultTree = FetchDb($query);
							$TreeName = $ResultTree["Name"];
							$TreeNumber = $ResultTree["Node"];
							$query = "select * from Transport_COA where Node='".$NodeNumber."'";
							$ResultTree = FetchDb($query);
							$NodeName = $ResultTree["Name"];
							$NodeNumber = $ResultTree["Node"];
						}
						else
						{
							$TreeName = "";
							$TreeNumber = 0;
							$NodeName = "";
							$NodeNumber = 0;
						}
					}
					else
					{
						$TreeName = "";
						$TreeNumber = 0;
						$NodeName = "";
						$NodeNumber = 0;
					}

					if(isset($_POST["companybankno"])) $CBNo = $_POST["companybankno"]; else $CBNo = 0; 
					
					if($_POST["description"] == "Aciklama...")$_POST["description"] = "";
					$str = "update Transport_Payment set Tree='".(-1)*$TreeNumber."', Node='".$NodeNumber."', TreeName='".$TreeName."', NodeName='".$NodeName."', PPaymentType='".$_POST["paymenttype"]."', CBNo='".$CBNo."', PDescription='".$_POST["description"]."', PAmount='".$_POST["amount"]."', PRDate='".ConvertHtmlToMysqlDate($_POST["date"])."', PNo='".$_POST["applyno"]."', UID='".$_SESSION["USRID"]."', PCheck='1' where (ID='".$_POST["id"]."' AND ORGID='".$_SESSION["ORGID"]."' AND PCheck='0')";
					ConnectDb();
					$Delete = QueryDb($str);
					$check = 0;
					$message = "Peşinat onaylandı.";
				}
			}
		  }

		  if(isset($_POST["submittaksit"]))
		  {
		  	if(isset($_POST["paymenttype"]))
			{
				if($_POST["paymenttype"] == "0")
				{
					$check = 11;
					$message = "Ödeme türü seçmelisiniz.";				
				}
				else if($_POST["amount"]  == "")
				{
					$check = 12;
					$message = "Ödeme miktarı girmelisiniz.";
				}
				else
				{
					if(isset($_POST["coatree1"]) && isset($_POST["coanode1"]))
					{
						if($_POST["coatree1"] != 0 && $_POST["coanode1"] != 0)
						{
							$TreeNumber = $_POST["coatree1"];
							$NodeNumber = $_POST["coanode1"];
							$query = "select * from Transport_COA where Node='".(-1)*$TreeNumber."'";
							$ResultTree = FetchDb($query);
							$TreeName = $ResultTree["Name"];
							$TreeNumber = $ResultTree["Node"];
							$query = "select * from Transport_COA where Node='".$NodeNumber."'";
							$ResultTree = FetchDb($query);
							$NodeName = $ResultTree["Name"];
							$NodeNumber = $ResultTree["Node"];
						}
						else
						{
							$TreeName = "";
							$TreeNumber = 0;
							$NodeName = "";
							$NodeNumber = 0;
						}
					}
					else
					{
						$TreeName = "";
						$TreeNumber = 0;
						$NodeName = "";
						$NodeNumber = 0;
					}				

					if(isset($_POST["companybankno"])) $CBNo = $_POST["companybankno"]; else $CBNo = 0;
				
					if($_POST["description"] == "Aciklama...")$_POST["description"] = "";
					$str = "update Transport_Payment set Tree='".(-1)*$TreeNumber."', Node='".$NodeNumber."', TreeName='".$TreeName."', NodeName='".$NodeName."', PPaymentType='".$_POST["paymenttype"]."', CBNo='".$CBNo."', PDescription='".$_POST["description"]."', PAmount='".$_POST["amount"]."', PRDate='".date("Y-m-d")."', UID='".$_SESSION["USRID"]."', PNo='".$_POST["applyno"]."', PCheck='1', PCancel='0' where (ID='".$_POST["id"]."' AND ORGID='".$_SESSION["ORGID"]."' AND PCheck='0' AND PCancel='0')";
					ConnectDb();
					$Delete = QueryDb($str);
					$check = 0;
					$message = "Taksit onaylandı.";
				}
			}
		  }

		  if(isset($_POST["submitmazeret"]))
		  {
		  	if($_POST["description"] == "Aciklama...")$_POST["description"] = "";
			if($_POST["amount"] == "")
			{
				$check = 13;
				$message = "Mazeret için miktar girmelisiniz.";
			}
			else if($_POST["description"] == "")
			{
				$check = 14;
				$message = "Mazeret için açıklama yazılması zorunludur.";
			}
		  	else
			{
				if(isset($_POST["coatree1"]) && isset($_POST["coanode1"]))
				{
					if($_POST["coatree1"] != 0 && $_POST["coanode1"] != 0)
					{
						$TreeNumber = $_POST["coatree1"];
						$NodeNumber = $_POST["coanode1"];
						$query = "select * from Transport_COA where Node='".(-1)*$TreeNumber."'";
						$ResultTree = FetchDb($query);
						$TreeName = $ResultTree["Name"];
						$TreeNumber = $ResultTree["Node"];
						$query = "select * from Transport_COA where Node='".$NodeNumber."'";
						$ResultTree = FetchDb($query);
						$NodeName = $ResultTree["Name"];
						$NodeNumber = $ResultTree["Node"];
					}
					else
					{
						$TreeName = "";
						$TreeNumber = 0;
						$NodeName = "";
						$NodeNumber = 0;
					}
				}
				else
				{
					$TreeName = "";
					$TreeNumber = 0;
					$NodeName = "";
					$NodeNumber = 0;
				}
				
				if(isset($_POST["amount"]))$PAmount = $_POST["amount"];
				else $PAmount = 0;
				$str = "update Transport_Payment set Tree='".(-1)*$TreeNumber."', Node='".$NodeNumber."', TreeName='".$TreeName."', NodeName='".$NodeName."', PPaymentType='".$_POST["paymenttype"]."', CBNo='".$_POST["companybankno"]."', PDescription='".$_POST["description"]."', PAmount='".$PAmount."', PRDate='".date("Y-m-d")."', UID='".$_SESSION["USRID"]."', PNo='".$_POST["applyno"]."', PCheck='0', PCancel='1' where (ID='".$_POST["id"]."' AND ORGID='".$_SESSION["ORGID"]."' AND PCheck='0' AND PCancel='0')";
				ConnectDb();
				$Delete = QueryDb($str);
				$check = 0;
				$message = "Mazeret onaylandı.";
			}
		  }

		  if(isset($_GET["ID"]) && isset($_POST["taksitiptal"]))
		  {
		  	// delete pesinat
		  	$str = "update Transport_Payment set Tree='0', Node='0', TreeName='', NodeName='', PPaymentType='', CBNo='', PRDate='0000-00-00', PDescription='', PAmount='0', UID='".$_SESSION["USRID"]."', PCheck='0', PCancel='0' where (ID='".$_POST["paymentid"]."' AND ORGID='".$_SESSION["ORGID"]."' AND (PCheck='1' OR PCancel='1'))";
			ConnectDb();
			$Cancel = QueryDb($str);
		  }
		  
		  if(isset($_GET["PID"]))
		  {
		  	$str = "delete from Transport_Payment where (PassengerID='".$_GET["PID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			ConnectDb();
			$Delete = QueryDb($str);
		  }
		  
		  if((isset($_GET["EDIT"]) && isset($_GET["ID"])) || isset($_GET["Bill"]) )
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$COUNT = $Result2["count(*)"];
		  }

		  //if($COUNT == 0)
		  {
			$name = $Result["PName"];
			$passengerid = $Result["ID"];
			$sirname = $Result["PSirname"];
			$responsiblename = $Result["RName"];
			$responsiblesirname = $Result["RSirname"];
			$address = $Result["PAddress"];
			$zipcode = $Result["PZipcode"];
			$state = $Result["PState"];
			$city = $Result["PCity"];
			$addressfull = $address." ".$zipcode." ".$state."/".$city;
			$addressfull2 = "";
			$tel1 = $Result["PTelephone"];
			if(isset($_POST["instalmentdate"]))
			{
				if($_POST["instalmentdate"] != "")
				{
					$gfdate = ConvertHtmlToMysqlDate($_POST["instalmentdate"]);
				}
				else
				{
					$gfdate = date("Y-m-d");
				}
			}
			else if($Result["GFDate"] != "0000-00-00" && $Result["Going"])$gfdate = $Result["GFDate"];
			else if($Result["RFDate"] != "0000-00-00" && $Result["Returning"])$gfdate = $Result["RFDate"];
			else $gfdate = date("Y-m-d");
			$instalmentdate = ConvertMysqlToHtmlDate($gfdate,".");
			$gfdate = ConvertHtmlToMysqlDate($instalmentdate);
			
			$telephone = $Result["PTelephone"];
			//$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
			$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
			$price = $price - ($Result["PDiscount2"]);
			$instalment = $Result["PInstalment"];
			$paymenttype = $Result["PPaymentType"];
			$taxs = $Result["PTaxs"];
			$date = date("Y-m-d");
			if($instalment<=0)
			{
				$mountprice = $price;
				$instalment = 1;
			}
			else
			{
				$mountprice = $price/$instalment;
			}

			$totaldiscount = ($Result["PPrice"] - $price);

			$paymenttype = $Result["PPaymentType"];
			$discount = $Result["PDiscount"];
			$totalpayment = $Result["PTotalPayment"];
			
			if($responsiblename != "")
			{
				$bname = $responsiblename;
				$bsirname = $responsiblesirname;
			}
			else
			{
				$bname = $name;
				$bsirname = $sirname;
			}
			
			$len = strlen($gfdate);
			$j = 0;
			$p = 0;
			$parse[0] = "";
			$parse[1] = "";
			$parse[2] = "";
			while ($j < $len)
			{
				//print_r($gfdate); exit();
				if($gfdate[$j] != "-")
				{
					$parse[$p] .= $gfdate[$j];
				}
				else
				{
					$p++;
				}
				$j++;
			}
			
			$year = $parse[0];
			$yearlen = strlen($year);
			if($yearlen < 4)
			{
				$yearnow = date("Y");
				$year = substr($yearnow, 0, (4-$yearlen)).$year;
			}
			
			$mount = $parse[1];
			$day = $parse[2];
			
			$pesinat = $Result["PTotalPayment"];
		  }

		  if(isset($_POST["Bill"]) && $COUNT == 0)
		  {
			  $bankname = $_POST["bankname"];
			  $cardno = Backhand("".$Result["ID"]."", $_POST["cardno"]);
			  $cardno = base64_encode($cardno);
			  $validdate = Backhand("".$Result["ID"]."", $_POST["validdate"]);
			  $validdate = base64_encode($validdate);
			  $cardtype = $_POST["cardtype"];
			  $securityno = Backhand("".$Result["ID"]."", $_POST["securityno"]);
			  $securityno = base64_encode($securityno);
			  $taxsno = $_POST["taxsno"];
			  $addressfull = $_POST["addressfull"];
			  $addressfull2 = $_POST["addressfull2"];
			  $telephone1 = $_POST["tel1"];
			  $telephone2 = $_POST["tel2"];
			  $telephone3 = $_POST["tel3"];
			  $bname2 = $_POST["bname2"];
			  $bsirname2 = $_POST["bsirname2"];
			  if($_POST["bname"] != "")$bname = $_POST["bname"];
			  if($_POST["bsirname"] != "")$bsirname = $_POST["bsirname"];
			  
			  $check = 0;
			  $moneycheck = 0.0;
			  $moneycheck = $Result["PTotalPayment"];
			  for($i=1; $i<=$Result["PInstalment"]; $i++)
			  {
				 if($_POST["orderno"][$i] == "")
				 {
					$check++;
				 }
				 $moneycheck += ($_POST["mountno"][$i]);
			  }
			  
			  $check = 0;
			  if($check > 0)
			  {
				$message = $Result["PPaymentType"]." numaraları (Onay No) boş geçilemez.";
				$error = 1;
			  }

			  $moneycheck2 = 0.0;

			  //$moneycheck2 = ($Result["PPrice"] - ($Result["PPrice"] * (($Result["PDiscount"]/100))));
			  $moneycheck2 = ($Result["PPrice"] - ($Result["PPrice"] * (($Result["PDiscount"]/100))));
			  $moneycheck2 = $moneycheck2 - $Result["PDiscount2"];
			  $moneycheck2 = (number_format($moneycheck2,2,'.',''));
			  $moneycheck =  (number_format($moneycheck,2,'.',''));
			  $a = round($moneycheck, 10);
			  $b = round($moneycheck2, 10);
			  
			  if($a > $b)
			  {
			  	$check = 1;
				$message = "Taksit miktarları ile toplam ödenecek miktar arasında fark var. Taksit toplamı, ödeme miktarından ".($a-$b)." ".$_LANG["MoneyUnit"]." daha büyük";
			  }			
			  if($a < $b)
			  {
			  	$check = 2;
				$message = "Taksit miktarları ile toplam ödenecek miktar arasında fark var. Odenecek miktar, taksit toplamindan ".($b-$a)." ".$_LANG["MoneyUnit"]." daha büyük";
			  }  

			  if($check == 0)
			  {
				
				$query = "";
				$artan = ($price - (number_format($mountprice,2,'.','')*10));
				for($i=1;$i<=$instalment;$i++)
				{
					if($pesinat >= $mountprice)
					{
						$mp = 0;
						$pesinat = $pesinat - $mountprice;
					}
					else if($pesinat > 0)
					{
						if($artan != 0)
						{
							$mp = $mountprice - $pesinat + $artan;
						}
						else $mp = $mountprice - $pesinat;
						$pesinat = 0;
					}
					else $mp = $mountprice;
					
					
					$modyear = ($year % 4);
					$day = ((int)$day + 0);
					$mount = ((int)$mount + 0);

					if($day > $CMOUNT[$modyear][$mount])$tempday = $CMOUNT[$modyear][$mount];
					else $tempday = $day;
					
					$query1 = 
					"
						INSERT INTO `Transport_Payment` ( `PRType` , `PassengerID` , `UID` , `ORGID` , `POrder` , `PNo` , `PCheck` , `PCancel` , `PName` , `PSirname` , `PName2` , `PSirname2` , `PDate` , `PBName` , `PBNo` , `PCardType` , `PBValidDate` , `PBSecurityCode` , `CBName` , `CBNo` ,  `PPayment` , `PAmount` , `PTaxs` , `PTaxsNo`, `PAddress`, `PAddress2`, `PTelephone1`, `PTelephone2`, `PTelephone3`, `PDescription` , `Lock` ) 
						VALUES (
						'".$paymenttype."', '".$passengerid."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$i."', '".$_POST["orderno"][$i]."', '0', '0', '".$bname."', '".$bsirname."', '".$bname2."', '".$bsirname2."', '".$year."-".$mount."-".$tempday."', '".$bankname."', 
						\"".$cardno."\", '".$cardtype."', \"".$validdate."\", \"".$securityno."\", '', '', '".$_POST["mountno"][$i]."', '0', '".$taxs."', '".$taxsno."', '".$addressfull."', '".$addressfull2."', '".$telephone1."', '".$telephone2."', '".$telephone3."', '', '0'
						)
					";

					$Result3 = QueryDb($query1);
					$query .= $query1;
					
					if($mount == 12)
					{
						$mount = 1;
						$year++;
					}
					else
					{
						$mount++;
					}
					
				}
					$query1 = 
					"
						INSERT INTO `Transport_Payment` ( `PRType` , `PRDate` , `PassengerID` , `UID` , `ORGID` , `POrder` , `PNo` , `PCheck` , `PCancel` , `PName` , `PSirname` , `PName2` , `PSirname2` , `PDate` , `PBName` , `PBNo` , `PCardType` , `PBValidDate` , `PBSecurityCode` , `CBName` , `CBNo` ,  `PPayment` , `PAmount` , `PTaxs` , `PTaxsNo`, `PAddress`, `PAddress2`, `PTelephone1`, `PTelephone2`, `PTelephone3`, `PDescription` , `Lock` ) 
						VALUES (
						'".$paymenttype."', '".$date."', '".$passengerid."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '0', '', '0', '0', '".$bname."', '".$bsirname."', '".$bname2."', '".$bsirname2."', '".$date."', '".$bankname."', 
						'".$cardno."', '".$cardtype."', '".$validdate."', '".$securityno."', '', '', '".$Result["PTotalPayment"]."', '0', '".$taxs."', '".$taxsno."', '".$addressfull."', '".$addressfull2."', '".$telephone1."', '".$telephone2."', '".$telephone3."', '', '0'
						)
					";
					
				$Result3 = QueryDb($query1);
				$query .= $query1;
			  }
		  }		  

		  if((isset($_GET["EDIT"]) && isset($_GET["ID"])) || isset($_GET["Bill"]) )
		  {
		  	$str = "select * from Transport_Passenger where (ID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
			$str2 = "select count(*) from Transport_Payment where PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."'";
			ConnectDb();
			$Result = FetchDb($str);
			$ID = $Result["ID"];
			$Result2 = FetchDb($str2);
			$COUNT = $Result2["count(*)"];
		  }
		  
		  if($COUNT == 0)
		  {
		  
			  if($COUNT == 0)
			  {

				$name = $Result["PName"];
				$passengerid = $Result["ID"];
				$sirname = $Result["PSirname"];
				$responsiblename = $Result["RName"];
				$responsiblesirname = $Result["RSirname"];
				$address = $Result["PAddress"];
				$zipcode = $Result["PZipcode"];
				$state = $Result["PState"];
				$city = $Result["PCity"];
				if(isset($_POST["instalmentdate"])) $gfdate = ConvertHtmlToMysqlDate($_POST["instalmentdate"]);
				else if($Result["GFDate"] != "0000-00-00" && $Result["Going"])$gfdate = $Result["GFDate"];
				else if($Result["RFDate"] != "0000-00-00" && $Result["Returning"])$gfdate = $Result["RFDate"];
				else $gfdate = date("y-m-d");
				$instalmentdate = ConvertMysqlToHtmlDate($gfdate,".");
				$telephone = $Result["PTelephone"];
				//$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
				$price = $Result["PPrice"] - ($Result["PPrice"]*$Result["PDiscount"]/100);
				$price = $price - ($Result["PDiscount2"]);
				$pricekdv = $price;
				$instalment = $Result["PInstalment"];
				$paymenttype = $Result["PPaymentType"];
				$taxs = $Result["PTaxs"];
				$date = date("Y-m-d");
				if($instalment<=0)
				{
					$mountprice = $pricekdv;
					$instalment = 1;
				}
				else
				{
					$mountprice = $pricekdv/$instalment;
					$mountprice = number_format(($mountprice),0,'.','');
					$mountprice2 =  $pricekdv - ($mountprice * $instalment);
				}
	
				$toplam = ($pricekdv);
				$toplamkdv = $pricekdv - ($pricekdv / (1 + ($Result["PTaxs"]/100)));
				//$totaldiscount = ($Result["PPrice"] * ($Result["PDiscount"] / 100));
				$totaldiscount = ($Result["PPrice"] * ($Result["PDiscount"] / 100));
				$totaldiscount = $totaldiscount + $Result["PDiscount2"];
				$indirimlitutar = ($price - $toplamkdv);
	
				$paymenttype = $Result["PPaymentType"];
				$discount = $Result["PDiscount"];
				$totalpayment = $Result["PTotalPayment"];
				
				if($responsiblename != "")
				{
					$bname = $responsiblename;
					$bsirname = $responsiblesirname;
				}
				else
				{
					$bname = $name;
					$bsirname = $sirname;
				}
				
				$len = strlen($gfdate);
				$j = 0;
				$p = 0;
				$parse[0] = "";
				$parse[1] = "";
				$parse[2] = "";
				while ($j < $len)
				{
					if($gfdate[$j] != "-")
					{
						$parse[$p] .= $gfdate[$j];
					}
					else
					{
						$p++;
					}
					$j++;
				}
				
				$year = $parse[0];
				$mount = $parse[1];
				$day = $parse[2];
				
				$pesinat = $Result["PTotalPayment"];
			  }
		}
		else
		{
			$str = "select * from Transport_Payment where (PassengerID='".$_GET["ID"]."' AND ORGID='".$_SESSION["ORGID"]."') order by POrder";
			ConnectDb();
			$Result4 = FetchDb2($str);
		}
		
		if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
						OR $_SESSION["USERLEVEL"] == "Passenger" 
						OR $_SESSION["USERLEVEL"] == "All"
						OR $_SESSION["USERLEVEL"] == "All+Personnel"
						OR $_SESSION["USERLEVEL"] == "All+Management"))
		{
			$str = "select * from Transport_Passenger where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"];
			ConnectDb();
			$ResultControl = FetchDb($str);
		}
		else
		{
			$str = "select * from Transport_Passenger where (ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND USERID = ".$_SESSION["USRID"].")";
			ConnectDb();
			$ResultControl = FetchDb($str);
		}
		
		if($ResultControl["ID"] > 0)
		{
			$coacontrol = 1;
		}
		else
		{
			$coacontrol = 0;
		}

?>

<?php
if($COUNT == 0 AND $coacontrol 

)
{ // first bill order form
?>
<form action="<?php echo 'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&COA=OK&EDIT=OK&ID='.$_GET["ID"]; ?>#MESSAGE" method="POST" name="bill.l.1" id="bill.1.1">
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong>Taksit Onayla (<?php echo $Result["PName"]." ".$Result["PSirname"]." / ".$Result["PPaymentType"]." / ".RecordIDGeneratorDe("C", $Result["ID"]); ?>)</strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr> 
                        <td>				
                          <table width="100%" border="0" cellpadding="0" cellspacing="0">
                            <tr> 
                              <td> 
								<?php
								echo "<table border='0' width='100%'>";
								echo "<tr>";
								echo "<td colspan='6' class='td3'>Peşinat Bilgileri</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Toplam Pesinat</td>";
								echo "<td colspan='5' align='right' class='td4'>".$Result["PTotalPayment"]." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td colspan='6' class='td3'>Taksit Bilgileri</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Taksit Sayısı</td>";
								echo "<td class='td1'>Ödeme Tarihi</td>";
								echo "<td class='td1'>Onay No</td>";
								echo "<td class='td1'>Ödemeyi Yapacak Kişi</td>";
								echo "<td class='td1'>Ödeme Tutarı</td>";
								echo "<td class='td1'>Açıklama</td>";
								echo "</tr>";
								for($i=1;$i<=$instalment;$i++)
								{
									if($pesinat >= $mountprice)
									{
										$mp = 0;
										$pesinat = $pesinat - $mountprice;
									}
									else if($pesinat > 0)
									{
										$mp = $mountprice - $pesinat;
										$pesinat = 0;
									}
									else
									{
										$mp = $mountprice;
									}
									
									echo "<tr>";
									echo "<td class='td1'>".$i.". Taksit</td>";
									echo "<td class='td4'>".$day.".".$mount.".".$year."</td>";
									echo "<td class='td4'><input name='orderno[".$i."]' type='text' size='10' maxlength='15' /></td>";
									echo "<td class='td4'>".$bname." ".$bsirname."</td>";
									if($i==$instalment){ $mp += $mountprice2; $mp = number_format(($mp),2,'.',''); }
									else $mp = number_format(($mp),2,'.','');
									echo "<td class='td4'><input name='mountno[".$i."]' type='text' value='".$mp."' size='10' maxlength='15' />"." ".$_LANG["MoneyUnit"]." </td>";
									echo "<td class='td4'>-</td>"; 
									echo "</tr>";
									
									if($mount == 12)
									{
										$mount = 1;
										$year++;
									}
									else
									{
										$mount++;
									}
								}

								$toplam = ($pricekdv);
								$toplamkdv = $pricekdv - ($pricekdv / (1 + ($Result["PTaxs"]/100)));
								//$totaldiscount = ($Result["PPrice"] * ($Result["PDiscount"] / 100));
								$totaldiscount = ($Result["PPrice"] * ($Result["PDiscount"] / 100));
								$totaldiscount = $totaldiscount + $Result["PDiscount2"];
								$indirimlitutar = ($price - $toplamkdv);

								echo "<td colspan='6' class='td3'>Ödeme Bilgileri</td>";
								echo "<tr>";
								echo "<td class='td1'>Odenen</td>";
								echo "<td colspan='5' align='right' class='td4'>".$Result["PTotalPayment"]." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Kalan</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format(($pricekdv - $Result["PTotalPayment"]),2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td colspan='6' class='td3'>FATURA</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Toplam Tutar</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format($Result["PPrice"],2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>İndirimler</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format($totaldiscount,2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>İndirimli Tutar</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format($indirimlitutar,2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Kdv %".$Result["PTaxs"]."</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format($toplamkdv,2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>FATURA TOPLAMI</td>";
								echo "<td colspan='5' align='right' class='td4'>".number_format($pricekdv,2,'.','')." ".$_LANG["MoneyUnit"]."</td>";
								echo "</tr>";
								echo "</tr>";
								echo "<tr>";
								echo "<td colspan='6' class='td3'>Fatura İsim Bilgileri</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Taksit Baslangic Tarihi</td>";
								if(isset($_POST["instalmentdate"]))echo "<td colspan='2' align='left' class='td4'><input id='popup_container' name='instalmentdate' type='text' value='".$_POST["instalmentdate"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input id='popup_container' name='instalmentdate' type='text' value='".$instalmentdate."' /></td>";
								echo "<td class='td1'>Bank Adi</td>";
								if(isset($_POST["bankname"]))echo "<td colspan='2' align='left' class='td4'><input name='bankname' type='text' value='".$_POST["bankname"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='bankname' type='text' value='' /></td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Isim</td>";
								if(isset($_POST["bname"]))echo "<td colspan='2' align='left' class='td4'><input name='bname' type='text' value='".$_POST["bname"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='bname' type='text' value='".$bname."' /></td>";
								echo "<td class='td1'>Hesap No</td>";
								if(isset($_POST["cardno"]))echo "<td colspan='2' align='left' class='td4'><input name='cardno' type='text' value='".$_POST["cardno"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='cardno' type='text' value='' /></td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>Soyisim</td>";
								if(isset($_POST["bsirname"]))echo "<td colspan='2' align='left' class='td4'><input name='bsirname' type='text' value='".$_POST["bsirname"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='bsirname' type='text' value='".$bsirname."' /></td>";
								echo "<td class='td1'>S.K. Tarihi</td>";
								if(isset($_POST["validdate"]))echo "<td colspan='2' align='left' class='td4'><input name='validdate' type='text' value='".$_POST["validdate"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='validdate' type='text' value='' /></td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>VD/No</td>";
								if(isset($_POST["taxsno"]))echo "<td colspan='2' align='left' class='td4'><input name='taxsno' type='text' value='".$_POST["taxsno"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='taxsno' type='text' value='' /></td>";
								echo "<td class='td1'>Guvenlik No</td>";
								if(isset($_POST["securityno"]))echo "<td colspan='2' align='left' class='td4'><input name='securityno' type='text' value='".$_POST["securityno"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='securityno' type='text' value='' /></td>";
								echo "</tr>";
								
								echo "<tr>";
								echo "<td class='td1'>Cep Telefonu</td>";
								if(isset($_POST["tel3"]))echo "<td colspan='2' align='left' class='td4'><input name='tel3' type='text' value='".$_POST["tel3"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='tel3' type='text' value='' /></td>";
								echo "<td class='td1'>Kart Cinsi</td>";
								if(isset($_POST["cardtype"]))
								{
									echo "<td colspan='2' align='left' class='td4'>";
									if($_POST["cardtype"] == 1)echo "<input name='cardtype' type='radio' value='1' checked> Visa, ";
									else echo "<input name='cardtype' type='radio' value='1'> Visa, ";
									if($_POST["cardtype"] == 2)echo "<input name='cardtype' type='radio' value='2' checked> Eurocard,";
									else echo "<input name='cardtype' type='radio' value='2'> Eurocard,";
									if($_POST["cardtype"] == 3)echo "<input name='cardtype' type='radio' value='3' checked> Mastercard";
									else echo "<input name='cardtype' type='radio' value='3'> Mastercard";
									echo "</td>";
								}
								else
								{
									echo "<td colspan='2' align='left' class='td4'>";
									echo "<input name='cardtype' type='radio' value='1' checked> Visa, ";
									echo "<input name='cardtype' type='radio' value='2'> Eurocard,";
									echo "<input name='cardtype' type='radio' value='3'> Mastercard";
									echo "</td>";
								}
								echo "</tr>";								
								
								echo "<tr>";
								echo "<td class='td1'>Ev Addresi</td>";
								if(isset($_POST["addressfull"]))echo "<td colspan='5' align='left' class='td4'><input name='addressfull' size='70' type='text' value='".$_POST["addressfull"]."' /></td>";
								else
								{ 
									echo "<td colspan='5' align='left' class='td4'><input name='addressfull' size='70' type='text' value='".$addressfull."' /></td>";
								}
								echo "</tr>";
								echo "<tr>";
								echo "<td class='td1'>İş Addresi</td>";
								if(isset($_POST["addressfull2"]))echo "<td colspan='5' align='left' class='td4'><input name='addressfull2' size='70' type='text' value='".$_POST["addressfull2"]."' /></td>";
								else
								{ 
									echo "<td colspan='5' align='left' class='td4'><input name='addressfull2' size='70' type='text' value='".$addressfull2."' /></td>";
								}
								
								echo "<tr>";
								echo "<td class='td1'>Ev Telefonu</td>";
								if(isset($_POST["tel1"]))echo "<td colspan='2' align='left' class='td4'><input name='tel1' type='text' value='".$_POST["tel1"]."' /></td>";
								else if(isset($tel1))echo "<td colspan='2' align='left' class='td4'><input name='tel1' type='text' value='".$tel1."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='tel1' type='text' value='' /></td>";
								echo "<td class='td1'>İş Telefonu</td>";
								if(isset($_POST["tel2"]))echo "<td colspan='2' align='left' class='td4'><input name='tel2' type='text' value='".$_POST["tel2"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='tel2' type='text' value='' /></td>";
								echo "</tr>";								

								echo "<tr>";
								echo "<td class='td1'>Ek Kart Sahibinin Adi</td>";
								if(isset($_POST["bname2"]))echo "<td colspan='2' align='left' class='td4'><input name='bname2' type='text' value='".$_POST["bname2"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='bname2' type='text' value='' /></td>";
								echo "<td class='td1'>Ek Kart Sahibinin Soyadı</td>";
								if(isset($_POST["bsirname2"]))echo "<td colspan='2' align='left' class='td4'><input name='bsirname2' type='text' value='".$_POST["bsirname2"]."' /></td>";
								else echo "<td colspan='2' align='left' class='td4'><input name='bsirname2' type='text' value='' /></td>";
								echo "</tr>";	

								echo "</tr>";
								echo "<tr>";
								echo "<td colspan='6' align='center' class='td1'>
								<input name='Bill' type='submit' value='Taksit Onayla' />
								</td>";
								echo "</tr>";
								
								if(isset($check))
								{
									if($check > 0)
									{
										echo "<tr>";
										echo "<td colspan='6' align='center' class='td1'>
										<a name='MESSAGE'>".$message."</a>
										</td>";
										echo "</tr>";
									}
									else if(isset($message) && $message != "")
									{
										if(!isset($message))$message = "";
										echo "<tr>";
										echo "<td colspan='6' align='center' class='td1'>
										<a name='MESSAGE'>".$message."</a>
										</td>";
										echo "</tr>";
									}
								}
								
								echo "</table>";
								?>
                              </td>
                            </tr>
                          </table>
                          
						</td>
					</tr>
				  </table>
						</td>
					</tr>
				  </table>
				  </fieldset>
			</td>
        </tr>
      </table>
</form>
<?php
} // first bill order form
else if($coacontrol)
{// second bill order form
?>
<?php $taksittables = "";
            $taksittables .= '<table width="100%" border="0" cellpadding="0" cellspacing="0">';
              $taksittables .= '<tr>'; 
                $taksittables .= '<td>';
                  $taksittables .= '<table width="100%" border="0" cellspacing="0" cellpadding="0">';
                      $taksittables .= '<tr>'; 
                        $taksittables .= '<td>';				
                          $taksittables .= '<table width="100%" border="0" cellpadding="0" cellspacing="0">';
                            $taksittables .= '<tr>'; 
                              $taksittables .= '<td valign="top">'; 

								if($Result4[0]["PCheck"])
								{
									$odenen = $Result4[0]["PPayment"];
									$kalan = $Result4[0]["PPayment"] - $Result4[0]["PAmount"];
								}
								else
								{
									$odenen = 0;
									$kalan = 0;
								}
								$kalan = 0;
								$toplam = 0;
								$yenitoplam = $Result4[0]["PPayment"];
								
								$taksittables .= "<table border='0' cellpadding='0' cellspacing='1' width='100%'>";
								$taksittables .= "<tr>";
								$taksittables .= "<td colspan='13' class='td3'>Peşinat Bilgileri</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Peşinat</td>";
								$taksittables .= "<td class='td1' colspan='3'>Ödeme Tarihi</td>";
								$taksittables .= "<td colspan='2' class='td1'>Ödenen Tutar</td>";
								$taksittables .= "<td class='td1'>Ödeme Şekli</td>";
								$taksittables .= "<td class='td1' colspan='3'>Detay</td>";
								$taksittables .= "<td colspan='2' class='td1'>Peşinat Ödeme</td>";
								$taksittables .= "<td class='td1'>İptal</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Toplam Pesinat</td>";
								$taksittables .= "<td align='left' class='td4' colspan='3'>".date("d.m.Y")."</td>";
								if($Result4[0]["PCheck"])$taksittables .= "<td colspan='2' align='right' class='td4'>".$Result4[0]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
								else $taksittables .= "<td colspan='2' align='right' class='attension1'>".$Result4[0]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
								if(!$Result4[0]["PCheck"])
								{
									$taksittables .= "<td align='right' class='td4'>";
									$taksittables .= "</td>";
									$pesinattables1["Date"] = date("d.m.Y");
									$pesinattables1["Name"] = $bname." ".$bsirname;
									$pesinattables1["PPayment"] = $Result4[0]["PPayment"];
									$pesinattables1["CoaNode"] = '<select name="coanode1">
                                        <option value="0" selected >Alt hesap 
                                        türü seç...</option>
                                      </select>';
									$pesinattables1["Description"] = "Açıklama...";
									$pesinattables1["PName"] = $Result4[0]["PName"];
									$pesinattables1["PSirname"] = $Result4[0]["PSirname"];
									$pesinattables1["PPayment"] = $Result4[0]["PPayment"];
									$pesinattables1["ID"] = $Result4[0]["ID"];
									$pesinattables1["Description"] = "Açıklama...";
									$pesinattables1["OK"] = 1;
								}
								else
								{
									$pesinattables1["OK"] = 0;
									$taksittables .= "<td align='right' class='td4'>".$Result4[0]["PPaymentType"]."</td>";
								}

								if(!$Result4[0]["PCheck"])
								{
									$taksittables .= "<td align='right' class='td4' colspan='3'></td>";
								}
								else
								{
									$detaylibilgi = "Açıklama: ".$Result4[0]["PDescription"]." \nÖdemeyi Yapan: ".$bname." ".$bsirname." \nHesap Planı: ".$Result4[0]["TreeName"]." \nHesap Türü: ".$Result4[0]["NodeName"]." \nOnay No: ".$Result4[0]["PNo"];
									$taksittables .= "<td align='right' class='td4' colspan='3'><img src='".$template."page_white_text.gif' title='".$detaylibilgi."' alt='".$detaylibilgi."' /></td>";
								}
								if(!$Result4[0]["PCheck"])
								{
									$taksittables .= "<td colspan='2' align='center' class='td4'> - </td>";
								}
								else
								{
									$taksittables .= "<td colspan='2' align='center' class='td4'> + </td>";
								}
								
								if($Result4[0]["PCheck"] && !$Result4[1]["PCheck"] && !$Result4[0]["PCancel"])
								{
									if(($_SESSION["USRID"] == $_SESSION["ORGID"]))
									{
										
										$taksittables .= "<td align='center' class='td4'>";
										$taksittables .= "<table border='0' cellpadding='0' cellspacing='0'><tr><td>";
										$taksittables .= "<form style='margin: 0px;' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&DELETE=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.1' id='bill.1.1'>";
										$taksittables .= "<input name='taksitiptal' type='submit' value='İşlem\n İptal' />";
										$taksittables .= "<input name='passengerid' type='hidden' value='".$_GET["ID"]."' />";
										$taksittables .= "<input name='paymentid' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "</form>";
										$taksittables .= "</td><td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='1' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Tahsilat\n Fişi' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "<td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='2' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Mahsup\n Fişi' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "<td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA2=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='3' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Fatura\n ' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "</tr></table>";
										$taksittables .= "</td>";
									}
									else
									{
										$taksittables .= "<td align='center' class='td4'>";
										$taksittables .= "<table border='0' cellpadding='0' cellspacing='0'><tr><td>";
										$taksittables .= "<form style='margin: 0px;' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&DELETE=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.1' id='bill.1.1'>";
										$taksittables .= "<input name='taksitiptal' type='submit' value='İşlem\n İptal' />";
										$taksittables .= "<input name='passengerid' type='hidden' value='".$_GET["ID"]."' />";
										$taksittables .= "<input name='paymentid' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "</form>";
										$taksittables .= "</td><td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='1' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Tahsilat\n Fişi' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "<td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='2' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Mahsup\n Fişi' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "<td>";
										$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA2=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
										$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[0]["ID"]."' />";
										$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[0]["PassengerID"]."' />";
										$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
										$taksittables .= "<input name='Type' type='hidden' value='3' />";
										$taksittables .= "<input name='odememakbuzu' type='submit' value='Fatura\n ' /></form>";
										$taksittables .= "</td>";
										$taksittables .= "</tr></table>";
										$taksittables .= "</td>";
									}
								}
								else
								{
									$taksittables .= "<td align='center' class='td4'> - </td>";
								}
								
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td colspan='13' class='td3'>Taksit Bilgileri</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Taksit Sayısı</td>";
								$taksittables .= "<td class='td1' colspan='3'>Ödeme Tarihi</td>";
								$taksittables .= "<td class='td1'>Ödeme Tutarı</td>";
								$taksittables .= "<td class='td1'>Ödenen Tutar</td>";
								$taksittables .= "<td class='td1'>Ödeme Şekli</td>";
								$taksittables .= "<td class='td1' colspan='3'>Detay</td>";
								$taksittables .= "<td class='td1'>Taksit Ödeme</td>";
								$taksittables .= "<td class='td1'>Mazeret Göster</td>";
								$taksittables .= "<td class='td1'>İptal</td>";
								$taksittables .= "</tr>";
								$taksitsirasi = 0;
								$tarihigecmis = "";
								$thismount = date("m");
								$thisyear = date("Y");
								$thisday = date("d");
								for($i=1;$i<$Result4[0]["_count"];$i++)
								{
									$thisdate = ConvertMysqlTodmY($Result4[$i]["PDate"]);
									if($thisyear > $thisdate["Y"] && $Result4[$i]["PPayment"] > $Result4[$i]["PAmount"] && $Result4[$i]["PCancel"] != 1)
									{
										$tarihigecmis .= "[".$i.". Taksit: ".($Result4[$i]["PPayment"] - $Result4[$i]["PAmount"])."] ";
									}
									else if($thisdate["Y"] == $thisyear && $thismount > $thisdate["m"] && $Result4[$i]["PPayment"] > $Result4[$i]["PAmount"] && $Result4[$i]["PCancel"] != 1)
									{
										$tarihigecmis .= "[".$i.". Taksit: ".($Result4[$i]["PPayment"] - $Result4[$i]["PAmount"])."] ";
									}
									else if($thisdate["Y"] == $thisyear && $thisdate["m"] == $thismount && $thisday > $thisdate["d"] && $Result4[$i]["PPayment"] > $Result4[$i]["PAmount"] && $Result4[$i]["PCancel"] != 1)
									{
										$tarihigecmis .= "[".$i.". Taksit: ".($Result4[$i]["PPayment"] - $Result4[$i]["PAmount"])."] ";
									}
									
									$taksittables .= "<tr>";
									$taksittables .= "<td class='td1'>".$Result4[$i]["POrder"].". Taksit</td>";
									$taksittables .= "<td class='td4' colspan='3'>".ConvertMysqlToHtmlDate($Result4[$i]["PDate"],".")."</td>";
									if($taksitsirasi == 0 && !$Result4[$i]["PCheck"] && !$Result4[$i]["PCancel"] && ($Result4[0]["PCheck"] || $Result4[0]["PCancel"]))
									{
										$pesinattables2["OK"] = 1;
										$pesinattables2["PNo"] = $Result4[$i]["POrder"];
										$pesinattables2["Date"] = date("d.m.Y");
										$pesinattables2["Date2"] = $Result4[$i]["PDate"];;
										$pesinattables2["PName"] = $Result4[$i]["PName"];
										$pesinattables2["PSirname"] = $Result4[$i]["PSirname"];
										$pesinattables2["PPayment"] = $Result4[$i]["PPayment"];
										$pesinattables2["ID"] = $Result4[$i]["ID"];
										$pesinattables2["PPayment"] = $Result4[$i]["PPayment"];
										$pesinattables2["CoaNode"] = '<select name="coanode1">
											<option value="0" selected >Alt hesap 
											türü seç...</option>
										  </select>';
									}
									else
									{
										;
									}

									$taksittables .= "<td class='td4'>".$Result4[$i]["PPayment"]." ".$_LANG["MoneyUnit"]."</td>";
									if($taksitsirasi == 0 && !$Result4[$i]["PCheck"] && !$Result4[$i]["PCancel"] && ($Result4[0]["PCheck"] || $Result4[0]["PCancel"]))
									{ 
										$taksittables .= "<td class='attension1'> </td>";
									}
									else
									{
										$taksittables .= "<td class='td4'>".$Result4[$i]["PAmount"]." ".$_LANG["MoneyUnit"]."</td>";
									}
									
									if($taksitsirasi == 0 && !$Result4[$i]["PCheck"] && !$Result4[$i]["PCancel"] && ($Result4[0]["PCheck"] || $Result4[0]["PCancel"]))
									{ 
										$taksittables .= "<td align='right' class='td4'>";
										$taksittables .= "</td>";
									}
									else
									{
										$taksittables .= "<td align='right' class='td4'>".$Result4[$i]["PPaymentType"]."</td>";
									}
									
									if($taksitsirasi == 0 && !$Result4[$i]["PCheck"] && !$Result4[$i]["PCancel"] && ($Result4[0]["PCheck"] || $Result4[0]["PCancel"]))
									{
										$taksittables .= "<td class='td4' colspan='3'> </td>";
									}
									else
									{
										$detaylibilgi = "Açıklama: ".$Result4[$i]["PDescription"]." \nÖdemeyi Yapan: ".$bname." ".$bsirname." \nHesap Planı: ".$Result4[$i]["TreeName"]." \nHesap Türü: ".$Result4[$i]["NodeName"]." \nOnay No: ".$Result4[$i]["PNo"];
										if($Result4[$i]["PCheck"] == 1 || $Result4[$i]["PCancel"] == 1)$taksittables .= "<td align='right' class='td4' colspan='3'><img src='".$template."page_white_text.gif' title='".$detaylibilgi."' alt='".$detaylibilgi."' /></td>";
										else $taksittables .= "<td align='right' class='td4' colspan='3'> </td>";
									}
									if($Result4[$i]["PCheck"] == 1 || $Result4[$i]["PCancel"] == 1)
									{
										if($Result4[$i]["PCheck"])$taksittables .= "<td align='center' class='td4'> + </td>";
										else $taksittables .= "<td align='center' class='td4'> - </td>";
										if($Result4[$i]["PCancel"])$taksittables .= "<td align='center' class='td4'> + </td>";
										else $taksittables .= "<td align='center' class='td4'> - </td>";
										if((($i+1) < $Result4[0]["_count"]))$iptalbutonu = ($Result4[($i+1)]["PCheck"] + $Result4[($i+1)]["PCancel"]);
										else $iptalbutonu = 0;
										if($Result4[$i]["PBillNo"] > 0)
										{
											$taksittables .= "<td align='center' class='td4'> + </td>";
										}
										else if(!$iptalbutonu)
										{
											$taksittables .= "</form>";
											if(!$iptalbutonu)
											{
												if(($_SESSION["USRID"] == $_SESSION["ORGID"]))
												{
													$taksittables .= "<td align='center' class='td4'>";
													$taksittables .= "<table border='0' cellpadding='0' cellspacing='0'><tr><td>";
													$taksittables .= "<form style='margin: 0px;' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&DELETE=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.1' id='bill.1.1'>";
													$taksittables .= "<input name='taksitiptal' type='submit' value='İşlem\n İptal' />";
													$taksittables .= "<input name='passengerid' type='hidden' value='".$_GET["ID"]."' />";
													$taksittables .= "<input name='paymentid' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "</form>";
													$taksittables .= "</td><td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='1' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Tahsilat\n Fişi' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "<td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='2' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Mahsup\n Fişi' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "<td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA2=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='3' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Fatura\n ' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "</tr></table>";
													$taksittables .= "</td>";
												}
												else
												{
													$taksittables .= "<td align='center' class='td4'>";
													$taksittables .= "<table border='0' cellpadding='0' cellspacing='0'><tr><td>";
													$taksittables .= "<form style='margin: 0px;' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&DELETE=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.1' id='bill.1.1'>";
													$taksittables .= "<input name='taksitiptal' type='submit' value='İşlem\n İptal' />";
													$taksittables .= "<input name='passengerid' type='hidden' value='".$_GET["ID"]."' />";
													$taksittables .= "<input name='paymentid' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "</form>";
													$taksittables .= "</td><td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='1' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Tahsilat\n Fişi' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "<td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"])."&COA1=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='2' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Mahsup\n Fişi' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "<td>";
													$taksittables .= "<form style='margin: 0px;' target='_blank' action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA2=OK&EDIT=OK&ID=".$_GET["ID"]."' method='POST' name='bill.l.6' id='bill.1.6'>";
													$taksittables .= "<input name='PaymentID' type='hidden' value='".$Result4[$i]["ID"]."' />";
													$taksittables .= "<input name='PassengerID' type='hidden' value='".$Result4[$i]["PassengerID"]."' />";
													$taksittables .= "<input name='TAHSILATMAKBUZU' type='hidden' value='OK' />";
													$taksittables .= "<input name='Type' type='hidden' value='3' />";
													$taksittables .= "<input name='odememakbuzu' type='submit' value='Fatura\n ' /></form>";
													$taksittables .= "</td>";
													$taksittables .= "</tr></table>";
													$taksittables .= "</td>";
												}
											}
											else
											{
												$taksittables .= "<td align='center' class='td4'> - </td>";
											}
										}
										else
										{
											$taksittables .= "</form>";
											$taksittables .= "<td align='center' class='td4'> - </td>";
										}
									}
									else
									{
										if($taksitsirasi == 0 && $Result4[0]["PCheck"])
										{
											$taksitsirasi = 1;
											$taksittables .= "<td align='center' class='td4'> - </td>";
											$taksittables .= "<td align='center' class='td4'> - </td>";
											$taksittables .= "</form>";
											$taksittables .= "<td align='center' class='td4'> - </td>";
										}
										else
										{
											$taksittables .= "<td align='center' class='td4'> - </td>";
											$taksittables .= "<td align='center' class='td4'> - </td>";
											$taksittables .= "</form>";
											$taksittables .= "<td align='center' class='td4'> - </td>";
										}
									}
									$taksittables .= "</tr>";
									if($Result4[$i]["PAmount"]>0)
									{
										$odenen += $Result4[$i]["PAmount"];
									}
									
									if($Result4[$i]["PCheck"])
									{
										$kalan += ($Result4[$i]["PPayment"] - $Result4[$i]["PAmount"]);
										$yenitoplam += $Result4[$i]["PPayment"];
									}
									else if($Result4[$i]["PCancel"])
									{
										if($Result4[$i]["PPayment"] <= $Result4[$i]["PAmount"])
										{
											$kalan -= ($Result4[$i]["PAmount"] - $Result4[$i]["PPayment"]);
											$yenitoplam += $Result4[$i]["PPayment"];
										}
										else
										{
											//$kalan += ($Result4[$i]["PPayment"] - $Result4[$i]["PAmount"]);
											$yenitoplam += ($Result4[$i]["PAmount"]);
										}
									}
									else
									{
										$yenitoplam += $Result4[$i]["PPayment"];
									}
								}
								$toplam = $odenen + $kalan;
								$taksittables .= "<td colspan='13' class='td3'>Odeme Bilgileri</td>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Toplam Odenen</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".$odenen." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Toplam Kalan</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".($yenitoplam - $odenen)." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Aylardan Arta Kalan</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".($kalan)." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Genel Toplam</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".$yenitoplam." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								
								if($tarihigecmis != "" && $kalan > 0)
								{
									$taksittables .= "<tr>";
									$taksittables .= "<td class='td1'>Odenmeyen Taksit</td>";
									$taksittables .= "<td colspan='12' align='left' class='attension1'>".$tarihigecmis." ".$_LANG["MoneyUnit"]."</td>";
									$taksittables .= "</tr>";
								}								
								
								$taksittables .= "<tr>";
								$taksittables .= "<td colspan='13' class='td3'>FATURA</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$toplamkavdsiz = ($odenen / (1 + ($Result4[0]["PTaxs"] /100)));
								$toplamkavdsiz = round($toplamkavdsiz, 2);
								$toplamkdv = ($odenen - $toplamkavdsiz);
								$toplammiktar = $toplamkdv + $toplamkavdsiz;
								$taksittables .= "<td class='td1'>KDV %".$Result4[0]["PTaxs"]."</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".$toplamkdv." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>Toplam</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".$toplamkavdsiz." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1'>FATURA TOPLAMI</td>";
								$taksittables .= "<td colspan='12' align='right' class='td4'>".$toplammiktar." ".$_LANG["MoneyUnit"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td colspan='13' class='td3'>Fatura Adres Bilgileri</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Taksit Baslangic Tarihi</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'></td>";
								$taksittables .= "<td class='td1' colspan='3'>Bank Adi</td>";
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$Result4[0]["PBName"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>İsim</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PName"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>Hesap No</td>";
								//$bn = substr($Result4[0]["PBNo"], 0, 4);
								$bn = str_pad("", strlen($Result4[0]["PBNo"]), "*", STR_PAD_RIGHT);
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$bn."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Soyisim</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PSirname"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>S.K. Tarihi</td>";
								$sc = str_repeat("*", strlen($Result4[0]["PBValidDate"]));
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$sc."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>VD/No</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PTaxsNo"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>Guvenlik No</td>";
								$sc = str_repeat("*", strlen($Result4[0]["PBSecurityCode"]));
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$sc."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Cep Telefonu</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PTelephone3"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>Kart Cinsi</td>";
								if($Result4[0]["PCardType"] == 1)$taksittables .= "<td colspan='3' align='left' class='td4'>Visa</td>";
								else if($Result4[0]["PCardType"] == 2)$taksittables .= "<td colspan='3' align='left' class='td4'>Eurocard</td>";
								else if($Result4[0]["PCardType"] == 3)$taksittables .= "<td colspan='3' align='left' class='td4'>Mastercard</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Ev Adresi</td>";
								$taksittables .= "<td colspan='10' align='left' class='td4'>".$Result4[0]["PAddress"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>İş Adresi</td>";
								$taksittables .= "<td colspan='10' align='left' class='td4'>".$Result4[0]["PAddress2"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Ev Telefonu</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PTelephone1"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>İş Telefonu</td>";
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$Result4[0]["PTelephone2"]."</td>";
								$taksittables .= "</tr>";
								$taksittables .= "<tr>";
								$taksittables .= "<td class='td1' colspan='3'>Ek Kart Sahibinin Adı</td>";
								$taksittables .= "<td colspan='4' align='left' class='td4'>".$Result4[0]["PName2"]."</td>";
								$taksittables .= "<td class='td1' colspan='3'>Ek Kart Sahibinin Soyadı</td>";
								$taksittables .= "<td colspan='3' align='left' class='td4'>".$Result4[0]["PSirname2"]."</td>";
								$taksittables .= "</tr>";						

								$billcancel = 0;
								for($i = 0; $i < $Result4[0]["_count"]; $i++)
								{
									
									if($Result4[$i]["PCheck"] || $Result4[$i]["PCancel"])
									{
										$billcancel++;
									}
								}
								
								if($billcancel == 0)
								{
									$BillCancel = '<form action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&COA=OK&EDIT=OK&ID='.$_GET["ID"].'&PID='.$Result4[0]["PassengerID"].'#MESSAGE" method="POST" name="bill.l.1" id="bill.1.1">';
									$BillCancel .= "<input name='BillCancel' type='submit' value='Taksitleri İptal Et' />";
									$BillCancel .= '</form>';
								}
								
								if($Result4[0]["PCheck"] && (!$Result4[1]["PCheck"] && !$Result4[1]["PCancel"]))
								{
									if($_SESSION["ORGID"] == "9")$disabled="disabled";
									else $disabled = "";
									$coaform3 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA3=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform3 .= "<input name='BillContract' type='submit' value='Sözleşmesi Hazırla' ".$disabled."/>";
									$coaform3 .= '</form>';
								}
								
								if($Result4[0]["PCheck"] && (!$Result4[1]["PCheck"] && !$Result4[1]["PCancel"]) && $Result4[0]["PRType"] == "Senet")
								{
									$coaform4 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "blank", $URLPE["PageId"]).'&COA4=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform4 .= "<input name='BillPayment' type='submit' value='Senet Ödeme Planı Hazırla' />";
									$coaform4 .= '</form>';
								}

								if($Result4[0]["PCheck"] && (!$Result4[1]["PCheck"] && !$Result4[1]["PCancel"]) && $Result4[0]["PRType"] == "Mailorder")
								{
									$coaform5 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA5=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform5 .= "<input name='BillCreditCard' type='submit' value='Mailorder Ödeme Planı Hazırla' />";
									$coaform5 .= '</form>';
								}
								
								if($Result4[0]["PCheck"] && (!$Result4[1]["PCheck"] && !$Result4[1]["PCancel"]) && $Result4[0]["PRType"] == "Nakit")
								{
									$coaform4 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA4=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform4 .= "<input name='BillCreditCard' type='submit' value='Nakit Ödeme Planı Hazırla' />";
									$coaform4 .= '</form>';
								}
								
								if($Result4[0]["PCheck"] && (!$Result4[1]["PCheck"] && !$Result4[1]["PCancel"]) && $Result4[0]["PRType"] == "Kredi Kartı")
								{
									$coaform5 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA5=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform5 .= "<input name='BillCreditCard' type='submit' value='Kredi Kartı Ödeme Planı Hazırla' />";
									$coaform5 .= '</form>';
								}

								if(($Result4[0]["PCheck"] || $Result4[0]["PCancel"]) && ($Result4[0]["PRType"] == "Kredi Kartı" || $Result4[0]["PRType"] == "Mailorder"))
								{
									$coaform6 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA8=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform6 .= "<input name='BillCreditCard' type='submit' value='Ödeme Planı Örneği' />";
									$coaform6 .= '</form>';
								}
								else if (($Result4[0]["PCheck"] || $Result4[0]["PCancel"]))
								{
									$coaform6 = '<form target="_blank" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA6=OK&EDIT=OK&ID='.$_GET["ID"].'" method="POST" name="bill.l.1" id="bill.1.1">';
									$coaform6 .= "<input name='BillCreditCard' type='submit' value='Ödeme Planı Örneği' />";
									$coaform6 .= '</form>';
								}

								$taksittables .= "<tr>";
								$taksittables .= "<td colspan='13' align='center' class='td1'>&nbsp;</td>";
								$taksittables .= "</tr>";

								$taksittables .= "</table>";
								
                              $taksittables .= "</td>";
                            $taksittables .= "</tr>";
                          $taksittables .= "</table>";
						$taksittables .= "</td>";
					$taksittables .= "</tr>";
				 $taksittables .= " </table>";
						$taksittables .= "</td>";
					$taksittables .= "</tr>";
				  $taksittables .= "</table>";

	//FINAL TABLE
    print '<table width="100%" border="0" cellpadding="0" cellspacing="0" >';
    print '<tr>'; 
    print '<td>'; 
    print '<fieldset>';
	print  '<legend><strong>Taksitler ('.$Result["PName"]." ".$Result["PSirname"]." / ".$Result["PPaymentType"]." / ".RecordIDGeneratorDe("C", $Result["ID"]).')</strong></legend>';
	
	if($pesinattables1["OK"])
	{
		print "<form action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&ID=".$_GET["ID"]."#MESSAGE' method='POST' name='bill.l.1.1' id='bill.1.1.1'>";	
		print "<fieldset><legend><strong>Bekleyen İşlem (Peşinat)</strong></legend>";
		print "<table width='100%'><tr>";
		print "<td colspan='3'><h2>Ödeme Tutarı: ".$pesinattables1["PPayment"]." ".$_LANG["MoneyUnit"]."</h2></td></tr><tr>";
		print "<td>İşlem Adı: <strong>Peşinat</strong></td>";
		print "<td>Ödeme Tarihi: <strong>".$pesinattables1["Date"]."</strong></td>";
		print "<td>Ödemeyi Yapan: <strong>".$pesinattables1["PName"]." ".$pesinattables1["PSirname"]."</strong></td>";
		print "</tr>";
		print "<tr>";
		print "<td>Ödeme Türü: ";
		$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE2' Order by Name";
		ComboBoxList($QueryS, "paymenttype", '0', "Value", "Name");
		print "</td>";
		print "<td>Hesap Planı:  ";
		SelectCOATreeBoxScript("coatree1", "setCOA1");
		print "</td>";
		print "<td>Hesap Türü:  <select name='coanode1'><option value='0' selected >Alt hesap türü seç...</option></select></td>";
		print "</tr>";
		print "<tr>";
		print "<td valign='top'></td>";
		print "<td valign='top'>Açıklama:<br/> <input name='description' type='text'  value='' /></td>";
		print "<td valign='top'>Onay Kodu:<br/> <input name='applyno' type='text' maxlenght='10' size='8'/> <input name='submitpesinatok' type='submit' value='Peşinatı İşle' />";
		print "<input name='bname' type='hidden' value='".$pesinattables1["PName"]."' />";
		print "<input name='bsirname' type='hidden' value='".$pesinattables1["PSirname"]."' />";
		print "<input name='amount' type='hidden' value='".$pesinattables1["PPayment"]."' />";
		print "<input name='date' type='hidden' value='".$pesinattables1["Date"]."' />";
		print "<input name='id' type='hidden' value='".$pesinattables1["ID"]."' />";
		print "</td></tr>";
		print "</table></fieldset>";
		print "</form>";
	}
	else if($pesinattables2["OK"])
	{
		print "<form action='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COA=OK&EDIT=OK&ID=".$_GET["ID"]."#MESSAGE' method='POST' name='bill.l.1.1.".$i."' id='bill.1.1.1.".$i."'>";
		print "<fieldset><legend><strong>Bekleyen İşlem (".$pesinattables2["PNo"].". Taksit)</strong></legend>";
		print "<table width='100%'><tr>";
		print "<td colspan='3'><h2>Ödenecek Tutar: ".$pesinattables2["PPayment"]." ".$_LANG["MoneyUnit"]."</h2></td></tr><tr>";
		print "<td>İşlem Adı: <strong>Taksit</strong></td>";
		print "<td>Ödeme Tarihi: <strong>".ConvertMysqlToHtmlDate($pesinattables2["Date2"],".")."</strong></td>";
		print "<td>Ödemeyi Yapan: <strong>".$pesinattables2["PName"]." ".$pesinattables2["PSirname"]."</strong></td>";
		print "</tr>";
		print "<tr>";
		print "<td>Ödeme Türü: ";
		$QueryS = "select * from Transport_Values where Label='PAYMENTTYPE2' Order by Name";
		ComboBoxList($QueryS, "paymenttype", '0', "Value", "Name");
		print "</td>";
		print "<td>Hesap Planı:  ";
		SelectCOATreeBoxScript("coatree1", "setCOA1");
		print "</td>";
		print "<td>Hesap Türü:  <select name='coanode1'><option value='0' selected >Alt hesap türü seç...</option></select></td>";
		print "</tr>";
		print "<tr>";
		print "<td valign='top'>Ödenen Miktar: <br/><input name='amount' type='text' size='8'/> ".$_LANG["MoneyUnit"]."</td>";
		print "<td valign='top'>Açıklama: <br/><input name='description' type='text'  value='' /></td>";
		print "<td valign='top'>Onay Kodu: <br/><input name='applyno' type='text' maxlenght='10' size='8'/> <input name='submittaksit' type='submit' value='Taksit İşle' /> <input name='submitmazeret' type='submit' value='Mazeret İşle' />";
		print "<input name='bname' type='hidden' value='".$pesinattables2["PName"]."' />";
		print "<input name='bsirname' type='hidden' value='".$pesinattables2["PSirname"]."' />";
		print "<input name='date' type='hidden' value='".$pesinattables2["Date"]."' />";
		print "<input name='id' type='hidden' value='".$pesinattables2["ID"]."' />";
		print "</td></tr>";
		print "</table></fieldset>";
		print "</form>";
	} 
	if(isset($message) && $message != "")
	{
		print "<fieldset><legend><strong>Uyarı Mesajları</strong></legend>";
		print "<table width='100%'><tr>";
		print "<td><h2>";
		print "<a name='MESSAGE'>".$message."</a>";
		print "</h2></td></tr>";
		print "</table></fieldset>";
	}

	print "<fieldset><legend><strong>Diğer İşlemler</strong></legend>";
	print "<table width='100%'><tr>";
	if(isset($BillCancel))print "<td>".$BillCancel."</td>"; else '<td></td>';
	if(isset($coaform3))print "<td>".$coaform3."</td>"; else '<td></td>';
	if(isset($coaform4))print "<td>".$coaform4."</td>"; else '<td></td>';
	if(isset($coaform5))print "<td>".$coaform5."</td>"; else '<td></td>';
	if(isset($coaform6))print "<td>".$coaform6."</td>"; else '<td></td>';
	print "</tr>";
	print "</table></fieldset>";
	
    print $taksittables;
    print "</fieldset>";
	print "</td>";
    print "</tr>";
    print "</table>";
?>
<?php
} // second bill order
?>