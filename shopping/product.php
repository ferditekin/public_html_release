<?php
ConnectDb();

if(isset($_GET['C']))
{
	if($_GET['C'] <= 0)
	{
		$Category = 0;
		$CList = 0;
	}
	else
	{
		$Category = $_GET['C'];
		$query = 'select * from category where ID="'.$_GET['C'].'"';
		$RList = FetchDb($query);
		$CList = $RList->Type;
	}
}
else
{
	$Category = 0;
	$CList = 0;
}

$CATCOUNT_COL = 6; 

if($Category == 0)
{
	$query2 = 'select COUNT(*) as LAST from product where (CID != "0")';
	$ResultPC = FetchDb($query2);
	$ResultProductCount = $ResultPC->LAST;
	$ResultProductTotal = $ResultPC->LAST;
	$a = $ResultProductCount;
	
	if($a < 0) $a = 0;
	$b = rand(0, $a);
	if($b > $a) $b = $a - 12;
	else if($b < 0) $b = 0;
	$a = $b + 12; 

	$query = 'select * from product where (CID != "0") limit '.$b.', 12';
}
else
{
	$query4 = 'select COUNT(*) as LAST from product where (CID != "0")';
	$ResultPC4 = FetchDb($query4);
	$ResultProductTotal = $ResultPC4->LAST;

	$query3 = 'select COUNT(*) as LAST from product where (CID = "'.$Category.'")';
	$ResultPC = FetchDb($query3);
	$ResultProductCount = $ResultPC->LAST;

	$query = 'select * from product where (CID = "'.$Category.'" AND CID != "0") order by N1';
	$query2 = 'select COUNT(*) as LAST from product where (CID = "'.$Category.'" AND CID != "0")';
	
}

$sql = $mysqli->query($query2);
$obj = $sql->fetch_object();
$ResultPC = $sql->num_rows;

$ResultP = $mysqli->query($query);

$PROLINK = 1;
if($ResultPC == 0)
{
	$PROLINK = 0;
}

$i = 0;
$itemp = 0;
$ri = 0;

if($PROLINK != 0)
{
	echo '
      <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr> 
          <td>
		    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow6">
              <tr> 
                <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>'.$title.' ÜRÜN LİSTESİ</b></td>
                <td align="left"></td>
                <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
              </tr>
            </table>
		  </td>
        </tr>
        <tr> 
          <td align="center" class="cattable5"> 
	';

	if($CList == 0)
	{
		echo '<table border="0" cellpadding="5" >';
		
		while($Row = $ResultP->fetch_object())
		{
			if(($itemp % $CATCOUNT_COL) == 0) {
				echo '<tr align="center" valign="top" >';
			}
			echo '<td>';
			
			if($Row->P1 != '') $picture = 'img/upload/'.$Row->P1;
			else $picture = 'img/cpu.1.gif';
			
			if($Row->N1 != '') $Name = $Row->N1;
			else if($Row->N6 != '') $Name = $Row->N6;
			else if($Row->N2 != '') $Name = $Row->N2;
			else if($Row->N3 != '') $Name = $Row->N3;
			else if($Row->N4 != '') $Name = $Row->N4;
			else if($Row->N5 != '') $Name = $Row->N5;
			else if($Row->N7 != '') $Name = $Row->N7;
			else if($Row->N8 != '') $Name = $Row->N8;
			else $Name = 'İsimsiz Ürün';
			
			echo
			'
				<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" onclick="window.location.href=\'index.php?C='.$Category.'&amp;P='.$Row->ID.'\'" >
					<tr> 
					<td><img src="img/blank.gif" width="100" height="100" alt="corner_blank" /></td>	
					</tr>
				</table>
				
			';
			
			echo '<a href="index.php?C='.$Category.'&amp;P='.$Row->ID.'" >'.$Name.'</a><br />';
			
			echo 'Fiyat: '.$Row->Cost.' '.$Row->CostType;
			
			if($Row->Stok >= 0)
			{
				echo
				'
					<br />
					<form style="margin: 0px;" method="post" action="" name="form'.$Row->ID.'" id="form'.$Row->ID.'">
					<fieldset style="border: 0px #FFFFFF solid; ">
					<input type="hidden" name="PID" value="'.$Row->ID.'" />
					<input type="text" name="QUANT" size="1" value="1" /><br />
					<input type="image" src="img/shopping.32.32.green.png" value="Sepete Ekle" name="sepet" size="32,32" />
					</fieldset>
					</form>
				';
			}

			if(isset($_SESSION['Username']))
			{
				echo ' <a href="indexadmin.php?Product=OK&amp;ProductID='.$Row->ID.'&amp;C='.$Row->CID.'" title="Ürünü Düzenle"><img src="img/edit.32.32.black.png"  width="32" height="32" alt="'.$Row->N1.' >> Düzenle" style="border: 0; vertical-align: middle;" /></a>';
			}
			
			echo '</td>';
			
			if(($itemp % $CATCOUNT_COL) == ($CATCOUNT_COL - 1)) {
				echo '</tr>';
			}
			
			$i++;
			$itemp++;
		}
		
		// Eğer döngü tam satır kapanmadan bittiyse açık kalan tr'yi kapatıyoruz
		if(($itemp % $CATCOUNT_COL) != 0)
		{
			echo '</tr>';
		}
		echo '</table>';
	}
	else
	{
		echo
		'
		<table width="100%">
			<tr align="center" style="background: #AAA;"> 
				<td align="left"><strong>Ürün Adı</strong></td>
				<td align="center"><strong>Ürün Kodu</strong></td>
				<td><strong>Seri No</strong></td>
				<td><strong>Birim Fiyatı</strong></td>
				<td><strong>Stok Miktarı</strong></td>
				<td><strong>+</strong></td>
			</tr>
		';
		
		$ResultP->data_seek(0); 
		while($Row = $ResultP->fetch_object())
		{
			if(($ri%2)==0) $satirrengi = 'style="background: #EEE;"';
			else $satirrengi = '';
			
			if($Row->P1 != '') $picture = 'img/upload/'.$Row->P1;
			else $picture = 'img/cpu.1.gif';
			
			if($Row->N1 != '') $Name = $Row->N1;
			else if($Row->N6 != '') $Name = $Row->N6;
			else if($Row->N2 != '') $Name = $Row->N2;
			else if($Row->N3 != '') $Name = $Row->N3;
			else if($Row->N4 != '') $Name = $Row->N4;
			else if($Row->N5 != '') $Name = $Row->N5;
			else if($Row->N7 != '') $Name = $Row->N7;
			else if($Row->N8 != '') $Name = $Row->N8;
			else $Name = 'İsimsiz Ürün';
			
			if($Row->Stok >= 0) $stokdurumu = 'Var';
			else $stokdurumu = 'Yok';
			
			if($Row->Stok >= 0)
			{
				$sepetdurumu = '<form style="margin: 0px;" method="post" action="" name="form'.$Row->ID.'" id="form'.$Row->ID.'">
				<fieldset style="border: 0px #FFFFFF solid; ">
				<input type="hidden" name="PID" value="'.$Row->ID.'" />
				<input type="text" name="QUANT" size="1" value="1" />
				<input type="image" src="img/shopping.32.32.green.png" value="Sepete Ekle" name="sepet" size="32,32" />
				</fieldset>
				</form>';
			}
			else $sepetdurumu = '';
			
			echo '
				<tr '.$satirrengi.'>  
				<td align="left">';

			if(isset($_SESSION['Username']))
			{
				echo '<a href="indexadmin.php?Product=OK&amp;ProductID='.$Row->ID.'&amp;C='.$Row->CID.'" title="'.$Row->N1.' : Düzenle" > <img src="img/edit.32.32.black.png"  alt="'.$Row->N1.' : Düzenle" style="border: 0; vertical-align: middle;" /></a>';
			}

			echo '<a href="index.php?C='.$Category.'&amp;P='.$Row->ID.'" title="'.$Name.' : Detaylara Git" class="blink2">'.$Name.'</a>';
			echo '</td>';
			echo
			'	
				<td align="center">
			';

				// CALL BARCODE IMAGE BEGIN
				//P2 L0090 A2 N?
				$EAN_13_Code = '8690000000000';

				$output['PLAN']['P'] = '2';
				$output['PLAN']['L'] = '0090';
				$output['PLAN']['A'] = '2';
				$output['PLAN']['N'] = ''.$Row->ID.'';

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

				//echo '<a href="javascript:history.back(1)" title="'.$injection_to_get_php2.'">';
				echo '<a href="index.php?C='.$Category.'&amp;P='.$Row->ID.'" title="'.$injection_to_get_php2.' : Detaylara Git" class="blink2">';

				echo '<img src="'.$barcodeHTMLCSSLIB.'?code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.'" />';
				echo ' </a>';
				// CALL BARCODE IMAGE END

			
			echo
			'
				</td>
				<td>'.$Row->N6.'</td>
				<td align="right">'.$Row->Cost." ".$Row->CostType.'</td>
				<td align="center">'.$stokdurumu.'</td>
				<td align="center">'.$sepetdurumu.'</td>
				</tr>
			';
			$ri++;
		}
		echo '</table>';
	}

	echo '
          </td>
        </tr>
        <tr> 
          <td>
		    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow5">
              <tr> 
                <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                <td align="right" valign="bottom"><img src="img/blank.gif" width="4" height="38" alt="corner_blank" /></td>
                <td align="right" valign="bottom"><div style="text-align: right; vertical-align: bottom; padding-right: 5px; padding-bottom: 2px;"><b>Toplam Ürün Sayısı : </b> [ '.$ResultProductCount.' / '.$ResultProductTotal.' ]</div><img src="img/br.gif" width="14" height="12" alt="corner_br"/></td>
              </tr>
            </table>
		  </td>
        </tr>
      </table>
	';
}
?>