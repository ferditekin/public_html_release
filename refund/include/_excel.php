<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://192.168.0.14/~ferditekin/refund/'; </script>");

error_reporting(E_ALL ^ E_NOTICE);
global $URLPE, $mysqli;
?>
<?php
	require_once("include/libpage.php");
?>
<?php
header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="'.$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'.xls"');

  print "<?xml version=\"1.0\" encoding=\"utf-8\"?>";
  print "<?mso-application progid=\"Excel.Sheet\"?>";
  ?>
  <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel"
  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
  xmlns:html="http://www.w3.org/TR/REC-html40">
  <DocumentProperties 
     xmlns="urn:schemas-microsoft-com:office:office">
 <Author>Polimore Transport</Author>
  <LastAuthor>Polimore Transport</LastAuthor>
  <Created><?php echo date("Y-m-d\TH:m:s\Z"); ?></Created>
  <LastSaved><?php echo date("Y-m-d\TH:m:s\Z"); ?></LastSaved>
  <Company>Polimore</Company>
  <Version>11.6360</Version>
  </DocumentProperties>
  <ExcelWorkbook
     xmlns="urn:schemas-microsoft-com:office:excel">
  <WindowHeight>8535</WindowHeight>
  <WindowWidth>12345</WindowWidth>
  <WindowTopX>480</WindowTopX>
  <WindowTopY>90</WindowTopY>
  <ProtectStructure>False</ProtectStructure>
  <ProtectWindows>False</ProtectWindows>
  </ExcelWorkbook>
  <Styles>
  <Style ss:ID="Default" ss:Name="Normal">
  <Alignment ss:Vertical="Bottom"/>
  <Borders/>
  <Font/>
  <Interior/>
  <NumberFormat/>
  <Protection/>
  </Style>
  <Style ss:ID="s21" ss:Name="Hyperlink">
  <Font ss:Color="#0000FF" ss:Underline="Single"/>
  </Style>
  <Style ss:ID="s23">
  <Font x:Family="Swiss" ss:Bold="1"/>
  <Interior ss:Color="#D3D3D3" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="s24">
  <Interior ss:Color="#FF0000" ss:Pattern="Solid"/>
  </Style>
  </Styles>
<?php
  if(isset($_GET["COMPONENT"]))
  {
  	if($_GET["COMPONENT"] == "ALL")
	{
		$COMPONENT = "ALL";
		$PASSENGER = 1;
		$VEHICLE = 1;
		$ORGANIZATION = 1;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "ONE")
	{
		$COMPONENT = "ONE";
		$PASSENGER = 1;
		$VEHICLE = 1;
		$ORGANIZATION = 1;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "PASSENGER")
	{
		$COMPONENT = "PASSENGER";
		$PASSENGER = 1;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "VEHICLE")
	{
		$COMPONENT = "VEHICLE";
		$PASSENGER = 0;
		$VEHICLE = 1;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "ORGANIZATION")
	{
		$COMPONENT = "ORGANIZATION";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 1;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "PASSENGERALL")
	{
		$COMPONENT = "PASSENGERALL";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 1;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "VEHICLEALL")
	{
		$COMPONENT = "VEHICLEALL";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 1;
		$ORGANIZATIONALL = 0;
	}
  	else if($_GET["COMPONENT"] == "ORGANIZATIONALL")
	{
		$COMPONENT = "ORGANIZATIONALL";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 1;
	}
	else
	{
		$COMPONENT = "";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;
	}
  }
  else
  {
	   $COMPONENT = "";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
		$PASSENGERALL = 0;
		$VEHICLEALL = 0;
		$ORGANIZATIONALL = 0;;
   }
  
  if(isset($_GET["NODENUMBER"]))
  {
	$TREE = $_GET["NODENUMBER"];
  }
  else $TREE = 0;
  
  ConnectDb();

  if($COMPONENT == "ALL")
  {
	  $query = "select * from Mtbf_Tree where (Tree = '".$TREE."' || Tree = '".(-1)*$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "ONE")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "ORGANIZATION")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "VEHICLE")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "PASSENGER")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "ORGANIZATIONALL")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "VEHICLEALL")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }
  else if($COMPONENT == "PASSENGERALL")
  {
	  $query = "select * from Mtbf_Tree where (Node = '".$TREE."')";
	  $ResultTreeList = FetchDb2($query);
  }

  
  $i = 0;
  while($i < $ResultTreeList[0]["_count"])
  {
	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Passenger" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "(Tree = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
	}
	else
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "((Tree = '".$ResultTreeList[$i]["Node"]."' OR Tree = '".(-1)*$ResultTreeList[$i]["Node"]."') AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
	}

  
	  $rowcount = 0;
	  if($PASSENGER == 1)
	  {
		  $query = "select * from Transport_Passenger where ".$EXTWHERE1;
		  $ResultPassenger = FetchDb2($query);
		  if($ResultPassenger[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultPassenger[0]["_count"] + 2;
			$PASSENGERSHOW = 1;
		  }
		  else
		  {
		  	$PASSENGERSHOW = 0;
		  }
	  }
	  else if($PASSENGERALL == 0)
	  {
	  	  $ResultPassenger[0]["_count"] = 0;
	  }
	  
	  if($PASSENGERALL == 1)
	  {
		  $query = "select * from Transport_Passenger where ".$EXTWHERE2;
		  $ResultPassenger = FetchDb2($query);
		  if($ResultPassenger[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultPassenger[0]["_count"] + 2;
			$PASSENGERSHOW = 1;
		  }
		  else
		  {
		  	$PASSENGERSHOW = 0;
		  }
	  }
	  else if($PASSENGER == 0)
	  {
	  	  $ResultPassenger[0]["_count"] = 0;
	  }
	  
   	if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Vehicle" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "(Tree = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
	}
	else
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "((Tree = '".$ResultTreeList[$i]["Node"]."' OR Tree = '".(-1)*$ResultTreeList[$i]["Node"]."') AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
	}
	
	  if($VEHICLE == 1)
	  {
		  $query = "select * from Transport_Vehicle where ".$EXTWHERE1;
		  $ResultVehicle = FetchDb2($query);
		  if($ResultVehicle[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultVehicle[0]["_count"] + 2;
			$VEHICLESHOW = 1;
		  }
		  else
		  {
		  	$VEHICLESHOW = 0;
		  }
	  }
	  else if($VEHICLEALL == 0)
	  {
	      $ResultVehicle[0]["_count"] = 0;
	  }

	  if($VEHICLEALL == 1)
	  {
		  $query = "select * from Transport_Vehicle where ".$EXTWHERE2;
		  $ResultVehicle = FetchDb2($query);
		  if($ResultVehicle[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultVehicle[0]["_count"] + 2;
			$VEHICLESHOW = 1;
		  }
		  else
		  {
		  	$VEHICLESHOW = 0;
		  }
	  }
	  else if($VEHICLE == 0)
	  {
	      $ResultVehicle[0]["_count"] = 0;
	  }

    if($_SESSION["ORGID"] == $_SESSION["USRID"] 
	OR $_SESSION["USERLEVEL"] == "Organization" 
	OR $_SESSION["USERLEVEL"] == "All"
	OR $_SESSION["USERLEVEL"] == "All+Personnel"
	OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "(Tree = '".$ResultTreeList[$i]["Node"]."' AND ORGID='".$_SESSION["ORGID"]."' AND `Lock` = '0')";
	}
	else
	{
		$EXTWHERE1 = "(Node = '".$ResultTreeList[$i]["Node"]."' AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
		$EXTWHERE2 = "((Tree = '".$ResultTreeList[$i]["Node"]."' OR Tree = '".(-1)*$ResultTreeList[$i]["Node"]."') AND USERID='".$_SESSION["USRID"]."' AND `Lock` = '0')";
	}

	  if($ORGANIZATION == 1)
	  {
		  $query = "select * from Transport_Organization where ".$EXTWHERE1;
		  $ResultOrganization = FetchDb2($query);
		  if($ResultOrganization[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultOrganization[0]["_count"] + 2;
			$ORGANIZATIONSHOW = 1;
		  }
		  else
		  {
		  	$ORGANIZATIONSHOW = 0;
		  }
	  }
	  else if($ORGANIZATIONALL == 0)
	  {
	      $ResultOrganization[0]["_count"] = 0;
	  }
	  
	  if($ORGANIZATIONALL == 1)
	  {
		  $query = "select * from Transport_Organization where ".$EXTWHERE2;
		  $ResultOrganization = FetchDb2($query);
		  if($ResultOrganization[0]["_count"] > 0)
		  {
		  	$rowcount += $ResultOrganization[0]["_count"] + 2;
			$ORGANIZATIONSHOW = 1;
		  }
		  else
		  {
		  	$ORGANIZATIONSHOW = 0;
		  }
	  }
	  else if($ORGANIZATION == 0)
	  {
	      $ResultOrganization[0]["_count"] = 0;
	  }

	  if($rowcount > 0)
	  {
	  	  $control = array(" ", "?", "*", "\\", "/");
	  	  $change = "_";
	  	  $sheetname = str_replace($control, $change, $ResultTreeList[$i]["Name"]);
		  print
		  "
			  <Worksheet ss:Name=\"".$sheetname."\">
			  <Table ss:ExpandedColumnCount=\"55\" ss:ExpandedRowCount=\"".($rowcount)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";

		  //ORGANIZATION BEGIN
		 if(($ORGANIZATION OR $ORGANIZATIONALL) && $ORGANIZATIONSHOW)
		 {
			$j = 0;
			print "<Row ss:StyleID=\"s23\">";
			print "<Cell><Data ss:Type=\"String\">Organizasyon Adı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Güzergah</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Adresi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Posta Kodu</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Semt</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">İlçe</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">İl</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Sorumlu Adı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Sorumlu Soyadı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Sorumlu T.C. Kimlik</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Sorumlu Telefonu</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Sorumlu Açıklaması</Data></Cell>";
			print "</Row>";
			  
			  while($j < $ResultOrganization[0]["_count"])
			  {		
				print "<Row>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OrganizationName"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ORoute"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OAddress"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OZipcode"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OProvince"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OState"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCity"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OTelephone"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCRName"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCRSirname"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCRSSN"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCRTelephone"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ODescription"]."</Data></Cell>";
				print "</Row>";
				$j++;
			  }
        
			  print
			  "
				<Row>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
		  }
		  //ORGANIZATION END
		  
		  //VEHICLE BEGIN
		  if(($VEHICLE OR $VEHICLEALL) && $VEHICLESHOW)
		  {
			$j = 0;
			print "<Row ss:StyleID=\"s23\">";
			print "<Cell><Data ss:Type=\"String\">Araç Plakası</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Markası</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Modeli</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Model Yılı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Kapasite</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Bağlı Olduğu Yer</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Şöför Adı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Şöför Soyadı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Şöför T.C. Kimlik</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Şöför Telefonu</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Şöför Ehliyet Türü</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Araç Kullanabilir Ruhsatı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Servis No</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Gidiş Başlangıç Saati</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Gidiş Bitiş Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Başlangıç Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Bitiş Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Mesafesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Pazartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Salı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Çarşamba</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Perşembe</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Cuma</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Cumartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Pazar</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Dönüş Başlangıç Saati</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Dönüş Bitiş Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Başlangıç Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Bitiş Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Mesafesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Pazartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Salı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Çarşamba</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Perşembe</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Cuma</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Cumartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Pazar</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Açıklama</Data></Cell>";
			print "</Row>";
			  
			  $now = date("Y-m-d");
			  while($j < $ResultVehicle[0]["_count"])
			  {
			  	
			  	if(($ResultVehicle[$j]["GFDate"] < $now) && ($ResultVehicle[$j]["GSDate"] < $now) && 
			  	($ResultVehicle[$j]["RFDate"] < $now) && ($ResultVehicle[$j]["RSDate"] < $now))print "<Row ss:StyleID=\"s24\">";
			  	else print "<Row>";
			  	
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VNumberPlate"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VMark"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VModel"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VModelYear"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VCapacity1"]." + ".$ResultVehicle[$j]["VCapacity2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDependent"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDName"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDSirname"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDSSN"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDTelephone"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDDrivingLicence"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDTrafficLicense"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VServiceNo"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["Going"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultVehicle[$j]["GFTimeHours"]).":".ConvertIntToTime($ResultVehicle[$j]["GFTimeMinutes"])."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultVehicle[$j]["GSTimeHours"]).":".ConvertIntToTime($ResultVehicle[$j]["GSTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultVehicle[$j]["GFDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultVehicle[$j]["GSDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDistance"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDayMon"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDayTue"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDayWed"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDayThu"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDayFri"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDaySat"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["GDaySun"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["Returning"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultVehicle[$j]["RFTimeHours"]).":".ConvertIntToTime($ResultVehicle[$j]["RFTimeMinutes"])."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultVehicle[$j]["RSTimeHours"]).":".ConvertIntToTime($ResultVehicle[$j]["RSTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultVehicle[$j]["RFDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultVehicle[$j]["RSDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDistance"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDayMon"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDayTue"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDayWed"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDayThu"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDayFri"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDaySat"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["RDaySun"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDescription"]."</Data></Cell>";
				print "</Row>";
				$j++;
			  }
			  
			  print
			  "
				<Row>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
		  }
		  //VEHICLE END
	
		  //PASSENGER BEGIN
		  if(($PASSENGER OR $PASSENGERALL) && $PASSENGERSHOW)
		  {
			$j = 0;
			print "<Row ss:StyleID=\"s23\">";
			print "<Cell><Data ss:Type=\"String\">Adı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Soyadı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Sorumlu Adı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Sorumlu Soyadı</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Statüsü</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">T.C. Kimlik</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Telefon</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">E-mail</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Bölüm/Şube</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Sınıf No/Sicil No</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Kan Grubu</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Taşıma Bedeli</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Taksit Sayısı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Ödeme Şekli</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">İndirim Miktarı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">KDV Oranı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Pesinat</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Aracı Payı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Gidiş Adresi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Posta Kodu</Data></Cell>";
			print "<Cell><Data ss:Type=\"String\">Gidiş Semti</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş İlçesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş İli</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Başlangıç Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Bitiş Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Başlangıç Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Bitiş Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Mesafesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Pazartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Salı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Çarşamba</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Perşembe</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Cuma</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Cumartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Gidiş Pazar</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Adresi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Posta Kodu</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Semti</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş İlçesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş İli</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Başlangıç Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Bitiş Saati</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Başlangıç Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Bitiş Tarihi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Mesafesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Pazartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Salı</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Çarşamba</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Perşembe</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Cuma</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Cumartesi</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Dönüş Pazar</Data></Cell>";
			if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">Açıklama</Data></Cell>";
			print "</Row>";
			  
			 $now = date("Y-m-d");
			  while($j < $ResultPassenger[0]["_count"])
			  {
			  	$discount = 0;
				if($ResultPassenger[$j]["PDiscount"] > 0)
				{
					$discount = ($ResultPassenger[$j]["PPrice"] * ($ResultPassenger[$j]["PDiscount"]/100));
				}
				else if($ResultPassenger[$j]["PDiscount2"] > 0)
				{
					$discount = $ResultPassenger[$j]["PDiscount2"];
				}
				
			  	if(($ResultPassenger[$j]["GFDate"] < $now) && ($ResultPassenger[$j]["GSDate"] < $now) &&
			  	($ResultPassenger[$j]["RFDate"] < $now) && ($ResultPassenger[$j]["RSDate"] < $now))print "<Row ss:StyleID=\"s24\">";
			  	else print "<Row>";
				
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PName"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PSirname"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RName"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RSirname"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PStatus"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PSSN"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PTelephone"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PEmail"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PDepartment"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PDepartmentNo"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PBloodType"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$ResultPassenger[$j]["PPrice"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$ResultPassenger[$j]["PInstalment"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PPaymentType"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$discount."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$ResultPassenger[$j]["PTaxs"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$ResultPassenger[$j]["PTotalPayment"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"Number\">".$ResultPassenger[$j]["PMediatorPortion"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["Going"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PAddress"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PZipcode"]."</Data></Cell>";
				print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PProvince"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PState"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PCity"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultPassenger[$j]["GFTimeHours"]).":".ConvertIntToTime($ResultPassenger[$j]["GFTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultPassenger[$j]["GSTimeHours"]).":".ConvertIntToTime($ResultPassenger[$j]["GSTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultPassenger[$j]["GFDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultPassenger[$j]["GSDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDistance"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDayMon"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDayTue"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDayWed"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDayThu"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDayFri"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDaySat"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["GDaySun"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["Returning"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PAddress2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PZipcode2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PProvince2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PState2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PCity2"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultPassenger[$j]["RFTimeHours"]).":".ConvertIntToTime($ResultPassenger[$j]["RFTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertIntToTime($ResultPassenger[$j]["RSTimeHours"]).":".ConvertIntToTime($ResultPassenger[$j]["RSTimeMinutes"])."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultPassenger[$j]["RFDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".ConvertMysqlToHtmlDate($ResultPassenger[$j]["RSDate"], '.')."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDistance"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDayMon"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDayTue"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDayWed"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDayThu"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDayFri"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDaySat"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["RDaySun"]."</Data></Cell>";
				if($COMPONENT == "ALL" || $COMPONENT == "ORGANIZATIONALL" || $COMPONENT == "VEHICLEALL" || $COMPONENT == "PASSENGERALL")print "<Cell><Data ss:Type=\"String\">".$ResultPassenger[$j]["PDescription"]."</Data></Cell>";
				print "</Row>";
				$j++;
			  }
			  
			  print
			  "
				<Row>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
		  }
		  //PASSENGER END
  
		print
		"
		  <WorksheetOptions xmlns=\"urn:schemas-microsoft-com:office:excel\">
		  <Print>
		  <ValidPrinterInfo/>
		  <HorizontalResolution>300</HorizontalResolution>
		  <VerticalResolution>300</VerticalResolution>
		  </Print>
		  <Selected/>
		  <Panes>
		  <Pane>
		  <Number>3</Number>
		  <ActiveRow>1</ActiveRow>
		  </Pane>
		  </Panes>
		  <ProtectObjects>False</ProtectObjects>
		  <ProtectScenarios>False</ProtectScenarios>
		  </WorksheetOptions>
		  </Table>
		  </Worksheet>
		";
	}
	$i++;
  }
?>
</Workbook>
