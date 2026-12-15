<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu2 = "select * from Formules where MSID='5' AND MSSID='8' AND Formule='".$_POST["piTDevices"]."'";
$sorgu4 = "select * from pi_E where MSID='5' AND MSSID='10'";
$sorgu5 = "select * from Mtbf_Ranges where MSID='5' AND MSSID='3' AND Type='piPT' AND SubType='".$_POST["piPTType1"]."' AND Name='".$_POST["piPTType2"]."'";

ConnectDB();
$sonuc2= FetchDb($sorgu2);
$sonuc4= FetchDb($sorgu4);
$sonuc5= FetchDb($sorgu5);

$yBD	= $_POST["PartType1"];
$piMFG	= $_POST["piMFGType"];
$piCD	= (($_POST["AValue"]/0.21)*(pow((2/$_POST["XSValue"]),2))*(0.64))+ 0.36;
$yBP	= 0.0022 + ( (1.72 * pow(10,-5)) + $_POST["PinsValue"] );
$piPT	= $sonuc5["Equ"];

	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='5' AND MSSID='11' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];
$piT	= $sonuc2["F1"] * exp ( (float)(-$_POST["piTEa"] * 100000 / ( $sonuc2["F2"]) ) *  (float)( (1/($TJ+$sonuc2["F4"]))-(1/$sonuc2["F5"]) ) );
$piE	= $sonuc4[$_POST["piEValue"]];
$piQ	= $_POST["piQValue"];
$yEOS	= (-log10(1 - 0.00057 * exp(-0.0002 * $_POST["VTHValue"])) / (0.00876) * log10(M_E));

echo "yBD= ".$yBD."<br>";
echo "piMFG= ".$piMFG."<br>";
echo "piT= ".$piT."<br>";
echo "piCD= ".$piCD."<br>";
echo "yBP= ".$yBP."<br>";
echo "piE= ".$piE."<br>";
echo "piQ= ".$piQ."<br>";
echo "piPT= ".$piPT."<br>";
echo "yEOS= ".$yEOS."<br>";

$result = ( (float)($yBD * $piMFG * $piT *$piCD) + (float)($yBP * $piE * $piQ * $piPT) + (float)$yEOS);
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
