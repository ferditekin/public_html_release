<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='1' AND Name='Environment Factor'";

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
	if($yb == 0.0034 || $yb == 0.002)
	{
		$piT	= exp ( (float)(-1925) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );
	}
	else 
	{
		$piT	= exp ( (float)(-3091) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 298) ) );
	};

$VS = (float)($_POST["piSVA"] / $_POST["piSVR"]);
	if($yb == 0.0013 || $yb == 0.0034 || $yb == 0.002)
	{
		$piS = 1;
	}
	else
	{
		if($VS <= 0.3)
			$piS = 0.054;
		else
		{
			$piS = pow($VS, 2.43);
		}
	}

$piC= $_POST["piCValue"];
$piQ=$_POST["piQValue"];
$piE=$sonuc4[($_POST["piEValue"])];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piS= ".$piS."<br>";
echo "piC= ".$piC."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piS * $piC * $piQ * $piE);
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