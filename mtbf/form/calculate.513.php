<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yBE = $_POST["yBE"];
	$yBS = $_POST["yBS"];
	$yAS = $_POST["yAS"];
	$yST = $_POST["yST"];
	$yGR = $_POST["yGR"];
	
	$LI = $_POST["LI"];
	$k = $_POST["k"];
	$T = $_POST["T"];
	$To = $_POST["To"];
	$VA = $_POST["VA"];
	$VR = $_POST["VR"];
	
	if($VA > $VR)$CV = (1 + 0.5 * (($VA-$VR)/($VR)));
	else $CV = 1.0;
	
	$yWI = (1.0 * pow(10, 6))/($LI) * ($k * pow(10, 2357 * ((1/($To+273))-(1/($T+273))))) * $CV;
	
echo "yBE= ".$yBE."<br>";
echo "yWI= ".$yWI."<br>";
echo "yBS= ".$yBS."<br>";
echo "yAS= ".$yAS."<br>";
echo "yST= ".$yST."<br>";
echo "yGR= ".$yGR."<br>";

$result = ( (float)($yBE) + (float)($yBS) + (float)($yAS) + (float)($yST) + (float)($yGR) + (float)($yWI) );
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