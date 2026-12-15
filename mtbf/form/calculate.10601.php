<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Ranges where MSID='10' AND MSSID='1' AND Type='yb' AND Name='".$_POST["allValue"]."'";
$sorgu2 = "select * from Mtbf_Ranges where MSID='10' AND MSSID='1' AND Type='piT' AND Name='".$_POST["allValue"]."'";
$sorgu3 = "select * from Mtbf_Ranges where MSID='10' AND MSSID='1' AND Type='piC' AND Name='".$_POST["allValue"]."'";
$sorgu4 = "select * from pi_E where MSID='10' AND MSSID='1' AND Name='Environment'";
$sorgu5 = "select * from Mtbf_Ranges where MSID='10' AND MSSID='1' AND Type='piV' AND Name='".$_POST["allValue"]."'";
$sorgu6 = "select * from Mtbf_Ranges where MSID='10' AND MSSID='1' AND Type='piSR' AND Name='".$_POST["allValue"]."'";

ConnectDB();

$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);
$sonuc5= FetchDb($sorgu5);
$sonuc6= FetchDb($sorgu6);

$yb		= $sonuc1["Equ"];

if($sonuc2["Equ"]=="1")
{
	$piT = exp((-0.15 * (100000/8.617))*((1/($_POST["piTTValue"]+273))-(1/298)));
}
else if($sonuc2["Equ"]=="2")
{
	$piT = exp((-0.35 * (100000/8.617))*((1/($_POST["piTTValue"]+273))-(1/298)));
}
else $piT = 1;

if($sonuc3["Equ"]=="1")
{
	$piC = pow((float)$_POST["piCCValue"], (float)0.09);
}
else if($sonuc3["Equ"]=="2")
{
	$piC = pow((float)$_POST["piCCValue"], (float)0.23);
}
else $piC = 1;

$piVS = ($_POST["piVOVValue"] / $_POST["piVRVValue"]);

if($sonuc5["Equ"]=="1")
{
	$piV = pow((float)($piVS / 0.6), (float)5) + 1;
}
else if($sonuc5["Equ"]=="2")
{
	$piV = pow((float)($piVS / 0.6), (float)10) + 1;
}
else if($sonuc5["Equ"]=="2")
{
	$piV = pow((float)($piVS / 0.6), (float)3) + 1;
}
else if($sonuc5["Equ"]=="2")
{
	$piV = pow((float)($piVS / 0.6), (float)17) + 1;
}
else if($sonuc5["Equ"]=="2")
{
	$piV = pow((float)($piVS / 0.5), (float)3) + 1;
}
else $piV=1;

if($sonuc6["Equ"]=="-1")
{
	$piSR = $_POST["piSRValue"];
}
else $piSR = 1;

$piQ	= $_POST["piQValue"];
$piE	= $sonuc4[($_POST["piEValue"])];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piC= ".$piC."<br>";
echo "piV= ".$piV."<br>";
echo "piSR= ".$piSR."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piC * $piV * $piSR * $piQ * $piE);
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