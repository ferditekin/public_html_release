<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template;

if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != 0)
if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
{
?>
<?php
$ErrorCount = 0;
if(isset($_GET["REID"]))
{
	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$REID = str_replace(" ", "+",$_GET["REID"]);
	$REID = $xorCrypt->decrypt($REID);
	*/

	$xorCrypt = $_GET["REID"];
	$REID = $xorCrypt;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
	{
		$action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]);
		print "<form method='post' action='".$action."'><fieldset>";
		print "<input type='hidden' value='".$_GET["SearchQ"]."' name='SearchQ' />";
		print "<input type='hidden' value='OK' name='SearchS' />";
		print "<input type='submit' name='ViewBack' value='&lt; &lt; Geri' />";
		print "</fieldset></form><br />";
		
		print InvoiceView($_GET["REID"], "INV");
		print InvoiceFault($_GET["REID"], "INV");
		print InvoiceFault2($_GET["REID"], "INV");
		print InvoiceView($_GET["REID"], "OUV");
	}
}
else if(isset($_GET["DEID"]))
{
	
	if($_GET["ARCHIVE1"])
	{
		print "<b>Aşağıdaki faturayı arşivden çıkarıp işlem listesine aktarmak üzeresiniz. Son olarak onay kaldır işlemini tekrarlayınız.</b><br /><br />";
	}
	else if($_GET["ARCHIVE2"])
	{	

		$xorCrypt = $_GET["DEID"];
		$DEID = $xorCrypt;
		
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
		{
			$query = "update Refund_INV set INVCTRL10='0' where (INVID='".$DEID."' AND INVORGID='".$_SESSION["ORGID"]."')";
			QueryDb($query);
			print "Fatura onay arşivinden kaldırıldı. Bu faturayı artık işlem havuzundan takip edebilirsiniz.";
		}
	}
}
?>

<?php
if(!isset($_GET["REID"]))
{
?>
<script type="text/javascript">
function toggleDisplay(tbl) {
   if (!tbl) return;

   const isVisible = tbl.getAttribute('data-rows-visible') !== 'false';
   
   for (const row of Array.from(tbl.rows)) {
      if (row.className !== "CreateEventboardHead") {
         row.style.display = isVisible ? "none" : "";
      }
   }

   tbl.setAttribute('data-rows-visible', !isVisible);
}
</script>

<table id="theTable" border="0" width="100%">
   <tr class="CreateEventboardHead">
      <td>
		<table width="100%"><tr><td> 
		<form style="margin: 0px;" method="post" action="<?php print "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>">
		<fieldset>
		Fatura Kriteri: <input type="text" name="SearchQ" />
		<input type="submit" name="SearchS" value="Fatura Ara" />
		</fieldset></form>
		</td><td>    
		<?php print "Arama kriterlerini genişlet"; ?> 
		<button onclick="toggleDisplay(document.getElementById('theTable'))"> + </button>
		<?php
			if($ErrorCount == 0)
			{
				;
			}
			else if($ErrorCount > 0)
			{
				print "<table width='100%'><tr><td class='attension1'>".$ErrorMessage."</td></tr></table><br />";
			}
			else
			{
				print "<table width='100%'><tr><td class='success1'>".$ErrorMessage."</td></tr></table><br />";
			}
		?>
		</td></tr></table>
      </td>
   </tr>
   <tr>
      <td class="CreateEventboardBody">
	  <form method="post" action="<?php if(isset($Action)) print $Action; ?>" ><fieldset>
      <table width="100%">
      <tr>
      <td><?php print "Fatura No"; ?>:</td>
      <td><input type="text" name="SearchQ" /> <input type="submit" value="Fatura Ara" name="SearchS" /></td>
      </tr>
      <tr>
      <td></td>
      <td></td>
      </tr>
      </table>
      </fieldset></form>
      </td>
   </tr>
</table>

<script type="text/javascript">
	toggleDisplay(document.getElementById('theTable'));
</script><br />

	<?php 
		if(($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management") AND (isset($_POST["SearchS"]) OR isset($_GET["ARCHIVE1"]) OR isset($_GET["ARCHIVE2"])))
		{
			if(isset($_GET["ARCHIVE1"]))
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$DEID = str_replace(" ", "+",$_GET["DEID"]);
				$DEID = $xorCrypt->decrypt($DEID);
				*/

				$xorCrypt = $_GET["DEID"];
				$DEID = $xorCrypt;
				
				$where2 = " AND INVID='".$DEID."' ";
				$archivex = "&amp;ARCHIVE2=OK";
			}
			else if(isset($_GET["ARCHIVE2"]))
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$DEID = str_replace(" ", "+",$_GET["DEID"]);
				$DEID = $xorCrypt->decrypt($DEID);
				*/
				
				$xorCrypt = $_GET["DEID"];
				$DEID = $xorCrypt;

				$where2 = " AND INVID='".$DEID."' ";
				$archivex = "&amp;ARCHIVE1=OK";
			}
			else
			{
				$archivex = "&amp;ARCHIVE1=OK";
				$where2 = "";
			}
			
			if(isset($_POST["SearchQ"]) && $_POST["SearchQ"] != "")$searcq = "&amp;SearchQ=".$_POST["SearchQ"];
			else $searcq = "&amp;SearchQ=";

			if(isset($_GET["SearchQ"]) && $_GET["SearchQ"] != "")$searcq = "&amp;SearchQ=".$_GET["SearchQ"];
			else $searcq = "&amp;SearchQ=";

			$ResultM[0]["_count"] = 0;
			
			if($_POST["SearchQ"] != "" OR isset($_GET["ARCHIVE1"]) OR isset($_GET["ARCHIVE2"]))
			{
				$where = " AND (INVNo='".$_POST["SearchQ"]."' OR INVMusteriAdi like '%".$_POST["SearchQ"]."%') ";
			
				$querym = "select * from Refund_INV where INVORGID='".$_SESSION["ORGID"]."' ".$where." ".$where2." order by INVNo";
				$ResultM = FetchDb2($querym);
				
				$querym = "select * from Refund_User where ORGID='".$_SESSION["ORGID"]."' order by UID";
					$ResultUList = FetchDb2($querym);
				
				$USERLISTR[0]["_count"] = 0;
				$USERLISTR[0]["Name"] = "Boş";
				for($i = 0; $i <  $ResultUList[0]["_count"]; $i++)
				{
					$USERLISTR[$ResultUList[$i]["UID"]]["Name"] = $ResultUList[$i]["UNAME"]." ".$ResultUList[$i]["USIRNAME"].", \n".$ResultUList[$i]["UCOMPANY"].", \n".$ResultUList[$i]["UILA"];
				}
			}
			else
			{
				$ResultM[0]["_count"] = 0;
			}
		}
	?>
		<fieldset>                    
        <legend><b><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" style="margin: 0 auto; border: 0px;" title="Fatura Özel İşlem Listesi" alt="Fatura Özel İşlem Listesi" /> '; ?><?php print "Fatura Özel İşlem Listesi"; ?></b></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><b>Fatura No</b></td>
                <td><b>Müşteri Adı</b></td>
                <td><b>Göster</b></td>
                <td><b>Hata</b></td>
                <td><b>1</b></td>
                <td><b>2</b></td>
                <td><b>3</b></td>
                <td><b>4</b></td>
                <td><b>Bekleme</b></td>
                <td><b>Hata</b></td>
                <td><b>İade</b></td>
                <td><b>Onay</b></td>
                <td><b>Arşiv</b></td>
                <td><b>Onay Kaldır</b></td>
              </tr>
              <?php
			  if(isset($ResultM[0]["_count"]) != "");
			  else $ResultM[0]["_count"] = 0;

			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr style="background-color: #DDDDDD;">';
					else echo '<tr style="background-color: #EEEEEE;">';
					//else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["INVID"]);
					*/

					$xorCrypt = $ResultM[$i]["INVID"];
					$EID = $xorCrypt;
					
					if($ResultM[$i]["INVCTRL1"])
					{
						$ctrl1 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL1"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL1"]]["Name"]."' />";
					}
					else $ctrl1 = "";
					
					if($ResultM[$i]["INVCTRL2"])
					{
						$ctrl2 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;'  title='".$USERLISTR[$ResultM[$i]["INVCTRL2"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL2"]]["Name"]."' />";
					}
					else $ctrl2 = "";
					
					if($ResultM[$i]["INVCTRL3"])
					{
						$ctrl3 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL3"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL3"]]["Name"]."' />";
					}
					else $ctrl3 = "";
					
					if($ResultM[$i]["INVCTRL4"])
					{
						$ctrl4 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL4"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL4"]]["Name"]."' />";
					}
					else $ctrl4 = "";
					
					if($ResultM[$i]["INVCTRL6"])
					{
						$ctrl6 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL6"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL6"]]["Name"]."' />";
					}
					else $ctrl6 = "";
					
					if($ResultM[$i]["INVCTRL7"])
					{
						$ctrl7 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL7"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL7"]]["Name"]."' />";
					}
					else $ctrl7 = "";
					
					if($ResultM[$i]["INVCTRL8"])
					{
						$ctrl8 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL8"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL8"]]["Name"]."' />";
					}
					else $ctrl8 = "";
					
					if($ResultM[$i]["INVCTRL9"])
					{
						$ctrl9 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL9"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL9"]]["Name"]."' />";
					}
					else $ctrl9 = "";
					
					if($ResultM[$i]["INVCTRL10"])
					{
						$ctrl10 = "<img src='".$HOSTNAME.$template."16-em-check-grey-1.gif' width='16' height='16' style='margin: 0 auto; border: 0px;' title='".$USERLISTR[$ResultM[$i]["INVCTRL10"]]["Name"]."' alt='".$USERLISTR[$ResultM[$i]["INVCTRL10"]]["Name"]."' />";
					}
					else $ctrl10= "";
					
					if($ResultM[$i]["INVCTRL10"] > 0)
					{
						$onay = '<a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).$archivex.'amp;DEID='.$EID.$searcq.'"><img src="'.$HOSTNAME.$template.'16-em-cross.gif" width="16" height="16" style="margin: 0 auto; border: 0px; alt="Arşivden Çıkar : '.$ResultM[$i]["INVNo"].'" title="Arşivden Çıkar : '.$ResultM[$i]["INVNo"].'"></a>';
					}
					else $onay = "";
					
					$goster = '<a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;REID='.$EID.$searcq.'"><img src="'.$HOSTNAME.$template.'layout_recovery.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster : '.$ResultM[$i]["INVNo"].'" title="Göster : '.$ResultM[$i]["INVNo"].'" /></a>';
					
						
					echo "<td>".$ResultM[$i]["INVNo"]."</td>";
					echo "<td>".$ResultM[$i]["INVMusteriAdi"]."</td>";
					echo "<td>".$goster."</td>";
					echo "<td align='center'>".$ResultM[$i]["INVHATSayac"]."</td>";
					print "<td align='center'>".$ctrl1."</td>";
					print "<td align='center'>".$ctrl2."</td>";
					print "<td align='center'>".$ctrl3."</td>";
					print "<td align='center'>".$ctrl4."</td>";
					print "<td align='center'>".$ctrl6."</td>";
					print "<td align='center'>".$ctrl7."</td>";
					print "<td align='center'>".$ctrl8."</td>";
					print "<td align='center'>".$ctrl9."</td>";
					print "<td align='center'>".$ctrl10."</td>";
					echo '<td align="center">'.$onay.'</td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
          </fieldset>

<?php
}
}
else
print "Access denied.";
?>