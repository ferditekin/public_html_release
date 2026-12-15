<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $HOSTNAME, $mysqli;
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
	$AcentaAdi = $_POST["AcentaAdi"];
		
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
	else if($AcentaAdi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Magaza adı hatalı.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Acenta rehberi güncelleme işlemi basarıyla tamamlandı.";
		
		$Adi = $_POST["Adi"];
		$Adresi = $_POST["Adresi"];
		$Telefon1 = $_POST["Telefon1"];
		$Telefon2 = $_POST["Telefon2"];
		$Fax = $_POST["Fax"];
		$EPosta = $_POST["EPosta"];
		$EPosta2 = $_POST["EPosta2"];
		$Yetkili = $_POST["Yetkili"];
		$AcentaAdi = $_POST["AcentaAdi"];
		
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
		{
			$sql = "update Refund_ACR set 
			ACRUID2=\"".$_SESSION["USRID"]."\", 
			ACRAdi=\"".$Adi."\", 
			ACRAdresi=\"".$Adresi."\", 
			ACRTelefon1=\"".$Telefon1."\", 
			ACRTelefon2=\"".$Telefon2."\", 
			ACRFax=\"".$Fax."\", 
			ACREPosta=\"".$EPosta."\",
			ACREPosta2=\"".$EPosta2."\",
			ACRYetkili=\"".$Yetkili."\",
			ACRAcentaAdi=\"".$AcentaAdi."\"
			where ACRID=\"".$CurrentID."\" AND ACRORGID=\"".$_SESSION["ORGID"]."\"";
		}
		else
		{
			$sql = "update Refund_ACR set 
			ACRUID2=\"".$_SESSION["USRID"]."\", 
			ACRAdi=\"".$Adi."\", 
			ACRAdresi=\"".$Adresi."\", 
			ACRTelefon1=\"".$Telefon1."\", 
			ACRTelefon2=\"".$Telefon2."\", 
			ACRFax=\"".$Fax."\", 
			ACREPosta=\"".$EPosta."\",
			ACREPosta2=\"".$EPosta2."\",
			ACRYetkili=\"".$Yetkili."\",
			ACRAcentaAdi=\"".$AcentaAdi."\"
			where ACRID=\"".$CurrentID."\" AND ACRUID=\"".$_SESSION["USRID"]."\"";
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
	$AcentaAdi = $_POST["AcentaAdi"];
	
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
	else if($AcentaAdi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Magaza adı hatalı.";
	}
	else
	{
		$ErrorCount = -2;
		$ErrorMessage = "Acenta rehberi ekleme işlemi tamamlandı.";
		
		$sql = "INSERT INTO `Refund_ACR` 
		( 
		`ACRUID` , 
		`ACRORGID` , 
		`ACRUID2` , 
		`ACRORGID2` , 
		`ACRAdi` , 
		`ACRAdresi` , 
		`ACRTelefon1` , 
		`ACRTelefon2` , 
		`ACRFax` , 
		`ACREPosta` , 
		`ACREPosta2` , 
		`ACRYetkili` , 
		`ACRAcentaAdi` 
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
		'".$AcentaAdi."'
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
		$query = "select * from Refund_ACR where (ACRID='".$REID."' AND ACRORGID='".$_SESSION["ORGID"]."')";
		$ResultQE = FetchDb($query);
	}
	else
	{
		$query = "select * from Refund_ACR where (ACRID='".$REID."' AND ACRUID='".$_SESSION["USRID"]."')";
		$ResultQE = FetchDb($query);
	}

	$Adi = $ResultQE->ACRAdi;
	$Adresi = $ResultQE->ACRAdresi;
	$Telefon1 = $ResultQE->ACRTelefon1;
	$Telefon2 = $ResultQE->ACRTelefon2;
	$Fax = $ResultQE->ACRFax;
	$EPosta = $ResultQE->ACREPosta;
	$EPosta2 = $ResultQE->ACREPosta2;
	$Yetkili = $ResultQE->ACRYetkili;
	$AcentaAdi = $ResultQE->ACRAcentaAdi;
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white.gif" title="Acenta Rehberi" alt="Acenta Rehberi" /> '; ?><?php print "Acenta Rehberi"; ?></strong></legend>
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
      <td><?php print "<strong>Rehber Acentası</strong>"; ?>:</td>
      <td><?php print $AcentaAdi; ?></td>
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
				
				<form method="post" action="<?php print $Action; ?>" >
					<fieldset><input type="submit" value="Acenta Rehberleri" name="<?php print "Acenta Rehberleri"; ?>" /></fieldset>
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
		$query = "delete from Refund_ACR where (ACRID='".$DEID."' AND ACRORGID='".$_SESSION["ORGID"]."')";
		QueryDb($query);
	}
	else
	{
		$query = "delete from Refund_ACR where (ACRID='".$DEID."' AND ACRUID='".$_SESSION["USRID"]."')";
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
   
	for (const row of Array.from(tbl.rows))
	{
		if (row.className !== "CreateEventboardHead")
		{
			row.style.display = isVisible ? "none" : "";
		}
   }

   tbl.setAttribute('data-rows-visible', !isVisible);
}
</script>

<table id="theTable" border="0" width="100%">
   <tr class="CreateEventboardHead">
      <td><?php print "Acenta Rehberi Ekle"; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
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
				$sql = "select * from Refund_ACR where ACRORGID='".$_SESSION["ORGID"]."' AND ACRID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			else
			{
				$sql = "select * from Refund_ACR where ACRUID='".$_SESSION["USRID"]."' AND ACRID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			
			$Adi = $ResultEvent->ACRAdi;
			$Adresi = $ResultEvent->ACRAdresi;
			$Telefon1 = $ResultEvent->ACRTelefon1;
			$Telefon2 = $ResultEvent->ACRTelefon2;
			$Fax = $ResultEvent->ACRFax;
			$EPosta = $ResultEvent->ACREPosta;
			$EPosta2 = $ResultEvent->ACREPosta2;
			$Yetkili = $ResultEvent->ACRYetkili;
			$AcentaAdi = $ResultEvent->ACRAcentaAdi;
			
			if($ResultEvent->ACRID != "")
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["ACRID"]);
				*/

				$xorCrypt = $ResultEvent->ACRID;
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
      <td><?php print "Rehber Acentası"; ?>:</td>
      <td><input type="text" value="<?php if(isset($AcentaAdi)) print $AcentaAdi; ?>" name="AcentaAdi" /></td>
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
		$querym = "select * from Refund_ACR where ACRUID='".$_SESSION["USRID"]."' order by ACRAcentaAdi, ACRAdi";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Bana Ait Acenta Rehberleri" alt="Bana Ait Acenta Rehberleri" /> '; ?><?php print "Bana Ait Acenta Rehberleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Acentası</strong></td>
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
					$EID = $xorCrypt->encrypt($ResultM[$i]["ACRID"]);
					*/
					
					$xorCrypt = $ResultM[$i]["ACRID"];
					$EID = $xorCrypt;

					echo "
					<td>".$ResultM[$i]["ACRAdi"]."</td>
					<td>".$ResultM[$i]["ACRTelefon1"]."</td>
					<td>".$ResultM[$i]["ACRFax"]."</td>
					<td>".$ResultM[$i]["ACREPosta"]."</td>
					<td>".$ResultM[$i]["ACRYetkili"]."</td>
					<td>".$ResultM[$i]["ACRAcentaAdi"]."</td>";
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["ACRAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["ACRAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["ACRAdi"].'" title="Göster >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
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
			$querym = "select * from Refund_ACR where ACRUID !='".$_SESSION["USRID"]."' AND ACRORGID ='".$_SESSION["ORGID"]."' order by ACRAcentaAdi, ACRAdi";
			$ResultM = FetchDb2($querym);
		}
		else
		{
			$ResultM[0]["_count"] = 0;
		}
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Diğer Acenta Rehberleri" alt="Diğer Acenta Rehberleri" /> '; ?><?php print "Diğer Acenta Rehberleri"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Acentası</strong></td>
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
					$EID = $xorCrypt->encrypt($ResultM[$i]["ACRID"]);
					*/
					
					$xorCrypt = $ResultM[$i]["ACRID"];
					$EID = $xorCrypt;

					echo "
					<td>".$ResultM[$i]["ACRAdi"]."</td>
					<td>".$ResultM[$i]["ACRTelefon1"]."</td>
					<td>".$ResultM[$i]["ACRFax"]."</td>
					<td>".$ResultM[$i]["ACREPosta"]."</td>
					<td>".$ResultM[$i]["ACRYetkili"]."</td>
					<td>".$ResultM[$i]["ACRAcentaAdi"]."</td>";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["ACRAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["ACRAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["ACRAdi"].'" title="Göster >> '.$ResultM[$i]["ACRAdi"].'" /></a></td>';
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