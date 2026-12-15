<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='7' AND MSSID='1' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
if ($yb==-1)
{
	$yb=2.94 * $_POST["ybFValue"] *  $_POST["ybPValue"] + 16;
}
if($yb==-2)
{
	$yb=(0.5 * $_POST["ybPValue"]) + (0.0046 *  $_POST["ybFValue"]) + 29;
}

$piL	= 10 * pow((float)$_POST["YearValue"], (float)(-2.1));
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piL= ".$piL."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piL * $piE);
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