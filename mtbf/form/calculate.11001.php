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

$yb = $_POST["ybValue"];

$piC = $_POST["piCValue"];

//*****************piL*****************
if($_POST["piLRRLCValue"]==0)$_POST["piLRRLCValue"] = 0.00000001;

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

$piE	= $sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piL= ".$piL."<br>";
echo "piC= ".$piC."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piC * $piL * $piQ * $piE);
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
