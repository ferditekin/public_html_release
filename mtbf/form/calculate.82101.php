<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Constants where MSID='24' AND MSSID='1' AND Name='".$_POST["mtbfValue"]."'";
ConnectDB();
$sonuc1= FetchDb($sorgu1);

	$yp = $sonuc1["mtbf"];
	$result = $yp;

echo "yp= ".$yp."<br>";

$result = round($result,7);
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