<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$SigmaeSN = $_POST["SigmaeSN"];
	$d = $_POST["d"];
	$Toper = $_POST["Toper"];
	$CI = $_POST["CI"];
	$CL = $_POST["CL"];
	$CSC = $_POST["CSC"];
	$CK = $_POST["CK"];
	$CT = $_POST["CT"];
	
	$yFB = (1/$SigmaeSN);
	$CSZ = (pow(((0.37 * $d)/(0.3)), -0.1133));
	if($Toper > 160)$CT = (620/(460+$Toper));
	else $CT = 1.0;
	
echo "yFB= ".$yFB."<br>";
echo "CSZ= ".$CSZ."<br>";
echo "CSC= ".$CSC."<br>";
echo "CL= ".$CL."<br>";
echo "CT= ".$CT."<br>";
echo "CI= ".$CI."<br>";
echo "CK= ".$CK."<br>";

$result = ( (float)($yFB) * (float)($CSZ) * (float)($CSC) * (float)($CL) * (float)($CK) * (float)($CT) * (float)($CI) );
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