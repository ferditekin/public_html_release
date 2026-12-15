<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yACB = $_POST["yACB"];
	$CH = $_POST["CH"];
	$CS = $_POST["CS"];
	$CN = $_POST["CN"];
	$Theta = $_POST["Theta"];
	$T = $_POST["T"];
	$Ta = $_POST["Ta"];
	
	$CCP = $CH * $CS * $CN;
	$CT = exp (($Theta/$Ta)*(1-($Ta/$T)));

echo "yACB= ".$yACB."<br>";
echo "CT= ".$CT."<br>";
echo "CCP= ".$CCP."<br>";

$result = ( (float)($yACB) * (float)($CCP) * (float)($CT) );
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