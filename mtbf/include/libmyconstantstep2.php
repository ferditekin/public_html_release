<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
if(!isset($_POST["ConstantID"]))$result = -1;
else
{
	$sorgu1 = "select * from Mtbf_Constants where (MSID='".$WEB[$language][$page]["Root"]."' AND UID='".$_SESSION["USRID"]."' AND ID='".$_POST["ConstantID"]."')";
	ConnectDB();
	$sonuc1= FetchDb($sorgu1);
	
		$yp = $sonuc1["MTBF"];
		$yp = $yp;
		$result = 1000000/$yp;
		if(($_POST["CEDIT"] == 0))
		{
			$CompCost= $sonuc1["ProductCost"];
			$CompPFTA= $sonuc1["PFTA"];
		}
		
	echo "yp= ".$yp." Hours<br>";
}
$result = round($result,7);
}
else
{
	print "Invalid parameter";
	$result = -1;
}
?>
<?php
require_once("include/libcalculationfooter.php");
?>
