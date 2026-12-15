<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://192.168.0.14/~ferditekin/refund/'; </script>");

error_reporting(E_ALL ^ E_NOTICE);
global $URLPE;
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

  print "<?xml version=\"1.0\" encoding=\"utf-8\"?>\n";
  print "<?mso-application progid=\"Excel.Sheet\"?>\n";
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
  </Style>
  </Styles>

<?php
  if(isset($_GET["COMPONENT"]))
  {
  	if($_GET["COMPONENT"] == "VEHICLE")
	{
		$COMPONENT = "VEHICLE";
		$PASSENGER = 0;
		$VEHICLE = 1;
		$ORGANIZATION = 0;
	}
  	else if($_GET["COMPONENT"] == "ORGANIZATION")
	{
		$COMPONENT = "ORGANIZATION";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 1;
	}
	else
	{
		$COMPONENT = "";
		$PASSENGER = 0;
		$VEHICLE = 0;
		$ORGANIZATION = 0;
	}
  }
  else
  {
	   $COMPONENT = "";
	   $PASSENGER = 0;
	   $VEHICLE = 0;
	   $ORGANIZATION = 0;
   }
  
  ConnectDb();
  
  $i = 0;
  if($ORGANIZATION || $VEHICLE || $PASSENGER)
  {
	  $rowcount = 0;
	  
	  if($VEHICLE == 1)
	  {
		  $query = "select * from Transport_OrgVehicle where (ORGID = '".$_SESSION['ORGID']."')";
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
	  else
	  {
	      $ResultVehicle[0]["_count"] = 0;
		  $VEHICLESHOW = 0;
	  }

	  if($ORGANIZATION == 1)
	  {
		  $query = "select * from Transport_OrgOrganization where (ORGID = '".$_SESSION['ORGID']."')";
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
	  else
	  {
	      $ResultOrganization[0]["_count"] = 0;
		  $ORGANIZATIONSHOW = 0;
	  }

	  if($rowcount > 0)
	  {
		  if($ORGANIZATIONSHOW)$ExcelName = "Organizasyon Tanımları";
		  else if($VEHICLESHOW)$ExcelName = "Araç Tanımları";
		  print
		  "
			  <Worksheet ss:Name=\"".$ExcelName."\">
			  <Table ss:ExpandedColumnCount=\"17\" ss:ExpandedRowCount=\"".($rowcount)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";

		  //ORGANIZATION BEGIN
		 if($ORGANIZATION && $ORGANIZATIONSHOW)
		 {
			  $j = 0;
			  print
			  "
				  <Row ss:StyleID=\"s23\">
				  <Cell><Data ss:Type=\"String\">Organizasyon Adı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Vergi Dairesi ve No</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sosyal Güvenlik Numarası</Data></Cell>
				  <Cell><Data ss:Type=\"String\">T.C. Kimlik</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Adres</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Posta Kodu</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Semt</Data></Cell>
				  <Cell><Data ss:Type=\"String\">İlçe</Data></Cell>
				  <Cell><Data ss:Type=\"String\">İl</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Telefon</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sorumlu Adı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sorumlu Soyadı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sorumlu T.C. Kimlik</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sorumlu Telefonu</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sorumlu Açıklaması</Data></Cell>
				  </Row>
			  ";
			  
			  while($j < $ResultOrganization[0]["_count"])
			  {		
				print
				"
				  <Row>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OrganizationName"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OTaxsNo"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OSSN2"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OSSN"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OAddress"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OZipcode"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OProvince"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OState"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OCity"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["OTelephone"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ORName"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ORSirname"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ORSSN"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ORTelephone"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultOrganization[$j]["ODescription"]."</Data></Cell>
				  </Row>
				";
				$j++;
			  }

		  }
		  //ORGANIZATION END
		  
		  //VEHICLE BEGIN
		  if($VEHICLE && $VEHICLESHOW)
		  {
			  $j = 0;
			  print
			  "
				  <Row ss:StyleID=\"s23\">
				  <Cell><Data ss:Type=\"String\">Araç Plakası</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Ruhsat No</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Markası</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Modeli</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Model Yılı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Araç No</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Türü</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Taşımacılık Ruhsatı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Kapasite</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Bağlı Olduğu Yer</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Araç Sahibi Adı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Araç Sahibi Soyadı</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Vergi Dairesi ve No</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Sosyal Güvenlik Numarası</Data></Cell>
				  <Cell><Data ss:Type=\"String\">T.C. Kimlik</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Telefonu</Data></Cell>
				  <Cell><Data ss:Type=\"String\">Açıklama</Data></Cell>
				  </Row>
			  ";
			  
			  while($j < $ResultVehicle[0]["_count"])
			  {
				print
				"
				  <Row>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VNumberPlate"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VLicenseNo"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VMark"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VModel"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VModelYear"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VType"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VNumber"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VTrafficLicense"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VCapacity1"]." + ".$ResultVehicle[$j]["VCapacity2"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDependent"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRName"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRSirname"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRTaxsNo"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRSSN2"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRSSN"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VRTelephone"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultVehicle[$j]["VDescription"]."</Data></Cell>
				  </Row>
				";
				$j++;
			  }

		  }
		  //VEHICLE END
  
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
