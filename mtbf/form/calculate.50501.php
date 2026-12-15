<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$y = $_POST["y"];
		$LA = $_POST["LA"];
		$LS = $_POST["LS"];
		$VO = $_POST["VO"];
		$VL = $_POST["VL"];
		$CCW = $_POST["CCW"];
		$yBEB = $_POST["yBEB"];
		
		$Qs = (pow((($LA)/($LS)),$y) * pow((($VO)/($VL)),0.54));

echo "yBEB= ".$yBEB."<br>";
echo "CCW= ".$CCW."<br>";

$result = ( (float)($yBEB) * (float)($Qs * $CCW) );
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