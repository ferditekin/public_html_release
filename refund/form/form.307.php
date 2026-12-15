<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $mysqli;
	ConnectDb();

if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != 0)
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
	
	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Kodu == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Kodu hatali";
	}
	else if($Renk == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Rengi hatali.";
	}
	else if($Yazi1 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Hata yazisi hatali.";
	}
	else if($Yazi2 == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Mail yazisi hatali.";
	}
	else if($Yazi3 == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "Firma yazisi hatali.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Güncelleme işlemi basarıyla tamamlandı.";
		
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
		{
			$sql = "update Refund_HAK set HAKUID2=\"".$_SESSION["USRID"]."\", HAKAdi=\"".$Adi."\", HAKKodu=\"".$Kodu."\", HAKRenk=\"".$Renk."\", HAKYazi1=\"".$Yazi1."\", HAKYazi2=\"".$Yazi2."\", HAKYazi3=\"".$Yazi3."\"
			where HAKID=\"".$CurrentID."\" AND HAKORGID=\"".$_SESSION["ORGID"]."\"";
		}
		else
		{
			$sql = "update Refund_HAK set HAKUID2=\"".$_SESSION["USRID"]."\", HAKAdi=\"".$Adi."\", HAKKodu=\"".$Kodu."\", HAKRenk=\"".$Renk."\", HAKYazi1=\"".$Yazi1."\", HAKYazi2=\"".$Yazi2."\", HAKYazi3=\"".$Yazi3."\"
			where HAKID=\"".$CurrentID."\" AND HAKUID=\"".$_SESSION["USRID"]."\"";
		}
		$ResultUpdate = QueryDb($sql);
	}
}
else if(isset($_POST["Create"]))
{
	$Adi = $_POST["Adi"];
	$Kodu = $_POST["Kodu"];
	$Renk = $_POST["Renk"];
	$Renk2 = $_POST["Renk2"];
	$Yazi1 = $_POST["Yazi1"];
	$Yazi2 = $_POST["Yazi2"];
	$Yazi3 = $_POST["Yazi3"];
	


	if($Renk2 != ""){ $Renk = $Renk2;}
	else ;
	
	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Kodu == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Kodu hatali";
	}
	else if($Renk == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Rengi hatali.";
	}
	else if($Yazi1 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Hata yazisi hatali.";
	}
	else if($Yazi2 == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Mail yazisi hatali.";
	}
	else if($Yazi3 == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "Firma yazisi hatali.";
	}
	else
	{
		

		$ErrorCount = -2;
		$ErrorMessage = "Hata kodu ekleme işlemi tamamlandı.";

		$sql = "INSERT IGNORE INTO `Refund_HAK` 
		( `HAKUID` , `HAKORGID`, `HAKUID2`, `HAKORGID2`, `HAKKodu` , `HAKRenk` , `HAKDepartman` , `HAKAdi` , `HAKYazi1` , `HAKYazi2` , `HAKYazi3` )
		VALUES (
		'".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$_SESSION["USRID"]."', '".$_SESSION["ORGID"]."', '".$Kodu."', '".$Renk."', '".$_SESSION["ORGID"]."', '".$Adi."', '".$Yazi1."', '".$Yazi2."', '".$Yazi3."'
		);";
		

		//echo ' burası '.$sql; exit();
		$ResultInsert = QueryDb($sql);
		//echo 'burası '.$Renk2; exit();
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
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management" || $_SESSION["USERLEVEL"] == "All+One" || $_SESSION["USERLEVEL"] == "All+Personnel")
	{
		$query = "select * from Refund_HAK where (HAKID='".$REID."' AND HAKORGID='".$_SESSION["ORGID"]."')";
		$ResultQE = FetchDb($query);
	}
	else
	{
		$query = "select * from Refund_HAK where (HAKID='".$REID."' AND HAKUID='".$_SESSION["USRID"]."')";
		$ResultQE = FetchDb($query);
	}
	
	$Adi = $ResultQE->HAKAdi;
	$Kodu = $ResultQE->HAKKodu;
	$Renk = $ResultQE->HAKRenk;
	$Yazi1 = $ResultQE->HAKYazi1;
	$Yazi2 = $ResultQE->HAKYazi2;
	$Yazi3 = $ResultQE->HAKYazi3;
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white.gif" title="Hata Kodu" alt="Hata Kodu" /> '; ?><?php print "Hata Kodu"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr> 
                <td>
			
				<table width="100%"><tr valign="top"><td>

	  <form method="post" action="<?php if(isset($Action))print $Action; ?>" >
      <table>
      <tr >
      <td><?php print "<strong>Hata Kodu</strong>"; ?>:</td>
      <td><?php print $Kodu; ?></td>
      </tr>
      <tr>
      <td><?php print "<strong>Hata Rengi</strong>"; ?>:</td>
      <td style="background-color: <?php print $Renk; ?>;"><?php print $Renk; ?></td>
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
      </table>
      </form>
				</td></tr></table>
				<?php
				
				if(isset($Metin))echo $Metin."<br /><br />";
				else echo '<br /><br />';
				
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]);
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
				
				<form method="post" action="<?php print $Action; ?>" >
					<fieldset><input type="submit" value="Hata Kodları" name="<?php print "Hata Kodları"; ?>" /></fieldset>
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

	if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
	{
		$query = "delete from Refund_HAK where (HAKID='".$DEID."' AND HAKORGID='".$_SESSION["ORGID"]."')";
		QueryDb($query);
	}
	else
	{
		$query = "delete from Refund_HAK where (HAKID='".$DEID."' AND HAKUID='".$_SESSION["USRID"]."')";
		QueryDb($query);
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
   
   // Array.from ile satırları bir listeye çevirip döngüye alıyoruz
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
      <td><?php print "Hata Kodu Ekle"; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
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

			if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
			{
				$sql = "select * from Refund_HAK where HAKORGID='".$_SESSION["ORGID"]."' AND HAKID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			else
			{
				$sql = "select * from Refund_HAK where HAKUID='".$_SESSION["USRID"]."' AND HAKID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			
			$Adi = $ResultEvent->HAKAdi;
			$Kodu = $ResultEvent->HAKKodu;
			$Renk = $ResultEvent->HAKRenk;
			$Yazi1 = $ResultEvent->HAKYazi1;
			$Yazi2 = $ResultEvent->HAKYazi2;
			$Yazi3 = $ResultEvent->HAKYazi3;
			
			if($ResultEvent->HAKID != "")
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["HAKID"]);
				*/

				$xorCrypt = $ResultEvent->HAKID;
				$CurrentID = $xorCrypt;

				$EditButton = "Güncelle";
				$SubmitButton = "Update";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;REID=".$CurrentID;
			}
			else
			{
				$CurrentID = 0; 
				$EditButton = "Ekle";
				$SubmitButton = "Create";
				$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]);
			}
		}
		else
		{
			$MessageText1 = "";
			$MessageText2 = "";
			$MessageText3 = "";
			$Action = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]);
			$EditButton = "Ekle";
			$SubmitButton = "Create";
		}
		?>
	  <form method="post" action="<?php print $Action; ?>" >
      <table>
      <tr >
      <td><?php print "Hata Kodu"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Kodu))print $Kodu; ?>" name="Kodu" /></td>
      </tr>
      <tr>
      <td><?php print "Hata Rengi"; ?>:</td> 
      <td style="background-color: <?php if(isset($Renk))print $Renk; ?>;"><input type="text" value="<?php if(isset($Renk))print $Renk; ?>" name="Renk" />
      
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
					$renk1 = $red.$green.$blue;
					if(isset($Renk))
					{
						if($Renk == "#".$renk1)print "<option selected='selected' style='background-color:#".$renk1."' value='#".$renk1."'>".$renk1."</option>";
					}	
					print "<option style='background-color:#".$renk1."' value='#".$renk1."'>".$renk1."</option>";
				}
				
			}
		}
		print "</select>";
		?>
		
      </td>
      </tr>
      <tr>
      <td><?php print "Hata Adı"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Adi))print $Adi; ?>" name="Adi" /></td>
      </tr>
      <tr>
      <td><?php print "Hata Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="60" name="Yazi1"><?php if(isset($Yazi1))print html_entity_decode($Yazi1, ENT_QUOTES); ?></textarea>
      </td>
      </tr>
      <tr>
      <td><?php print "Mail Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="60" name="Yazi2"><?php if(isset($Yazi2))print html_entity_decode($Yazi2, ENT_QUOTES); ?></textarea>
      </td>
      </tr>
      <tr>
      <td><?php print "Firma Mesajı"; ?>:</td>
      <td><textarea rows="4" cols="60" name="Yazi3"><?php if(isset($Yazi3))print html_entity_decode($Yazi3, ENT_QUOTES); ?></textarea>
      <input type="hidden" value="<?php if(isset($CurrentID))print $CurrentID; ?>" name="CurrentID" />
      <input type="hidden" value="OK" name="<?php print $SubmitButton; ?>" />
      </td>
      </tr>
      <tr>
      <td colspan="2" align="center"><input type="submit" value="<?php print $EditButton; ?>" name="AddEvent" /></td>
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
		$querym = "select * from Refund_HAK where HAKUID='".$_SESSION["USRID"]."' order by HAKRenk, HAKKodu ASC";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Bana Ait Hata Kodları" alt="Bana Ait Hata Kodları" /> '; ?><?php print "Bana Ait Hata Kodları"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Hata Kodu</strong></td>
                <td><strong>Renk</strong></td>
                <td><strong>Hata Adı</strong></td>
                <td><strong>Hata Mesajı</strong></td>
                <td><strong>Mail Mesajı</strong></td>
                <td><strong>Firma Mesajı</strong></td>
                <td align="center"><strong>Sil</strong></td>
                <td align="center"><strong>Düzenle</strong></td>
                <td align="center"><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr style="background-color: #DDDDDD;">';
					else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["HAKID"]);
					*/

					$xorCrypt = $ResultM[$i]["HAKID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["HAKKodu"]."</td>
					<td style='background-color: ".$ResultM[$i]["HAKRenk"].";'>".$ResultM[$i]["HAKRenk"]."</td>
					<td>".$ResultM[$i]["HAKAdi"]."</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi1"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi2"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi3"],0,10)."...</td>";
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["HAKKodu"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["HAKKodu"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["HAKKodu"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["HAKKodu"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["HAKKodu"].'" title="Göster >> '.$ResultM[$i]["HAKKodu"].'" /></a></td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
          </fieldset>
	<?php
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management" || $_SESSION["USERLEVEL"] == "All+One" || $_SESSION["USERLEVEL"] == "All+Personnel")
		{
			$ResultM = NULL;
			$querym = "select * from Refund_HAK where HAKUID !='".$_SESSION["USRID"]."' AND HAKORGID ='".$_SESSION["ORGID"]."' order by HAKRenk, HAKKodu ASC";
			$ResultM = FetchDb2($querym);
		}
		else
		{
			$ResultM[0]["_count"] = 0;
		}
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Diğer Hata Kodları" alt="Diğer Hata Kodları" /> '; ?><?php print "Diğer Hata Kodları"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Hata Kodu</strong></td>
                <td><strong>Renk</strong></td>
                <td><strong>Hata Adı</strong></td>
                <td><strong>Hata Mesajı</strong></td>
                <td><strong>Mail Mesajı</strong></td>
                <td><strong>Firma Mesajı</strong></td>
                <?php if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management"){ print "<td align='center'><strong>Sil</strong></td>"; } ?>
                <?php if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management"){ print "<td align='center'><strong>Düzenle</strong></td>"; } ?>
                <td align="center"><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
					if($i % 2 == 0)echo '<tr style="background-color: #DDDDDD;">';
					else echo '<tr>';

					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["HAKID"]);
					*/

					$xorCrypt = $ResultM[$i]["HAKID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["HAKKodu"]."</td>
					<td style='background-color: ".$ResultM[$i]["HAKRenk"].";'>".$ResultM[$i]["HAKRenk"]."</td>
					<td>".$ResultM[$i]["HAKAdi"]."</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi1"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi2"],0,10)."...</td>
					<td>".utf8_substr($ResultM[$i]["HAKYazi3"],0,10)."...</td>";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["HAKKodu"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["HAKKodu"].'" /></a></td>';
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["HAKKodu"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["HAKKodu"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["HAKAdi"].'" title="Göster >> '.$ResultM[$i]["HAKAdi"].'" /></a></td>';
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
}
}
else
print "Access denied.";
?>