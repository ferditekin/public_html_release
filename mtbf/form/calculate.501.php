<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	if($_POST["SealType"] == 1)
	{
		$aP1 = $_POST["P1"];
		$aP2 = $_POST["P2"];
		$avs = $_POST["vs"];
		$ar0 = $_POST["r0"];
		$ari = $_POST["ri"];
		$aH = $_POST["H"];
		$Qf = $_POST["Qf"];
		$ySEB = $_POST["ySEB"];
		
		$Qs = ( M_PI * (pow($aP1,2) - pow($aP2,2)) / (25 * $avs * $aP2) ) * (($ar0 + $ari) / ($ar0 - $ari)) * pow($aH, 3);
	}
	else if($_POST["SealType"] == 2)
	{
		$bP1 = $_POST["P1"];
		$bP2 = $_POST["P2"];
		$bvs = $_POST["vs"];
		$br1 = $_POST["r1"];
		$bL = $_POST["L"];
		$bH = $_POST["H"];
		$Qf = $_POST["Qf"];
		$ySEB = $_POST["ySEB"];
		
		$Qs = ( 2 * M_PI * $br1 * (pow($bP1,2) - pow($bP2,2)) / (24 * $bvs * $bP2 * $bL) ) * pow($bH, 3);
	}
	else if($_POST["SealType"] == 3)
	{
		$cK1 = $_POST["K1"];
		$cP1 = $_POST["P1"];
		$cP2 = $_POST["P2"];
		$cvs = $_POST["vs"];
		$cr0 = $_POST["r0"];
		$cri = $_POST["ri"];
		$cH = $_POST["H"];
		$Qf = $_POST["Qf"];
		$ySEB = $_POST["ySEB"];
		
		$Qs = ( $cK1 * (pow($cP1,2) - pow($cP2,2)) / ($cvs * $cP2) ) * pow($cH, 3) * (($cr0 + $cri) / ($cr0 - $cri));
	}
	else if($_POST["SealType"] == 4)
	{
		$dK1 = $_POST["K1"];
		$dP1 = $_POST["P1"];
		$dP2 = $_POST["P2"];
		$dvs = $_POST["vs"];
		$dri = $_POST["ri"];
		$dH = $_POST["H"];
		$dL = $_POST["L"];
		$Qf = $_POST["Qf"];
		$ySEB = $_POST["ySEB"];
		
		$Qs = ( $dK1 * $dri * (pow($dP1,2) - pow($dP2,2)) / ($dvs * $dP2 * $dL) ) * pow($dH, 3);
	}
	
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