<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	global $template, $URLPE;

		echo '
			<table width="100%"><tr><td>
			<fieldset><legend><strong><img src="'.$template.'polimore.24x24.gif" align="absmiddle" title="'.$_LANG['Dashboard'].'" alt="'.$_LANG['Dashboard'].'" /> '.$_LANG['Dashboard'].'</strong></legend><br/>
			'.$_LANG['Dear'].' <strong>'.$_SESSION["UNAME"].' '.$_SESSION["USIRNAME"].'</strong>, '.$_LANG['WelcomeToDashboard'].'
			<br><br/>
			<br/>
			';

		if($_SESSION["USRID"])
		{
			$query = "select count(*) from Transport_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive' AND Readed='0')";
			$ResultD = FetchDb($query);
			if($ResultD["count(*)"] > 0)
			{
				echo "Okunmamış mesajınız var (<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 702)."' title='".$ResultD["count(*)"]."'><strong>".$ResultD["count(*)"]." Yeni Mesaj</strong>)</a> <img src='".$template."mail.send.gif' width='16' height='16' border='0' alt='".$ResultD["count(*)"]."' title='".$ResultD["count(*)"]."' align='absmiddle'/><br/><br/>";
			}
		}
		
		if(isset($_SESSION["DEBUG"]))print "Debug Mode On<br/><br/>";
		
		if($_SESSION["USRID"] == 5)
		{
			if(isset($_GET["User"]) && isset($_GET["Tree"]))
			{
				AutoCOATree($_GET["User"], $_GET["Tree"]);
			}
			
			if(isset($_GET["User"]) && isset($_GET["Organization"]))
			{
					$_SESSION["USRID"]	= $_GET["User"];
					$_SESSION["ORGID"]	= $_GET["Organization"];
					$sql = "select * from Mtbf_User where UID='".$_GET["User"]."' AND ORGID='".$_GET["Organization"]."'";
					$rs = FetchDb($sql);
					$_SESSION["USRNM"]	= $rs["UNAME"];
					$_SESSION["UNAME"]	= $rs["UNAME"];
					$_SESSION["USIRNAME"]	= $rs["USIRNAME"];
					$_SESSION["UIS"] = $rs['UIS'];
					$_SESSION["USERLEVEL"]	= $rs["UIL"];
					$_SESSION["UILA"] = $rs["UILA"];
					$_SESSION["DEBUG"] = "ON";
			}
		}
		
		if(($_SESSION["ORGID"] == $_SESSION["USRID"]
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
		OR $_SESSION["USERLEVEL"] == "All+Management") AND $_SESSION["USRID"])
		{
			$str = "select count(*) from Mtbf_User where (UIN !='guest' AND  UIN !='GUEST' AND ORGID=0 AND UCOMPANY = '".$_SESSION["ORGID"]."')";
			$RK = FetchDb($str);
			if($RK["count(*)"] > 0)
			{
				echo "Bekleyen ".$RK["count(*)"]." adet personel kabul isteğiniz var. <strong><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 502)."'>Listeden kontrol edin.</a></strong> <img src='".$template."status_offline.gif' width='16' height='16' border='0' alt='".$RK["count(*)"]."' title='".$RK["count(*)"]."' align='absmiddle'/><br/><br/>";
			}
			SystemTreeViewAll("");
		}
		else if(($_SESSION["USERLEVEL"] == "Passenger"
		OR $_SESSION["USERLEVEL"] == "Vehicle" 
		OR $_SESSION["USERLEVEL"] == "Organization" 
		OR $_SESSION["USERLEVEL"] == "All"
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
		OR $_SESSION["USERLEVEL"] == "All+Management") AND $_SESSION["USRID"])
		{
			SystemTreeViewAll("");
		}
		else
		{
			DashBoard();
		}
		
		if(($_SESSION["ORGID"] == $_SESSION["USRID"]
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
		OR $_SESSION["USERLEVEL"] == "All+Management") AND $_SESSION["USRID"])
		{
			echo '<br/><br/>Firma Kodu = <strong>'.$_SESSION["ORGID"]."</strong>";
		}
		
		echo '
		<br/>
		<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&String=help.1&Extension=php">Taşımacılık Sistemi Kullanım Klavuzu.</a><br/><br/>
		'.$_LANG['Now'].', '.date("d M Y H:m:s").'
		<br/>
		<i>'.$_LANG['LastAccessYourAccount'].' '.$_SESSION["LASTACCESS"].' '.$_LANG['FromThisIp'].':'.$_SESSION["UIIP"].'</i>
			</fieldset>
			</td></tr></table>
			 ';
?>