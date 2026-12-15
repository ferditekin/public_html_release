<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yBE = $_POST["yBE"];
	$ySE = $_POST["ySE"];
	$yH = $_POST["yH"];
	$yF = $_POST["yF"];

echo "yBE= ".$yBE."<br>";
echo "ySE= ".$ySE."<br>";
echo "yH= ".$yH."<br>";
echo "yF= ".$yF."<br>";

$result = ( (float)($yBE) + (float)($ySE) + (float)($yH) + (float)($yF) );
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