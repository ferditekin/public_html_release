<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='8' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yMEDIA		= $_POST["yMEDIAValue"];
$yCOUPLING	= $_POST["yCOUPLINGValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yMEDIA= ".$yMEDIA."<br>";
echo "yCOUPLING= ".$yCOUPLING."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yMEDIA * $piE + $yCOUPLING * $piE);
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