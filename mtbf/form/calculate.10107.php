<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select * from Formules where MSID='5' AND MSSID='8' AND Formule='".$_POST["piTDevices1"]."'";
$sorgu2 = "select * from Formules where MSID='5' AND MSSID='8' AND Formule='".$_POST["piTDevices2"]."'";
$sorgu3 = "select * from Formules where MSID='5' AND MSSID='9' AND Formule='PFR ".$_POST["C2Type"]."-C2'";
$sorgu4 = "select * from pi_E where MSID='5' AND MSSID='10'";
$sorgu5 = " select * from Formules where MSID='5' AND MSSID='10' AND Formule='pi_L'";

ConnectDB();
$sonuc1= FetchDb($sorgu1);
$sonuc2= FetchDb($sorgu2);
$sonuc3= FetchDb($sorgu3);
$sonuc4= FetchDb($sorgu4);
$sonuc5= FetchDb($sorgu5);

$piQ	= $_POST["piQValue"];
$NC		= $_POST["NCValue"];
$C11	=  0.0095 *  pow((float)$_POST["N1Value"], (float)0.4);
$C21	=  0.0001 *  pow((float)$_POST["N1Value"], (float)0.226);
$C12	=  0.00007 * pow((float)$_POST["N2Value"], (float)0.3);
$C22	=  0.00001 * pow((float)$_POST["N2Value"], (float)0.3);
$C2		= $sonuc3["F1"] * pow((float)10,(float)$sonuc3["F2"]) * pow((float)$_POST["C2Pins"],(float)$sonuc3["F3"]);
	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='5' AND MSSID='11' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];
$piT1	= $sonuc1["F1"] * exp ( (float)(-(0.8) * 100000 / ( $sonuc1["F2"]) ) *  (float)( (1/($TJ+$sonuc1["F4"]))-(1/$sonuc1["F5"]) ) );
	if(!eregi("[0-9]",$_POST["piTTC2"]))
	{
		$sorgu6 = "select * from pi_E where MSID='5' AND MSSID='11' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC2"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC2"] + $_POST["piTOJ2"] * $_POST["piTPD2"];
$piT2	= $sonuc2["F1"] * exp ( (float)(-(0.55) * 100000 / ( $sonuc2["F2"]) ) *  (float)( (1/($TJ+$sonuc2["F4"]))-(1/$sonuc2["F5"]) ) );
	$D	= $_POST["AvgValue"] / $_POST["MfgValue"];
	$RW	= $_POST["RWValue"];
	$piW= (10 * $D) / pow((float)$RW, (float)0.3);
	if($D <= 0.03 && $RW >= 2154) $piW = 1;

$piE	= $sonuc4[$_POST["piEValue"]];
$piD	= 0.9 * $D + 0.1;
$piL	= $sonuc5["F1"] * exp($sonuc5["F2"] - ($_POST["YearValue"] * $sonuc5["F3"]));

echo "piQ = ".$piQ."<br>";
echo "NC = ".$NC."<br>";
echo "C11 = ".$C11."<br>";
echo "C21 = ".$C21."<br>";
echo "C12 = ".$C12."<br>";
echo "C22 = ".$C22."<br>";
echo "C2 = ".$C2."<br>";
echo "piT1 = ".$piT1."<br>";
echo "piT2 = ".$piT2."<br>";
echo "piW = ".$piW."<br>";
echo "NC = ".$NC."<br>";
echo "piE = ".$piE."<br>";
echo "piD = ".$piD."<br>";
echo "piL = ".$piL."<br>";

$result1 = $piQ * ($NC * $C11 * $piT1 * $piW + ($NC * $C21 + $C2) * $piE ) * $piD * $piL;
$result2 = $piQ * $NC * ($C12 * $piT2 + $C22 * $piE) * $piL;
$result  = $result1 + $result2;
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
