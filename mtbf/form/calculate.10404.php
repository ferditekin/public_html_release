<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='8' AND MSSID='4' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

if($_POST["yPUMPType"] == "Xenon")
{
	$yPUMP = 3600 * $_POST["yMEDIAPPSValue"] * 2000 * $_POST["yPUMPpiCOOL"] * pow((float)($_POST["yPUMPEj"]/($_POST["yPUMPd"] * $_POST["yPUMPL"] * sqrt($_POST["yPUMPt"]))),(float)8.58);
}
if($_POST["yPUMPType"] == "Krypton")
{
	$yPUMP = $_POST["yPUMPpiCOOL"] * pow((float)625 , (float)(pow((float)10,(float)(0.9 * ($_POST["yPUMPP"]/$_POST["yPUMPP"])))) );
}

$yMEDIA	= 3600 * $_POST["yMEDIAPPSValue"] * 43.5 * pow((float)$_POST["yMEDIAFValue"], (float)2.52);
$piC	= $_POST["piCValue"];
$piOS	= $_POST["piOSValue"];
$piE	= $sonuc4[$_POST["piEValue"]];

echo "yPUMP= ".$yPUMP."<br>";
echo "yMEDIA= ".$yMEDIA."<br>";
echo "piC= ".$piC."<br>";
echo "piOS= ".$piOS."<br>";
echo "piE= ".$piE."<br>";

$result = (float)(($yPUMP + $yMEDIA + 16.3 * $piC * $piOS) * $piE);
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