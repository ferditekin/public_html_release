<?php
ConnectDb();

if(isset($_GET['C']))
{
	if($_GET['C'] <= 0)$Category = 0;
	else
	{
		$Category = $_GET['C'];
	}
}
else $Category = 0;

if(isset($_GET['P']))
{
	if($_GET['P'] <= 0)$ProductID = 0;
	else
	{
		$ProductID = $_GET['P'];
	}
}
else $ProductID = 0;

if($ProductID != 0)
{
	$query = 'select * from product where (ID = '.$ProductID.')';
	$ResultP = FetchDb($query);

	if($ResultP->N1 != '')$Name = $ResultP->N1;
	else if($ResultP->N6 != '')$Name = $ResultP->N6;
	else if($ResultP->N2 != '')$Name = $ResultP->N2;
	else if($ResultP->N3 != '')$Name = $ResultP->N3;
	else if($ResultP->N4 != '')$Name = $ResultP->N4;
	else if($ResultP->N5 != '')$Name = $ResultP->N5;
	else if($ResultP->N7 != '')$Name = $ResultP->N7;
	else if($ResultP->N8 != '')$Name = $ResultP->N8;
	
	$Category = $ResultP->CID;
}
else
{
    $Name = 'Ürün Adı Yok';
}

echo
'
      <table width="100%" cellpadding="0" cellspacing="0">
';


{
	echo 
	'
	  <tr align="center" valign="top"> 
		<td><a href="index.php?C='.$Category.'" title="'.$Category.'"><img src="'.$HOSTNAME.'img/up.category.64.64.01.png" alt="Kategori" width="32" height="32" style="border: 0;" /></a><br /><br /></td>
	  </tr>
	';
}

echo
'
        <tr> 
          <td>
		  	<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow8">
              <tr> 
                <td align="left" valign="top"><img src="img/tl.gif" width="12" height="14" alt="corner_tl" /><b>'.$Name.'</b></td>
                <td align="left"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
                <td align="right" valign="top"><img src="img/tr.gif" width="12" height="14" alt="corner_tr" /></td>
              </tr>
            </table>
		  </td>
        </tr>
        <tr> 
          <td align="center" class="cattable5"> 
';

echo
'
			<table width="100%">
              <tr> 
                <td valign="top"> <table width="100%">';
					if($ResultP->N1 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Ürün Adı</strong></td>
						  <td> : '.$ResultP->N1.'</td>
						</tr>
						';
					}
					
					if($ResultP->N2 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Ürün Alt Adı</strong></td>
						  <td> : '.$ResultP->N2.'</td>
						</tr>
						';
					}
					
					if($ResultP->N3 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Ürün Türü</strong></td>
						  <td> : '.$ResultP->N3.'</td>
						</tr>
						';
					}
					
					if($ResultP->N4 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Ürün Alt Türü</strong></td>
						  <td> : '.$ResultP->N4.'</td>
						</tr>
						';
					}
					
					if($ResultP->N5 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Model Adı</strong></td>
						  <td> : '.$ResultP->N5.'</td>
						</tr>
						';
					}
					
					if($ResultP->N6 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Seri Numarası</strong></td>
						  <td> : '.$ResultP->N6.'</td>
						</tr>
						';
					}
					
					if($ResultP->N7 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Tarih Kodu</strong></td>
						  <td> : '.$ResultP->N7.'</td>
						</tr>
						';
					}

					if($ResultP->N8 != '')
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Markası</strong></td>
						  <td> : '.$ResultP->N8.'</td>
						</tr>
						';
					}
					
					if($ResultP->Description != '')
					{
						$text = str_replace('\n', '<br />', $ResultP->Description);
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Açıklaması</strong></td>
						  <td>'.$text.'</td>
						</tr>
						';
					}
					
					if($ResultP->Stok >= 0)
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Stok Miktarı</strong></td>
						  <td> : Var</td>
						</tr>
						';
					}
					else
					{
						echo
						'
						<tr valign="top"> 
						  <td class="td4"><strong>Stok Miktarı</strong></td>
						  <td> : Yok</td>
						</tr>
						';
					}
					
					if($ResultP->Cost > 0)
					{
						if($ResultP->CostType != '')
						{
							$formatted = $ResultP->Cost;
							echo
							'
							<tr valign="top"> 
							  <td class="td4"><strong>Birim Fiyatı (KDV Hariç)</strong></td>
							  <td> : '.$formatted.' '.$ResultP->CostType.'</td>
							</tr>
							';
						}
						else
						{
							$formatted = $ResultP->Cost;
							echo
							'
							<tr valign="top"> 
							  <td class="td4"><strong>Birim Fiyatı</strong></td>
							  <td> : '.$formatted.'</td>
							</tr>
							';
						}
						
					}
					
					echo
					'
                	</table></td>
                	<td align="right" valign="top">';
				
				if($ResultP->P1 == '')
				{
					//if($ResultP->P1 != '')$picture = 'img/upload/'.$ResultP->P1;
					$picture = $HOSTNAME.'img/cpu.1.gif';

					echo
					'
					<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" >
						<tr> 
						<td></td>
						</tr>
					</table><br />
					';
				}
				else
				{
					//if($ResultP->P1 != '')$picture = 'img/upload/'.$ResultP->P1;
					$picture = $HOSTNAME.'img/upload/'.$ResultP->P1;

					echo
					'
					<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" >
						<tr> 
						<td></td>
						</tr>
					</table><br />
					';
				}
				
				if($ResultP->P2 == '') 
				{
					//if($ResultP->P2 != '')$picture = 'img/upload/'.$ResultP->P2;
					$picture = $HOSTNAME.'img/cpu.2.gif';
				
					echo
					'
					<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 250px; width: 250px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" >
						<tr> 
						<td></td>
						</tr>
					</table><br />
					';
				}
				else
				{
					//if($ResultP->P2 != '')$picture = 'img/upload/'.$ResultP->P2;
					$picture = $HOSTNAME.'img/upload/'.$ResultP->P2;
				
					echo
					'
					<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 250px; width: 250px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" >
						<tr> 
						<td></td>
						</tr>
					</table><br />
					';
				}
				  
				  if($ResultP->P3 != '')
				  {
					  echo
					  '
					  	<br /><a href="'.$HOSTNAME.'img/upload/'.$ResultP->P3.'"><img src="'.$HOSTNAME.'img/images.gif" style="border: 0; vertical-align: middle;" width="16" height="16" alt="Büyük Resim" /> Büyük Resim</a><br />
					  	
					  ';
				  }
				  
				  if($ResultP->PDF != '')
				  {
					  echo
					  '
						<br /><a href="'.$HOSTNAME.'img/upload/'.$ResultP->PDF.'" onclick="window.open(this.href); return false;"><img src="'.$HOSTNAME.'img/acrobat.gif" width="16" height="16" alt="PDF Dosyası" style="border: 0; vertical-align: middle;" /> PDF Dosyası</a><br />
						<br /><br />
					  ';
				  }
				  else echo '<br />';
				  
				  $udate = ConvertMysqlToHtmlDate($ResultP->UD, '.');
				  $ndate = date('d.m.Y');

				  echo
				  '
				  </td>
              </tr>
            </table>
            Bu bilgi '.$udate.' tarihinde güncellenmiş olup, '.$ndate.' tarihine kadar geçerlidir.<br /><br /><strong>[Ürün Kodu: '.$ResultP->ID.']</strong>';
			  
			if($ResultP->Stok >= 0)
			{
				echo
				'
					<form style="margin: 0px;" method="post" action="" name="form'.$ResultP->ID.'">
					<fieldset style="border: 0px #FFFFFF solid;">
					Sepete Ekle <input type="hidden" name="PID" value="'.$ResultP->ID.'" /><br />
					<input type="text" name="QUANT" size="1" value="1" /><br />
					<input type="image" src="'.$HOSTNAME.'img/shopping.32.32.green.png" value="Sepete Ekle" name="sepet" size="32,32" />
					</fieldset>
					</form>
				';
			}
			
			if(isset($_SESSION['Username']))
			{
				echo
				'
					<a href="indexadmin.php?Product=OK&amp;ProductID='.$ResultP->ID.'&amp;C='.$ResultP->CID.'"><img src="'.$HOSTNAME.'img/edit.32.32.black.png" width="32" height="32" alt="'.$ResultP->N1.' >> Düzenle" style="border: 0;" /></a><br /><br />
				';
			}

			// CALL BARCODE IMAGE BEGIN
			//P2 L0090 A2 N?
			$EAN_13_Code = '8690000000000';

			$output['PLAN']['P'] = '2';
			$output['PLAN']['L'] = '0090';
			$output['PLAN']['A'] = '2';
			$output['PLAN']['N'] = ''.$ResultP->ID.'';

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
			$barcodeHTMLCSSLIB = $HOSTNAME.'img/PolimoreBarcodeImage.v4.ean13.php';
			echo '<div style="float:right;"><a href="javascript:history.back(1)" title="'.$injection_to_get_php2.'">';
			echo '<img src="'.$barcodeHTMLCSSLIB.'?code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.'" />';
			echo ' </a>&nbsp;</div>';
			// CALL BARCODE IMAGE END

			echo
			'
					</td>
					</tr>
					<tr> 
					<td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow7">
						<tr> 
							<td align="left" valign="bottom"><img src="img/bl.gif" width="12" height="14" alt="corner_bl" /></td>
							<td align="right" valign="top"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
							<td align="right" valign="bottom"><img src="img/br.gif" width="12" height="14" alt="corner_br" /></td>
						</tr>
						</table>
					</td>
					</tr>
				</table>
			';
?>