<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yGR = $_POST["yGR"];
	$ySE = $_POST["ySE"];
	$yH = $_POST["yH"];

	
echo "yGR= ".$yGR."<br>";
echo "ySE= ".$ySE."<br>";
echo "yH= ".$yH."<br>";

$result = ( (float)($yGR) + (float)($ySE) + (float)($yH) );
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