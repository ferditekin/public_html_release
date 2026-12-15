<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	if($_POST["ConductorType"] == 1)
	{
		$V = $_POST["V"];
		$I = $_POST["I"];
		$N = $_POST["N"];
		$M = $_POST["M"];
		$yCB = $_POST["yCB"];
		
		$yC = ( $yCB * (pow($V,$N) * pow($I,$M) ) );
	}
	else if($_POST["ConductorType"] == 2)
	{
		$CV = $_POST["CV"];
		$C1 = $_POST["C1"];
		$yCB = $_POST["yCB"];
		
		$yC = ( $yCB * $CV * $C1);
	}
	else if($_POST["ConductorType"] == 3)
	{
		$CV = $_POST["CV"];
		$C1 = $_POST["C1"];
		$CPF = $_POST["CPF"];
		$yCB = $_POST["yCB"];
		
		$yC = ( $yCB * $CV * $C1 * $CPF);
	}
	else if($_POST["ConductorType"] == 4)
	{
		$CV = $_POST["CV"];
		$C1 = $_POST["C1"];
		$yCB = $_POST["yCB"];
		
		$yC = ( $yCB * $CV * $C1);
	}
	
	$yP = $_POST["yP"];
	$CT = $_POST["CT"];
	$ySOB = $_POST["ySOB"];
	
echo "ySOB= ".$ySOB."<br>";
echo "CT= ".$CT."<br>";
echo "yP= ".$yP."<br>";
echo "yC= ".$yC."<br>";

$result = ( (float)($ySOB) * (float)($CT) + (float)($yP) + (float)($yC) );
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