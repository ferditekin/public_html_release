<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Mtbf_Ranges where MSID='5' AND MSSID='5' AND Name='".$_POST["piFCircuitType"]."'";
$sorgu2 = "select mtbf from Mtbf_Components where Tree='".(-1*$_POST["SystemTree"])."' AND LOGID='".$_SESSION["USRID"]."'";
$sorgu3 = "select count(*) from Mtbf_Components where Tree='".(-1*$_POST["SystemTree"])."' AND LOGID='".$_SESSION["USRID"]."'";
$sorgu4 = "select * from pi_E where MSID='5' AND MSSID='10'";
$sorgu5 = " select * from Formules where MSID='5' AND MSSID='10' AND Formule='pi_L'";

ConnectDB();
$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb2($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);
$sonuc5= FetchDb($sorgu5);

$yC = 0;
if($sonuc2[0]["_count"] > 0)
{
	$temp = $sonuc2;
	foreach($temp as $key => $value)
	{
		$yC += $sonuc3["count(*)"]*$value["mtbf"]; 
	}
}

$yC = $yC / 1000000;
$yCount = $sonuc3["count(*)"];
$piF	= $sonuc1["Value"];
$piQ	= $_POST["piQValue"];
$piE	= $sonuc4[$_POST["piEValue"]];
$piL	= $sonuc5["F1"] * exp($sonuc5["F2"] - ($_POST["YearValue"] * $sonuc5["F3"]));

echo "Nc = ".$yCount."<br>";
$yCount = 1;
echo "yC = ".$yC."<br>";
echo "piF = ".$piF."<br>";
echo "piQ = ".$piQ."<br>";
echo "piE = ".$piE."<br>";
echo "piL = ".$piL."<br>";

$result1 = ($yC * $yCount)*(1+0.2*$piE)*$piF*$piQ*$piL;
$result  = $result1;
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
