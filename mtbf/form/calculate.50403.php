<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$B = $_POST["B"];
	$DSP = $_POST["DSP"];
	$P1 = $_POST["P1"];
	$P2 = $_POST["P2"];
	$va = $_POST["va"];
	$Mu = $_POST["Mu"];
	$a = $_POST["a"];
	$n = $_POST["n"];
	$Qf = $_POST["Qf"];
	$ySVB = $_POST["ySVB"];
		
	$Qa = (float)((float)(pow($B,2) * $DSP * pow((pow($P1,2)-pow($P2,2)),0.5) * $Mu * $a * $n)/(float)($Qf * $va));
	
echo "ySVB= ".$ySVB."<br>";
echo "Qf= ".$Qf."<br>";

$result = ( (float)($ySVB) * (float)($Qa) );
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