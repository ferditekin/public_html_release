<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Constants where MSID='24' AND MSSID='1' AND Name='".$_POST["CompName"]."'";
ConnectDB();
$sonuc1= FetchDb($sorgu1);

 
	$mtbf = $sonuc1["mtbf"];
	if(!$mtbf)
	{
		$str = "insert into Mtbf_Constants values('24','1','".$_POST["CompName"]."', '".$_POST["mtbfValue"]."','')";
		$query = QueryDb($str);
		$result = $_POST["mtbfValue"];
		echo "yp = ".$result;
	}
	else
	{
		$result = -1;
		echo "This COMPONENT is allready exist in the constant mtbf.<br>"; 
		echo "Please select value from Exist MTBF Part (in Section 24.1)<br><br>"; 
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