<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	//$yFRB = $_POST["yFRB"];
	$Wb = $_POST["Wb"];
	$Wt = $_POST["Wt"];
	$DeltaV = $_POST["DeltaV"];
	$Nb = $_POST["Nb"];
	$MPY = $_POST["MPY"];
	$Yb = $_POST["Yb"];
	$d = $_POST["d"];
	$Ap = $_POST["Ap"];
	$CBT = $_POST["CBT"];
	$CRD = $_POST["CRD"];
	//$CSR = $_POST["CSR"];
	$Mu = $_POST["Mu"];
	$CT = $_POST["CT"];
	
	$yFRB = (3 * pow(10, -3) * $Wb * $Wt * pow($DeltaV, 2) * $Nb * $MPY * $Yb)/($d * $Ap);
	$CSR = (pow($Mu, 2) + 600)/(3000);
	
echo "yFRB= ".$yFRB."<br>";
echo "CBT= ".$CBT."<br>";
echo "CRD= ".$CRD."<br>";
echo "CSR= ".$CSR."<br>";
echo "CT= ".$CT."<br>";

$result = ( (float)($yFRB) * (float)($CBT) * (float)($CRD) * (float)($CSR) * (float)($CT) );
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