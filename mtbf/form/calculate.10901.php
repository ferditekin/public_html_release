<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='10' AND MSSID='1' AND Name='Environment'";
ConnectDB();

$sonuc4= FetchDb($sorgu4);

//************** YB******************
if($_POST["ybType"]=="85C")
{
	$yb = 0.0059 * exp ( (float)(-0.19 * 100000 / ( 8.617) ) *  (float)( (1/($_POST["ybTAValue"]+273))-(1/298) ) );
}
else if($_POST["ybType"]=="125C")
{
	$yb = 0.0059 * exp ( (float)(-0.17 * 100000 / ( 8.617) ) *  (float)( (1/($_POST["ybTAValue"]+273))-(1/298) ) );
}
else $yb = 1;
//***********************************

$piC = $_POST["piCValue"];

//*****************piL*****************
$S = $_POST["piLOLCValue"]/$_POST["piLRRLCValue"];
if($_POST["piLType"]=="Resistive")
{
	$piL = exp($S / 0.8);
}
else if($_POST["piLType"]=="Inductive")
{
	$piL = exp($S / 0.4);
}
else if($_POST["piLType"]=="Resistive")
{
	$piL = exp($S / 0.2);
}
else $piL = 1;

$piL = pow((float) $piL,(float)2);
//*************************************

$piQ = $_POST["piQValue"];

//*****************yCYC*****************
$C	 = $_POST["yCYCValue"];
if($piQ == 1.5)
{
	if($C >= 1.0) $yCYC= $C/10;
	else $yCYC = 0.1;
}
if($piQ == 2.9)
{
	if($C > 1000) $yCYC = ($C/100)*($C/100);
	else if($C <= 1000 && $C >= 10) $yCYC = ($C/10);
	else $yCYC = 1.0;
}
else $yCYC = 1;
//**************************************

$piF = $_POST["piFValue"];

$piE	= $sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piL= ".$piL."<br>";
echo "piC= ".$piC."<br>";
echo "yCYC= ".$yCYC."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";
echo "piF= ".$piF."<br>";

$result = (float)($yb * $piC * $yCYC * $piF * $piL * $piQ * $piE);
}
else
{
	print $_LANG["InvalidParameters"];
	$result = -1;
}
?>
<?php
require_once("include/libcalculationfooter.php");
?>