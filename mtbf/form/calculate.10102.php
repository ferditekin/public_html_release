<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu1 = "select Value from Mtbf_Ranges where MSID='5' AND MSSID='2' AND SubType='".$_POST["MType1"]."' AND Mini<".$_POST["MSize"]." AND Maxi>=".$_POST["MSize"];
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
	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='5' AND MSSID='11' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];
$piT	= $sonuc2["F1"] * exp ( (float)(-$_POST["piTEa"] * 100000 / ( $sonuc2["F2"]) ) *  (float)( (1/($TJ+$sonuc2["F4"]))-(1/$sonuc2["F5"]) ) );
$C2		= $sonuc3["F1"] * pow((float)10,(float)$sonuc3["F2"]) * pow((float)$_POST["C2Pins"],(float)$sonuc3["F3"]);
$piE	= $sonuc4[$_POST["piEValue"]];
$piQ	= $_POST["piQValue"];
$piL	= $sonuc5["F1"] * exp($sonuc5["F2"] - ($_POST["YearValue"] * $sonuc5["F3"]));

echo "C1= ".$sonuc1["Value"]."<br>";
echo "piT= ".$piT."<br>";
echo "C2= ".$C2."<br>";
echo "piE= ".$piE."<br>";
echo "piQ= ".$piQ."<br>";
echo "piL= ".$piL."<br>";

if(isset($_POST["yCYCA1Type"]))
{
	$yCYC = ((($_POST["yCYCA1Type"]) * ($_POST["yCYCB1Type"]))+(($_POST["yCYCA2Type"]) * ($_POST["yCYCB2Type"])/$piQ)) * $_POST["yCYCpiECC"];
	echo "yCYC= ".$yCYC."<br>";
}
else
{
	$yCYC = 0;
	echo "yCYC= ".$yCYC."<br>";
}

$result = ( (float)($C1*$piT) + (float)($C2*$piE) + $yCYC) * $piQ * $piL;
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