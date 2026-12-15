<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$Cy = $_POST["Cy"];
		$Cv = $_POST["Cv"];
		$CCW = $_POST["CCW"];
		$yBEB = $_POST["yBEB"];

echo "yBEB= ".$yBEB."<br>";
echo "Cy= ".$Cy."<br>";
echo "Cv= ".$Cv."<br>";
echo "CCW= ".$CCW."<br>";

$result = ( (float)($yBEB) * (float)($Cy * $Cv * $CCW) );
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