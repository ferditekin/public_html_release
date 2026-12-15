<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $HOSTNAME, $mysqli;
			  	
	$str = "select * from Refund_User where (UID='".$_SESSION["USRID"]."' AND ORGID='".$_SESSION["ORGID"]."')";
	$result1 = FetchDb($str);
	
	// echo ' burası 0.001 '.$str; //exit();

	$organization = $result1->UCOMPANY;
	$organizationid = $result1->ORGID;
	$userid = $result1->UID;
	$email = $result1->UIN;
	$uname = $result1->UNAME." ".$result1->USIRNAME;
	$name = $result1->UNAME;
	$sirname = $result1->USIRNAME;
	if(isset($_POST["telephone"]) != '')$telephone = $_POST["telephone"];
	else $telephone = '';
	$ip = $_SERVER['REMOTE_ADDR'];
	$ORGID = $organizationid;
	$UID = $userid;

	$time = date("H:m:s");
	$date = date("Y.m.d H:m:s");
	if(isset($_POST["controlkey"]) != '')$controlkey = $_POST["controlkey"];
	else $controlkey = rand(100000000,999999999);
	
	if(isset($_POST["controlkey"]))
	{
		$supportkey = rand(100000000,999999999); //$_POST["controlkey"];
	}
	else
	{
		$supportkey = rand(100000000,999999999);
	}
	
	if($result1->ORGID != 0)
	{
		$str = "select * from Refund_User where (UID='".$_SESSION["ORGID"]."')";
		$result2 = FetchDb($str);
		
		$organization = $result2->UCOMPANY;
		$organizationid = $result2->ORGID;

		$ORGID = $organizationid;
		$UID = $userid;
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
			
			$str = "select COUNT(*) as LAST from Refund_Support where Text=\"".$supporttext."\" AND Date='".$date."' AND IP='".$ip."' AND UID='".$UID."'";
			$result3 = FetchDb($str);
			
			if($result3->LAST == 0)
			{
				$str = "insert into Refund_Support (SupportKey, ORGID, UID, Date, Time, Company, IP, Name, Sirname,  Email, Telephone, Text) 
				values ('".$supportkey."', '".$ORGID."', '".$UID."', '".$date."', '".$time."', '".$organization."', '".$ip."', '".$name."', '".$sirname."', '".$email."',
				'".$telephone."', \"".$supporttext."\")";

				$result4 = QueryDb($str);
				
				$message = SendToSupportMessage($supportkey, $ORGID, $UID, $date, $time, $organization, $ip, $name, $sirname, $email, $telephone, $supporttext);

			}
			else
			{
				$error = 2;
				$message = "Bugün benzer bir talepte bulundunuz.";
				echo $message;
			}
		}
	}
?>

<form method="post" name="support" id="support" action="" >
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr> 
          <td> 
            <fieldset>
            <legend><img src="<?php print $HOSTNAME.$template; ?>wrench_orange.gif" width="16" style="margin: 0 auto; border: 0px;" alt="<?php print $_LANG["SupportCenter"]; ?>" title="<?php print $_LANG["SupportCenter"]; ?>" /> <b><?php print $_LANG["SupportCenter"]; ?></b></legend>
			Karşılaştığınız teknik problemi veya iletmek istediğimiz servis talebinizi detaylı olarak 
			aşağıdaki bölümlere yazdıktan sonra talebimi gönder tuşuna basınız.<br /><br />
				<table width="100%" border="0" cellpadding="0" cellspacing="1">
					<tr>
						<td valign="top">Destek Numarası</td>
						<td valign="top"><input name="sp" type="text" id="sp" disabled="disabled" value="<?php print $supportkey; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Firma *</td>
						<td valign="top"><input name="organizationname" type="text" id="organizationname" disabled="disabled" value="<?php print $organization; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Ad Soyad *</td>
						<td valign="top"><input name="uname" type="text" id="uname" disabled="disabled" value="<?php print $uname; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">E-Mail *</td>
						<td valign="top"><input name="email" type="text" id="email" disabled="disabled" value="<?php print $email; ?>" /></td>
					</tr>
					<tr>
						<td valign="top">Telefon</td>
						<td valign="top"><input name="telphone" type="text" id="telephone" maxlength="31" /></td>
					</tr>
					<tr>
						<td valign="top"> Talep Detayı *<br />Arıza Detayı *</td>
						<td valign="top"><textarea cols="40" rows="15" name="supporttext"></textarea></td>
					</tr>
					
					<?php 
						if($error == -1)
						{
							;
						}
						else if($error == 0)
						{
							print "<tr><td colspan='2' align='center' class='success1'>".$message."</td></tr>";
						}
						else if($error > 0)
						{
							print "<tr><td colspan='2' align='center' class='attension1'>".$message."</td></tr>";
						}
					?>
						
					
					<tr>
						<td colspan="2" align="center"><br />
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