<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='18' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
	
$piA	= $_POST["piAValue"];

$piF	= $_POST["piFValue"];

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piA= ".$piA."<br>";
echo "piF= ".$piF."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piA * $piF * $piQ * $piE);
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