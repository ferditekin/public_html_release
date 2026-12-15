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
	$AcentaTipi = $_POST["AcentaTipi"];
		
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
	else if($AcentaTipi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Acenta tipi hatalı.";
	}
	else
	{
		$ErrorCount = -1;
		$ErrorMessage = "Acenta güncelleme işlemi basarıyla tamamlandı.";
		
		$Adi = $_POST["Adi"];
		$Adresi = $_POST["Adresi"];
		$Telefon1 = $_POST["Telefon1"];
		$Telefon2 = $_POST["Telefon2"];
		$Fax = $_POST["Fax"];
		$EPosta = $_POST["EPosta"];
		$EPosta2 = $_POST["EPosta2"];
		$Yetkili = $_POST["Yetkili"];
		$AcentaTipi = $_POST["AcentaTipi"];
		
		if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")
		{
			$sql = "update Refund_ACE set 
			ACEUID2=\"".$_SESSION["USRID"]."\", 
			ACEAdi=\"".$Adi."\", 
			ACEAdresi=\"".$Adresi."\", 
			ACETelefon1=\"".$Telefon1."\", 
			ACETelefon2=\"".$Telefon2."\", 
			ACEFax=\"".$Fax."\", 
			ACEEPosta=\"".$EPosta."\",
			ACEEPosta2=\"".$EPosta2."\",
			ACEYetkili=\"".$Yetkili."\",
			ACEAcentaTipi=\"".$AcentaTipi."\"
			where ACEID=\"".$CurrentID."\" AND ACEORGID=\"".$_SESSION["ORGID"]."\"";
		}
		else
		{
			$sql = "update Refund_ACE set 
			ACEUID2=\"".$_SESSION["USRID"]."\", 
			ACEAdi=\"".$Adi."\", 
			ACEAdresi=\"".$Adresi."\", 
			ACETelefon1=\"".$Telefon1."\", 
			ACETelefon2=\"".$Telefon2."\", 
			ACEFax=\"".$Fax."\", 
			ACEEPosta=\"".$EPosta."\",
			ACEEPosta2=\"".$EPosta2."\",
			ACEYetkili=\"".$Yetkili."\",
			ACEAcentaTipi=\"".$AcentaTipi."\"
			where ACEID=\"".$CurrentID."\" AND ACEUID=\"".$_SESSION["USRID"]."\"";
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
	$AcentaTipi = $_POST["AcentaTipi"];
	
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
	else if($AcentaTipi == "")
	{
		$ErrorCount = 9;
		$ErrorMessage = "Acenta tipi hatalı.";
	}
	else
	{
		$ErrorCount = -2;
		$ErrorMessage = "Acenta ekleme işlemi tamamlandı.";
		
		$sql = "INSERT INTO `Refund_ACE` 
		( 
		`ACEUID` , 
		`ACEORGID` , 
		`ACEUID2` , 
		`ACEORGID2` , 
		`ACEAdi` , 
		`ACEAdresi` , 
		`ACETelefon1` , 
		`ACETelefon2` , 
		`ACEFax` , 
		`ACEEPosta` , 
		`ACEEPosta2` , 
		`ACEYetkili` , 
		`ACEAcentaTipi` 
		)
		VALUES (
		'".$_SESSION["USRID"]."', 
		'".$_SESSION["ORGID"]."', 
		'".$_SESSION["ORGID"]."', 
		'".$_SESSION["ORGID"]."', 
		'".$Adi."', 
		'".$Adresi."', 
		'".$Telefon1."', 
		'".$Telefon2."', 
		'".$Fax."', 
		'".$EPosta."',
		'".$EPosta2."',
		'".$Yetkili."',
		'".$AcentaTipi."'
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
		$query = "select * from Refund_ACE where (ACEID='".$REID."' AND ACEORGID='".$_SESSION["ORGID"]."')";
		$ResultQE = FetchDb($query);
	}
	else
	{
		$query = "select * from Refund_ACE where (ACEID='".$REID."' AND ACEUID='".$_SESSION["USRID"]."')";
		$ResultQE = FetchDb($query);
	}

	$Adi = $ResultQE->ACEAdi;
	$Adresi = $ResultQE->ACEAdresi;
	$Telefon1 = $ResultQE->ACETelefon1;
	$Telefon2 = $ResultQE->ACETelefon2;
	$Fax = $ResultQE->ACEFax;
	$EPosta = $ResultQE->ACEEPosta;
	$EPosta2 = $ResultQE->ACEEPosta2;
	$Yetkili = $ResultQE->ACEYetkili;
	$AcentaTipi = $ResultQE->ACEAcentaTipi;
?>
			
			<fieldset>                    
            <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white.gif" title="Seyehat Acentası" alt="Seyehat Acentası" /> '; ?><?php print "Seyehat Acentası"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr> 
                <td>
			
				<table width="100%"><tr valign="top"><td>

	  <form method="post" action="<?php if(isset($Action))print $Action; ?>" >
      <table>
      <tr >
      <td><?php print "<strong>Acenta Adı</strong>"; ?>:</td>
      <td><?php print $Adi; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta Adresi</strong>"; ?>:</td>
      <td><?php print $Adresi; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta 1. Telefonu</strong>"; ?>:</td>
      <td><?php print $Telefon1; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta 2. Telefonu</strong>"; ?>:</td>
      <td><?php print $Telefon2; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta Fax</strong>"; ?>:</td>
      <td><?php print $Fax; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta 1. E-Posta</strong>"; ?>:</td>
      <td><?php print $EPosta; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta 2. E-Posta</strong>"; ?>:</td>
      <td><?php print $EPosta2; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta Yetkilisi</strong>"; ?>:</td>
      <td><?php print $Yetkili; ?></td>
      </tr>
      <tr >
      <td><?php print "<strong>Acenta Tipi</strong>"; ?>:</td>
      <td><?php print $AcentaTipi; ?></td>
      </tr>
      </table>
      </form>
				</td></tr></table>
				<?php
				
				if(isset($Metin))echo $Metin."<br /><br />";
				else
				{
					$Metin= '';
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
					<fieldset>
						
						<input type="submit" value="Seyehat Acentaları" name="<?php print "Seyehat Acentaları"; ?>" />
					</fieldset>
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
		$query = "delete from Refund_ACE where (ACEID='".$DEID."' AND ACEORGID='".$_SESSION["ORGID"]."')";
		QueryDb($query);
	}
	else
	{
		$query = "delete from Refund_ACE where (ACEID='".$DEID."' AND ACEUID='".$_SESSION["USRID"]."')";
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
      <td><?php print "Seyehat Acentası Ekle"; ?> <input type="button" value="+" onclick="toggleDisplay(document.getElementById('theTable'))" />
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
				$sql = "select * from Refund_ACE where ACEORGID='".$_SESSION["ORGID"]."' AND ACEID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			else
			{
				$sql = "select * from Refund_ACE where ACEUID='".$_SESSION["USRID"]."' AND ACEID='".$EEID."'";
				$ResultEvent = FetchDb($sql);
			}
			
			$Adi = $ResultEvent->ACEAdi;
			$Adresi = $ResultEvent->ACEAdresi;
			$Telefon1 = $ResultEvent->ACETelefon1;
			$Telefon2 = $ResultEvent->ACETelefon2;
			$Fax = $ResultEvent->ACEFax;
			$EPosta = $ResultEvent->ACEEPosta;
			$EPosta2 = $ResultEvent->ACEEPosta2;
			$Yetkili = $ResultEvent->ACEYetkili;
			$AcentaTipi = $ResultEvent->ACEAcentaTipi;
			
			if($ResultEvent->ACEID != "")
			{
				/*
				$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$CurrentID = $xorCrypt->encrypt($ResultEvent["ACEID"]);
				*/

				$xorCrypt = $ResultEvent->ACEID;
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
      <td><?php print "Acenta Adı"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Adi)) print $Adi; ?>" name="Adi" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta Adresi"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Adresi)) print $Adresi; ?>" name="Adresi" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta 1. Telefonu"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Telefon1)) print $Telefon1; ?>" name="Telefon1" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta 2. Telefonu"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Telefon2)) print $Telefon2; ?>" name="Telefon2" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta Fax"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Fax)) print $Fax; ?>" name="Fax" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta 1. E-Posta"; ?>:</td>
      <td><input type="text" value="<?php if(isset($EPosta)) print $EPosta; ?>" name="EPosta" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta 2. E-Posta"; ?>:</td>
      <td><input type="text" value="<?php if(isset($EPosta2)) print $EPosta2; ?>" name="EPosta2" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta Yetkilisi"; ?>:</td>
      <td><input type="text" value="<?php if(isset($Yetkili)) print $Yetkili; ?>" name="Yetkili" /></td>
      </tr>
      <tr>
      <td><?php print "Acenta Tipi"; ?>:</td>
      <td><input type="text" value="<?php if(isset($AcentaTipi)) print $AcentaTipi; ?>" name="AcentaTipi" /></td>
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
		$querym = "select * from Refund_ACE where ACEUID='".$_SESSION["USRID"]."' order by ACEAcentaTipi, ACEAdi";
		$ResultM = FetchDb2($querym);
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Bana Ait Seyehat Acentaları" alt="Bana Ait Seyehat Acentaları" /> '; ?><?php print "Bana Ait Seyehat Acentaları"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Acenta Tipi</strong></td>
                <td align="center"><strong>Sil</strong></td>
                <td align="center"><strong>Düzenle</strong></td>
                <td align="center"><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM['0']['_count'])
			  {
					if($i % 2 == 0)echo '<tr style="background-color: #DDDDDD;">';
					else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["ACEID"]);
					*/

					$xorCrypt = $ResultM[$i]["ACEID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["ACEAdi"]."</td>
					<td>".$ResultM[$i]["ACETelefon1"]."</td>
					<td>".$ResultM[$i]["ACEFax"]."</td>
					<td>".$ResultM[$i]["ACEEPosta"]."</td>
					<td>".$ResultM[$i]["ACEYetkili"]."</td>
					<td>".$ResultM[$i]["ACEAcentaTipi"]."</td>";
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["ACEAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["ACEAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["ACEAdi"].'" title="Göster >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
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
			$querym = "select * from Refund_ACE where ACEUID !='".$_SESSION["USRID"]."' AND ACEORGID ='".$_SESSION["ORGID"]."' order by ACEAcentaTipi, ACEAdi";
			$ResultM = FetchDb2($querym);
		}
		else
		{
			$ResultM[0]["_count"] = 0;
		}
	?>
		<fieldset>                    
        <legend><strong><?php print '<img src="'.$HOSTNAME.$template.'page_white_stack.gif" title="Diğer Seyehat Acentaları" alt="Diğer Seyehat Acentaları" /> '; ?><?php print "Diğer Seyehat Acentaları"; ?></strong></legend>
            <table width="100%" border="0" cellpadding="3" cellspacing="0" >
              <tr class='tdtree1'>
                <td><strong>Adı</strong></td>
                <td><strong>Telefonu</strong></td>
                <td><strong>Fax</strong></td>
                <td><strong>E-Posta</strong></td>
                <td><strong>Yetkilisi</strong></td>
                <td><strong>Acenta Tipi</strong></td>
                <?php if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management"){ print "<td align='center'><strong>Sil</strong></td>"; } ?>
                <?php if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management"){ print "<td align='center'><strong>Düzenle</strong></td>"; } ?>
                <td align="center"><strong>Göster</strong></td>
              </tr>
              <?php
			  $i = 0;
			  while($i < $ResultM['0']['_count'])
			  {
					if($i % 2 == 0)echo '<tr style="background-color: #DDDDDD;">';
					else echo '<tr>';
					
					/*
					$xorCrypt = new xorCrypt();
					$xorCrypt->set_key($_SESSION["XCRYPT"]);
					$EID = $xorCrypt->encrypt($ResultM[$i]["ACEID"]);
					*/

					$xorCrypt = $ResultM[$i]["ACEID"];
					$EID = $xorCrypt;
					
					echo "
					<td>".$ResultM[$i]["ACEAdi"]."</td>
					<td>".$ResultM[$i]["ACETelefon1"]."</td>
					<td>".$ResultM[$i]["ACEFax"]."</td>
					<td>".$ResultM[$i]["ACEEPosta"]."</td>
					<td>".$ResultM[$i]["ACEYetkili"]."</td>
					<td>".$ResultM[$i]["ACEAcentaTipi"]."</td>";
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;DEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_delete.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$ResultM[$i]["ACEAdi"].'" title="'.$_LANG["Delete"].' >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
					if($_SESSION["ORGID"] == $_SESSION["USRID"] || $_SESSION["USERLEVEL"] == "All+Management")echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;EEID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_edit.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Düzenle >> '.$ResultM[$i]["ACEAdi"].'" title="'.$_LANG["Edit"].' >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
					echo '<td align="center"><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;EVENTBOARD=OK&amp;REID='.$EID.'"><img src="'.$HOSTNAME.$template.'page_white_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Göster >> '.$ResultM[$i]["ACEAdi"].'" title="Göster >> '.$ResultM[$i]["ACEAdi"].'" /></a></td>';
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
{
	print "Access denied.";

}	

?>