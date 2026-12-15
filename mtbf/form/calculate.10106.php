<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='5' AND MSSID='10'";

ConnectDB();
$sonuc4= FetchDb($sorgu4);

$piE	= $sonuc4[$_POST["piEValue"]];
$piQ	= $_POST["piQValue"];

echo "piE= ".$piE."<br>";
echo "piQ= ".$piQ."<br>";

$result = (2.1) * $piE * $piQ ;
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