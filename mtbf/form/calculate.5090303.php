<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
if(!isset($_POST["ConstantID"]))$result = -1;
else
{
	$sorgu1 = "select * from Mtbf_Constants where (MSID='".$_POST["SECTIONNO"]."' AND UID='".$_SESSION["USRID"]."' AND ID='".$_POST["ConstantID"]."')";
	ConnectDB();
	$sonuc1= FetchDb($sorgu1);
	
		$yp = $sonuc1["MTBF"];
		$yp = $yp;
		$result = 1000000/$yp;
	
	echo "yp= ".$yp." Hours<br>";
}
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