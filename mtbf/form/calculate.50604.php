<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$GB = $_POST["GB"];
		$GD = $_POST["GD"];
		$GL = $_POST["GL"];
		$GT = $_POST["GT"];
		$AE = $_POST["AE"];
		//$CGS = $_POST["CGS"];
		$Vo = $_POST["Vo"];
		$Vd = $_POST["Vd"];
		//$CGP = $_POST["CGP"];
		$LO = $_POST["LO"];
		$LD = $_POST["LD"];
		//$CGL = $_POST["CGL"];
		$VO2 = $_POST["VO2"];
		$VL2 = $_POST["VL2"];
		//$CGT = $_POST["CGT"];
		$To = $_POST["To"];
		$Ts = $_POST["Ts"];
		
		$yGB = (5.93 * pow($AE, 2.36))/(pow(($GL * $GB * $GD / $GT), 4.56));
		$CGS = (1.0 + pow($Vo/$Vd, 0.7));
		$CGP = (pow($LO/($LD * 0.5), 4.69));
		$CGL = (pow($VO2/($VL2), 0.54));
		$CGT = (pow($To/($Ts), 0.3));

echo "yGB= ".$yGB."<br>";
echo "CGS= ".$CGS."<br>";
echo "CGP= ".$CGP."<br>";
echo "CGL= ".$CGL."<br>";
echo "CGT= ".$CGT."<br>";

$result = ( (float)($yGB) * (float)($CGS * $CGP  * $CGL * $CGT) );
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