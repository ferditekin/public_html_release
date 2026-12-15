<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='8' AND MSSID='3' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yCOUPLING	= 300 * $_POST["yCOUPLINGPValue"];
$piOS	= $_POST["piOSValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yCOUPLING= ".$yCOUPLING."<br>";
echo "piOS= ".$piOS."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yCOUPLING * $piOS * $piE);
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