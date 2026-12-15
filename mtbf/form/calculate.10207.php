<?php
require_once("include/libsql.php");
require_once("include/libcalculationheader.php");
?>
<?php
if($controlpost)
{
$sorgu4 = "select * from pi_E where MSID='6' AND MSSID='7' AND Name='Environment'";

ConnectDB();

$sonuc4= FetchDb($sorgu4);

$yb		= 0.032 * exp(0.354 * ($_POST["ybFValue"])) + (0.00558 * ($_POST["ybPValue"]));
	//worst case temperature
	if(!eregi("[0-9]",$_POST["piTTC"]))
	{
		$sorgu6 = "select * from pi_E where MSID='6' AND MSSID='14' AND Name='TC'";
		$sonuc6  = FetchDb($sorgu6);
		$_POST["piTTC"] = $sonuc6[$_POST["piEValue"]];
	}
$TJ		= $_POST["piTTC"] + $_POST["piTOJ"] * $_POST["piTPD"];

$VS = (float)($_POST["piTVCE"] / $_POST["piTVCES"]);	

	if($VS <= 0.4)
	{
		if($_POST["piTType"]=="Gold")
		{
			$piT	= 0.1 * exp ( (float)(-2903) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 373) ) );	
		}
		else if($_POST["piTType"]=="Aliminum")
		{
			$piT	= 0.38 * exp ( (float)(-5794) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 3738) ) );	
		}
	}
	else if($VS <= 0.55 && $VS > 0.4)
	{
		if($_POST["piTType"]=="Gold")
		{
			$piT	= 2 * ($VS - 0.35) * exp ( (float)(-2903) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 373) ) );
		}
		else if($_POST["piTType"]=="Aliminum")
		{
			$piT	= 7.55 * ($VS - 0.35) * exp ( (float)(-5794) *  (float)( ( 1 / ( $TJ + 273 ))-(1 / 373) ) );	
		}	
	}
	else $piT = 1;


$piA = (0.06 * $_POST["piADuty"]) + 0.4;	
	
$piM =$_POST["piMValue"];

$piQ = $_POST["piQValue"];

$piE=$sonuc4[$_POST["piEValue"]];

echo "yb= ".$yb."<br>";
echo "piT= ".$piT."<br>";
echo "piA= ".$piA."<br>";
echo "piM= ".$piM."<br>";
echo "piQ= ".$piQ."<br>";
echo "piE= ".$piE."<br>";

$result = (float)($yb * $piT * $piA * $piM * $piQ * $piE);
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