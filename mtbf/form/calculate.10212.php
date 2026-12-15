<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='11' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

if($_POST["yCType"]=="Logic") $yIC =0.000043;
else $yIC = 0.0;
if($_POST["ybType"]=="Diode")
{
	$yb= (0.00043 * $_POST["yCValue"]) + $yIC;
}
else if($_POST["ybType"]=="Segment")
{
	$yb= 0.00009+ (0.00017 * $_POST["yCValue"]) + $yIC;
}

	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='6' AND MSSID='14' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];

$piT	= exp ( (float)(-2790) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piQ * $piE);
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