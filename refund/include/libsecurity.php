<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	$extra = "";
	global $mysqli;
	require_once("include/libsql.php");

	if(isset($_SESSION["USRID"]))
	{
			ConnectDb();
			$SessionQuery	= "select * from Refund_User where UID='".$_SESSION["USRID"]."'";
			$SessionRow	= FetchDb($SessionQuery);

			if(($SessionRow->UIIP === $_SERVER["REMOTE_ADDR"]) AND ($SessionRow->UILA === $_SESSION["UILA"]) AND ($SessionRow->UIS === $_SESSION["UIS"]))
			{
				;
			}
			else
			{
				if(!isset($_SESSION["DEBUG"]))
				{ 
					$tempbasecontrol = $_SESSION["BASECONTROL"];
					$securityok = 4;
					session_destroy();
					$extra = "login.php"; //echo " burası 2.0 "; exit();
					if($tempbasecontrol != ""){session_register("BASECONTROL"); $_SESSION["BASECONTROL"] = $tempbasecontrol;}
				}
			}
	}

	if(isset($_POST["UIN"]) && isset($_POST["UIP"]))
	{
		ConnectDb();

		$SessionQuery = "select UIN, UID, UNAME, UIA, UILA, USIRNAME, UIIP, ORGID, UIL, UCOMPANY from Refund_User where UIN='".$_POST["UIN"]."' AND UIP=password('".$_POST["UIP"]."')";
		$SessionRow	= FetchDb($SessionQuery);

		if(!isset($_SESSION['security_code']) )$_SESSION['security_code'] = rand(123456789,1234567890).'GUES';
		if( $_SESSION['security_code'] == $_POST['security_code'] && !empty($_SESSION['security_code'] ) )
		{
			$securityok = 1;
		}
		else
		{ 
			$securityok = 0;
		}

		if((isset($_POST["UIN"]) && isset($SessionRow->UIN) && $SessionRow->UIN == $_POST["UIN"]) && ($_POST["UIN"]!="") && ($_POST["UIP"]!="") && ($SessionRow->UIA == 0))
		{ 
			$securityok = 5;
			session_destroy();
			$extra = "login.php";
		}
		if((isset($_POST["UIN"]) && isset($SessionRow->UIN) && $SessionRow->UIN == $_POST["UIN"]) && $securityok && $_POST["UIN"] != "" AND $_POST["UIP"] != "")
		{
			$_SESSION["USRNM"]	= $SessionRow->UNAME;
			$_SESSION["USRID"]	= $SessionRow->UID;
			$_SESSION["ORGID"]	= $SessionRow->ORGID;
			$_SESSION["UNAME"]	= $SessionRow->UNAME;
			$_SESSION["UCOMPANY"]	= $SessionRow->UCOMPANY;
			$_SESSION["XCRYPT"]= time();
			$_SESSION["USERLEVEL"]	= $SessionRow->UIL;
			$_SESSION["USIRNAME"]	= $SessionRow->USIRNAME;
			$_SESSION["UIIP"] = $_SERVER["REMOTE_ADDR"];
			$_SESSION["UILA"] = date("Y-m-d H:m:s");
			$_SESSION["LASTACCESS"] = $SessionRow->UILA;
			$_SESSION["LASTIP"] = $SessionRow->UIIP;
			$_SESSION["UIS"] = $_SESSION['security_code'];
			$_SESSION["DATEORDER"] = "3";
			$_SESSION["SEARCH"] = date("d.m.Y");
			unset($_POST["UIN"]);
			unset($_POST["UIP"]);
			unset($_SESSION['security_code']);

			if($SessionRow->UIA)
			{
				$str = "update Refund_User set UIIP = '".$_SESSION["UIIP"]."', UILA='".$_SESSION["UILA"]."', UIS='".$_SESSION["UIS"]."' where UID='".$_SESSION["USRID"]."'";
				$SessionResult	= QueryDb($str);
			}

		}
		else if(isset($_POST["UIN"]) && isset($SessionRow->UIN) && ($SessionRow->UIN == $_POST["UIN"]) AND ($_POST["UIN"]!="") AND ($_POST["UIP"]!=""))
		{
			$securityok = 2;
			session_destroy();
			$extra =  "login.php";
		}
		else
		{
			if($securityok == 0)
			{ 
				$securityok = 6;
				session_destroy();
				$extra = "login.php";
			}
			else
			{ 
				$securityok = 3;
				session_destroy();
				$extra = "login.php";
			}
		}
	}

	if(isset($_GET["Register"]))
	{
		$extra = "register.php";
	}
	else if(isset($_GET["Passport"]))
	{
		$extra = "passport.php";
	}
	else if(isset($_GET["Share"]))
	{
		$extra = "sendfriend.php";
	}
	else if(isset($_GET["Filename"]) OR isset($_GET["String"]) OR isset($_GET["Extension"]))
	{
		$extra = "libhelpbubble.php";
	}
	else if(isset($_GET["FUTURES"]))
	{
		$extra =  "libfutures.php";
	}
	else if(isset($_GET["PROJECTMANAGER"]))
	{
		$extra =  "libfutures.2.php";
	}
	else if(isset($_GET["BARCODE"]))
	{
		$extra = "libbarcode.php";
	}
	else if(!isset($_SESSION["USRNM"]))
	{ 
		if(isset($_SESSION["USRID"]))
		{
			session_destroy();
		}
		$extra = "login.php";
	}

	if(isset($_GET["SESSION"]))
	{
		if(isset($_SESSION["USRNM"]) && $_GET["SESSION"]=="CLOSE" && $_SESSION["USRNM"])
		{
			session_destroy();
			$extra = "libfutures.php";
		}
	}
?>