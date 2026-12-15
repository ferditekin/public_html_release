<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='15' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
	
$To		= $_POST["piTTo"];
$piT	= exp ( (float)((-0.14 * 100000)/(8.617)) *  (float)( ( 1 / ( $To + 273 ))-(1 / 298) ) );

$piK	= $_POST["piKValue"];

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piK= ".$piK."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piK * $piQ * $piE);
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