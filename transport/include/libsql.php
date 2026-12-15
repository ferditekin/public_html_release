<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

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
	//# tel: 0531 461 10 76                            #
	//##################################################

	//global $HOST, $DB, $USER, $PASS, $LINK;	
	/*
	$HOST	= "localhost";
	$DB		= "transport";
	$USER	= "root";
	$PASS	= "newpmpassword";
	
	$HOST	= "localhost";
	$DB		= "polimore_transport";
	$USER	= "polimore_transpo";
	$PASS	= "transport2007";
	*/

$LINK = new mysqli();

function ErrorTroubleshooterMessage($query)
{
	global $_POST, $_GET, $_SESSION, $_LANG;
	echo ' ErrorTroubleshooterMessage '.$query; exit();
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

/*
mail($mail, "Error Troubleshooter (".$exterrorcode.")", $message,
 "From: info@mtbf.polimore.com\r\n"
."Bcc: info@mtbf.polimore.com\r\n"
."Reply-To: info@mtbf.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());
*/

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
	global $HOST, $DB, $PASS, $USER, $LINK;

	$HOST	= "127.0.0.1";
	$DB	= "transport";
	$USER	= "ferditekin";
	$PASS	= "123456";

	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	try
	{
		$LINK = new mysqli($HOST, $USER, $PASS, $DB);
		$LINK->set_charset('utf8mb4');
	}
	catch (mysqli_sql_exception $e)
	{
		error_log($e->getMessage());
		die(ErrorTroubleshooterMessage($querystring));
	}
}

function CloseDb()
{
	global $LINK;
	ConnectDb();
	return $LINK->close();
}

function QueryDb($querystring)
{
	global $LINK;
	ConnectDb();

	//echo ' <br /> burası : '.$querystring;

	$TEMPLINK = $LINK->query($querystring) or die(ErrorTroubleshooterMessage($querystring));
	return $TEMPLINK;
}

function FetchDb($querystring)
{
	global $LINK;
	ConnectDb();

	//echo ' <br /> burası '.$querystring;

	$tempresult = $LINK->query($querystring) or die(ErrorTroubleshooterMessage($querystring));
	$result = $tempresult->fetch_object();
	$returnresults = null; 
	if(isset($result) && $result != '')
	{	
		foreach($result as $key => $value)
		{
			//$tempkey = str_replace($RTYPE, "", $key);
			$returnresults[$key] = $value; 
		}
	}	

	return $returnresults;
}

function FetchDbl($querystring)
{
	global $LINK;
	ConnectDb();

	$tempresult = $LINK->query($querystring) or die(ErrorTroubleshooterMessage($querystring));
	$result = $tempresult->fetch_object();
	$returnresults[] = null;
	if(isset($result) && $result != '')
	{
		foreach($result as $key => $value)
		{
			//$tempkey = str_replace($RTYPE, "", $key);
			$returnresults[$key] = $value; 
		}
	}	

	return $returnresults;
}

function FetchDbl2($querystring)
{
	global $LINK;
	ConnectDb();

	$result = $LINK->query($querystring);
	if (isset($result) && $result != '') return $result->fetch_object();
	else return;
}

function FetchDb2($querystring)
{
    global $LINK;
    ConnectDb();
    $Result = $LINK->query($querystring) or die(ErrorTroubleshooterMessage($querystring));
    if (!$Result) {
        return ["_count" => 0];
    }
        
    $Rows = [];
	$Row = null;
    $i = 0;
    
    while ($Row = $Result->fetch_object()) 
    {
        $Rows[$i] = (array)$Row;
        $i++;
    }
    
    $Rows[0]["_count"] = $i; 
    
    return $Rows;
}

function ComboBoxList($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField)
{
	global $_LANG, $LINK;

	ConnectDB();
	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';

	if($ComboBoxName == "userlevel")
	{
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'>";
		while($row = $Result->fetch_object())
		{
			if($Default == $row->{$ValueField})
			{
				print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected='selected' >".$_LANG['UserLevel'][$row->{$ValueField}]."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row->{$ValueField}."'>".$_LANG['UserLevel'][$row->{$ValueField}]."</option>";
			}
		};
		print "\n\t</select>\n";
	}
	else
	{
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."' >";
		while($row = $Result->fetch_object())
		{
			$temprow = $row->{$LabelField};
			$lenght = strlen($temprow);
			if($lenght > 20)$temprow = utf8_substr($temprow, 0, 20)."...";
			if($Default == $row->{$LabelField})
			{
				print "\n\t\t<option value=\"".$row->{$LabelField}."\" selected='selected' >".$temprow."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row->{$LabelField}."'>".$temprow."</option>";
			}
		};
		print "\n\t</select>\n";
	}
}

function ListBox($ListQuery, $ListBoxName, $Default, $ValueField, $LabelField)
{
	global $LINK;
	global $_LANG;
	ConnectDB();
	$Result = QueryDb($ListQuery);
	if(!isset($Default)) $Default='0';

	{
		print "\n\t<select size='5' multiple name='".$ListBoxName."[]' id='".$ListBoxName."' >";
		while($row = $Result->fetch_object())
		{
			$temprow = $row->{$LabelField};
			$lenght = strlen($temprow);
			if($lenght > 20)$temprow = utf8_substr($temprow, 0, 20)."...";
			if($Default == $row->{$ValueField})
			{
				print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected>".$temprow."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
			}
		};
		print "\n\t</select>\n";
	}
}

function ComboBoxList3($ComboQuery, $ComboBoxName, $Default, $FirstValueText, $ValueField, $LabelField, $Class)
{
	global $LINK;
	ConnectDB();
	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';
		if($Class != "") $buttonclass = "class='".$Class."'";
	else $buttonclass = "";
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."' ".$buttonclass.">";
	if($Default == "") print "\n\t\t<option value=\"\" selected>".$FirstValueText."</option>";
	else print "\n\t\t<option value=\"\">".$FirstValueText."</option>";
	while($row = $Result->fetch_object())
	{
		$temprow = $row->{$LabelField};
		$lenght = strlen($temprow);
		if($lenght > 20)$temprow = utf8_substr($temprow, 0, 20)."...";
			
		if($Default == $row->{$ValueField})
		{
			print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected>".$temprow."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
		}
	};
	print "\n\t</select>\n";
}

function ReportComboBoxList($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField)
{
	global $LINK;
	ConnectDB();
	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'>";
	while($row = $Result->fetch_object())
	{
		if($Default == $row->{$ValueField})
		{
			print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected>".$row->{$LabelField}."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row->{$ValueField}."'>".$row->{$LabelField}."</option>";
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
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'  ".$JavaText.">";
	while($row = $Result->fetch_object())
	{
		$temprow = $row->{$LabelField};
		$lenght = strlen($temprow);
		if($lenght > 20)$temprow = utf8_substr($temprow, 0, 20)."...";
		
		if($Default == $row->{$ValueField})
		{
			print "\n\t\t<option value='".$row->{$ValueField}."' selected>".$temprow."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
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


	if(isset($RootRow["Node"]) && $RootRow["Node"] != 0)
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

	if(isset($NodeRow["Node"]) && $NodeRow["Node"] != 0)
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

function GetTreeName($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	$str = "select * from Mtbf_Tree where (Tree='".$TreeNameNumber."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
	$Result = FetchDb($str);
	return $Result;
}

function GetCOATreeName($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	$str = "select * from Transport_COA where (Tree='".$TreeNameNumber."' AND User='".$_SESSION["USRID"]."')";
	$Result = FetchDb($str);
	return $Result;
}

function GetTreeNameAll($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Mtbf_Tree where Tree='".$TreeNameNumber."'";
		$R1 = FetchDb($str);
		$str = "select * from Mtbf_User where UID='".$R1["User"]."'";
		$R2 = FetchDb($str);
		
		if($R2["ORGID"] == $_SESSION["ORGID"])
		{
			$str = "select * from Mtbf_Tree where (Tree='".$TreeNameNumber."' AND User='".$R2["UID"]."') order by Number, Name";
		}
		else
		{
			$str = "select * from Mtbf_Tree where (Tree='".$TreeNameNumber."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
		}
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Tree='".$TreeNameNumber."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
	}
	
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

function Tree($TreeNameNumber, $Level=0)
{
	global $_SESSION;
	ConnectDb();
	$IUD = 0;
	$ORGID=0;
	
	if($Level == 0)
	{
		$UID = $_SESSION["USRID"];
		$ORGID = $_SESSION["ORGID"];
	}
	else
	{
		$query = "select * from Mtbf_Tree where Tree='".$TreeNameNumber."'";
		$ResultUID = FetchDb($query);
		$UID = $ResultUID["User"];
		
		$query = "select * from Mtbf_User where UID='".$UID."'";
		$ResultORGID = FetchDb($query);
		$ORGID = $ResultORGID["ORGID"];
	}
	
	$query = "select * from Transport_Log where UID='".$UID."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
	$ResultCache = FetchDb($query);
	if(isset($ResultCache["Data"]) && $ResultCache["Data"] != "")
	{ 
		$WR = unserialize($ResultCache["Data"]);
		//print_r($WR);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$Tree = $TreeNameNumber;
	
		$Tree *= -1;
		$str = "select Tree, Root, Node, Name, User, Number from Mtbf_Tree where ((Tree='".$Tree."' OR Tree='-".$Tree."') AND User='".$_SESSION["USRID"]."') Order by Number DESC";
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
		
		$query = "delete from Transport_Log where UID='".$UID."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Transport_Log (`UID`, `UID2`, `Name`, `Type`, `LDate`, `Data`  ) values('".$UID."', '".$UID."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		
		return $WR;
	}
}

function TreeX($TreeNameNumber, $Level=0)
{
	global $_SESSION;
	ConnectDb();
	$IUD = 0;
	$ORGID=0;
	
	if($Level == 0)
	{
		$UID = $_SESSION["USRID"];
		$ORGID = $_SESSION["ORGID"];
	}
	else
	{
		$query = "select * from Mtbf_Tree where Tree='".$TreeNameNumber."'";
		$ResultUID = FetchDb($query);
		$UID = $ResultUID["User"];
		
		$query = "select * from Mtbf_User where UID='".$UID."'";
		$ResultORGID = FetchDb($query);
		$ORGID = $ResultORGID["ORGID"];
	}
	
	$query = "select * from Transport_Log where UID='".$UID."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
	$ResultCache = FetchDb($query);
	if($ResultCache["Data"] != "")
	{ 
		$WR = unserialize($ResultCache["Data"]);
		//print_r($WR);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$TempTreeName = "tree".$UID;
		$Tree = $TreeNameNumber;
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
	
		$Tree *= -1;
		$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$UID."') order by Number, Name";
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
						$WR[$i]["User"] = $CH["User"];
						$WR[$i]["Number"] = $CH["Number"];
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
		
		$query = "delete from Transport_Log where UID='".$UID."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Transport_Log (`UID`, `UID2`, `Name`, `Type`, `LDate`, `Data`  ) values('".$UID."', '".$UID."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		
		return $WR;
	}
}

function COATree($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	$query = "select * from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Name='".$TreeNameNumber."' AND Type='COA'";
	$ResultCache = FetchDb($query);
	if(isset($ResultCache["Data"]) && $ResultCache["Data"] != "")
	{
		$WR = unserialize($ResultCache["Data"]);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$TempTreeName = "coatree".$_SESSION["USRID"];
		$Tree = $TreeNameNumber;
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
	
		$Tree *= -1;
		$str = "select Tree, Root, Node, Name, Number, Type, User, P1, P2, P3, P4 from Transport_COA where ((Tree='".$Tree."' OR Tree='-".$Tree."') AND User='".$_SESSION["ORGID"]."') Order by Number DESC";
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
		
		$query = "delete from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Type='COA' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Transport_Log (`UID`, `UID2`, `Name`, `Type`, `LDate`, `Data`) values('".$_SESSION["ORGID"]."', '".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'COA', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		return $WR; 
	}
}

function COATreeX($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	$query = "select * from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Name='".$TreeNameNumber."' AND Type='COA'";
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
		$TempTreeName = "coatree".$_SESSION["USRID"];
		$Tree = $TreeNameNumber;
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
	
		$Tree *= -1;
		$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, Number, Type, User, P1, P2, P3, P4 from Transport_COA where ((Tree='".$Tree."') AND User='".$_SESSION["ORGID"]."') Order by Number";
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
						$WR[$i]["User"] = $CH["User"];
						$WR[$i]["Number"] = $CH["Number"];
						$WR[$i]["P1"] = $CH["P1"];
						$WR[$i]["P2"] = $CH["P2"];
						$WR[$i]["P3"] = $CH["P3"];
						$WR[$i]["P4"] = $CH["P4"];
						$WR[$i]["Type"] = $CH["Type"];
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
		
		$query = "delete from Transport_Log where UID='".$_SESSION["ORGID"]."' AND Type='COA' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Transport_Log (`UID`, `UID2`, `Name`, `Type`, `LDate`, `Data`) values('".$_SESSION["ORGID"]."', '".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'COA', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		return $WR; 
	}
}

function TreeAll($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	
	if($_SESSION["USRID"] == $_SESSION["ORGID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Mtbf_Tree where Tree='".$TreeNameNumber."'";
		$R1 = FetchDb($str);
		$str = "select * from Mtbf_User where UID='".$R1["User"]."'";
		$R2 = FetchDb($str);
		if($R2["ORGID"] == $_SESSION["USRID"] 
		OR $_SESSION["USERLEVEL"] == "Passenger" 
		OR $_SESSION["USERLEVEL"] == "Vehicle" 
		OR $_SESSION["USERLEVEL"] == "Organization" 
		OR $_SESSION["USERLEVEL"] == "All"
		OR $_SESSION["USERLEVEL"] == "All+Personnel"
		OR $_SESSION["USERLEVEL"] == "All+Management")
		{
			$query = "select * from Transport_Log where UID='".$R2["UID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
			//$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$R2["UID"]."') order by Number, Name";
		}
		else
		{
			$query = "select * from Transport_Log where UID='".$_SESSION["USRID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
			//$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
		}
	}
	else
	{
		$query = "select * from Transport_Log where UID='".$_SESSION["USRID"]."' AND Name='".$TreeNameNumber."' AND Type='TREE'";
		//$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$_SESSION["USRID"]."') order by Number Name";
	}
	$ResultCache = FetchDb($query);

	if(isset($ResultCache["Data"]) && $ResultCache["Data"] != "")
	{
		$WR = unserialize($ResultCache["Data"]);
		return $WR;
	}
	else
	{
		$High = 1;
		$WR[0]["Node"] = 0; //push array for exist node
		$TempTreeName = "tree".$_SESSION["USRID"].rand(1,20);
		$Tree = $TreeNameNumber;
		$str = "drop table if exists ".$TempTreeName;
		QueryDb($str);
		$tempuid = 0;
	
		$Tree *= -1;
		if($_SESSION["USRID"] == $_SESSION["ORGID"])
		{
			$str = "select * from Mtbf_Tree where Tree='".$Tree."'";
			$R1 = FetchDb($str);

			if(isset($R1["User"]) && $R1["User"] != '' && $R1["User"] != 0)
			{
				$str = "select * from Mtbf_User where UID='".$R1["User"]."'";
				$R2 = FetchDb($str);				
			}	

			if(isset($R2["ORGID"]) && $R2["ORGID"] == $_SESSION["USRID"])
			{
				$tempuid = $R2["UID"];
				$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$R2["UID"]."') order by Number, Name";
			}
			else
			{
				$tempuid = $_SESSION["USRID"];
				$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
			}
		}
		else
		{
			$tempuid = $_SESSION["USRID"];
			$str = "create table ".$TempTreeName." select Tree, Root, Node, Name, User, Number from Mtbf_Tree where (Tree='".$Tree."' AND User='".$_SESSION["USRID"]."') order by Number, Name";
		}
		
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
						$WR[$i]["User"] = $CH["User"];
						$WR[$i]["Number"] = $CH["Number"];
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
		
		$query = "delete from Transport_Log where UID='".$tempuid."' AND Type='TREE' AND Name='".$TreeNameNumber."'";
		QueryDb($query);
		
		$query = "insert into Transport_Log (`UID`, `UID2`, `Name`, `Type`, `LDate`, `Data`  ) values('".$tempuid."', '".$_SESSION["USRID"]."', '".$TreeNameNumber."', 'TREE', '".$ldate."', '".$serialize."')";
		QueryDb($query);
		
		return $WR;
	}
}

function  GetTreeUserID($TreeNameNumber)
{
	global $_SESSION;
	ConnectDb();
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Mtbf_Tree where Tree='".$TreeNameNumber."'";
		$R1 = FetchDb($str);
		$str = "select * from Mtbf_User where UID='".$R1["User"]."'";
		$R2 = FetchDb($str);
		
		if($R2["ORGID"] == $_SESSION["ORGID"])
		{
			return $R2["UID"];
		}
		else
		{
			return 0;
		}
	}
	else
	{
		return 0;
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
		$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Number, Name";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'>";
		while($Row = $Result->fetch_object())
		{
			$tempname = $Row->Name;
			$lenght = strlen($tempname);
			if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
			if($Row->Number != "" && $Row->Number != 0)$treenumber = " ( ".$Row->Number." ) ";
			else $treenumber = "";
			print "\n\t\t<option value='".$Row->Tree."'>".$tempname.$treenumber."</option>";
		}
		print "\n</select>\n";
	}
  }

function SelectCOABox($STBName)
{
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Transport_COA where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		echo $_LANG['Notice']['54'];
	}
	else
	{
		$str = "select * from Transport_COA where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'>";
		while($Row = $Result->fetch_object())
		{
			$tempname = $Row->Name;
			$lenght = strlen($tempname);
			if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
			
			print "\n\t\t<option value='".$Row->Tree."'>".$tempname."</option>";
		}
		print "\n</select>\n";
	}
}

function SelectUserTreeBox($STBName, $UserID)
{
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$UserID."')";
	$Row = FetchDb($str);
	
	$Tree["Error"] = 0;
	$Tree["Count"] = 0;
	$Tree["Result"] = "";
	
	if($Row["count(*)"] <= 0)
	{
		$Tree["Result"] = $_LANG['Notice']['49'];
		$Tree["Error"] = 0;
		$Tree["Count"] = 0;
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$UserID."') order by Number, Name";
		$Result = QueryDb($str);
		$Tree["Result"] .= "\n\t<Select name='".$STBName."'>";
		while($Row = $Result->fetch_object())
		{
			if($Row->Number != "" && $Row->Number != 0)$treename = " ( ".$Row->Number." )";
			else $treename = "";
			$lenght = strlen($Row->Name);
			if($lenght > 20) $Row->Name = utf8_substr($Row->Name, 0, 20)."...";
			$Tree["Result"] .= "\n\t\t<option value='".$Row->Tree."'>".$Row->Name.$treename."</option>";
			$Tree["Count"] = $Tree["Count"] + 1;
		}
		$Tree["Result"] .= "\n</select>\n";
	}
	
	return $Tree;
}

function SelectTreeNodeBox($TreeName)
  {
  	global $_SESSION;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where ((Tree='".-$TreeName."' OR Tree='".$TreeName."') AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);

	//echo ' burası tree node box ';
	if($Row["count(*)"] <= 0)
	{
		return $_LANG['Notice']['51'];
	}
	else
	{
		$str = "select * from Mtbf_Tree where (Node='".((-1)*$TreeName)."' AND User ='".$_SESSION["USRID"]."') order by Number";
		$Result = FetchDb($str);
		$TREETEMP = Tree($TreeName);

		if($Result["Number"] != "" && $Result["Number"] != 0)$nodenumber = " (".$Result["Number"].") ";
		else $nodenumber = "";
		
		print "\n\t<Select name='SelectTreeNodeBox'>";
			
		$tempname = $Result["Name"];
		$lenght = strlen($tempname);
		if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
		
		print "\n\t\t<option value='".$Result["Node"]."'>".$tempname.$nodenumber."</option>";

		$n = 0;
		while($TREETEMP[$n]["Node"] != 0)
		{
			$tempname = $TREETEMP[$n]["Name"];
			$lenght = strlen($tempname);
			if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
			
			if($TREETEMP[$n]["Number"] != "" && $TREETEMP[$n]["Number"] != 0)$nodenumber = " (".$TREETEMP[$n]["Number"].") ";
			else $nodenumber = "";
			$rpt = str_repeat("&nbsp; ", $TREETEMP[$n]["High"]);
			print "\n\t\t<option value='".$TREETEMP[$n]["Node"]."'>".$rpt.$nodenumber.$tempname."</option>";
			$n++;
		}
		print "\n</select>\n";
	}
}

function SelectCOANodeBox($TreeName)
  {
  	global $_SESSION;
  	ConnectDb();
	$str = "select count(*) from Transport_COA where ((Tree='".-$TreeName."' OR Tree='".$TreeName."') AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		return $_LANG['Notice']['51'];
	}
	else
	{
		$str = "select * from Transport_COA where (Node='".((-1)*$TreeName)."' AND User ='".$_SESSION["USRID"]."')";
		$Result = FetchDb($str);
		$TREETEMP = COATree($TreeName);

		print "\n\t<Select name='SelectTreeNodeBox'>";

		$tempname = $Result["Name"];
		$lenght = strlen($tempname);
		if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
		
		print "\n\t\t<option value='".$Result["Node"]."'>".$tempname."</option>";

		$n = 0;
		while($TREETEMP[$n]["Node"] != 0)
		{
			$tempname = $TREETEMP[$n]["Name"];
			$lenght = strlen($tempname);
			if($lenght > 20)$tempname = utf8_substr($tempname, 0, 20)."...";
		
			$number = "";
			$type = "";
			
			if($TREETEMP[$n]["Number"] > 0)$number = $TREETEMP[$n]["Number"]." ";
			if($TREETEMP[$n]["Type"] != "")$type = " ( ".$TREETEMP[$n]["Type"]." )";
			
			$rpt = str_repeat("&nbsp; ", $TREETEMP[$n]["High"]);
			print "\n\t\t<option value='".$TREETEMP[$n]["Node"]."'>".$rpt.$number.$tempname.$type."</option>";
			$n++;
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

function SelectTreeBoxScript($STBName, $Level=0)
{
  	global $_SESSION, $_LANG;
  	ConnectDb();
  	$RowData[0]["_count"]=0;
	if($Level == 0)
	{
		$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
		$RowCount = FetchDb($str);
		
		if($RowCount["count(*)"] > 0)
		{
			$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Number, Name";
			$RowFull = FetchDb2($str);
			$i = 0;
			while($i < $RowFull[0]["_count"])
			{
				$RowData[$i]["Tree"] = $RowFull[$i]["Tree"];
				$RowData[$i]["Name"] = $RowFull[$i]["Name"];
				$RowData[$i]["Number"] = $RowFull[$i]["Number"];
				$i++;
			}
			$RowData[0]["_count"] = $i;
		}
		else $RowData[0]["_count"] = 0;
	}
	else if($Level != 0)
	{
		$str = "select * from Mtbf_User where (ORGID != 0 AND ORGID ='".$_SESSION["ORGID"]."')";
		$UserFull = FetchDb2($str);
		$ui = 0;
		$k = 0;
		while($ui < $UserFull[0]["_count"])
		{
			$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$UserFull[$ui]["UID"]."') order by Number, Name";
			$UserTree = FetchDb2($str);
			$i = 0;
			while($i < $UserTree[0]["_count"])
			{
				$RowData[$k]["Tree"] = $UserTree[$i]["Tree"];
				$RowData[$k]["Name"] = $UserTree[$i]["Name"];
				$RowData[$k]["Number"] = $UserTree[$i]["Number"];
				$k++;
				$i++;
			}
			$ui++;
		}
		$RowData[0]["_count"] = $k;
	}

	if($RowData[0]["_count"] <= 0)
	{
		echo $_LANG['Notice']['49'];
	}
	else
	{
		print "\n\t<Select name='".$STBName."'  onchange='setCities(this)'>";
		$jk = 0;
		while($jk < $RowData[0]["_count"])
		{
			if($jk == 0)
			{
				print "\n\t\t<option value='0'>Organisazyon şeması seç...</option>";
			}
			if($RowData[$jk]["Number"] != "" && $RowData[$jk]["Number"] != 0)$treenumber = " ( ".$RowData[$jk]["Number"]." )";
			else $treenumber = "";
			if(strlen($RowData[$jk]["Name"]) < 20)$temp = $RowData[$jk]["Name"];
			else $temp = utf8_substr($RowData[$jk]["Name"],0,20)."...";
			print "\n\t\t<option value='".$RowData[$jk]["Tree"]."'>".$temp.$treenumber."</option>";
			$jk++;
		}
		print "\n</select>\n";
	}
}

function SelectTreeNodeBoxScript()
{
  	global $_SESSION, $LINK;
  	ConnectDb();
	$str = "select count(*) from Mtbf_Tree where ((Tree < 0) AND User ='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
	
	if($Row["count(*)"] >0)
	{
		$str = "select * from Mtbf_Tree where ((Tree < 0) AND User ='".$_SESSION["USRID"]."') order by Number, Name";
		$Result1 = QueryDb($str);
		$Trees[0]["count"] = 0;
		$Tress[0]["Tree"] = "0";
		$Tress[0]["Name"] = "0";
		$j = 0;
		while($Row = $Result1->fetch_object())
		{
			$Trees[$j]["Tree"] = $Row->Tree;
			$Trees[$j]["Name"] = $Row->Name;
			$Trees[$j]["Node"] = $Row->Node;
			$Trees[$j]["N"] = $Row->Number;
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
				print "regiondb[\"".$Trees[$k]["Tree"]."\"] = [\n";
				$cr = 0 ;
				
				if(isset($Trees[$k]["Number"]) && $Trees[$k]["Number"] != "" && $Trees[$k]["Number"] != 0)$treenumber = " ( ".$Trees[$k]["Number"]." )";
				else $treenumber = "";
			
				if(strlen($Trees[$k]["Name"]) < 20)$temp = $Trees[$k]["Name"];
				else $temp = utf8_substr($Trees[$k]["Name"], 0, 20)."...";
				
				print "{value:\"".$Trees[$k]["Node"]."\", text:\"".$temp.$treenumber."\"}";
				$n = 0;
				while($TREETEMP[$n]["Node"] != 0)
				{
					if($cr == 0)
					{
						$cr = 1; print ",\n";
					}
					else
					{
						print ",\n";
					}
					
					if($TREETEMP[$n]["Number"] != "" && $TREETEMP[$n]["Number"] != 0)$nodenumber = "( ".$TREETEMP[$n]["Number"]." ) ";
					else $nodenumber = "";
					
					if(strlen($TREETEMP[$n]["Name"]) < 20)$tempn = $TREETEMP[$n]["Name"];
					else $tempn = utf8_substr($TREETEMP[$n]["Name"], 0, 20)."...";
					
					$rpt = str_repeat("—", $TREETEMP[$n]["High"]);
					print "{value:\"".$TREETEMP[$n]["Node"]."\", text:\"|".$rpt.$nodenumber.$tempn."\"}";
					$n++;
				}
				print "];\n";
			}
		}
	}
}

function SelectTreeNodeBoxScript2($variablename, $Level=0)
{
  	global $_SESSION;
  	ConnectDb();

  	$Trees[0]["_count"] = 0;
	if($Level == 0)
	{
		$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
		$RowCount = FetchDb($str);
		
		if($RowCount["count(*)"] > 0)
		{
			$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Number, Name";
			$RowFull = FetchDb2($str);
			$i = 0;
			while($i < $RowFull[0]["_count"])
			{
				$Trees[$i]["Tree"] = $RowFull[$i]["Tree"];
				$Trees[$i]["Name"] = $RowFull[$i]["Name"];
				$Trees[$i]["Node"] = $RowFull[$i]["Node"];
				$Trees[$i]["N"] = $RowFull[$i]["Number"];
				$Trees[$i]["UID"] = $RowFull[$i]["User"];
				$i++;
			}
			$Trees[0]["_count"] = $i;
		}
		else $Trees[0]["_count"] = 0;
	}
	else if($Level != 0)
	{
		$str = "select * from Mtbf_User where (ORGID != 0 AND ORGID ='".$_SESSION["ORGID"]."')";
		$UserFull = FetchDb2($str);
		$ui = 0;
		$k = 0;
		while($ui < $UserFull[0]["_count"])
		{
			$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$UserFull[$ui]["UID"]."') order by Number, Name";
			$UserTree = FetchDb2($str);
			$i = 0;
			while($i < $UserTree[0]["_count"])
			{
				$Trees[$k]["Tree"] = $UserTree[$i]["Tree"];
				$Trees[$k]["Name"] = $UserTree[$i]["Name"];
				$Trees[$k]["Node"] = $UserTree[$i]["Node"];
				$Trees[$k]["N"] = $UserTree[$i]["Number"];
				$Trees[$k]["UID"] = $UserTree[$i]["User"];
				$k++;
				$i++;
			}
			$ui++;
		}
		$Trees[0]["_count"] = $k;
	}

	if($Trees[0]["_count"] > 0)
	{
		for($k = 0; $k < $Trees[0]["_count"]; $k++)
		{
			$str = "select count(*) from Mtbf_Tree where ((Tree='".-$Trees[$k]["Tree"]."' OR Tree='".$Trees[$k]["Tree"]."') AND User ='".$Trees[$k]["UID"]."')";
			$Row = FetchDb($str);

			if($Row["count(*)"] <= 0)
			{
				;
			}
			else
			{
				$TREETEMP = Tree(($Trees[$k]["Tree"]),1);
				print $variablename."[\"".$Trees[$k]["Tree"]."\"] = [\n";
				$cr = 0 ;
				
				if(isset($Trees[$k]["Number"]) && $Trees[$k]["Number"] != "" && $Trees[$k]["Number"] != 0)$treenumber = " ( ".$Trees[$k]["Number"]." )";
				else $treenumber = "";
				
				$lenght = strlen($Trees[$k]["Name"]);
				if($lenght < 20)$temp = $Trees[$k]["Name"];
				else $temp = utf8_substr($Trees[$k]["Name"], 0, 20)."...";

				print "{value:\"".$Trees[$k]["Node"]."\", text:\"".$temp.$treenumber."\"}";
				$n = 0;
				while($TREETEMP[$n]["Node"] != 0)
				{ 
					if($cr == 0)
					{
						$cr = 1; print ",\n";
					}
					else
					{
						print ",\n";
					}
					
					if($TREETEMP[$n]["Number"] != "" && $TREETEMP[$n]["Number"] != 0)$nodenumber = "( ".$TREETEMP[$n]["Number"]." ) ";
					else $nodenumber = "";

					$lenght = strlen($TREETEMP[$n]["Name"]);
					if($lenght < 20)$temp = $TREETEMP[$n]["Name"];
					else $temp = utf8_substr($TREETEMP[$n]["Name"], 0, 20)."...";

					$rpt = str_repeat("—", $TREETEMP[$n]["High"]);
					print "{value:\"".$TREETEMP[$n]["Node"]."\", text:\"|".$rpt.$nodenumber.$temp."\"}";
					$n++;
				}
				print "];\n";
			}
		}
	}
} 

function SelectCOATreeBoxScript($STBName, $FunctionName)
{
  	global $_SESSION, $_LANG;
  	ConnectDb();
	$str = "select count(*) from Transport_COA where (Tree < 0 AND User ='".$_SESSION["ORGID"]."')";
	$Row = FetchDb($str);
	if($Row["count(*)"] <= 0)
	{
		echo "Hiç tanımlı hesap planınız yok. Öncelikle tanımlar bölümünden hesap planı tanımlayın.";
	}
	else
	{
		$str = "select * from Transport_COA where (Tree < 0 AND User ='".$_SESSION["ORGID"]."') order by Node";
		$Result = QueryDb($str);
		print "\n\t<Select name='".$STBName."'  onchange='".$FunctionName."(this)'>";
		$jk = 0;
		while($Row2 = $Result->fetch_object())
		{
			if($jk == 0)
			{
				print "\n\t\t<option value='0'>Hesap planı seç...</option>";
				$jk = 1;
			}

			if(strlen($Row2->Name) < 20)$temp = $Row2->Name;
			else $temp = utf8_substr($Row2->Name, 0, 20)."...";
					
			print "\n\t\t<option value='".$Row2->Tree."'>".$temp."</option>";
		}
		print "\n</select>\n";
	}
}

function SelectCOATreeNodeBoxScript($VariableName)
  {
  	global $_SESSION;
  	ConnectDb();
	$str = "select count(*) from Transport_COA where ((Tree < 0) AND User ='".$_SESSION["ORGID"]."')";
	$Row = FetchDb($str);
	
	if($VariableName == "")$VariableName = "regiondb";
	
	if($Row["count(*)"] >0)
	{
		$str = "select * from Transport_COA where ((Tree < 0) AND User ='".$_SESSION["ORGID"]."') order by Tree";
		$Result1 = QueryDb($str);
		$Trees[0]["count"] = 0;
		$Tress[0]["Tree"] = "0";
		$Tress[0]["Name"] = "0";
		$j = 0;
		while($Row = $Result1->fetch_object())
		{
			$Trees[$j]["Tree"] = $Row->Tree;
			$Trees[$j]["Name"] = $Row->Name;
			$Trees[$j]["Node"] = $Row->Node;
			$j++;
		}	
		$Trees[0]["count"] = $j;
		
		for($k = 0; $k < $j; $k++)
		{
			$str = "select count(*) from Transport_COA where ((Tree='".-$Trees[$k]["Tree"]."' OR Tree='".$Trees[$k]["Tree"]."') AND User ='".$_SESSION["ORGID"]."')";
			$Row = FetchDb($str);
			if($Row["count(*)"] <= 0)
			{
				return $_LANG['Notice']['51'];
			}
			else
			{
				$str = "select * from Transport_COA where ((Tree='".-$Trees[$k]["Tree"]."' OR Tree='".$Trees[$k]["Tree"]."') AND User ='".$_SESSION["ORGID"]."') order by Node";
				$TREETEMP = COATree(($Trees[$k]["Tree"]));
				print $VariableName."[\"".$Trees[$k]["Tree"]."\"] = [\n";
				$cr = 0 ;
				
				if(strlen($Trees[$k]["Name"]) < 20)$temp = $Trees[$k]["Name"];
				else $temp = utf8_substr($Trees[$k]["Name"], 0, 20)."...";
				
				print "{value:\"".$Trees[$k]["Node"]."\", text:\"".$temp."\"}";
				$n = 0;
				while($TREETEMP[$n]["Node"] != 0)
				{
					if($cr == 0)
					{
						$cr = 1; print ",\n";
					}
					else
					{
						print ",\n";
					}
					$rpt = str_repeat("—", $TREETEMP[$n]["High"]);
					if($TREETEMP[$n]["Number"] != "")$number = $TREETEMP[$n]["Number"]." ";
					else $number = "";
					if($TREETEMP[$n]["Type"] != "")$type = " ( ".$TREETEMP[$n]["Type"]." )";
					else $type = "";
					
					if(strlen($TREETEMP[$n]["Name"]) < 20)$temp = $TREETEMP[$n]["Name"];
					else $temp = utf8_substr($TREETEMP[$n]["Name"], 0, 20)."...";
					
					print "{value:\"".$TREETEMP[$n]["Node"]."\", text:\"|".$rpt.$number.$temp.$type."\"}";
					$n++;
				}
				print "];\n";
			}
		}
	}
	//echo ' burası ';exit();
}

function SystemTreeView($STBName)
{
  	global $_SESSION, $_LANG, $template, $URLPE;
  	ConnectDb();
	
  	$str = "select ORGID, OrgLastTime from Mtbf_User where (UID ='".$_SESSION["USRID"]."')";
  	$LastResult1 = FetchDb($str);

  	if($LastResult1["ORGID"])
  	{ 
  		$str = "select ORGID, OrgLastTime from Mtbf_User where (UID ='".$LastResult1["ORGID"]."')";
  		$LastResult2 = FetchDb($str);
  		
  		if($LastResult2["ORGID"])
  		{ 
  			$lastdate = ConvertMysqlTodmY($LastResult2["OrgLastTime"]);
  			$lastdatecount = GetDayCount($lastdate["Y"], $lastdate["m"], $lastdate["d"]);
  			$nowdatecount = GetDayCount(date("Y"), date("m"), date("d"));
  			$farkdate = $lastdatecount - $nowdatecount;
  			if($farkdate > 5)
  			{
  				$uyari = 0;
  			}
  			else if($farkdate <= 5 AND $farkdate >= 0)
  			{
  				$uyari = 1;
  			}
  			else $uyari = 2;
  		}
  		else $uyari = 0;
  	}
  	else $uyari = 0;

  	if($uyari == 2)
  	{
  		print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2["OrgLastTime"],".")." tarihinde kapanmıştır.</h1>";
  	}
  	else
  	{
  	  	if($uyari == 1)
  		{
  			print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2["OrgLastTime"],".")." tarihinde kapanacaktır.</h1>";
  		}
	  	$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."')";
		$Row = FetchDb($str);
	
		echo '
				<table width="100%"><tr><td>
				<fieldset>
	              <legend><strong><img src="'.$template.'tree_component_white.gif" width="16" height="16" border="0" title="Organizasyon Şemaları" alt="Organizasyon Şemaları" align="absmiddle"> Organizasyon Şemaları</strong></legend>';
	
		if($Row["count(*)"] <= 0)
		{
			echo $_LANG['Notice']['49'];
		}
		else
		{
			$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$_SESSION["USRID"]."') order by Number, Name";
			$Result = QueryDb($str);
			print "<table width='100%'>";
			print "<tr>";
				print "<th class='tdtree2'>".$_LANG['SystemName']."</th>";
				print "<th class='tdtree2'>".$_LANG['TreeStructure']."</th>";
				print "<th class='tdtree2'>".$_LANG['TreeComponents']."</th>";
				print "<th class='tdtree2'>Excel</th>";
				print "<th class='tdtree2'>Beklenen / Gerçekleşen</th>";
				//print "<th class='td2'>".$_LANG['ShareProduct']."</th>";
			print "</tr>";
			while($Row = $Result->fetch_object())
			{
				if($Row->Number != "" && $Row->Number != 0)$treenumber = " ( ".$Row->Number." ) ";
				else $treenumber = "";
				print "<tr align='Center'>";
				print "<td class='tdtree1' align='left'>".$Row->Name.$treenumber."</td>";
				print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$_SESSION["USRID"]."&STRUCTURE=OK&TREENUMBER=".$Row->Node."#A".$Row->Node."'><img src='".$template."tree_view.gif' width='16' height='16' border='0' title='".$Row->Name." ".$_LANG['TreeStructure']."' alt='".$Row->Name." ".$_LANG['TreeStructure']."' ></a></td>";
				print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&USERID=".$_SESSION["USRID"]."&COMPONENT=ALL&TREENUMBER=".$Row->Node."&NODENUMBER=".$Row->Node."#A".$Row->Node."'><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$Row->Name." ".$_LANG['TreeComponents']."' alt='".$Row->Name." ".$_LANG['TreeComponents']."' ></a></td>";
				print "<td><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&USERID=".$_SESSION["USRID"]."&COMPONENT=ALL&TREENUMBER=".$Row->Node."&NODENUMBER=".$Row->Node."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$Row->Name." >> ".$_LANG['TreeComponents']."' alt='".$Row->Name." >> ".$_LANG['TreeComponents']."' ></a></td>";
				if($Row->MTBF == "" || $Row->MTBF == "0.00 / 0.00")print "<td>0</td>";
				else print "<td>".$Row->MTBF."</td>";
				//print "<td><img src='img/comments_add.gif' width='16' height='16' border='0' title='".$_LANG['Notice']['50']."' alt='".$_LANG['Notice']['50']."' ></td>";
				print "</tr>";
			}
			print "</table>";
		}
	
		echo '
	              </fieldset>
				</td></tr></table>';
  	}
}
  
function SystemTreeViewAll($UserID)
{
  	global $_SESSION, $_LANG, $URLPE, $template, $HOSTNAME, $LINK;
  	ConnectDb();

  	$str = "select ORGID, OrgLastTime from Mtbf_User where (UID ='".$_SESSION["USRID"]."')";
  	$LastResult1 = FetchDbl2($str);

  	if($LastResult1->ORGID)
  	{ 
  		$str = "select ORGID, OrgLastTime from Mtbf_User where (UID ='".$LastResult1->ORGID."')";
  		$LastResult2 = FetchDb($str);
  		
  		if(isset($LastResult2['ORGID']))
  		{ 
  			$lastdate = ConvertMysqlTodmY($LastResult2['OrgLastTime']);
  			$lastdatecount = GetDayCount($lastdate["Y"], $lastdate["m"], $lastdate["d"]);
  			$nowdatecount = GetDayCount(date("Y"), date("m"), date("d"));
  			$farkdate = $lastdatecount - $nowdatecount;
  			if($farkdate > 5)
  			{
  				$uyari = 0;
  			}
  			else if($farkdate <= 5 AND $farkdate >= 0)
  			{
  				$uyari = 1;
  			}
  			else $uyari = 2;
  		}
  		else $uyari = 0;
  	}
  	else $uyari = 0;

  	if($uyari == 2)
  	{
  		print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2['OrgLastTime'],".")." tarihinde kapanmıştır.</h1>";
  	}
  	else
  	{
  		if($uyari == 1)
  		{
  			print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2['OrgLastTime'],".")." tarihinde kapanacaktır.</h1>";
  		}
		if($UserID == "")
		{
			if($_SESSION["ORGID"] == $_SESSION["USRID"])
			{
				$str = "select * from Mtbf_User where (ORGID ='".$_SESSION["ORGID"]."')";
			}
			else
			{
				$str = "select * from Mtbf_User where (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."')";
			}
			$Row2 = FetchDb2($str);
		}
		else
		{
			$str = "select * from Mtbf_User where (UID ='".$UserID."' AND ORGID ='".$_SESSION["ORGID"]."')";
			$Row2 = FetchDb2($str);	
		}	
		
		$count =  $Row2[0]["_count"];
		$i = 0;
		while($count > 0)
		{
			$str = "select count(*) from Mtbf_Tree where (Tree < 0 AND User ='".$Row2[$i]["UID"]."')";
			$Row = FetchDbl($str);
		
			$userstr = '('.$Row2[$i]["UNAME"].' '.$Row2[$i]["USIRNAME"].', '.$Row2[$i]["UIN"].')';
			echo '
					<table  width="100%"><tr><td>
					<fieldset>
					  <legend><strong><img src="'.$template.'tree_component_white.gif" width="16" height="16" border="0" title="Organizasyon Şemaları '.$userstr.'" alt="Organizasyon Şemaları '.$userstr.'" align="absmiddle"> Organizasyon Şemaları '.$userstr.'</strong></legend>';
		
			if($Row['count(*)'] <= 0 || $Row['count(*)'] == '' )
			{
				echo $_LANG['Notice']['49'];
			}
			else
			{
				$str = "select * from Mtbf_Tree where (Tree < 0 AND User ='".$Row2[$i]["UID"]."') order by Number, Name";
				$Result = QueryDb($str);
				print "<table width='100%'>";
				print "<tr>";
					print "<th class='tdtree2'>".$_LANG['SystemName']."</th>";
					print "<th class='tdtree2'>".$_LANG['TreeStructure']."</th>";
					print "<th class='tdtree2'>".$_LANG['TreeComponents']."</th>";
					print "<th class='tdtree2'>Excel</th>";
					print "<th class='tdtree2'>Beklenen / Gerçekleşen</th>";
				print "</tr>";
				while($Row = $Result->fetch_object())
				{
					if($Row->Number != "" && $Row->Number != 0)$treenumber = " ( ".$Row->Number." ) ";
					else $treenumber = "";
					print "<tr align='Center'>";
					print "<td class='tdtree1' align='left'>".$Row->Name.$treenumber."</td>";
					print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;USERID=".$Row2[$i]["UID"]."&amp;STRUCTURE=OK&amp;TREENUMBER=".$Row->Node."#A".$Row->Node."'><img src='".$template."tree_view.gif' width='16' height='16' border='0' title='".$Row->Name." >> ".$_LANG['TreeStructure']."' alt='".$Row->Name." >> ".$_LANG['TreeStructure']."' ></a></td>";
					print "<td><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;USERID=".$Row2[$i]["UID"]."&amp;COMPONENT=ALL&amp;TREENUMBER=".$Row->Node."&amp;NODENUMBER=".$Row->Node."#A".$Row->Node."'><img src='".$template."tree_component.gif' width='16' height='16' border='0' title='".$Row->Name." >> ".$_LANG['TreeComponents']."' alt='".$Row->Name." >> ".$_LANG['TreeComponents']."' ></a></td>";
					print "<td><a target='_blank' href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "excel", $URLPE["PageId"])."&amp;USERID=".$Row2[$i]["UID"]."&amp;COMPONENT=ALL&amp;TREENUMBER=".$Row->Node."&amp;NODENUMBER=".$Row->Node."'><img src='".$template."page_white_excel.gif' width='16' height='16' border='0' title='".$Row->Name." >> ".$_LANG['TreeComponents']."' alt='".$Row->Name." >> ".$_LANG['TreeComponents']."' ></a></td>";
					if($Row->MTBF == "" || $Row->MTBF == "0.00 / 0.00")print "<td>0</td>";
					else print "<td>".$Row->MTBF."</td>";
					print "</tr>";
				}
				print "</table>";
			}
		
			echo '
					  </fieldset>
					</td></tr></table>';
					
			$count--;
			$i++;
		}
  	}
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
		$str = "insert into Mtbf_User (UIN, UIP, UIL, UIS, UIA, UILA, UIIP, UNAME, USIRNAME) values ('$mail', password('$password'), 'Guest', '$security', '0', '$date', '$ip', '$uname', '$usirname')";
		$Row2 = QueryDb($str);

		$message =
'
Sayın '.$uname.' '.$usirname.',

Taşımacılık Sistemine kayıt olduğunuz için teşekkür ederiz.
Size gönderilmiş olan bu e-posta \'Yeni Hesap Bilgilerinizi\' içermektedir, herhangi bir uygulamaya dahil olduğunuzu göstermez.

Sisteme giriş için kayıt detaylarınız:
Kullanıcı Adı: '.$mail.'
Şifre: '.$password.'

Hesabınızı aktive etmek için aşağıdaki doğrulama linkini tıklayın:

1. Aşama:
http://transport.polimore.com/?Register=OK&Registered='.$security.'

2. Aşama.

Taşımacılık kullanıcı hesabınız aktif edilmiş olacak.


Saygılarımızla,

Polimore Team
';

mail($mail, "Yeni Hesap Bilgileri", $message,
"MIME-Version: 1.0\r\n"
."Content-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Priority: 1\r\nX-MSMail-Priority: High\r\n"
."From: info@transport.polimore.com\r\n"
."Bcc: info@transport.polimore.com\r\n"
."Reply-To: info@transport.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion()
."\r\nX-originating-IP: ".$_SERVER["REMOTE_ADDR"]."\r\n");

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
	$str = "select * from Mtbf_User where (UIS='$key' AND UIA='0')";
	$Row = FetchDb($str);
	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$udate = date("Y.m.d");
	if($Row["UIA"] == "")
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
		$str = "update Mtbf_User set UIA=1, udate='$udate' where (UIS='$key' AND UIA='0')";
		$Row2 = QueryDb($str);
	}

	if($check == 0)
	{
		echo $okicon.$_LANG["Dear"]." ".$uname.",<br/>".$_LANG['Notice']['17']."<a href='http://transport.polimore.com'><br/><br/><br/>".$_LANG["Login"]."</a>";
	}
	else if($check == 1)
	{
		echo $warningicon.$_LANG['Notice']['18'];
	}
	else
	{
		echo $warningicon.$_LANG['Notice']['19'];
	}
}

function ResetAccountPassword($mail)
{
	global $_LANG, $template;
	ConnectDb();
	$str = "select * from Mtbf_User where (UIN='$mail')";
	$Row = FetchDb($str);
	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16"  alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = '<br/><br/><br/><a href="?Passport=OK&LANGUAGE='.$_LANG["Lang"].'">'.$_LANG['ForgotPassword'].'</a>';
	$udate = date("Y.m.d");
	if($Row["UIN"] == "")
	{
		$check = 0;
	}
	else if($Row["UIN"] == $mail)
	{
		$check = 1;
	}

	if($check == 1)
	{
		$key = rand(10000000,99999999);
		$str = "update Mtbf_User set UIP=password('$key') where (UIN='$mail')";
		$Row2 = QueryDb($str);
		echo $okicon.$_LANG['Notice']['20'];

		$subject = "�&#158;ifremi Unuttum";
		$SERVER_NAME = "polimore.com";
		$message =
'
Sayın '.$Row["UNAME"].' '.$Row["USIRNAME"].',

Taşımacılık Sistemine kayıt olduğunuz için teşekkür ederiz.
Size gönderilmiş olan bu e-posta \'Hesap Bilgilerinizi\' içermektedir, herhangi bir uygulamaya dahil olduğunuzu göstermez.

Yeni şifre detaylarınız:
Kullanıcı Adı: '.$Row["UIN"].'
Şifre: '.$key.'


Saygılarımızla,

Polimore Team
';

mail($mail, "Hesap Bilgileri", $message,
"MIME-Version: 1.0\r\n"
."Content-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Priority: 1\r\nX-MSMail-Priority: High\r\n"
."From: info@transport.polimore.com\r\n"
."Bcc: info@transport.polimore.com\r\n"
."Reply-To: info@transport.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion()
."\r\nX-originating-IP: ".$_SERVER["REMOTE_ADDR"]."\r\n");

	}
	else if($check == 0)
	{
		echo $warningicon.$_LANG['Notice']['21'].$returnlink;
	}
}

function SendToFriend($mailu, $mail,$url)
{
	global $_LANG;
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16"  alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = '<br/><br/><br/><a href="?Share=OK&LANGUAGE='.$_LANG["Lang"].'">'.$_LANG["Return"].'</a>';

	echo $okicon.$_LANG['Notice']['27'].$returnlink;

	$subject = "Davetiye";
	$SERVER_NAME = "polimore.com";
	$message =
'
Sayın '.$mail.',

Arkadaşınız sizi Taşımacılık Sistemine davet ediyor.

Taşımacılık Sistemi:
TRANSPORT Türkçe anlamıyla taşımacılık anlamına gelmektedir. Günümüz koşullarında, mevcut internet olanaklarından yararlanarak hem ulaşım hizmeti almak isteyenleri hemde ulaşım hizmeti verenleri aynı ortamda buluşturuyoruz. Bu sayede uzun dönemli veya kısa dönemli taşımacılıkta hızlı ve etkin hizmet ortamı yaratmış olacağız. Boşa geçen araştırma zamanınızı burada değerledirerek taşımacılık hizmet alımlarınıza teklif alabilecek veya verilen tekliflere cevap verebileceksiniz.

Taşımacılık Sistemi iki ana bölümden oluşmaktadır. Birincisi: Ulaşım hizmeti almak isteyenler kişisel olarak organizasyonlarını belirleyip teklif alabilirler. İkincisi: Toplu taşımacılık hizmeti veren kuruluşlar burada bulunan teklifleri değerlendirip cevaplayabilir yada servis verdiği organizasyonları buradan takip ve kontrol edebilir. 

http://transport.polimore.com


Saygılarımızla,

Polimore Team
';

mail($mail, "Davetiye", $message,
"MIME-Version: 1.0\r\n"
."Content-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Priority: 1\r\nX-MSMail-Priority: High\r\n"
."From: ".$mailu."\r\n"
."Bcc: info@transport.polimore.com\r\n"
."Reply-To: info@transport.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion()
."\r\nX-originating-IP: ".$_SERVER["REMOTE_ADDR"]."\r\n");

}

function ChangeInformation($mail, $password, $passwordconfirm, $uname, $usirname, $ucompany, $ucompanysite)
{
	global $_LANG, $_SESSION, $template;
	ConnectDb();
	//$str = "select UIN from Mtbf_User where (UIN='$mail')";
	//$Row = FetchDb($str);
	//$check = -1;
	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = "<br><a href='change.info.php?LANGUAGE=".$_LANG["Lang"]."&CHANGEINFO=OK'><br/><br/>".$_LANG["Return"]."</a>";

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
		$str = "update Mtbf_User set UNAME='$uname', USIRNAME='$usirname', UCOMPANY='$ucompany', UCOMPANYSITE='$ucompanysite', UIP=password('$password'), UIIP='$ip' where (UIN='$mail')";
		$Row2 = QueryDb($str);
		$_SESSION["UNAME"] = $uname;
		$_SESSION["USIRNAME"] = $usirname;
	}
	else if($check == 4)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Mtbf_User set UNAME='$uname', USIRNAME='$usirname', UCOMPANY='$ucompany', UCOMPANYSITE='$ucompanysite', UIIP='$ip' where (UIN='$mail')";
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

function ChangeInformation2($mail, $password, $passwordconfirm, $uname, $usirname, $ucompany, $ucompanysite, $companyaddress, $companytelephone, $companyfaxs, $companybankname, $companybankno, $companytaxsplace, $companytaxsno, $companybillserial, $companybillno)
{
	global $_LANG, $_SESSION, $template, $URLPE;
	ConnectDb();
	//$str = "select UIN from Mtbf_User where (UIN='$mail')";
	//$Row = FetchDb($str);
	//$check = -1;

	$warningicon = '<img src="'.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" align="absmiddle" /><br/>';
	$okicon = '<img src="'.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" align="absmiddle" /><br/>';
	$returnlink = "<br><a href='index.php?&".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&CHANGEINFO=OK'><br/><br/>".$_LANG["Return"]."</a>";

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
		
		
		//if($_SESSION["ORGID"] == 0) $company = "UCOMPANY='".$ucompany."',";
		if($_SESSION["ORGID"] == 0 || $_SESSION["ORGID"] == $_SESSION["USRID"]) $company = "UCOMPANY='".$ucompany."',";
		else $company = "";
		// $company = "UCOMPANY='".$ucompany."',";
		
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Mtbf_User set UNAME='$uname', USIRNAME='$usirname', ".$company." UCOMPANYSITE='$ucompanysite', UIP=password('$password'), UIIP='$ip',
		CompanyAddress='$companyaddress', CompanyTelephone='$companytelephone', CompanyFaxs='$companyfaxs', CompanyBankName='$companybankname', CompanyBankNo='$companybankno',
		CompanyTaxsPlace='$companytaxsplace', CompanyTaxsNo='$companytaxsno', CompanyBillSerial='$companybillserial', CompanyBillNo='$companybillno'
		where (UIN='$mail')";
		$Row2 = QueryDb($str);
		$_SESSION["UNAME"] = $uname;
		$_SESSION["USIRNAME"] = $usirname;
	}
	else if($check == 4)
	{
		if($_SESSION["ORGID"] == 0 || $_SESSION["ORGID"] == $_SESSION["USRID"]) $company = "UCOMPANY='".$ucompany."',";
		else  $company = "";
		
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Mtbf_User set UNAME='$uname', USIRNAME='$usirname', ".$company." UCOMPANYSITE='$ucompanysite', UIIP='$ip',
		CompanyAddress='$companyaddress', CompanyTelephone='$companytelephone', CompanyFaxs='$companyfaxs', CompanyBankName='$companybankname', CompanyBankNo='$companybankno',
		CompanyTaxsPlace='$companytaxsplace', CompanyTaxsNo='$companytaxsno', CompanyBillSerial='$companybillserial', CompanyBillNo='$companybillno'
		where (UIN='$mail')";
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
	global $_LANG, $_GET, $URLPE, $template, $WEB, $language, $template;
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
			$Link[$j]["Link"] = "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&Filename=".$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."' class='table_a_ttext1lb' title='".$Path.$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."'><img src='".$template."questionmark.16x16.gif' border='0' align='absmiddle' /></a> ";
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
		echo '<legend><a href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&String='.$HelpString.'&Extension='.$Extension.'" class="table_a_ttext1lb"><img src="'.$template.'questionmark.16x16.2.gif" border="0" align="absmiddle" /> '.$_LANG["HelpBubbles"].'</a></legend>';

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
	/*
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
			$A .= "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&Filename=".$anew."' title='".$Title."' class='table_a_ttext1lb'><img src='".$template."questionmark.16x16.gif' border='0' align='absmiddle' /> ".$Title."</a><br/>";
			$j++;
		}

		$A .= '</fieldset></td></tr></table>';
	}
	return $A;
	*/
	global $_LANG, $_GET, $template, $HOSTNAME, $URLPE;

	$Path = "help/";
	$Lang = $_LANG["Lang"] ?? 'tr'; // Tanımsızsa varsayılan değer ata
	$FileName = $Path.$HelpString.".1.".$Lang.".".$Extension;

	$i = 1;
	while (file_exists($FileName))
	{
		$i++;
		$FileName = $Path.$HelpString.".".$i.".".$Lang.".".$Extension;
	}
	$i = $i - 1;

	$A = '';
	if($i > 0)
	{
		$HelpBubblesText = $_LANG["HelpBubbles"] ?? 'Yardım';
		$A .= '<table width="100%"><tr><td><fieldset>';
		$A .= '<legend><img src="'.$HOSTNAME.$template.'questionmark.16x16.2.gif" style="border: 0px;" alt="Question Marks" /> <b>'.$HelpBubblesText.'</b></legend>';

		$j = 1;
		while ($j <= $i)
		{
			$currentFile = $Path.$HelpString.".".$j.".".$Lang.".".$Extension;
			$anew = $HelpString.".".$j.".".$Lang.".".$Extension;
			$Title = ''; 
			$Message = '';

			ob_start();
			include($currentFile);
			ob_end_clean();

			$A .= "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;Filename=".$anew."' title='".htmlspecialchars($Title, ENT_QUOTES)."' class='table_a_ttext1lb'><img src='".$HOSTNAME.$template."questionmark.16x16.gif' style='border: 0px;' alt='Question Mark' /> ".$Title."</a><br />";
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

	if(!isset($Title))$Title = '';
	if(!isset($Message))$Message ='';

	$A["Text"] = "";
	$A["Title"] = "";
	if(file_exists($Filename2) && !$SubCheck)
	{
		require($Filename2);
		$A["Text"] =
		'
			<table width="100%">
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
				<table width="100%">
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

function ConvertHtmlToMysqlDate($CurrentDate)
{
	$lenght = strlen($CurrentDate.'');
	$i = 0;
	$j=0;
	$TempDt[0] = "";
	$TempDt[1] = "";
	$TempDt[2] = "";
	while($i < $lenght)
	{
		if($CurrentDate[$i] != "/" && $CurrentDate[$i] != "." && $CurrentDate[$i] != "-")
		{
			$TempDt[$j] .= $CurrentDate[$i];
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
		if($CurrentDate[$i] != "/" && $CurrentDate[$i] != "." && $CurrentDate[$i] != "-")
		{
			$TempDt[$j] .= $CurrentDate[$i];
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
		if($CurrentDate[$i] != "/" && $CurrentDate[$i] != "." && $CurrentDate[$i] != "-")
		{
			$TempDt[$j] .= $CurrentDate[$i];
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

function ConvertIntToTime($Time)
{
	if($Time < 10) return "0".$Time;
	else return $Time;
}

function PassengerSafeBox($PassengerID)
{
	ConnectDb();
	$str = "select sum(PAmount) from Transport_Payment where ((PCheck=1 OR PCancel=1) AND PassengerID=$PassengerID)";
	$Row = FetchDb($str);

	return $Row["sum(PAmount)"];

}

function CheckOrganizationInTree($Node, $PassengerID)
{
	ConnectDb();
	if($Node)
	{
		$str = "select * from Transport_Organization where (Node = $Node)";
		$Row = FetchDb($str);
		if($Row[0]["OrganizationName"] != "")return $Row[0]["OrganizationName"];
		else return 0;
	}
	else if($PassengerID)
	{
		$str = "select * from Transport_Passenger where (ID = $PassengerID)";
		$Row1 = FetchDb($str);
		$str = "select * from Transport_Organization where (Node = '".$Row1["Node"]."')";
		$Row = FetchDb($str);
		//print_r($Row);
		if($Row["OrganizationName"] != "")return $Row["OrganizationName"];
		else return 0;
	}
}

function RecordIDGeneratorDe($SET, $ID)
{
	global $LINK;
	ConnectDb();
	$YMD = "";
	if(isset($ID) && $ID >0)
{
	if($SET == 'A')
	{
		$str = "select * from Transport_Organization where (ID=".$ID.")";
		$Row = FetchDb($str);
		$YMD = $Row["Date"]."A"; 
	}
	else if($SET == 'B')
	{
		$str = "select * from Transport_Vehicle where (ID=".$ID.")";
		$Row = FetchDb($str);
		$YMD = $Row["Date"]."B"; 
	}
	else if($SET == 'C')
	{
		$str = "select * from Transport_Passenger where (ID=".$ID.")";
		$Row = FetchDb($str);
		$YMD = $Row["Date"]."C"; 
	}
	else if($SET == 'T')
	{
		$str = "select * from Transport_Payment where (ID=".$ID.")";
		$Row = FetchDb($str);
		$YMD = $Row["PRDate"]."T"; 
	}
}	
else $ID = 0;
	
	$newid = str_replace("-", "", $YMD);
	$strlen = strlen($ID);
	$newid .= str_repeat("0",(10-$strlen)).$ID; 
	return $newid;
}

$CDAY[0]["Number"] = 0;
$CDAY[0]["Name"] = "Cumartesi";
$CDAY[0]["ShortName"] = "";
$CDAY[0]["Special"] = 0;
$CDAY[1]["Number"] = 1;
$CDAY[1]["Name"] = "Pazar";
$CDAY[1]["ShortName"] = "Pt";
$CDAY[1]["Special"] = 0;
$CDAY[2]["Number"] = 2;
$CDAY[2]["Name"] = "Pazartesi";
$CDAY[2]["ShortName"] = "Sa";
$CDAY[2]["Special"] = 0;
$CDAY[3]["Number"] = 3;
$CDAY[3]["Name"] = "Salı";
$CDAY[3]["ShortName"] = "Ça";
$CDAY[3]["Special"] = 0;
$CDAY[4]["Number"] = 4;
$CDAY[4]["Name"] = "Çarşamba";
$CDAY[4]["ShortName"] = "Pe";
$CDAY[4]["Special"] = 0;
$CDAY[5]["Number"] = 5;
$CDAY[5]["Name"] = "Perşembe";
$CDAY[5]["ShortName"] = "Cu";
$CDAY[5]["Special"] = 0;
$CDAY[6]["Number"] = 6;
$CDAY[6]["Name"] = "Cuma";
$CDAY[6]["ShortName"] = "Ct";
$CDAY[6]["Special"] = 1;
$CDAY[7]["Number"] = 0;
$CDAY[7]["Name"] = "";
$CDAY[7]["ShortName"] = "";
$CDAY[7]["Special"] = 0;

$CMOUNT[0][0] = 0;
$CMOUNT[0][1] = 31;
$CMOUNT[0][2] = 29;
$CMOUNT[0][3] = 31;
$CMOUNT[0][4] = 30;
$CMOUNT[0][5] = 31;
$CMOUNT[0][6] = 30;
$CMOUNT[0][7] = 31;
$CMOUNT[0][8] = 31;
$CMOUNT[0][9] = 30;
$CMOUNT[0][10] = 31;
$CMOUNT[0][11] = 30;
$CMOUNT[0][12] = 31;
$CMOUNT[0][13] = 0;
$CMOUNT[1][0] = 0;
$CMOUNT[1][1] = 31;
$CMOUNT[1][2] = 28;
$CMOUNT[1][3] = 31;
$CMOUNT[1][4] = 30;
$CMOUNT[1][5] = 31;
$CMOUNT[1][6] = 30;
$CMOUNT[1][7] = 31;
$CMOUNT[1][8] = 31;
$CMOUNT[1][9] = 30;
$CMOUNT[1][10] = 31;
$CMOUNT[1][11] = 30;
$CMOUNT[1][12] = 31;
$CMOUNT[1][13] = 0;
$CMOUNT[2][0] = 0;
$CMOUNT[2][1] = 31;
$CMOUNT[2][2] = 28;
$CMOUNT[2][3] = 31;
$CMOUNT[2][4] = 30;
$CMOUNT[2][5] = 31;
$CMOUNT[2][6] = 30;
$CMOUNT[2][7] = 31;
$CMOUNT[2][8] = 31;
$CMOUNT[2][9] = 30;
$CMOUNT[2][10] = 31;
$CMOUNT[2][11] = 30;
$CMOUNT[2][12] = 31;
$CMOUNT[2][13] = 0;
$CMOUNT[3][0] = 0;
$CMOUNT[3][1] = 31;
$CMOUNT[3][2] = 28;
$CMOUNT[3][3] = 31;
$CMOUNT[3][4] = 30;
$CMOUNT[3][5] = 31;
$CMOUNT[3][6] = 30;
$CMOUNT[3][7] = 31;
$CMOUNT[3][8] = 31;
$CMOUNT[3][9] = 30;
$CMOUNT[3][10] = 31;
$CMOUNT[3][11] = 30;
$CMOUNT[3][12] = 31;
$CMOUNT[3][13] = 0;

$CYEAR[0] = 366;
$CYEAR[1] = 365;
$CYEAR[2] = 365;
$CYEAR[3] = 365;

function GetDayCount($year, $mount, $day)
{
	global $CYEAR, $CMOUNT;
	$yc = 1;
	if($year > 1)
	{
		$startday = ($year-1) * $CYEAR[1];
		$startdatcarry = (int)(($year-1) / 4);
		$startday += (int)$startdatcarry;
		$yc = $year % 4;
	}
	else $startday = 0;
	
	if($mount > 1)
	{
		$daycarry = 0;
		$i=1;
		while($i < $mount)
		{
			$daycarry += $CMOUNT[$yc][$i];
			$i++;
		}
	}
	else
	{
		$daycarry = 0;
	}
	
	$startday += ($daycarry + $day);
	if($startday < 0)$startday = (-1) * $startday;
	return $startday;
}

function GetBetweenDayCount($sday, $eday)
{
	$startday = GetDayCount($sday["Y"], $sday["m"], $sday["d"]);
	$startday2 = GetDayCount($eday["Y"], $eday["m"], $eday["d"]);

	$iwd = ($startday) % 7;
	$iwd2 = ($startday2) % 7;
	$id = 1;
	$d = 1;

	$countday = $startday2-$startday+1;
	$caryybegin = 0;
	$caryyiwd = $iwd;

	$week1 = (int)($countday/7);
	$week = 7 * $week1;
	$carryweek = $countday - $week;
	$weeklist[0] = 0;
	$weeklist[1] = 0;
	$weeklist[2] = 0;
	$weeklist[3] = 0;
	$weeklist[4] = 0;
	$weeklist[5] = 0;
	$weeklist[6] = 0;
	$weeklist[7] = 0;

	if($week1 > 0)
	{
		$weeklist[0] = $week1;
		$weeklist[1] = $week1;
		$weeklist[2] = $week1;
		$weeklist[3] = $week1;
		$weeklist[4] = $week1;
		$weeklist[5] = $week1;
		$weeklist[6] = $week1;
		$weeklist[7] = $week1*7;
	}

	$i = 1;
	$j=$iwd;
	while($i <= $carryweek)
	{
		$weeklist[$j]++;
		$weeklist[7]++;
		$i++;
		if($j == 6)$j=0;
		else $j++;
	}

	return $weeklist;
}

function ConvertISO88599ToUTF8($string)
{
	$patterns[0] = 'Ş';    
	$patterns[1] = 'ş';
	$patterns[2] = 'İ';
	$patterns[3] = 'ı';
	$patterns[4] = 'Ğ';
	$patterns[5] = 'ğ';
	$patterns[6] = 'Ü';
	$patterns[7] = 'ü';
	$patterns[8] = 'Ö';
	$patterns[9] = 'ö';
	$patterns[10] = 'Ç';
	$patterns[11] = 'ç';

	$replacements[0] = '/'.chr(222).'/'; 
	$replacements[1] = '/'.chr(254).'/';
	$replacements[2] = '/'.chr(221).'/';
	$replacements[3] = '/'.chr(253).'/';
	$replacements[4] = '/'.chr(208).'/';
	$replacements[5] = '/'.chr(240).'/';
	$replacements[6] = '/'.chr(220).'/';
	$replacements[7] = '/'.chr(252).'/';
	$replacements[8] = '/'.chr(214).'/';
	$replacements[9] = '/'.chr(246).'/';
	$replacements[10] = '/'.chr(199).'/';
	$replacements[11] = '/'.chr(231).'/';

	return preg_replace($replacements, $patterns, $string);
}

function ReturnOldPage($requesturl)
{
	if($requesturl != "")
	{
		$countindex = 1;
		if(eregi("tree.view.php", $requesturl))$countindex = 0;
		else if(eregi("MSID=4", $requesturl))$countindex = 0;
		if($countindex == 0)
		{
			global $_SESSION;
			$_SESSION["REQUEST_URL"] = $requesturl;
		}
	}
}

function GenerateMyHash($plainText, $salt = null)
{
	$SALT_LENGTH = 9;
    if ($salt === null)
    {
        $salt = substr(md5(uniqid(rand(), true)), 0, $SALT_LENGTH);
    }
    else
    {
        $salt = substr($salt, 0, $SALT_LENGTH);
    }

    return $salt . sha1($salt . $plainText);
}

function MoneyDoubleToText($moneydouble, $lenght=2)
{
	global $_LANG;
	$number1[0] = "";
	$number1[1] = "Bir";
	$number1[2] = "İki";
	$number1[3] = "Üç";
	$number1[4] = "Dört";
	$number1[5] = "Beş";
	$number1[6] = "Altı";
	$number1[7] = "Yedi";
	$number1[8] = "Sekiz";
	$number1[9] = "Dokuz";
	
	$number10[0] = "";
	$number10[1] = "On";
	$number10[2] = "Yirmi";
	$number10[3] = "Otuz";
	$number10[4] = "Kırk";
	$number10[5] = "Elli";
	$number10[6] = "Altmış";
	$number10[7] = "Yetmiş";
	$number10[8] = "Seksen";
	$number10[9] = "Doksan";
	
	$number100[0] = "";
	$number100[1] = "Yüz";
	$number100[2] = "İkiYüz";
	$number100[3] = "ÜçYüz";
	$number100[4] = "DörtYüz";
	$number100[5] = "BeşYüz";
	$number100[6] = "AltıYüz";
	$number100[7] = "YediYüz";
	$number100[8] = "SekizYüz";
	$number100[9] = "DokuzYüz";
	
	$numbern[0] = "";
	$numbern[1] = "";
	$numbern[2] = "";
	$numbern[3] = "";
	$numbern[4] = "";
	$numbern[5] = "";
	$numbern[6] = "Bin";
	$numbern[7] = "";
	$numbern[8] = "";
	$numbern[9] = "Milyon";
	$numbern[10] = "";
	$numbern[11] = "";
	$numbern[12] = "Milyar";
	$numbern[13] = "";
	$numbern[14] = "";
	$numbern[15] = "Trilyon";
	$numbern[16] = "";
	$numbern[17] = "";
	$numbern[18] = "Katrilyon";
	$numbern[19] = "";
	$numbern[20] = "";
	$numbern[21] = "Kentilyon";
	
	$formatted = number_format($moneydouble, $lenght);
	$formattedtext = "".$formatted."";
	$formattedtext = strrev($formattedtext);
	$strlen = strlen($formattedtext);
	$i = 0;
	$j = -1;
	$j2 = 0;
	$c = 0;
	$text = "";
	$text1 = "";
	$text2 = "";
	$text3 = "";
	while($i < $strlen)
	{
		$temp = $formattedtext[$i];
		if($temp == ".")
		{
			$j = 0;
			$c = 0;
			if($j2 == 0)$text1 = "";
			$j2 = 0;
		}
		
		if($temp == ",")
		{
			$c = 0;
		}
		
		if($j == -1 && $temp != ".")
		{
			if($c == 0)$text1 = $number1[$temp].$text1;
			else if($c == 1)$text1 = $number10[$temp].$text1;
			else if($c == 2)$text1 = $number100[$temp].$text1;
			$c++;
			$j2 += $temp;
		}
		else if($temp == "."){ }
		else if($temp != "," && $j >= 0)
		{
			if((($j%3)==0))
			{
				if($j==6)
				{
					if($test3 == "Bir")$test3 = "";
				}
				if($j2 != 0)$text2 = " ".$test3.$numbern[$j].$text2;
				$j2 = 0;
				$test3 = "";
			}
			if($c == 0 && $temp != 0){ $test3 = $number1[$temp].$test3; }
			else if($c == 1 && $temp != 0){ $test3 = $number10[$temp].$test3; }
			else if($c == 2 && $temp != 0){ $test3 = $number100[$temp].$test3; }
			$c++; $j++;
			$j2 += $temp;
		}
		$i++;
	}
	
	if($j%3 != 0)$j++;
	if($j%3 != 0)$j++;
	if($j%3 != 0)$j++;
	if($j%3 != 0)$j++;
	if($j == 6)if($test3 == "Bir")$test3 = "";
	if($j2 != 0)$text2 = $test3.$numbern[$j].$text2;
	
	if($text1 != "")$text = $text1.$_LANG["MoneyUnit2"].".";
	if($text2 != "")$text = $text2.$_LANG["MoneyUnit"].".".$text; 
	
	$moneytext = $text;
	return $moneytext;
}

function DoubleToDouble($double, $lenght=2, $decimalpart=".", $numberpart="")
{
	$formatted = number_format($double, $lenght, $decimalpart, $numberpart) + 0;
	return $formatted;
}

function DoubleToTaxs($double, $taxs, $up=1, $decimalpart=".", $numberpart="")
{
	if($taxs != -100)$amountmoney = ($double/((($taxs+100)/100)));
	else $amountmoney = $double;
	$amountmoney1 = number_format($amountmoney, 2);
	$money["amountmoney"] = $amountmoney1;
	$amounttaxs = ($double - $amountmoney);
	$amounttaxs1 = number_format($amounttaxs, 2);
	$money["amountaxs"] = $amounttaxs1;
	$amounttotal = $double;
	$amounttotal1 = $amounttotal;
	$money["amounttotal"] = $amounttotal1;
	$amountmoney2 = number_format($amountmoney, 2, $decimalpart, $numberpart);
	$money["textmoney"] = $amountmoney2;
	$amounttaxs2 = number_format($amounttaxs, 2, $decimalpart, $numberpart);
	$money["texttaxs"] = $amounttaxs2;
	$amounttotal2 = number_format($amounttotal, 2, $decimalpart, $numberpart);
	$money["texttotal"] = $amounttotal2;
	
	return $money;
}

function AutoCOATree($userid, $coaname, $process=1)
{
	global $_SESSION;
	if($process == 1 && $_SESSION["USRID"] == "5" && $coaname != "")
	{
		$COATEMPA["Name"] = $coaname;
		$COATEMPA["Number"] = 0;
		$COATEMP[1] = "Dönen Varlıklar";
		$COATEMP[10] = "Hazır Değerler";
		$COATEMP[100] = "Kasa ";
		$COATEMP[101] = "Alınan Çekler";
		$COATEMP[102] = "Bankalar";
		$COATEMP[103] = "Verilen Çekler Ve Ödeme Emirleri";
		$COATEMP[108] = "Diğer Hazır Değerler";
		$COATEMP[12] = "Ticari Alacaklar";
		$COATEMP[120] = "Alıcılar";
		$COATEMP[121] = "Alacak Senetleri";
		$COATEMP[126] = "Verilen Depozito Ve Teminatlar";
		$COATEMP[128] = "Şüpheli Ticari Alacaklar";
		$COATEMP[13] = "Diğer Alacaklar";
		$COATEMP[131] = "Ortaklardan Alacaklar";
		$COATEMP[132] = "Iştiraklerden Alacaklar";
		$COATEMP[133] = "Bağlı Ortaklıklardan Alacaklar";
		$COATEMP[135] = "Personelden Alacaklar";
		$COATEMP[136] = "Diğer Çeşitli Alacaklar";
		$COATEMP[138] = "Şüpheli Diğer Alacaklar";
		$COATEMP[15] = "Stoklar";
		$COATEMP[153] = "Ticari Mallar";
		$COATEMP[18] = "Gelecek Aylara Ait Giderler Ve Gelir Tahakkukları";
		$COATEMP[180] = "Gelecek Aylara Ait Giderler";
		$COATEMP[181] = "Gelir Tahakkukları";
		$COATEMP[19] = "Diğer Dönen Varlıklar";
		$COATEMP[191] = "Indirilecek Katma Değer Vergisi";
		$COATEMP[192] = "Diğer Katma Değer Vergisi";
		$COATEMP[193] = "Peşin Ödenen Vergiler Ve Fonlar";
		$COATEMP[196] = "Personel Avansları";
		$COATEMP[198] = "Diğer Çeşitli Dönen Varlıklar";
		$COATEMP[2] = "Duran Varlıklar";
		$COATEMP[22] = "Ticari Alacaklar";
		$COATEMP[220] = "Alıcılar";
		$COATEMP[221] = "Alacak Senetleri";
		$COATEMP[226] = "Verilen Depozito Ve Teminatlar";
		$COATEMP[23] = "Diğer Alacaklar";
		$COATEMP[230] = "Ortaklardan Alacaklar";
		$COATEMP[231] = "Iştiraklerden Alacaklar";
		$COATEMP[232] = "Bağlı Ortaklıklardan Alacaklar";
		$COATEMP[235] = "Personelden Alacaklar";
		$COATEMP[236] = "Diğer Çeşitli Alacaklar";
		$COATEMP[25] = "Maddi Duran Varlıklar";
		$COATEMP[250] = "Arazi Ve Arsalar";
		$COATEMP[251] = "Yer Altı Ve Yer Üstü Düzenleri";
		$COATEMP[252] = "Binalar";
		$COATEMP[253] = "Tesis, Makine Ve Cihazlar";
		$COATEMP[254] = "Taşıtlar";
		$COATEMP[255] = "Demirbaşlar";
		$COATEMP[256] = "Diğer Maddi Duran Varlıklar";
		$COATEMP[257] = "Birikmiş Amortismanlar (-)";
		$COATEMP[258] = "Yapılmakta Olan Yatırımlar";
		$COATEMP[259] = "Verilen Avanslar";
		$COATEMP[26] = "Maddi Olmayan Duran Varlıklar";
		$COATEMP[260] = "Haklar";
		$COATEMP[261] = "Şerefiye";
		$COATEMP[262] = "Kuruluş Ve Örgütlenme Giderleri";
		$COATEMP[263] = "Araştırma Ve Geliştirme Giderleri";
		$COATEMP[264] = "Özel Maliyetler";
		$COATEMP[267] = "Diğer Maddi Olmayan Duran Varlıklar";
		$COATEMP[268] = "Birikmiş Amortismanlar (-)";
		$COATEMP[269] = "Verilen Avanslar";
		$COATEMP[27] = "Özel Tükenmeye Tabi Varlıklar";
		$COATEMP[271] = "Arama Giderleri";
		$COATEMP[272] = "Hazırlık Ve Geliştirme Giderleri";
		$COATEMP[277] = "Diğer Özel Tükenmeye Tabi Varlıklar";
		$COATEMP[278] = "Birikmiş Tükenme Payları (-)";
		$COATEMP[279] = "Verilen Avanslar";
		$COATEMP[28] = "Gelecek Yıllara Ait Giderler Ve Gelir Tahakkukları";
		$COATEMP[280] = "Gelecek Yıllara Ait Giderler";
		$COATEMP[281] = "Gelir Tahakkukları";
		$COATEMP[29] = "Diğer Duran Varlıklar";
		$COATEMP[291] = "Gelecek Yıllarda Indirilecek Katma Değer Vergisi";
		$COATEMP[292] = "Diğer Katma Değer Vergisi";
		$COATEMP[293] = "Gelecek Yıllar Ihtiyacı Stoklar";
		$COATEMP[294] = "Elden Çıkarılacak Stoklar Ve Maddi Duran Varlıklar";
		$COATEMP[297] = "Diğer Çeşitli Duran Varlıklar";
		$COATEMP[298] = "Stok Değer Düşüklüğü Karşılığı (-)";
		$COATEMP[299] = "Birikmiş Amortismanlar (-)";
		$COATEMP[3] = "Kısa Vadeli Yabancı Kaynaklar";
		$COATEMP[30] = "Mali Borçlar";
		$COATEMP[300] = "Banka Kredileri";
		$COATEMP[303] = "Uzun Vadeli Kredilerin Anapara Taksitleri Ve Faizleri";
		$COATEMP[304] = "Tahvil Anapara Borç, Taksit Ve Faizleri";
		$COATEMP[305] = "Çıkarılmış Bonolar Ve Senetler";
		$COATEMP[306] = "Çıkarılmış Diğer Menkul Kıymetler";
		$COATEMP[308] = "Menkul Kıymetler Ihraç Farkı (-)";
		$COATEMP[309] = "Diğer Mali Borçlar";
		$COATEMP[32] = "Ticari Borçlar";
		$COATEMP[320] = "Satıcılar";
		$COATEMP[321] = "Borç Senetleri";
		$COATEMP[326] = "Alınan Depozito Ve Teminatlar";
		$COATEMP[329] = "Diğer Ticari Borçlar";
		$COATEMP[33] = "Diğer Borçlar";
		$COATEMP[331] = "Ortaklara Borçlar";
		$COATEMP[332] = "Iştiraklere Borçlar";
		$COATEMP[333] = "Bağlı Ortaklıklara Borçlar";
		$COATEMP[335] = "Personele Borçlar";
		$COATEMP[339] = "Diğer Çeşitli Borçlar";
		$COATEMP[34] = "Alınan Avanslar";
		$COATEMP[340] = "Alınan Sipariş Avansları";
		$COATEMP[349] = "Alınan Diğer Avanslar";
		$COATEMP[36] = "Ödenecek Vergi Ve Diğer Yükümlülükler";
		$COATEMP[360] = "Ödenecek Vergi Ve Fonlar";
		$COATEMP[361] = "Ödenecek Sosyal Güvenlik Kesintileri";
		$COATEMP[368] = "Vadesi Geçmiş Ertelenmiş Veya Taksitlendirilmiş Vergi Ve Diğer Yükümlülükler";
		$COATEMP[369] = "Ödenecek Diğer Yükümlülükler";
		$COATEMP[37] = "Borç Ve Gider Karşılıkları";
		$COATEMP[370] = "Dönem Kârı Vergi Ve Diğer Yasal Yükümlülük Karşılıkları";
		$COATEMP[371] = "Dönem Kârının Peşin Ödenen Vergi Ve Diğer Yükümlülükleri (-)";
		$COATEMP[372] = "Kıdem Tazminatı Karşılığı";
		$COATEMP[373] = "Maliyet Giderleri Karşılığı";
		$COATEMP[379] = "Diğer Borç Ve Gider Karşılıkları";
		$COATEMP[38] = "Gelecek Aylara Ait Gelirler Ve Gider Tahakkukları";
		$COATEMP[380] = "Gelecek Aylara Ait Gelirler";
		$COATEMP[381] = "Gider Tahakkukları";
		$COATEMP[39] = "Diğer Kısa Vadeli Yabancı Kaynaklar";
		$COATEMP[391] = "Hesaplanan Kdv";
		$COATEMP[392] = "Diğer Kdv";
		$COATEMP[398] = "Sayım Ve Tesellüm Fazlaları(1)";
		$COATEMP[399] = "Diğer Çeşitli Yabancı Kaynaklar";
		$COATEMP[4] = "Uzun Vadeli Yabancı Kaynaklar";
		$COATEMP[40] = "Mali Borçlar";
		$COATEMP[400] = "Banka Kredileri";
		$COATEMP[405] = "Çıkarılmış Tahviller";
		$COATEMP[407] = "Çıkarılmış Diğer Menkul Kıymetler";
		$COATEMP[408] = "Menkul Kıymetler Ihraç Farkı (-)";
		$COATEMP[409] = "Diğer Mali Borçlar";
		$COATEMP[42] = "Ticari Borçlar";
		$COATEMP[420] = "Satıcılar";
		$COATEMP[421] = "Borç Senetleri";
		$COATEMP[422] = "Borç Senetleri Reeskontu (-)";
		$COATEMP[426] = "Alınan Depozito Ve Teminatlar";
		$COATEMP[429] = "Diğer Ticari Borçlar";
		$COATEMP[43] = "Diğer Borçlar";
		$COATEMP[431] = "Ortaklara Borçlar";
		$COATEMP[432] = "Iştiraklere Borçlar";
		$COATEMP[433] = "Bağlı Ortaklıklara Borçlar";
		$COATEMP[437] = "Diğer Borç Senetleri Reeskontu (-)";
		$COATEMP[438] = "Kamuya Olan Ertelenmiş Veya Taksitlendirilmiş Borçlar";
		$COATEMP[439] = "Diğer Çeşitli Borçlar(1)";
		$COATEMP[44] = "Alınan Avanslar";
		$COATEMP[440] = "Alınan Sipariş Avansları";
		$COATEMP[449] = "Alınan Diğer Avanslar";
		$COATEMP[47] = "Borç Ve Gider Karşılıkları";
		$COATEMP[472] = "Kıdem Tazminatı Karşılığı";
		$COATEMP[479] = "Diğer Borç Ve Gider Karşılıkları";
		$COATEMP[48] = "Gelecek Yıllara Ait Gelirler Ve Gider Tahakkukları";
		$COATEMP[480] = "Gelecek Yıllara Ait Gelirler";
		$COATEMP[481] = "Gider Tahakkukları";
		$COATEMP[5] = "Öz Kaynaklar";
		$COATEMP[50] = "Ödenmiş Sermaye";
		$COATEMP[500] = "Sermaye";
		$COATEMP[501] = "Ödenmemiş Sermaye (-)";
		$COATEMP[52] = "Sermaye Yedekleri";
		$COATEMP[520] = "Hisse Senetleri Ihraç Primleri";
		$COATEMP[521] = "Hisse Senedi Iptal Kârları";
		$COATEMP[522] = "M.D.V. Yeniden Değerleme Artışları";
		$COATEMP[523] = "Iştirakler Yeniden Değerleme Artışları";
		$COATEMP[529] = "Diğer Sermaye Yedekleri";
		$COATEMP[54] = "Kâr Yedekleri";
		$COATEMP[540] = "Yasal Yedekler";
		$COATEMP[541] = "Statü Yedekleri";
		$COATEMP[542] = "Olağanüstü Yedekler";
		$COATEMP[548] = "Diğer Kâr Yedekleri";
		$COATEMP[549] = "Özel Fonlar";
		$COATEMP[57] = "Geçmiş Yıllar Kârları";
		$COATEMP[570] = "Geçmiş Yıllar Kârları";
		$COATEMP[58] = "Geçmiş Yıllar Zararları (-)";
		$COATEMP[580] = "Geçmiş Yıllar Zararları";
		$COATEMP[59] = "Dönem Net Kârı (Zararı)";
		$COATEMP[590] = "Dönem Net Kârı";
		$COATEMP[591] = "Dönem Net Zararı (-)";
		$COATEMP[6] = "Gelir Tablosu Hesapları";
		$COATEMP[60] = "Brüt Satışlar";
		$COATEMP[600] = "Yurtiçi Satışlar";
		$COATEMP[601] = "Yurtdışı Satışlar";
		$COATEMP[602] = "Diğer Gelirler";
		$COATEMP[61] = "Satış Indirimleri (-)";
		$COATEMP[610] = "Satıştan Iadeler (-)";
		$COATEMP[611] = "Satış Iskontoları (-)";
		$COATEMP[612] = "Diğer Indirimler (-)";
		$COATEMP[62] = "Satışların Maliyeti (-)";
		$COATEMP[620] = "Satılan Mamüller Maliyeti (-)";
		$COATEMP[621] = "Satılan Ticari Mallar Maliyeti (-)";
		$COATEMP[622] = "Satılan Hizmet Maliyeti (-)";
		$COATEMP[623] = "Diğer Satışların Maliyeti (-)";
		$COATEMP[63] = "Faaliyet Giderleri (-)";
		$COATEMP[630] = "Araştırma Ve Geliştirme Giderleri (-)";
		$COATEMP[631] = "Pazarlama Satış Ve Dağıtım Giderleri";
		$COATEMP[632] = "Genel Yönetim Giderleri (-)";
		$COATEMP[64] = "Diğer Faaliyetlerden Olağan Gelir Ve Kârlar";
		$COATEMP[640] = "Iştiraklerden Temettü Gelirleri";
		$COATEMP[641] = "Bağlı Ortaklıklardan Temettü Gelirleri";
		$COATEMP[642] = "Faiz Gelirleri";
		$COATEMP[643] = "Komisyon Gelirleri";
		$COATEMP[644] = "Konusu Kalmayan Karşılıklar";
		$COATEMP[649] = "Faaliyetle Ilgili Diğer Gelir Ve Kârlar";
		$COATEMP[65] = "Diğer Faaliyetlerden Olağan Gider Ve Zararlar (-)";
		$COATEMP[652] = "Reeskont Faiz Giderleri (-)(1)";
		$COATEMP[653] = "Komisyon Giderleri (-)";
		$COATEMP[654] = "Karşılık Giderleri (-)";
		$COATEMP[659] = "Diğer Gider Ve Zararlar (-)";
		$COATEMP[66] = "Finansman Giderleri (-)";
		$COATEMP[660] = "Kısa Vadeli Borçlanma Giderleri (-)";
		$COATEMP[661] = "Uzun Vadeli Borçlanma Giderleri (-)";
		$COATEMP[67] = "Olağandışı Gelir Ve Kârlar";
		$COATEMP[671] = "Önceki Dönem Gelir Ve Kârları";
		$COATEMP[679] = "Diğer Olağandışı Gelir Ve Kârlar";
		$COATEMP[68] = "Olağandışı Gider Ve Zararlar (-)";
		$COATEMP[680] = "Çalışmayan Kısım Gider Ve Zararları (-)";
		$COATEMP[681] = "Önceki Dönem Gider Ve Zararları (-)";
		$COATEMP[689] = "Diğer Olağandışı Gider Ve Zararlar (-)";
		$COATEMP[69] = "Dönem Net Kârı (Zararı)";
		$COATEMP[690] = "Dönem Kârı Veya Zararı";
		$COATEMP[691] = "Dönem Kârı Vergi Ve Diğer Yasal Yükümlülük Karşılıkları (-)";
		$COATEMP[692] = "Dönem Net Kârı Veya Zararı";
		$COATEMP[7] = "Maliyet Hesapları (7/A Seçeneği)";
		$COATEMP[70] = "Maliyet Muhasebesi Bağlantı Hesapları";
		$COATEMP[700] = "Maliyet Muhasebesi Bağlantı Hesabı";
		$COATEMP[701] = "Maliyet Muhasebesi Yansıtma Hesabı";
		$COATEMP[71] = "Direkt Ilkmadde Ve Malzeme Giderleri";
		$COATEMP[710] = "Direkt Ilkmadde Ve Malzeme Giderleri";
		$COATEMP[711] = "Direkt Ilkmadde Ve Malzeme Yansıtma Hesabı";
		$COATEMP[712] = "Direkt Ilkmadde Ve Malzeme Fiyat Farkı";
		$COATEMP[713] = "Direkt Ilkmadde Ve Malzeme Miktar Farkı";
		$COATEMP[72] = "Direkt Işçilik Giderleri";
		$COATEMP[720] = "Direkt Işçilik Giderleri";
		$COATEMP[721] = "Direkt Işcilik Giderleri Yansıtma Hesabı";
		$COATEMP[722] = "Direkt Işçilik Ücret Farkları";
		$COATEMP[723] = "Direkt Işçilik Süre (Zaman) Farkları";
		$COATEMP[73] = "Genel Üretim Giderleri";
		$COATEMP[730] = "Genel Üretim Giderleri";
		$COATEMP[731] = "Genel Üretim Giderleri Yansıtma Hesabı";
		$COATEMP[732] = "Genel Üretim Giderleri Bütçe Farkları";
		$COATEMP[733] = "Genel Üretim Giderleri Verimlilik Farkları";
		$COATEMP[734] = "Genel Üretim Giderleri Kapasite Farkları";
		$COATEMP[74] = "Hizmet Üretim Maliyeti";
		$COATEMP[740] = "Hizmet Üretim Maliyeti";
		$COATEMP[741] = "Hizmet Üretim Maliyeti Yansıtma Hesabı";
		$COATEMP[742] = "Hizmet Üretim Maliyeti Fark Hesapları";
		$COATEMP[75] = "Araştırma Ve Geliştirme Giderleri";
		$COATEMP[750] = "Araştırma Ve Geliştirme Giderleri";
		$COATEMP[751] = "Araştırma Ve Geliştirme Giderleri Yansıtma Hesabı";
		$COATEMP[752] = "Araştırma Ve Geliştirme Gider Farkları";
		$COATEMP[76] = "Pazarlama Satış Ye Dağıtım Giderleri";
		$COATEMP[760] = "Pazarlama Satış Ve Dağıtım Giderleri";
		$COATEMP[761] = "Pazarlama Satış Ve Dağıtım Giderleri Yansıtma Hesabı";
		$COATEMP[762] = "Pazarlama Satış Ve Dağıtım Giderleri Fark Hesabı";
		$COATEMP[77] = "Genel Yönetim Giderleri";
		$COATEMP[770] = "Genel Yönetim Giderleri";
		$COATEMP[771] = "Genel Yönetim Giderleri Yansıtma Hesabı";
		$COATEMP[772] = "Genel Yönetim Gider Farkları Hesabı";
		$COATEMP[78] = "Finansman Giderleri";
		$COATEMP[780] = "Finansman Giderleri";
		$COATEMP[781] = "Finansman Giderleri Yansıtma Hesabı";
		$COATEMP[782] = "Finansman Giderleri Fark Hesabı";
		$COATEMP[79] = "Gider Çeşitleri";
		$COATEMP[790] = "Ilkmadde Ve Malzeme Giderleri";
		$COATEMP[791] = "Işçi Ücret Ve Giderleri";
		$COATEMP[792] = "Memur Ücret Ve Giderleri";
		$COATEMP[793] = "Dışarıdan Sağlanan Fayda Ve Hizmetler";
		$COATEMP[794] = "Çeşitli Giderler";
		$COATEMP[795] = "Vergi, Resim Ve Harçlar";
		$COATEMP[796] = "Amortismanlar Ve Tükenme Payları";
		$COATEMP[797] = "Finansman Giderleri";
		$COATEMP[798] = "Gider Çeşitleri Yansıtma Hesabı";
		$COATEMP[799] = "Üretim Maliyet Hesabı";
		
		
		
		$query = "select count(*) from Transport_COA where User='".$userid."' AND Name='".$COATEMPA["Name"]."' AND Tree<0";
		$ResultTreeCount = FetchDb($query);
		
		$query = "select * from Transport_COA where User='".$userid."' AND Name='".$COATEMPA["Name"]."' AND Tree<0";
		$ResultTreeName = FetchDb($query);
		
		if($ResultTreeCount["count(*)"] == 0)
		{
			$strcount = substr_count($COATEMPA["Name"], " ");
			$strlen = strlen($COATEMPA["Name"]);
			
			if($ResultTreeName["Name"] != $COATEMPA["Name"])
			{
				$str = "insert into Transport_COA (Name, User) Values ('".$COATEMPA["Name"]."', '".$userid."')";
				$Result = QueryDb($str);
				$str = "update Transport_COA set Tree=-Node , Root=Node where (Tree='0' AND Root='0' AND Name='".$COATEMPA["Name"]."' AND User='".$userid."')";
				$Result = QueryDb($str);
				$str = "select * from Transport_COA where Name='".$COATEMPA["Name"]."' AND User='".$userid."'";
				$ResultN = FetchDb($str);
				$COATEMPA["Number"] = $ResultN["Node"];
			}
		}
		else $COATEMPA["Number"] = $ResultTreeName["Node"];
		
		
		if($COATEMPA["Number"] != 0)
		{
			$temp = $COATEMP;
			ksort($temp);
			foreach($temp as $key => $value)
			{
				$tempkey = "".$key."";
				$strlenkey = strlen($tempkey);
				
				if($strlenkey == 1)
				{
					$str = "select count(*) from Transport_COA where (Tree='".$COATEMPA["Number"]."' OR Tree='".(-1)*$COATEMPA["Number"]."') AND Name='".$value."' AND User='".$userid."'";
					$Result = FetchDb($str);
					if($Result["count(*)"] == 0)
					{
						$str = "insert into Transport_COA (Tree, Root, Number, Name, User) Values ('".$COATEMPA["Number"]."', '".$COATEMPA["Number"]."', '".$key."', '".$value."', '".$userid."')";
						$Result = QueryDb($str);
					}
				}
				else
				{
					$tempkey2 = substr($tempkey,0,($strlenkey-1));
					$str = "select * from Transport_COA where Tree='".$COATEMPA["Number"]."' AND Name='".$COATEMP[$tempkey2]."' AND User='".$userid."'";
					$ResultR = FetchDb($str);
					$temptree = $ResultR["Node"];
					
					$str = "select count(*) from Transport_COA where Tree='".$COATEMPA["Number"]."' AND Name='".$value."' AND User='".$userid."'";
					$Result = FetchDb($str);
					if($Result["count(*)"] == 0)
					{
						$str = "insert into Transport_COA (Tree, Root, Number, Name, User) Values ('".$COATEMPA["Number"]."', '".$temptree."', '".$key."', '".$value."', '".$userid."')";
						$Result = QueryDb($str);
					}
				}
			}
			
		}
		$str = "delete from Transport_Log where UID='".$userid."' AND Name='".((-1)*$COATEMPA["Number"])."' AND Type='COA'";
		QueryDb($str);
	}
}

function JavaScriptAlert($Message)
{
	$M = 
	'
		<script language="Javascript">
		alert ("'.$Message.'")
		</script>
	';
	return $M;
}

function GetTotalOfCOA($xtree, $xnode, $xtreeorder, $xcoatree, $xcoanode, $xcoaorder, $xwhere, $xdate1, $xdate2, $xtype, $xdetail = 0)
{
	$Mtbf_User = "Mtbf_User";
	$Mtbf_Tree = "Mtbf_Tree";
	$Transport_Organization = "Transport_Organization";
	$Transport_Passenger = "Transport_Passenger";
	$Transport_Payment = "Transport_Payment";
	$Transport_Vehicle = "Transport_Vehicle";
	$Transport_VehicleExpense = "Transport_VehicleExpense";
	$Transport_OrganizationExpense = "Transport_OrganizationExpense";
	global $_SESSION;
	ConnectDb();
	
		if(isset($xtree) && isset($xnode))
		{
			$coatext = "";
			$schematext = "";
			$numberplate = "";
			$datetext = "";
			$TEMPTREE = Tree($xtree,1);
			$TEMPCOA = COATree($xcoatree);
			
			$treeorder = $xcoaorder;
			$COALIST[0] = 0;
			$COALIST["_count"] = 0;
			
			$TC = $TEMPCOA;
			$link = $xcoanode;
			$basla = 0;
			$bitis = 0;
			$i = 0;
			
			if($xcoatree != 0 && $xcoanode == 0)$xcoanode = (-1 * $xcoatree);
			
			if($xcoatree == 0 && $xcoanode == 0)
			{
				$COALIST[0] = 0;
				$COALIST["_count"] = 0;
			}
			else if($xcoatree != 0 && $xcoanode == 0)
			{
				if($xcoatree > 0)$COALIST[0] = -1 * $xcoatree;
				else $COALIST[0] = $xcoatree;
				$COALIST["_count"] = 1;
			}
			else
			{
				$tempbitis = "";
				$k = 0;
				foreach($TC as $key => $value)
				{
					if($treeorder == 1)
					{
						if($link == $value["Node"]){ $COALIST[$i] = $value["Node"]; $i++; }
						if($link == (-1 * $xcoatree)){ $COALIST[0] = $link; $i=1; $k=1;}

						if($k == 1)
						{
							$k = 2;
						}
					}
					else if($treeorder == 2)
					{
						if($link == $value["Node"]){$basla = 1; $tempbitis=$value["Root"]; }
						if(isset($value["Root"]) && $tempbitis == $value["Root"] && $link != $value["Node"])$bitis = 1;
						if($basla && !$bitis){ $COALIST[$i] = $value["Node"]; $i++; $k=1;}

						if($k == 1)
						{
							$k = 2;
						}
					}
					else if($treeorder == 3)
					{
						if($link == (-1 * $xcoatree) && $k == 0){ $k=1; $basla = 1; $tempbitis = $xcoatree; }
						if($tempbitis == $value["Root"] && $link != $value["Node"])$bitis = 1;
						if($basla && !$bitis)
						{
							if($value["Node"] != 0){ $COALIST[$i] = $value["Node"]; $i++; $k=1;}
						}
						if($link == $value["Node"])
						{
							$basla = 1; $tempbitis=$value["Root"];
						}

						if($k == 1)
						{
							$k = 2;
						}
					}
				}
				$COALIST["_count"] = $i;
			}

			if($xcoatree == 0)
			{
				$coatext = "Tüm Hesaplar";
			}
			else
			{
				$query = "select * from `Transport_COA` where (Node='".$xcoanode."' OR Node='".(-1)*$xcoanode."')";
				$Result1 = FetchDb($query);
				$treename = $Result1["Name"];
				if($xcoaorder == 1)
				{
					$coatext = "Sadece ".$treename." Hesapları";
				}
				else if($xcoaorder == 2)
				{
					$coatext = $treename." ve Alt Hesapları";
				}
				else if($xcoaorder == 3)
				{
					$coatext = $treename." Hariç, ".$treename."'nin Alt Hesapları";
				}
			}
			
			if($xcoatree == 0 && $xcoanode == 0)
			{
				$where1 = "";
			}
			else if($xcoatree != 0 && $xcoanode == 0)
			{
				$where1 = "AND (t1.Tree='".$COALIST[0]."')";
			}
			else
			{
				if($treeorder == 3 && $xcoatree == (-1 * $xcoanode))
				{
					$where1 = "AND (t1.Tree = '".$xcoatree."' AND t1.Node != '".$xcoanode."')";
				}
				else if($treeorder == 2 && $xcoatree == (-1 * $xcoanode))
				{
					$where1 = "AND (t1.Tree = '".$xcoatree."')";
				}
				else if($treeorder == 1 && $xcoatree == (-1 * $xcoanode))
				{
					$where1 = "AND (t1.Node = '".$xcoanode."')";
				}
				else
				{
					$where1 = "";
					$i = 0;
					while($i < $COALIST["_count"])
					{ 
						$where1 .= " t1.Node='".$COALIST[$i]."'";
						if($i != ($COALIST["_count"] -1))
						{
							if($COALIST[($i+1)] == 0)
							{
								$i++;
							}
							else $where1 .= " OR ";
						}
						$i++;
					}
					if($where1 != "")$where1 = "AND (".$where1.")";
					else $where1 = "AND ( 0 )";
					if($treeorder == 2 && $link == (-1 * $xcoatree))$where1 = "AND (t1.Tree='".$xcoatree."')";
				}
			}
			$treeorder = $xtreeorder;
			$TREELIST[0] = 0;
			$TREELIST["_count"] = 0;
			
			$TC = NULL;
			$TC = $TEMPTREE;
			$link = $xnode;
			$basla = 0;
			$bitis = 0;
			$i = 0;

			if($xtree != 0 && $xnode == 0)$xnode = (-1 * $xtree);
			
			if($xtree == 0 && $xnode == 0)
			{
				$TREELIST[0] = 0;
				$TREELIST["_count"] = 0;
			}
			else if($xtree != 0 && $xnode == 0)
			{
				if($xtree < 0)$TREELIST[0] = -1 * $xtree;
				else $TREELIST[0] = $xtree;
				$TREELIST["_count"] = 1;
			}
			else
			{
				$k = 0;
				foreach($TC as $key => $value)
				{
					if($treeorder == 1)
					{
						if($link == $value["Node"]){ $TREELIST[$i] = $value["Node"]; $i++; }
						if($link == (-1*$xtree)){ $TREELIST[0] = $link; $i=1; $k=1;}
						
						if($k == 1 || $xtree == (-1 * $xnode))
						{
							$k = 2;
						}
					}
					else if($treeorder == 2)
					{
						if($link == $value["Node"]){$basla = 1; $tempbitis=$value["Root"]; }
						if(isset($value["Root"]) && $tempbitis == $value["Root"] && $link != $value["Node"])$bitis = 1;
						if($basla && !$bitis){ $TREELIST[$i] = $value["Node"]; $i++; $k=1;}
						if($k == 1 || $xtree == (-1 * $xnode))
						{
							$k = 2;
						}
					}
					else if($treeorder == 3)
					{
						if($link == (-1 * $xtree) && $k == 0){ $k=1; $basla = 1; $tempbitis=$xtree; }
						if($tempbitis == $value["Root"] && $link != $value["Node"])$bitis = 1;
						if($basla && !$bitis)
						{
							if($value["Node"] != 0){ $TREELIST[$i] = $value["Node"]; $i++; }
						}
						if($link == $value["Node"])
						{
							$basla = 1; $tempbitis=$value["Root"];
						}
						
						if($bitis == 1 || $xtree == (-1 * $xnode))
						{
							$k = 2;
						}
					}
				}
				$TREELIST["_count"] = $i;
			}
			
			if($xtree == 0)
			{
				$schematext = "Tüm Şemalar";
			}
			else
			{
				$query = "select * from `Mtbf_Tree` where (Node='".$xnode."' OR Node='".(-1)*$xnode."')";
				$Result1 = FetchDb($query);
				$treename = $Result1["Name"];
				if($xtreeorder == 1)
				{
					$schematext = "Sadece ".$treename." Bölümleri";
				}
				else if($xtreeorder == 2)
				{
					$schematext = $treename." ve Alt Bölümleri";
				}
				else if($xtreeorder == 3)
				{
					$schematext = $treename." Hariç, ".$treename."'nin Alt Bölümleri";
				}
			}

			if($xtree == 0 && $xnode == 0)
			{
				$where2 = "";
			}
			else if($xtree != 0 && $xnode == 0)
			{
				$where2 = "AND (t2.Tree='".$TREELIST[0]."') ";
			}
			else
			{
				if($xtreeorder == 3 && $xtree == (-1 * $xnode))
				{
					$where2 = "AND (t2.Tree = '".$xnode."' AND t2.Node != '".$xnode."')";
				}
				else if($xtreeorder == 2 && $xtree == (-1 * $xnode))
				{
					$where2 = "AND (t2.Tree = '".$xnode."')";
				}
				else if($xtreeorder == 1 && $xtree == (-1 * $xnode))
				{
					$where2 = "AND (t2.Node = '".$xnode."')";
				}
				else
				{
					$where2 = "";
					$i = 0;
					while($i < $TREELIST["_count"])
					{
						$where2 .= " t2.Node='".$TREELIST[$i]."'";
						if($i != ($TREELIST["_count"] -1))
						{
							if($TREELIST[($i+1)] == 0)
							{
								$i++;
							}
							else $where2 .= " OR ";
						}
						$i++;
					}
					if($where2 != "")
					{
						$where2 = "AND (".$where2.")";
					}
					else
					{
						$where2 = "AND ( 0 )";
					}
					
				}
			}

			$date1 = ""; $date2 = "";
			if($xdate1 != "")$date1=ConvertHtmlToMysqlDate($xdate1);
			if($xdate2 != "")$date2=ConvertHtmlToMysqlDate($xdate2);
			if($date1 == "--")$date1 = "";
			if($date2 == "--")$date2 = "";
		
			
			$where3 = "";
			if($xtype == 'A')
			{
				if($date1 == "" && $date2 == "")$where3 = "";
				else if($date1 == "" && $date2 != "")
				{
					$where3 = " AND (t1.VEDate2 >= '".$date2."' AND t1.VEDate <= '".$date2."')";
					$datetext = $xdate2;
				}
				else if($date1 != "" && $date2 == "")
				{
					$where3 = " AND (t1.VEDate2 >= '".$date1."' AND t1.VEDate <= '".$date1."')";
					$datetext = $xdate2;
				}
				else if($date1 != "" && $date2 != "")
				{
					$where3 = " AND (t1.VEDate2 >= '".$date1."' AND t1.VEDate <= '".$date2."')";
					$datetext = $xdate1." - ".$xdate2;
				}
				else $where3 = "";			
			}
			else if($xtype == 'B')
			{
				if($date1 == "" && $date2 == "")$where3 = "";
				else if($date1 == "" && $date2 != "")
				{
					$where3 = " AND (t1.ODate2 >= '".$date2."' AND t1.ODate <= '".$date2."')";
					$datetext = $xdate2;
				}
				else if($date1 != "" && $date2 == "")
				{
					$where3 = " AND (t1.ODate2 >= '".$date1."' AND t1.ODate <= '".$date1."')";
					$datetext = $xdate1;
				}
				else if($date1 != "" && $date2 != "")
				{
					$where3 = " AND (t1.ODate2 >= '".$date1."' AND t1.ODate <= '".$date2."')";
					$datetext = $xdate1." - ".$xdate2;
				}
				else $where3 = "";
			}
			else if($xtype == 'C')
			{
				if($date1 == "" && $date2 == "")$where3 = "";
				else if($date1 == "" && $date2 != "")
				{
					$where3 = " AND (t1.PDate = '".$date2."')";
					$datetext = $xdate2;
				}
				else if($date1 != "" && $date2 == "")
				{
					$where3 = " AND (t1.PDate = '".$date1."')";
					$datetext = $xdate2;
				}
				else if($date1 != "" && $date2 != "")
				{
					$where3 = " AND (t1.PDate >= '".$date1."' AND t1.PDate <= '".$date2."')";
					$datetext = $date1." - ".$xdate2;
				}
				else $where3 = "";				
			}


			$where = "";
			if($xwhere != "")
			{
				$where = $xwhere;
				$wheretext = $where;
			}

			if($where != "")
			{
				if($xtype == 'A')
				{
					$where4 = " AND (t1.VENumberPlate like '".$where."')";
				}
				else if($xtype == 'B')
				{
					$where4 = " AND (t1.OName like '".$where."' OR t2.ORoute like '".$where."')";
				}
				else if($xtype == 'C')
				{
					$where4 = " AND (t2.PSSN like '".$where."')";
				}
			}
			else
			{
				$where4 = "";
			}
			
			if(($xtree == 0))
			{
				$where2 = "";
			}
			if($xcoatree == 0) $where1 = "";
			
			$sql = "";
			
			if($xtype == 'C')
			{
				if($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Passenger" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$sqlc = "select count(*) 
					from ".$Transport_Passenger." as t2 join ".$Transport_Payment." as t1 on (t2.ID=t1.PassengerID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.ORGID='".$_SESSION["ORGID"]."' AND  t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.PName as RName, t2.PSirname as RSirname, t2.PSSN, t1.PassengerID, t1.ORGID, t1.UID, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.PAmount, t1.PPayment, t1.PCheck, t1.PCancel, t1.PRDate, t1.PDate, t1.PDescription 
					from ".$Transport_Passenger." as t2 join ".$Transport_Payment." as t1 on (t2.ID=t1.PassengerID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND  t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				}
				else
				{
					$sqlc = "select count(*) 
					from ".$Transport_Passenger." as t2 join ".$Transport_Payment." as t1 on (t2.ID=t1.PassengerID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.PName as RName, t2.PSirname as RSirname, t2.PSSN, t1.PassengerID, t1.ORGID, t1.UID, t1.Tree, t1.Node, t1.PName, t1.PSirname, t1.PAmount, t1.PPayment, t1.PCheck, t1.PCancel, t1.PRDate, t1.PDate, t1.PDescription 
					from ".$Transport_Passenger." as t2 join ".$Transport_Payment." as t1 on (t2.ID=t1.PassengerID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				} 
			}
			else if($xtype == 'A')
			{
				if($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Vehicle" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$sqlc = "select count(*) 
					from ".$Transport_Vehicle." as t2 join ".$Transport_VehicleExpense." as t1 on (t2.ID=t1.VehicleID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.VNumberPlate, t2.VDName, t2.VDSirname, t2.VDSSN, t2.Lock, t1.VehicleID, t1.ORGID, t1.UID, t1.Tree as CoaTree, t1.Node as CoaNode, t1.VEAmount, t1.VEIncome, t1.VEDate, t1.VEDate2, t1.VEDescription
					from ".$Transport_Vehicle." as t2 join ".$Transport_VehicleExpense." as t1 on (t2.ID=t1.VehicleID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				}
				else
				{
					$sqlc = "select count(*) 
					from ".$Transport_Vehicle." as t2 join ".$Transport_VehicleExpense." as t1 on (t2.ID=t1.VehicleID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.VNumberPlate, t2.VDName, t2.VDSirname, t2.VDSSN, t2.Lock, t1.VehicleID, t1.ORGID, t1.UID, t1.Tree as CoaTree, t1.Node as CoaNode, t1.VEAmount, t1.VEIncome, t1.VEDate, t1.VEDate2, t1.VEDescription
					from ".$Transport_Vehicle." as t2 join ".$Transport_VehicleExpense." as t1 on (t2.ID=t1.VehicleID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				}
			}
			else if($xtype == 'B')
			{
				if($_SESSION["ORGID"] == $_SESSION["USRID"] 
				OR $_SESSION["USERLEVEL"] == "Organization" 
				OR $_SESSION["USERLEVEL"] == "All"
				OR $_SESSION["USERLEVEL"] == "All+Personnel"
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					$sqlc = "select count(*) 
					from ".$Transport_Organization." as t2 join ".$Transport_OrganizationExpense." as t1 on (t2.ID=t1.OrganizationID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.Lock, t2.OrganizationName, t2.ORoute, t2.OCRName, t2.OCRSirname, t1.OrganizationID, t1.ORGID, t1.UID, t1.Tree as CoaTree, t1.Node as CoaNode, t1.OAmount, t1.OIncome, t1.ODate, t1.ODate2, t1.OName, t1.ODescription 
					from ".$Transport_Organization." as t2 join ".$Transport_OrganizationExpense." as t1 on (t2.ID=t1.OrganizationID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				}
				else
				{
					$sqlc = "select count(*) 
					from ".$Transport_Organization." as t2 join ".$Transport_OrganizationExpense." as t1 on (t2.ID=t1.OrganizationID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
					
					$sql = "select t2.ID, t2.Tree, t2.Node, t2.Lock, t2.OrganizationName, t2.ORoute, t2.OCRName, t2.OCRSirname, t1.OrganizationID, t1.ORGID, t1.UID, t1.Tree as CoaTree, t1.Node as CoaNode, t1.OAmount, t1.OIncome, t1.ODate, t1.ODate2, t1.OName, t1.ODescription 
					from ".$Transport_Organization." as t2 join ".$Transport_OrganizationExpense." as t1 on (t2.ID=t1.OrganizationID)
					where (t1.ORGID='".$_SESSION["ORGID"]."' AND t2.USERID='".$_SESSION["USRID"]."' AND t2.Lock >= 0
					".$where1." ".$where2." ".$where3." ".$where4."
					)";
				}
			}

			ConnectDb(); 

			$cs = 0;
			$ce = 500;
			
			$ResultCount = FetchDb($sqlc);
			$cc = $ResultCount["count(*)"];

			$COAAMOUNT1[0][0]["In"] = 0;
			$COAAMOUNT1[0][0]["Out"] = 0;
			$COAAMOUNT3COUNT = 0;
			
			while($cs <= $cc)
			{
			
			$ResultAll = FetchDb2($sql.' limit '.$cs.', '.$ce.";");
			//print $sql.' limit '.$cs.', '.($ce);
				
			if($xtype == 'A')
			{
				$i = 0;
				while($i < $ResultAll[0]["_count"])
				{
					if($ResultAll[$i]["VEIncome"] == 1 )
					{
						$keyssn = "";
						$keyssn .= $ResultAll[$i]["VNumberPlate"];
						if($keyssn == "")$keyssn = "Belirsiz";

						$COAAMOUNT1[$ResultAll[$i]["CoaTree"]][$ResultAll[$i]["CoaNode"]]["In"] += $ResultAll[$i]["VEAmount"];
		
						if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
						else $COAAMOUNT3[$keyssn]["_count"]++; 
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["VNumberPlate"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["VDSSN"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["VDName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["VDSirname"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["VNumberPlate"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["VEDescription"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'A';
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["VEAmount"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = 0;
						$COAAMOUNT3COUNT++;
					}
					else if($ResultAll[$i]["VEIncome"] == 0 )
					{
						$keyssn = "";
						$keyssn .= $ResultAll[$i]["VNumberPlate"];
						if($keyssn == "")$keyssn = "Belirsiz";
						
						$COAAMOUNT1[$ResultAll[$i]["CoaTree"]][$ResultAll[$i]["CoaNode"]]["Out"] += $ResultAll[$i]["VEAmount"];
						
						if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
						else $COAAMOUNT3[$keyssn]["_count"]++; 
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["VNumberPlate"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["VDSSN"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["VDName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["VDSirname"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["VNumberPlate"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["VEDescription"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'A';
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = 0;
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = $ResultAll[$i]["VEAmount"];
						$COAAMOUNT3COUNT++;
					}
					$i++;
				}
			}
			else if($xtype == 'B')
			{
				$i = 0;
				while($i < $ResultAll[0]["_count"])
				{
					if($ResultAll[$i]["OIncome"] == 1 )
					{
						$keyssn = "";
						$keyssn .= $ResultAll[$i]["OrganizationName"];
						if($keyssn == "")$keyssn = "Belirsiz";
							
						$COAAMOUNT1[$ResultAll[$i]["CoaTree"]][$ResultAll[$i]["CoaNode"]]["In"] += $ResultAll[$i]["OAmount"];

						if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
						else $COAAMOUNT3[$keyssn]["_count"]++; 
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["OrganizationName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["ORoute"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["OCRName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["OCRSirname"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["OrganizationName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["ODescription"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'B';
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["OAmount"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = 0;
						$COAAMOUNT3COUNT++;
					}
					else if($ResultAll[$i]["OIncome"] == 0 )
					{
						$keyssn = "";
						$keyssn .= $ResultAll[$i]["OrganizationName"];
						if($keyssn == "")$keyssn = "Belirsiz";
						
						$COAAMOUNT1[$ResultAll[$i]["CoaTree"]][$ResultAll[$i]["CoaNode"]]["Out"] += $ResultAll[$i]["OAmount"];

						if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
						else $COAAMOUNT3[$keyssn]["_count"]++; 
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["OrganizationName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["ORoute"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["OCRName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["OCRSirname"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["OrganizationName"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["ODescription"];
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'B';
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = 0;
						$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = $ResultAll[$i]["OAmount"];
						$COAAMOUNT3COUNT++;
					}
					$i++;
				}
			}
			else if($xtype == 'C')
			{
				$i = 0;
				while($i < $ResultAll[0]["_count"])
				{
					if($ResultAll[$i]["Tree"] == "")$tn = 0;
					else $tn = $ResultAll[$i]["Tree"];
					if($ResultAll[$i]["Node"] == "")$nn = 0;
					else $nn = $ResultAll[$i]["Node"];
					
					if($ResultAll[$i]["PCancel"] == 0 && $ResultAll[$i]["PCheck"] == 0)
					{
						$COAAMOUNT1[$tn][$nn]["In"] += $ResultAll[$i]["PPayment"];
						$COAAMOUNT1[$tn][$nn]["Out"] += 0;
						if($xdetail == 0)
						{
							;
						}
						else if($xdetail == 1)
						{
							$keyssn = "";
							$keyssn .= $ResultAll[$i]["PName"]." ".$ResultAll[$i]["PSirname"];
							if($keyssn == "")$keyssn = "Belirsiz";
							
							if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
							else $COAAMOUNT3[$keyssn]["_count"]++; 
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["RName"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["RSirname"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["PName"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["PSirname"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["ID"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["PDescription"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'C';
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["PPayment"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = 0;
							$COAAMOUNT3COUNT++;
						}
					}
					else if($ResultAll[$i]["PCancel"] == 0 && $ResultAll[$i]["PCheck"] == 1)
					{
						$COAAMOUNT1[$tn][$nn]["In"] += $ResultAll[$i]["PPayment"];
						$COAAMOUNT1[$tn][$nn]["Out"] += $ResultAll[$i]["PAmount"];
						if($xdetail == 0)
						{
							;
						}
						else if($xdetail == 1)
						{
							$keyssn = "";
							$keyssn .= $ResultAll[$i]["PName"]." ".$ResultAll[$i]["PSirname"];
							if($keyssn == "")$keyssn = "Belirsiz";
							
							if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
							else $COAAMOUNT3[$keyssn]["_count"]++;
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["RName"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["RSirname"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["PName"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["PSirname"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["ID"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["PDescription"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'C';
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["PPayment"];
							$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = $ResultAll[$i]["PAmount"];
							$COAAMOUNT3COUNT++;
						}
					}
					else if($ResultAll[$i]["PCancel"] == 1 && $ResultAll[$i]["PCheck"] == 0)
					{
						if($ResultAll[$i]["PAmount"] <= $ResultAll[$i]["PPayment"])
						{
							$COAAMOUNT1[$tn][$nn]["In"] += ($ResultAll[$i]["PAmount"]);
							$COAAMOUNT1[$tn][$nn]["Out"] += ($ResultAll[$i]["PAmount"]);
							if($xdetail == 0)
							{
								;
							}
							else if($xdetail == 1)
							{
								$keyssn = "";
								$keyssn .= $ResultAll[$i]["PName"]." ".$ResultAll[$i]["PSirname"];
								if($keyssn == "")$keyssn = "Belirsiz";
								
								if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
								else $COAAMOUNT3[$keyssn]["_count"]++;
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["RName"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["RSirname"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["PName"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["PSirname"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["ID"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["PDescription"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'C';
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["PAmount"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = $ResultAll[$i]["PAmount"];
								$COAAMOUNT3COUNT++;
							}
						}
						else if($ResultAll[$i]["PAmount"] > $ResultAll[$i]["PPayment"])
						{
							$COAAMOUNT1[$tn][$nn]["In"] += $ResultAll[$i]["PPayment"];
							$COAAMOUNT1[$tn][$nn]["Out"] += $ResultAll[$i]["PAmount"];
							if($xdetail == 0)
							{
								;
							}
							else if($xdetail == 1)
							{
								$keyssn = "";
								$keyssn .= $ResultAll[$i]["PName"]." ".$ResultAll[$i]["PSirname"];
								if($keyssn == "")$keyssn = "Belirsiz";
								
								if($COAAMOUNT3[$keyssn]["_count"] == "")$COAAMOUNT3[$keyssn]["_count"] = 1;
								else $COAAMOUNT3[$keyssn]["_count"]++;
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Name"] = $ResultAll[$i]["RName"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Sirname"] = $ResultAll[$i]["RSirname"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PName"] = $ResultAll[$i]["PName"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["PSirname"] = $ResultAll[$i]["PSirname"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Reference"] = $ResultAll[$i]["ID"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Description"] = $ResultAll[$i]["PDescription"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Type"] = 'C';
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["In"] = $ResultAll[$i]["PPayment"];
								$COAAMOUNT3[$keyssn]["Record"][$COAAMOUNT3[$keyssn]["_count"]]["Out"] = $ResultAll[$i]["PAmount"];
								$COAAMOUNT3COUNT++;
							}
						}
						
					}
					$i++;
				}
			}
			
			$cs += ($ce);
			}

			//r
				$temp = $COAAMOUNT1;
				foreach($temp as $key => $value)
				{
					$query = "select * from `Transport_COA` where (Node='".$key."' OR Node='".(-1)*$key."')";
					$Result1 = FetchDb($query);
					if(isset($Result1["Name"]))$treename = $Result1["Name"]; else $treename = '';
					$temp2 = $value;
					foreach($temp2 as $key1 => $value1)
					{
						$query = "select * from `Transport_COA` where (Node='".$key1."')";
						$Result2 = FetchDb($query);
						if(isset($Result2["Name"]))$nodename = $Result2["Name"]; else $nodename = '';
						if(isset($Result2["Number"]))$nodenumber = $Result2["Number"]; else $nodenumber = '';
						if($nodename != "" && $treename != "")
						{
							if($value1["In"] > $value1["Out"])
							{
								if($COAAMOUNT1[$key][$key1]["Out"] == "")$COAAMOUNT1[$key][$key1]["Out"] = 0;
								$COAAMOUNT1[$key][$key1]["ExIn"] = ($COAAMOUNT1[$key][$key1]["In"]-$COAAMOUNT1[$key][$key1]["Out"]);
								$COAAMOUNT1[$key][$key1]["ExOut"] = 0;
							}
							else
							{
								if($COAAMOUNT1[$key][$key1]["In"] == "")$COAAMOUNT1[$key][$key1]["In"] = 0;
								$COAAMOUNT1[$key][$key1]["ExOut"] = ($COAAMOUNT1[$key][$key1]["Out"]-$COAAMOUNT1[$key][$key1]["In"]);
								$COAAMOUNT1[$key][$key1]["ExIn"] = 0;
							}
							$COAAMOUNT1[$key][$key1]["TreeName"] = $treename;
							$COAAMOUNT1[$key][$key1]["NodeName"] = $nodename;
							$COAAMOUNT1[$key][$key1]["NodeNumber"] = $nodenumber;
							$COAAMOUNT1[$key][$key1]["CoaNode"] = $key1;
						}
						else if($key == 0 && $key1 == 0)
						{
							;
						}
						else
						{
							$COAAMOUNT1[0][0]["In"] += $COAAMOUNT1[$key][$key1]["In"];
							$COAAMOUNT1[0][0]["Out"] += $COAAMOUNT1[$key][$key1]["Out"];
							unset($COAAMOUNT1[$key][$key1]["In"]);
							unset($COAAMOUNT1[$key][$key1]["Out"]);
						}
					}
				}

				if($COAAMOUNT1[0][0]["In"] > $COAAMOUNT1[0][0]["Out"])
				{
					$COAAMOUNT1[0][0]["ExIn"] = ($COAAMOUNT1[0][0]["In"]-$COAAMOUNT1[0][0]["Out"]);
					$COAAMOUNT1[0][0]["ExOut"] = 0;
				}
				else
				{
					$COAAMOUNT1[0][0]["ExOut"] = ($COAAMOUNT1[0][0]["Out"]-$COAAMOUNT1[0][0]["In"]);
					$COAAMOUNT1[0][0]["ExIn"] = 0;
				}
				
				$COAAMOUNT1[0][0]["TreeName"] = "Belirsiz";
				$COAAMOUNT1[0][0]["NodeName"] = "Belirsiz";
				$COAAMOUNT1[0][0]["NodeNumber"] = 0;
				$COAAMOUNT1[0][0]["CoaNode"] = 0;
			//r
				
				if($datetext != "")
				{
					$COAAMOUNT2["DateText"] = $datetext;
				}
				else
				{
					$COAAMOUNT2["DateText"] = "";
				}
				
				if($schematext != "")
				{
					$COAAMOUNT2["SchemaText"] = $schematext;
				}
				else
				{
					$COAAMOUNT2["ShemaText"] = "";
				}
				
				if($coatext != "")
				{
					$COAAMOUNT2["CoaText"] = $coatext;
				}
				else
				{
					$COAAMOUNT2["CoaText"] = "";
				}
				
				if(isset($wheretext) && $wheretext != "")
				{
					$COAAMOUNT2["WhereText"] = $wheretext;
				}
				else
				{
					$COAAMOUNT2["WhereText"] = "";
				}
				 
				$COAAMOUNT2["Result"] = 1;
				$COAAMOUNT2["RowCount"] = $COAAMOUNT3COUNT; 
				$R["COA"] = $COAAMOUNT1;
				$R["COATEXT"] = $COAAMOUNT2;
				if(isset($COAAMOUNT3))$R["COAROW"] = $COAAMOUNT3;
			
		}
		else 
		{
			$COAAMOUNT2["Result"] = 0;
			$COAAMOUNT2["RowCount"] = $COAAMOUNT3COUNT;
			$R["COA"] = NULL;
			$R["COATEXT"] = $COAAMOUNT2;
		}
		return $R;
}

function encodeBarcode($urlapp = 3, $urllang = 'tr', $filetype = 'html', $recordtype = 10, $rand = 0, $idr1 = 0, $idr2 = 0)
{
	$lang["us"] = "0001";
	$lang["de"] = "0049";
	$lang["en"] = "0044";
	$lang["tr"] = "0090";
	$lang["nl"] = "0031";
	$lang["fr"] = "0033";
	$lang["es"] = "0034";
	$lang["il"] = "0972";
	$lang["it"] = "0039";
	$lang["jp"] = "0081";
	$lang["ru"] = "0007";
	$lang["cn"] = "0086";
	$lang["bg"] = "0359";
	$lang["gr"] = "0030";
	$lang["kr"] = "0082";
	$lang["pt"] = "0351";
	$lang["ur"] = "0966";

	$file["html"]	= "1";
	$file["pdf"]	= "2";
	$file["print"]	= "3";
	$file["text"]	= "4";
	$file["excel"]	= "5";
	$file["rss"]	= "6";

	$app["website"]		= "1";
	$app["mtbf"]		= "2";
	$app["transport"]	= "3";
	$app["news"]		= "4";
	
	$record["A"] = "10";
	$record["ATA+"] = "11";
	$record["ATE-"] = "12";
	$record["AMA+"] = "13";
	$record["AMA-"] = "14";
	$record["AFA+"] = "15";
	$record["A+"] = "16";
	$record["A-"] = "17";
	$record["B"] = "20";
	$record["BTA+"] = "21";
	$record["BTE-"] = "22";
	$record["BMA+"] = "23";
	$record["BMA-"] = "24";
	$record["BFA+"] = "25";
	$record["B+"] = "26";
	$record["B-"] = "27";
	$record["C"] = "30";
	$record["CTA+"] = "31";
	$record["CTE-"] = "32";
	$record["CMA+"] = "33";
	$record["CMA-"] = "34";
	$record["CFA+"] = "35";
	$record["C+"] = "36";
	$record["C-"] = "37";
	
	$rand = 0 + intval($rand);
	
	if($app[$urlapp] != "")$code["Application"] = $app[$urlapp];
	else $code["Application"] = "3";
	if($lang[$urllang] != "")$code["Language"] = $lang[$urllang];
	else $code["Language"] = "0090";
	if($file[$filetype] != "")$code["FileType"] = $file[$filetype];
	else $code["FileType"] = "1";
	if($record[$recordtype] != "")$code["RecordType"] = $record[$recordtype];
	else $code["RecordType"] = "10";
	
	$code["Random"] = rand(1000,9999);
	
	if($recordtype == "A" && $rand <= 999)
	{
		$sql = "update `Transport_VehicleExpense` set VEType = '".$code["Random"]."' where ID='".$idr2."' AND VehicleID='".$idr1."'";
		ConnectDb();
		QueryDb($sql);
	}
	else if($recordtype == "B" && $rand <= 999)
	{
		$sql = "update `Transport_OrganizationExpense` set OType = '".$code["Random"]."' where ID='".$idr2."' AND OrganizationID='".$idr1."'";
		ConnectDb();
		QueryDb($sql);
	}
	else if($recordtype == "C" && $rand <= 999)
	{
		$sql = "update `Transport_Payment` set CTRL = '".$code["Random"]."' where ID='".$idr2."' AND PassengerID='".$idr1."'";
		ConnectDb();
		QueryDb($sql);
	}
	else
	{
		if($rand > 999 && $rand < 10000);
		else $rand = "0000";
		$code["Random"] == "".$rand."";
	}
	
	$idr1 .= "";
	$idr2 .= "";
	$code["RID1"] = str_pad($idr1, 9, "0", STR_PAD_LEFT);
	$code["RID2"] = str_pad($idr2, 9, "0", STR_PAD_LEFT);
	
	return $code["Application"].$code["Language"].$code["FileType"].$code["RecordType"].$code["Random"].$code["RID1"].$code["RID2"];
}

function decodeBarcode($value)
{
	$url["Application"]	= "";
	$url["Language"]	= "";
	$url["FileType"]	= "";
	$url["RecordType"]	= "";
	$url["Random"]		= "";
	$url["RID1"]		= "";
	$url["RID2"]		= "";
	
	$lang[1]	= "us";
	$lang[49]	= "de";
	$lang[44]	= "en";
	$lang[90]	= "tr";
	$lang[31]	= "nl";
	$lang[33]	= "fr";
	$lang[34]	= "es";
	$lang[972]	= "il";
	$lang[39]	= "it";
	$lang[81]	= "jp";
	$lang[7]	= "ru";
	$lang[86]	= "cn";
	$lang[359]	= "bg";
	$lang[30]	= "gr";
	$lang[82]	= "kr";
	$lang[351]	= "pt";
	$lang[966]	= "ur";

	$filetype[1] = "html";
	$filetype[2] = "pdf";
	$filetype[3] = "print";
	$filetype[4] = "text";
	$filetype[5] = "excel";
	$filetype[6] = "rss";

	$app[1] = "website";
	$app[2] = "mtbf";
	$app[3] = "transport";
	$app[4] = "news";
	
	$recordtype[10] = "A";
	$recordtype[11] = "ATA+";
	$recordtype[12] = "ATE-";
	$recordtype[13] = "AMA+";
	$recordtype[14] = "AMA-";
	$recordtype[15] = "AFA+";
	$recordtype[16] = "A+";
	$recordtype[17] = "A-";
	$recordtype[20] = "B";
	$recordtype[21] = "BTA+";
	$recordtype[22] = "BTE-";
	$recordtype[23] = "BMA+";
	$recordtype[24] = "BMA-";
	$recordtype[25] = "BFA+";
	$recordtype[26] = "B+";
	$recordtype[27] = "B-";
	$recordtype[30] = "C";
	$recordtype[31] = "CTA+";
	$recordtype[32] = "CTE-";
	$recordtype[33] = "CMA+";
	$recordtype[34] = "CMA-";
	$recordtype[35] = "CFA+";
	$recordtype[36] = "C+";
	$recordtype[37] = "C-";

	$temp = (int)substr($value, 0, 1)+0;
	if($app[$temp] != "")$url["Application"] = $app[$temp];
	else $url["Application"] = "website";
	$temp = (int)substr($value, 1, 4)+0;
	if($lang[$temp] != "")$url["Language"] = $lang[$temp];
	else $url["Language"] = "tr";
	$temp = (int)substr($value, 5, 1)+0;
	if($filetype[$temp] != "")$url["FileType"] = $filetype[$temp];
	else $url["FileType"] = "html";
	$temp = (int)substr($value, 6, 2)+0;
	if($recordtype[$temp] != "")$url["RecordType"] = $recordtype[$temp];
	else $url["RecordType"] = "A";
	$temp = (int)substr($value, 8, 4)+0;
	if($temp != "")$url["Random"] = $temp;
	else $url["Random"] = "0";
	$temp = (int)substr($value, 12, 9)+0;
	if($temp != 0)$url["RID1"] = $temp;
	else $url["RID1"] = "000000000";
	$temp = (int)substr($value, 21, 9)+0;
	if($temp != 0)$url["RID2"] = $temp;
	else $url["RID2"] = "000000000";
		
	if($url["RecordType"] == "A")
	{
		ConnectDb();
		$sql = "select * from `Transport_VehicleExpense` where ID='".$url["RID2"]."' AND VehicleID='".$url["RID1"]."' AND VEType='".$url["Random"]."'";
		$result = FetchDb($sql);
		$sql2 = "select * from `Transport_Vehicle` where ID='".$url["RID1"]."'";
		$result2 = FetchDb($sql2);
	}
	else if($url["RecordType"] == "B")
	{
		ConnectDb();
		$sql = "select * from `Transport_OrganizationExpense` where ID='".$url["RID2"]."' AND OrganizationID='".$url["RID1"]."' AND OType='".$url["Random"]."'";
		$result = FetchDb($sql);
		$sql2 = "select * from `Transport_Organization` where ID='".$url["RID1"]."'";
		$result2 = FetchDb($sql2);
	}
	else if($url["RecordType"] == "C")
	{
		ConnectDb();
		$sql = "select *  from `Transport_Payment` where ID='".$url["RID2"]."' AND PassengerID='".$url["RID1"]."' AND CTRL='".$url["Random"]."'";
		$result = FetchDb($sql);
		$sql2 = "select *  from `Transport_Passenger` where ID='".$url["RID1"]."'";
		$result2 = FetchDb($sql2);
	}
	
	if($result2["ID"] > 0)
	{
		$sql3 = "select * from Mtbf_User where UID='".$result2["ORGID"]."' AND ORGID='".$result2["ORGID"]."'";
		$result3 = FetchDb($sql3);
		$url["Result3"] = $result3["UCOMPANY"]."<br/>".$result3["CompanyAddress"]." <br/>Tel: ".$result3["CompanyTelephone"]." <br/>Faks: ".$result3["CompanyFaxs"]." <br/>".$result3["CompanyTaxsPlace"]." : ".$result3["CompanyTaxsNo"];
	}
	
	$url["Result2"] = $result;
	$url["Result1"] = $result2;
	
	return $url;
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
