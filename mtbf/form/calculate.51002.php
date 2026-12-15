<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yAC = $_POST["yAC"];
	$ySP = $_POST["ySP"];
	//$yCF = $_POST["yCF"];
	$Ec = $_POST["Ec"];
	$Ac = $_POST["Ac"];
	$t = $_POST["t"];
	$n = $_POST["n"];
	$d = $_POST["d"];
	$WV = $_POST["WV"];
	$CT = $_POST["CT"];
	$CNP = $_POST["CNP"];
	$yBE = $_POST["yBE"];
	$ySE = $_POST["ySE"];
	
	$yCF = (($Ec * $n)/(2 * $d * $WV * $Ac)) * $CNP * $CT;
	
echo "yAC= ".$yAC."<br>";
echo "ySP= ".$ySP."<br>";
echo "yCF= ".$yCF."<br>";
echo "yBE= ".$yBE."<br>";
echo "ySE= ".$ySE."<br>";

$result = ( (float)($yAC) + (float)($ySP) + (float)($yCF) + (float)($yBE) + (float)($ySE) );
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