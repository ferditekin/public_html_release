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
	$Adresi = $_POST["Adresi"];
	$Telefon1 = $_POST["Telefon1"];
	$Telefon2 = $_POST["Telefon2"];
	$Fax = $_POST["Fax"];
	$EPosta = $_POST["EPosta"];
	$EPosta2 = $_POST["EPosta2"];
	$Yetkili = $_POST["Yetkili"];
	$OtelAdi = $_POST["OtelAdi"];
		
	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Adresi == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Adresi hatalı";
	}
	else if($Telefon1 == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Telefon1 hatalı.";
	}
	else if($Telefon2 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Telefon2 hatalı.";
	}
	else if($Fax == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Fax hatalı.";
	}
	else if($EPosta == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "1. E-Posta hatalı.";
	}
	else if($EPosta2 == "")
	{
		$ErrorCount = 7;
		$ErrorMessage = "2. E-Posta hatalı.";
	}
	else if($Yetkili == "")
	{
		$ErrorCount = 8;
		$ErrorMessage = "Yetkili hatalı.";
	}
	else if($OtelAdi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Magaza adı hatalı.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Otel Rehberi güncelleme işlemi basarıyla tamamlandı.";
		
		$Adi = $_POST["Adi"];
		$Adresi = $_POST["Adresi"];
		$Telefon1 = $_POST["Telefon1"];
		$Telefon2 = $_POST["Telefon2"];
		$Fax = $_POST["Fax"];
		$EPosta = $_POST["EPosta"];
		$EPosta2 = $_POST["EPosta2"];
		$Yetkili = $_POST["Yetkili"];
		$OtelAdi = $_POST["OtelAdi"];
		
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
		{
			$sql = "update Refund_OTR set 
			OTRUID2=\"".$_SESSION["USRID"]."\", 
			OTRAdi=\"".$Adi."\", 
			OTRAdresi=\"".$Adresi."\", 
			OTRTelefon1=\"".$Telefon1."\", 
			OTRTelefon2=\"".$Telefon2."\", 
			OTRFax=\"".$Fax."\", 
			OTREPosta=\"".$EPosta."\",
			OTREPosta2=\"".$EPosta2."\",
			OTRYetkili=\"".$Yetkili."\",
			OTROtelAdi=\"".$OtelAdi."\"
			where OTRID=\"".$CurrentID."\" AND OTRORGID=\"".$_SESSION["ORGID"]."\"";
		}
		else
		{
			$sql = "update Refund_OTR set 
			OTRUID2=\"".$_SESSION["USRID"]."\", 
			OTRAdi=\"".$Adi."\", 
			OTRAdresi=\"".$Adresi."\", 
			OTRTelefon1=\"".$Telefon1."\", 
			OTRTelefon2=\"".$Telefon2."\", 
			OTRFax=\"".$Fax."\", 
			OTREPosta=\"".$EPosta."\",
			OTREPosta2=\"".$EPosta2."\",
			OTRYetkili=\"".$Yetkili."\",
			OTROtelAdi=\"".$OtelAdi."\"
			where OTRID=\"".$CurrentID."\" AND OTRUID=\"".$_SESSION["USRID"]."\"";
		}
		$ResultUpdate = QueryDb($sql);
	}
}
else if(isset($_POST["Create"]))
{
	$Adi = $_POST["Adi"];
	$Adresi = $_POST["Adresi"];
	$Telefon1 = $_POST["Telefon1"];
	$Telefon2 = $_POST["Telefon2"];
	$Fax = $_POST["Fax"];
	$EPosta = $_POST["EPosta"];
	$EPosta2 = $_POST["EPosta2"];
	$Yetkili = $_POST["Yetkili"];
	$OtelAdi = $_POST["OtelAdi"];
	
	if($Adi == "")
	{
		$ErrorCount = 1;
		$ErrorMessage = "Adı hatalı.";
	}
	else if($Adresi == "")
	{
		$ErrorCount = 2;
		$ErrorMessage = "Adresi hatalı";
	}
	else if($Telefon1 == "")
	{
		$ErrorCount = 3;
		$ErrorMessage = "Telefon1 hatalı.";
	}
	else if($Telefon2 == "")
	{
		$ErrorCount = 4;
		$ErrorMessage = "Telefon2 hatalı.";
	}
	else if($Fax == "")
	{
		$ErrorCount = 5;
		$ErrorMessage = "Fax hatalı.";
	}
	else if($EPosta == "")
	{
		$ErrorCount = 6;
		$ErrorMessage = "1. E-Posta hatalı.";
	}
	else if($EPosta2 == "")
	{
		$ErrorCount = 7;
		$ErrorMessage = "2. E-Posta hatalı.";
	}
	else if($Yetkili == "")
	{
		$ErrorCount = 8;
		$ErrorMessage = "Yetkili hatalı.";
	}
	else if($OtelAdi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Magaza adı hatalı.";
	}
	else
	{
		$ErrorCount = -2;
		$ErrorMessage = "Otel Rehberi ekleme işlemi tamamlandı.";
		
		$sql = "INSERT INTO `Refund_OTR` 
		( 
		`OTRUID` , 
		`OTRORGID` , 
		`OTRUID2` , 
		`OTRORGID2` , 
		`OTRAdi` , 
		`OTRAdresi` , 
		`OTRTelefon1` , 
		`OTRTelefon2` , 
		`OTRFax` , 
		`OTREPosta` , 
		`OTREPosta2` , 
		`OTRYetkili` , 
		`OTROtelAdi` 
		)
		VALUES (
		'".$_SESSION["USRID"]."', 
		'".$_SESSION["ORGID"]."', 
		'".$_SESSION["USRID"]."', 
		'".$_SESSION["ORGID"]."', 
		'".$Adi."', 
		'".$Adresi."', 
		'".$Telefon1."', 
		'".$Telefon2."', 
		'".$Fax."', 
		'".$EPosta."',
		'".$EPosta2."',
		'".$Yetkili."',
		'".$OtelAdi."'
		);";
		
		$ResultInsert = QueryDb($sql);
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
		$query = "select * from Refund_OTR where (OTRID='".$REID."' AND OTRORGID='".$_SESSION["ORGID"]."')";
		$ResultQE = FetchDb($query);
	}
	else
	{
		$query = "select * from Refund_OTR where (OTRID='".$REID."' AND OTRUID='".$_SESSION["USRID"]."')";
		$ResultQE = FetchDb($query);
	}

	$Adi = $ResultQE->OTRAdi;
	$Adresi = $ResultQE->OTRAdresi;
	$Telefon1 = $ResultQE->OTRTelefon1;
	$Telefon2 = $ResultQE->OTRTelefon2;
	$Fax = $ResultQE->OTRFax;
	$EPosta = $ResultQE->OTREPosta;
	$EPosta2 = $ResultQE->OTREPosta2;
	$Yetkili = $ResultQE->OTRYetkili;
	$OtelAdi = $ResultQE->OTROtelAdi;
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white.gif" align="absmiddle" title="Otel Rehberi" alt="Otel Rehberi" /> '; ?><?php print "Otel Rehberi"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr> 
                <td>
			
				<table width="100%"><tr valign="top"><td>

	  <form method="post" action="<?php if(isset($Action))print $Action; else $Action = ''; ?>" >
      <table>
      <tr >
      <td><?php print "<strong>Rehber Adı</strong>"; ?>:</td>
      <td><?php print $Adi; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber Adresi</strong>"; ?>:</td>
      <td><?php print $Adresi; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber 1. Telefonu</strong>"; ?>:</td>
      <td><?php print $Telefon1; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber 2. Telefonu</strong>"; ?>:</td>
      <td><?php print $Telefon2; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber Fax</strong>"; ?>:</td>
      <td><?php print $Fax; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber 1. E-Posta</strong>"; ?>:</td>
      <td><?php print $EPosta; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber 2. E-Posta</strong>"; ?>:</td>
      <td><?php print $EPosta2; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber Yetkilisi</strong>"; ?>:</td>
      <td><?php print $Yetkili; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Rehber Oteli</strong>"; ?>:</td>
      <td><?php print $OtelAdi; ?></td>
      </tr>
      </table>
      </form>
				</td></tr></table>
				<?php
				
				if(isset($Metin))echo $Metin."<br /><br />";
				else
				{
					$Metin = '';
					echo $Metin."<br /><br />";
				}	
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
				
				<form method="POST" action="<?php print $Action; ?>" >
					<fieldset><input type="submit" value="Otel Rehberleri" name="<?php print "Otel Rehberleri"; ?>" /></fieldset>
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
		$query = "delete from Refund_OTR where (OTRID='".$DEID."' AND OTRORGID='".$_SESSION["ORGID"]."')";
		QueryDb($query);
	}
	else
	{
		$query = "delete from Refund_OTR where (OTRID='".$DEID."' AND OTRUID='".$_SESSION["USRID"]."')";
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
      <td><?php print "Otel Rehberi Ekle"; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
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
				$sql = "select * from Refund_OTR where OTRORGID='".$_SESSION["ORGID"]."' AND OTRID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			else
			{
				$sql = "select * from Refund_OTR where OTRUID='".$_SESSION["USRID"]."' AND OTRID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			
			$Adi = $ResultEvent->OTRAdi;
			$Adresi = $ResultEvent->OTRAdresi;
			$Telefon1 = $ResultEvent->OTRTelefon1;
			$Telefon2 = $ResultEvent->OTRTelefon2;
			$Fax = $ResultEvent->OTRFax;
			$EPosta = $ResultEvent->OTREPosta;
			$EPosta2 = $ResultEvent->OTREPosta2;
			$Yetkili = $ResultEvent->OTRYetkili;
			$OtelAdi = $ResultEvent->OTROtelAdi;
			
			if($ResultEvent->OTRID != "")
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["OTRID"]);
				*/

				$xorCrypt = $ResultEvent->OTRID;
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
      <tr>
      <td><?php print "Rehber Adı"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Adi)) print $Adi; ?>" name="Adi" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber Adresi"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Adresi)) print $Adresi; ?>" name="Adresi" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber 1. Telefonu"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Telefon1)) print $Telefon1; ?>" name="Telefon1" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber 2. Telefonu"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Telefon2)) print $Telefon2; ?>" name="Telefon2" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber Fax"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Fax)) print $Fax; ?>" name="Fax" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber 1. E-Posta"; ?>:</td>
      <td><input type="text" value="<?php if(isset($EPosta)) print $EPosta; ?>" name="EPosta" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber 2. E-Posta"; ?>:</td>
      <td><input type="text" value="<?php if(isset($EPosta2)) print $EPosta2; ?>" name="EPosta2" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber Yetkilisi"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Yetkili)) print $Yetkili; ?>" name="Yetkili" /></td>
      </tr>
      <tr>
      <td><?php print "Rehber Magazası"; ?>:</td>
      <td><input type="text" value="<?php if(isset($OtelAdi)) print $OtelAdi; ?>" name="OtelAdi" /></td>
      </tr>
      <tr>
      <td><input type="hidden" value="<?php if(isset($CurrentID)) print $CurrentID; ?>" name="CurrentID" /><input type="hidden" value="OK" name="<?php print $SubmitButton; ?>" /></td>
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
		$querym = "select * from Refund_OTR where OTRUID='".$_SESSION["USRID"]."' order by OTROtelAdi, OTRAdi";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Bana Ait Otel Rehberleri" alt="Bana Ait Otel Rehberleri" /> '; ?><?php print "Bana Ait Otel Rehberleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Magazası</strong></td>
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
					$EID = $xorCrypt->encrypt($ResultM[$i]["OTRID"]);
					*/
					
					$xorCrypt = $ResultM[$i]["OTRID"];
					$EID = $xorCrypt;

					echo "
					<td>".$ResultM[$i]["OTRAdi"]."</td>
					<td>".$ResultM[$i]["OTRTelefon1"]."</td>
					<td>".$ResultM[$i]["OTRFax"]."</td>
					<td>".$ResultM[$i]["OTREPosta"]."</td>
					<td>".$ResultM[$i]["OTRYetkili"]."</td>
					<td>".$ResultM[$i]["OTROtelAdi"]."</td>";
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["OTRAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["OTRAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["OTRAdi"].'" title="Göster >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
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
			$querym = "select * from Refund_OTR where OTRUID !='".$_SESSION["USRID"]."' AND OTRORGID ='".$_SESSION["ORGID"]."' order by OTROtelAdi, OTRAdi";
			$ResultM = FetchDb2($querym);
		}
		else
		{
			$ResultM[0]["_count"] = 0;
		}
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Diğer Otel Rehberleri" alt="Diğer Otel Rehberleri" /> '; ?><?php print "Diğer Otel Rehberleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Magazası</strong></td>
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
					$EID = $xorCrypt->encrypt($ResultM[$i]["OTRID"]);
					*/

					$xorCrypt = $ResultM[$i]["OTRID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["OTRAdi"]."</td>
					<td>".$ResultM[$i]["OTRTelefon1"]."</td>
					<td>".$ResultM[$i]["OTRFax"]."</td>
					<td>".$ResultM[$i]["OTREPosta"]."</td>
					<td>".$ResultM[$i]["OTRYetkili"]."</td>
					<td>".$ResultM[$i]["OTROtelAdi"]."</td>";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["OTRAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["OTRAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["OTRAdi"].'" title="Göster >> '.$ResultM[$i]["OTRAdi"].'" /></a></td>';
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