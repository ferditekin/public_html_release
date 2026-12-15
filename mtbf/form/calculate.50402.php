<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$DMS = $_POST["DMS"];
	$P1 = $_POST["P1"];
	$P2 = $_POST["P2"];
	$va = $_POST["va"];
	$f = $_POST["f"];
	$LW = $_POST["LW"];
	$SS = $_POST["SS"];
	$Qf = $_POST["Qf"];
	$yPOB = $_POST["yPOB"];
		
	$Qa = (float)((float)(2 * pow(10,4) * $DMS * pow($f,3) * (pow($P1,2) - pow($P2,2)))/(float)($va * $LW * pow($SS, 1.5 )));
	
	
echo "yPOB= ".$yPOB."<br>";
echo "Qa= ".$Qa."<br>";
echo "Qf= ".$Qf."<br>";

$result = ( (float)($yPOB) * (float)($Qa / $Qf) );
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