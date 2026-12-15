<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Ranges where MSID='23' AND MSSID='1' AND Type='yp' AND Name='".$_POST["ypValue"]."'";
$sorgu2 = "select * from pi_E where MSID='23' AND MSSID='1' AND Name='Microwave'";
$sorgu3 = "select * from pi_E where MSID='23' AND MSSID='1' AND Name='Dummy'";
$sorgu4 = "select * from pi_E where MSID='9' AND MSSID='1' AND Name='Environment'";

ConnectDB();
$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);

$yp = $_POST["ypValue"];
if($yp == "Microwave Firrite: Isolators & Circulators (<= 100W)" ||
   $yp == "Microwave Ferrite: Isolators & Circulators (> 100W)" ||
   $yp == "Microwave Ferrite: Shifter (Latching)")
	{
		$yp		= $sonuc1["Value"];
		$piE	= $sonuc2[$_POST["piEValue"]];
		$result = $yp * $piE;
	}
else if($yp == "Dummy Loads: 100W to <= 1000W" ||
   $yp == "Dummy Loads: < 100W" ||
   $yp == "Dummy Loads: > 1000W" ||
   $yp == "Dummy Loads: Terminations")
	{
		$yp		= $sonuc1["Value"];
		$piE	= $sonuc3[$_POST["piEValue"]];
		$result = $yp * $piE;
	}
else if($yp == "Microwave Elements: Fixed Elements")
{
	$yp = 0;
	$result = $yp;
}
else if($yp == "Microwave Elements: Attenuators")
{
	$yb		= 0.0037;
	$piT	= 1;

	$VS		= $_POST["piSVADValue"] / $_POST["piSRPValue"];
	$piS	= 0.71 * exp(1.1 * $VS);

	$piE	= $sonuc4[$_POST["piEValue"]];
	$piQ	= $_POST["piQValue"];

	$piP	= pow((float)$_POST["piPPValue"], (float)0.39);

	$result = ($yb * $piT * $piS * $piE * $piQ * $piP);


}
else
{
	$yp = $sonuc1["Equ"];
	$result = $yp;
}


echo "yp= ".$yp."<br>";
if(isset($yb))echo "yb= ".$yb."<br>";
if(isset($piT))echo "piT= ".$piT."<br>";
if(isset($piP))echo "piP= ".$piP."<br>";
if(isset($piS))echo "piS= ".$piS."<br>";
if(isset($piQ))echo "piQ= ".$piQ."<br>";
if(isset($piE))echo "piE= ".$piE."<br>";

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