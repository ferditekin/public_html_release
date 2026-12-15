<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='7' AND MSSID='3' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= 19 * pow((float)$_POST["ybPValue"],(float)0.73) * pow((float)$_POST["ybPValue"], (float)0.2);

$piU	= 0.44 + (0.56 * $_POST["piURValue"]);
$piC	= $_POST["piCValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piU= ".$piU."<br>";
echo "piC= ".$piC."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piU * $piC * $piE);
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