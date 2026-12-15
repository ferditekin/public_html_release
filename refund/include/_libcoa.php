<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://192.168.0.14/~ferditekin/refund/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template, $URLPE, $mysqli;
?>
<link rel="stylesheet" type="text/css" href="javascript/epoch_styles.css" />
<script type="text/javascript" src="javascript/epoch_classes.js"></script>
<script type="text/javascript">
var dp_cal1,dp_cal2,dp_cal3,dp_cal4;
window.onload = function ()
{
	dp_cal1  = new Epoch('epoch_popup','popup',document.getElementById('popup_container1'));
	dp_cal2  = new Epoch('epoch_popup','popup',document.getElementById('popup_container2'));
	dp_cal3  = new Epoch('epoch_popup','popup',document.getElementById('popup_container3'));
	dp_cal4  = new Epoch('epoch_popup','popup',document.getElementById('popup_container4'));		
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

/**********
  DOM LEVEL 0 ALTERNATE
 **********
function setCities(chooser) {
    var cityChooser = chooser.form.elements["city"];
    // empty previous settings
    cityChooser.options.length = 0;
    // get chosen value to act as index to regiondb hash table
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    // insert default first item
    cityChooser.options[0] = new Option("Choose a City:", "", true, false);
    if (choice != "") {
        // loop through array of the hash table entry, and populate options
        for (var i = 0; i < db.length; i++) {
            cityChooser.options[i + 1] = new Option(db[i].text, db[i].value);
        }
    }
}
**********/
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

/**********
  DOM LEVEL 0 ALTERNATE
 **********
function setCities(chooser) {
    var cityChooser = chooser.form.elements["city"];
    // empty previous settings
    cityChooser.options.length = 0;
    // get chosen value to act as index to regiondb hash table
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    // insert default first item
    cityChooser.options[0] = new Option("Choose a City:", "", true, false);
    if (choice != "") {
        // loop through array of the hash table entry, and populate options
        for (var i = 0; i < db.length; i++) {
            cityChooser.options[i + 1] = new Option(db[i].text, db[i].value);
        }
    }
}
**********/
</script>
<?php
$coacontrol = 0;
if($URLPE["PageId"] == 101 AND
($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Single" 
					OR $_SESSION["USERLEVEL"] == "Organization" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management"))
{
	$coacontrol = 1;
	if(isset($_POST["giderekle"]))
	{
		$check2 = 0;
		$oid = $_POST["oid"];
		$otype = $_POST["otype"];
		$oname = $_POST["oname"];
		$begindate = ConvertHtmlToMysqlDate($_POST["begindate"]);
		if($_POST["enddate"] == "")$enddate = $begindate;
		else $enddate = ConvertHtmlToMysqlDate($_POST["enddate"]);
		$ordate = date("Y-m-d");
		$amount = DoubleToDouble($_POST["amount"]);
		$description = $_POST["description"];
		$coatree1 =  $_POST["coatree1"];
		$coanode1 =  $_POST["coanode1"];
		$ocollect =  $_POST["ocollect"];
		$ncollect =  $_POST["ncollect"];
		$singleprocessno = $_POST["singleprocessno"];
		$grupprocessno = $_POST["grupprocessno"];
		$taxsserialno = $_POST["taxsserialno"];
		$taxsorderno = $_POST["taxsorderno"];
		$unitamount = $_POST["unitamount"];
		$unitcount = $_POST["unitcount"];
		$taxs = DoubleToDouble($_POST["taxs"]);
		if($amount == 0 && $amount == "")
		{
			$check2 = 1;
			$message = "Gider miktarı boş geçilemez.";
		}
		else if($coanode1 == "0")
		{
			$check2 = 6;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coanode1 == "")
		{
			$check2 = 8;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coatree1 == "0")
		{
			$check2 = 7;
			$message = "Hesap planı seçmelisiniz.";
		}
		else if($begindate == "--")
		{
			$check2 = 5;
			$message = "Gider tarihi boş geçilemez.";
		}
		else
		{
			ConnectDb();
			$query = "select Name from Transport_COA where Node='".(-1)*$coatree1."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coatreename1 = $Result["Name"];

			$query = "select Name from Transport_COA where Node='".$coanode1."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coanodename1 = $Result["Name"];
			
			$str = "insert into Transport_OrganizationExpense ( `ID` ,`OrganizationID` , `Tree`, `Node`, `TreeName`, `NodeName`, `UID` , `ORGID` , 
			`OName` , `ORDate` , `ODate`, `ODate2`, `OSingleProcessNo`, `OGrupProcessNo`, `OTaxsSerialNo`, `OTaxsOrderNo`, `OUnitAmount`, `OUnitCount`,  
			`OOCollect`, `ONCollect`, `OAmount`, `OTaxs`, `ODescription`, `OIncome`, `Lock`) values
			('', '".$oid."', '".$coatree1."', '".$coanode1."', '".$coatreename1."','".$coanodename1."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$oname."', '".$ordate."', '".$begindate."', '".$enddate."',
			'".$singleprocessno."', '".$grupprocessno."', '".$taxsserialno."', '".$taxsorderno."', '".$unitamount."', '".$unitcount."',
			'".$ocollect."', '".$ncollect."', '".$amount."', '".$taxs."', '".$description."', '0', '0')";
			$check2 = 2;
			$message = "Gider başarıyla eklendi.";
			$Result = QueryDb($str);
		}
	}

	if(isset($_POST["gelirekle"]))
	{
		$check3 = 0;
		$oid = $_POST["oid"];
		$otype = $_POST["otype"];
		$oname = $_POST["oname"];
		$begindate = ConvertHtmlToMysqlDate($_POST["begindate"]);
		if($_POST["enddate"] == "")$enddate = $begindate;
		else $enddate = ConvertHtmlToMysqlDate($_POST["enddate"]);
		$ordate = date("Y-m-d");
		$amount = DoubleToDouble($_POST["amount"]);
		$description = $_POST["description"];
		$coatree2 =  $_POST["coatree2"];
		$coanode2 =  $_POST["coanode2"];
		$ocollect =  $_POST["ocollect"];
		$ncollect =  $_POST["ncollect"];
		$singleprocessno = $_POST["singleprocessno"];
		$grupprocessno = $_POST["grupprocessno"];
		$taxsserialno = $_POST["taxsserialno"];
		$taxsorderno = $_POST["taxsorderno"];
		$unitamount = $_POST["unitamount"];
		$unitcount = $_POST["unitcount"];
		$taxs =  DoubleToDouble($_POST["taxs"]);
		if($amount == 0 && $amount == "")
		{
			$check3 = 1;
			$message = "Gelir miktarı boş geçilemez.";
		}
		else if($coanode2 == "0")
		{
			$check3 = 6;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coanode2 == "")
		{
			$check3 = 8;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coatree2 == "0")
		{
			$check3 = 7;
			$message = "Hesap planı seçmelisiniz.";
		}
		else if($begindate == "--")
		{
			$check3 = 5;
			$message = "Gelir tarihi boş geçilemez.";
		}
		else
		{
			ConnectDb();
			$query = "select Name from Transport_COA where Node='".(-1)*$coatree2."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coatreename2 = $Result["Name"];

			$query = "select Name from Transport_COA where Node='".$coanode2."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coanodename2 = $Result["Name"];
			
			$str = "insert into Transport_OrganizationExpense ( `ID` ,`OrganizationID` , `Tree`, `Node`, `TreeName`, `NodeName`, `UID` , `ORGID` , 
			`OName` , `ORDate` , `ODate`, `ODate2`, `OSingleProcessNo`, `OGrupProcessNo`, `OTaxsSerialNo`, `OTaxsOrderNo`, `OUnitAmount`, `OUnitCount`,
			`OOCollect`, `ONCollect`, `OAmount`, `OTaxs`, `ODescription`, `OIncome`, `Lock`) values
			('', '".$oid."', '".$coatree2."', '".$coanode2."', '".$coatreename2."','".$coanodename2."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$oname."', '".$ordate."', '".$begindate."', '".$enddate."',
			'".$singleprocessno."', '".$grupprocessno."', '".$taxsserialno."', '".$taxsorderno."', '".$unitamount."', '".$unitcount."',
			'".$ocollect."', '".$ncollect."', '".$amount."', '".$taxs."', '".$description."', '1', '0')";
			$check3 = 2;
			$message = "Gelir başarıyla eklendi.";
			$Result = QueryDb($str);
		}
	}

	if(isset($_POST["gidersil"]))
	{
		$expenseid = $_POST["expenseid"];
		
		$query = "select * from Transport_OrganizationExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($ResultProc["OPCollect"] == 0)
		{
			$str = "delete from Transport_OrganizationExpense where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$check = 3;
			$message = "Gider başarıyla silindi.";
			$Result = QueryDb($str);
		}
		else if($ResultProc["OPCollect"] < 0)
		{
			$query = "update Transport_OrganizationExpense set OPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}

	if(isset($_POST["gelirsil"]))
	{
		$expenseid = $_POST["expenseid"];

		$query = "select * from Transport_OrganizationExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($ResultProc["OPCollect"] == 0)
		{
			$str = "delete from Transport_OrganizationExpense where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$check = 3;
			$message = "Gelir başarıyla silindi.";
			$Result = QueryDb($str);
		}
		else if($ResultProc["OPCollect"] < 0)
		{
			$query = "update Transport_OrganizationExpense set OPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}
	
	if(isset($_POST["onayver"]) && isset($_POST["proc"]))
	{
		$expenseid = $_POST["expenseid"];
		
		$query = "select * from Transport_OrganizationExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($_POST["proc"] == 0 && $ResultProc["OPCollect"] < 0)
		{
			$query = "update Transport_OrganizationExpense set OPCollect='".(-1)*$ResultProc["OPCollect"]."' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
		else if($_POST["proc"] == -1 && $ResultProc["OPCollect"] < 0)
		{
			$query = "update Transport_OrganizationExpense set OPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
		else if($_POST["proc"] == 1 && $ResultProc["OPCollect"] > 0)
		{
			$query = "update Transport_OrganizationExpense set OPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}

	
	$str = "select * from Transport_OrganizationExpense where (OrganizationID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND OIncome=0) order by ODate";
	ConnectDb();
	$Result = QueryDb($str);

	$str = "select * from Transport_OrganizationExpense where (OrganizationID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]."  AND OIncome=1) order by ODate";
	ConnectDb();
	$Result3 = QueryDb($str);

	if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Organization" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management"))
	{
		$str = "select * from Transport_Organization where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"];
		ConnectDb();
		$Result2 = FetchDb($str);
	}
	else
	{
		$str = "select * from Transport_Organization where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND USERID = ".$_SESSION["USRID"]  ;
		ConnectDb();
		$Result2 = FetchDb($str);
	}
	
	if($Result2["ID"] > 0)
	{
		$coacontrol = 1;
	}
	else
	{
		$coacontrol = 0;
	}
	
	$subtitle = "Güzergah Gelir/Gider'leri ".$Result2["OrganizationName"]." / ".$Result2["ORoute"];
	$bakiyetext = "Bakiye ".$Result2["OrganizationName"]." / ".$Result2["ORoute"];
	
	$inputname["ReferanceName"] = "OrganizationName";
	$inputname["Date2"] = "ODate2";
	$inputname["Amount"] = "OAmount";
	$inputname["Description"] = "ODescription";
	$inputname["OCollect"] = "OOCollect";
	$inputname["NCollect"] = "ONCollect";
	$inputname["RDate"] = "ORDate";
	$inputname["Date"] = "ODate";
	$inputname["Taxs"] = "OTaxs";
	$inputname["ID"] = "ID";
	$inputname["PCollect"] = "OPCollect";
	$inputname["ReferenceID"] = "OrganizationID";
}
if($URLPE["PageId"] == 102 AND
($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Single" 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management"))
{
	$coacontrol = 1;
	if(isset($_POST["giderekle"]))
	{
		$check2 = 0;
		$oid = $_POST["oid"];
		$otype = $_POST["otype"];
		$VENumberPlate = $_POST["VENumberPlate"];
		$begindate = ConvertHtmlToMysqlDate($_POST["begindate"]);
		if($_POST["enddate"] == "")$enddate = $begindate;
		else $enddate = ConvertHtmlToMysqlDate($_POST["enddate"]);
		$VERDate = date("Y-m-d");
		$amount = DoubleToDouble($_POST["amount"]);
		$description = $_POST["description"];
		$coatree1 =  $_POST["coatree1"];
		$coanode1 =  $_POST["coanode1"];
		$ocollect =  $_POST["ocollect"];
		$ncollect =  $_POST["ncollect"];
		$singleprocessno = $_POST["singleprocessno"];
		$grupprocessno = $_POST["grupprocessno"];
		$taxsserialno = $_POST["taxsserialno"];
		$taxsorderno = $_POST["taxsorderno"];
		$unitamount = $_POST["unitamount"];
		$unitcount = $_POST["unitcount"];
		$taxs = DoubleToDouble($_POST["taxs"]);
		if($amount == 0 && $amount == "")
		{
			$check2 = 1;
			$message = "Gider miktarı boş geçilemez.";
		}
		else if($coanode1 == "0")
		{
			$check2 = 6;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coanode1 == "")
		{
			$check2 = 8;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coatree1 == "0")
		{
			$check2 = 7;
			$message = "Hesap planı seçmelisiniz.";
		}
		else if($begindate == "--")
		{
			$check2 = 5;
			$message = "Gider tarihi boş geçilemez.";
		}
		else
		{
			ConnectDb();
			$query = "select Name from Transport_COA where Node='".(-1)*$coatree1."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coatreename1 = $Result["Name"];

			$query = "select Name from Transport_COA where Node='".$coanode1."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coanodename1 = $Result["Name"];
			
			$str = "insert into Transport_VehicleExpense ( `ID` ,`VehicleID` , `Tree`, `Node`, `TreeName`, `NodeName`, `UID` , `ORGID` , 
			`VENumberPlate` , `VERDate` , `VEDate`, `VEDate2`, `VESingleProcessNo`, `VEGrupProcessNo`, `VETaxsSerialNo`, `VETaxsOrderNo`, `VEUnitAmount`, `VEUnitCount`,  
			`VEOCollect`, `VENCollect`, `VEAmount`, `VETaxs`, `VEDescription`, `VEIncome`, `Lock`) values
			('', '".$oid."', '".$coatree1."', '".$coanode1."', '".$coatreename1."','".$coanodename1."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$VENumberPlate."', '".$VERDate."', '".$begindate."', '".$enddate."',
			'".$singleprocessno."', '".$grupprocessno."', '".$taxsserialno."', '".$taxsorderno."', '".$unitamount."', '".$unitcount."',
			'".$ocollect."', '".$ncollect."', '".$amount."', '".$taxs."', '".$description."', '0', '0')";
			$check2 = 2;
			$message = "Gider başarıyla eklendi.";
			$Result = QueryDb($str);
		}
	}

	if(isset($_POST["gelirekle"]))
	{
		$check3 = 0;
		$oid = $_POST["oid"];
		$otype = $_POST["otype"];
		$VENumberPlate = $_POST["VENumberPlate"];
		$begindate = ConvertHtmlToMysqlDate($_POST["begindate"]);
		if($_POST["enddate"] == "")$enddate = $begindate;
		else $enddate = ConvertHtmlToMysqlDate($_POST["enddate"]);
		$VERDate = date("Y-m-d");
		$amount = DoubleToDouble($_POST["amount"]);
		$description = $_POST["description"];
		$coatree2 =  $_POST["coatree2"];
		$coanode2 =  $_POST["coanode2"];
		$ocollect =  $_POST["ocollect"];
		$ncollect =  $_POST["ncollect"];
		$singleprocessno = $_POST["singleprocessno"];
		$grupprocessno = $_POST["grupprocessno"];
		$taxsserialno = $_POST["taxsserialno"];
		$taxsorderno = $_POST["taxsorderno"];
		$unitamount = $_POST["unitamount"];
		$unitcount = $_POST["unitcount"];
		$taxs =  DoubleToDouble($_POST["taxs"]);
		if($amount == 0 && $amount == "")
		{
			$check3 = 1;
			$message = "Gelir miktarı boş geçilemez.";
		}
		else if($coanode2 == "0")
		{
			$check3 = 6;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coanode2 == "")
		{
			$check3 = 8;
			$message = "Alt hesap türü seçmelisiniz.";
		}
		else if($coatree2 == "0")
		{
			$check3 = 7;
			$message = "Hesap planı seçmelisiniz.";
		}
		else if($begindate == "--")
		{
			$check3 = 5;
			$message = "Gelir tarihi boş geçilemez.";
		}
		else
		{
			ConnectDb();
			$query = "select Name from Transport_COA where Node='".(-1)*$coatree2."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coatreename2 = $Result["Name"];

			$query = "select Name from Transport_COA where Node='".$coanode2."' AND User='".$_SESSION["ORGID"]."'";
			$Result = FetchDb($query);
			$coanodename2 = $Result["Name"];
			
			$str = "insert into Transport_VehicleExpense ( `ID` ,`VehicleID` , `Tree`, `Node`, `TreeName`, `NodeName`, `UID` , `ORGID` , 
			`VENumberPlate` , `VERDate` , `VEDate`, `VEDate2`, `VESingleProcessNo`, `VEGrupProcessNo`, `VETaxsSerialNo`, `VETaxsOrderNo`, `VEUnitAmount`, `VEUnitCount`,
			`VEOCollect`, `VENCollect`, `VEAmount`, `VETaxs`, `VEDescription`, `VEIncome`, `Lock`) values
			('', '".$oid."', '".$coatree2."', '".$coanode2."', '".$coatreename2."','".$coanodename2."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$VENumberPlate."', '".$VERDate."', '".$begindate."', '".$enddate."',
			'".$singleprocessno."', '".$grupprocessno."', '".$taxsserialno."', '".$taxsorderno."', '".$unitamount."', '".$unitcount."',
			'".$ocollect."', '".$ncollect."', '".$amount."', '".$taxs."', '".$description."', '1', '0')";
			$check3 = 2;
			$message = "Gelir başarıyla eklendi.";
			$Result = QueryDb($str);
		}
	}

	if(isset($_POST["gidersil"]))
	{
		$expenseid = $_POST["expenseid"];
		
		$query = "select * from Transport_VehicleExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($ResultProc["VPCollect"] == 0)
		{
			$str = "delete from Transport_VehicleExpense where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$check = 3;
			$message = "Gider başarıyla silindi.";
			$Result = QueryDb($str);
		}
		else if($ResultProc["VPCollect"] < 0)
		{
			$query = "update Transport_VehicleExpense set VPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}

	if(isset($_POST["gelirsil"]))
	{
		$expenseid = $_POST["expenseid"];

		$query = "select * from Transport_VehicleExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($ResultProc["VPCollect"] == 0)
		{
			$str = "delete from Transport_VehicleExpense where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$check = 3;
			$message = "Gelir başarıyla silindi.";
			$Result = QueryDb($str);
		}
		else if($ResultProc["VPCollect"] < 0)
		{
			$query = "update Transport_VehicleExpense set VPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}
	
	if(isset($_POST["onayver"]) && isset($_POST["proc"]))
	{
		$expenseid = $_POST["expenseid"];
		
		$query = "select * from Transport_VehicleExpense where ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."'";
		$ResultProc = FetchDb($query);
		
		if($_POST["proc"] == 0 && $ResultProc["VPCollect"] < 0)
		{
			$query = "update Transport_VehicleExpense set VPCollect='".(-1)*$ResultProc["VPCollect"]."' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
		else if($_POST["proc"] == -1 && $ResultProc["VPCollect"] < 0)
		{
			$query = "update Transport_VehicleExpense set VPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
		else if($_POST["proc"] == 1 && $ResultProc["VPCollect"] > 0)
		{
			$query = "update Transport_VehicleExpense set VPCollect='0' where (ID='".$expenseid."' AND ORGID='".$_SESSION["ORGID"]."')";
			$Result = QueryDb($query);
		}
	}

	$str = "select * from Transport_VehicleExpense where (VehicleID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND VEIncome=0) order by VEDate";
	ConnectDb();
	$Result = QueryDb($str);

	$str = "select * from Transport_VehicleExpense where (VehicleID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]."  AND VEIncome=1) order by VEDate";
	ConnectDb();
	$Result3 = QueryDb($str);

	if(($_SESSION["ORGID"] == $_SESSION["USRID"] 
					OR $_SESSION["USERLEVEL"] == "Vehicle" 
					OR $_SESSION["USERLEVEL"] == "All"
					OR $_SESSION["USERLEVEL"] == "All+Personnel"
					OR $_SESSION["USERLEVEL"] == "All+Management"))
	{
		$str = "select * from Transport_Vehicle where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"];
		ConnectDb();
		$Result2 = FetchDb($str);
	}
	else
	{
		$str = "select * from Transport_Vehicle where ID = ".$_GET["ID"]." AND ORGID = ".$_SESSION["ORGID"]." AND USERID = ".$_SESSION["USRID"]  ;
		ConnectDb();
		$Result2 = FetchDb($str);
	}
	
	if($Result2["ID"] > 0)
	{
		$coacontrol = 1;
	}
	else
	{
		$coacontrol = 0;
	}
	
	$subtitle = "Araç Gelir/Gider'leri ".$Result2["VNumberPlate"];
	$bakiyetext = "Bakiye ".$Result2["VNumberPlate"];
	
	$inputname["ReferanceName"] = "VENumberPlate";
	$inputname["Date2"] = "VEDate2";
	$inputname["Amount"] = "VEAmount";
	$inputname["Description"] = "VEDescription";
	$inputname["OCollect"] = "VEOCollect";
	$inputname["NCollect"] = "VENCollect";
	$inputname["RDate"] = "VERDate";
	$inputname["Date"] = "VEDate";
	$inputname["Taxs"] = "VETaxs";
	$inputname["ID"] = "ID";
	$inputname["PCollect"] = "VPCollect";
	$inputname["ReferenceID"] = "VehicleID";
}
$totalbakiye = 0;
?>
<?php
if($coacontrol)
{
?> 
      <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr> 
          <td valign="top"> 
              <fieldset>
              
            <legend><strong><?php print $subtitle; ?></strong></legend>
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
              <tr> 
                <td><table  border="0" cellspacing="0" cellpadding="0" width="100%">
                      <tr> 
                      <td> <table border="0" cellpadding="0" cellspacing="0" width="100%">
                          <tr> 
                            <td valign="top">
                              <form name="gelirekle" id="gelirekle" method="post">
                                <fieldset> <legend><strong>Gelir ( + ) Ekle</strong></legend>
                               
                                <table border="0" width="100%">
                                  <tr> 
                                    <td colspan="4">Hesap Planı:<br/> 
                                      <?php SelectCOATreeBoxScript("coatree2", "setCOA2"); ?>
                                      <select name="coanode2">
                                        <option value="0" selected >Alt hesap 
                                        türü seç...</option>
                                      </select><br> 
                                      <input name="oname" type="hidden" value="<?php echo $Result2[$inputname["ReferanceName"]]; ?>" /> 
                                      <input name="oid" type="hidden" value="<?php echo $_GET["ID"]; ?>" />
                                      <input type="hidden" name="COA" value="OK" />
                                    </td>
                                  </tr>
                                  <tr> 
                                    <td>Gelir Başlangıç Tarihi:<br/> <input id="popup_container3"  type="text" size="10" name="begindate" /></td>
                                    <td>Gelir Bitiş Tarihi:<br/> <input id="popup_container4" type="text" size="10" name="enddate" /></td>
                                    <td> Tahsil Edilen Kurum:<br> 
                                      <?php 
										if(!isset($ocollect))$ocollect = '';
										$QueryS = "select * from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0 AND `Lock` >= '0')";
										ComboBoxList3($QueryS, "ocollect", '', "Organizasyon adı seçin", "OrganizationName", "OrganizationName", "");
									?>
                                    </td>
                                    <td>Tahsil Eden Şahıs:<br> <input type="text" maxlength="70" size="10" name="ncollect" /></td> 
                                  </tr>
                                  <tr> 
									<td>Fatura Seri No:<br> <input type="text" maxlength="15" size="10" name="taxsserialno" /></td>
									<td>Fatura Sıra No:<br> <input type="text" maxlength="15" size="10" name="taxsorderno" /></td>
									<td>İşlem No:<br> <input type="text" maxlength="15" size="10" name="singleprocessno" /></td>
									<td>Grup İşlem No:<br> <input type="text" maxlength="15" size="10" name="grupprocessno" /></td>
                                  </tr>
                                  <tr>
                                    <td>Toplam Tutar (<?php print $_LANG["MoneyUnit"]; ?>):<br> <input type="text" maxlength="15" size="10" name="amount" /></td>
                                    <td>KDV Oranı (%):<br> <input type="text" maxlength="6" size="10" name="taxs" /></td>
                                    <td>Adet:<br> <input type="text" maxlength="15" size="10" name="unitcount" /></td>
                                    <td>Birim Fiyat (<?php print $_LANG["MoneyUnit"]; ?>):<br> <input type="text" maxlength="15" size="10" name="unitamount" /></td>
                                  </tr>
                                  <tr>
                                    <td colspan="3">Açıklama:<br/> <input type="text" maxlength="100" size="60" name="description" /></td> 
                                    <td> <input type="submit" name="gelirekle" value="Gelir ( + ) Ekle" /></td> 
                                  </tr>
                                  <?php
								  if(isset($check3))
								  {
									   if($check3 == 0)
									   {
											;
									   }
									   else if(isset($message))
									   {
											if($check3 == '2')echo '<tr align="center" class="success1">';
											else echo '<tr align="center" class="attension1">';
											echo '<td colspan="4">';
											echo $message;
											echo '</td>';
											echo '</tr>';
									   }
								  }
								  ?>
                                </table>
                                </fieldset>
                              </form>
                              </td>
                            </tr>
                            <tr>
                            <td valign="top">
                              <form name="giderekle" id="giderekle" method="POST">
                                <fieldset>
                                <legend><strong>Gider ( - ) Ekle</strong></legend>
                                <table border="0" width="100%">
                                  <tr> 
                                    <td colspan="4">Hesap Planı:<br/> 
                                      <?php SelectCOATreeBoxScript("coatree1", "setCOA1"); ?>
                                      <select name="coanode1">
                                        <option value="0" selected >Alt hesap 
                                        türü seç...</option>
                                      </select><br> 
                                      <input name="oname" type="hidden" value="<?php echo $Result2[$inputname["ReferanceName"]]; ?>" /> 
                                      <input name="oid" type="hidden" value="<?php echo $_GET["ID"]; ?>" /> 
                                    </td>
                                  </tr>
                                  <tr> 
                                    <td>Gider Başlangıç Tarihi:<br/> <input id="popup_container1"  type="text" size="10" name="begindate" /></td>
                                    <td>Gider Bitiş Tarihi:<br/> <input id="popup_container2" type="text" size="10" name="enddate" /></td>
                                    <td> Tahsil Edilen Kurum:<br> 
                                      <?php 
										if(!isset($ocollect))$ocollect = '';
										$QueryS = "select * from Transport_OrgOrganization where (ORGID='".$_SESSION["ORGID"]."' AND ORGID != 0 AND `Lock` >= '0')";
										ComboBoxList3($QueryS, "ocollect", '', "Organizasyon adı seçin", "OrganizationName", "OrganizationName", "");
									?>
                                    </td>
                                    <td>Tahsil Eden Şahıs:<br> <input type="text" maxlength="70" size="10" name="ncollect" /></td> 
                                  </tr>
                                  <tr> 
									<td>Fatura Seri No:<br> <input type="text" maxlength="15" size="10" name="taxsserialno" /></td>
									<td>Fatura Sıra No:<br> <input type="text" maxlength="15" size="10" name="taxsorderno" /></td>
									<td>İşlem No:<br> <input type="text" maxlength="15" size="10" name="singleprocessno" /></td>
									<td>Grup İşlem No:<br> <input type="text" maxlength="15" size="10" name="grupprocessno" /></td>
                                  </tr>
                                  <tr>
                                    <td>Toplam Tutar (<?php print $_LANG["MoneyUnit"]; ?>):<br> <input type="text" maxlength="15" size="10" name="amount" /></td>
                                    <td>KDV Oranı (%):<br> <input type="text" maxlength="6" size="10" name="taxs" /></td>
                                    <td>Adet:<br> <input type="text" maxlength="15" size="10" name="unitcount" /></td>
                                    <td>Birim Fiyat (<?php print $_LANG["MoneyUnit"]; ?>):<br> <input type="text" maxlength="15" size="10" name="unitamount" /></td>
                                  </tr>
                                  <tr>
                                    <td colspan="3">Açıklama:<br/> <input type="text" maxlength="100" size="60" name="description" /></td> 
                                    <td> <input type="submit" name="giderekle" value="Gider ( - ) Ekle" /></td> 
                                  </tr>
                                  <?php
								  if(isset($check2))
								  {
									   if($check2 == 0)
									   {
											;
									   }
									   else if(isset($message))
									   {
											if($check2 == '2')echo '<tr align="center" class="success1">';
											else echo '<tr align="center" class="attension1">';
											echo '<td colspan="4">';
											echo $message;
											echo '</td>';
											echo '</tr>';
									   }
								  }
								  ?>
                                </table>
                                </fieldset>
                              </form></td>
                          </tr>
						  <tr> 
                            <td valign="top" colspan="2">  
							<fieldset> 
                              <legend><strong>Gelir Bilgileri ( <a name='INCOME'>+</a> ) <a class="SectionLink2" href="<?php echo 'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&COA=OK&ID='.$_GET["ID"]; ?>">Listeyi Yenile <img src="<?php print $HOSTNAME.$template; ?>arrow_rotate_clockwise.gif" border="0" align="absmiddle"/></a></strong></legend>
                              <table border="0" width="100%">
                                <tr class="td1"> 
                                  <td class="td1">Hesap Türü</td>
                                  <td class="td1">Açıklaması</td>
                                  <td class="td1">Detay</td>
                                  <td class="td1">Miktarı</td>
                                  <td class="td1">Gelir Sil</td>
                                  <td class="td1">Tahsil</td>
                                  <td class="td1">Mahsup</td>
                                  <td class="td1">Fatura</td>
                                  <td class="td1">Onay</td>
                                </tr>
                                <?php
								$thisday = date("d")+0;
								$thismount = date("m")+0;
								$thisyear = date("Y")+0;
								$gerceklesmismiktar = 0;
								$gerceklesmemismiktar = 0;
								$i=0;
								while($Row = mysql_fetch_assoc($Result3))
								{
									$i++;
									
									$durum = 0;
									
									$ndate = date("Y-m-d");
									if($ndate > $Row[$inputname["Date2"]])
									{
										$durum = 1;
										$gerceklesmismiktar += $Row[$inputname["Amount"]];
									}
									else
									{
										$durum = 0;
										$gerceklesmemismiktar += $Row[$inputname["Amount"]];
									}
									
									if($i % 2 == 0)echo "<tr class='td2'>";
									else echo "<tr class='td1'>";
									
									echo "<td>".$Row["NodeName"]."</td>";
									if($Row[$inputname["Description"]] != "")$description = "<img src='".$template."info.enabled.gif' alt='".$Row[$inputname["Description"]]."' title='".$Row[$inputname["Description"]]."'>";
									else $description = "<img src='".$template."info.disabled.gif' alt='".$Row[$inputname["Description"]]."' title='".$Row[$inputname["Description"]]."'>";
									echo "<td align='center'>".$description."</td>";

									if($Row[$inputname["OCollect"]] != "")$tahsileden1 = $Row[$inputname["OCollect"]]." ";
									else $tahsileden1 = "";
									if($Row[$inputname["NCollect"]] != "")$tahsileden2 = $Row[$inputname["NCollect"]];
									else $tahsileden2 = "";
									$tahsileden3 = $tahsileden1.$tahsileden2;

									if($durum)$durumtext = "Gerçekleşmiş";
									else $durumtext = "Gerçekleşmemiş";
									
									$detaylibilgi = "Kayıt Tarihi:".ConvertMysqlToHtmlDate($Row[$inputname["RDate"]],".")." \nİşlem Tarihi:".ConvertMysqlToHtmlDate($Row[$inputname["Date"]],".")."-".ConvertMysqlToHtmlDate($Row[$inputname["Date2"]],".")." \nTahsil Edilen:".$tahsileden3." \nKDV:%".$Row[$inputname["Taxs"]]." Durumu:".$durumtext;
									echo "<td><img src='".$template."page_white_text.gif' title='".$detaylibilgi."' alt='".$detaylibilgi."' /></td>";
									echo "<td align='right'>".$Row[$inputname["Amount"]]." ".$_LANG["MoneyUnit"]."</td>";

									echo "<td>";
									echo '<form style="margin: 0px;" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									if($Row[$inputname["PCollect"]] == 0)
									{
										$extram = "Gelir\nSil";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] > 0)
									{
										$disabled = "disabled";
										$extram = "Gelir\nSil";
									}
									else
									{
										$disabled = "";
										$extram = "İşlem\nİptal";
									}
									echo "<input type='submit' name='gelirsil' ".$disabled." value='".$extram."' />";
									echo "</form>";
									echo "</td>";

									echo "<td>";
									echo '<form style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA1=OK" target="_blank" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									echo "<input type='hidden' name='recordid' value='".$Row[$inputname["ReferenceID"]]."' />";
									echo "<input type='hidden' name='expensetype' value='1' />";
									echo "<input type='hidden' name='expensesign' value='1' />";
									if($Row[$inputname["PCollect"]] == -1)
									{
										$extram = "&hearts;";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] == 1)
									{
										$disabled = "disabled";
										$extram = "&hearts;";
									}
									else if($Row[$inputname["PCollect"]] == 2)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else if($Row[$inputname["PCollect"]] == 3)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else
									{
										$extram = "Fişi";
										$disabled = "";
									}
									echo "<input type='submit' name='tahsil' ".$disabled." value='Tahsil\n".$extram."' />";
									echo "</form>";
									echo "</td>";

									echo "<td>";
									echo '<form style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA1=OK" target="_blank" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									echo "<input type='hidden' name='recordid' value='".$Row[$inputname["ReferenceID"]]."' />";
									echo "<input type='hidden' name='expensetype' value='2' />";
									echo "<input type='hidden' name='expensesign' value='1' />";
									if($Row[$inputname["PCollect"]] == -2)
									{
										$extram = "&hearts;";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] == 2)
									{
										$disabled = "disabled";
										$extram = "&hearts;";
									}
									else if($Row[$inputname["PCollect"]] == 1)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else if($Row[$inputname["PCollect"]] == 3)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else
									{
										$extram = "Fişi";
										$disabled = "";
									}
									echo "<input type='submit' name='Mahsup' ".$disabled." value='Mahsup\n".$extram."' />";
									echo "</form>";
									echo "</td>";
									
									echo "<td>";
									echo '<form style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA2=OK" target="_blank" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									echo "<input type='hidden' name='recordid' value='".$Row[$inputname["ReferenceID"]]."' />";
									echo "<input type='hidden' name='expensetype' value='3' />";
									echo "<input type='hidden' name='expensesign' value='1' />";
									if($Row[$inputname["PCollect"]] == -3)
									{
										$extram = "&hearts;";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] == 3)
									{
										$disabled = "disabled";
										$extram = "&hearts;";
									}
									else if($Row[$inputname["PCollect"]] == 1)
									{
										$disabled = "disabled";
										$extram = "";
									}
									else if($Row[$inputname["PCollect"]] == 2)
									{
										$disabled = "disabled";
										$extram = "";
									}
									else
									{
										$extram = "";
										$disabled = "";
									}
									echo "<input type='submit' name='Fatura' ".$disabled." value='Fatura\n ".$extram."' />";
									echo "</form>";
									echo "</td>";
									
									echo "<td>";
									echo '<form style="margin: 0px;" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									if($Row[$inputname["PCollect"]] > 0)
									{
										$disabled = "";
										$extram = "Onay\nİptal";
										$extra2 = "<input type='hidden' name='proc' value='1' />";
									}
									else
									{
										$extram = "Onay\nVer";
										$disabled = "";
										$extra2 = "<input type='hidden' name='proc' value='0' />";
									}
									echo $extra2;
									echo "<input type='submit' name='onayver' ".$disabled." value='".$extram."' />";
									echo "</form>";
									echo "</td>";
									echo "</tr>";
								}
								?>
                                <tr> 
                                  <td colspan="4" align="right">Gerçekleşmemiş 
                                    Gelir Toplamı: </td>
                                  <td colspan="5" align="right" class="td4"> 
                                    <?php echo $gerceklesmemismiktar; ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                                <tr> 
                                  <td colspan="4" align="right">Gerçekleşmiş Gelir 
                                    Toplamı: </td>
                                  <td colspan="5" align="right" class="td4"> 
                                    <?php echo $gerceklesmismiktar; ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                                <tr> 
                                  <td colspan="4" align="right">Genel Toplam: 
                                  </td>
                                  <td colspan="5" align="right" class="td1"> 
                                    <?php
                                    	$totalbakiye += ($gerceklesmismiktar + $gerceklesmemismiktar);
                                    	echo ($gerceklesmismiktar + $gerceklesmemismiktar);
                                    ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                              </table>
                              </fieldset></td>
                          </tr>
                          <tr> 
                            <td valign="top" colspan="2">  
							<fieldset> <legend><strong>Gider Bilgileri ( <a name='OUTCOME'>-</a> ) <a class="SectionLink2" href="<?php echo 'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&COA=OK&ID='.$_GET["ID"]; ?>">Listeyi Yenile <img src="<?php print $template; ?>arrow_rotate_clockwise.gif" border="0" align="absmiddle"/></a></strong></legend>
                              
                              <table border="0" width="100%">
                                <tr class="td1"> 
                                  <td class="td1">Hesap Türü</td>
                                  <td class="td1">Açıklaması</td>
                                  <td class="td1">Detay</td>
                                  <td class="td1">Miktarı</td>
                                  <td class="td1">Gelir Sil</td>
                                  <td class="td1">Tediye</td>
                                  <td class="td1">Mahsup</td>
                                  <td class="td1">Onay</td>
                                </tr>
                                <?php
								$thisday = date("d");
								$thismount = date("m");
								$thisyear = date("Y");
								$gerceklesmismiktar = 0;
								$gerceklesmemismiktar = 0;
								$i=0;
								while($Row = mysql_fetch_assoc($Result))
								{
									$i++;
									$durum = 0;
									
									$ndate = date("Y-m-d");
									if($ndate > $Row[$inputname["Date2"]])
									{
										$durum = 1;
										$gerceklesmismiktar += $Row[$inputname["Amount"]];
									}
									else
									{
										$durum = 0;
										$gerceklesmemismiktar += $Row[$inputname["Amount"]];
									}
									
									if($i % 2 == 0)echo "<tr class='td2'>";
									else echo "<tr class='td1'>";
									echo "<td>".$Row["NodeName"]."</td>";
									if($Row[$inputname["Description"]] != "")$description = "<img src='".$template."info.enabled.gif' alt='".$Row[$inputname["Description"]]."' title='".$Row[$inputname["Description"]]."'>";
									else $description = "<img src='".$template."info.disabled.gif' alt='".$Row[$inputname["Description"]]."' title='".$Row[$inputname["Description"]]."'>";
									echo "<td align='center'>".$description."</td>";
									
									if($Row[$inputname["OCollect"]] != "")$tahsileden1 = $Row[$inputname["OCollect"]]." ";
									else $tahsileden1 = "";
									if($Row[$inputname["NCollect"]] != "")$tahsileden2 = $Row[$inputname["NCollect"]];
									else $tahsileden2 = "";
									$tahsileden3 = $tahsileden1.$tahsileden2;

									if($durum)$durumtext = "Gerçekleşmiş";
									else $durumtext = "Gerçekleşmemiş";
									
									$detaylibilgi = "Kayıt Tarihi:".ConvertMysqlToHtmlDate($Row[$inputname["RDate"]],".")." \nİşlem Tarihi:".ConvertMysqlToHtmlDate($Row[$inputname["Date"]],".")."-".ConvertMysqlToHtmlDate($Row[$inputname["Date2"]],".")." \nTahsil Edilen:".$tahsileden3." \nKDV:%".$Row[$inputname["Taxs"]]." Durumu:".$durumtext;
									echo "<td><img src='".$template."page_white_text.gif' title='".$detaylibilgi."' alt='".$detaylibilgi."' /></td>";
									echo "<td align='right'>".$Row[$inputname["Amount"]]." ".$_LANG["MoneyUnit"]."</td>";



									echo "<td>";
									echo '<form style="margin: 0px;" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									if($Row[$inputname["PCollect"]] == 0)
									{
										$extram = "Gider\nSil";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] > 0)
									{
										$disabled = "disabled";
										$extram = "Gider\nSil";
									}
									else
									{
										$disabled = "";
										$extram = "İşlem\nİptal";
									}
									echo "<input type='submit' name='gidersil' ".$disabled." value='".$extram."' />";
									echo "</form>";
									echo "</td>";

									echo "<td>";
									echo '<form style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA1=OK" target="_blank" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									echo "<input type='hidden' name='recordid' value='".$Row[$inputname["ReferenceID"]]."' />";
									echo "<input type='hidden' name='expensetype' value='1' />";
									echo "<input type='hidden' name='expensesign' value='0' />";
									if($Row[$inputname["PCollect"]] == -1)
									{
										$extram = "&hearts;";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] == 1)
									{
										$disabled = "disabled";
										$extram = "&hearts;";
									}
									else if($Row[$inputname["PCollect"]] == 2)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else
									{
										$extram = "Fişi";
										$disabled = "";
									}
									echo "<input type='submit' name='tediye' ".$disabled." value='Tediye\n".$extram."' />";
									echo "</form>";
									echo "</td>";

									echo "<td>";
									echo '<form style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'&COA1=OK" target="_blank" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									echo "<input type='hidden' name='recordid' value='".$Row[$inputname["ReferenceID"]]."' />";
									echo "<input type='hidden' name='expensetype' value='2' />";
									echo "<input type='hidden' name='expensesign' value='0' />";
									if($Row[$inputname["PCollect"]] == -2)
									{
										$extram = "&hearts;";
										$disabled = "";
									}
									else if($Row[$inputname["PCollect"]] == 2)
									{
										$disabled = "disabled";
										$extram = "&hearts;";
									}
									else if($Row[$inputname["PCollect"]] == 1)
									{
										$disabled = "disabled";
										$extram = "Fişi";
									}
									else
									{
										$extram = "Fişi";
										$disabled = "";
									}
									echo "<input type='submit' name='Mahsup' ".$disabled." value='Mahsup\n".$extram."' />";
									echo "</form>";
									echo "</td>";
									
									echo "<td>";
									echo '<form style="margin: 0px;" method="POST">';
									echo "<input type='hidden' name='expenseid' value='".$Row[$inputname["ID"]]."' />";
									if($Row[$inputname["PCollect"]] > 0)
									{
										$disabled = "";
										$extram = "Onay\nİptal";
										$extra2 = "<input type='hidden' name='proc' value='1' />";
									}
									else
									{
										$extram = "Onay\nVer";
										$disabled = "";
										$extra2 = "<input type='hidden' name='proc' value='0' />";
									}
									echo $extra2;
									echo "<input type='submit' name='onayver' ".$disabled." value='".$extram."' />";
									echo "</form>";
									echo "</td>";
									echo "</tr>";
								}
								?>
                                <tr> 
                                  <td colspan="4" align="right">Gerçekleşmemiş 
                                    Gider Toplamı: </td>
                                  <td colspan="4" align="right" class="td4"> 
                                    <?php echo $gerceklesmemismiktar; ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                                <tr> 
                                  <td colspan="4" align="right">Gerçekleşmiş Gider 
                                    Toplamı: </td>
                                  <td colspan="4" align="right" class="td4"> 
                                    <?php echo $gerceklesmismiktar; ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                                <tr> 
                                  <td colspan="4" align="right">Genel Toplam: 
                                  </td>
                                  <td colspan="4" align="right" class="td1"> 
                                    <?php
                                    	$totalbakiye -= ($gerceklesmismiktar + $gerceklesmemismiktar);
                                    	echo ($gerceklesmismiktar + $gerceklesmemismiktar); 
                                    ?>
                                    <?php print $_LANG["MoneyUnit"]; ?></td>
                                </tr>
                              </table>
                              </fieldset></td>
                          </tr>
                        </table>
						</td>
					</tr>
				  </table>
				  
						<fieldset> 
                        <legend><strong><?php print $bakiyetext; ?></strong></legend>
                        <table><tr><td>
                        <?php
                        	print "<h2>Toplam Bakiye:  ".(number_format(round($totalbakiye,2),2,'.',','))."</h2>";
                        ?> </td></tr></table>
                        </fieldset> 
				  
						</td>
					</tr>
				  </table>
				  </fieldset>
			</td>
        </tr>
      </table>
<?php } ?>