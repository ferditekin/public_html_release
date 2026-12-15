<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'phpmailer/vendor/autoload.php';

$mysqli = new mysqli('127.0.0.1', 'ferditekin', '123456', 'shopping2');
if ($mysqli->connect_error)
{
    die('Bağlantı başarısız: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

if (isset($_GET['S'])) {
    if ((int)$_GET['S'] <= 0)
	{
        $Cart = 0;
    }
	else
	{
        $Cart = (int)$_GET['S'];
    }
}
else
{
    $Cart = 0;
}

$Category = $Category ?? 0;
$CATCOUNT = $CATCOUNT ?? 1;
$Result2 = $Result2 ?? ['C' => ''];
$Company = $Company ?? '';



echo '
<table width="100%" cellpadding="0" cellspacing="0" class="cattable4">';

if ($_SESSION['ProductCount'] >= 0)
{
	if(isset($_GET['C']) && $_GET['C'] != '')
	{
		$uppercategory = $_GET['C'];
	}	
	else $uppercategory = 0;

echo
'
		<tr align="center" valign="top"> 
			<td><a href="index.php?C='.$uppercategory.'" title="Shopping"><img src="img/upcategory.gif" alt="Üst Kategori" width="25" height="25" style="border: 0;" /></a></td>
		</tr>
';
}

echo
'
	<tr> 
		<td>
			<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow10">
			<tr> 
				<td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>ALIŞVERİŞ SEPETİ ÜRÜN LİSTESİ</b></td>
				<td align="right" valign="top"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
				<td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
			</tr>
			</table>
		</td>
	</tr>
    <tr> 
       	<td align="center" ></td>
	</tr>
	';

$geneltoplam = 0;
$rgeneltoplam = [];

echo '<tr><td>';

// SEND MESSAGE BEGIN
if (isset($_POST['email']) && isset($_POST['tel']) && $_POST['email'] !='' && $_POST['tel'] !='')
{
    if (isset($_SESSION['ProductCount']) && $_SESSION['ProductCount'] > 0)
	{
		
		echo '<table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td>';
		echo '<tr style="background: #999;">';
		echo '<td colspan="'.$CATCOUNT.'" >Onayladığınız Sipariş Listesi</td>';
		echo '</tr>';
		$siparisno = date('YmdHis').':'.rand(100000000,999999999);
		$mailsiparistext = 'Onayladığınız Sipariş Listesi:\n\n*********************************************\n************ ÜRÜN LİSTESİ *******************\n*********************************************\n';
		
		if ($_SESSION['ProductCount'] > 0)
		{
			$temp = $_SESSION['Product'] ?? [];
	
			$icolor = 0;
			foreach ($temp as $key => $value)
			{
                $stmt = $mysqli->prepare('select * from product where ID=?');
                $stmt->bind_param('s', $key);
                $stmt->execute();
                $resObj = $stmt->get_result();
				$result = $resObj->fetch_assoc();
                $stmt->close();
				
                if (!$result) continue;

				if ($icolor % 2 == 0)
				{
					$rowcolor = 'style="background: #EEE;"'; //'bgcolor="#EEEEEE"';
				}
				else
				{
					$rowcolor = 'style="background: #DDD;"'; //'bgcolor="#DDDDDD"';
				}
                $icolor++;
				
				echo '<tr '.$rowcolor.'>';
				echo '<td>STOK NO: '.$result['ID'].' - '.$result['N1'].' x '.$value.' = '.($value*$result['Cost']).' '.$result['CostType'].'</td>';
				$mailsiparistext .= 'STOK NO: '.$result['ID'].' - '.$result['N1'].' x '.$value.' = '.($value*$result['Cost']).' '.$result['CostType'].'\n';
				echo '</tr>';
                
				if (!isset($rgeneltoplam[$result['CostType']]))
				{
					$rgeneltoplam[$result['CostType']] = 0;
				}
				$rgeneltoplam[$result['CostType']] += ($value*$result['Cost']);
			}
		}
		echo '<tr style="background: #999;"><td>Genel Toplam (KDV Hariç) = ';
		$mailsiparistext .= '*******************************************\nGenel Toplam (KDV Hariç) =';

		$icontrol = 0;
		foreach ($rgeneltoplam as $key => $value)
		{
			if ($icontrol == 0)
			{
				$icontrol = 1;
			}
			else
			{
				echo ' + '; $mailsiparistext .= ' + ';
			}
			echo ' '.$value.' '.$key;
			$mailsiparistext .= ' '.$value.' '.$key;
		}
		
		$safe_email = $_POST['email'];
        $safe_tel = $_POST['tel'];
		$mailsiparistext .= '\n*********************************************\n\nSiparişiniz '.$siparisno.' numarasıyla merkezimize iletilmiştir, teşekkür ederiz.\n\nE-Posta Adresiniz: '.$safe_email.'\nTelefon Numaranız: '.$safe_tel.'\n\nOnline Sipariş Sistemi\n'.$Company;
        $safe_message = str_replace('\n', '<br />', $mailsiparistext);
		$safe_subject = 'Siparis No ->> '.$siparisno;
		
		echo '</td></tr>';
		echo '<tr><td><br /><br />'.$safe_message.'<br /><br />';
	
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

		//if (0)
		if (!$mail->send())
		{
			echo 'SİPARİŞ İŞLEMİ BAŞARISIZ: '.$mail->ErrorInfo;
		}
		else
		{
			echo 
			'
				<span class="blink6">
				<b>LÜTFEN BEYAN ETTİĞİNİZ E-POSTA ADRESİNİ KONTROL EDİNİNİZ. 
				İLGİLİ SİPARİŞ TALEBİNİZ E-POSTA ADRESİNİZE GÖNDERİLMİŞTİR.<br /><br /></b>
				</span>
			';
			unset($_SESSION['ProductCount'], $_SESSION['Product']);
		}
		echo '</td></tr>
		</table>';
	}
	else
	{
		;
	}
}
// SEND MESSAGE END

echo '</td></tr>';
echo '<tr><td>';
//if (isset($_POST['email']) && isset($_POST['tel']) && $_POST['email'] !='' && $_POST['tel'] !='')
if (isset($_SESSION['ProductCount']) || !isset($_POST['tel'] ) && !isset($_POST['email']) )
{
	if ($_SESSION['ProductCount'] > 0)
	{
		echo
		'
			<table width="100%" border="0" cellpadding="0" cellspacing="0">
				<tr style="background: #999;">
					<td colspan="2"><b> [ Ürün Adı ] </b></td>
					<td align="center"><b> [ Ürün Kodu ] </b></td>
					<td align="right"><b> [ Birim Fiyat ] </b></td>
					<td align="center"><b> [ Adet ] </b></td>
					<td align="right"><b> [ Toplam Fiyat ] </b></td>
					<td align="center"><b> [ + ] </b></td>
					<td align="center"><b> [ - ] </b></td>
				</tr>
		';
		$temp = $_SESSION['Product'] ?? [];
		$icolor = 0; $ucont = 0;
		if (count($temp))
		{
			foreach ($temp as $key => $value)
			{
				$ucont++;
                $stmt = $mysqli->prepare('select * from product where ID=?');
                $stmt->bind_param('s', $key);
                $stmt->execute();
                $resObj = $stmt->get_result();
				$result = $resObj->fetch_assoc();
                $stmt->close();
				
                if (!$result) continue;

				if ($icolor % 2 == 0)
				{
					$rowcolor = 'style="background: #EEE;"'; 
				}
				else
				{
					$rowcolor = 'style="background: #DDD;"'; 
				}
                $icolor++;
				
				echo
				'
					<tr '.$rowcolor.'>
				';
				echo '<td><a href="index.php?C='.($result["CID"] ?? '').'&amp;P='.$key.'" class="blink2" title="'.$result['N1'].' >> Detaylar" >
				<img src="img/shopping.product.green.01.png" alt="'.$result['N1'].' >> Detaylar" style="border: 0;" /></a>
				</td>';

				echo '<td><a href="index.php?C='.($result["CID"] ?? '').'&amp;P='.$key.'" class="blink2" title="'.$result['N1'].' >> Detaylar" >'.($result['N1'] ?? '').'</a>
				</td>';	

				echo '<td align="center">';

				// CALL BARCODE IMAGE BEGIN
				//P2 L0090 A2 N?
				$EAN_13_Code = '8690000000000';

				$output['PLAN']['P'] = '2';
				$output['PLAN']['L'] = '0090';
				$output['PLAN']['A'] = '2';
				$output['PLAN']['N'] = $key;

				$injection_to_get_php = ''.$output['PLAN']['P'].''.$output['PLAN']['L'].''.$output['PLAN']['A'].''.$output['PLAN']['N'].'';
				$countcutting = strlen($injection_to_get_php);
				$countcurrent1 = 13 - $countcutting;
				$countcurrent2 = 0;
				if($countcutting<13)
				{
					$countcurrent1 = 13 - $countcutting;
					$cut5 = mb_substr($EAN_13_Code, $countcurrent2, $countcurrent1, 'UTF-8');
					$injection_to_get_php = ''.$cut5.''.$injection_to_get_php;
				} 
				else
				{
					$injection_to_get_php = $EAN_13_Code;
				} 
				$injection_to_get_php2 = 'P'.$output['PLAN']['P'].'.L'.$output['PLAN']['L'].'.A'.$output['PLAN']['A'].'.N'.$output['PLAN']['N'];
				$barcodeHTMLCSSLIB = 'img/PolimoreBarcodeImage.v4.ean13.php';
				echo '<a href="index.php?C='.($result["CID"] ?? '').'&amp;P='.$key.'" class="blink2" title="'.$injection_to_get_php2.' >> Detaylar" >';
				echo '<img src="'.$barcodeHTMLCSSLIB.'?code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.'" />';
				echo '</a>';
				// CALL BARCODE IMAGE END

				echo '</td>';

				echo '<td align="right">'.($result['Cost'] ?? 0).' '.($result['CostType'] ?? '').'</td>';
				echo '<td align="center">'.$value.'</td>';
				
                if (!isset($rgeneltoplam[$result['CostType']]))
				{
					$rgeneltoplam[$result['CostType']] = 0;
				}
				$rgeneltoplam[$result['CostType']] += ($value*$result['Cost']);
                
				echo '<td align="right">'.($value*$result['Cost']).' '.$result['CostType'].'</td>';

				echo
				'
					<td align="center" style="vertical-align: middle;">
						<form style="margin: 0px;" method="post" action="" name="formx'.$result['ID'].'">
						<fieldset style="border: 0px #FFFFFF solid;">
						<input type="hidden" name="PID" value="'.$result['ID'].'" />
						<input type="text" name="QUANT" size="1" value="1" />
						<input type="image" src="img/shopping.32.32.green.png" name="sepet" size="16,16" />
						</fieldset>
						</form>
					</td>
				';
				echo
				'
					<td align="center" style="vertical-align: middle;">
						<form style="margin: 0px;" method="post" action="" name="formy'.$result['ID'].'">
						<fieldset style="border: 0px #FFFFFF solid;">
						<input type="hidden" name="PDID" value="'.$result["ID"].'" />
						<input type="text" name="QUANT" size="1" value="1" />
						<input type="image" src="img/shopping.32.32.red.png" name="sepettensil" size="16,16" />
						</fieldset>
						</form>
					</td>
				';
				echo '</tr>';
			}
		}
		echo '<tr style="background: #999;"><td colspan="8" align="right"> [Genel Toplam (KDV Hariç)] = <b>';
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
					echo ' + '; 
				}
				echo ' '.$value.' '.$key;
			}
		}
		echo ' </b></td></tr>';
		echo
		'
			<tr>
		';
		if(!isset($_POST['email']) || !isset($_POST['tel'])) $uyariyazisi = isset($_POST['siparis1']) ? '<span class="blink5"><b>! ! ! SİPARİŞ İÇİN ZORUNLU ALANLARI LÜFEN DOLDURUNUZ ! ! !</b></span>' : '';
		else if(isset($_POST['email']) && isset($_POST['tel'])) $uyariyazisi = isset($_POST['siparis1']) ? '<span class="blink5"><b>! ! ! SİPARİŞ İÇİN ZORUNLU ALANLARI LÜFEN DOLDURUNUZ ! ! !</b></span>' : '';
		echo
		'
			<td colspan="8" align="right"><br />'.$uyariyazisi.'<br /><br />
			Sipariş Formu İçin Zorunlu Bilgiler:<br /><br />
			<form style="margin: 0px;" method="post" action="" name="form2_safemail">
			<fieldset style="border: 1px #FFFFFF solid;">
			* E-Posta Adresiniz : <input type="text" name="email" /><br /><br />
			* Telefon Numaranız : <input type="text" name="tel" /><br />
			<input type="hidden" name="siparis1" value="OK" /><br />
			<input type="submit" name="siparis2" value="SİPARİŞİ ONAYLA" />
			</fieldset>
			</form>
		</td></tr></table></td></tr>';
	}
	else
	{
		 echo '</td></tr>';
	}
}
else
{
	 echo '</td></tr>';
}

echo
'
        <tr> 
          <td>
		  	<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow9">
			<tr>
			<td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
			<td align="right" valign="bottom"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
			<td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
			</tr>
			</table>
		  </td>
        </tr>
	</table>
';
?>