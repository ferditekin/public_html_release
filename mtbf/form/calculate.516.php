<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yBE = $_POST["yBE"];
	$yRD = $_POST["yRD"];
	$ySE = $_POST["ySE"];
	$yRI = $_POST["yRI"];
	$ySM = $_POST["ySM"];

echo "yBE= ".$yBE."<br>";
echo "yRD= ".$yRD."<br>";
echo "ySE= ".$ySE."<br>";
echo "yRI= ".$yRI."<br>";
echo "ySM= ".$ySM."<br>";

$result = ( (float)($yBE) + (float)($yRD) + (float)($ySE) + (float)($yRI) + (float)($ySM) );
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