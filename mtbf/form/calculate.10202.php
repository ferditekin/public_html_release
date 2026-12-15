<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='2' AND Name='Environment'";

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
	if($yb != 0.22)
	{
		$piT	= exp ( (float)(-2100) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );
	}
	else 
	{
		$piT	= exp ( (float)(-5260) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );
	};

$piA = $_POST["piAValue"];

	if($yb == 0.027)
	{
		$piR = 0.326 * (log($_POST["piRPR"]) / M_LN10);
	}
	else
	{
		$piR = 1;
	}

	if($yb == 0.027)
	{
		$QueryS = "select * from pi_Q Where MSID='6' AND MSSID='2' AND Name='Schotty'";
		$ResultS = FetchDb($QueryS);
		$piQ = $ResultS[$_POST["piQValue"]];
	}
	else
	{
		$QueryS = "select * from pi_Q Where MSID='6' AND MSSID='2' AND Name='All'";
		$ResultS = FetchDb($QueryS);
		$piQ = $ResultS[$_POST["piQValue"]];
	}

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piA= ".$piA."<br>";
echo "piR= ".$piR."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piA * $piR * $piQ * $piE);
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