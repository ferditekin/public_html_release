<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{

$ECF	= $_POST["ECFValue"];
$aSMT	= $_POST["aSMTValue"];

echo "ECF= ".$ECF."<br>";
echo "aSMT= ".$aSMT."<br>";

$result = (float)($ECF / $aSMT);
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