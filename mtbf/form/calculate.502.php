<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$R = $_POST["R"];
	$L1 = $_POST["L1"];
	$L2 = $_POST["L2"];
	$DC = $_POST["DC"];
	$TS = $_POST["TS"];
	$KW = $_POST["KW"];
	$DW = $_POST["DW"];
	$ySPB = $_POST["ySPB"];
	
	$fss = pow((($R * ($L1 - $L2) * $DC * $TS * $KW)/(pow($DW,3))), 3);
	
echo "ySPB= ".$ySPB."<br>";
echo "function(stress/strenght)<sup>3</sup>= ".$fss."<br>";

$result = ( (float)($ySPB) * (float)($fss) );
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