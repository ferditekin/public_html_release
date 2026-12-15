<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$yFB = $_POST["yFB"];
		$Pi = $_POST["Pi"];
		$Po = $_POST["Po"];
		$Pomax = $_POST["Pomax"];
		$Pomin = $_POST["Pomin"];
		$Pimax = $_POST["Pimax"];
		$Pimin = $_POST["Pimin"];
		$TS = $_POST["TS"];
		$CV = $_POST["CV"];
		$CE = $_POST["CE"];
		$T = $_POST["T"];
		$Vcoldstart = $_POST["Vcoldstart"];
		$Vnormal = $_POST["Vnormal"];
		$x = $_POST["x"];
		$a = $_POST["a"];
		$b = $_POST["b"];
		$a2 = $_POST["a2"];
		
		$CDP = ($Pi / $Po);
		$CCF = (1.7 * $a2 * (2 * $Pimax - 0.3 * $Pimin) - 0.7 * $Pomax * (pow($a,2) + pow($b,2)) - 0.3 * $Pomin * (pow($a,2) + pow($b,2)))/((1.4 * $TS * (pow($b,2) - pow($a,2))));
		$CT = (pow($T, -4.97)/200);
		$CCS = pow(($Vcoldstart/$Vnormal), $x);
		
echo "yFB= ".$yFB."<br>";
echo "CDP= ".$CDP."<br>";
echo "CCF= ".$CCF."<br>";
echo "CV= ".$CV."<br>";
echo "CT= ".$CT."<br>";
echo "CCS= ".$CCS."<br>";
echo "CE= ".$CE."<br>";

$result = ( (float)($yFB) * (float)($CDP * $CCF * $CV * $CT * $CCS * $CE) );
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