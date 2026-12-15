<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select Value from Mtbf_Ranges where MSID='5' AND MSSID='4' AND Type='".$_POST["C1Type1"]."' AND Mini<=".$_POST["C1Value"]." AND Maxi>=".$_POST["C1Value"];
$sorgu2 = "select * from Formules where MSID='5' AND MSSID='8' AND Formule='".$_POST["piTDevices"]."'";
$sorgu3 = "select * from Formules where MSID='5' AND MSSID='9' AND Formule='PFR ".$_POST["C2Type"]."-C2'";
$sorgu4 = "select * from pi_E where MSID='5' AND MSSID='10'";
$sorgu5 = " select * from Formules where MSID='5' AND MSSID='10' AND Formule='pi_L'";

ConnectDB();
$sonuc1 = FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);
$sonuc5= FetchDb($sorgu5);

$C1		= $sonuc1["Value"];
	//worst case temperature for pi_T
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='5' AND MSSID='11' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];
$piT	= $sonuc2["F1"] * exp ( (-$_POST["piTEa"]/($sonuc2["F2"]*pow((float)10,(float)$sonuc2["F3"]))) * ( (1/($TJ+$sonuc2["F4"]))-(1/$sonuc2["F5"]) ) );

	if($_POST["C1Type1"]=="MMIC")
	{
		$piA = $_POST["C1Type2"];
	}
	else $piA=1.0;

$C2		= $sonuc3["F1"] * pow((float)10,(float)$sonuc3["F2"]) * pow((float)$_POST["C2Pins"],(float)$sonuc3["F3"]);

$piE	= $sonuc4[$_POST["piEValue"]];
$piQ	= $_POST["piQValue"];
$piL	= $sonuc5["F1"] * exp($sonuc5["F2"] - ($_POST["YearValue"] * $sonuc5["F3"]));

echo "C1= ".$sonuc1["Value"]."<br>";
echo "piT= ".$piT."<br>";
echo "piA= ".$piA."<br>";
echo "C2= ".$C2."<br>";
echo "piE= ".$piE."<br>";
echo "piQ= ".$piQ."<br>";
echo "piL= ".$piL."<br>";

$result = ( (float)($C1 * $piT * $piA) + (float)($C2 * $piE) ) * $piQ * $piL;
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
