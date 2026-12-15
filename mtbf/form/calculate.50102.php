<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$C1 = $_POST["C1"];
		$Mu = $_POST["Mu"];
		$a0 = $_POST["a0"];
		$DP = $_POST["DP"];
		$b = $_POST["b"];
		$k = $_POST["k"];
		$FSP = $_POST["FSP"];
		$VM = $_POST["VM"];
		$Qf = $_POST["Qf"];
		$ySEB = $_POST["ySEB"];
		
		$PV = ($DP * ($b - $k) + ($FSP / $a0)) * $VM;
		$Qs = $C1 * $PV * $Mu * $a0;
	
echo "ySEB= ".$ySEB."<br>";
echo "Qs= ".$Qs."<br>";
echo "Qf= ".$Qf."<br>";

$result = ( (float)($ySEB) * (float)($Qs / $Qf) );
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