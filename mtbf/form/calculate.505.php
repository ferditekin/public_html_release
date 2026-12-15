<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
		$C = $_POST["C"];
		$y = $_POST["y"];
		$R = $_POST["R"];
		$Fth = $_POST["Fth"];
		$yBEB = $_POST["yBEB"];
		
		$P = ( $R * $Fth);
		$EX = pow(($C/$P), $y);

echo "yBEB= ".$yBEB."<br>";
echo "P= ".$P."<br>";

$result = ( (float)($yBEB) * (float)($EX) );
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