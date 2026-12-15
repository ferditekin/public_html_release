<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	use PHPMailer\PHPMailer\SMTP;
	require 'phpmailer/vendor/autoload.php';
	
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

$mysqli = new mysqli();

function ConnectDb()
{
	global $HOST, $DB, $PASS, $USER, $mysqli;
	require_once("config.db.php");

	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	try
	{
		$mysqli = new mysqli($HOST, $USER, $PASS, $DB);
		$mysqli->set_charset('utf8mb4');
	}
	catch (mysqli_sql_exception $e)
	{
		error_log($e->getMessage());
		die('Database connection failed.');
	}

}

function CloseDb()
{
	global $mysqli;
	ConnectDb();
	return $mysqli->close();
}

function QueryDb($querystring)
{
	global $mysqli;
	ConnectDb();
	return $mysqli->query($querystring);
}

function FetchDb($querystring)
{
	global $mysqli;
	ConnectDb();
	$result = $mysqli->query($querystring);
	return $result->fetch_object();
}

function FetchDbl($querystring)
{
	global $mysqli;
	ConnectDb();
	$result = $mysqli->query($querystring);
	return $result->fetch_object();
}

function FetchDb2($querystring)
{
    global $mysqli;
    ConnectDb();
    $Result = $mysqli->query($querystring);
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
	global $LINK, $_LANG, $mysqli;
	ConnectDB();
	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';

	if($ComboBoxName == "userlevel")
	{ 
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'>";
		while($row = $Result->fetch_object())
		{ 
			if( $Default == $row->{$ValueField} )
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
			$temprow = $row->{$ValueField};
			$lenght = strlen($temprow);
			if($lenght > 30)$temprow = utf8_substr($temprow, 0, 30)."...";
			if($Default == $row->{$ValueField})
			{
				print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected='selected' >".$temprow."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
			}
		};
		print "\n\t</select>\n";
	}
}

function ListBox($ListQuery, $ListBoxName, $Default, $ValueField, $LabelField)
{
	global $LINK, $_LANG;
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
				print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected='selected'>".$temprow."</option>";
			}
			else
			{
				print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
			}
		};
		print "\n\t</select>\n";
	}
}

function ComboBoxList3($ComboQuery, $ComboBoxName, $Default, $FirstValueText, $ValueField, $LabelField, $Class="", $Lenght=30)
{
	global $_SESSION, $mysqli;
	ConnectDB();

	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';
		if($Class != "") $buttonclass = "class='".$Class."'";
	else $buttonclass = "";
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."' ".$buttonclass.">";
	if($Default == "") print "\n\t\t<option value=\"\" selected='selected' >".$FirstValueText."</option>";
	else print "\n\t\t<option value=\"\">".$FirstValueText."</option>";
	
	
	while($row3 = $Result->fetch_object())
	{
		$temprow = $row3->{$LabelField};
		$lenght = strlen($temprow);
		if($lenght > $Lenght)$temprow = utf8_substr($temprow, 0, $Lenght)."...";	
		if($Default == $row3->{$ValueField})
		{
			print "\n\t\t<option value='".$row3->{$ValueField}."' selected='selected'>".$temprow."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row3->{$ValueField}."'>".$temprow."</option>";
		}
	};
	
	print "\n\t</select>\n";
}

function ReportComboBoxList($ComboQuery, $ComboBoxName, $Default, $ValueField, $LabelField)
{
	global $mysqli;
	ConnectDB();

	$Result = QueryDb($ComboQuery);
	if(!isset($Default)) $Default='0';
		print "\n\t<select name='".$ComboBoxName."' id='".$ComboBoxName."'>";
	while($row = $Result->fetch_object())
	{
		if($Default == $row->{$ValueField})
		{
			print "\n\t\t<option value=\"".$row->{$ValueField}."\" selected='selected' >".$row->{$LabelField}."</option>";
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
	global $mysqli;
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
			print "\n\t\t<option value='".$row->{$ValueField}."' selected='selected'>".$temprow."</option>";
		}
		else
		{
			print "\n\t\t<option value='".$row->{$ValueField}."'>".$temprow."</option>";
		}
	};
	print "\n\t</select>\n";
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

function  GetTreeUserID($TreeNameNumber)
{
	global $_SESSION, $mysqli;
	ConnectDb();

	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_User where UID='".$R1["User"]."'";
		$R2 = FetchDb($str);
		
		if($R2->ORGID == $_SESSION["ORGID"])
		{
			return $R2->UID;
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

function SystemInvoiceView($STBName)
{
  	global $_SESSION, $_GET, $_LANG, $_POST, $template, $HOSTNAME, $URLPE, $HOST, $DB, $PASS, $USER, $mysqli;
	ConnectDb();

	if(isset($_POST["search"]))
	{
		if($_POST["search"] == "")
		{
			$_SESSION["SEARCH"] = "";
			unset($_SESSION["SEARCH"]);
		}
		else
		{
			$_SESSION["SEARCH"] = $_POST["search"];
		}
	}
	else
	{
		;
	}

  	if(isset($_SESSION["SEARCH"]))
	{
		if($_SESSION["SEARCH"] == "")
		{
			unset($_SESSION["SEARCH"]);
			$wheresearch = "";
		}
		else
		{
			$ctrldate = ConvertHtmlToMysqlDate($_SESSION["SEARCH"]);
			$ctrldater = ConvertMysqlTodmY($ctrldate);
			$ctrldater["Y"] = $ctrldater["Y"]+0;
			$ctrldater["d"] = $ctrldater["d"]+0;
			$ctrldater["m"] = $ctrldater["m"]+0;			
			if($ctrldater["d"] >= 1 && $ctrldater["d"] <= 31 && $ctrldater["m"] <= 12 && $ctrldater["m"] >= 1)
			{ 
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == "1")$wheresearch = " AND INVFaturaTarihi = '".$ctrldate."'";
					else if($_SESSION["DATEORDER"] == "2")$wheresearch = " AND INVFaturaOnayTarihi = '".$ctrldate."'";
					else if($_SESSION["DATEORDER"] == "3")$wheresearch = " AND (INVUcusTarihi = '".$ctrldate."' OR INVMusteriCikisTarihi = '".$ctrldate."')";
				}
				else
				{ 
					$wheresearch = " AND INVFaturaTarihi = '".$ctrldate."'";
				}
			}
			else
			{
				$wheresearch = " AND (INVMusteriAdi like '%".$_SESSION["SEARCH"]."%' OR INVNo like '%".$_SESSION["SEARCH"]."%' OR INVUcusTerminali like '%".$_SESSION["SEARCH"]."%')";
			}
		}
	}
	else
	{
		$wheresearch = "";
	}

	if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != '')$str = "select ORGID, OrgLastTime from Refund_User where (UID ='".$_SESSION["USRID"]."')";
	else $str = '';

  	if($str != '' )$LastResult1 = FetchDb($str);

  	if(isset($LastResult1->ORGID) && $LastResult1->ORGID != '')
  	{ 
  		$str = "select ORGID, OrgLastTime from Refund_User where (UID ='".$LastResult1->ORGID."')";
  		$LastResult2 = FetchDb($str);
  		
  		if($LastResult2->ORGID)
  		{ 
  			$lastdate = ConvertMysqlTodmY($LastResult2->OrgLastTime);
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
  		print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2->OrgLastTime,".")." tarihinde kapanmıştır.</h1>";
  	}
  	else
  	{
  	  	if($uyari == 1)
  		{
  			print "<h1>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2->OrgLastTime,".")." tarihinde kapanacaktır.</h1>";
  		}

		if(isset($_SESSION["USRID"]))$usrid_temp = $_SESSION["USRID"];
		$usrid_temp = "";

	  	$str = "select COUNT(*) as LAST from Refund_INV where (INVUID ='".$usrid_temp."')";
		$Row = FetchDb($str);

		$str = "select * from Refund_INV where (INVUID ='".$usrid_temp."')";
		$Row2 = FetchDb($str);		

		echo '
				<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>
				<fieldset>
	              <legend><strong><img src="'.$HOSTNAME.$template.'tree_component_white.gif" width="16" height="16" title="Fatura Listesi" alt="Fatura Listesi" style="margin: 0 auto; border: 0px;" /> Fatura Listesi</strong></legend>';

		if($Row->LAST <= 0)
		{
			print "Fatura listesi boş. Yeni fatura eklemek için Refund -> Fatura -> Fatura Ekle bölümüne gidiniz.";
		}
		else
		{
			if(isset($_GET["CHECK"]))
			{
				$getcheck = "&CHECK=OK";
				$wherecheck = " AND INVCTRL9>'0'";
			}
			else
			{
				$getcheck = "";
				$wherecheck = " AND INVCTRL9='0'";
			}
			
			/*
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$xorFOCUS = $xorCrypt->encrypt($Row2[$i]["UID"]);
			*/

			$xorCrypt = $Row2->UID;
			$xorFOCUS = $xorCrypt;
			$str = "select COUNT(*) as LAST from Refund_INV where (INVCTRL10='0' AND INVUID ='".$_SESSION["USRID"]."' $wherecheck ".$wheresearch.") ";
			$ResultCount = FetchDb($str);

			if($ResultCount->LAST > 0)
			{				
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == "1")$dateorder = "INVFaturaTarihi";
					else if($_SESSION["DATEORDER"] == "2")$dateorder = "INVFaturaOnayTarihi";
					else if($_SESSION["DATEORDER"] == "3")$dateorder = "INVUcusTarihi";
				}
				else
				{
					$dateorder = "INVFaturaTarihi";
				}

				$str = "select INVID, INVNo, INVMusteriAdi, INVFaturaTarihi, INVFaturaSaati, INVFaturaOnayTarihi, INVUcusTarihi, INVUcusSaati, INVUcusTerminali, INVCTRL1, INVCTRL2, INVCTRL3, INVCTRL4, INVCTRL5, INVCTRL6, INVCTRL7, INVCTRL8, INVCTRL9, INVCTRL10, INVHATSayac, INVHATRenk from Refund_INV where (INVCTRL10='0' AND INVUID ='".$_SESSION["USRID"]."' $wherecheck ".$wheresearch.") order by ".$dateorder." DESC";
				$Result = QueryDb($str);

				print "<table width='100%' border='1' cellpadding='0' cellspacing='0'>";
				print "<tr align='center'>";
				print "<th class='tdtree2'>Fatura No</th>";
				print "<th class='tdtree2'>Adı Soyadı</th>";
				print "<th class='tdtree2'>";
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == 1)
					{
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>F a t u r a</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 2)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>O n a y</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 3)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>U ç u ş</a>";
					}
					else
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
				}
				else
				{
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
				}

				print "</th>";
				print "<th class='tdtree2'>-</th>";
				print "<th class='tdtree2'>+</th>";
				print "<th class='tdtree2'>*</th>";
				print "<th class='tdtree2'>X</th>";
				print "<th class='tdtree2'>1</th>";
				print "<th class='tdtree2'>2</th>";
				print "<th class='tdtree2'>3</th>";
				print "<th class='tdtree2'>4</th>";
				print "<th class='tdtree2'>5</th>";
				print "<th class='tdtree2'>Bekleme</th>";
				print "<th class='tdtree2'>Hata</th>";
				print "<th class='tdtree2'>İade</th>";
				print "<th class='tdtree2'>Onay</th>";
				print "<th class='tdtree2'>Arşiv</th>";
				print "</tr>";
				$satirsayisi = 0;

				$Result = QueryDb($str);

				while($Row = $Result->fetch_object())
				{ 
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xorINVID = $xorCrypt->encrypt($Row["INVID"]);
					*/

					$xorCrypt = $Row->INVID;
					$xorINVID = $xorCrypt;

					if($Row->INVCTRL1 == 0 && $Row->INVCTRL2 == 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP1=1&amp;TREEVIEW=OK".$getcheck."' title='Bayi İmzası At'><strong>1</strong></a>";
						$linka2 = "";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;' title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						$deleteaa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;DELETE=OK'><img src='".$HOSTNAME.$template."layout_delete.gif' width='16' height='16' style='border: 0px;'  title='Sil : ".$Row->INVNo."' alt='Sil : ".$Row->INVNo."' /></a>";
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;'  title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						$musteriadia1 = $Row->INVMusteriAdi;
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 == 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&STEP0=1&amp;TREEVIEW=OK".$getcheck."' title='Bayi İmzası Kaldır'><strong>1</strong></a>";
						$linka2 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&STEP2=2&amp;TREEVIEW=OK".$getcheck."' title='Bayi Kaşesi At'><strong>2</strong></a>";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = ""; 
						$deleteaa1 = ""; 
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;'  title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi,"")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP0=1&amp;TREEVIEW=OK".$getcheck."' title='Bayi İmzasını ve Kaşesini Kaldır'><strong>1</strong></a>";
						$linka2 = "";
						$linka3 = "<strong>3</strong>";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = ""; 
						$deleteaa1 = ""; 
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;'  title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 > 0 && $Row->INVCTRL4 == 0)
					{
						$linka1 = ""; //"<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&ID=".$xorINVID."&STEP0=1&amp;TREEVIEW=OK'><strong>1</strong></a>";
						$linka2 = "";
						$linka3 = "";
						$linka4 = "<strong>4</strong>";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						if($Row->INVCTRL7 && !$Row->INVCTRL9 && !$Row->INVCTRL10)$edita1 = "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;'  title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						else $edita1 = "";
						$deleteaa1 = "";
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;VIEW2=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;'  title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, "")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 > 0 && $Row->INVCTRL4 > 0 && $Row->INVCTRL5 == 0)
					{
						$linka1 = "";
						$linka2 = "";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "<strong>5</strong>";
						if($Row->INVCTRL6 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka6 = "";
							}
							else 
							{
								$linka6 = "";
							}
						}
						else
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka6 = "<img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Beklemeli : ".$Row->INVNo."' alt='Beklemeli : ".$Row->INVNo."' />";
							}
							else 
							{
								$linka6 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;'  title='Bekleme Onaylı : ".$Row->INVNo."' alt='Bekleme Onaylı : ".$Row->INVNo."' />";
							}
						}
						if($Row->INVCTRL7 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka7 = "";
							}
							else
							{
								$linka7 = "";
							}
						}
						else 
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka7 = "<img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;'  title='Hatalı : ".$Row->INVNo."' alt='Hatalı : ".$Row->INVNo."' />";
							}
							else
							{
								$linka7 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;'  title='Hata Onaylı : ".$Row->INVNo."' alt='Hata Onaylı : ".$Row->INVNo."' />";
							}
						}
						if($Row->INVCTRL8 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka8 = "";
							}
							else
							{
								$linka8 = "";
							}
						}
						else 
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)
							{
								$linka8 = "<img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;'  title='İadeli : ".$Row->INVNo."' alt='İadeli : ".$Row->INVNo."' />";
							}
							else
							{
								$linka8 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;'  title='İade Onaylı : ".$Row->INVNo."' alt='İade Onaylı : ".$Row->INVNo."' />";
							}
						}
						if($Row->INVCTRL9 == 0)
						{
							if($Row->INVCTRL10 == 0)
							{
								$linka9 = "";
							}
							else
							{
								$linka9 = "";
							}
						}
						else 
						{
							if($Row->INVCTRL10 == 0)
							{
								if($Row->INVCTRL8 && $Row->INVCTRL7 && $Row->INVCTRL6)
								{
									$linka9 = "<img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Problemli Onaylandı : ".$Row->INVNo."' alt='Problemli Onaylandı : ".$Row->INVNo."' />";
								}
								else
								{
									$linka9 = "<img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Sorunsuz Onaylandı : ".$Row->INVNo."' alt='Sorunsuz Onaylandı : ".$Row->INVNo."' />";
								}
							}
							else
							{
								if($Row->INVCTRL8 && $Row->INVCTRL7 && $Row->INVCTRL6)
								{
									$linka9 = "<img src='".$HOSTNAME.$template."16-em-check-grey.gif' width='16' height='16' style='border: 0px;' title='Problemli Onaylandı ve Arşivlendi : ".$Row->INVNo."' alt='Problemli Onaylandı ve Arşivlendi : ".$Row->INVNo."' />";
								}
								else
								{
									$linka9 = "<img src='".$HOSTNAME.$template."16-em-check-grey.gif' width='16' height='16' style='border: 0px;' title='Sorunsuz Onaylandı : ".$Row->INVNo."' alt='Sorunsuz Onaylandı Arşivlendi : ".$Row->INVNo."' />";
								}
							}
						}
						
						if($Row->INVCTRL10 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka10 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Arşiv : ".$Row->INVNo."' alt='Arşiv : ".$Row->INVNo."' />";
						}
						else
						{
							if($Row->INVCTRL10 == 0)$linka10 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&STEP10=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
						}
						
						if($Row->INVCTRL7 && !$Row->INVCTRL9 && !$Row->INVCTRL10)$edita1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;' title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						else $edita1 = "";
						$deleteaa1 = "";
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;ID=".$xorINVID."&amp;VIEW2=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					
					if($irenk % 2 == 0)
					{
						$styleclass = "td5";
						$irenk++;
					}
					else 
					{
						$styleclass = "td1";
						$irenk++;
					}
					
					if($Row->INVHATSayac > 0 AND $Row->INVCTRL3 > 0 AND $Row->INVCTRL9 == 0)
					{
						$heart1 = "<td align='left' style='background-color: ".$Row->INVHATRenk.";'><a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FAULTVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW3=OK'><img src='".$HOSTNAME.$template."16-heart-red.gif' width='16' height='16' style='border: 0px;' title='Fatura İçerik Hatası Göster ve Düzenle : ".$Row->INVNo."' alt='Fatura İçerik Hata Göster ve Düzenle : ".$Row->INVNo."' /></a>".$Row->INVHATSayac."</td>";
					}
					else if($Row->INVHATSayac > 0 AND $Row->INVCTRL9 > 0)
					{
						$heart1 = "<td align='left' style='background-color: ".$Row->INVHATRenk.";'><img src='".$HOSTNAME.$template."16-heart-red.gif' width='16' height='16' style='border: 0px;' title='Fatura İçeriği Hata Almış : ".$Row->INVNo."' alt='Fatura İçeriği Hata Almış : ".$Row->INVNo."' />".$Row->INVHATSayac.":</td>";
					}
					else if($Row->INVHATSayac == 0 AND $Row->INVCTRL9 > 0)
					{
						$heart1 = "<td align='left' style='background-color: ".$Row->INVHATRenk.";'><img src='".$HOSTNAME.$template."16-heart-green.gif' width='16' height='16' style='border: 0px;' title='Fatura İçerik Hatası Eklenmemiş : ".$Row->INVNo."' alt='Fatura İçerik Hatası Eklenmemiş : ".$Row->INVNo."' /></td>";
					}
					else if($Row->INVHATSayac == 0 AND $Row->INVCTRL3 > 0)
					{
						$heart1 = "<td align='left' style='background-color: ".$Row->INVHATRenk.";'><a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FAULTVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW3=OK'><img src='".$HOSTNAME.$template."16-heart-green.gif' width='16' height='16' style='border: 0px;' title='Fatura İçerik Hatası Göster ve Düzenle : ".$Row->INVNo."' alt='Fatura İçerik Hatası Göster ve Düzenle : ".$Row->INVNo."'  /></a></td>";
					}
					else $heart1 = "<td align='left'>"."<img src='".$HOSTNAME.$template."16-heart-yellow.gif' width='16' height='16' style='border: 0px;' title='Henüz İşlem Yapılmamış : ".$Row->INVNo."' alt='Henüz İşlem Yapılmamış : ".$Row->INVNo."' /></td>";
					
					print "<tr align='center' class='".$styleclass."'>";
					print "<td class='td2' align='left'>".$Row->INVNo."</td>";
					print "<td>".$musteriadia1."</td>";
					print "<td>".$faturaa1.$onaya1.$ucusa1.$terminala1."</td>";
					print "<td>".$deleteaa1."</td>";
					print "<td>".$edita1."</td>";
					print "<td>".$viewa1."</td>";
					print $heart1;
					print "<td>".$linka1."</td>";
					print "<td>".$linka2."</td>";
					print "<td>".$linka3."</td>";
					print "<td>".$linka4."</td>";
					print "<td>".$linka5."</td>";
					print "<td>".$linka6."</td>";
					print "<td>".$linka7."</td>";
					print "<td>".$linka8."</td>";
					print "<td>".$linka9."</td>";
					print "<td>".$linka10."</td>";
					print "</tr>";
					$satirsayisi++;
				}
				print "<tr><td class='td2' colspan='17'>Toplam kayıt sayısı: ".$satirsayisi."</td></tr>";
				print "</table>";
			}
			else print "Fatura listesi boş. Yeni fatura eklemek için Refund -> Fatura -> Fatura Ekle bölümüne gidiniz.";
			
		}
		echo '
	              </fieldset>
				</td></tr></table>';
  	}
}

function SystemInvoiceViewAll($UserID)
{
  	global $_SESSION, $_GET,  $_POST, $_LANG, $URLPE, $template, $HOSTNAME, $mysqli;
  	ConnectDb();

	if(isset($_POST["search"]))
	{
		if($_POST["search"] == "")
		{
			$_SESSION["SEARCH"] = "";
			unset($_SESSION["SEARCH"]);
		}
		else
		{
			$_SESSION["SEARCH"] = $_POST["search"];
		}
	}
	else
	{
		;
	}
  	
  	if(isset($_SESSION["SEARCH"]))
	{
		if($_SESSION["SEARCH"] == "")
		{
			unset($_SESSION["SEARCH"]);
			$wheresearch = "";
		}
		else
		{
			if(strlen($_SESSION["SEARCH"]) == 10)
			{
				$ctrldate = ConvertHtmlToMysqlDate($_SESSION["SEARCH"]);
				$ctrldater = ConvertMysqlTodmY($ctrldate);
				$ctrldater["Y"] = $ctrldater["Y"]+0;
				$ctrldater["d"] = $ctrldater["d"]+0;
				$ctrldater["m"] = $ctrldater["m"]+0;
			}
			else
			{
				$ctrldate = $_SESSION["SEARCH"];

				$ctrldater["Y"] = 0;
				$ctrldater["d"] = 0;
				$ctrldater["m"] = 0;				
			}

			if( ($ctrldater["d"] >= 1) && ($ctrldater["d"] <= 31) && ($ctrldater["m"] >= 1) && ($ctrldater["m"] <= 12) && ($ctrldater["Y"] >= 1000) && ($ctrldater["Y"] <= 3000) )
			{
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == "1")$wheresearch = " AND INVFaturaTarihi = '".$ctrldate."'";
					else if($_SESSION["DATEORDER"] == "2")$wheresearch = " AND INVFaturaOnayTarihi = '".$ctrldate."'";
					else if($_SESSION["DATEORDER"] == "3")$wheresearch = " AND (INVUcusTarihi = '".$ctrldate."' OR INVMusteriCikisTarihi = '".$ctrldate."')";
				}
				else
				{
					$wheresearch = " AND INVFaturaTarihi = '".$ctrldate."'";
				}
			}
			else
			{
				$wheresearch = " AND (INVMusteriAdi like '%".$_SESSION["SEARCH"]."%' OR INVNo like '%".$_SESSION["SEARCH"]."%' OR INVUcusTerminali like '%".$_SESSION["SEARCH"]."%')";
			}
		}
	}
	else
	{
		$wheresearch = "";
	}
  	
  	$str = "select ORGID, OrgLastTime from Refund_User where (UID ='".$_SESSION["USRID"]."')";
  	$LastResult1 = FetchDb($str);

  	if($LastResult1->ORGID)
  	{ 
  		$str = "select ORGID, OrgLastTime from Refund_User where (UID ='".$LastResult1->ORGID."')";
  		$LastResult2 = FetchDb($str);
  		
  		if($LastResult2->ORGID)
  		{ 
  			$lastdate = ConvertMysqlTodmY($LastResult2->OrgLastTime);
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
  		print "<h2>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2->OrgLastTime,".")." tarihinde kapanmıştır.</h2>";
  	}
  	else
  	{ 
		/*
  	  	$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$UserID);
		$xorFOCUSIN = $xorCrypt->decrypt($MID);
		$UserID = $xorFOCUSIN;
		*/

  	  	$xorCrypt = $UserID;
		$MID = $xorCrypt;
		$xorFOCUSIN = $MID;
		$UserID = $xorFOCUSIN;
		
  		if($uyari == 1)
  		{
  			print "<h2>Hesabınızın firma üyeliği firmanız tarafından yenilenmediği için ".ConvertMysqlToHtmlDate($LastResult2->OrgLastTime,".")." tarihinde kapanacaktır.</h2>";
  		}

		if($UserID == "")
		{
			$str = "select UID, UIN, UNAME, USIRNAME, UCOMPANY from Refund_User where ".UserLevelQuery();
			$Row2 = FetchDb2($str);
		}
		else
		{
			$str = "select UID, UIN, UNAME, USIRNAME, UCOMPANY from Refund_User where (UID ='".$UserID."' AND ORGID ='".$_SESSION["ORGID"]."')";
			$Row2 = FetchDb2($str);	
		}	
		
		if(isset($_GET["CHECK"]))
		{
			$getcheck = "&CHECK=OK";
			$wherecheck = "AND INVCTRL9>'0'";
		}
		else
		{
			$getcheck = "";
			$wherecheck = " AND INVCTRL9='0'";
		}
		
		$count =  $Row2[0]["_count"];
		$i = 0;
		$Row = NULL;
		while($count > 0)
		{
			$str = "select COUNT(*) as LAST from Refund_INV where (INVCTRL10='0' AND INVUID ='".$Row2[$i]["UID"]."' ".$wherecheck." ".$wheresearch.")";
			$Row = FetchDb($str);
		
			/*
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$xorFOCUS = $xorCrypt->encrypt($Row2[$i]["UID"]);
			*/

			$xorCrypt = $Row2[$i]["UID"];
			$xorFOCUS = $xorCrypt;
				
			$userstr = '('.$Row2[$i]["UNAME"].' '.$Row2[$i]["USIRNAME"].', '.$Row2[$i]["UCOMPANY"].')';
			echo '
					<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>
					<br /><fieldset>
					  <legend><a class="Yazi2" href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;TREEVIEW=OK'.$getcheck.'&amp;FOCUS='.$xorFOCUS.'">
					  <strong><img src="'.$HOSTNAME.$template.'tree_component_white.gif" width="16" height="16" style="border: 0px;" title="Fatura Listesi '.$userstr.'" alt="Fatura Listesi '.$userstr.'" /> Fatura Listesi '.$userstr.'</strong></a>';
					  
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == 1)
					{
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>F a t u r a</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 2)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>O n a y</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 3)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>U ç u ş</a>";
					}
					else
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
				}
				else
				{
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
				}					 

			echo '</legend>';
		
			if($Row->LAST <= 0)
			{ 
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultToplam = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultIslemgormemis = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultIslemgormeyibekleyen = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultBekleme = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultBeklemeOnay = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultHata = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultHataOnay = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultIade = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultIadeOnay = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultOnay = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultOnayOnay = FetchDb($sql);
				$sql = "select sum(INVKdvTutari) as sumINVKdvTutari from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 <= '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."'";
				$ResultOnayOnayKDV = FetchDb($sql);
				
				$datestarbegin = date("Y-m-")."01";
				$datestarend = date("Y-m-")."31";
				$Ay0 = date("m.Y");
				$Ay1 = date("m.Y");

				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultToplam1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIslemgormemis1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIslemgormeyibekleyen1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultBekleme1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultBeklemeOnay1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultHata1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultHataOnay1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIade1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIadeOnay1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnay1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayOnay1 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayArsiv1 = FetchDb($sql);
				$sql = "select sum(INVKdvTutari) as sumINVKdvTutari from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayOnayKDV1 = FetchDb($sql);
				
				$datestarm = date("m");
				$datestarY = date("Y");
				if(($datestarm+0) == 1)
				{
					$datestarm = 12;
					$datestarY = $datestarY - 1;
				}
				else
				{
					$datestarm = ($datestarm+0)-1;
					if($datestarm < 10)$datestarm = "0".$datestarm;
				}
				
				$datestarbegin = $datestarY."-".$datestarm."-"."01";
				$datestarend = $datestarY."-".$datestarm."-"."31";
				$Ay2 = $datestarm.".".$datestarY;

				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultToplam2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIslemgormemis2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIslemgormeyibekleyen2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultBekleme2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultBeklemeOnay2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultHata2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL7 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultHataOnay2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 <= '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIade2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL8 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultIadeOnay2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnay2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayOnay2 = FetchDb($sql);
				$sql = "select COUNT(*) as LAST from Refund_INV where INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayArsiv2 = FetchDb($sql);
				$sql = "select sum(INVKdvTutari) as sumINVKdvTutari from Refund_INV where INVCTRL4 > '0' AND INVCTRL6 <= '0' AND INVCTRL7 <= '0' AND INVCTRL8 <= '0' AND INVCTRL9 > '0' AND INVCTRL10 > '0' AND INVUID='".$Row2[$i]["UID"]."' AND INVORGID='".$_SESSION["ORGID"]."' AND INVFaturaOnayTarihi >= '".$datestarbegin."' AND INVFaturaOnayTarihi <= '".$datestarend."' ";
				$ResultOnayOnayKDV2 = FetchDb($sql);
				
				print "<table width='100%' cellpadding='0' cellspacing='0'><tr valign='top'>";
				print
				"<td class='tdtree22' >Ay</td>
				<td class='tdtree22'>İşlem kuyruğunda</td>
				<td class='tdtree22'>İşlem bekleyen</td>
				<td class='tdtree22'>Bekleme işlenmiş</td>
				<td class='tdtree22'>Beklemeli onaylanmış</td>
				<td class='tdtree22'>Hata işlenmiş</td>
				<td class='tdtree22'>Hatalı onaylanmış</td>
				<td class='tdtree22'>İade işlenmiş</td>
				<td class='tdtree22'>İadeli onaylanmış</td>
				<td class='tdtree22'>Onay işlenmiş</td>
				<td class='tdtree22'>Sorunsuz onaylanmış</td>
				<td class='tdtree22'>Arşivlenmiş</td>
				<td class='tdtree22'>Sorunsuz &sum; KDV</td></tr>
				";
				print
				"<tr align='center'><td class='tdtree22'>".$Ay0."</td>
				<td class='tdtree11'>".$ResultIslemgormemis->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultIslemgormeyibekleyen->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultBekleme->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultBeklemeOnay->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultHata->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultHataOnay->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultIade->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultIadeOnay->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultOnay->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>".$ResultOnayOnay->LAST." / ".$ResultToplam->LAST."</td>
				<td class='tdtree11'>0 / ".$ResultToplam->LAST."</td>
				<td class='tdtree11' align='right'>".$ResultOnayOnayKDV->sumINVKdvTutari."</td></tr>
				";
				print
				"<tr align='center'><td class='tdtree22'>".$Ay1."</td>
				<td class='tdtree11'>".$ResultIslemgormemis1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultIslemgormeyibekleyen1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultBekleme1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultBeklemeOnay1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultHata1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultHataOnay1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultIade1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultIadeOnay1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultOnay1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultOnayOnay1->LAST." / ".$ResultToplam1->LAST."</td>
				<td class='tdtree11'>".$ResultOnayArsiv1->LAST." / ".$ResultToplam1->LAST."</td> 
				<td class='tdtree11' align='right'>".$ResultOnayOnayKDV1->sumINVKdvTutari."</td></tr>
				";
				print
				"<tr align='center'><td class='tdtree22'>".$Ay2."</td>
				<td class='tdtree11'>".$ResultIslemgormemis2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultIslemgormeyibekleyen2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultBekleme2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultBeklemeOnay2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultHata2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultHataOnay2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultIade2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultIadeOnay2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultOnay2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultOnayOnay2->LAST." / ".$ResultToplam2->LAST."</td>
				<td class='tdtree11'>".$ResultOnayArsiv2->LAST." / ".$ResultToplam2->LAST."</td> 
				<td class='tdtree11' align='right'>".$ResultOnayOnayKDV2->sumINVKdvTutari."</td></tr>
				";
				print "</table>";
			}
			else
			{
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == "1")$dateorder = "INVFaturaTarihi";
					else if($_SESSION["DATEORDER"] == "2")$dateorder = "INVFaturaOnayTarihi";
					else if($_SESSION["DATEORDER"] == "3")$dateorder = "INVUcusTarihi";
				}
				else
				{
					$dateorder = "INVFaturaTarihi";
				}
				
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$xorFOCUS = $xorCrypt->encrypt($Row2[$i]["UID"]);
				*/

				$xorCrypt = $Row2[$i]["UID"];
				$xorFOCUS = $xorCrypt;
				
				$str = "select INVID, INVNo, INVMusteriAdi, INVFaturaTarihi, INVFaturaSaati, INVFaturaOnayTarihi, INVUcusTarihi, INVUcusSaati, INVUcusTerminali, INVCTRL1, INVCTRL2, INVCTRL3, INVCTRL4, INVCTRL5, INVCTRL6, INVCTRL7, INVCTRL8, INVCTRL9, INVCTRL10, INVHATSayac, INVHATRenk from Refund_INV where (INVCTRL10='0' AND INVUID ='".$Row2[$i]["UID"]."' ".$wherecheck." ".$wheresearch.") order by ".$dateorder." DESC";
				$Result = QueryDb($str);
				
				print "<table width='100%' cellpadding='0' cellspacing='0'><thead>";
				print "<tr align='center'>";
				print "<th class='tdtree2'>Fatura No</th>";
				print "<th class='tdtree2'>Adı Soyadı</th>";
				print "<th class='tdtree2'>";
				if(isset($_SESSION["DATEORDER"]))
				{
					if($_SESSION["DATEORDER"] == 1)
					{
						print " <a  href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>F a t u r a</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 2)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>O n a y</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
					else if($_SESSION["DATEORDER"] == 3)
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a  href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>U ç u ş</a>";
					}
					else
					{
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
						print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
					}
				}
				else
				{
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=1' title='Fatura Sıralı'>Fatura</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=2' title='Onay Sıralı'>Onay</a>";
					print " <a class='copyright' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;DATEORDER=3' title='Uçuş Sıralı'>Uçuş</a>";
				}
				print "</th>";
				print "<th class='tdtree2'>-</th>";
				print "<th class='tdtree2'>+</th>";
				print "<th class='tdtree2'>*</th>";
				print "<th class='tdtree2'>X</th>";
				print "<th class='tdtree2'>1</th>";
				print "<th class='tdtree2'>2</th>";
				print "<th class='tdtree2'>3</th>";
				print "<th class='tdtree2'>4</th>";
				print "<th class='tdtree2'>5</th>";
				print "<th class='tdtree2'>Bekleme</th>";
				print "<th class='tdtree2'>Hata</th>";
				print "<th class='tdtree2'>İade</th>";
				print "<th class='tdtree2'>Onay</th>";
				print "<th class='tdtree2'>Arşiv</th>";
				print "</tr></thead><tbody>";
				$irenk = 0;
				$satirsayisi = 0;
				while($Row = $Result->fetch_object())
				{
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$xorINVID = $xorCrypt->encrypt($Row["INVID"]);
					*/

					$xorCrypt = $Row->INVID;
					$xorINVID = $xorCrypt;
					
					if($Row->INVCTRL1 == 0 && $Row->INVCTRL2 == 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP1=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Bayi İmzası At'><strong>1</strong></a>";
						$linka2 = "";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;' title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						$deleteaa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;DELETE=OK'><img src='".$HOSTNAME.$template."layout_delete.gif' width='16' height='16' style='border: 0px;' title='Sil : ".$Row->INVNo."' alt='Sil : ".$Row->INVNo."' /></a>";
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						$musteriadia1 = $Row->INVMusteriAdi;
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 == 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP0=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Bayi İmzası Kaldır'><strong>1</strong></a>";
						$linka2 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP2=2&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Bayi Kaşesi At'><strong>2</strong></a>";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = "";
						$deleteaa1 = "";
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 == 0 )
					{
						$linka1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP0=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Bayi İmzasını ve Kaşesini Kaldır'><strong>1</strong></a>";
						$linka2 = "";
						$linka3 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP3=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Firma İmzası At'><strong>3</strong></a>";
						$linka4 = "";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						$edita1 = "";
						$deleteaa1 = "";
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW1=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 > 0 && $Row->INVCTRL4 == 0 )
					{
						$linka1 = ""; 
						$linka2 = "";
						$linka3 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP30=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong title='Firma İmzası Kaldır'>3</strong></a>";
						$linka4 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP4=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."' title='Firma Kaşesi At ( ! ! ! Bu işlemden sonra geri dönülemez ! ! ! )'><strong>4</strong></a>";
						$linka5 = "";
						$linka6 = "";
						$linka7 = "";
						$linka8 = "";
						$linka9 = "";
						$linka10 = "";
						if($Row->INVCTRL7 && !$Row->INVCTRL9 && !$Row->INVCTRL10)$edita1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;' title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						else $edita1 = "";
						$deleteaa1 = "";
						$musteriadia1 = $Row->INVMusteriAdi;
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW2=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}
					else if($Row->INVCTRL1 > 0 && $Row->INVCTRL2 > 0 && $Row->INVCTRL3 > 0 && $Row->INVCTRL4 > 0 && $Row->INVCTRL5 == 0 )
					{
						$linka1 = "";
						$linka2 = "";
						$linka3 = "";
						$linka4 = "";
						$linka5 = "<strong>5</strong>";
						if($Row->INVCTRL6 == 0)
						{	
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka6 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP6=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-cross.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' /></strong></a>";
							else $linka6 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' />";
						}
						else 
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka6 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP60=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
							else $linka6 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' />";
						}
						if($Row->INVCTRL7 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka7 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP7=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-cross.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' /></strong></a>";
							else $linka7 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' />";
						}
						else
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka7 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP70=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
							else $linka7 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' />";
						}
						if($Row->INVCTRL8 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka8 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP8=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-cross.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' /></strong></a>";
							else $linka8 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' />";
						}
						else 
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka8 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP80=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
							else $linka8 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' />";
						}
						if($Row->INVCTRL9 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka9 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP9=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-cross.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' /></strong></a>";
							else $linka9 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Aç : ".$Row->INVNo."' alt='Aç : ".$Row->INVNo."' />";
						}
						else
						{
							if($Row->INVCTRL10 == 0)$linka9 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP90=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
							else $linka9 = "<img src='".$HOSTNAME.$template."16-em-check.gif-grey-1' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' />";
						}
						if($Row->INVCTRL10 == 0)
						{
							if($Row->INVCTRL9 == 0 AND $Row->INVCTRL10 == 0)$linka10 = "<img src='".$HOSTNAME.$template."16-em-cross-grey-1.gif' width='16' height='16' style='border: 0px;' title='Arşiv : ".$Row->INVNo."' alt='Arşiv : ".$Row->INVNo."' />";
							else if($_SESSION["USRID"] == $_SESSION["ORGID"] || $_SESSION["USERLEVEL"] == "All+Management")$linka10 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP10=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-cross.gif' width='16' height='16' style='border: 0px;' title='Arşiv : ".$Row->INVNo."' alt='Arşiv : ".$Row->INVNo."' /></strong></a>";
							else $linka10 = "";
						}
						else
						{
							if($Row->INVCTRL10 == 0)$linka10 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;ID=".$xorINVID."&amp;STEP10=1&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."'><strong><img src='".$HOSTNAME.$template."16-em-check.gif' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' /></strong></a>";
							else if($_SESSION["USRID"] == $_SESSION["ORGID"] || $_SESSION["USERLEVEL"] == "All+Management") $linka10 = "<img src='".$HOSTNAME.$template."16-em-check.gif-grey-1' width='16' height='16' style='border: 0px;' title='Kaldır : ".$Row->INVNo."' alt='Kaldır : ".$Row->INVNo."' />";
							else $linka10 = "";
						}
						$musteriadia1 = $Row->INVMusteriAdi;
						if($Row->INVCTRL7 && !$Row->INVCTRL9 && !$Row->INVCTRL10)$edita1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", 101)."&amp;ID=".$xorINVID."&amp;EDIT=OK'><img src='".$HOSTNAME.$template."layout_edit.gif' width='16' height='16' style='border: 0px;' title='Düzenle : ".$Row->INVNo."' alt='Düzenle : ".$Row->INVNo."' /></a>";
						else $edita1 = "";
						$deleteaa1 = "";
						$viewa1 = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK".$getcheck."&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW2=OK'><img src='".$HOSTNAME.$template."layout_recovery.gif' width='16' height='16' style='border: 0px;' title='Göster : ".$Row->INVNo."' alt='Göster : ".$Row->INVNo."' /></a>";
						if($Row->INVFaturaTarihi != "0000-00-00")$faturaa1 = "Fatura: [".ConvertMysqlToHtmlDate($Row->INVFaturaTarihi, ".")."|".$Row->INVFaturaSaati."]";
						else $faturaa1 = "";
						$onaya1 = "";
						if($Row->INVUcusTarihi != "0000-00-00")$ucusa1 = "<br />Uçuş: [".ConvertMysqlToHtmlDate($Row->INVUcusTarihi, ".")."|".$Row->INVUcusSaati."]";
						else $ucusa1 = "";
						if($Row->INVUcusTerminali)$terminala1 = "<br />Terminal: [".$Row->INVUcusTerminali."]";
						else $terminala1 = "";
					}					
					
					if($irenk % 2 == 0)
					{
						$styleclass = "td5";
						$irenk++;
					}
					else 
					{
						$styleclass = "td1";
						$irenk++;
					}
					
					if($Row->INVHATSayac > 0)
					{
						$heart1 = "<td align='left' style='background-color: $Row->INVHATRenk;' ><a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FAULTVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW3=OK'><img src='".$HOSTNAME.$template."16-heart-red.gif' width='16' height='16' style='border: 0px;' title='Fatura İçerik Hatası Göster ve Düzenle : ".$Row->INVNo."' alt='Fatura İçerik Hatası Göster ve Düzenle : ".$Row->INVNo."' /></a>".$Row->INVHATSayac."</td>";
					}
					else if($Row->INVCTRL3 == 0 || $Row->INVCTRL2 == 0 || $Row->INVCTRL1 == 0)$heart1 = "<td align='left'>"."<img src='".$HOSTNAME.$template."16-heart-yellow.gif' width='16' height='16' style='border: 0px;' title='Henüz İşlem Yapılmamış : ".$Row->INVNo."' alt='Henüz İşlem Yapılmamış : ".$Row->INVNo."' /></td>";
					else $heart1 = "<td align='left'>"."<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FAULTVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW3=OK'><img src='".$HOSTNAME.$template."16-heart-green.gif' width='16' height='16' style='border: 0px;' title='Henüz Hata İşlenmemiş : ".$Row->INVNo."' alt='Henüz Hata İşlenmemiş : ".$Row->INVNo."' /></a></td>";
					
					$musteriadia1 = "<a class='nameview' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW3=OK' title='Uçuş Formu : ".$musteriadia1."'>".$musteriadia1."</a>";
					$faturanoa1 = "<a class='nameview' href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK&amp;FOCUS=".$xorFOCUS."&amp;ID=".$xorINVID."&amp;VIEW4=OK' title='Fatura Adı : ".$Row->INVNo."'>".$Row->INVNo."</a>";
					print "<tr align='center' class='".$styleclass."'>";
					print "<td class='td2' align='left'>".$faturanoa1."</td>";
					print "<td align='left'>".$musteriadia1."</td>";
					print "<td>".$faturaa1.$onaya1.$ucusa1.$terminala1."</td>";
					print "<td>".$deleteaa1."</td>";
					print "<td>".$edita1."</td>";
					print "<td>".$viewa1."</td>";
					print $heart1;
					print "<td>".$linka1."</td>";
					print "<td>".$linka2."</td>";
					print "<td>".$linka3."</td>";
					print "<td>".$linka4."</td>";
					print "<td>".$linka5."</td>";
					print "<td>".$linka6."</td>";
					print "<td>".$linka7."</td>";
					print "<td>".$linka8."</td>";
					print "<td>".$linka9."</td>";
					print "<td>".$linka10."</td>";
					print "</tr>";
					$satirsayisi++;
				}
				print "<tr><td class='td2' colspan='17'>Toplam kayıt sayısı: ".$satirsayisi."</td></tr>";
				print "</tbody></table>";
			}
		
			echo '
					  </fieldset>
					</td></tr></table>';
					
			$count--;
			$i++;
		}
  	}
} 

function AddPageCount($Section, $Part, $Name)
{
	global $mysqli;
	ConnectDb();
	$str = "insert into Mtbf_Stat values ($Section, $Part, '$Name', 1)";
	$Row = QueryDb($str);
}

function GetPageCount($Section, $Part, $Name)
{
	global $mysqli;
	ConnectDb();
	
	/*
	$str = "select sum(Visit) as SUMVISIT from Mtbf_Stat where (Section=$Section AND Part=$Part AND Name='$Name')";
	$Row = FetchDb($str);

	if($Row->SUMVISIT % 25 == 0)
	{
		$str = "delete from Mtbf_Stat Where (Section=$Section AND Part=$Part AND Name='$Name')";
		$Row2 = QueryDb($str);
		$str = "insert into Mtbf_Stat values ($Section, $Part, '$Name', ".$Row["sum(Visit)"].")";
		$Row3 = QueryDb($str);
	}

	$ph = $Row->SUMVISIT;

	$str2 = "select sum(Visit) as SUMVISIT2 from Mtbf_Stat";
	$Row2 = FetchDb($str2);
	$fh = $Row2->SUMVISIT2;

	return $ph."/".$fh;
	//return $Row["sum(Visit)"]." / ".$Row2["sum(Visit)"];
	*/
	return 'GetPageCount, SUMVISIT';
}

function CreateNewAccountMail($mail, $emailconfirm, $password, $passwordconfirm, $key, $uname, $usirname)
{
	global $_LANG, $template, $HOSTNAME, $mysqli;
	ConnectDb();

	$str = "select UIN from Refund_User where (UIN='$mail')";
	$Row = FetchDb($str);

	$check = -1;
	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" /><br />';
	$returnlink = "<br><a href='".$HOSTNAME."?Register=OK&amp;email=".$mail."&amp;emailconfirm=".$emailconfirm."&amp;uname=".$uname."&amp;usirname=".$usirname."'><br /><br />".$_LANG["Return"]."</a>";

	if($mail == "" OR $password == "")
	{
		$check = 3;
		return $warningicon.$_LANG['Notice'][11].$returnlink;
	}
	else if($mail != $emailconfirm)
	{
		$check = 4;
		return $warningicon.$_LANG['Notice'][12].$returnlink;
	}
	else if($password != $passwordconfirm)
	{
		$check = 5;
		return $warningicon.$_LANG['Notice'][13].$returnlink;
	}
	else if($uname == "" OR $usirname == "")
	{
		$check = 6;
		return $warningicon.$_LANG['Notice'][14].$returnlink;
	}
	else if(strlen($password) < 4)
	{
		$check = 7;
		return $warningicon.$_LANG['Notice'][15].$returnlink;
	}
	else if(strspn($mail, "@") != 0)
	{
		$check = 8;
		return $warningicon.$_LANG['Notice'][16].$returnlink;
	}
	else if(strspn($mail, ".") != 0)
	{
		$check = 8;
		return $warningicon.$_LANG['Notice'][16].$returnlink;
	}
	else
	{
		if($Row->UIN == $mail)
		{
			$check = 1;
			return $warningicon.$mail.", ".$_LANG['Notice']['10'].$returnlink;
		}
		else
		{
			$check = 2;
			$security = md5($mail.$key);
		}
	}

	if($check == 2)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$date = date("Y.m.d H:m:s");
		$security = md5($mail.$key);
		$str = "insert into Refund_User (UIN, UIP, UIL, UIS, UIA, UILA, UIIP, UNAME, USIRNAME) values ('$mail', password('$password'), 'All+One', '$security', '0', '$date', '$ip', '$uname', '$usirname')";
		$Row2 = QueryDb($str);


$message =
'
Sayın '.$uname.' '.$usirname.',\n
\n
Polimore Refund\'a kayıt olduğunuz için teşekkür ederiz. Refund kdv istisnası ticaretini özendirici bir ağ yazılımıdır. Size gönderilmiş olan bu e-posta \'Yeni Hesap Bilgilerinizi\' içermektedir, henüz herhangi bir uygulamaya dahil olduğunuzu göstermez. Aktivasyon işlemini tamamladıktan sonra hizmet aldığınız firma ile irtibata geçiniz "(Refund -> Bilgi Değişikliği)". Eğer Refund ağ sistemini kullanarak hizmet vermek istiyorsanız firma hizmet aktivasyonunuz için bizimle irtibata geçmeniz gerekmektedir (Refund -> Destek Merkezi).\n
\n
Sisteme giriş için kayıt detaylarınız:\n
Kullanıcı Adı: '.$mail.'\n
Şifre: '.$password.'\n
\n
Hesabınızı aktive etmek için aşağıdaki doğrulama linkini tıklayın:\n
\n
1. Aşama:\n
'.$HOSTNAME.'?Register=OK&amp;Registered='.$security.'\n
\n
2. Aşama.\n
Refund kullanıcı hesabınız aktif edilmiş olacak.\n
\n
\n
Saygılarımızla,\n
\n
Polimore Team
';
			
			$safe_email = $mail; 
			
			
			$safe_mailmessage = $message;
			$safe_message = str_replace('\n', '<br />', $safe_mailmessage);
			$safe_subject = 'Refund: Üyelik Sistemi'; 
			
			$postmail = new PHPMailer(true);
			$postmail -> CharSet = 'utf-8';
			$postmail->isSMTP();
			$postmail->Host       = 'smtp.gmail.com';
			$postmail->SMTPAuth   = true;
			$postmail->Username   = 'ferditekin@gmail.com';
			$postmail->Password   = 'ushh qxkr dkgq mwea';
			$postmail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$postmail->Port       = 587;
			$postmail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
			$postmail->addAddress($safe_email); // Add a recipient
			$postmail->addReplyTo('ferditekin@gmail.com');
			$postmail->addBCC("ferditekin@outlook.com"); 
			$postmail->addCC("ferditekin@gmail.com");
			
			$postmail->isHTML(true);
			$postmail->Subject = html_entity_decode($safe_subject);
			$postmail->Body    = $safe_message;
			$postmail->AltBody = $safe_mailmessage;

			if (!$postmail->send())
			{
				return $warningicon.' Üyelik işlemi başarısız oldu!!! <br />'.$returnlink;
			}
			else
			{
				return $okicon.'<br />
					<span class="blink6">
					<b>LÜTFEN BEYAN ETTİĞİNİZ E-POSTA ADRESİNİ KONTROL EDİNİNİZ. 
					İLGİLİ ÜYELİK TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></b>
					</span>
				'.$returnlink.'<br /><br />';
			}
	}
	else
	{
		return $warningicon.' Üyelik işlemi başarısız oldu!!! <br />'.$returnlink;
	}
	return $warningicon.' Üyelik işlemi başarısız oldu!!! <br />'.$returnlink;
}

function ActivateNewAccount($key)
{
	global $_LANG, $template, $HOSTNAME, $mysqli;
	ConnectDb();

	$str = "select * from Refund_User where (UIS='$key' AND UIA='0')";
	$Row = FetchDb($str);

	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" /><br />';
	$udate = date("Y.m.d");
	if($Row->UIA == "")
	{
		$check = 3;
	}
	else if($Row->UIA == 1)
	{
		$check = 1;
	}
	else if($Row->UIA == 0)
	{
		$uname = $Row->UNAME;
		$check = 0;
		$str = "update Refund_User set UIA=1, udate='$udate' where (UIS='$key' AND UIA='0')";
		$Row2 = QueryDb($str);
	}

	if($check == 0)
	{
		echo $okicon.$_LANG["Dear"]." ".$uname.",<br />".$_LANG['Notice']['17']."<a href='".$HOSTNAME."'><br /><br /><br />".$_LANG["Login"]."</a>";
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
	global $_LANG, $template, $HOSTNAME, $mysqli;
	ConnectDb();

	$str = "select * from Refund_User where (UIN='$mail')";
	$Row = FetchDb($str);

	$check = -1;
	$uname = "";
	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16"  alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" /><br />';
	$returnlink = '<br /><br /><br /><a href="'.$HOSTNAME.'?Passport=OK&amp;LANGUAGE='.$_LANG["Lang"].'">'.$_LANG['ForgotPassword'].'</a>';
	$udate = date("Y.m.d");
	if($Row->UIN == "")
	{
		$check = 0;
	}
	else if($Row->UIN == $mail)
	{
		$check = 1;
	}


	
	if($check == 1)
	{
		$security = $Row->UIS;
		$activation = $Row->UIA;
		$SERVER_NAME = $HOSTNAME;

			if($activation == 0)
			{
				$subject = "Refund: Mevcut Kullanıcı Hesabı Aktivasyonu";
$message = 'Hesabınızı aktive etmek için aşağıdaki doğrulama linkini tıklayın:\n
\n
1. Aşama:\n
'.$HOSTNAME.'?Register=OK&amp;Registered='.$security.'\n
\n
2. Aşama.\n
Refund kullanıcı hesabınız aktif edilmiş olacak.\n
\n
\n
Saygılarımızla,\n
\n
Polimore Team\n
';
			}
			else
			{
				$key = rand(10000000,99999999);
				$str = "update Refund_User set UIP=password('$key') where (UIN='$mail')";
				$Row2 = QueryDb($str);
				echo $okicon.' '.$_LANG['Notice']['20'].'<br /><br /><br />';

				$subject = "Refund: Mevcut Kullanıcı Hesabı Şifre Resetleme";
$message = 'Sayın '.$Row->UNAME.' '.$Row->USIRNAME.',\n
\n
Polimore Refund\'ı kullandığınız için teşekkür ederiz. Size gönderilmiş olan bu e-posta \'Hesap Bilgilerinizi\' içermektedir, henüz herhangi bir uygulamaya dahil olduğunuzu göstermez. Aktivasyon işlemini tamamladıktan sonra hizmet aldığınız firma ile irtibata geçiniz "(Refund -> Bilgi Değişikliği)". Eğer Refund ağ sistemini kullanarak hizmet vermek istiyorsanız firma hizmet aktivasyonunuz için bizimle irtibata geçmeniz gerekmektedir (Refund -> Destek Merkezi).\n
\n
Yeni şifre detaylarınız:\n
Kullanıcı Adı: '.$Row->UIN.'\n
Şifre: '.$key.'\n
\n
\n
Saygılarımızla,\n
\n
Polimore Team\n
';
			}

			$safe_email = $mail; //$_POST['email'];
			$safe_mailmessage = $message;
			$safe_message = str_replace('\n', '<br />', $safe_mailmessage);
			$safe_subject = $subject; //'Refund Üyelik Sistemi'; 
		
			$postmail = new PHPMailer(true);
			$postmail -> CharSet = 'utf-8';
			$postmail->isSMTP();
			$postmail->Host       = 'smtp.gmail.com';
			$postmail->SMTPAuth   = true;
			$postmail->Username   = 'ferditekin@gmail.com';
			$postmail->Password   = 'ushh qxkr dkgq mwea';
			$postmail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$postmail->Port       = 587;
			$postmail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
			$postmail->addAddress($safe_email); // Add a recipient
			$postmail->addReplyTo('ferditekin@gmail.com');
			$postmail->addBCC("ferditekin@outlook.com"); 
			$postmail->addCC("ferditekin@gmail.com");
			
			$postmail->isHTML(true);
			$postmail->Subject = html_entity_decode($safe_subject);
			$postmail->Body    = $safe_message;
			$postmail->AltBody = $safe_mailmessage;

			if (!$postmail->send())
			{
				if($check == 1)
				{
					echo $warningicon.$mail.",".$_LANG['Notice']['10'].$returnlink;
				}
				else echo $warningicon.' RESETLEME İŞLEMİ BAŞARISIZ, EMAIL GEÇERSİZ. '.$postmail->ErrorInfo.'<br />'.$returnlink;
			}
			else
			{
				echo $okicon.'<br />
					<span class="blink6">
					<b>LÜTFEN BEYAN ETTİĞİNİZ E-POSTA ADRESİNİ KONTROL EDİNİNİZ. 
					İLGİLİ ŞİFRE RESETLEME TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></b>
					</span>
				'.$returnlink.'<br /><br />';
			}
	}		
	else if($check == 0)
	{
		echo $warningicon.$_LANG['Notice']['21'].$returnlink;
	}
}

function SendToFriend($mailu, $mail, $url)
{
	global $_LANG, $template, $HOSTNAME, $mysqli;
	ConnectDb();

	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16"  alt="'.$_LANG["Ok"].'" /><br />';
	$returnlink = '<br /><br /><br /><a href="'.$HOSTNAME.'?Share=OK&LANGUAGE='.$_LANG["Lang"].'">'.$_LANG["Return"].'</a>';

	$extra = $okicon.'<br/ >'.$_LANG['Notice']['27'];

	$subject = "Refund: Arkadaşınız Size Davetiye Gönderdi";
	$SERVER_NAME = $HOSTNAME;
	$message =
'
Sayın '.$mail.',\n 
\n
Arkadaşınız sizi Refund\'a davet ediyor.\n
\n
Refund:\n
Kdv istisnası ticaretini özendirici bir ağ yazılımıdır. Refund\'da kdv istisnası hizmeti veren firmalar, firma personelleri ve firma bayileri yer alabilmektedir.\n
\n
'.$SERVER_NAME.'\n
\n
\n
Saygılarımızla,\n
\n
Polimore Team\n
';

	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$date = date("Y.m.d H:m:s");
		$security = md5($mail.$key);

			$safe_email = $mail; 
			$safe_your_email = $mailu; 
			$safe_mailmessage = $message;
			$safe_message = str_replace('\n', '<br />', $safe_mailmessage);
			$safe_subject = $subject; 
		
			$postmail = new PHPMailer(true);
			$postmail -> CharSet = 'utf-8';
			$postmail->isSMTP();
			$postmail->Host       = 'smtp.gmail.com';
			$postmail->SMTPAuth   = true;
			$postmail->Username   = 'ferditekin@gmail.com';
			$postmail->Password   = 'ushh qxkr dkgq mwea';
			$postmail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
			$postmail->Port       = 587;
			$postmail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
			$postmail->addAddress($safe_email); // Add a recipient
			$postmail->addReplyTo($safe_your_email);
			$postmail->addBCC("ferditekin@outlook.com"); 
			$postmail->addCC($safe_your_email);
			
			$postmail->isHTML(true);
			$postmail->Subject = html_entity_decode($safe_subject);
			$postmail->Body    = $safe_message;
			$postmail->AltBody = $safe_mailmessage;

			if (!$postmail->send())
			{
				return $warningicon.' Üyelik işlemi başarısız oldu!!! <br />'.$returnlink;
			}
			else
			{
				return $extra.'<br /><br />
					<span class="blink6">
					<b>LÜTFEN BEYAN ETTİĞİNİZ E-POSTA ADRESİNİ KONTROL EDİNİNİZ. 
					İLGİLİ PAYLAŞMA TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></b>
					</span>
				'.$returnlink.'<br /><br />';
			}
	}

}

function ChangeInformation($mail, $password, $passwordconfirm, $uname, $usirname, $ucompany, $ucompanysite)
{
	global $_LANG, $_SESSION, $template, $HOSTNAME, $mysqli;
	ConnectDb();

	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" /><br />';
	$returnlink = "<br><a href='change.info.php?LANGUAGE=".$_LANG["Lang"]."&amp;CHANGEINFO=OK'><br /><br />".$_LANG["Return"]."</a>";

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
	else if(strlen($password) < 4)
	{
		$check = 5;
	}

	if($check == 0 AND ($mail == "refund@refund.polimore.com" OR $mail == "seller1@refund.polimore.com" OR $mail == "seller2@refund.polimore.com"))
	{
		$check = 4;
	}

	if($check == 0)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Refund_User set UNAME='$uname', USIRNAME='$usirname', UCOMPANY='$ucompany', UCOMPANYSITE='$ucompanysite', UIP=password('$password'), UIIP='$ip' where (UIN='$mail')";
		$Row2 = QueryDb($str);
		$_SESSION["UNAME"] = $uname;
		$_SESSION["USIRNAME"] = $usirname;
	}
	else if($check == 4)
	{
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Refund_User set UNAME='$uname', USIRNAME='$usirname', UCOMPANY='$ucompany', UCOMPANYSITE='$ucompanysite', UIIP='$ip' where (UIN='$mail')";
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
	global $_LANG, $_SESSION, $template, $HOSTNAME, $URLPE, $mysqli;
	ConnectDb();

	$warningicon = '<img src="'.$HOSTNAME.$template.'16-message-warn.gif" width="16" height="16" alt="'.$_LANG["Warning"].'" /><br />';
	$okicon = '<img src="'.$HOSTNAME.$template.'16-em-check.gif" width="16" height="16" alt="'.$_LANG["Ok"].'" /><br />';
	$returnlink = "<br><a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;CHANGEINFO=OK'><br /><br />".$_LANG["Return"]."</a>";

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
	else if(strlen($password) < 4)
	{
		$check = 5;
	}

	if($check == 0 AND ($mail == "refund@refund.polimore.com" OR $mail == "seller1@refund.polimore.com" OR $mail == "seller2@refund.polimore.com"))
	{
		$check = 4;
	}

	if($check == 0)
	{
		
		if($_SESSION["ORGID"] == 0 || $_SESSION["ORGID"] == $_SESSION["USRID"]) $company = "UCOMPANY='".$ucompany."',";
		else $company = "";
		
		$ip = $_SERVER["REMOTE_ADDR"];
		$str = "update Refund_User set UNAME='$uname', USIRNAME='$usirname', ".$company." UCOMPANYSITE='$ucompanysite', UIP=password('$password'), UIIP='$ip',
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
		$str = "update Refund_User set UNAME='$uname', USIRNAME='$usirname', ".$company." UCOMPANYSITE='$ucompanysite', UIIP='$ip',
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
	SystemInvoiceView("SelectTreeBox");
}

function HelpLink($HelpString, $Extension)
{
	global $_LANG, $_GET, $URLPE, $template, $HOSTNAME, $WEB, $language, $mysqli;
	ConnectDb();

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
			$Link[$j]["Link"] = "<a href='".$HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;Filename=".$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."' class='table_a_ttext1lb' title='".$Path.$HelpString.".".$j.".".$_LANG["Lang"].".".$Extension."'><img src='".$HOSTNAME.$template."questionmark.16x16.gif' style='border: 0px;' alt='Question Mark' /></a> ";
			$j++;
		}
	}

	if($Link[0]["count"] != 0)
	{
		print
		'
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1">
		';
		echo '<table><tr><td><fieldset>';
		echo '<legend><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;String='.$HelpString.'&amp;Extension='.$Extension.'" class="table_a_ttext1lb"><img src="'.$HOSTNAME.$template.'questionmark.16x16.2.gif" style="border: 0px;" alt="Question Mark" /> '.$_LANG["HelpBubbles"].'</a></legend>';

		$j = 1;
		while ($j <= $Link[0]["count"])
		{
			echo $Link[$j]["Link"];
			$j++;
		}
		echo '</fieldset></td></tr></table>';
		print
		'
                  </td>
                  <td class="table_a_rhr"></td>
                </tr> 
                <tr style="background-color: #e1e1e1;"> 
                  <td class="table_a_rlb"></td>
                  <td class="table_a_rvb"></td>
                  <td class="table_a_rrb"></td>
                </tr>
			    <tr>
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>
		';
	}

}

function HelpBoard($HelpString, $Extension)
{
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
	global $template, $HOSTNAME;

	if($Filename == "")$Filename = "index.php";
	$Filename2 = "help/".$Filename;
	$SubCheck = substr_count($Filename2, '..');

	$A["Text"] = "";
	$A["Title"] = "";

	if(!isset($Title))$Title = '';
	if(!isset($Message))$Message ='';

	if(file_exists($Filename2) && !$SubCheck)
	{
		require($Filename2);
		$A["Text"] =
		'
			<table width="100%">
			  <tr>
				<td> <fieldset>
				  <legend><b><img title="'.$Title.'" src="'.$HOSTNAME.$template.'book_open.gif" width="16" height="16" alt="'.$Title.'" style="margin: 0 auto;" /> '.$Title.'</b></legend>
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
					  <legend><b><img title="'.$Title.'" src="'.$HOSTNAME.$template.'book_open.gif" width="16" height="16" alt="'.$Title.'" /> '.$Title.'</b></legend>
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

function ConvertHtmlToMysqlDate(string $currentDate): string
{
    $parts = preg_split('/[\/\.-]/', $currentDate);
    
    if (count($parts) === 3) {
        if (strlen($parts[0]) === 4) {
            return "{$parts[0]}-{$parts[1]}-{$parts[2]}";
        }
        return "{$parts[2]}-{$parts[1]}-{$parts[0]}";
    }
    
    return $currentDate;
}

function ConvertMysqlToHtmlDate($CurrentDate, $format)
{
    if(!isset($format)) $format = ".";
    else if($format == '') $format = ".";
    
    $length = strlen($CurrentDate); 
    $i = 0;
    $j = 0;
    $TempDt[0] = "";
    $TempDt[1] = "";
    $TempDt[2] = "";
    
    while($i < $length)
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
    $Dt["M"] = $TempDt[1];
    $Dt["Y"] = $TempDt[0];
    return $Dt["D"].$format.$Dt["M"].$format.$Dt["Y"];
}

function ConvertMysqlTodmY($CurrentDate)
{
    $date = new DateTime($CurrentDate);
    return [
        "d" => $date->format("d"),
        "m" => $date->format("m"),
        "Y" => $date->format("Y")
    ];
}

function ConvertIntToTime($Time)
{
	if($Time < 10) return "0".$Time;
	else return $Time;
}

function PassengerSafeBox($PassengerID)
{
	return $PassengerID;


}

function CheckOrganizationInTree($Node, $PassengerID)
{
	return;
}

function RecordIDGeneratorDe($SET, $ID)
{
	return;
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
	$formatted = number_format($double, $lenght, $decimalpart, $numberpart);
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
	global $_SESSION, $mysqli;
	ConnectDb();
	return;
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

function encodeBarcode($urlapp, $urllang, $filetype, $recordtype, $rand, $idr1, $idr2)
{
	return;
}

function decodeBarcode($value)
{
	return;
}

function InvoiceView($INVID, $RTYPE = "INV")
{
	global $_SESSION, $mysqli;
	ConnectDb();

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
	}

	$ResultINV = FetchDb($str);
	
	if($ResultINV != NULL)
	{
		$temp = $ResultINV;
		foreach($temp as $key => $value)
		{
			$tempkey = str_replace($RTYPE, "", $key);
			$$tempkey = $value; 
		}
	}
	
	if(!$UCSID)$UCSID = "";
	if(!$ACEID)$ACEID = "";
	if(!$ACRID)$ACRID = "";
	if(!$ALRID)$ALRID = "";
	if(!$MUOID)$MUOID = "";
	if(!$OTRID)$OTRID = "";
	if(!$FaturaTipi)$FaturaTipi = "";
	if($RTYPE == "INV")$INVTitle = "Fatura Bilgileri";
	else if($RTYPE == "OUV")$INVTitle = "Kontrol Öncesi Fatura Bilgileri";
	
	$INVTEXT = 
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post">
            <fieldset>
            <legend><strong>'.$INVTitle.'</strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri Fatura Bilgisi</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura No</strong></td>
                            <td>'.$No.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Adı</strong></td>
                            <td> 
                              '.$MusteriAdi.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Pasaport No</strong></td>
                            <td> 
                              '.$PasaportNo.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tarihi</strong></td>
                            <td> 
                              '.ConvertMysqlToHtmlDate($FaturaTarihi, ".").'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Saati</strong></td>
                            <td> 
                              '.$FaturaSaati.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Çıkış Tarihi</strong></td>
                            <td> 
                              '.ConvertMysqlToHtmlDate($MusteriCikisTarihi, ".").'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri Çıkış Saati</strong></td>
                            <td>
                              '.$MusteriCikisSaati.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri E-Posta</strong></td>
                            <td>
                              '.$MusteriEPosta.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Bayi Adı</strong></td>
                            <td>
                              '.$BayiAdi.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Bayi Şubesi</strong></td>
                            <td>
                              '.$BayiSube.'
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Müşteri Uçuş Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr>
                            <td><strong>Uçuş Şirketi</strong></td>
                            <td>'.$UCSAdi.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Kodu</strong></td>
                            <td>'.$UcusKodu.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Terminali</strong></td>
                            <td>'.$UcusTerminali.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Tarihi</strong></td>
                            <td>'.ConvertMysqlToHtmlDate($UcusTarihi, ".").'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Saati</strong></td>
                            <td>'.$UcusSaati.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Ülkesi</strong></td>
                            <td>'.$UcusUlke.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Şehri</strong></td>
                            <td>'.$UcusSehir.'</td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri İlişkileri Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Acenta</strong></td>
                            <td> '.$ACEAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Acenta Rehberi</strong></td>
                            <td> '.$ACRAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Alışveriş Rehberi</strong></td>
                            <td> '.$ALRAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Oteli</strong></td>
                            <td> '.$MUOAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Oteli Rehberi</strong></td>
                            <td> '.$OTRAdi.' </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Fatura Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura Tipi</strong></td>
                            <td> '.$FaturaTipi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Para Birimi</strong></td>
                            <td> '.$FaturaBirimi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Oranı</strong></td>
                            <td> '.$KdvOrani.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Matrahı</strong></td>
                            <td> '.$KdvMatrahi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Tutarı</strong></td>
                            <td> '.$KdvTutari.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Genel Toplam</strong></td>
                            <td> '.$GenelToplam.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Tarihi</strong></td>
                            <td> '.ConvertMysqlToHtmlDate($FaturaOnayTarihi, ".").' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Saati</strong></td>
                            <td> '.$FaturaOnaySaati.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil No</strong></td>
                            <td> '.$FaturaOnayNo.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Yeri</strong></td>
                            <td> '.$FaturaOnayYeri.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              '.str_replace("\n", "<br />", $Aciklama).'
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                  </table></td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $INVTEXT;
}

function InvoiceFaultMail($INVID, $RTYPE = "INV")
{
	global $_SESSION, $mysqli;
	ConnectDb();

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
	}

	$ResultINV = FetchDb($str);
	
	if($ResultINV != NULL)
	{
		$temp = $ResultINV;
		foreach($temp as $key => $value)
		{
			$tempkey = str_replace($RTYPE, "", $key);
			$$tempkey = $value; 
		}
	}
	
	if(!$UCSID)$UCSID = "";
	if(!$ACEID)$ACEID = "";
	if(!$ACRID)$ACRID = "";
	if(!$ALRID)$ALRID = "";
	if(!$MUOID)$MUOID = "";
	if(!$OTRID)$OTRID = "";
	if(!$FaturaTipi)$FaturaTipi = "";
	if($RTYPE == "INV")$INVTitle = "Fatura Bilgileri";
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATORGID='".$_SESSION["ORGID"]."') order by HATID DESC";
		$str2 = "select * from Refund_User where (ORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATUID='".$_SESSION["USRID"]."') order by HATID DESC";
		$str2 = "select * from Refund_User where (ORGID='".$_SESSION["ORGID"]."')";
	}
	
	
	$ResultHAT = FetchDb2($str);

	$ResultUList = FetchDb2($str2);
	$USERLISTR[0]["_count"] = 0;
	$USERLISTR[0]["Name"] = "Boş";
	for($i = 0; $i <  $ResultUList[0]["_count"]; $i++)
	{
		$USERLISTR[$ResultUList[$i]["UID"]]["Name"] = $ResultUList[$i]["UNAME"]." ".$ResultUList[$i]["USIRNAME"];
		$USERLISTR[$ResultUList[$i]["UID"]]["Company"] = $ResultUList[$i]["UCOMPANY"];
		$USERLISTR[$ResultUList[$i]["UID"]]["EMail"] = $ResultUList[$i]["UIN"];
	}

$INVTEXT2 =
'Sayın '.$USERLISTR[$ResultINV->INVUID]["Name"].',

Bu e-posta fatura bilgilerinizin düzenlenmesine yardımcı olmak için size bilgi amacıyla gönderilmiştir. Gerekli durumlarda ilgili prosedürleri lütfen zamanında yerine getiriniz.
';
	
	if($ResultHAT[0]["_count"] > 0)
	{
		
		
$INVTEXT =
'
Aşağıdaki hata bildirimlerini dikkate alarak kayıtlarınızdaki hataların giderilmesine yardımcı olunuz. Aksi takdirde gümrük onay işlemlerinde aksaklıklar meydana gelebilir. Gerekli değişiklikleri tamamlamak için "Polimore Refund HESABINIZI" kullanınız.

! ! ! Lütfen bu e-posta\'yı e-posta yöntemi ile cevaplandırmayınız ! ! !

______________________________________
_____Hata Bildirim Listesi____________
______________________________________
';
		for($i = 0; $i <  $ResultHAT[0]["_count"]; $i++)
		{
$INVTEXT .=
'
| Hata Bildiren   : '.$USERLISTR[$ResultHAT[$i]["HATUID"]]["Name"].' ('.$USERLISTR[$ResultHAT[$i]["HATUID"]]["Company"].')
| Hata No         : '.$ResultHAT[$i]["HATKodu"].'
| Hata Açıklaması : '.$ResultHAT[$i]["HATAdi"].', '.$ResultHAT[$i]["HATYazi1"].'
| Hata Mesajı     : '.$ResultHAT[$i]["HATYazi2"].'
| Hata Sahibi     : '.$USERLISTR[$ResultINV->INVUID]["Name"].' ('.$USERLISTR[$ResultINV->INVUID]["Company"].')
______________________________________
';
		}
$INVTEXT .=
'_____________________________________
';
		
		
	}
	
	
	
$INVTEXT .= 
'
	
======================================
======================================
=====Müşteri Fatura Bilgileri=========
======================================
| Fatura No 
|   '.$No.' 
| Müşteri Adı
|   '.$MusteriAdi.'
| Pasaport No
|   '.$PasaportNo.'
| Fatura Tarihi
|   '.ConvertMysqlToHtmlDate($FaturaTarihi, ".").'
| Fatura Saati
|   '.$FaturaSaati.'
| Müşteri Çıkış Tarihi
|   '.ConvertMysqlToHtmlDate($MusteriCikisTarihi, ".").'
| Müşteri Çıkış Saati
|   '.$MusteriCikisSaati.'
| Müşteri E-Posta
|   '.$MusteriEPosta.'
| Bayi Adı
|   '.$BayiAdi.'
| Bayi Şubesi
|   '.$BayiSube.'
======================================
=====Müşteri Uçuş Bilgileri===========
======================================
| Uçuş Şirketi
|  '.$UCSAdi.'
| Uçuş Kodu
|  '.$UcusKodu.'
| Uçuş Terminali
|  '.$UcusTerminali.'
| Uçuş Tarihi
|  '.ConvertMysqlToHtmlDate($UcusTarihi, ".").'
| Uçuş Saati
|  '.$UcusSaati.'
| Uçuş Ülkesi
|  '.$UcusUlke.'
| Uçuş Şehri
|  '.$UcusSehir.'
======================================
=====Müşteri İlişkileri Bilgileri=====
======================================
| Acenta
|  '.$ACEAdi.' 
| Acenta Rehberi
|  '.$ACRAdi.' 
| Alışveriş Rehberi
|  '.$ALRAdi.' 
| Müşteri Oteli
|  '.$MUOAdi.' 
| Oteli Rehberi
|  '.$OTRAdi.' 
======================================
=====Fatura Bilgileri=================
======================================
| Fatura Tipi
|  '.$FaturaTipi.' 
| Fatura Para Birimi
|  '.$FaturaBirimi.' 
| KDV Oranı
|  '.$KdvOrani.' 
| KDV Matrahı
|  '.$KdvMatrahi.' 
| KDV Tutarı
|  '.$KdvTutari.' 
| Genel Toplam
|  '.$GenelToplam.' 
| Fatura Tescil Tarihi
|  '.ConvertMysqlToHtmlDate($FaturaOnayTarihi, ".").' 
| Fatura Tescil Saati
|  '.$FaturaOnaySaati.' 
| Fatura Tescil No
|  '.$FaturaOnayNo.' 
| Fatura Tescil Yeri
|  '.$FaturaOnayYeri.' 
| Açıklama
|  '.$Aciklama.'
======================================
======================================


Saygılarımızla,



Refund
Polimore';
	
mail($USERLISTR[$ResultINV->INVUID]["EMail"], "Fatura Hata Bildirimleri (".$ResultINV->INVNo." ".ConvertMysqlToHtmlDate($ResultINV->INVFaturaTarihi, ".").")", $INVTEXT2.$INVTEXT,
 "From: fault@refund.polimore.com\r\n"
."Bcc: ".$USERLISTR[$_SESSION["ORGID"]]["EMail"].", ".$USERLISTR[$_SESSION["USRID"]]["EMail"]." \r\n"
."Reply-To: fault@refund.polimore.com\r\n"
."X-Mailer: PHP/"
. phpversion());

 //return $INVTEXT2.$INVTEXT;
}

function InvoiceFly($INVID, $RTYPE = "INV")
{
	global $_SESSION, $mysqli;
	ConnectDb();

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
	}

	$ResultINV = FetchDb($str);
	
	if($ResultINV != NULL)
	{
		$temp = $ResultINV;
		foreach($temp as $key => $value)
		{
			$tempkey = str_replace($RTYPE, "", $key);
			$$tempkey = $value; 
		}
	}
	
	if(!$UCSID)$UCSID = "";
	if(!$ACEID)$ACEID = "";
	if(!$ACRID)$ACRID = "";
	if(!$ALRID)$ALRID = "";
	if(!$MUOID)$MUOID = "";
	if(!$OTRID)$OTRID = "";
	if(!$FaturaTipi)$FaturaTipi = "";
	if($RTYPE == "INV")$INVTitle = "MÜŞTERİ UÇUŞ BİLGİ FORMU / CUSTOMER FLY INFORMATION FORM";
	else if($RTYPE == "OUV")$INVTitle = "Kontrol Öncesi Fatura Bilgileri";
	
	$INVTEXT = 
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post">
            <fieldset>
            <legend align="center"><b>'.$INVTitle.'</b></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td><table width="100%" border="0" cellspacing="0" cellpadding="5" >
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri Fatura Bilgisi</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura No</strong></td>
                            <td>'.$No.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Adı</strong></td>
                            <td> 
                              '.$MusteriAdi.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Pasaport No</strong></td>
                            <td> 
                              '.$PasaportNo.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tarihi</strong></td>
                            <td> 
                              '.ConvertMysqlToHtmlDate($FaturaTarihi, ".").'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Saati</strong></td>
                            <td> 
                              '.$FaturaSaati.'
                            </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Çıkış Tarihi</strong></td>
                            <td> 
                              '.ConvertMysqlToHtmlDate($MusteriCikisTarihi, ".").'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri Çıkış Saati</strong></td>
                            <td>
                              '.$MusteriCikisSaati.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Müşteri E-Posta</strong></td>
                            <td>
                              '.$MusteriEPosta.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Bayi Adı</strong></td>
                            <td>
                              '.$BayiAdi.'
                            </td>
                          </tr>
                          <tr>
                            <td><strong>Bayi Şubesi</strong></td>
                            <td>
                              '.$BayiSube.'
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Müşteri Uçuş Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr>
                            <td><strong>Uçuş Şirketi</strong></td>
                            <td>'.$UCSAdi.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Kodu</strong></td>
                            <td>'.$UcusKodu.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Terminali</strong></td>
                            <td>'.$UcusTerminali.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Tarihi</strong></td>
                            <td>'.ConvertMysqlToHtmlDate($UcusTarihi, ".").'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Saati</strong></td>
                            <td>'.$UcusSaati.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Ülkesi</strong></td>
                            <td>'.$UcusUlke.'</td>
                          </tr>
                          <tr> 
                            <td><strong>Uçuş Şehri</strong></td>
                            <td>'.$UcusSehir.'</td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                    <tr> 
                      <td><fieldset>
                        <legend><strong>Müşteri İlişkileri Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Acenta</strong></td>
                            <td> '.$ACEAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Acenta Rehberi</strong></td>
                            <td> '.$ACRAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Alışveriş Rehberi</strong></td>
                            <td> '.$ALRAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Müşteri Oteli</strong></td>
                            <td> '.$MUOAdi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Oteli Rehberi</strong></td>
                            <td> '.$OTRAdi.' </td>
                          </tr>
                        </table>
                        </fieldset></td>
                      <td><fieldset>
                        <legend><strong>Fatura Bilgileri</strong></legend>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                          <tr> 
                            <td><strong>Fatura Tipi</strong></td>
                            <td> '.$FaturaTipi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Para Birimi</strong></td>
                            <td> '.$FaturaBirimi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Oranı</strong></td>
                            <td> '.$KdvOrani.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Matrahı</strong></td>
                            <td> '.$KdvMatrahi.' </td>
                          </tr>
                          <tr> 
                            <td><strong>KDV Tutarı</strong></td>
                            <td> '.$KdvTutari.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Genel Toplam</strong></td>
                            <td> '.$GenelToplam.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Tarihi</strong></td>
                            <td> '.ConvertMysqlToHtmlDate($FaturaOnayTarihi, ".").' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Saati</strong></td>
                            <td> '.$FaturaOnaySaati.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil No</strong></td>
                            <td> '.$FaturaOnayNo.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Fatura Tescil Yeri</strong></td>
                            <td> '.$FaturaOnayYeri.' </td>
                          </tr>
                          <tr> 
                            <td><strong>Açıklama</strong></td>
                            <td> 
                              '.str_replace("\n", "<br />", $Aciklama).'
                            </td>
                          </tr>
                        </table>
                        </fieldset></td>
                    </tr>
                  </table></td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $INVTEXT;
}

function InvoiceFlyName($INVID, $RTYPE = "INV")
{
	global $_SESSION;

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
	}

	$ResultINV = FetchDb($str);
	
	if($ResultINV != NULL)
	{
		$temp = $ResultINV;
		foreach($temp as $key => $value)
		{
			$tempkey = str_replace($RTYPE, "", $key);
			$$tempkey = $value; 
		}
	}
	
	if(!$UCSID)$UCSID = "";
	if(!$ACEID)$ACEID = "";
	if(!$ACRID)$ACRID = "";
	if(!$ALRID)$ALRID = "";
	if(!$MUOID)$MUOID = "";
	if(!$OTRID)$OTRID = "";
	if(!$FaturaTipi)$FaturaTipi = "";
	if($RTYPE == "INV")$INVTitle = "DUYURU PANELİ";
	else if($RTYPE == "OUV")$INVTitle = "Kontrol Öncesi Fatura Bilgileri";
	
	$INVTEXT = 
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> <form name="placeholder" id="placeholder" method="post">
            <fieldset>
            <legend align="center"><b>'.$INVTitle.'</b></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0">
              <tr> 
                <td align="center" class="flyname">'.$MusteriAdi.'</td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $INVTEXT;
}

function InvoiceFault($INVID, $RTYPE = "INV")
{
	global $_SESSION;

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	$RTYPE = "INV";
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	$RTYPE = "INV";
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
		$str2 = "select * from Refund_OUV where (OUVID='".$xorINVID."' AND OUVORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
		$str2 = "select * from Refund_OUV where (OUVID='".$xorINVID."' AND OUVUID='".$_SESSION["USRID"]."')";
	}
	
	$ResultINV = NULL;
	$ResultOUV = NULL;
	$ResultINV = FetchDb($str);
	$ResultOUV = FetchDb($str2);

	$faultctrl = 0;
	$faultno = 0;
	$faultnotext;
	$faultnotext2 = "";
	if($ResultINV != NULL)
	{
		if($ResultOUV != NULL)
		{
			$values = "";
			$fields = "";
			$temp = $ResultINV;
			$i = 0; 
			foreach($temp as $key => $value)
			{
				$tempkey = str_replace($RTYPE, "", $key);
				$faultno++;
				if( $ResultINV->{'INV'.$tempkey} == $ResultOUV->{'OUV'.$tempkey} )
				{
					;
				}
				else if(
				$tempkey != "CTRL1" && $tempkey != "CTRL2" && $tempkey != "CTRL3" && $tempkey != "CTRL4" && 
				$tempkey != "CTRL5" && $tempkey != "CTRL6" && $tempkey != "CTRL7" && $tempkey != "CTRL8" && 
				$tempkey != "CTRL9" && $tempkey != "CTRL10" && $tempkey != "CTRL11" && 
				$tempkey != "CTRLT2" && $tempkey != "CTRLT4" && $tempkey != "CTRLT6" &&
				$tempkey != "CTRLT7" && $tempkey != "CTRLT8" && $tempkey != "CTRLT9" &&
				$tempkey != "CTRLT10" &&
				$tempkey != "HATRenk" && $tempkey != "HATKodu" && 
				$tempkey != "UID" && $tempkey != "ORGID" && $tempkey != "UID2" && $tempkey != "ORGID2" && $tempkey != "XID" && $tempkey != "HATSayac")
				{
					$faultnotext[$faultno] = $tempkey." değişti.";
					$faultctrl = 1;
				}
			}
		}
	}
	
	if($faultctrl > 0)
	{		
		$faultnotext2 = '<table border=0 cellpadding=2 cellpadding=2 width="100%">';
		$faultnotext2 .= '<tr><td style="background-color: #777777;" colspan=2><b>Yapılan Değişiklikler</b></td></tr>';
		foreach($faultnotext as $key => $value)
		{
			$faultnotext2 .= '<tr><td style="background-color: #f66f6f;" width=150>Değişiklik No : '.$key.'</td><td style="background-color: #eca8a8;" >'.$value.'</td></tr>';
		}
		$faultnotext2 .= '</table>';
	}
	
	$FAULTTEXT =
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td>
            <fieldset>
            <legend><strong>Yapılan Değişiklikler</strong></legend>
            '.$faultnotext2.'</fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $FAULTTEXT;
}

function InvoiceFault2($INVID, $RTYPE = "INV")
{
	global $_SESSION;

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	$RTYPE = "INV";
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	$RTYPE = "INV";
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str2 = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str2 = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATORGID='".$_SESSION["ORGID"]."')";
	}
	
	$ResultHAT = FetchDb2($str2); 

	$faultctrl = 0;
	$faultno = 0;
	$faultnotext;
	$faultnotext2 = "";
	if($ResultHAT[0]["_count"] > 0)
	{
		$faultnotext2 = '<table border=0 cellpadding=2 cellpadding=2 width="100%">';
		$faultnotext2 .= '<tr bgcolor="#777777">
						<td><b>Bildirilen Hatalar</b></td>
						<td><b>Açıklama</b></td>
						<td><b>Cevap</b></td>
						</tr>';
		for($i = 0; $i < $ResultHAT[0]["_count"]; $i++)
		{
			$faultnotext2 .= '<tr>
			<td style="background-color: #f66f6f;" width=150>Hata No : '.$ResultHAT[$i]["HATKodu"].'</td>
			<td style="background-color: '.$ResultHAT[$i]["HATRenk"].';" >'.$ResultHAT[$i]["HATAdi"].' '.$ResultHAT[$i]["HATYazi1"].'</td>
			<td style="background-color: '.$ResultHAT[$i]["HATRenk"].';" ">'.$ResultHAT[$i]["HATYazi4"].'</td>
			</tr>';
		}
		$faultnotext2 .= '</table>';
	}
	
	$FAULTTEXT =
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td>
            <fieldset>
            <legend><strong>Bildirilen Hatalar</strong></legend>
            '.$faultnotext2.'</fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $FAULTTEXT;
}

function InvoiceFaultAdd($INVID, $RTYPE = "INV")
{
	global $_SESSION;

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	$RTYPE = "INV";
	*/
	
	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	$RTYPE = "INV";

	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
		$str2 = "select * from Refund_OUV where (OUVID='".$xorINVID."' AND OUVORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."UID='".$_SESSION["USRID"]."')";
		$str2 = "select * from Refund_OUV where (OUVID='".$xorINVID."' AND OUVUID='".$_SESSION["USRID"]."')";
	}
	
	$ResultINV = NULL;
	$ResultOUV == NULL;
	$ResultINV = FetchDb($str);
	$ResultOUV = FetchDb($str2);

	$faultctrl = 0;
	$faultno = 0;
	$faultnotext;
	$faultnotext2 = "";
	if($ResultINV != NULL)
	{
		if($ResultOUV != NULL)
		{
			$values = "";
			$fields = "";
			$temp = $ResultINV;
			$i = 0; 
			foreach($temp as $key => $value)
			{
				$tempkey = str_replace($RTYPE, "", $key);
				$faultno++;
				if($ResultINV->{'INV'.$tempkey} == $ResultOUV->{'OUV'.$tempkey} )
				{
					;
				}
				else if(!strpos($tempkey, "TRL") && !strpos($tempkey, "HAT") &&  $tempkey != "UID" && $tempkey != "UID2" && $tempkey != "ORGID" && $tempkey != "ORGID2")
				{
					$faultnotext[$faultno] = $tempkey." hatası.";
					$faultctrl = 1;
				}
			}
		}
	}
	
	if($faultctrl > 0)
	{		
		$faultnotext2 = '<table border=0 cellpadding=2 cellpadding=2 width="100%">';
		$faultnotext2 .= '<tr><td style="background-color: #777777;" colspan=2><b>Otomatik Hata Kontrol Sonuçları</b></td></tr>';
		foreach($faultnotext as $key => $value)
		{
			$faultnotext2 .= '<tr><td style="background-color: #f66f6f;" width=70>Hata No : '.$key.'</td><td style="background-color: #eca8a8;" >----->>>>> '.$value.'</td></tr>';
		}
		$faultnotext2 .= '</table>';
	}
	
	$FAULTTEXT =
	'
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td>
            <fieldset>
            <legend><strong>Hata Bilgisi Ekleme</strong></legend>
            '.$faultnotext2.'</fieldset>
			</td>
        </tr>
      </table>
	';
	
	return $FAULTTEXT;
}

function InvoiceCopy($INVID)
{
	global $_SESSION, $mysqli;
	ConnectDb();

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	$RTYPE = "INV";
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ORGID='".$_SESSION["ORGID"]."')";
		$str2 = "select * from Refund_OUV where (OUVID='".$xorINVID."' AND OUVORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str = "select * from Refund_".$RTYPE." where (".$RTYPE."ID='".$xorINVID."' AND ".$RTYPE."ID='".$_SESSION["USRID"]."')";
	}

	$ResultINV = FetchDb($str);
	$ResultOUV = FetchDb($str2);

	if($ResultINV != NULL)
	{
		if($ResultOUV == NULL)
		{
			$values = "";
			$fields = "";
			$temp = $ResultINV;
			$i = 0; 
			$comma = " ";
			foreach($temp as $key => $value)
			{
				if($i)$comma = ", ";
				else $i++;
				$tempkey = str_replace($RTYPE, "", $key);
				$values .= $comma."`OUV".$tempkey."`";
				$fields .= $comma.'"'.$value.'"';
				$$tempkey = $value;
			}
		
			$str = "insert IGNORE into Refund_OUV (".$values.") values (".$fields.")";
			QueryDb($str);
		}
		else
		{
			$values = "";
			$fields = "";
			$temp = $ResultINV;
			$i = 0;
			$comma = " ";
			foreach($temp as $key => $value)
			{
				if($i)$comma = ", ";
				else $i++;
				$tempkey = str_replace($RTYPE, "", $key);
				$values .= $comma."`OUV".$tempkey."`=\"".$value."\"";
				$$tempkey = $value;
			}
		
			$str = "update IGNORE Refund_OUV set ".$values." where OUVID='".$xorINVID."'";
			QueryDb($str);
		}
	}
}

function InvoiceFaultCount($INVID)
{
	global $_SESSION, $mysqli;
	ConnectDb();

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$INVID);
	$xorINVID = $xorCrypt->decrypt($MID);
	$RTYPE = "INV";
	*/

	$xorCrypt = $INVID;
	$MID = $xorCrypt;
	$xorINVID = $MID;
	$RTYPE = "INV";
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "All+One"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str2 = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATORGID='".$_SESSION["ORGID"]."')";
	}
	else
	{
		$str2 = "select * from Refund_HAT where (HATINVID='".$xorINVID."' AND HATORGID='".$_SESSION["ORGID"]."')";
	}

	$ResultHAT = FetchDb2($str2);
	$ctrlkodu = 9999999999999999;
	$ctrlrenk = "";
	$ctrlsayac = 0;
	
	if($ResultHAT[0]["_count"] > 0)
	{
		$ctrlkodu = 9999999999999999;
		$ctrlrenk = "";
		for($i = 0; $i < $ResultHAT[0]["_count"]; $i++)
		{
			if($ctrlkodu > $ResultHAT[$i]["HATKodu"])
			{
				$ctrlkodu = $ResultHAT[$i]["HATKodu"];
				$ctrlrenk = $ResultHAT[$i]["HATRenk"];
			}
		}
		$ctrlsayac = $ResultHAT[0]["_count"]; 
		$sql = "update Refund_INV set INVHATRenk='".$ctrlrenk."', INVHATKodu='".$ctrlkodu."', INVHATSayac='".$ctrlsayac."' where (INVID='".$xorINVID."' AND INVORGID='".$_SESSION["ORGID"]."')";
		QueryDb($sql);
	}
	else
	{
		$ctrlkodu = "0";
		$sql = "update Refund_INV set INVHATRenk='".$ctrlrenk."', INVHATKodu='".$ctrlkodu."', INVHATSayac='".$ctrlsayac."' where (INVID='".$xorINVID."' AND INVORGID='".$_SESSION["ORGID"]."')";
		QueryDb($sql);
	}
}

function UserLevelQuery()
{
	global $_SESSION;
	if($_SESSION["ORGID"] == $_SESSION["USRID"])
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."')";
	}
	else if($_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."')";
	}
	else if($_SESSION["USERLEVEL"] == "All+Personnel")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."' AND UIL!='All+Management')";
	}
	else if($_SESSION["USERLEVEL"] == "All+One")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."' AND 
		UIL!='All+Management' AND UIL!='All+Personnel' AND ((UIL='All+One' AND UID='".$_SESSION["USRID"]."') OR (UIL='Own+One' OR UIL='Own+Personnel' OR UIL='Own+Management' OR UIL='Single')))";
	}
	else
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID='".$_SESSION["USRID"]."')";
	}
	
	return $str;
}

function UserLevelQueryMessage()
{
	global $_SESSION, $mysqli;
	ConnectDb();
	
	if((isset($_SESSION["ORGID"]) && isset($_SESSION["USRID"]) ) && ($_SESSION["ORGID"] == $_SESSION["USRID"]))
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."')";
	}
	else if(isset($_SESSION["USERLEVEL"]) && $_SESSION["USERLEVEL"] == "All+Management")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."')";
	}
	else if(isset($_SESSION["USERLEVEL"]) && $_SESSION["USERLEVEL"] == "All+Personnel")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."' AND UIL!='All+Management')";
	}
	else if(isset($_SESSION["USERLEVEL"]) && $_SESSION["USERLEVEL"] == "All+One")
	{
		$str = " (ORGID ='".$_SESSION["ORGID"]."' AND UID !='".$_SESSION["ORGID"]."' AND 
		UIL!='All+Management' AND UIL!='All+Personnel' AND ((UIL='All+One' AND UID='".$_SESSION["USRID"]."') OR (UIL='Own+One' OR UIL='Own+Personnel' OR UIL='Own+Management' OR UIL='Single')))";
	}
	else
	{
		if(isset($_SESSION["ORGID"])) $orgid_temp = $_SESSION["ORGID"]; else $orgid_temp = '';
		if(isset($_SESSION["USRID"])) $usrid_temp = $_SESSION["USRID"]; else $usrid_temp = '';
		
		$str = "( ORGID ='".$orgid_temp."' AND ((UIL='All+One' OR UIL='All+Personnel' OR UIL='All+Management') OR (UID='".$usrid_temp."')))";
	}
	
	return $str;
}

function SendToSupportMessage($supportkey, $ORGID, $UID, $date, $time, $organization, $ip, $name, $sirname, $email, $telephone, $supporttext)
{
	global $_LANG, $template, $HOSTNAME, $mysqli;

	$supporttext2 = str_replace(array("\r\n","\r","\n","\\r","\\n","\\r\\n"),"<br />", $supporttext);
	
	$mailtext = "Sayın ".$name." ".$sirname.",<br /><br />".ConvertMysqlToHtmlDate($date, ".")." tarihinde ".$supportkey." numarasıyla iletmiş olduğunuz mesajınız destek merkezimize ulaşmış bulunmaktadır. Gerekli görüldüğü takdirde size en kısa sürede bilgi verilecektir.<br /><br /> 
========================================<br />DESTEK MERKEZİ : REFUND<br />MESAJ ID : ".$supportkey."<br />MESAJ DETAYI :<br />----------------------------------------<br />".$supporttext2."<br />========================================
<br /><br />Saygılarımızla<br /><br /><br /><br />Support<br />Polimore";

	$message = $mailtext;
	$safe_email = $email;
	$safe_mailmessage = $message;
	$safe_message = $safe_mailmessage;
	$safe_subject = "Refund: Destek Merkezi (No:".$supportkey.")"; 
	
	$postmail = new PHPMailer(true);
	$postmail -> CharSet = 'utf-8';

	$postmail->isSMTP();
	$postmail->Host       = 'smtp.gmail.com';
	$postmail->SMTPAuth   = true;
	$postmail->Username   = 'ferditekin@gmail.com';
	$postmail->Password   = 'ushh qxkr dkgq mwea';
	$postmail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
	$postmail->Port       = 587;
	$postmail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
	$postmail->addAddress($safe_email);
	$postmail->addReplyTo('ferditekin@gmail.com');
	$postmail->addBCC("ferditekin@outlook.com"); 
	$postmail->addCC("ferditekin@gmail.com");
			
	$postmail->isHTML(true);
	$postmail->Subject = html_entity_decode($safe_subject);
	$postmail->Body    = $safe_message;
	$postmail->AltBody = $safe_mailmessage;

	if (!$postmail->send())
	{
		return $warningicon.' Destek merkezi mesajınız başarısız oldu!!!<br />Lütfen TEKRAR deneyiniz. '.$returnlink;
	}
	else
	{
		return $okicon.'<br />
		<span class="blink6">
		<b>LÜTFEN E-POSTA ADRESİNİ KONTROL EDİNİNİZ. 
		İLGİLİ DESTEK TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></b>
		</span>
		'.$returnlink.'<br /><br />';
	}
}


function strip_html_tags($text)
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
    $text = preg_replace($replacements, $patterns,  $text);
	
    $text = preg_replace(
        array(
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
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