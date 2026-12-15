<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$N = $_POST["N"];
		$TAT = $_POST["TAT"];
		$FAC = $_POST["FAC"];
		$F = $_POST["F"];
		$l = $_POST["l"];
		$E = $_POST["E"];
		$I = $_POST["I"];
		
		$ySHB = (pow(10, 6))/$N;
		if($TAT > 160)$CT = (620 / (460 + $TAT));
		else $CT = 1.0;
		$CC = 0.6 + 0.5 * $FAC;
		$CDY = ($F * pow($l,3))/($E * $I);
		$Cf = $_POST["Cf"];
		$CTLF = $_POST["CTLF"];

echo "ySHB= ".$ySHB."<br>";
echo "Cf= ".$Cf."<br>";
echo "CT= ".$CT."<br>";
echo "CC= ".$CC."<br>";
echo "CDY= ".$CDY."<br>";
echo "CTLF= ".$CTLF."<br>";

$result = ( (float)($ySHB) * (float)($Cf * $CT  * $CC * $CDY * $CTLF) );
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