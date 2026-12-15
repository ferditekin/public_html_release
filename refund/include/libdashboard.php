<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $template, $URLPE, $mysqli;

		if(isset($_SESSION["UNAME"]) && isset($_SESSION["USIRNAME"])) $USERLONGNAME = $_SESSION["UNAME"].' '.$_SESSION["USIRNAME"];
		else $USERLONGNAME = '';

		echo '
			<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>
			<fieldset><legend><b><img src="'.$HOSTNAME.$template.'polimore.24x24.gif" style="margin: 0px auto; border: 0px;" title="'.$_LANG['Dashboard'].'" alt="'.$_LANG['Dashboard'].'" /> '.$_LANG['Dashboard'].'</b></legend><br />
			'.$_LANG['Dear'].' <b>'.$USERLONGNAME.'</b>, '.$_LANG['WelcomeToDashboard'].'
			<br />
			';

		if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != '')
		{
			$query = "select COUNT(*) as LAST from Refund_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive' AND Readed='0')";
			$ResultD = FetchDb($query);
			if($ResultD->LAST > 0)
			{
				echo "Okunmamış mesajınız var (<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 602)."' title='".$ResultD->LAST."'><b>".$ResultD->LAST." Yeni Mesaj</b>)</a> <img src='".$HOSTNAME.$template."mail.send.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='".$ResultD->LAST."' title='".$ResultD->LAST."' /><br /><br />";
			}
		}		

		if(isset($_SESSION["DEBUG"]))print "Debug Mode On<br /><br />";

		if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] == -1)
		{
			if(isset($_GET["User"]) && isset($_GET["Organization"]))
			{
					$_SESSION["USRID"]	= $_GET["User"];
					$_SESSION["ORGID"]	= $_GET["Organization"];
					$sql = "select * from Refund_User where UID='".$_GET["User"]."' AND ORGID='".$_GET["Organization"]."'";
					$rs = FetchDb($sql);
					$_SESSION["USRNM"]	= $rs->UNAME;
					$_SESSION["UNAME"]	= $rs->UNAME;
					$_SESSION["USIRNAME"]	= $rs->USIRNAME;
					$_SESSION["UIS"] = $rs->UIS;
					$_SESSION["USERLEVEL"]	= $rs->UIL;
					$_SESSION["UILA"] = $rs->UILA;
					$_SESSION["DEBUG"] = "ON";
			}

		}
		if(
			isset($_SESSION["USERLEVEL"]) &&
			isset($_SESSION["ORGID"]) && 
			isset($_SESSION["USRID"]) && 
			( $_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management") &&
			$_SESSION["USRID"]
		   )
		{
			$str = "select COUNT(*) as LAST from Refund_User where (UIN !='guest' AND  UIN !='GUEST' AND ORGID=0 AND UCOMPANY = '".$_SESSION["ORGID"]."')";
			$RK = FetchDb($str);
			
			if($RK->LAST > 0)
			{
				echo "Bekleyen ".$RK->LAST." adet personel kabul isteğiniz var. <b><a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 701)."'>Listeden kontrol edin.</a></b> <img src='".$HOSTNAME.$template."status_offline.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' alt='".$RK->LAST."' title='".$RK->LAST."' /><br /><br />";
			}

			SystemInvoiceViewAll('');
		}
		else if( isset($_SESSION["USRID"]) && isset($_SESSION["USERLEVEL"]) && ($_SESSION["USERLEVEL"] == "All+Personnel"
		|| $_SESSION["USERLEVEL"] == "All+One") AND $_SESSION["USRID"])
		{
			SystemInvoiceViewAll('');
		}
		else
		{
			DashBoard();
		}
		
		if
		( (isset($_SESSION["ORGID"]) && isset($_SESSION["USRID"]) && isset($_SESSION["USERLEVEL"])) &&
			($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management") &&
			$_SESSION["USRID"])
		{
			echo '<br /><br />Firma Kodu = <b>'.$_SESSION["ORGID"]."</b>";
		}
		
		if(isset($_SESSION["LASTACCESS"]))$LASTACCESS_TEMP = $_SESSION["LASTACCESS"];
		else $LASTACCESS_TEMP = '';

		if(isset($_SESSION["UIIP"]))$UIIP_TEMP = $_SESSION["UIIP"];
		else $UIIP_TEMP = '';

		echo '
		<br />
		<br /><br />
		'.$_LANG['Now'].', '.date("d M Y H:m:s").'
		<br />
		<i>'.$_LANG['LastAccessYourAccount'].' '.$LASTACCESS_TEMP.' '.$_LANG['FromThisIp'].':'.$UIIP_TEMP.'</i>
			</fieldset>
			</td></tr></table>
			 ';
?>