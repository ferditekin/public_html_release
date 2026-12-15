<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='20' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= 0.074 * pow((float)$_POST["ybFValue"], (float)1.29);
$piU = $_POST["piUValue"];
$piA = $_POST["piAValue"];
$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piU= ".$piU."<br>";
echo "piA= ".$piA."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piU * $piA * $piE);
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