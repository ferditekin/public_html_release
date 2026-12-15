<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Ranges where MSID='12' AND MSSID='1' AND Type='A' AND Name='".$_POST["MotorTypeValue"]."'";
$sorgu2 = "select * from Mtbf_Ranges where MSID='12' AND MSSID='1' AND Type='B' AND Name='".$_POST["MotorTypeValue"]."'";

ConnectDB();

$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);

$A	= $sonuc1["Equ"];
$B	= $sonuc2["Equ"];
$LC = $_POST["y1LCValue"];
$aB	= $_POST["y1ABValue"];
$aW	= $_POST["y2AWValue"];

$PartA = (float)((float)$LC / (float)(($A * pow((float)($aB),(float)2)) + 0.00000001));
$PartB = (float)((float)$LC / (float)(($B * pow((float)($aW),(float)2)) + 0.00000001));

echo "A= ".$A."<br>";
echo "B= ".$B."<br>";
echo "LC= ".$LC."<br>";
echo "aB= ".$aB."<br>";
echo "aW= ".$aW."<br>";

$result = (float)((($PartA)+($PartB)) * 1000000);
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