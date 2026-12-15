<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$yGB = $_POST["yGB"];
		//$CGS = $_POST["CGS"];
		$Vo = $_POST["Vo"];
		$Vd = $_POST["Vd"];
		$k = $_POST["k"];
		//$CGP = $_POST["CGP"];
		$LO = $_POST["LO"];
		$LD = $_POST["LD"];
		$k2 = $_POST["k2"];
		//$CGA = $_POST["CGA"];
		$AE = $_POST["AE"];
		//$CGL = $_POST["CGL"];
		$VO2 = $_POST["VO2"];
		$VL2 = $_POST["VL2"];
		//$CGT = $_POST["CGT"];
		$To = $_POST["To"];
		$Ts = $_POST["Ts"];
		$CGV = $_POST["CGV"];

		$CGS = ($k + pow($Vo/$Vd, 0.7));
		$CGP = (pow($LO/($LD*$k2), 4.69));
		$CGA = (pow($AE/(0.006), 2.36));
		$CGL = (pow($VO2/($VL2), 0.54));
		$CGT = (pow($To/($Ts), 0.3));

echo "yGB= ".$yGB."<br>";
echo "CGS= ".$CGS."<br>";
echo "CGP= ".$CGP."<br>";
echo "CGA= ".$CGA."<br>";
echo "CGL= ".$CGL."<br>";
echo "CGT= ".$CGT."<br>";
echo "CGV= ".$CGV."<br>";

$result = ( (float)($yGB) * (float)($CGS * $CGP * $CGA * $CGL * $CGT * $CGV) );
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