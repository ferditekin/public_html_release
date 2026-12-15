<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='16' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
	
$N1		= $_POST["PTHsN1Value"];
$N2		= $_POST["PTHsN2Value"];

$piC	= 0.65 * pow((float) $_POST["piCPValue"],(float)0.63);

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "N1= ".$N1."<br>";
echo "N2= ".$N2."<br>";
echo "piC= ".$piC."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * ($N1 * $piC + $N2 * ($piC + 13)) * $piQ * $piE);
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