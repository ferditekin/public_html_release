<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $mysqli;

if($_SESSION["USRID"] != 0)
{
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
<?php
$ErrorCount = 0;
if(isset($_POST["Update"]))
{
	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$CurrentID = str_replace(" ", "+",$_POST["CurrentID"]);
	$CurrentID = $xorCrypt->decrypt($CurrentID);
	*/

	$xorCrypt = $_POST["CurrentID"];
	$CurrentID = $xorCrypt;	
	
	$Adi = $_POST["Adi"];
	$Kodu = $_POST["Kodu"];
	$Renk = $_POST["Renk"];
	$Renk2 = $_POST["Renk2"];
	$Yazi1 = $_POST["Yazi1"];
	$Yazi2 = $_POST["Yazi2"];
	$Yazi3 = $_POST["Yazi3"];
	
	if($Renk2 != "#"){ $Renk = $Renk2;}
	else ;

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$INVID = str_replace(" ", "+",$_POST["INVID"]);
	$INVID = $xorCrypt->decrypt($INVID);
	*/
	
	$xorCrypt = $_POST["INVID"];
	$INVID = $xorCrypt;

	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Kodu == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Kodu hatalı";
	}
	else if($Renk == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Rengi hatalı.";
	}
	else if($Yazi1 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Hata yazısı hatalı.";
	}
	else if($Yazi2 == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Mail yazısı hatalı.";
	}
	else if($Yazi3 == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "Firma yazısı hatalı.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Güncelleme işlemi basarıyla tamamlandı.";
		
		$sql = "update Refund_HAT set HATUID2=\"".$_SESSION["USRID"]."\", HATINVID=\"".$INVID."\", HATAdi=\"".$Adi."\", HATKodu=\"".$Kodu."\", HATRenk=\"".$Renk."\", 
		HATYazi1=\"".$Yazi1."\", HATYazi2=\"".$Yazi2."\", HATYazi3=\"".$Yazi3."\"
		where HATID=\"".$CurrentID."\" AND HATUID=\"".$_SESSION["USRID"]."\"";
		$ResultUpdate = QueryDb($sql);
		
		InvoiceFaultCount($_POST["INVID"]);
		
		$str = "select INVHATSayac from Refund_INV where INVID='".$INVID."'";
		$ResultMail = FetchDb($str);
		if($ResultMail->INVHATSayac > 0){InvoiceFaultMail($_POST["INVID"]);}
	}
}
else if(isset($_POST["Create"]))
{
	$Renk = "";
	if(isset($_POST["HAKID"]))
	{
		$sql = "select * from Refund_HAK where HAKID='".$_POST["HAKID"]."' AND HAKORGID='".$_SESSION["ORGID"]."'";
		$ResultHAK = FetchDb($sql);
		
		if($_POST["HAKID"] != "")$Adi = $ResultHAK->HAKAdi;
		else $Adi = "";
		if(isset($ResultHAK->HAKKodu))$Kodu = $ResultHAK->HAKKodu;
		if(isset($ResultHAK->HAKRenk))$Renk = $ResultHAK->HAKRenk;
		if(isset($ResultHAK->HAKYazi1))$Yazi1 = $ResultHAK->HAKYazi1;
		if(isset($ResultHAK->HAKYazi2))$Yazi2 = $ResultHAK->HAKYazi2;
		if(isset($ResultHAK->HAKYazi3))$Yazi3 = $ResultHAK->HAKYazi3;
	}
	else
	{
		$Adi = $_POST["Adi"];
		$Kodu = $_POST["Kodu"];
		$Renk = $_POST["Renk"];
		$Renk2 = $_POST["Renk2"];
		$Yazi1 = $_POST["Yazi1"];
		$Yazi2 = $_POST["Yazi2"];
		$Yazi3 = $_POST["Yazi3"];
		
		if($Renk2 != "#"){ $Renk = $Renk2;}
		else ;
	}

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$INVID = str_replace(" ", "+",$_POST["INVID"]);
	$INVID = $xorCrypt->decrypt($INVID);
	*/

	$xorCrypt = $_POST["INVID"];
	$INVID = $xorCrypt;
	
	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Kodu == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Kodu hatalı";
	}
	else if($Renk == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Rengi hatalı.";
	}
	else if($Yazi1 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Hata yazisi hatalı.";
	}
	else if($Yazi2 == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Mail yazisi hatalı.";
	}
	else if($Yazi3 == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "Firma yazisi hatalı.";
	}
	else
	{
		$ErrorCount = -2;
		$ErrorMessage = "Hata kodu ekleme işlemi tamamlandı.";

		$sql = "INSERT INTO `Refund_HAT` 
		( `HATINVID` , `HATUID` , `HATORGID` , `HATUID2` , `HATORGID2` , `HATKodu` , `HATRenk` , `HATAdi` , `HATYazi1` , `HATYazi2` , `HATYazi3` )
		VALUES (
		'".$INVID."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."',  '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$Kodu."', '".$Renk."', '".$Adi."', '".$Yazi1."', '".$Yazi2."', '".$Yazi3."'
		);";
		
		$ResultInsert = QueryDb($sql);
		
		InvoiceFaultCount($_POST["INVID"]);
		
		$str = "select INVHATSayac from Refund_INV where INVID='".$INVID."'";
		$ResultMail = FetchDb($str);
		if($ResultMail->INVHATSayac > 0){InvoiceFaultMail($_POST["INVID"]); }
	}
}
else if(isset($_POST["Message"]))
{
	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$CurrentID = str_replace(" ", "+",$_POST["CurrentID"]);
	$CurrentID = $xorCrypt->decrypt($CurrentID);
	*/

	$xorCrypt = $_POST["CurrentID"];
	$CurrentID = $xorCrypt;

	$Yazi4 = $_POST["INVMessage"];

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$INVID = str_replace(" ", "+",$_POST["INVID"]);
	$INVID = $xorCrypt->decrypt($INVID);
	*/

	$xorCrypt = $_POST["INVID"];
	$INVID = $xorCrypt;
	
	if($Yazi4 == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Mesaj hatalı.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Güncelleme işlemi basarıyla tamamlandı.";
		
		$sql = "update Refund_HAT set HATUID2=\"".$_SESSION["USRID"]."\",
		HATYazi4=\"".$Yazi4."\"
		where HATID=\"".$CurrentID."\" AND HATORGID=\"".$_SESSION["ORGID"]."\"";
		$ResultUpdate = QueryDb($sql);
	}
}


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

	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$INVID = str_replace(" ", "+",$_GET["ID"]);
	$INVID = $xorCrypt->decrypt($INVID);
	*/

	$xorCrypt = $_GET["ID"];
	$INVID = $xorCrypt;
	
	$query = "select * from Refund_HAT where (HATID='".$REID."' AND HATINVID='".$INVID."' AND HATORGID='".$_SESSION["ORGID"]."')";
	$ResultQE = FetchDb($query);
	
	$Adi = $ResultQE->HATAdi;
	$Kodu = $ResultQE->HATKodu;
	$Renk = $ResultQE->HATRenk;
	$Yazi1 = $ResultQE->HATYazi1;
	$Yazi2 = $ResultQE->HATYazi2;
	$Yazi3 = $ResultQE->HATYazi3;
	$Yazi4 = $ResultQE->HATYazi4;
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white.gif" align="absmiddle" title="Hata Bildirimi" alt="Hata Bildirimi" /> '; ?><?php print "Hata Bildirimi"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr> 
                <td>
			
				<table width="100%"><tr valign="top"><td>

	  <form method="POST" action="<?php print $Action; ?>" >
      <table>
      <tr >
      <td><?php print "<strong>Hata Kodu</strong>"; ?>:</td>
      <td><?php print $Kodu; ?></td>
      </tr>
      <tr>
      <td><?php print "<strong>Hata Rengi</strong>"; ?>:</td>
      <td bgcolor='<?php print $Renk; ?>'><?php print $Renk; ?></td>
      </tr>
      <tr>
      <td><?php print "<strong>Hata Adı</strong>"; ?>:</td>
      <td><?php print $Adi; ?></td>
      </tr>
      <tr>
      <td><?php print "<strong>Hata Mesajı</strong>"; ?>:</td>
      <td><?php print html_entity_decode($Yazi1, ENT_QUOTES); ?>
      </td>
      </tr>
      <tr>
      <td><?php print "<strong>Mail Mesajı</strong>"; ?>:</td>
      <td><?php print html_entity_decode($Yazi2, ENT_QUOTES); ?>
      </td>
      </tr>
      <tr>
      <td><?php print "<strong>Firma Mesajı</strong>"; ?>:</td>
      <td><?php print html_entity_decode($Yazi3, ENT_QUOTES); ?>
      </td>
      </tr>
      <tr>
      <td><?php print "<strong>Cevap Mesajı</strong>"; ?>:</td>
      <td><?php print html_entity_decode($Yazi4, ENT_QUOTES); ?>
      </td>
      </tr>
      </table>
      </form>
				</td></tr></table>
				<?php
				
				echo $Metin."<br /><br />";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FAULTVIEW=OK&ID=".$_GET["ID"];
				?>
				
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
				
				<form method="POST" action="<?php print $Action; ?>" >
					<input type="submit" value="Hata Bildirimleri Listesi" name="<?php print "FaultText"; ?>">
				</form>

				</td>
              </tr>
            </table>
          </fieldset>
          </td></tr></table>
<?php
}
else if(isset($_GET["DEID"]))
{
	/*
	$xorCrypt = new xorCrypt();
	$xorCrypt->set_key($_SESSION["XCRYPT"]);
	$DEID = str_replace(" ", "+",$_GET["DEID"]);
	$DEID = $xorCrypt->decrypt($DEID);
	*/
	
	$xorCrypt = $_GET["DEID"];
	$DEID = $xorCrypt;

	$query = "delete from Refund_HAT where (HATID='".$DEID."' AND HATUID='".$_SESSION["USRID"]."')";
	QueryDb($query);
	
	InvoiceFaultCount($_GET["ID"]);
}
?>

<?php
if(!isset($_GET["REID"]))
{
?>
<script type="text/javascript">
var rowVisible = true;
function toggleDisplay(tbl) {
   var tblRows = tbl.rows;
   for (i = 0; i < tblRows.length; i++)
   {
      if (tblRows[i].className != "CreateEventboardHead")
      {
         tblRows[i].style.display = (rowVisible) ? "none" : "";
      }
   }
   rowVisible = !rowVisible;
}
</script>

<table id="theTable" border="0" width="100%">
   <tr class="CreateEventboardHead">
      <td>
		
		<table><tr><td>
		<?php print "Yeni Hata Bildirimi Oluştur "; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
		Hazır Listeden Ekle
		</td>
		<td>
		
		<?php
			echo
			'
			<form method="POST" style="margin: 0px;" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&FAULTVIEW=OK&ID='.$_GET["ID"].'">
			';
			$QueryS = "select HAKID, HAKAdi from Refund_HAK where HAKORGID='".$_SESSION["ORGID"]."' order by HAKAdi";
			ComboBoxList3($QueryS, "HAKID", NULL, "Hazır hatardan seçim yapın.", "HAKID", "HAKAdi");
			echo '<input type="submit" value="Hazır Listeden Ekle" name="Create">';
			echo '<input type="hidden" value="'.$_GET["ID"].'" name="INVID">';
			echo '</form>';
		
		?>
		</td></tr></table>
		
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
      
      </td>
   </tr>
   <tr>
      <td class="CreateEventboardBody">
      
		<?php
		if(isset($_GET["EEID"]))
		{
			echo '<script type="text/javascript">
			toggleDisplay(document.getElementById(\'theTable\'));
			</script>';

			/*			
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$EEID = str_replace(" ", "+",$_GET["EEID"]);
			$EEID = $xorCrypt->decrypt($EEID);
			*/

			$xorCrypt = $_GET["EEID"];
			$EEID = $xorCrypt;
	
			$sql = "select * from Refund_HAT where HATUID='".$_SESSION["USRID"]."' AND HATID='".$EEID."'";
			$ResultEvent = FetchDb($sql);
			
			$Adi = $ResultEvent->HATAdi;
			$Kodu = $ResultEvent->HATKodu;
			$Renk = $ResultEvent->HATRenk;
			$Yazi1 = $ResultEvent->HATYazi1;
			$Yazi2 = $ResultEvent->HATYazi2;
			$Yazi3 = $ResultEvent->HATYazi3;
			$INVID = $_GET["ID"]; // $ResultEvent["HATINVID"];
			
			if($ResultEvent->HATID != "")
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["HATID"]);
				*/

				$xorCrypt = $ResultEvent->HATID;
				$CurrentID = $xorCrypt;

				$EditButton = "Güncelle";
				$SubmitButton = "Update";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FAULTVIEW=OK&REID=".$CurrentID."&ID=".$_GET["ID"];
			}
			else
			{
				$Adi = "";
				$Kodu = "";
				$Renk = "";
				$Yazi1 = "";
				$Yazi2 = "";
				$Yazi3 = "";
				
				$CurrentID = 0; 
				$EditButton = "Ekle";
				$SubmitButton = "Create";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FAULTVIEW=OK&ID=".$_GET["ID"];
			}
		}
		else
		{	
			$Adi = "";
			$Kodu = "";
			$Renk = "";
			$Yazi1 = "";
			$Yazi2 = "";
			$Yazi3 = "";
				
			$INVID = $_GET["ID"];
			$MessageText1 = "";
			$MessageText2 = "";
			$MessageText3 = "";
			$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FAULTVIEW=OK&ID=".$_GET["ID"];
			$EditButton = "Ekle";
			$SubmitButton = "Create";
		}
		?>
	  <form method="POST" action="<?php print $Action; ?>" >
      <table>
      <tr >
      <td><?php print "Hata Kodu"; ?>:</td>
      <td><input type="text" value="<?php print $Kodu; ?>" name="Kodu"></td>
      </tr>
      <tr>
      <td><?php print "Hata Rengi"; ?>:</td>
      <td bgcolor='<?php print $Renk; ?>'><input type="text" value="<?php print $Renk; ?>" name="Renk">
		<?php
        $chrno = 55;
        print "<select name='Renk2'><option value='#'>Hazır renklerden seç.</option>";
		for($ri=5; $ri < 16; $ri++)
		{
			for($gi=0; $gi < 10; $gi++)
			{
				for($bi=0; $bi < 10; $bi++)
				{
					if($ri < 10)$red = $ri."".$ri;
					else $red = chr($chrno+$ri).chr($chrno+$ri);
					if($gi < 10)$green = $gi."".$gi;
					else $green = chr($chrno+$gi).chr($chrno+$gi);
					if($bi < 10)$blue = $bi."".$bi;
					else $blue = chr($chrno+$bi).chr($chrno+$bi);
					$renk = $red.$green.$blue;
					if($Renk == "#".$renk)print "<option selected style='background-color:#".$renk."' value='#".$renk."'>".$renk."</option>";
					print "<option style='background-color:#".$renk."' value='#".$renk."'>".$renk."</option>";
				}
				
			}
		}
		print "</select>";
		?>
      </td>
      </tr>
      <tr>
      <td><?php print "Hata Adı"; ?>:</td>
      <td><input type="text" value="<?php print $Adi; ?>" name="Adi"></td>
      </tr>
      <tr>
      <td><?php print "Hata Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="80" name="Yazi1"><?php print html_entity_decode($Yazi1, ENT_QUOTES); ?></textarea>
      </td>
      </tr>
      <tr>
      <td><?php print "Mail Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="80" name="Yazi2"><?php print html_entity_decode($Yazi2, ENT_QUOTES); ?></textarea>
      </td>
      </tr>
      <tr>
      <td><?php print "Firma Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="80" name="Yazi3"><?php print html_entity_decode($Yazi3, ENT_QUOTES); ?></textarea>
      <input type="hidden" value="<?php if(isset($CurrentID))print $CurrentID; ?>" name="CurrentID">
      <input type="hidden" value="<?php print $INVID; ?>" name="INVID">
      <input type="hidden" value="OK" name="<?php print $SubmitButton; ?>">
      </td>
      </tr>
      <tr>
      <td colspan="2" align="center"><input type="submit" value="<?php print $EditButton; ?>" name="AddEvent"></td>
      </tr>
      </table>
      </form>
      </td>
   </tr>
</table>

<script type="text/javascript">
	toggleDisplay(document.getElementById('theTable'));
</script><br />

	<?php 
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$INVID = str_replace(" ", "+",$_GET["ID"]);
		$INVID = $xorCrypt->decrypt($INVID);
		*/

		$xorCrypt = $_GET["ID"];
		$INVID = $xorCrypt;

		$querym = "select * from Refund_HAT where HATUID='".$_SESSION["USRID"]."' AND HATINVID='".$INVID."' order by HATRenk, HATKodu ASC";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" align="absmiddle" title="Bana Ait Hata Bildirimler" alt="Bana Ait Hata Bildirimleri" /> '; ?><?php print "Bana Ait Hata Bildirimleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Hata Kodu</strong></td>
                <td><strong>Renk</strong></td>
                <td><strong>Hata Adı</strong></td>
                <td><strong>Hata Mesajı</strong></td>
                <td><strong>Mail Mesajı</strong></td>
                <td><strong>Firma Mesajı</strong></td>
                <td><strong>Sil</strong></td>
                <td><strong>Düzenle</strong></td>
                <td><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr bgcolor="#DDDDDD">';
					else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["HATID"]);
					*/

					$xorCrypt = $ResultM[$i]["HATID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["HATKodu"]."</td>
					<td bgcolor='".$ResultM[$i]["HATRenk"]."'>".$ResultM[$i]["HATRenk"]."</td>
					<td>".$ResultM[$i]["HATAdi"]."</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi1"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi2"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi3"],0,10)."...</td>";
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;FAULTVIEW=OK&amp;DEID='.$EID.'&amp;ID='.$_GET["ID"].'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" border="0" alt="Sil : '.$ResultM[$i]["HATKodu"].'" title="'.$_LANG["Delete"].' : '.$ResultM[$i]["HATKodu"].'"></a></td>';
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;FAULTVIEW=OK&amp;EEID='.$EID.'&amp;ID='.$_GET["ID"].'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" border="0" alt="Düzenle : '.$ResultM[$i]["HATKodu"].'" title="'.$_LANG["Edit"].' : '.$ResultM[$i]["HATKodu"].'"></a></td>';
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;FAULTVIEW=OK&amp;REID='.$EID.'&amp;ID='.$_GET["ID"].'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" border="0" alt="Göster : '.$ResultM[$i]["HATKodu"].'" title="Göster : '.$ResultM[$i]["HATKodu"].'"></a></td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
          </fieldset>
	<?php
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$INVID = str_replace(" ", "+",$_GET["ID"]);
		$INVID = $xorCrypt->decrypt($INVID);
		*/
		
		$xorCrypt = $_GET["ID"];
		$INVID = $xorCrypt;

		$ResultM = NULL;
		$querym = "select * from Refund_HAT where HATORGID ='".$_SESSION["ORGID"]."' AND HATUID!='".$_SESSION["USRID"]."' AND HATINVID ='".$INVID."' order by HATRenk, HATKodu ASC";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" align="absmiddle" title="Diğer Hata Bildirimleri" alt="Diğer Hata Bildirimleri" /> '; ?><?php print "Diğer Hata Bildirimleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Hata Kodu</strong></td>
                <td><strong>Renk</strong></td>
                <td><strong>Hata Adı</strong></td>
                <td><strong>Hata Mesajı</strong></td>
                <td><strong>Mail Mesajı</strong></td>
                <td><strong>Firma Mesajı</strong></td>
                <td><strong>Cevap Yaz</strong></td>
                <td><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr bgcolor="#DDDDDD">';
					else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["HATID"]);
					*/

					$xorCrypt = $ResultM[$i]["HATID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["HATKodu"]."</td>
					<td bgcolor='".$ResultM[$i]["HATRenk"]."'>".$ResultM[$i]["HATRenk"]."</td>
					<td>".$ResultM[$i]["HATAdi"]."</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi1"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi2"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HATYazi3"],0,10)."...</td>";
					echo '<td>
					<form method="post" style="margin: 0px;" action="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;FAULTVIEW=OK&amp;CEID='.$EID.'&amp;ID='.$_GET["ID"].'">
					<input type="text" value="" maxlength="250" size="8" name="INVMessage">
					<input type="hidden" value="OK" name="Message">
					<input type="hidden" value="'.$EID.'" name="CurrentID">
					<input type="submit" value="Gönder" name="INVMessageSubmit">
					</form>
					</td>';
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;FAULTVIEW=OK&amp;REID='.$EID.'&amp;ID='.$_GET["ID"].'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" border="0" alt="Göster : '.$ResultM[$i]["HATAdi"].'" title="Göster : '.$ResultM[$i]["HATAdi"].'" /></a></td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
          </fieldset>
		 </td>
        </tr>
      </table>
<?php
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["ID"]);
		$xorINVID = $xorCrypt->decrypt($MID);
		*/

		$xorCrypt = $_GET["ID"];
		$MID = $xorCrypt;
		$xorINVID = $MID;

		print InvoiceView($MID, "INV");
		print InvoiceFault($MID, "INV");
		print InvoiceView($MID, "OUV");
}
}
else
print "Access denied.";
?>