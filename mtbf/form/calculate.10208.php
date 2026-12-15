<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='8' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

if($_POST["ybFValue"] <= 10 && $_POST["ybFValue"] >= 1 && $_POST["ybPValue"] < 0.1)
{
	$yb		= 0.052;
}
else if($_POST["ybFValue"] <= 10 && $_POST["ybFValue"] >= 4 && $_POST["ybPValue"] >= 0.1 && $_POST["ybPValue"] <= 6)
{
	$yb	= 0.0093 * exp (0.429 * $_POST["ybFValue"] + 0.486 * $_POST["ybPValue"]);
}
else $yb = 1;
	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='6' AND MSSID='14' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];

$piT	= exp ( (float)(-4485) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );	

$piA = $_POST["piAValue"];	
	
$piM =$_POST["piMValue"];

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piA= ".$piA."<br>";
echo "piM= ".$piM."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piA * $piM * $piQ * $piE);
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