<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

global $template, $URLPE;

if(($_SESSION["USRID"]) && ($_SESSION["USRID"] != 14) && ($_SESSION["USRID"] != 25))
{

$str1 = "select * from Mtbf_Auction where V='1' order by O desc limit 0,1";
$Row1 = FetchDb($str1);

$date = date("Y-m-d");
$date2 = date("d.m.Y");

if(!ereg('[^0-9]',$_POST["giveoffer"]) && $_POST["giveoffer"] > 0)
{
	$date = date("Y-m-d");
	$giveoffer= $_POST["giveoffer"];
	$note= $_POST["note"];
	$uid = $_SESSION["USRID"];
	$str1 = "insert into Mtbf_Auction (UID, D, O, N, V) values ('".$uid."', '".$date."', '".$giveoffer."', '".$note."', '1')";
	$RowInsert = QueryDb($str1);
	$message = "Valid bid, thank you.<br><br>";
	
	$str3 = "select * from Mtbf_User where UID='".$uid."'";
	$Row3 = FetchDb($str3);
	
	if($Row1["O"] > $giveoffer)
	{
		$mailtext = $_LANG['Dear']." ".$_SESSION["UNAME"]." ".$_SESSION["USIRNAME"].",\n\n";
		$mailtext .= "Your last bid (".$giveoffer." $) lower than the best bid. Review your bid.\n\n------------------------------------\nYour Note\n------------------------------------\n".$note."\n------------------------------------\n\nBest Regards,\n\n\nPolimore";
mail($Row3["UIN"], "Registration", $mailtext,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());
	}
	else
	{
		$mailtext = $_LANG['Dear']." ".$_SESSION["UNAME"]." ".$_SESSION["USIRNAME"].",\n\n";
		$mailtext .= "Your offer (".$giveoffer." $) the best you have in time ".$date2.".\n\n------------------------------------\nYour Note\n------------------------------------\n".$note."\n------------------------------------\n\nBest Regards,\n\n\nPolimore";
mail($Row3["UIN"], "Registration", $mailtext,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());
	}
}
else
{
	if(isset($_POST["give"]))$message = "Invalid offer, enter the number for bidding only, please.<br><br>";
	else $message = "";
}

$str2 = "select O from Mtbf_Auction where (V='1' AND UID='".$_SESSION["USRID"]."') order by O desc limit 0, 5";
$Row2 = FetchDb2($str2);
if($Row2[0]["_count"] > 0)
{
	$message2 = "Your last best action bid:<br>";
	for($i = 0; $i < $Row2[0]["_count"]; $i++)
	{
		$message2 .= $Row2[$i]["O"]." $<br>";
	}
}

	echo '
			<table class="FormWhite" width="100%"><tr><td>
			<fieldset><legend><strong><img src="'.$template.'polimore.24x24.gif" align="absmiddle" title="PUBLIC AUCTION FOR MTBF CALCULATOR" alt="PUBLIC AUCTION FOR MTBF CALCULATOR" /> PUBLIC AUCTION FOR WHOLESALES OF MTBF CALCULATOR</strong></legend>
			'.$message.'<br>
			<strong>PUBLIC AUCTION FOR WHOLESALES OF MTBF CALCULATOR</strong><br><br>
			MTBF CALCULATOR PROJECT is put in sale by means of the method of evaluating the offers to be taken in the auction meetings to be arranged by our company.<br><br>
			All the information needed about project MTBF CALCULATOR  including the “auction method” is listed below.<br><br>
			MTBF CALCULATOR project is developed to enable offers/tenders to join the auction meetings by using evaluation method.<br><br>
			<strong>1.</strong> All copyrights and commercial rights of the project will be the buyer. All copyrights and commercial rights of the project will be hold by the buyer.<br><br>
			<strong>2.</strong> The existing membership of firms and individuals will be reserved  by Polimore, itself. <br><br>
			<strong>3.</strong> Polimore’s membership through the transition process/joining in transition process makes it available both for individuals and companies to transfer their upcoming membership.<br><br>
			<strong>4.</strong> All the methods and the source code that were  produced by Polimore during the development process will be transfferred to the owner company.<br><br>
			<strong>5.</strong> During the transition period, in case of any need, the company can request a professional from Polimore for one year.<br><br>
			<strong>6.</strong> Member companies have accounts which make them available to increase the price. No free e- mail accounts related with the prices will be acceptable/considered. As as result of formal agreement, during the auction process, the names of the bidders’ will be kept confidental.<br><br>
			<strong>7.</strong> Auction between the bidders and the ethical guideliness provided by Polimore to protect the customers will be kept confidental.<br><br>
			<strong>8.</strong> Only the latest price will be visisble in the list and a company will be able to bid for more than one/multiple.<br><br>
			<strong>9.</strong> Despite the bidder company’s information which will be kept confidental the latest bid price will be visible in the mail.<br><br>
			<strong>10.</strong> Polimore has a right to choose the most appropriate proposal.<br><br>
			<form action="#" method="POST">
			<br>Best auction bid: <strong>(You can see the bid after in the mail)</strong><br>
			Best auction bid date: <strong>'.ConvertMysqlToHtmlDate($Row1["D"],".").'</strong><br><br>
			Give a better bid:<br> <input type="text" name="giveoffer"  value=""> $ (Dolar)<br>
			Special Note:<br> <textarea rows="4" name="note" cols="90"></textarea><br>
			<input type="submit" name="give" value="Give Offer"><br>
			<br>
			<br>
			'.$message2.'
			</form>
			</fieldset>
			</td></tr></table>
			 ';
}
?>
