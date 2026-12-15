<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yAC = $_POST["yAC"];
	$ySP = $_POST["ySP"];
	$yFR = $_POST["yFR"];
	$yBE = $_POST["yBE"];
	$ySE = $_POST["ySE"];
	$yHO = $_POST["yHO"];
	
echo "yAC= ".$yAC."<br>";
echo "ySP= ".$ySP."<br>";
echo "yFR= ".$yFR."<br>";
echo "yBE= ".$yBE."<br>";
echo "ySE= ".$ySE."<br>";
echo "yHO= ".$yHO."<br>";

$result = ( (float)($yAC) + (float)($ySP) + (float)($yFR) + (float)($yBE) + (float)($ySE) + (float)($yHO) );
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