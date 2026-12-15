<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$ySE = $_POST["ySE"];
	$ySH = $_POST["ySH"];
	$yBE = $_POST["yBE"];
	$yCA = $_POST["yCA"];
	$yFD = $_POST["yFD"];
	
echo "ySE= ".$ySE."<br>";
echo "ySH= ".$ySH."<br>";
echo "yBE= ".$yBE."<br>";
echo "yCA= ".$yCA."<br>";
echo "yFD= ".$yFD."<br>";

$result = ( (float)($ySE) + (float)($ySH) + (float)($yBE) + (float)($yCA) + (float)($yFD) );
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