<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='12' AND MSSID='2' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$Part1 = exp(($_POST["ybTFValue"]+273)/(334));

$yb		= 0.00535 * pow((float)$Part1, (float)(8.5));
$piS	= $_POST["piSValue"];
$piN	= $_POST["piNValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piS= ".$piS."<br>";
echo "piN= ".$piN."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piS * $piN * $piE);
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