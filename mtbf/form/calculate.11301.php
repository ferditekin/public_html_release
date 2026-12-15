<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='17' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
	
$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piE);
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