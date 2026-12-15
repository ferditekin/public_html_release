<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$ySH = $_POST["ySH"];
	$yBE = $_POST["yBE"];
	$yCA = $_POST["yCA"];
	$yVA = $_POST["yVA"];
	$ySE = $_POST["ySE"];
	$yDC = $_POST["yDC"];
	
echo "ySH= ".$ySH."<br>";
echo "yBE= ".$yBE."<br>";
echo "yCA= ".$yCA."<br>";
echo "yVA= ".$yVA."<br>";
echo "ySE= ".$ySE."<br>";
echo "yDC= ".$yDC."<br>";

$result = ( (float)($ySH) + (float)($yBE) + (float)($yCA) + (float)($yVA) + (float)($ySE) + (float)($yDC) );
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