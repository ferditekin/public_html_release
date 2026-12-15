<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='8' AND MSSID='2' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yMEDIA	= 69 * $_POST["yMEDIAIValue"] - 450;
$piO	= 1 - 0.01 * $_POST["piOValue"];
$piB	= pow((float)(1/3), (float)($_POST["piBValue"]/100));
$piOS	= $_POST["piOSValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yMEDIA= ".$yMEDIA."<br>";
echo "piO= ".$piO."<br>";
echo "piB= ".$piB."<br>";
echo "piOS= ".$piOS."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yMEDIA * $piO * $piB * $piE + 10 * $piOS * $piE);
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