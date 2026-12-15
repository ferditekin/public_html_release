<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'phpmailer/vendor/autoload.php';

$mysqli = new mysqli("127.0.0.1", "ferditekin", "123456", "shopping");
if ($mysqli->connect_error)
{
    die("Bağlantı başarısız: " . $mysqli->connect_error);
}
$mysqli->set_charset("utf8mb4");

if (isset($_GET["S"])) {
    if ((int)$_GET["S"] <= 0)
	{
        $Cart = 0;
    }
	else
	{
        $Cart = (int)$_GET["S"];
    }
}
else
{
    $Cart = 0;
}

$Category = $Category ?? 0;
$CATCOUNT = $CATCOUNT ?? 1;
$Result2 = $Result2 ?? ["C" => ""];
$Company = $Company ?? "";

echo
'
	<table width="100%" cellpadding="0" cellspacing="0" bordercolor="#FFFFFF">
        <tr bordercolor="#FFFFFF">
          <td bordercolor="#FFFFFF">
		    <table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#D0D000" class="innershadow10">
              <tr> 
                <td width="14" align="left" valign="top"><img src="img/tl.gif" width="14" height="12"></td>
                <td align="left"><font size="2" face="Arial, Helvetica, sans-serif"><strong><font color="#444444">SEPET YÖNETİMİ </font></strong></font></td>
                <td width="14" align="right" valign="top"><img src="img/tr.gif" width="14" height="12"></td>
              </tr>
            </table>
		  </td>
        </tr>
        <tr>
          <td align="center" valign="middle" bordercolor="#CCCCCC" class="cattable2">
';

echo
'
	<table width="100" border="0" cellpadding="5" bordercolor="#FFFFFF" align="center">
';

if ($Category != 0)
{
    echo
	'
			<tr align="center" valign="top" bordercolor="#CC6666"> 
			<td colspan="'.$CATCOUNT.'"><a href="index.php?C='.$Result2["C"].'">
			<img src="img/upcategory.gif" border="0" alt="Üst Kategori" title="Üst Kategori" width="25" height="25"></a>
			</td>
			</tr>
	';
}

$geneltoplam = 0;
$rgeneltoplam = [];

if (isset($_POST["siparis"]) && ($_POST["email"] ?? "") != "" && ($_POST["tel"] ?? "") != "")
{
    if (isset($_SESSION["ProductCount"]) && $_SESSION["ProductCount"] > 0)
	{
		
		//echo "<table width='100%'>";
		echo
		"
			<tr bgcolor='#999999'>
		";
		echo
		"
			<td>
			Onayladığınız Sipariş Listesi
			</td>
			</tr>
		";

		$siparisno = date("YmdHis").":".rand(100000000,999999999);
		$mailsiparistext = "Onayladığınız Sipariş Listesi:\n\n*********************************************\n************ ÜRÜN LİSTESİ *******************\n*********************************************\n";
		
		if ($_SESSION["ProductCount"] > 0)
		{
			$temp = $_SESSION["Product"] ?? [];
	
			$icolor = 0;
			foreach ($temp as $key => $value)
			{
                // Güvenli MySQLi Prepared Statement Sorgusu
                $stmt = $mysqli->prepare("select * from product where ID=?");
                $stmt->bind_param("s", $key);
                $stmt->execute();
                $resObj = $stmt->get_result();
				$result = $resObj->fetch_assoc();
                $stmt->close();
				
                if (!$result) continue;

				if ($icolor % 2 == 0)
				{
					$rowcolor = "bgcolor='#EEEEEE'";
				}
				else
				{
					$rowcolor = "bgcolor='#DDDDDD'";
				}
                $icolor++;
				
				echo
				"
					<tr ".$rowcolor.">
				";
				echo
				"	<td>
					STOK NO: ".$result["ID"]." - ".$result["N1"]." x ".$value." = ".($value*$result["Cost"])." ".$result["CostType"]."
					</td>";
				$mailsiparistext .= "STOK NO: ".$result["ID"]." - ".$result["N1"]." x ".$value." = ".($value*$result["Cost"])." ".$result["CostType"]."\n";
				echo "</tr>";
                
				if (!isset($rgeneltoplam[$result["CostType"]]))
				{
					$rgeneltoplam[$result["CostType"]] = 0;
				}
				$rgeneltoplam[$result["CostType"]] += ($value*$result["Cost"]);
			}
		}
		echo
		"
			<tr><td bgcolor='#999999'>Genel Toplam (KDV Hariç) = 
		";
		$mailsiparistext .= "*******************************************\nGenel Toplam (KDV Hariç) =";

		$icontrol = 0;
		foreach ($rgeneltoplam as $key => $value)
		{
			if ($icontrol == 0)
			{
				$icontrol = 1;
			}
			else
			{
				echo " + "; $mailsiparistext .= " + ";
			}
			echo " ".$value." ".$key;
			$mailsiparistext .= " ".$value." ".$key;
		}
		
		$safe_email = $_POST["email"];
        $safe_tel = $_POST["tel"];
		$mailsiparistext .= "\n*********************************************\n\nSiparişiniz ".$siparisno." numarasıyla merkezimize iletilmiştir, teşekkür ederiz.\n\nE-Posta Adresiniz: ".$safe_email."\nTelefon Numaranız: ".$safe_tel."\n\nOnline Sipariş Sistemi\n".$Company;
        $safe_message = str_replace("\n", "<br />", $mailsiparistext);
		$safe_subject = 'Siparis No ->> '.$siparisno;
		
		echo
		"
			</td></tr>
		";
		echo
		"
			<tr><td>
				<br />E-Posta Adresiniz: ".$safe_email." <br /><br /><br />".$safe_message."<br /><br />
		";
	
		$mail = new PHPMailer(true);
		$mail -> CharSet = 'utf-8';
		$mail->isSMTP();
		$mail->Host       = 'smtp.gmail.com';
		$mail->SMTPAuth   = true;
		$mail->Username   = 'ferditekin@gmail.com';
		$mail->Password   = 'ushh qxkr dkgq mwea';
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port       = 587;
		$mail->setFrom('ferditekin@gmail.com', 'Ferdi Tekin');
		$mail->addAddress($safe_email, $safe_tel); // Add a recipient
		$mail->addReplyTo('ferditekin@gmail.com');
		$mail->addBCC("ferditekin@outlook.com");  
		$mail->addCC("ferditekin@gmail.com");			

		$mail->isHTML(true);
		$mail->Subject = html_entity_decode($safe_subject);
		$mail->Body    = $safe_message;
		$mail->AltBody = $mailsiparistext;


		if (!$mail->send())
		{
			echo "<font size='2' face='Arial, Helvetica, sans-serif' color='#FF0000'>SİPARİŞ İŞLEMİ BAŞARISIZ: " . $mail->ErrorInfo."</font>";
		}
		else
		{
			echo "Telefon Numaranız: ".$safe_tel."<br /><br />Siparişiniz <b>".$siparisno."</b> numarasıyla merkezimize iletilmiştir. Teşekkür ederiz.<br /><br /><br /><font size='2' face='Arial, Helvetica, sans-serif' color='#00FF00'><strong>LÜTFEN BEYAN ETTİĞİNİZ E-POSTA ADRESİNİ KONTROL EDİNİNİZ. İLGİLİ SİPARİŞ TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></strong></font>";
			unset($_SESSION["ProductCount"], $_SESSION["Product"]);
		}
		echo
		"
			</td></tr></table>
			</td></tr>
		";
	}
	else
	{
		echo "</table>
			</td></tr>";
	}
}
else if (isset($_SESSION["ProductCount"]))
{
	if ($_SESSION["ProductCount"] > 0)
	{
		echo
		"
			<table width='100%'>
				<tr bgcolor='#999999'>
					<td>Ürün Adı</td>
					<td align='right'>Birim Fiyat</td>
					<td align='center'>Adet</td>
					<td align='right'>Toplam Fiyat</td>
					<td align='center'>+</td>
					<td align='center'>-</td>
				</tr>";
		$temp = $_SESSION["Product"] ?? [];
		$icolor = 0; $ucont = 0;
		if (count($temp))
		{
			foreach ($temp as $key => $value)
			{
				$ucont++;
                $stmt = $mysqli->prepare("select * from product where ID=?");
                $stmt->bind_param("s", $key);
                $stmt->execute();
                $resObj = $stmt->get_result();
				$result = $resObj->fetch_assoc();
                $stmt->close();
				
                if (!$result) continue;

				if ($icolor % 2 == 0)
				{
					$rowcolor = "bgcolor='#EEEEEE'";
				}
				else
				{
					$rowcolor = "bgcolor='#DDDDDD'";
				}
                $icolor++;
				
				echo
				"
					<tr ".$rowcolor.">
				";
				echo
				'
					<td>
					<a href="index.php?C='.($result["CID"] ?? '').'&P='.$key.'" class="blink2" title="'.$result["N1"].' >> Detaylar" >
					<img src="img/shopping.product.green.01.png" align="absmiddle" border="0" alt="'.$result["N1"].' >> Detaylar" />'.($result["N1"] ?? '').'
					</a>
					</td>';
				echo "<td align='right'>".($result["Cost"] ?? 0)." ".($result["CostType"] ?? "")."</td>";
				echo "<td align='center'>$value</td>";
				
                if (!isset($rgeneltoplam[$result["CostType"]])) { $rgeneltoplam[$result["CostType"]] = 0; }
				$rgeneltoplam[$result["CostType"]] += ($value*$result["Cost"]);
                
				echo
				"
					<td align='right'>".($value*$result["Cost"])." ".$result["CostType"]."</td>
				";
				echo
				"
					<td align='center' style='vertical-align: middle;'>
					<form style='margin: 0px;' method='post' action='' name='formx_".$result["ID"]."'>
					<input type='hidden' name='PID' value='".$result["ID"]."' />
					<input type='text' name='QUANT' size='1' value='1'><br />
					<input type='image' src='img/shopping.32.32.green.png' name='sepet' size='16,16' border='0' />
					</form>
					</td>";
				echo
				"
					<td align='center' style='vertical-align: middle;'>
					<form style='margin: 0px;' method='post' action='' name='formy_".$result["ID"]."'>
					<fieldset style='border: 0px #FFFFFF solid;'>
					<input type='hidden' name='PDID' value='".$result["ID"]."' />
					<input type='text' name='QUANT' size='1' value='1' /><br />
					<input type='image' src='img/shopping.32.32.red.png' name='sepettensil' size='16,16' border='0' />
					</fieldset>
					</form>
					</td>";
				echo
				"
					</tr>
				";
			}
		}
		echo
		"
			<tr>
			<td colspan='6' align='right' bgcolor='#AAAAAA'>Genel Toplam (KDV Hariç) = 
		";
		$icontrol = 0;
		if ($ucont)
		{
			foreach ($rgeneltoplam as $key => $value)
			{
				if ($icontrol == 0)
				{
					$icontrol = 1;
				}
				else
				{
					echo " + "; 
				}
				echo " ".$value." ".$key;
			}
		}
		echo
		"
			</td>
			</tr>
			<tr>";
		$uyariyazisi = isset($_POST["siparis"]) ? '<b>! ! ! SİPARİŞ İÇİN ZORUNLU ALANLARI LÜFEN DOLDURUNUZ ! ! !</b>' : "";
		echo
		"
			<td colspan='6' align='right'><br /><br />".$uyariyazisi."<br /><br />Sipariş Formu İçin Zorunlu Bilgiler:<br /><br />
			<form style='margin: 0px;' method='post' action='' name='siparisformu1'>
			<fieldset style='border: 0px #FFFFFF solid;'>
			* E-Posta Adresiniz : <input type='text' name='email' /><br /><br />
			* Telefon Numaranız : <input type='text' name='tel' /><br /><br />
			<input type='hidden' name='siparis' value='OK' />
			<input type='submit' name='siparis' value='SİPARİŞİ ONAYLA' />
			</fieldset>
			</form>
			</td>
			</tr>
		</table>
		</td>
		</tr>";
	}
	else
	{
		echo "</table></td></tr>";
	}
}
else
{
	echo "</table></td></tr>";
}

echo
'
	</td>
	</tr>
	<tr>
	<td>
		<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#DEDE00" class="innershadow9">
		<tr>
		<td width="14" align="left" valign="bottom">
		<img src="img/bl.gif" width="14" height="12" alt="corner_bl" />
		</td>
		<td align="right" valign="top">
		<img src="img/blank.gif" width="1" height="1" alt="corner_blank" />
		</td>
		<td width="14" align="right" valign="bottom">
		<img src="img/br.gif" width="14" height="12" alt="corner_br"/>
		</td>
		</tr>
		</table>
		</td>
		</tr>
		</table><br />';
?>