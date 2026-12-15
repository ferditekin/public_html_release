<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

error_reporting(E_ALL ^ E_NOTICE);
global $URLPE;
?>
<?php
	require_once("include/libpage.php");
?>
<?php
  if(isset($_GET["NODENUMBER"]))
  {
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$MID = str_replace(" ", "+",$_GET["NODENUMBER"]);
	$xordNode = $xorCrypt->decrypt($MID);
	if(is_numeric($xordNode));
	else $xordNode = 0;
  	
	$TREE = $xordNode;
  }
  else $TREE = 0;
  
  if($TREE > 0)
  {
  	$query = "select Name from Mtbf_Tree where ((Node='".$TREE."') AND User='".$_SESSION["USRID"]."')";
  	$ResultFile = FetchDb($query);
  }
  else
  {
  	$ResultFile["Name"] = $_LANG["Empty"];
  }
  
  if($ResultFile["Name"] == "")$ResultFile["Name"] = $_LANG["Empty"];

header('Pragma: public');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="'.$ResultFile["Name"].'.xls"');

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
 <Author>Polimore MTBF Calculator</Author>
  <LastAuthor>Polimore MTBF Calculator</LastAuthor>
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
  <Style ss:ID="s27">
   <NumberFormat ss:Format="[$-41F]0.00"/>
  </Style>
  <Style ss:ID="s28">
   <NumberFormat ss:Format="yyyy\-mm\-dd;@"/>
  </Style>
  </Styles>
<?php
  if(isset($_GET["COMPONENT"]))
  {
  	if($_GET["COMPONENT"] == "ALL")
	{
		$COMPONENT = "ALL";
		$COMPONENTSHOW = 1;
	}
	else
	{
		$COMPONENT = "";
		$COMPONENTSHOW = 0;
	}
  }
  else
  {
	$COMPONENT = "";
	$COMPONENTSHOW = 0;
  }
  
  ConnectDb();

  if($COMPONENT == "ALL")
  {
	  $query = "select count(*) from Mtbf_Components where (Tree='".$TREE."' AND LOGID='".$_SESSION["USRID"]."')";
	  $ResultTreeList2 = FetchDb($query);
	  if($ResultTreeList2["count(*)"] > 0)$COMPONENTSHOW = 1;
	  else $COMPONENTSHOW = 0;
	  
	  $query = "select * from Mtbf_Tree where ((Tree='".$TREE."' OR Tree='-".$TREE."') AND User='".$_SESSION["USRID"]."')";
	  $ResultTree = FetchDb2($query);
  }

		  	$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
			$xordTree = $xorCrypt->decrypt($MID);
			if(is_numeric($xordTree));
			else $xordTree = 0;
			
			$TREENUMBER = -$xordTree;
			$TREENAME = GetTreeName($TREENUMBER);
			$TREE = Tree($TREENUMBER);
			$LOGICTREE = $TREE;
			$PFTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
  
  $i = 0;
  while($i < $ResultTree[0]["_count"])
  {
	  $query = "select * from Mtbf_Components where (Node='".$ResultTree[$i]["Node"]."' AND LOGID='".$_SESSION["USRID"]."') order by Name";
	  $ResultTreeList = FetchDb2($query);
	  if($ResultTreeList[0]["_count"] > 0)$COMPONENTSHOW = 1;
	  else $COMPONENTSHOW = 1;
		  
	  $rowcount = $ResultTreeList[0]["_count"] + 5;
	 
	  if($rowcount > 0 && $COMPONENTSHOW)
	  {
		  print
		  "
			  <Worksheet ss:Name=\"".$ResultTree[$i]["Name"]."\">
			  <Table ss:ExpandedColumnCount=\"9\" ss:ExpandedRowCount=\"".($rowcount)."\" x:FullColumns=\"1\" x:FullRows=\"1\">
			  <Column ss:Index=\"1\" ss:AutoFitWidth=\"0\" ss:Width=\"154.5\"/>";

		  //COMPONENT BEGIN
		 if($COMPONENTSHOW > 0)
		 {
			  $j = 0;
			  print
			  "
				  <Row ss:StyleID=\"s23\">
				  <Cell><Data ss:Type=\"String\">".$_LANG['Reference']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['FR']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['PFTA']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['Cost']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['SectionName']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['PartName']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['DateName']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['TimeName']."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$_LANG['Info']."</Data></Cell>  
				  </Row>
			  ";

			  while($j < $ResultTreeList[0]["_count"])
			  {		
				print
				"
				  <Row>
				  <Cell><Data ss:Type=\"String\">".$ResultTreeList[$j]["Name"]."</Data></Cell>
				  <Cell><Data ss:Type=\"Number\">".$ResultTreeList[$j]["mtbf"]."</Data></Cell>
				  <Cell><Data ss:Type=\"Number\">".$ResultTreeList[$j]["PFTA"]."</Data></Cell>
				  <Cell><Data ss:Type=\"Number\">".$ResultTreeList[$j]["COST"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$WEB[$URLPE["Language"]][$ResultTreeList[$j]["SECTIONNO"]]["Title"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$WEB[$URLPE["Language"]][$ResultTreeList[$j]["PARTNO"]]["Title"]."</Data></Cell>
				  <Cell ss:StyleID=\"s28\"><Data ss:Type=\"String\">".$ResultTreeList[$j]["Date"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultTreeList[$j]["Time"]."</Data></Cell>
				  <Cell><Data ss:Type=\"String\">".$ResultTreeList[$j]["INFO"]."</Data></Cell>
				  </Row>
				";
				$j++;
			  }

			if($PFTA[$ResultTree[$i]["Node"]]["MTBF"] == "&infin;")$mtbfsubtotal = "<Cell><Data ss:Type=\"String\">∞</Data></Cell>";
			else $mtbfsubtotal = "<Cell><Data ss:Type=\"Number\">".$PFTA[$ResultTree[$i]["Node"]]["MTBF"]."</Data></Cell>";
			if($PFTA[$ResultTree[$i]["Node"]]["TOTAL"] == "CUTSET")$pftasubtotal = "<Cell><Data ss:Type=\"String\">".$PFTA[$ResultTree[$i]["Node"]]["TOTAL"]."</Data></Cell>";
			else $pftasubtotal = "<Cell><Data ss:Type=\"Number\">".$PFTA[$ResultTree[$i]["Node"]]["TOTAL"]."</Data></Cell>";
			  print
			  "
				<Row ss:StyleID=\"s23\">
				<Cell><Data ss:Type=\"String\">".$_LANG['MTBFSubTotal']."</Data></Cell>
				".$mtbfsubtotal."
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
			  print
			  "
				<Row ss:StyleID=\"s23\">
				<Cell><Data ss:Type=\"String\">".$_LANG["PFTASubTotal"]."</Data></Cell>
				".$pftasubtotal."
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
			  print
			  "
				<Row ss:StyleID=\"s23\">
				<Cell><Data ss:Type=\"String\">".$_LANG['FITSubTotal']."</Data></Cell>
				<Cell><Data ss:Type=\"Number\">".$PFTA[$ResultTree[$i]["Node"]]["FIT"]."</Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
			  print
			  "
				<Row ss:StyleID=\"s23\">
				<Cell><Data ss:Type=\"String\">".$_LANG['COSTSubTotal']."</Data></Cell>
				<Cell><Data ss:Type=\"Number\">".$PFTA[$ResultTree[$i]["Node"]]["COST"]."</Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				<Cell><Data ss:Type=\"String\"></Data></Cell>
				</Row>
			  ";
		  }
		  //COMPONENT END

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
