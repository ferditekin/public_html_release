<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='13' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= $_POST["ybValue"];
	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='6' AND MSSID='14' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];

$piT	= exp ( (float)(-4635) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );	

$piQ	= $_POST["piQValue"];

$piA = pow((float)($_POST["piADuty"]), (float)0.5);
	
$piI = pow((float)$_POST["piIValue"],(float)0.68);

$piP = $_POST["piQValue"];
	$pirs  = ($_POST["piRPr"]/$_POST["piRPs"]);
	if($pirs > 0 && $pirs<1)
	{
		$piP = 1/(2*(1-($pirs)));
	}
	else $piP=1;

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piQ= ".$piQ."<br>";
echo "piI= ".$piI."<br>";
echo "piA= ".$piA."<br>";
echo "piP= ".$piP."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piA * $piI * $piQ * $piP * $piE);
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