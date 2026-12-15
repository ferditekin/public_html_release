<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	//##################################################
	//# Bu header Ferdi Tekin tarafindan hazirlanmistir#
	//# izinsiz veya kaynak                            #
	//# belirtilmeden kullanildigi anlasilirsa         #
	//# cezai yaptirim uygulanacaktir.                 #
	//#                                                #
	//# 	                              23.08.2002   #
	//##################################################
	//# Ferdi Tekin                                    #
	//# ferditekin@gmail.com                           #
	//# tel: 0532 490 25 91                            #
	//##################################################

	//global $HOST, $DB, $USER, $PASS, $LINK;	
	/*
	$HOST	= "localhost";
	$DB		= "mtbf";
	$USER	= "root";
	$PASS	= "newpmpassword";
	
	$HOST	= "localhost";
	$DB		= "polimore_mtbf2";
	$USER	= "polimore_mtbf";
	$PASS	= "mtbf2007";
	*/

function ErrorTroubleshooterMessage($query)
{
	global $_POST, $_GET, $_SESSION, $_LANG;
	
	ob_start();
	print_r($_POST);
	print_r($_GET);
	$out1 = ob_get_contents();
	ob_end_clean();
	
	$ip = $_SERVER["REMOTE_ADDR"];
	$date = date("Y.m.d H:m:s");
	$mail = "info@polimore.com";
	$exterrorcode = rand(100000,999999);

	if(isset($_SESSION["USRID"]))$errorfrom = $_SESSION["USRID"];
	else $errorfrom = "Unkown";
	
	if(isset($_SESSION["XCRYPT"]))$errorcrypt = $_SESSION["XCRYPT"];
	else $errorcrypt = "Null";
	
	$message =
'
Fault exposed to '.$errorfrom.',

#################################
##########FAULT MESSAGE##########
#################################
Query: '.$query.'
Crypt:'.$errorcrypt.'
IP   :'.$ip.'
Vars :
'.$out1.'
#################################

Polimore Team
';

mail($mail, "Error Troubleshooter (".$exterrorcode.")", $message,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());

	$ERM = "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">
<html lang=\"en\" dir=\"ltr\" xmlns=\"http://www.w3.org/1999/xhtml\">
<head>
  <meta content=\"text/html; charset=utf-8\" http-equiv=\"content-type\" />
  <title>Error Troubleshooter</title>
  <meta name=\"copyright\" content=\"&copy; 2010 Polimore\" />
  <link href=\"img/template/design1/favicon.ico\" rel=\"shortcut icon\" />
  <link type=\"text/css\" href=\"img/template/design1/polimore.css\" rel=\"stylesheet\" />
</head>
<body>
<table class=\"table_a_rthv\" align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\">
  <tbody>
    <tr>
      <td class=\"table_a_rlt\"></td>
      <td class=\"table_a_rvt\"></td>
      <td class=\"table_a_rrt\"></td>
    </tr>
    <tr>
      <td class=\"table_a_rhl\"></td>
      <td class=\"table_a_rthl\">&nbsp;</td>
      <td class=\"table_a_rhr\"></td>
    </tr>
    <tr>
      <td class=\"table_a_rhl\"></td>
      <td class=\"table_a_rvb\"></td>
      <td class=\"table_a_rhr\"></td>
    </tr>
    <tr class=\"table_a_rthvb\">
      <td class=\"table_a_rhl\"></td>
      <td rowspan=\"2\" class=\"table_a_rthvb\">
 
      </td>
      <td class=\"table_a_rhr\"></td>
    </tr>
    <tr bgcolor=\"#e1e1e1\">
      <td class=\"table_b_rlb\"></td>
      <td class=\"table_b_rrb\"></td>
    </tr>
    <tr height=\"1\">
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td class=\"table_a_rlt\"></td>
      <td class=\"table_a_rvt\"></td>
      <td class=\"table_a_rrt\"></td>
    </tr>
    <tr>
      <td class=\"table_a_rhl\"></td>
      <td class=\"table_a_ttext1\">
      <table width=\"100%\">
        <tbody>
          <tr>
            <td valign=\"top\" width=\"130\" align=\"center\"><br/>
            <img src=\"img/template/design1/24-message-warn.gif\"/><br/>
			<strong>ETS</strong><br/>Error Troubleshooter<br/><br/><br/>
            </td>
            <td valign=\"top\">
            <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
              <tbody>
                <tr>
                  <td class=\"table_b_rlt\"></td>
                  <td class=\"table_b_rvt\"></td>
                  <td class=\"table_b_rrt\"></td>
                </tr>
                <tr>
                  <td class=\"table_b_rhl\"></td>
                  <td class=\"table_b_ttext1j\" valign=\"top\"><br/><strong>Error Message</strong><br/>
				 An unexpected error occurred, will be examined to eliminate. Please make other transactions to <br/><br/><strong>1.</strong> go to the <a href='index.php' class='table_a_ttext1lb'>".$_LANG["Product"]."</a> <br/>or<br/><strong>2.</strong> <a href='javascript:history.back(1)' class='table_a_ttext1lb'>".$_LANG["GoToBack"]."</a>
				<br/><br/>
				Extended error code: ".$exterrorcode."
				 <br/><br/>
				 </td>
                  <td class=\"table_b_rhr\"></td>
                </tr>
                <tr>
                  <td class=\"table_b_rlb\"></td>
                  <td class=\"table_b_rvb\"></td>
                  <td class=\"table_b_rrb\"></td>
                </tr>
              </tbody>
            </table>
            </td>
          </tr>
        </tbody>
      </table>
      </td>
      <td class=\"table_a_rhr\"></td>
    </tr>
    <tr>
      <td class=\"table_a_rlb\"></td>
      <td class=\"table_a_rvb\"></td>
      <td class=\"table_a_rrb\"></td>
    </tr>
    <tr height=\"1\">
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr bgcolor=\"#dedefe\">
      <td class=\"table_a_rlt\"></td>
      <td class=\"table_a_rvt\"></td>
      <td class=\"table_a_rrt\"></td>
    </tr>
    <tr class=\"table_a_rthvr\">
      <td class=\"table_a_rhl\"></td>
      <td class=\"copyright\"><a href='http://www.polimore.com'><span class=\"poli\">Poli</span><span class=\"more\">more</span></a><span class=\"copyright\"> &copy; <a href='http://mtbf.polimore.com' class='copyright'>MTBF Calculator</a> ".date("Y")."<br/></span><span class=\"copyright\"> All right reserved. </span></td>
      <td class=\"table_a_rhr\"></td>
    </tr>
    <tr>
      <td class=\"table_a_rlb\"></td>
      <td class=\"table_a_rvb\"></td>
      <td class=\"table_a_rrb\"></td>
    </tr>
  </tbody>
</table>
</body>
</html>";
	
	return $ERM;
}
	
function ConnectDb()
{
	global $HOST, $DB, $PASS, $USER;
	$HOST	= "localhost";
	$DB	= "polimore_mtbf2";
	$USER	= "polimore_mtbf";
	$PASS	= "mtbf2007";
	//$HOST	= "localhost";
	//$DB	= "mtbf";
	//$USER	= "root";
	//$PASS	= "fferditekintp0l1m0r3";
	$LINK = mysql_connect($HOST, $USER, $PASS)
		or die(ErrorTroubleshooterMessage($LINK));
	mysql_select_db($DB)
		or die(ErrorTroubleshooterMessage($LINK));
}

function CloseDb()
{
	global $LINK;
	mysql_close($LINK)
		or die(ErrorTroubleshooterMessage($LINK));
}

function QueryDb($querystring)
{
	global $LINK;
	$result = mysql_query($querystring)
		or die(ErrorTroubleshooterMessage($querystring));
	return $result;
}

function FetchDb($querystring)
{
	global $LINK;
	$result = mysql_query($querystring." limit 0,1")
		or die(ErrorTroubleshooterMessage($querystring." limit 0,1"));
	$fetch = mysql_fetch_assoc($result);
	return $fetch;
}

function FetchDbl($querystring)
{
	global $LINK;
	$result = mysql_query($querystring)
		or die(ErrorTroubleshooterMessage($querystring));
	$fetch = mysql_fetch_assoc($result);
	return $fetch;
}

function FetchDb2($querystring)
{
	global $LINK;
	$Result = mysql_query($querystring)
		or die(ErrorTroubleshooterMessage($querystring));
	$Rows[0]["_count"] = 0;
	$i = 0;
	while($Row = mysql_fetch_assoc($Result))
	{
		foreach($Row as $key => $value)
		{
			$Rows[$i][$key] = $value;
		}
		$i++;
	}
	$Rows[0]["_count"] = $i;
	return $Rows;
}

function getGeoLacation($ClientIp)
{ 
	$NetGeoURL = "http://netgeo.caida.org/perl/netgeo.cgi?target=".$ClientIp;
	//$NetGeoURL = "http://www.netip.de/search?query=".$ClientIp;
	//$NetGeoURL = "http://api.hostip.info/get_html.php?ip=".$ClientIp."&position=true";
	//$NetGeoURL = "http://maxwell-media.com/domain-city-country-geo-location-region/custom-ip-info-and-ip-lookup/ip_info.php?ip=".$ClientIp;
  
	if($NetGeoFP = fopen($NetGeoURL,r))
	{ 
		ob_start();
		
		fpassthru($NetGeoFP);
		$NetGeoHTML = ob_get_contents();
		ob_end_clean();
		
		fclose($NetGeoFP);
	}
	preg_match ("/LAT:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element LAT");
	$location["Latitude"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/LONG:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element LONG");
	$location["Longitude"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/TARGET:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element TARGET");
	$location["Target"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/NAME:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element NAME");
	$location["Name"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/NUMBER:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element NUMBER");
	$location["Number"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/CITY:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element CITY");
	$location["City"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/STATE:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element STATE");
	$location["State"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/COUNTRY:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element COUNTRY");
	$location["Country"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/LAT_LONG_GRAN:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element LAT_LONG_GRAN");
	$location["Gran"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/LAST_UPDATED:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element LAST_UPDATED");
	$location["Updated"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/NIC:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element NIC");
	$location["Nic"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/LOOKUP_TYPE:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element LOOKUP_TYPE");
	$location["Lookup"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/RATING:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element RATING");
	$location["Rating"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/DOMAIN_GUESS:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element DOMAIN_GUESS");
	$location["Domain"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/STATUS:(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element STATUS");
	$location["Status"] = preg_replace('/\s\s+/','', $temp[1]);
	preg_match ("/VERSION=(.*)<br>/i", $NetGeoHTML, $temp) or die("Could not find element VERSION");
	$location["Version"] = preg_replace('/\s\s+/','', $temp[1]);
	
	return $location;
}

function getGeoLocation($ClientIp)
{ 
	require_once("include/config.geo.php");
	$GEOLINK = mysql_connect($GEOHOST, $GEOUSER, $GEOPASS)
		or die(ErrorTroubleshooterMessage($GEOLINK));
	mysql_select_db($GEODB)
		or die(ErrorTroubleshooterMessage($GEOLINK));
	
	$ABCD = explode(".",$ClientIp);
	
	$ip = (($ABCD[0]*256+$ABCD[1])*256+$ABCD[2])*256;
	$sql = "SELECT * FROM `ip_group_city` where `ip_start` <= ".$ip." order by ip_start desc limit 1";
	$result = mysql_query($sql, $GEOLINK)
		or die(ErrorTroubleshooterMessage($sql));
	$fetch = mysql_fetch_assoc($result);

	$sql2 = "SELECT * FROM `iso3166_countries` where code='".$fetch["country_code"]."' limit 1";
	$result2 = mysql_query($sql2, $GEOLINK)
		or die(ErrorTroubleshooterMessage($sql2));
	$fetch2 = mysql_fetch_assoc($result2);

	$location["Latitude"] = $fetch["latitude"];
	$location["Longitude"] = $fetch["longitude"];
	$location["Country"] = $fetch2["name"];
	$location["State"] = $fetch["region_code"]." ".$fetch["zipcode"];
	$location["City"] = $fetch["city"];

	mysql_close($GEOLINK);
	ConnectDb();
	return $location;
}

function setGeoCounter()
{ 
	global $_SERVER, $_SESSION;
	$ip = $_SERVER['REMOTE_ADDR'];
	//if($ip == "127.0.0.1")
	//{
	//	//$ip = rand(0,256).".".rand(0,256).".".rand(0,256).".".rand(0,256).".";
	//}
	if(isset($_SESSION["UIS"]))$uis = $_SESSION["UIS"];
	else $uis = "";
	if(isset($_SESSION["USRID"]))$uid = $_SESSION["USRID"];
	else $uid = "";
	$utime = time();
	$uctime = ($utime - (43400));
	$COUNTRYT = "";
	
	ConnectDb();
	
	if($uis != "" && $uid != "")
	{   
		$string = "select ID, Counter from Geo_Location where UID='".$uid."' AND SID='".$uis."' AND IP='".$ip."' AND UT>'".$uctime."'";
		$result1 = FetchDb($string);
		if($result1["ID"] > 0)
		{
			$counter = $result1["Counter"] + 1;
			$de = date("Y-m-d");
			$te = date("H:m:s");
			$string = "update Geo_Location set Counter='".$counter."', DE='".$de."', TE='".$te."' where ID = '".$result1["ID"]."'";
			QueryDb($string);
		}
		else
		{
			$DATA = getGeoLocation($ip);
			$DATA["IP"] = $ip;
			$DATA["UID"] = $uid;
			$DATA["UIN"] = $_SESSION["UNAME"];
			$DATA["SID"] = $uis;
			$DATA["DS"] = date("Y-m-d");
			$DATA["TS"] = date("H:m:s");
			$DATA["DE"] = date("Y-m-d");
			$DATA["TE"] = date("H:m:s");
			$DATA["Counter"] = 1;
			$DATA["Application"] = "http//mtbf.polimore.com";
			$TEMP = $DATA;
			$values = "";
			$valuen = "";
			foreach($TEMP as $key => $value)
			{
				if($value != "")
				{
					$values .= $key.", ";
					$valuen .= "\"".$value."\", ";
					if($key == "Country")
					{
						$COUNTRYT = $value;
					}
				}
			}
			
			$string = "select count(*) from Geo_Location where 1";
			$resultgeo = FetchDb($string);
			if($resultgeo["count(*)"] > 30000)
			{
				$string = "delete from Geo_Location where 1 order by DS limit 20000";
				QueryDb($string);
			}
			
			$values .= "UT";
			$valuen .= "\"".$utime."\"";
			$string = "insert into Geo_Location (".$values.") values (".$valuen.")";
			$_SESSION["COUNTRY"] = $COUNTRYT;
			QueryDb($string);
			
		}
	}
	else
	{
		$uis = md5(session_id()); //$_REQUEST['PHPSESSID'];
		$string = "select ID, Counter from Geo_Location where UID='".$uid."' AND SID='".$uis."' AND IP='".$ip."' AND UT>'".$uctime."'";
		$result1 = FetchDb($string);
		if($result1["ID"] > 0)
		{
			$counter = $result1["Counter"] + 1;
			$de = date("Y-m-d");
			$te = date("H:m:s");
			$string = "update Geo_Location set Counter='".$counter."', DE='".$de."', TE='".$te."' where ID = '".$result1["ID"]."'";
			QueryDb($string);
		}
		else
		{
			$DATA = getGeoLocation($ip);
			$DATA["IP"] = $ip;
			$DATA["UID"] = 0;
			$DATA["UIN"] = 0;
			$DATA["SID"] = $uis;
			$DATA["DS"] = date("Y-m-d");
			$DATA["TS"] = date("H:m:s");
			$DATA["DE"] = date("Y-m-d");
			$DATA["TE"] = date("H:m:s");
			$DATA["Counter"] = 1;
			$DATA["Application"] = "http//mtbf.polimore.com";
			$TEMP = $DATA;
			$values = "";
			$valuen = "";
			foreach($TEMP as $key => $value)
			{
				if($value != "")
				{
					$values .= $key.", ";
					$valuen .= "\"".$value."\", ";
					if($key == "Country")
					{
						$COUNTRYT = $value;
					}
				}
			}
			
			$string = "select count(*) from Geo_Location where 1";
			$resultgeo = FetchDb($string);
			if($resultgeo["count(*)"] > 30000)
			{
				$string = "delete from Geo_Location where 1 order by DS limit 20000";
				QueryDb($string);
			}
			
			$values .= "UT";
			$valuen .= "\"".$utime."\"";
			$string = "insert into Geo_Location (".$values.") values (".$valuen.")";
			$_SESSION["COUNTRY"] = $COUNTRYT;
			QueryDb($string);
		}
	}
}

function GETpi_E($Section, $Subsection, $Name)
{
	global $LINK;
	$query = "select * from pi_E where MSID='".$Section."' AND MSSID='".$Subsection."'";

	if($Name) { $query .= " AND Name='".$Name."'"; }

	$Result = QueryDb($query);
	$ReturnResult = mysql_fetch_assoc($Result);
	return $ReturnResult;
}

function piEListBox($Default="")
{
	global $_LANG;
	$GB = $GF = $GM = $NS = $NU = $AIC = "";
	$AUC = $AUF = $ARW = $SF = $MF = $MF = $ML = $CL = "";
	if($Default == "")
	{
		$GB = "selected";
	}
	else
	{
		$$Default = "selected";
	}
		echo
		'
	<select name="piEValue" >
     <option '.$GB.' value="GB">'.$_LANG["Environment"]["GB"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["GB"]["Desc"].'</option>
     <option '.$GF.' value="GF">'.$_LANG["Environment"]["GF"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["GF"]["Desc"].'</option>
     <option '.$GM.' value="GM">'.$_LANG["Environment"]["GM"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["GM"]["Desc"].'</option>
     <option '.$NS.' value="NS">'.$_LANG["Environment"]["NS"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["NS"]["Desc"].'</option>
     <option '.$NU.' value="NU">'.$_LANG["Environment"]["NU"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["NU"]["Desc"].'</option>
	 <option '.$AIC.' value="AIC">'.$_LANG["Environment"]["AIC"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["AIC"]["Desc"].'</option>
	 <option '.$AIF.' value="AIF">'.$_LANG["Environment"]["AIF"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["AIF"]["Desc"].'</option>
	 <option '.$AUC.' value="AUC">'.$_LANG["Environment"]["AUC"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["AUC"]["Desc"].'</option>
	 <option '.$AUF.' value="AUF">'.$_LANG["Environment"]["AUF"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["AUF"]["Desc"].'</option>
	 <option '.$ARW.' value="ARW">'.$_LANG["Environment"]["ARW"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["ARW"]["Desc"].'</option>
	 <option '.$SF.' value="SF">'.$_LANG["Environment"]["SF"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["SF"]["Desc"].'</option>
	 <option '.$MF.' value="MF">'.$_LANG["Environment"]["MF"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["MF"]["Desc"].'</option>
	 <option '.$ML.' value="ML">'.$_LANG["Environment"]["ML"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["ML"]["Desc"].'</option>
	 <option '.$CL.' value="CL">'.$_LANG["Environment"]["CL"]["Symbol"].' '.$_LANG["Variable"]["Arrow"].' '.$_LANG["Environment"]["CL"]["Desc"].'</option>
       </select>
	  ';
}

function piEListBox2($Default="")
{
	if($Default == "")
	{
		$GB = "selected";
	}
	else
	{
		$$Default = "selected";
	}
		echo
		'
	<select name="piEValue"  enabled>
     <option '.$GB.' value="GB" selected>GB</option>
     <option '.$GF.' value="GF">GF</option>
     <option '.$GM.' value="GM">GM</option>
     <option '.$NS.' value="NS">NS</option>
     <option '.$NU.' value="NU">NU</option>
	 <option '.$AIC.' value="AIC">AIC</option>
	 <option '.$AIF.' value="AIF">AIF</option>
	 <option '.$AUC.' value="AUC">AUC</option>
	 <option '.$AUF.' value="AUF">AUF</option>
	 <option '.$ARW.' value="ARW">ARW</option>
	 <option '.$SF.' value="SF">SF</option>
	 <option '.$MF.' value="MF">MF</option>
	 <option '.$ML.' value="ML">ML</option>
	 <option '.$CL.' value="CL">CL</option>
       </select>
	  ';
}

function piQListBox($MSID, $MSSID, $Default="")
{
	global $LINK, $_LANG;
	ConnectDb();
	//print $Default; die();
	$QueryS = "select * from pi_Q Where MSID='".$MSID."' AND MSSID='".$MSSID."'";
	$ResultS= QueryDb($QueryS);
	print "\n\t<select name=\"piQValue\">";
	if($Default == ""){$s1 = "selected";}
	else if($Default == $piQ["JANTXV"]){ $s1 = "selected"; }
	else if($Default == $piQ["JANTX"])$s2 = "selected";
	else if($Default == $piQ["JAN"]){$s3 = "selected"; }
	else if($Default == $piQ["Lower"])$s4 = "selected";
	else if($Default == $piQ["Plastic"])$s5 = "selected";
	while($piQ = mysql_fetch_assoc($ResultS))
	{
		if($piQ["JANTXV"]!=0)
		{
			if($piQ["JANTXV"] == $Default)print "\n\t\t<option value='".$piQ["JANTXV"]."' selected>".$_LANG["Quality"]["JANTXV"]["Desc"]."</option>";
			else print "\n\t\t<option value='".$piQ["JANTXV"]."'>".$_LANG["Quality"]["JANTXV"]["Desc"]."</option>";
		}
		if($piQ["JANTX"]!=0)
		{
			if($piQ["JANTX"] == $Default)print "\n\t\t<option value='".$piQ["JANTX"]."' selected>".$_LANG["Quality"]["JANTX"]["Desc"]."</option>";
			else print "\n\t\t<option value='".$piQ["JANTX"]."'>".$_LANG["Quality"]["JANTX"]["Desc"]."</option>";
		}
		if($piQ["JAN"]!=0)
		{
			if($piQ["JAN"] == $Default)print "\n\t\t<option value='".$piQ["JAN"]."' selected>".$_LANG["Quality"]["JAN"]["Desc"]."</option>";
			else print "\n\t\t<option value='".$piQ["JAN"]."'>".$_LANG["Quality"]["JAN"]["Desc"]."</option>";
		}
		if($piQ["Lower"]!=0)
		{
			if($piQ["Lower"] == $Default)print "\n\t\t<option value='".$piQ["Lower"]."' selected>".$_LANG["Quality"]["Lower"]["Desc"]."</option>";
			else print "\n\t\t<option value='".$piQ["Lower"]."'>".$_LANG["Quality"]["Lower"]["Desc"]."</option>";
		}
		if($piQ["Plastic"]!=0)
		{
			if($piQ["Plastic"] == $Default)print "\n\t\t<option value='".$piQ["Plastic"]."' selected>".$_LANG["Quality"]["Plastic"]["Desc"]."</option>";
			else print "\n\t\t<option value='".$piQ["Plastic"]."'>".$_LANG["Quality"]["Plastic"]["Desc"]."</option>";
		}
	}
	print "\n\t</select>\n";
}

function piQListBox2($Default="")
{
	if($Default == "")$JANTXV = "selected";
	else $$Default = "selected";
	echo
	'
	<select name="piQValue" >
        <option value="JANTXV" '.$JANTXV.'>JANTXV</option>
        <option value="JANTX" '.$JANTX.'>JANTX</option>
        <option value="JAN" '.$JAN.'>JAN</option>
        <option value="Lower" '.$Lower.'>Lower</option>
        <option value="Plastic" '.$Plastic.'>Plastic</option>
      </select>
  ';
}

function ComboBoxList($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField)
{
	global $LINK;
	ConnectDB();
	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default=0;
	print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'>";
	while($row = mysql_fetch_assoc($Result))
	{
		if($Default == $row[$ValueField])
		{
			print "\n\t\t<option value=\"".$row[$ValueField]."\" selected>".$row[$LabelField]."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row[$ValueField]."'>".$row[$LabelField]."</option>";
		}
	};
	print "\n\t</select>\n";
}

	function ComboBoxList2($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField, $JavaText)
	{
		global $LINK;
		ConnectDB();
		$Result = QueryDb($ComboQuery);
		if(!isset($Default)) $Default=0;

		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."' ".$JavaText.">";
		while($row = mysql_fetch_assoc($Result))
		{
			if($Default == $row[$ValueField])
			{
				print "\n\t\t<option value='".$row[$ValueField]."' selected>".$row[$LabelField]."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row[$ValueField]."'>".$row[$LabelField]."</option>";
			}
		};
		print "\n\t</select>\n";
	}
	
	function ComboBoxList3($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField, $JavaText)
	{
		global $LINK;
		ConnectDB();
		$Result = QueryDb($ComboQuery);
		if(!isset($Default)) $Default=0;

		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."' ".$JavaText.">";
		while($row = mysql_fetch_assoc($Result))
		{
			if($Default == $row[$ValueField])
			{
				print "\n\t\t<option value='".$row[$ValueField]."' selected>".$row[$LabelField].":".$row["MTBF"]." Hours ( ".$row["CompanyName"]." )</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row[$ValueField]."'>".$row[$LabelField].":".$row["MTBF"]." Hours ( ".$row["CompanyName"]." )</option>";
			}
		};
		print "\n\t</select>\n";
	}

function DeleteNode($tree, $node, $table)
{
	ConnectDb();
	$str = "delete from ".$table." where Tree='".$tree."' AND Node='".$node."'";
	//echo $str."<br>";
	QueryDb($str);
}

function SearchRoot($TreeNumber, $RootNumber, $TableName)
{
	ConnectDb();
	$str = "select * from ".$TableName." where Tree='".$TreeNumber."' AND Root='".$RootNumber."'";
	//echo $str."<br>";
	$RootRow = FetchDb($str);


	if($RootRow["Node"] != 0)
	{
		$RootRow["OK"] =  1;
		return $RootRow;
	}
	else
	{
		$RootRow["OK"]= 0;
		return $RootRow;
	}
}

function SearchNode($tree, $node, $table)
{
	ConnectDb();
	$str = "select * from ".$table." where Tree='".$tree."' AND Node='".$node."'";
	$NodeRow = FetchDb($str);

	if($NodeRow["Node"] != 0)
	{
		$NodeRow["OK"] = 1;
		return $NodeRow;
	}
	else
	{
		$NodeRow["OK"]= 0;
		return $NodeRow;
	}
}

function  GetTreeName($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	$str = "select * from Mtbf_Tree where (Tree='".$TreeNameNumber."' AND User='".$_SESSION["USRID"]."')";
	$Result = FetchDb($str);
	return $Result;
}

function  GetNodeName($TreeNodeNumber)
{
	global $_SESSION;
	ConnectDb();
	$str = "select * from Mtbf_Tree where (Node='".$TreeNodeNumber."' AND User='".$_SESSION["USRID"]."')";
	$Result = FetchDb($str);
	return $Result;
}

function TextHighSort($a, $b)
{
	if ($a["Text"] == $b["Text"]) return 0;
	return ($a["Text"] < $b["Text"]) ? -1 : 1;
}

function NameHighSort($a, $b)
{
	if ($a["Name"] == $b["Name"]) return 0;
	return ($a["Name"] > $b["Name"]) ? -1 : 1;
}

function TextHighSort2( $a, $b)
{
    if ($a['Text'] == $b['Text']) {
        return 0;
    }
    return ($a['Text'] > $b['Text']) ? -1 : 1;
}

function TextHighSort3( $a, $b)
{
    if (strcmp($a['Text'],$b['Text']) == 0) {
        return 0;
    }
    return (strcmp($a['Text'],$b['Text'])) ? -1 : 1;
}

function Tree($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	$query = "select * from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
	$ResultCache = FetchDb($query);
	if($ResultCache["Data"] != "")
	{
		$WR = unserialize($ResultCache["Data"]);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$Tree = $TreeNameNumber;
	
		$Tree *= -1;
		$str = "select Tree, Root, Node, Name, LOGIC from Mtbf_Tree where ((Tree='".$Tree."' OR Tree='-".$Tree."') AND User='".$_SESSION["USRID"]."') Order by Node DESC";
		$rst = FetchDb2($str);
		$rst2 = $rst;
		
		foreach($rst2 as $key => $value)
		{
			$rst3[$value["Node"]] = $value;
		}
		
		$rst4 = $rst3;
		
		$maxlen = 0;
		$maxhigh = 0;
		$y = 0;
		foreach($rst4 as $key => $value)
		{
			$i = $value["Node"];
			$rst3[$value["Node"]]["High"] = 0;
			do
			{
				$i = $rst3[$i]["Root"];
				$rst3[$value["Node"]]["High"]++;
			}while($rst3[$i]["Tree"] > 0);
			if($rst3[$value["Node"]]["High"] > $maxhigh)$maxhigh = $rst3[$value["Node"]]["High"];
			if($rst3[$value["Node"]]["Tree"] < 0)$rst3[$value["Node"]]["High"] = 0;
			$rst3[$value["Node"]]["Text2"] = $y;
			$y++;
		}
		$maxlen = strlen($y);
		
		$rst4 = $rst3;
		
		
		$patterns[0] = 'A';    
		$patterns[1] = 'B';
		$patterns[2] = 'C';
		$patterns[3] = 'D';
		$patterns[4] = 'E';
		$patterns[5] = 'F';
		$patterns[6] = 'G';
		$patterns[7] = 'H';
		$patterns[8] = 'I';
		$patterns[9] = 'J';
		$replacements[0] = '/0/'; 
		$replacements[1] = '/1/';
		$replacements[2] = '/2/';
		$replacements[3] = '/3/';
		$replacements[4] = '/4/';
		$replacements[5] = '/5/';
		$replacements[6] = '/6/';
		$replacements[7] = '/7/';
		$replacements[8] = '/8/';
		$replacements[9] = '/9/';
     
		
		foreach($rst4 as $key => $value)
		{
			$i = $value["Node"];
			do
			{
				if(!isset($rst3[$value["Node"]]["Text"]))$rst3[$value["Node"]]["Text"] = str_pad($rst3[$value["Node"]]["Text2"]."", $maxlen, "0", STR_PAD_LEFT);
				if($rst3[$value["Node"]]["Tree"] > 0)$rst3[$value["Node"]]["Text"] = str_pad($rst3[$rst3[$i]["Root"]]["Text2"]."",$maxlen,"0",STR_PAD_LEFT).$rst3[$value["Node"]]["Text"];
				$i = $rst3[$i]["Root"];
			}while($rst3[$i]["Tree"] > 0);
			$rst3[$value["Node"]]["Text"] = str_pad($rst3[$value["Node"]]["Text"],((1+$maxhigh)*($maxlen)),"9",STR_PAD_RIGHT)."9";
			$rst3[$value["Node"]]["Text"] = preg_replace($replacements, $patterns, $rst3[$value["Node"]]["Text"]);
		}
		
		usort($rst3, "TextHighSort2");
		
		$i = 0;
		foreach($rst3 as $key => $value)
		{
			if($value["Tree"] > 0)
			{
				unset($value["Text"]);
				$WR[$i] = $value;
				$i++;
			}
		}
		$WR[$i]["Node"] = 0;

		$ldate = date("Y-m-d");
		$serialize = serialize($WR);
		
		$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Mtbf_Log (`UID`, `Name`, `Type`, `LDate`, `Data`  ) values('".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		return $WR;
	}
}

function TreeY($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	$query = "select * from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
	$ResultCache = FetchDb($query);
	if($ResultCache["Data"] != "")
	{
		$WR = unserialize($ResultCache["Data"]);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$Tree = $TreeNameNumber;
	
		$Tree *= -1;
		$str = "select Tree, Root, Node, Name, LOGIC from Mtbf_Tree where ((Tree='".$Tree."' OR Tree='-".$Tree."') AND User='".$_SESSION["USRID"]."') ";
		$rst = FetchDb2($str);
		$rst2 = $rst;
		
		foreach($rst2 as $key => $value)
		{
			$rst3[$value["Node"]] = $value;
		}
		
		$rst4 = $rst3;
		
		$maxlen = 0;
		$maxhigh = 0;
		foreach($rst4 as $key => $value)
		{
			$i = $value["Node"];
			$rst3[$value["Node"]]["High"] = 0;
			do
			{
				if(strlen("".$rst3[$rst3[$i]["Root"]]["Node"]) > $maxlen)$maxlen = strlen("".$rst3[$rst3[$i]["Root"]]["Node"]);
				$i = $rst3[$i]["Root"];
				$rst3[$value["Node"]]["High"]++;
			}while($rst3[$i]["Tree"] > 0);
			if($rst3[$value["Node"]]["High"] > $maxhigh)$maxhigh = $rst3[$value["Node"]]["High"];
			if($rst3[$value["Node"]]["Tree"] < 0)$rst3[$value["Node"]]["High"] = 0;
		}
		
		$rst4 = $rst3;
		
		foreach($rst4 as $key => $value)
		{
			$i = $value["Node"];
			do
			{
				if(!isset($rst3[$value["Node"]]["Text"]))$rst3[$value["Node"]]["Text"] = str_pad($rst3[$value["Node"]]["Node"]."", $maxlen, "A", STR_PAD_LEFT);
				//if($rst3[$value["Node"]]["Tree"] > 0)$rst3[$value["Node"]]["Text"] = str_pad($rst3[$rst3[$i]["Root"]]["Node"]."",$maxlen,"A",STR_PAD_LEFT).$rst3[$value["Node"]]["Text"];
				if($rst3[$value["Node"]]["Tree"] > 0)$rst3[$value["Node"]]["Text"] = str_pad($rst3[$rst3[$i]["Root"]]["Node"]."",$maxlen,"A",STR_PAD_LEFT).$rst3[$value["Node"]]["Text"];
				$i = $rst3[$i]["Root"];
			}while($rst3[$i]["Tree"] > 0);
			$rst3[$value["Node"]]["Text"] = "P".str_pad($rst3[$value["Node"]]["Text"],((1+$maxhigh)*($maxlen)),"9",STR_PAD_RIGHT)."Z";
			//$rst3[$value["Node"]]["Text"] = $rst3[$value["Node"]]["Text"] + 0;
		}
		
		usort($rst3, "TextHighSort2");
		
		$i = 0;
		foreach($rst3 as $key => $value)
		{
			if($value["Tree"] > 0)
			{
				//unset($value["Text"]);
				$WR[$i] = $value;
				$i++;
			}
		}
		$WR[$i]["Node"] = 0;
		
		print_r($WR);
		
		$ldate = date("Y-m-d");
		$serialize = serialize($WR);
		
		$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Mtbf_Log (`UID`, `Name`, `Type`, `LDate`, `Data`  ) values('".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		
		return $WR;
	}
}

function TreeX($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	$query = "select * from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
	$ResultCache = FetchDb($query);
	if($ResultCache["Data"] != "")
	{
		$WR = unserialize($ResultCache["Data"]);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$TempTreeName = "tree".$_SESSION["USRID"];
		$Tree = $TreeNameNumber;
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
	
		$Tree *= -1;
		$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, LOGIC from Mtbf_Tree where (Tree='".$Tree."' AND User='".$_SESSION["USRID"]."') order by Node";
		QueryDb($str);
	
		$CH = SearchRoot($Tree, $Tree, $TempTreeName);
		$CH["OK"] = 1;
		$CH["Node"] = $Tree;
	
		while($CH["OK"] != 0)
		{
			$CH_TEMP = $CH;
			$CH = SearchRoot($Tree, $CH["Node"], $TempTreeName);
	
			if($CH["OK"] == 1)
			{
				$i = 0;
				while($WR[$i]["Node"] != 0 && $WR[$i]["Node"] != $CH["Node"])$i++;
					if($WR[$i]["Node"] == 0)
					{
	
						$WR[$i]["Node"] = $CH["Node"];
						$WR[$i]["Root"] = $CH["Root"];
						$WR[$i]["Name"] = $CH["Name"];
						$WR[$i]["LOGIC"] = $CH["LOGIC"];
						$WR[$i]["Tree"] = $Tree;
						$WR[$i]["High"] = $High;
						$i++;
						$High++;
						$WR[$i]["Node"] = 0;
						//print $CH["Root"]."-".$CH["Node"]."-".$CH["Name"]."<br>";
	
					}
					else if($WR != 0)
					{
						$High++;
						if($WR[$i]["Node"] == $CH["Node"]);
					}
	
			}
			else if($CH["OK"] == 0)
			{
				$High--;
				DeleteNode($Tree, $CH_TEMP["Node"], $TempTreeName);
				if(isset($CH_TEMP["Root"]))$CH = SearchNode($Tree, $CH_TEMP["Root"], $TempTreeName);
				if($CH["OK"] == 0)
				{
					$High=1;
					$CH = SearchRoot($Tree, $Tree, $TempTreeName);
					$CH["Node"] = $Tree;
				}
			}
		};
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
		
		$ldate = date("Y-m-d");
		$serialize = serialize($WR);
		
		$query = "delete from Mtbf_Log where UID='".$_SESSION["USRID"]."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Mtbf_Log (`UID`, `Name`, `Type`, `LDate`, `Data`  ) values('".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		
		return $WR;
	}
}

function SelectTreeBox($STBName)
  {
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		echo $_LANG['Notice']['49'];
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'>";
		while($Row = mysql_fetch_assoc($Result))
		{
			print "\n\t\t<option value='".$Row["Tree"]."'>".$Row["Name"]."</option>";
		}
		print "\n</select>\n";
	}
  }
  
function SelectTreeBoxSelected($STBName, $Tree)
  {
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		echo $_LANG['Notice']['49'];
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'>";
		while($Row = mysql_fetch_assoc($Result))
		{
			if($Tree == $Row["Tree"])
			{
				print "\n\t\t<option value='".$Row["Tree"]."' selected>".$Row["Name"]."</option>";
			}
			else print "\n\t\t<option value='".$Row["Tree"]."'>".$Row["Name"]."</option>";
		}
		print "\n</select>\n";
	}
  }

function CheckTreeBox($STBName)
  {
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		return 0;
	}
	else
	{
		return $Row["count(*)"];
	}
  }

function SelectTreeNodeBox($TreeName)
  {
  	global $_SESSION;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where ((Tree='".-$TreeName."' OR Tree='".$TreeName."') AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		return $_LANG['Notice']['51'];
	}
	else
	{
		$TREENAME = GetTreeName($TreeName);
		$TREE = Tree($TreeName);
		$str = "select * from Mtbf_Tree where ((Tree='".-$TreeName."' OR Tree='".$TreeName."') AND User ='".$_SESSION["USRID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='SelectTreeNodeBox'>";
		
		$i=0;
		
		if($TREENAME["LOGIC"] == "VOID")$logicsymbol = "";
		else $logicsymbol = "(".$TREENAME["LOGIC"].")";
		
		print "\n\t\t<option value='".$TREENAME["Node"]."'>".$TREENAME["Name"]." ".$logicsymbol."</option>";
		while($TREE[$i]["Node"] != 0)
		{
			if($TREE[$i]["LOGIC"] == "VOID")$logicsymbol = "";
			else $logicsymbol = "(".$TREE[$i]["LOGIC"].")";
		
			$height = "";
			for($j=0; $j <= $TREE[$i]["High"]; $j++)$height .= "&nbsp; ";
			print "\n\t\t<option value='".$TREE[$i]["Node"]."'>".$height.$TREE[$i]["Name"]." ".$logicsymbol."</option>";
			$i++;
		}
		print "\n</select>\n";
	}
}

function SelectTreeBoxScript($STBName)
  {
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		echo $_LANG['Notice']['49'];
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'  onchange='setCities(this)'>";
		$jk = 0;
		while($Row = mysql_fetch_assoc($Result))
		{
			if($jk == 0)
			{
				print "\n\t\t<option value='0'>Select system tree...</option>";
				$jk = 1;
			}
			print "\n\t\t<option value='".$Row["Tree"]."'>".$Row["Name"]."</option>";
		}
		print "\n</select>\n";
	}
  }

function SelectTreeNodeBoxScript()
  {
  	global $_SESSION;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where ((Tree < 0) AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	
	if($Row["count(*)"] >0)
	{
		$str = "select * from Mtbf_Tree where ((Tree < 0) AND User ='".$_SESSION["USRID"]."') order by Tree";
		$Result1 = QueryDb($str);
		$Trees[0]["count"] = 0;
		$Tress[0]["Tree"] = "0";
		$Tress[0]["Name"] = "0";
		$Tress[0]["LOGIC"] = "";
		$j = 0;
		while($Row = mysql_fetch_assoc($Result1))
		{
			$Trees[$j]["Tree"] = $Row["Tree"];
			$Trees[$j]["Name"] = $Row["Name"];
			$Trees[$j]["Node"] = $Row["Node"];
			$Trees[$j]["LOGIC"] = $Row["LOGIC"];
			$j++;
		}	
		$Trees[0]["count"] = $j;
		
		for($k = 0; $k < $j; $k++)
		{
			$str = "select count(*) from Mtbf_Tree where ((Tree='".-$Trees[$k]["Tree"]."' OR Tree='".$Trees[$k]["Tree"]."') AND User ='".$_SESSION["USRID"]."')";
			$Row = FetchDb($str);
			if($Row["count(*)"] <= 0)
			{
				return $_LANG['Notice']['51'];
			}
			else
			{
				$str = "select * from Mtbf_Tree where ((Tree='".-$Trees[$k]["Tree"]."' OR Tree='".$Trees[$k]["Tree"]."') AND User ='".$_SESSION["USRID"]."') order by Node";
				$TREETEMP = Tree(($Trees[$k]["Tree"]));
				//print_r($TREETEMP);
				//$Result = QueryDb($str);
				
				if($Trees[$k]["LOGIC"] == "AND")$logicsymbol = " (AND)";
				else if($Trees[$k]["LOGIC"] == "OR")$logicsymbol = " (OR)";
				else $logicsymbol = "";
				
				print "regiondb[\"".$Trees[$k]["Tree"]."\"] = [\n";
				$cr = 0 ;
				print "{value:\"".$Trees[$k]["Node"]."\", text:\"".$Trees[$k]["Name"].$logicsymbol."\"}";
				$n = 0;
				while($TREETEMP[$n]["Node"] != 0)
				{
					if($TREETEMP[$n]["LOGIC"] == "AND")$logicsymbol = " (AND)";
					else if($TREETEMP[$n]["LOGIC"] == "OR")$logicsymbol = " (OR)";
					else $logicsymbol = "";
				
					if($cr == 0)
					{
						$cr = 1; print ",\n";
					}
					else
					{
						print ",\n";
					}
					$rpt = str_repeat("˙ ", $TREETEMP[$n]["High"]);
					print "{value:\"".$TREETEMP[$n]["Node"]."\", text:\"".$rpt.$TREETEMP[$n]["Name"].$logicsymbol."\"}";
					$n++;
				}
				print "];\n";
			}
		}
	}
  }

function SystemTreeView($STBName)
  {
  	global $_SESSION, $_LANG, $URLPE, $template, $_GET;
  	ConnectDb();
	if(isset($_GET["TREENUMBER"]))
	{
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
		$xorNode = $xorCrypt->decrypt($MID);
		if(is_numeric($xorNode));
		else $xorNode = 0;
		
		$str = "select count(*) from Mtbf_Tree where (Tree = '-".$xorNode."' AND User ='".$_SESSION["USRID"]."')";
		$str2 = "select * from Mtbf_Tree where (Tree = '-".$xorNode."' AND User ='".$_SESSION["USRID"]."') order by Node";
		$Row = FetchDb($str);
		
		if($Row["count(*)"] <= 0)
		{
			$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
			$str2 = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
			$Row = FetchDb($str);
		}
	}
	else
	{
  		$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
  		$str2 = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
		$Row = FetchDb($str);
	}
	
	
	

	echo '
			<table width="100%"><tr><td>
			<fieldset>
              <legend><strong><img src="'.$template.'tree_component_white.gif" width="16" height="16" border="0" title="'.$_LANG["SystemTrees"].'" alt="'.$_LANG["SystemTrees"].'" align="absmiddle" /> '.$_LANG["SystemTrees"].'</strong></legend>';

	if($Row["count(*)"] <= 0)
	{
		echo $_LANG['Notice']['49'];
	}
	else
	{
		$str = $str2;
		$Result = QueryDb($str);
		print "<table  width='100%'>";
		print "<tr>";
			print "<th class='td2'>".$_LANG['SystemName']."</th>";
			print "<th class='td2'>".$_LANG['TreeStructure']."</th>";
			print "<th class='td2'>".$_LANG['PFTAStructure']."</th>";
			print "<th class='td2'>".$_LANG['TreeComponents']."</th>";
			print "<th class='td2'>".$_LANG['Excel']."</th>";
			print "<th  class='KucukYaziBorder'>".$_LANG['MTBF']." / ".$_LANG['PFTAShort']." / ".$_LANG['FITShort']." / ".$_LANG['COST']."</th>";
			print "<th class='td2'>".$_LANG['ShareProduct']."</th>";
		print "</tr>";
		while($Row = mysql_fetch_assoc($Result))
		{
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$xorNode = $xorCrypt->encrypt($Row["Node"]);
			
			print "<tr align='Center' class='td0'>";
			print "<td class='td1' align='left'>".$Row["Name"]."</td>";
			print "<td >
			<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&STRUCTURE=OK&TREENUMBER=".$xorNode."#".$xorNode."'><img src='".$template."tree_view.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['TreeStructure']."' alt='".$Row["Name"]." >> ".$_LANG['TreeStructure']."' /></a>
			&nbsp;<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&POLIMORETREEGRAPH=OK&TREENUMBER=".$xorNode."#".$xorNode."'><img src='".$template."tree_graphic.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['TreeGraphic']."' alt='".$Row["Name"]." >> ".$_LANG['TreeStructure']."' /></a>
			</td>";
			print "<td>

			<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&PFTASTRUCTURE=OK&TREENUMBER=".$xorNode."#".$xorNode."'><img src='".$template."pfta_view.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['PFTAStructure']."' alt='".$Row["Name"]." >> ".$_LANG['PFTAStructure']."' /></a>
			&nbsp;<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&POLIMOREFAULTTREEGRAPH=OK&TREENUMBER=".$xorNode."#".$xorNode."'><img src='".$template."pfta_graphic.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['PFTAGraphic']."' alt='".$Row["Name"]." >> ".$_LANG['PFTAGraphic']."' /></a>
			</td>";
			print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&COMPONENT=ALL&TREENUMBER=".$xorNode."&NODENUMBER=".$xorNode."#".$xorNode."'><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['TreeComponents']."' alt='".$Row["Name"]." >> ".$_LANG['TreeComponents']."' /></a></td>";
			print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&COMPONENT=ALL&TREENUMBER=".$xorNode."&NODENUMBER=".$xorNode."&EXCELTREE=ALL' target='_blank'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['Excel']."' alt='".$Row["Name"]." >> ".$_LANG['Excel']."' /></a></td>";
			if($Row["MTBF"] == "" || $Row["MTBF"] == 0)
			{
				print "<td class='KucukYazi' align='left'>".$_LANG['MTBF']." = &infin;<br/>
				".$_LANG['PFTAShort']." = ".$Row["PFTA"]."<br/>
				".$_LANG['FITShort']." = ".$Row["FIT"]."<br/>
				".$_LANG['COST']." = ".$Row["COST"]."<br/>
				</td>";
			}
			else
			{
				print "<td class='KucukYazi' align='left'>".$_LANG['MTBF']."= ".$Row["MTBF"]."<br/>
				".$_LANG['PFTAShort']." = ".$Row["PFTA"]."<br/>
				".$_LANG['FITShort']." = ".$Row["FIT"]."<br/>
				".$_LANG['COST']." = ".$Row["COST"]."<br/>
				</td>";
			}
			print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&SHAREPRODUCT=OK&TREENUMBER=".$xorNode."'><img src='".$template."comments_add.gif' width='16' height='16' border='0' title='".$Row["Name"]." >> ".$_LANG['ShareProduct']."' alt='".$Row["Name"]." >> ".$_LANG['ShareProduct']."' /></a></td>";
			print "</tr>";
		}
		print "</table>";
	}

	echo '
              </fieldset>
			</td></tr></table>';
  }

function ProjectTable()
{
	$Project = "OK";
$string = '
<link rel="stylesheet" href="MTBF.css" type="text/css">
<table width="100%" border="0" height="100%" cellpadding="10" cellspacing="10" class="AraBaslik2">
  <tr>
    <td align="center" bgcolor="#FFFFCC"> <font size="6" color="#006699"><b><font size="5"><br>
      <br>
      </font></b></font>
      <table border="0" align="center">
        <tr>
          <td colspan="2" align="center" class="Baslik2" bgcolor="#FFCC00"><b><font color="#FF0000" size="7">MTBF
            CALCULATOR</font> <font size="7"><br>
            </font> <font color="#0000FF" size="6">Mean Time Between Failure</font>
            </b></td>
        </tr>
        <tr>
          <th align="right" class="Baslik1" bgcolor="#BEDFEF"><font size="3">Project
            : </font></th>
          <td bgcolor="#FFCC99" class="Degisken"><font size="3">Software Tool
            of <br>
            Limitization of <br>
            Reliability Engineering</font></td>
        </tr>
        <tr>
          <th align="right" class="Baslik1" bgcolor="#BEDFEF"><font size="3">Project
            Manager : </font></th>
          <td bgcolor="#FFCC99" class="Degisken"><font size="3">Ferdi Tekin</font></td>
        </tr>
        <tr>
          <th align="right" class="Baslik1" bgcolor="#BEDFEF"><font size="3">Support
            : </font></th>
          <td bgcolor="#FFCC99" class="Degisken"><font size="3"><a href="mailto:support@polimore.com">support@polimore.com</a>,
            <a href="mailto:ferditekin@polimore.com">ferditekin@polimore.com</a>
            </font></td>
        </tr>
        <tr>
          <th align="right" class="Baslik1" bgcolor="#BEDFEF"><font size="3">Aim
            : </font></th>
          <td bgcolor="#FFCC99" class="Degisken"><font size="3">MTBF Calculation</font></td>
        </tr>
        <tr>
          <th align="right" class="Baslik1" bgcolor="#BEDFEF"><font size="3">MTBF
            : </font></th>
          <td bgcolor="#FFCC99" class="Degisken"><font size="3">Mean time between
            failures (<strong>MTBF</strong>) is the mean (average) time between
            failures of a system, the reciprocal of the failure rate in the special
            case when the failure rate is constant. Calculations of <strong>MTBF</strong>
            assume that a system is "renewed", i.e. fixed, after each failure,
            and then returned to service immediately after failure. A related
            term, mean distance between failures, with a similar and more intuitive
            sense, is widely used in transport industries such as railways and
            trucking. The average time between failing and being returned to service
            is termed mean down time (MDT).</font></td>
        </tr>
      </table>
      <font size="6" color="#006699"><b><font size="5"><a href="admin/?'.SID.'">Admin
      Panel</a> </font></b></font></td>
  </tr>
  </table>
 ';
echo $string;
}

function AddPageCount($Section, $Part, $Name)
{
	ConnectDb();
	$str = "insert into Mtbf_Stat values ($Section, $Part, '$Name', 1)";
	$Row = QueryDb($str);
}

function GetPageCount($Section, $Part, $Name)
{
	ConnectDb();
	$str = "select sum(Visit) from Mtbf_Stat where (Section=$Section AND Part=$Part AND Name='$Name')";
	$Row = FetchDb($str);

	if($Row["sum(Visit)"] % 25 == 0)
	{
		$str = "delete from Mtbf_Stat Where (Section=$Section AND Part=$Part AND Name='$Name')";
		$Row2 = QueryDb($str);
		$str = "insert into Mtbf_Stat values ($Section, $Part, '$Name', ".$Row["sum(Visit)"].")";
		$Row3 = QueryDb($str);
	}

	$ph = $Row["sum(Visit)"];

	$str2 = "select sum(Visit) from Mtbf_Stat";
	$Row2 = FetchDb($str2);
	$fh = $Row2["sum(Visit)"];

	return $ph."/".$fh;
	//return $Row["sum(Visit)"]." / ".$Row2["sum(Visit)"];
}

function CreateNewAccountMail($mail, $emailconfirm, $password, $passwordconfirm, $key, $uname, $usirname)
{
	global $_LANG, $template;
	ConnectDb();
	$str = "select UIN from Mtbf_User where (UIN='$mail')";
	$Row = FetchDb($str);
	$check = -1;
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = "<br><a href='?Register=OK&email=".$mail."&emailconfirm=".$emailconfirm."&uname=".$uname."&usirname=".$usirname."'><br/><br/>".$_LANG["Return"]."</a>";

	$span = 0;
	$span = strspn($mail, "@");
	$span += strspn($mail, ".");


	if($mail == "" OR $password == "")
	{
		$check = 3;
	}
	else if($mail != $emailconfirm)
	{
		$check = 4;
	}
	else if($password != $passwordconfirm)
	{
		$check = 5;
	}
	else if($uname == "" OR $usirname == "")
	{
		$check = 6;
	}
	else if(strlen($password) < 8)
	{
		$check = 7;
	}
	else if(strspn($mail, "@") != 0)
	{
		$check = 8;
	}
	else if(strspn($mail, ".") != 0)
	{
		$check = 8;
	}
	else
	{
		if($Row["UIN"] == $mail)
		{
			$check = 1;
		}
		else
		{
			$check = 2;
		}
	}



	if($check == 2)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$date = date("Y.m.d H:m:s");
		$security = md5($mail.$key);
		$str = "insert into Mtbf_User (UIN, UIP, UIL, UIS, UIA, UILA, UIIP, UNAME, USIRNAME) values ('$mail', password('$password'), 'Guest', '$security', '0', '$date', '$ip', \"$uname\", \"$usirname\")";
		$Row2 = QueryDb($str);

		$message =
'
Dear '.$uname.' '.$usirname.',

Thank you for registering with the Polimore MTBF Calculator.
Receipt of this \'Registration Details\' e-mail does NOT mean that you have made an application to Polimore.

Your login details are as follows:
Username: '.$mail.'
Password: '.$password.'

To activate your account and confirm your e-mail:

1. Go to:
http://mtbf.polimore.com/?Register=OK&Registered='.$security.'

2. Then login.
Your MTBF Calculator account will be activated.


Best Regards,

Polimore Team
';

mail($mail, "Registration", $message,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());

		return $okicon.$_LANG['Notice']['53'];
	}
	else if($check == 1)
	{
		return $warningicon.$mail.",".$_LANG['Notice']['10'].$returnlink;
	}
	else if($check == 3)
	{
		return $warningicon.$_LANG['Notice'][11].$returnlink;
	}
	else if($check == 4)
	{
		return $warningicon.$_LANG['Notice'][12].$returnlink;
	}
	else if($check == 5)
	{
		return $warningicon.$_LANG['Notice'][13].$returnlink;
	}
	else if($check == 6)
	{
		return $warningicon.$_LANG['Notice'][14].$returnlink;
	}
	else if($check == 7)
	{
		return $warningicon.$_LANG['Notice'][15].$returnlink;
	}
	else if($check == 8)
	{
		return $warningicon.$_LANG['Notice'][16].$returnlink;
	}
}

function ActivateNewAccount($key)
{
	global $_LANG, $template;
	ConnectDb();
	$str = "select * from Mtbf_User where (UIS='".$key."' AND UIA='0')";
	$Row = FetchDb($str);
	
	$str = "select count(*) from Mtbf_User where (UIS='".$key."' AND UIA='0')";
	$RowC = FetchDb($str);
	
	
	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$udate = date("Y.m.d");
	
	if($RowC["count(*)"] == 0)
	{
		$check = 3;
	}
	else if($Row["UIA"] == 1)
	{
		$check = 1;
	}
	else if($Row["UIA"] == 0)
	{
		$uname = $Row["UNAME"];
		$check = 0;
		$str = "update Mtbf_User set UIA=1, udate='".$udate."' where (UIS='".$key."' AND UIA='0')";
		$Row2 = QueryDb($str);
	}

	if($check == 0)
	{
		echo $okicon.$_LANG["Dear"]." ".$uname.",<br/>".$_LANG['Notice']['17']."<a href='http://mtbf.polimore.com'><br/><br/><br/>".$_LANG["Login"]."</a>";
		CreateFirstGroup();
	}
	else if($check == 1)
	{
		echo $warningicon.$_LANG['Notice']['18'];
	}
	else if($check == 3)
	{
		echo $warningicon.$_LANG['Notice']['19'];
	}
}

function ResetAccountPassword($mail)
{
	global $_LANG, $template, $URLPE;
	ConnectDb();
	$str = "select * from Mtbf_User where (UIN='$mail')";
	$Row = FetchDb($str);
	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = '<br/><br/><br/><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&Passport=OK">'.$_LANG['ForgotPassword'].'</a>';
	$udate = date("Y.m.d");
	if($Row["UIN"] == "")
	{
		$check = 0;
	}
	else if($Row["UIN"] == $mail)
	{
		$check = 1;
	}
	
	$security = $Row["UIS"];
	$activation = $Row["UIA"];
	
	if($check == 1)
	{
		$key = rand(10000000,99999999);
		$str = "update Mtbf_User set UIP=password('$key') where (UIN='$mail')";
		$Row2 = QueryDb($str);
		echo $okicon.$_LANG['Notice']['20'];

		$subject = "Registration";
		$SERVER_NAME = "polimore.com";
if($activation == 0)
{
$extra = '

To activate your account and confirm your e-mail:

1. Go to:
http://mtbf.polimore.com/?Register=OK&Registered='.$security.'

2. Then login.
Your MTBF Calculator account will be activated.

';
}
else $extra = "";

		$message =
'
Dear '.$Row["UNAME"].' '.$Row["USIRNAME"].',

Thank you for registering with the Polimore MTBF Calculator.
Receipt of this \'Registration Details\' e-mail does NOT mean that you have made an application to Polimore.

Your new login details are as follows:
Username: '.$Row["UIN"].'
Password: '.$key.'

'.$extra.'
Best Regards,



Polimore Team
';

mail($mail, "Reset Password", $message,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());

	}
	else if($check == 0)
	{
		echo $warningicon.$_LANG['Notice']['21'].$returnlink;
	}
}

function SendToFriend($mailu, $mail,$url)
{
	global $_LANG, $template, $URLPE;
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = '<br/><br/><br/><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&Share=OK">'.$_LANG["Return"].'</a>';

	echo $okicon.$_LANG['Notice']['27'].$returnlink;

	$subject = "Registration";
	$SERVER_NAME = "polimore.com";
	$message =
'
Dear '.$mail.',

Your friend invite you for Mean Time Between Failure (MTBF) Calculator.

MTBF Calculator:
For electronic products, it is commonly assumed that during the useful operating life period the parts have constant failure rates, and part failure rates follow an exponential law of distribution. In this case, the MTBF of the electronic product can be calculated.

http://mtbf.polimore.com


Best Regards

Polimore Team
';

/*
Liebes MMMM,

Dein Freund laden dich für Mittelzeit zwischen Rechner des Ausfall-(MTBF) ein.

MTBF Rechner:
Für elektronische Produkte wird es allgemein angenommen, daß während der nützlichen funktionierendes Leben Periode die Teile konstante Fehlerquoten haben und der Teilfehlerquoten einem exponentialen Gesetz der Verteilung folgen. In diesem Fall kann die MTBF des elektronischen Produktes errechnet werden.

http://mtbf.polimore.com


Bester Respekt

Polimore Mannschaft
*/

mail($mail, "Invite", $message,
 "From: ".$mailu."\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());

}

function ChangeInformation($mail, $password, $passwordconfirm, $uname, $usirname, $ucompany, $ucompanysite)
{
	global $_LANG, $_SESSION, $template, $URLPE;
	ConnectDb();
	//$str = "select UIN from Mtbf_User where (UIN='$mail')";
	//$Row = FetchDb($str);
	//$check = -1;
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = "<br/><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&CHANGEINFO=OK'><br/><br/>".$_LANG["Return"]."</a>";

	//$str = "update Mtbf_User set UIP=password('$key') where (UIN='$mail')";

	$check = 0;

	if($uname == "" OR $usirname == "")
	{
		$check = 1;
	}
	else if($password != $passwordconfirm)
	{
		$check = 2;
	}
	else if($password == "" AND $passwordconfirm == "")
	{
		$check = 4;
	}
	else if(strlen($password) < 8)
	{
		$check = 5;
	}

	if($check == 0 AND ($mail == "guest" OR $mail == "GUEST"))
	{
		$check = 4;
	}

	if($check == 0)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Mtbf_User set UNAME=\"$uname\", USIRNAME=\"$usirname\", UCOMPANY=\"$ucompany\", UCOMPANYSITE='$ucompanysite', UIP=password('$password'), UIIP='$ip' where (UIN='$mail')";
		$Row2 = QueryDb($str);
		$_SESSION["UNAME"] = $uname;
		$_SESSION["USIRNAME"] = $usirname;
	}
	else if($check == 4)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Mtbf_User set UNAME=\"$uname\", USIRNAME=\"$usirname\", UCOMPANY=\"$ucompany\", UCOMPANYSITE='$ucompanysite', UIIP='$ip' where (UIN='$mail')";
		$Row2 = QueryDb($str);
		$_SESSION["UNAME"] = $uname;
		$_SESSION["USIRNAME"] = $usirname;
	}

	if($check == 0 OR $check == 4)
	{
		return $okicon.$_LANG['Notice']['29'].$returnlink;
	}
	else if($check == 1)
	{
		return $warningicon.$_LANG['Notice']['30'].$returnlink;
	}
	else if($check == 5)
	{
		return $warningicon.$_LANG['Notice']['31'].$returnlink;
	}
	else if($check == 2)
	{
		return $warningicon.$_LANG['Notice']['32'].$returnlink;
	}
}

function DashBoard()
{
	SystemTreeView("SelectTreeBox");
}

function HelpLink($HelpString, $Extension)
{
	global $_LANG, $_GET, $URLPE, $template, $WEB, $language;
    $Path = "help/";
	$FileName = $Path.$HelpString.".1.".$_LANG["Lang"].".".$Extension;

	$i = 1;
	while (file_exists($FileName))
	{
		$i++;
		$FileName = $Path.$HelpString.".".$i.".".$_LANG["Lang"].".".$Extension;
	}
	$i = $i - 1;

	$Link[0]["count"] = $i;
	if($Link[0]["count"] != 0)
	{
		$j = 1;
		while ($j <= $Link[0]["count"])
		{
			$Link[$j]["Link"] = "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&Filename=".$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."' class='SectionLink' title='".$Path.$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."'><img src='".$template."questionmark.16x16.gif' border='0' align='absmiddle' /></a> ";
			$j++;
		}
	}

	if($Link[0]["count"] != 0)
	{
		print
		"
                <tr bgcolor=\"#e1e1e1\"> <!-- help bubbles -->
                  <td class=\"table_a_rlt\"></td>
                  <td class=\"table_a_rvt\"></td>
                  <td class=\"table_a_rrt\"></td>
                </tr>
                <tr bgcolor=\"#e1e1e1\">
                  <td class=\"table_a_rhl\"></td>
                  <td class=\"table_a_ttext1\">
		";
		echo '<table><tr><td><fieldset>';
		echo '<legend><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&String='.$HelpString.'&Extension='.$Extension.'" class="SectionLink"><img src="'.$template.'questionmark.16x16.2.gif" border="0" align="absmiddle" /> '.$_LANG["HelpBubbles"].'</a></legend>';

		$j = 1;
		while ($j <= $Link[0]["count"])
		{
			echo $Link[$j]["Link"];
			$j++;
		}
		echo '</fieldset></td></tr></table>';
		print
		"
                  </td>
                  <td class=\"table_a_rhr\"></td>
                </tr> 
                <tr bgcolor=\"#e1e1e1\"> 
                  <td class=\"table_a_rlb\"></td>
                  <td class=\"table_a_rvb\"></td>
                  <td class=\"table_a_rrb\"></td>
                </tr>
			    <tr height=\"1\">
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>
		";
	}
}

function HelpBoard($HelpString, $Extension)
{
	global $_LANG, $_GET, $template, $URLPE;
    $Path = "help/";
	$FileName = $Path.$HelpString.".1.".$_LANG["Lang"].".".$Extension;

	$i = 1;
	while (file_exists($FileName))
	{
		$i++;
		$FileName = $Path.$HelpString.".".$i.".".$_LANG["Lang"].".".$Extension;
	}
	$i = $i - 1;

	$A = "";
	$Link[0]["count"] = $i;
	if($Link[0]["count"] != 0)
	{
		$j = 1;
		while ($j <= $Link[0]["count"])
		{
			$Link[$j]["File"] = $Path.$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension;
			$Link[$j]["Link"] = "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&Filename=".$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."' title='".$Path.$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."'><img src='".$template."questionmark.16x16.gif' border='0' align='absmiddle' /></a> ";
			$j++;
		}
	}

	if($Link[0]["count"] != 0)
	{
		$A .= '<table width="100%"><tr><td><fieldset>';
		$A .= '<legend><strong><img src="'.$template.'questionmark.16x16.2.gif" border="0" align="absmiddle" /> '.$_LANG["HelpBubbles"].'</strong></legend>';

		$j = 1;
		while ($j <= $Link[0]["count"])
		{
			$Link[$j]["File"];
			$anew = str_replace("help/", "", $Link[$j]["File"]); 
			require_once($Link[$j]["File"]);
			$A .= "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&Filename=".$anew."' title='".$Title."' class='SectionLink'><img src='".$template."questionmark.16x16.gif' border='0' align='absmiddle' /> ".$Title."</a><br/>";
			$j++;
		}

		$A .= '</fieldset></td></tr></table>';
	}
	return $A;
}

function HelpFile($Filename)
{
	global $template;
	if($Filename == "")$Filename = "index.php";
	$Filename2 = "help/".$Filename;
	$SubCheck = substr_count($Filename2, '..');
	$A["Text"] = "";
	$A["Title"] = "";
	if(file_exists($Filename2) && !$SubCheck)
	{
		require($Filename2);
		$A["Text"] =
		'
			<table>
			  <tr>
				<td> <fieldset>
				  <legend><strong><img title="'.$Title.'" src="'.$template.'book_open.gif" width="16" height="16" alt="'.$Title.'" align="absmiddle" /> '.$Title.'</strong></legend>
		';

		$A["Text"] .= $Message;

		$A["Text"] .= '</fieldset></td></tr></table>';
		$A["Title"] = $Title;
	}
	else
	{
		$dir = "help/";
		if (is_dir($dir))
		{
			if ($dh = opendir($dir))
			{
				$File[0]["count"] = 0;
				$i = 0;
				while (($file = readdir($dh)) !== false)
				{
					if(filetype($dir . $file) == "file")
					{
						$i++;
						$File[$i]["Name"] = $file;
						$File[0]["count"] = $i;
					}
				}
				closedir($dh);
			}
		}
	
		if($File[0]["count"] > 0)
		{
			$rnd = rand(1, $File[0]["count"]);
			require("help/".$File[$rnd]["Name"]);
			$A["Text"] =
			'
				<table>
				  <tr>
					<td> <fieldset>
					  <legend><strong><img title="'.$Title.'" src="'.$template.'book_open.gif" width="16" height="16" alt="'.$Title.'" align="absmiddle" /> '.$Title.'</strong></legend>
			';
	
			$A["Text"] .= $Message;
	
			$A["Text"] .= '</fieldset></td></tr></table>';
			$A["Title"] = $Title;
			
		}
	}
	return $A;
}

function HelpRandom()
{
	$dir = "help/";
	if (is_dir($dir))
	{
		if ($dh = opendir($dir))
		{
			$File[0]["count"] = 0;
			$i = 0;
			while (($file = readdir($dh)) !== false)
			{
				if(filetype($dir . $file) == "file")
				{
					$i++;
					$File[$i]["Name"] = $file;
					$File[0]["count"] = $i;
				}
			}
			closedir($dh);
		}
	}

	if($File[0]["count"] > 0)
	{
		$rnd = rand(1, $File[0]["count"]);
		return HelpFile($File[$rnd]["Name"]);
	}
	else return;
}

function setGeoMap($sid)
{
	//global $HOST, $DB, $PASS, $USER;
	global $template;
	ConnectDb();
	define("MAPS_HOST", "maps.google.com");
	define("KEY", "ABQIAAAAJXk1lb3y4vQKi3XIvZQ2ihSSwmw1wzB0t-PLrM-ciKSvc3mUsBQv4y90tsjAzdapN1McziLApkQtBg");

	// Opens a connection to a MySQL server
	//$connection = mysql_connect($HOST, $USER, $PASS);
	//if (!$connection) {
	//  die("Not connected : " . mysql_error());
	//}

	// Set the active MySQL database
	//$db_selected = mysql_select_db($DB, $connection);
	//if (!$db_selected) {
	//  die("Can\'t use db : " . mysql_error());
	//}

	// Select all the rows in the markers table
	$query = "SELECT * FROM Geo_Location WHERE 1 order by ID DESC limit 0,200";
	$result = QueryDb($query);


	// Initialize delay in geocode speed
	//$delay = 0;
	//$base_url = "http://" . MAPS_HOST . "/maps/geo?output=csv&key=" . KEY;

	// Iterate through the rows, geocoding each address
	$DATA[0]["_count"]=0;
	$i = 0;
	$thisi = 0;
	while ($row = @mysql_fetch_assoc($result))
	{
		$DATA[$i]["Latitude"] = $row["Latitude"];
		$DATA[$i]["Longitude"] = $row["Longitude"];
		$DATA[$i]["State"] = $row["State"];
		$DATA[$i]["Location"] = $row["Location"];
		$DATA[$i]["UIN"] = "";
		$DATA[$i]["City"] = $row["City"];
		$DATA[$i]["State"] = $row["State"];
		$DATA[$i]["Country"] = $row["Country"];
		$DATA[$i]["THIS"] = 0;
		
		if($sid != "")
		{
			if($sid == $row["SID"] && $_SERVER['REMOTE_ADDR'] == $row["IP"])
			{
				$DATA[$i]["UIN"] = $row["UIN"];
				$DATA[$i]["THIS"] = 1;
				$thisi = $i;
			}
		}
		else
		{
			$uis = md5(session_id());
			if($uis == $row["SID"])
			{
				$DATA[$i]["UIN"] = "You are a visitor in here";
				$DATA[$i]["THIS"] = 1;
				$thisi = $i;
			}
		}
		$i++;
	}
	//if($thisi != 0)
	{
		//$DATA[0] = $DATA[$thisi];
		$DATA[$i] = $DATA[$thisi];
		$i++;
	}
	$DATA[0]["_count"]=$i;

	print
	"
    <script src=\"http://maps.google.com/maps?file=api&amp;v=2&amp;key=ABQIAAAAJXk1lb3y4vQKi3XIvZQ2ihSSwmw1wzB0t-PLrM-ciKSvc3mUsBQv4y90tsjAzdapN1McziLApkQtBg\"
      type=\"text/javascript\"></script>
    <script type=\"text/javascript\">
    function initialize()
    { 
      if (GBrowserIsCompatible()) 
      {
        var map = new GMap2(document.getElementById(\"map_canvas\"));\n
        map.setCenter(new GLatLng(10, 10), 1);\n
        map.addControl(new GSmallMapControl());\n
        map.addControl(new GMapTypeControl());\n
        var imge1 = \"".$template."map.logo.5.png\";\n
		var imge2 = \"".$template."map.logo.1.png\";\n
		var Icon1 = new GIcon(G_DEFAULT_ICON, imge1);\n
		var Icon2 = new GIcon(G_DEFAULT_ICON, imge2);\n\n
	";
	$i = 0;
	while($i < $DATA[0]["_count"])
	{
		print "var latlng = new GLatLng(".$DATA[$i]["Latitude"].", ".$DATA[$i]["Longitude"].");\n";
		if($DATA[$i]["THIS"] == 1)
		{
			print "var marker".$i." = new GMarker(latlng, Icon2);\n";
			print "GEvent.addListener(marker".$i.", \"click\", function() { marker".$i.".openInfoWindowHtml(\"<b>".$DATA[$i]["UIN"].":</b><br><b>City:</b> ".$DATA[$i]["City"]."<br><b>State:</b> ".$DATA[$i]["State"]."<br><b>Country:</b> ".$DATA[$i]["Country"]."<br><b>\" + \".\"  + \"</b>\"); });\n";
		}
		else
		{
			print "var marker".$i." = new GMarker(latlng, Icon1);\n";
			print "GEvent.addListener(marker".$i.", \"click\", function() { marker".$i.".openInfoWindowHtml(\"<b>City:</b> ".$DATA[$i]["City"]."<br><b>State:</b> ".$DATA[$i]["State"]."<br><b>Country:</b> ".$DATA[$i]["Country"]."<br><b>\" + \".\"  + \"</b>\"); });\n";
		}
		print "map.addOverlay(marker".$i.");\n";
		$i++;
	}
	print "}\n";
	print "}\n";
	print "</script>";
}

function ConvertHtmlToMysqlDate($CurrentDate)
{
	$lenght = strlen($CurrentDate);
	$i = 0;
	$j=0;
	$TempDt[0] = "";
	$TempDt[1] = "";
	$TempDt[2] = "";
	while($i < $lenght)
	{
		if($CurrentDate{$i} != "/" && $CurrentDate{$i} != "." && $CurrentDate{$i} != "-")
		{
			$TempDt[$j] .= $CurrentDate{$i};
		}
		else
		{
			$j++;
		}

		$i++;
	}
		
		$Dt["Y"] = $TempDt[2];
		$Dt["M"] = $TempDt[1];
		$Dt["D"] = $TempDt[0];
		return $Dt["Y"]."-".$Dt["M"]."-".$Dt["D"];
}

function ConvertMysqlToHtmlDate($CurrentDate, $format)
{
	if(!isset($format))$format = ".";
	else if($format == '')$format = ".";
	
	$lenght = strlen($CurrentDate);
	$i = 0;
	$j=0;
	$TempDt[0] = "";
	$TempDt[1] = "";
	$TempDt[2] = "";
	while($i < $lenght)
	{
		if($CurrentDate{$i} != "/" && $CurrentDate{$i} != "." && $CurrentDate{$i} != "-")
		{
			$TempDt[$j] .= $CurrentDate{$i};
		}
		else
		{
			$j++;
		}
	
		$i++;
	}
		
		$Dt["D"] = $TempDt[2];
		$Dt["M"] =$TempDt[1];
		$Dt["Y"] = $TempDt[0];
		return $Dt["D"].$format.$Dt["M"].$format.$Dt["Y"];
}

function ConvertMysqlTodmY($CurrentDate)
{
	if(!isset($format))$format = ".";
	else if($format == '')$format = ".";
	
	$lenght = strlen($CurrentDate);
	$i = 0;
	$j=0;
	$TempDt[0] = "";
	$TempDt[1] = "";
	$TempDt[2] = "";
	while($i < $lenght)
	{
		if($CurrentDate{$i} != "/" && $CurrentDate{$i} != "." && $CurrentDate{$i} != "-")
		{
			$TempDt[$j] .= $CurrentDate{$i};
		}
		else
		{
			$j++;
		}
	
		$i++;
	}
		
		$Dt["d"] = $TempDt[2];
		$Dt["m"] =$TempDt[1];
		$Dt["Y"] = $TempDt[0];
		return $Dt;
}

function isValidEmail( $email = null )
{
	return preg_match( "/^
	[\d\w\/+!=#|$?%{^&}*`'~-]
	[\d\w\/\.+!=#|$?%{^&}*`'~-]*@
	[A-Z0-9]
	[A-Z0-9.-]{1,61}
	[A-Z0-9]\.
	[A-Z]{2,6}$/ix", $email );
}

function UpdateTreeTotal($treeid)
{
	global $_SESSION;
	ConnectDb();

	$TREECTRL1 = $treeid;
	$str = "select mtbf, COST from Mtbf_Components where (Tree='".$TREECTRL1."' AND LOGID='".$_SESSION["USRID"]."')";
	$Result = QueryDb($str);
		
	$COUNT = 0;
	$COST = (float)0.0;
	$MTBF2 = (float)0.0;
	$FIT = (float)0.0;
	
	while($Row = mysql_fetch_assoc($Result))
	{
		$MTBF2 += (float)$Row["mtbf"];
		$COST += $Row["COST"];
	}

	if($MTBF2 == 0)
	{
		$MTBF = "&infin;";
		$FIT = 0.0;
	}
	else
	{
		$MTBF = (float)(1000000/($MTBF2));
		$FIT = (1000000/$MTBF);
	}

	$TREENUMBER = -$treeid;
	$TREENAME = GetTreeName($TREENUMBER);
	$TREE = Tree($TREENUMBER);
	$LOGICTREE = $TREE;
	$PFTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
	
	$str = "update Mtbf_Tree set MTBF='".$MTBF."' where Node='".$TREECTRL1."' AND User='".$_SESSION["USRID"]."'";
	$Row2 = QueryDb($str);
	$str = "update Mtbf_Tree set FIT='".$FIT."' where Node='".$TREECTRL1."' AND User='".$_SESSION["USRID"]."'";
	$Row2 = QueryDb($str);
	$str = "update Mtbf_Tree set COST='".$COST."' where Node='".$TREECTRL1."' AND User='".$_SESSION["USRID"]."'";
	$Row2 = QueryDb($str);
	$str = "update Mtbf_Tree set PFTA='".$PFTA[$treeid]["TOTAL"]."' where Node='".$treeid."' AND User='".$_SESSION["USRID"]."'";
	$Row2 = QueryDb($str);
}

function get_base_domain($url)
{
	$debug = 0;
	$base_domain = '';

	// generic tlds (source: http://en.wikipedia.org/wiki/Generic_top-level_domain)
	$G_TLD = array(
		'biz','com','edu','gov','info','int','mil','name','net','org', 'ac', 'rr', 'ecp', 'CO', 'IN', 'ind', 'ne', 'or', 're',
		'aero','asia','cat','coop','jobs','mobi','museum','pro','tel','travel', 'gouv',
		'arpa','root',
		'berlin','bzh','cym','gal','geo','kid','kids','lat','mail','nyc','post','sco','web','xxx',
		'nato',
		'example','invalid','localhost','test',
		'bitnet','csnet','ip','local','onion','uucp',
		'co' // note: not technically, but used in things like co.uk
		);

	// country tlds (source: http://en.wikipedia.org/wiki/Country_code_top-level_domain)
	$C_TLD = array(
	// active
		'ac','ad','ae','af','ag','ai','al','am','an','ao','aq','ar','as','at','au','aw','ax','az',
		'ba','bb','bd','be','bf','bg','bh','bi','bj','bm','bn','bo','br','bs','bt','bw','by','bz',
		'ca','cc','cd','cf','cg','ch','ci','ck','cl','cm','cn','co','cr','cu','cv','cx','cy','cz',
		'de','dj','dk','dm','do','dz','ec','ee','eg','er','es','et','eu','fi','fj','fk','fm','fo',
		'fr','ga','gd','ge','gf','gg','gh','gi','gl','gm','gn','gp','gq','gr','gs','gt','gu','gw',
		'gy','hk','hm','hn','hr','ht','hu','id','ie','il','im','in','io','iq','ir','is','it','je',
		'jm','jo','jp','ke','kg','kh','ki','km','kn','kr','kw','ky','kz','la','lb','lc','li','lk',
		'lr','ls','lt','lu','lv','ly','ma','mc','md','mg','mh','mk','ml','mm','mn','mo','mp','mq',
		'mr','ms','mt','mu','mv','mw','mx','my','mz','na','nc','ne','nf','ng','ni','nl','no','np',
		'nr','nu','nz','om','pa','pe','pf','pg','ph','pk','pl','pn','pr','ps','pt','pw','py','qa',
		're','ro','ru','rw','sa','sb','sc','sd','se','sg','sh','si','sk','sl','sm','sn','sr','st',
		'sv','sy','sz','tc','td','tf','tg','th','tj','tk','tl','tm','tn','to','tr','tt','tv','tw',
		'tz','ua','ug','uk','us','uy','uz','va','vc','ve','vg','vi','vn','vu','wf','ws','ye','yu',
		'za','zm','zw',
	// inactive
		'eh','kp','me','rs','um','bv','gb','pm','sj','so','yt','su','tp','bu','cs','dd','zr'
		);


	// get domain
	if ( !$full_domain = get_url_domain($url) )
	{
		return $base_domain;
	}

	// now the fun

	// break up domain, reverse
	$DOMAIN = explode('.', $full_domain);
	if ( $debug ) print_r($DOMAIN);
	$DOMAIN = array_reverse($DOMAIN);
	if ( $debug ) print_r($DOMAIN);

	// first check for ip address
	if ( count($DOMAIN) == 4 && is_numeric($DOMAIN[0]) && is_numeric($DOMAIN[3]) )
	{
		return $full_domain;
	}

	// if only 2 domain parts, that must be our domain
	if ( count($DOMAIN) <= 2 ) return $DOMAIN[1];

	/*
	finally, with 3+ domain parts: obviously D0 is tld
	now, if D0 = ctld and D1 = gtld, we might have something like com.uk
	so, if D0 = ctld && D1 = gtld && D2 != 'www', domain = D2.D1.D0
	else if D0 = ctld && D1 = gtld && D2 == 'www', domain = D1.D0
	else domain = D1.D0
	these rules are simplified below
	*/
	if ( in_array($DOMAIN[0], $C_TLD) && in_array($DOMAIN[1], $G_TLD) && $DOMAIN[2] != 'www' )
	{
	//$full_domain = $DOMAIN[2] . '..' . $DOMAIN[1] . '.' . $DOMAIN[0];
		$full_domain = $DOMAIN[2];
	}
	else
	{
	//$full_domain = $DOMAIN[1] . '.' . $DOMAIN[0];
		$full_domain = $DOMAIN[1];
	}

	// did we succeed?
	return $full_domain;
}

function get_url_domain($url)
{
	$domain = '';

	$_URL = parse_url($url);

	// sanity check
	if ( empty($_URL) || empty($_URL['host']) )
	{
		$domain = '';
	}
	else
	{
		$domain = $_URL['host'];
	}

	return $domain;
}

function CreateFirstGroup()
{
	ConnectDb();
	$query = "select * from Mtbf_User where (UIA=1 AND UNAME != '')";
		
	$Result = FetchDb2($query);
				
	$TEMP = $Result;
	$TEMPARR[0] = ""; $ti = 0;

	foreach($TEMP as $key => $value)
	{
		$tempuin = strstr($value["UIN"], '@');
		if($tempuin != '')
		{
			$tempuin = "http://".str_replace("@", "", $tempuin);
			$tempuin = strtoupper(get_base_domain($tempuin));
			if(!in_array($tempuin, $TEMPARR))
			{
				$TEMPARR[$ti] = $tempuin; $ti++;
				$TEMPARRN[$tempuin]["Name"] = $tempuin;

				$TEMPARRN[$tempuin]["Count"] = 1;
				$TEMPARRN[$tempuin]["List"] = ",".$value["UID"].",";
			}
			else
			{
				$TEMPARRN[$tempuin]["Count"]++;
				$TEMPARRN[$tempuin]["List"] .= $value["UID"].",";									
			}
		}
	}

	if($TEMPARRN != '')
	foreach($TEMPARRN as $key => $value)
	{
		$query = "select ORGID, List from Mtbf_Group where (Name = '".$value["Name"]."')";
		$Result1 = FetchDb($query);

		if($Result1["ORGID"] == "")
		{
			$query = "insert into Mtbf_Group (Name, List, Counter) values ('".$value["Name"]."', '".$value["List"]."', '".$value["Count"]."')";
			QueryDb($query);
			
			$usergroups = explode(",", $value["List"]);
			foreach($usergroups as $key1 => $value1)
			{
				$query = "select ORGID from Mtbf_Group where (Name = '".$value["Name"]."')";
				$Result2 = FetchDb($query);

				$query = "select ORGID, UID, UIN, UCOMPANY from Mtbf_User where (UID = '".$value1."' AND ORGID != '".$Result2["ORGID"]."')";
				$Result3 = FetchDb($query);
				
				if($Result3["UID"] == "")
				{
					;
				}
				else
				{
					$httpweb = strstr($Result3["UIN"], '@');
					$httpweb = "www.".str_replace("@", "", $httpweb);
					$query = "update Mtbf_User set ORGID='".$Result2["ORGID"]."', UCOMPANY='".$value["Name"]."', UCOMPANYSITE='".$httpweb."' where UID='".$Result3["UID"]."'";
					QueryDb($query);
				}
			}
		}
		else
		{
			if($value["List"] != $Result1["List"])
			{
				$query = "update Mtbf_Group set List='".$value["List"]."', Counter='".$value["Count"]."' where ORGID='".$Result1["ORGID"]."'";
				QueryDb($query);

				$usergroups = explode(",", $value["List"]);
				foreach($usergroups as $key1 => $value1)
				{
					$query = "select ORGID from Mtbf_Group where (Name = '".$value["Name"]."')";
					$Result2 = FetchDb($query);
	
					$query = "select ORGID, UID, UIN, UCOMPANY from Mtbf_User where (UID = '".$value1."' AND ORGID != '".$Result2["ORGID"]."')";
					$Result3 = FetchDb($query);
					
					if($Result3["UID"] == "")
					{
						;
					}
					else
					{
						$httpweb = strstr($Result3["UIN"], '@');
						$httpweb = "www.".str_replace("@", "", $httpweb);
						$query = "update Mtbf_User set ORGID='".$Result2["ORGID"]."', UCOMPANY='".$value["Name"]."', UCOMPANYSITE='".$httpweb."' where UID='".$Result3["UID"]."'";
						QueryDb($query);
					}
				}
			}
			else
			{
				;
			}
		}
	}
}

class xorCrypt {
	private $password = NULL;

	public function set_key($password) {
		$this->password = $password;
	}

	private function get_rnd_iv($iv_len) {
		$iv = '';
		while ($iv_len-- > 0) {
			$iv .= chr(mt_rand() & 0xff);
		}
		return $iv;
	}

	public function encrypt($plain_text, $iv_len = 16) {
		$plain_text .= "\x13";
		$n = strlen($plain_text);
		if ($n % 16) {
			$plain_text .= str_repeat("\0", 16 - ($n % 16));
			$i = 0;
			$enc_text = $this->get_rnd_iv($iv_len);
			$iv = substr($this->password ^ $enc_text, 0, 512);
			while ($i < $n) {
				$block = substr($plain_text, $i, 16) ^ pack('H*', sha1($iv));
				$enc_text .= $block;
				$iv = substr($block . $iv, 0, 512) ^ $this->password;
				$i += 16;
			}
			return base64_encode($enc_text);
		} else {}
	}

	public function decrypt($enc_text, $iv_len = 16) {
		$enc_text = base64_decode($enc_text);
		$n = strlen($enc_text);
		$i = $iv_len;
		$plain_text = '';
		$iv = substr($this->password ^ substr($enc_text, 0, $iv_len), 0, 512);
		while ($i < $n) {
			$block = substr($enc_text, $i, 16);
			$plain_text .= $block ^ pack('H*', sha1($iv));
			$iv = substr($block . $iv, 0, 512) ^ $this->password;
			$i += 16;
		}
		return stripslashes(preg_replace('/\\x13\\x00*$/', '', $plain_text));
	}
}

function MailBoard()
{
	global $URLPE, $_SESSION, $_LANG, $template;
	
	if($_SESSION["USRID"] && $_SESSION["USRID"] != 14 && $_SESSION["USRID"] != 25)
	{
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive') order by ID DESC";
		$Result = FetchDb($sql);
		
		$qouta = 50;
		if($Result["count(*)"] > $qouta)
		{
			$query = "select ID from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive') order by ID DESC limit ".$qouta.",1";
			$ResultD = FetchDbl($query);
			$query = "delete from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive' AND ID < ".$ResultD["ID"].")";
			QueryDb($query);
		}
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send') order by ID DESC";
		$Result = FetchDb($sql);
		
		if($Result["count(*)"] > $qouta)
		{
			$query = "select ID from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send') order by ID DESC limit ".$qouta.",1";
			$ResultD = FetchDbl($query);
			$query = "delete from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send' AND ID < ".$ResultD["ID"].")";
			QueryDb($query);
		}
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Deleted') order by ID DESC";
		$Result = FetchDb($sql);
		
		if($Result["count(*)"] > $qouta)
		{
			$query = "select ID from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Deleted') order by ID DESC limit ".$qouta.",1";
			$ResultD = FetchDbl($query);
			$query = "delete from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Deleted' AND ID < ".$ResultD["ID"].")";
			QueryDb($query);
		}
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive' AND Readed=1) order by ID DESC";
		$Result = FetchDb($sql);
		$inboxreaded = $Result["count(*)"] + 0;
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Receive' AND Readed=0) order by ID DESC";
		$Result = FetchDb($sql);
		$inboxunread = $Result["count(*)"] + 0;
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send' AND Readed=1) order by ID DESC";
		$Result = FetchDb($sql);
		$outboxreaded = $Result["count(*)"] + 0;
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send' AND Readed=0) order by ID DESC";
		$Result = FetchDb($sql);
		$outboxunread = $Result["count(*)"] + 0;
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Deleted' AND Readed=1) order by ID DESC";
		$Result = FetchDb($sql);
		$trashreaded = $Result["count(*)"] + 0;
		
		$sql = "select count(*) from Mtbf_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Deleted' AND Readed=0) order by ID DESC";
		$Result = FetchDb($sql);
		$trashunread = $Result["count(*)"] + 0;

		if($inboxunread > 0)$alertpicture = "mail.send.gif";
		else $alertpicture = "email.gif";
		
		$MessageBox = '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MCOMPOSE=OK" class="SectionLink"><img src="'.$template.'email_edit.gif" align="absmiddle" title="'.$_LANG["ComposeMessage"].'" alt="'.$_LANG["ComposeMessage"].'" border="0" /> </a> | ';
		$MessageBox .= '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MINBOX=OK" class="SectionLink"><img src="'.$template.$alertpicture.'" align="absmiddle" title="'.$_LANG["MessageInbox"].'" alt="'.$_LANG["MessageInbox"].'" border="0" />  ('.$inboxunread.'/'.$inboxreaded.')</a> | ';
		$MessageBox .= '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MOUTBOX=OK" class="SectionLink"><img src="'.$template.'email_go.gif" align="absmiddle" title="'.$_LANG["MessageOutbox"].'" alt="'.$_LANG["MessageOutbox"].'" border="0" />  ('.$outboxunread.'/'.$outboxreaded.')</a> | ';
		$MessageBox .= '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&MTRASH=OK" class="SectionLink"><img src="'.$template.'email_delete.gif" align="absmiddle" title="'.$_LANG["MessageTrash"].'" alt="'.$_LANG["MessageTrash"].'" border="0" />  ('.$trashunread.'/'.$trashreaded.')</a>';
		return $MessageBox;
	}
	return "";
}

function EventBoard()
{
	global $URLPE, $_SESSION, $_LANG, $template;
	
	if($_SESSION["USRID"] && $_SESSION["USRID"] != 14 && $_SESSION["USRID"] != 25)
	{
		$datenow = date("Y-m-d");
		$sql = "select count(*) from Mtbf_Eventboard where (EndDate >= \"".$datenow."\" )";
		$Result = FetchDb($sql);
		
		if($Result["count(*)"] == 0)
		{
			;
		}
		else
		{
			$rndevent = rand(0,$Result["count(*)"]);
			$sql = "select * from Mtbf_Eventboard where (EndDate >= \"".$datenow."\") limit ".$rndevent.", 1";
			$Result2 = FetchDbl($sql);
		}
		
		$MessageBox = '<a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK" class="SectionLink"><img src="'.$template.'calendar_view_month.gif" align="absmiddle" title="'.$_LANG["Eventboard"].'" alt="'.$_LANG["Eventboard"].'" border="0" /> '.$_LANG["Eventboard"].'</a> ';
		if($Result2["ID"] > 0)
		{
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$REID = $xorCrypt->encrypt($Result2["ID"]);
			$MessageBox .= '<br/><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&EVENTBOARD=OK&REID='.$REID.'" class="SectionLink"><img src="'.$template.'calendar_view_day.gif" align="absmiddle" title="'.$_LANG["Eventboard"].'" alt="'.$_LANG["Eventboard"].'" border="0" /> '.$Result2["Title"].'</a>';
		}
		return $MessageBox;
	}
	return "";
}

function NodeToUpper($nodelang, $nodeid)
{
	global $WEB, $URLPE;

	$pgarray[0] = $nodeid;
	$pgarray["_count"] = 0;
	$i = 0;
	
	$pgid = $nodeid;
	while($pgarray[$i] != 0)
	{
		$i++;
		$pgid1 = $WEB[$URLPE["Language"]][$pgid]["Node"];
		
		if($pgid1 != $pgarray[($i-1)])
		{
			$pgid = $pgid1;
		}
		else $pgid = $WEB[$URLPE["Language"]][$pgid]["Root"];
		
		$pgarray[$i] = $pgid + 0;
	}
	$pgarray["_count"] = $i;
	return $pgarray;
}

function TreeHighSort($a, $b)
{
	if ($a["High"] == $b["High"]) return 0;
	return ($a["High"] > $b["High"]) ? -1 : 1;
}

function TreeLowSort($a, $b)
{
	if ($a["High"] == $b["High"]) return 0;
	return ($a["High"] < $b["High"]) ? -1 : 1;
}

function FaultTreeStructure($TreeNode, $TreeArr)
{
	global $_SESSION;

	$LOGICASIL = $TreeArr;
	foreach($TreeArr as $key => $value)
	{
		if($value["Node"] == 0)
		{ 
			$sql = "select * from Mtbf_Tree where Node='".$TreeNode."' AND User='".$_SESSION["USRID"]."'";
			$result = NULL;
			$result = FetchDb($sql);
			
			$LOGICASIL[$key]["Node"] = $value["Node"] = $result["Node"];
            $LOGICASIL[$key]["Root"] = $value["Root"] = $result["Root"];
            $LOGICASIL[$key]["Name"] = $value["Name"] = $result["Name"];
            $LOGICASIL[$key]["LOGIC"] = $value["LOGIC"] = $result["LOGIC"];
            $LOGICASIL[$key]["Tree"] = $value["Tree"] = $result["Tree"];
            $LOGICASIL[$key]["High"] = $value["High"] = 0;
		}
		
		$sql = "select * from Mtbf_Components where Node='".$value["Node"]."' AND  LOGID='".$_SESSION["USRID"]."'";
		$result = NULL;
		$result = FetchDb2($sql);
		$i = 0;
		
		if($value["LOGIC"] == "AND") $pftasubtotal = "CUTSET";
		else $pftasubtotal = "CUTSET";
		
		$mtbfsubtotal = 0;
		$fitsubtotal = 0;
		$costsubtotal = 0;
		
		while($i < $result[0]["_count"])
		{
			if($value["LOGIC"] == "OR")
			{
				if($result[$i]["PFTA"] == NULL)
				{
					$pftasubtotal = "CUTSET";
				}
				else
				{
					if($pftasubtotal == "CUTSET")
					{
						$pftasubtotal = $result[$i]["PFTA"];
					}
					else
					{
						$pftasubtotal += $result[$i]["PFTA"];
					}
				}
				$fitsubtotal += $result[$i]["mtbf"];
				$costsubtotal += $result[$i]["COST"];
			}
			else if($value["LOGIC"] == "VOID")
			{
				if($result[$i]["PFTA"] == NULL)
				{
					$pftasubtotal = "CUTSET";
				}
				else
				{
					if($pftasubtotal == "CUTSET")
					{
						$pftasubtotal = $result[$i]["PFTA"];
					}
					else
					{
						$pftasubtotal += $result[$i]["PFTA"];
					}
				}
				$fitsubtotal += $result[$i]["mtbf"];
				$costsubtotal += $result[$i]["COST"];
			}
			else if($value["LOGIC"] == "AND")
			{
				if($result[$i]["PFTA"] == NULL)
				{
					$pftasubtotal = "CUTSET";
				}
				else
				{
					if($pftasubtotal == "CUTSET")
					{
						$pftasubtotal = $result[$i]["PFTA"];
					}
					else
					{
						$pftasubtotal *= $result[$i]["PFTA"];
					}
				}
				$fitsubtotal += $result[$i]["mtbf"];
				$costsubtotal += $result[$i]["COST"];
			}
			else
			{
				if($result[$i]["PFTA"] == NULL)
				{
					$pftasubtotal = "CUTSET";
				}
				else
				{
					if($pftasubtotal == "CUTSET")
					{
						$pftasubtotal = $result[$i]["PFTA"];
					}
					else
					{
						$pftasubtotal += $result[$i]["PFTA"];
					}
				}
				$fitsubtotal += $result[$i]["mtbf"];
				$costsubtotal += $result[$i]["COST"];
			}
			$i++;
		}
		$LOGICASIL[$key]["TOTAL"] = $pftasubtotal;
        $LOGICASIL[$key]["COST"] = $costsubtotal;
        $LOGICASIL[$key]["FIT"] = $fitsubtotal;
        if($fitsubtotal <= 0)
        {
        	$LOGICASIL[$key]["MTBF"] = "&infin;";
        }
        else 
        {
        	$LOGICASIL[$key]["MTBF"] = 1000000/$fitsubtotal;
        }
        
	}
	
	usort($LOGICASIL, "TreeHighSort");
	  
	$TEMP = $LOGICASIL;
	$TEMP2 = NULL;
	foreach($TEMP as $key => $value)
	{
		$TEMP2[$value["Node"]]["Node"] = $value["Node"];
        $TEMP2[$value["Node"]]["Root"] = $value["Root"];
        $TEMP2[$value["Node"]]["Name"] = $value["Name"];
        $TEMP2[$value["Node"]]["LOGIC"] = $value["LOGIC"];
        $TEMP2[$value["Node"]]["Tree"] = $value["Tree"];
        $TEMP2[$value["Node"]]["High"] = $value["High"];
        $TEMP2[$value["Node"]]["TOTAL"] = $value["TOTAL"];
        $TEMP2[$value["Node"]]["MTBF"] = $value["MTBF"];
        $TEMP2[$value["Node"]]["FIT"] = $value["FIT"];
        $TEMP2[$value["Node"]]["COST"] = $value["COST"];
	}
			
	$TEMP3 = $TEMP2;
	foreach($TEMP3 as $key => $value)
	{
		//TREE WEIGHT BEGIN
		if($TEMP2[$value["Node"]]["Weight"] == NULL)
		{
			$TEMP2[$value["Node"]]["Weight"] = 1;
		}
		
		if($TEMP2[$value["Node"]]["High"] != 0)
		{
			if($TEMP2[$value["Root"]]["Weight"] == NULL)$TEMP2[$value["Root"]]["Weight"] = $TEMP2[$value["Node"]]["Weight"];
			else $TEMP2[$value["Root"]]["Weight"] += $TEMP2[$value["Node"]]["Weight"];
		}
		//TREE WEIGHT BEGIN
		
		if($value["High"] > 0 && $value["Node"] != 0)
		{
			if($TEMP2[$value["Root"]]["LOGIC"] == "OR")
			{
				if($TEMP2[$value["Node"]]["TOTAL"] == "CUTSET")
				{
					;
				}
				else
				{
					if($TEMP2[$value["Root"]]["TOTAL"] == NULL || $TEMP2[$value["Root"]]["TOTAL"] == "CUTSET")
					{
						$TEMP2[$value["Root"]]["TOTAL"] = $TEMP2[$value["Node"]]["TOTAL"];
					}
					else
					{
						$TEMP2[$value["Root"]]["TOTAL"] += $TEMP2[$value["Node"]]["TOTAL"];
					}
					
				}
				$TEMP2[$value["Root"]]["FIT"] += $TEMP2[$value["Node"]]["FIT"];
				$TEMP2[$value["Root"]]["COST"] += $TEMP2[$value["Node"]]["COST"];
				if($TEMP2[$value["Root"]]["FIT"] <= 0)
				{
					$TEMP2[$value["Root"]]["MTBF"] = "&infin;";;
				}
				else
				{
					$TEMP2[$value["Root"]]["MTBF"] = 1000000/$TEMP2[$value["Root"]]["FIT"];
				}
				
			}
			else if($TEMP2[$value["Root"]]["LOGIC"] == "VOID")
			{
				if($TEMP2[$value["Node"]]["TOTAL"] == "CUTSET")
				{
					;
				}
				else
				{
					if($TEMP2[$value["Root"]]["TOTAL"] == NULL || $TEMP2[$value["Root"]]["TOTAL"] == "CUTSET")
					{
						$TEMP2[$value["Root"]]["TOTAL"] = $TEMP2[$value["Node"]]["TOTAL"];
					}
					else
					{
						$TEMP2[$value["Root"]]["TOTAL"] += $TEMP2[$value["Node"]]["TOTAL"];
					}
					
				}
				$TEMP2[$value["Root"]]["FIT"] += $TEMP2[$value["Node"]]["FIT"];
				$TEMP2[$value["Root"]]["COST"] += $TEMP2[$value["Node"]]["COST"];
				if($TEMP2[$value["Root"]]["FIT"] <= 0)
				{
					$TEMP2[$value["Root"]]["MTBF"] = "&infin;";
				}
				else
				{
					$TEMP2[$value["Root"]]["MTBF"] = 1000000/$TEMP2[$value["Root"]]["FIT"];
				}
			}
			else if($TEMP2[$value["Root"]]["LOGIC"] == "AND")
			{
				if($TEMP2[$value["Node"]]["TOTAL"] == "CUTSET")
				{
					;
				}
				else
				{
					if($TEMP2[$value["Root"]]["TOTAL"] == NULL || $TEMP2[$value["Root"]]["TOTAL"] == "CUTSET")
					{
						$TEMP2[$value["Root"]]["TOTAL"] = $TEMP2[$value["Node"]]["TOTAL"];
					}
					else
					{
						$TEMP2[$value["Root"]]["TOTAL"] *= $TEMP2[$value["Node"]]["TOTAL"];
					}
				}
				
				$TEMP2[$value["Root"]]["FIT"] += $TEMP2[$value["Node"]]["FIT"];
				$TEMP2[$value["Root"]]["COST"] += $TEMP2[$value["Node"]]["COST"];
				if($TEMP2[$value["Root"]]["FIT"] <= 0)
				{
					$TEMP2[$value["Root"]]["MTBF"] = "&infin;";;
				}
				else
				{
					$TEMP2[$value["Root"]]["MTBF"] = 1000000/$TEMP2[$value["Root"]]["FIT"];
				}
			}
			else 
			{
				if($TEMP2[$value["Node"]]["TOTAL"] == "CUTSET")
				{
					;
				}
				else
				{
					if($TEMP2[$value["Root"]]["TOTAL"] == NULL || $TEMP2[$value["Root"]]["TOTAL"] == "CUTSET")
					{
						$TEMP2[$value["Root"]]["TOTAL"] = $TEMP2[$value["Node"]]["TOTAL"];
					}
					else
					{
						$TEMP2[$value["Root"]]["TOTAL"] += $TEMP2[$value["Node"]]["TOTAL"];
					}
					
				}
				$TEMP2[$value["Root"]]["FIT"] += $TEMP2[$value["Node"]]["FIT"];
				$TEMP2[$value["Root"]]["COST"] += $TEMP2[$value["Node"]]["COST"];
				if($TEMP2[$value["Root"]]["FIT"] <= 0)
				{
					$TEMP2[$value["Root"]]["MTBF"] = "&infin;";
				}
				else
				{
					$TEMP2[$value["Root"]]["MTBF"] = 1000000/$TEMP2[$value["Root"]]["FIT"];
				}
			}
		}
	}
	
	return $TEMP2;
}

function TreeGraphics($FAULTTREE, &$coordx, &$coordy)
{
	$maxx = 0;
	$maxy = 0;
	$TEMP = $FAULTTREE;
	$max = 0;
	$maxrow = 0;
	$last = -1;
	$old = -2;
	$istart = 0;
	$next = 0;
	foreach($TEMP as $key => $value)
	{
		if($istart == 0)
		{
		$next = $value["High"];
		$istart = 1;
		$maxrow = $max = 0;
		}
		
		if($next != $value["High"])
		{
			if($maxrow < $max)
			{
			$maxrow = $max;
			}
			$max = 1;
		}
		else
		{
			$max++;
		}
	}
	
	$treewmax = $maxrow;

	$TEMP = $FAULTTREE;
	$max = 0;
	$maxrow = 0;
	$last = -1;
	$old = -2;
	$istart = 0;
	$next = 0;
	foreach($TEMP as $key => $value)
	{
		if($istart == 0)
		{
		$next = $value["High"];
		$istart = 1;
		$maxrow = $max = 0;
		}
		
		if($next != $value["High"])
		{
			if($maxrow < $max)
			{
			$maxrow = $max;			
			//print " ".$maxrow;
			}
			$max = 1;
			$next = $value["High"];
			//print "\n";
		}
		else
		{
			$max++;
		}
	}
	
	$TEMP = $FAULTTREE;
	usort($TEMP, "TreeLowSort");
	
	$iindex = 0;
	$x1 = 0;
	$y1 = -70;
	$x2 = 0;
	$y2 = 0;
	$next = -1;
	foreach($TEMP as $key => $value)
	{
		if($iindex == 0)
		{
			$FAULTTREE[$value["Node"]]["X1"] = 0;
			$iindex++;
		}
		
		if($next != $value["High"])
		{
			$y1 += 70;
			$next = $value["High"];
		}
		
		if($iindex == 1)
		{
			$x1 = $FAULTTREE[$value["Node"]]["X1"];
			$iindex++;
		}
		else
		{
			$x1 = $FAULTTREE[$value["Root"]]["X1"];
			$iindex++;
			$FAULTTREE[$value["Root"]]["X1"] += $value["Weight"];
		}
		
		$FAULTTREE[$value["Node"]]["X1"] = $x1;
		
		$FAULTTREE[$value["Node"]]["XX1"] = $x1;
		$FAULTTREE[$value["Node"]]["YY1"] = $y1;
		$FAULTTREE[$value["Node"]]["XX2"] = $x1+$value["Weight"];
		$FAULTTREE[$value["Node"]]["YY2"] = $y1;
		
		if($maxx < $FAULTTREE[$value["Node"]]["XX2"])$maxx = $FAULTTREE[$value["Node"]]["XX2"];
		if($maxy < $FAULTTREE[$value["Node"]]["YY2"])$maxy = $FAULTTREE[$value["Node"]]["YY2"];
		
		if($value["High"] == 0)
		{
			;
		}
		else
		{
			$center = ($FAULTTREE[$value["Node"]]["XX1"]+$FAULTTREE[$value["Node"]]["XX2"])/2;
			if($FAULTTREE[$value["Root"]]["XXX1"] == NULL)$FAULTTREE[$value["Root"]]["XXX1"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX1"] > $center)$FAULTTREE[$value["Root"]]["XXX1"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX2"] == NULL)$FAULTTREE[$value["Root"]]["XXX2"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX2"] < $center)$FAULTTREE[$value["Root"]]["XXX2"] = $center;
		}
		
		$x1 += $value["Weight"];
	}
	
	$coordx = $maxx;
	$coordy = $maxy;
	return $FAULTTREE;
}

function FaultTreeGraphics($FAULTTREE, &$coordx, &$coordy)
{
	$maxx = 0;
	$maxy = 0;
	$TEMP = $FAULTTREE;
	$max = 0;
	$maxrow = 0;
	$last = -1;
	$old = -2;
	$istart = 0;
	$next = 0;
	foreach($TEMP as $key => $value)
	{
		if($istart == 0)
		{
		$next = $value["High"];
		$istart = 1;
		$maxrow = $max = 0;
		}
		
		if($next != $value["High"])
		{
			if($maxrow < $max)
			{
			$maxrow = $max;
			}
			$max = 1;
		}
		else
		{
			$max++;
		}
	}
	
	$treewmax = $maxrow;

	$TEMP = $FAULTTREE;
	$max = 0;
	$maxrow = 0;
	$last = -1;
	$old = -2;
	$istart = 0;
	$next = 0;
	foreach($TEMP as $key => $value)
	{
		if($istart == 0)
		{
		$next = $value["High"];
		$istart = 1;
		$maxrow = $max = 0;
		}
		
		if($next != $value["High"])
		{
			if($maxrow < $max)
			{
			$maxrow = $max;			
			//print " ".$maxrow;
			}
			$max = 1;
			$next = $value["High"];
			//print "\n";
		}
		else
		{
			$max++;
		}
	}
	
	$TEMP = $FAULTTREE;
	usort($TEMP, "TreeLowSort");
	
	$iindex = 0;
	$x1 = 0;
	$y1 = -150;
	$x2 = 0;
	$y2 = 0;
	$next = -1;
	foreach($TEMP as $key => $value)
	{
		if($iindex == 0)
		{
			$FAULTTREE[$value["Node"]]["X1"] = 0;
			$iindex++;
		}
		
		if($next != $value["High"])
		{
			$y1 += 150;
			$next = $value["High"];
		}
		
		if($iindex == 1)
		{
			$x1 = $FAULTTREE[$value["Node"]]["X1"];
			$iindex++;
		}
		else
		{
			$x1 = $FAULTTREE[$value["Root"]]["X1"];
			$iindex++;
			$FAULTTREE[$value["Root"]]["X1"] += $value["Weight"];
		}
		
		$FAULTTREE[$value["Node"]]["X1"] = $x1;
		
		$FAULTTREE[$value["Node"]]["XX1"] = $x1;
		$FAULTTREE[$value["Node"]]["YY1"] = $y1;
		$FAULTTREE[$value["Node"]]["XX2"] = $x1+$value["Weight"];
		$FAULTTREE[$value["Node"]]["YY2"] = $y1;
		
		if($maxx < $FAULTTREE[$value["Node"]]["XX2"])$maxx = $FAULTTREE[$value["Node"]]["XX2"];
		if($maxy < $FAULTTREE[$value["Node"]]["YY2"])$maxy = $FAULTTREE[$value["Node"]]["YY2"];
		
		if($value["High"] == 0)
		{
			;
		}
		else
		{
			$center = ($FAULTTREE[$value["Node"]]["XX1"]+$FAULTTREE[$value["Node"]]["XX2"])/2;
			if($FAULTTREE[$value["Root"]]["XXX1"] == NULL)$FAULTTREE[$value["Root"]]["XXX1"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX1"] > $center)$FAULTTREE[$value["Root"]]["XXX1"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX2"] == NULL)$FAULTTREE[$value["Root"]]["XXX2"] = $center;
			if($FAULTTREE[$value["Root"]]["XXX2"] < $center)$FAULTTREE[$value["Root"]]["XXX2"] = $center;
		}
		
		$x1 += $value["Weight"];
	}
	
	$coordx = $maxx;
	$coordy = $maxy;
	return $FAULTTREE;
}

function strip_html_tags($text)
{
    $text = preg_replace(
        array(
          // Remove invisible content
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
          // Add line breaks before and after blocks
            '@</?((address)|(blockquote)|(center)|(del))@iu',
            '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
            '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
            '@</?((table)|(th)|(td)|(caption))@iu',
            '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
            '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
            '@</?((frameset)|(frame)|(iframe))@iu',
        ),
        array(
            ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
            "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0", "\n\$0",
            "\n\$0", "\n\$0",
        ),
        $text );
    return strip_tags( $text );
}
?>
