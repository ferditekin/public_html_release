<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Ranges where MSID='9' AND MSSID='1' AND Type='yb' AND Name='".$_POST["allValue"]."'";
$sorgu2 = "select * from Mtbf_Ranges where MSID='9' AND MSSID='1' AND Type='piT' AND Name='".$_POST["allValue"]."'";
$sorgu3 = "select * from Mtbf_Ranges where MSID='9' AND MSSID='1' AND Type='piS' AND Name='".$_POST["allValue"]."'";
$sorgu4 = "select * from pi_E where MSID='9' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);

$yb		= $sonuc1["Equ"];

if($sonuc2["Equ"]=="-1")
{
	$piT = 1;
}
else if($sonuc2["Equ"]=="1")
{
	$piT = exp((-0.2 * (100000/8.617))*((1/($_POST["piTTValue"]+273))-(1/298)));
}
else if($sonuc2["Equ"]=="2")
{
	$piT = exp((-0.08 * (100000/8.617))*((1/($_POST["piTTValue"]+273))-(1/298)));
}

if($sonuc3["Equ"]=="-1")
{
	$piS = 1;
}
else if($sonuc3["Equ"]=="1")
{
	$piS = 0.71 * exp((float)(1.1 * ($_POST["piSAPDValue"]/$_POST["piSRPValue"])));
}
else if($sonuc3["Equ"]=="2")
{
	$piS = 0.54 * exp((float)(2.04 * ($_POST["piSAPDValue"]/$_POST["piSRPValue"])));
}

$piP	= pow((float)$_POST["piPPowerValue"],(float)0.39);
$piQ	= $_POST["piQValue"];
$piE	= $sonuc4[($_POST["piEValue"])];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piP= ".$piP."<br>";
echo "piS= ".$piS."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piP * $piS * $piQ * $piE);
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