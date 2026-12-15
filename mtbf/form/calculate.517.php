<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
	$yTDB = $_POST["yTDB"];
	$yS = $_POST["yS"];
	$yT = $_POST["yT"];
	$yC = $_POST["yC"];
	$yP = $_POST["yP"];
	$yX = $_POST["yX"];

echo "yTDB= ".$yTDB."<br>";
echo "yS= ".$yS."<br>";
echo "yT= ".$yT."<br>";
echo "yC= ".$yC."<br>";
echo "yP= ".$yP."<br>";
echo "yX= ".$yX."<br>";

$result = ( (float)($yTDB) + (float)($yS) + (float)($yT) + (float)($yC) + (float)($yP) + (float)($yX) );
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