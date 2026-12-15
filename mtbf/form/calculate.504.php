<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yPO = $_POST["yPO"];
	$ySV = $_POST["ySV"];
	$ySE = $_POST["ySE"];
	$ySP = $_POST["ySP"];
	$ySO = $_POST["ySO"];
	$yHO = $_POST["yHO"];
	
	
echo "yPO= ".$yPO."<br>";
echo "ySV= ".$ySV."<br>";
echo "ySE= ".$ySE."<br>";
echo "ySO= ".$ySO."<br>";
echo "ySP= ".$ySP."<br>";
echo "yHO= ".$yHO."<br>";

$result = ( (float)($yPO) + (float)($ySV) + (float)($ySE) + (float)($ySO) + (float)($ySP) + (float)($yHO));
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