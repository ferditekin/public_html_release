<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	global $URLPE, $template;
?>
<?php
	ConnectDb();		  	
	$str = "select * from Mtbf_User where (UID='".$_SESSION["USRID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
	$result1 = FetchDb($str);
	
	$organization = $result1["UCOMPANY"];
	$organizationid = $result1["ORGID"];
	$userid = $result1["UID"];
	$email = $result1["UIN"];
	$uname = $result1["UNAME"]." ".$result1["USIRNAME"];
	$name = $result1["UNAME"];
	$sirname = $result1["USIRNAME"];
	$telephone = $_POST["telephone"];
	$ip = $_SERVER['REMOTE_ADDR'];
	
	if(isset($_POST["controlkey"]))
	{
		$supportkey = rand(1000000000,9999999999); //$_POST["controlkey"];
	}
	else
	{
		$supportkey = rand(1000000000,9999999999);
	}
	
	
	if($result1["ORGID"] != 0)
	{
		$str = "select * from Mtbf_User where (UID='".$_SESSION["ORGID"]."')";
		$result2 = FetchDb($str);
		
		$organization = $result2["UCOMPANY"];
		$organizationid = $result2["ORGID"];
	}
	
	$error = -1;
	
	if(isset($_POST["sendmysupport"]))
	{
		if($_POST["supporttext"] == "")
		{
			$error = 1;
			$message = "Mesaj bölümü boş geçilemez. Lütfen iletmek istediğiniz mesajı girdikten sonra gönderimde bulunun.";
		}
		else
		{
			$supporttext = strip_tags($_POST["supporttext"]);
			if($supporttext == "")
			{
				$error = 1;
				$message = "Mesaj bölümü boş geçilemez. Lütfen iletmek istediğiniz mesajı girdikten sonra yeniden gönderimde bulunun.";
			}
			else
			{
				$error = 0;
				$message = "Mesajınız başarıyla iletildi.";
			}
			
			$date = date("Y-m-d");
			$time = date("H:m:s");
			$controlkey = $_POST["controlkey"];
			$ORGID = $organizationid;
			$UID = $userid;
				
			$str = "select count(*) from Transport_Support where Text='".$supporttext."' AND Date='".$date."' AND IP='".$ip."' AND UID='".$UID."'";
			$result3 = FetchDb($str);
			
			if($result3["count(*)"] == 0)
			{
				$str = "insert into Transport_Support (SupportKey, ORGID, UID, Date, Time, Company, IP, Name, Sirname,  Email, Telephone, Text) 
				values ('".$supportkey."', '".$ORGID."', '".$UID."', '".$date."', '".$time."', '".$organization."', '".$ip."', '".$name."', '".$sirname."', '".$email."',
				'".$telephone."', '".$supporttext."')";
				$result4 = QueryDb($str);

$mailtext = "Sayın ".$name." ".$sirname.",\n\n".ConvertMysqlToHtmlDate($date, ".")." tarihinde ".$supportkey." numarasıyla iletmiş olduğunuz mesajınız destek merkezimize ulaşmış bulunmaktadır. Gerekli görüldüğü takdirde size en kısa sürede bilgi verilecektir.\n 
========================================\nDESTEK MERKEZİ : TRANSPORT\nMESAJ ID : ".$supportkey."\nMESAJ DETAYI :\n----------------------------------------\n".$supporttext."\n========================================
\n\nSaygılarımızla\n\n\n\nSupport\nPolimore";
				
				
				
				mail($email, "Destek Merkezi (No:".$supportkey.")", $mailtext,
				"MIME-Version: 1.0\r\n"
				."Content-type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: 8bit\r\nX-Priority: 1\r\nX-MSMail-Priority: High\r\n"
				."From: support@transport.polimore.com\r\n"
				."Bcc: info@transport.polimore.com\r\n"
				."Reply-To: support@transport.polimore.com\r\n"
				."X-Mailer: PHP/"
				. phpversion()
				."\r\nX-originating-IP: ".$_SERVER["REMOTE_ADDR"]."\r\n");

				
				
				//print $mailtext;
				$error = 0;
				$message = "Mesajınız başarıyla iletildi.";
			}
			else
			{
				$error = 2;
				$message = "Bugün benzer bir talepte bulundunuz.";
			}
		}
	}

?>

<form method="POST" name="support" id="support">
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
          <td> 
            <fieldset>
            <legend><img src="<?php print $template; ?>wrench_orange.gif" width="16" height="16" align="absmiddle" alt="<?php print $_LANG["SupportCenter"]; ?>" title="<?php print $_LANG["SupportCenter"]; ?>"> <strong><?php print $_LANG["SupportCenter"]; ?></strong></legend>
			Karşılaştığınız teknik problemi veya iletmek istediğimiz servis talebinizi detaylı olarak 
			aşağıdaki bölümlere yazdıktan sonra talebimi gönder tuşuna basınız.<br/><br/>
				<table width="100%" border="0" cellpadding="0" cellspacing="1">
					<tr>
						<td valign="top" width="100">Destek Numarası</td>
						<td valign="top"><input name="sp" type="text" id="sp" disabled value="<?php print $supportkey; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Firma *</td>
						<td valign="top"><input name="organizationname" type="text" id="organizationname" disabled value="<?php print $organization; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Ad Soyad *</td>
						<td valign="top"><input name="uname" type="text" id="uname" disabled value="<?php print $uname; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">E-Mail *</td>
						<td valign="top"><input name="email" type="text" id="email" disabled value="<?php print $email; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Telefon</td>
						<td valign="top"><input name="telphone" type="text" id="telephone" maxlength="31" /></td>
					</tr>
					<tr>
						<td valign="top"> Talep Detayı *<br/>Arıza Detayı *</td>
						<td valign="top"><textarea cols="40" rows="15" name="supporttext" wrap="virtual"></textarea></td>
					</tr>
					
					<?php 
						if($error == -1)
						{
							;
						}
						else if($error == 0)
						{
							print "<tr><td colspan=2' align='center' class='success1'>".$message."</td></tr>";
						}
						else if($error > 0)
						{
							print "<tr><td colspan=2' align='center' class='attension1'>".$message."</td></tr>";
						}
					?>
						
					
					<tr>
						<td colspan="2" align="center"><br/>
						<input name="controlkey" type="hidden" id="controlkey"  value="<?php print $supportkey; ?>" />
						<input name="sendmysupport" type="submit" id="sendmysupport"  value="Talebimi Gönder" />
						<input name="clearsupport" type="reset" id="clearsupport"  value="Temizle" />
						</td>
					</tr>
				</table>
			</fieldset>
			</td>
        </tr>
      </table>
</form>