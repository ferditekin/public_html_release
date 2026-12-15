<?php
if(!isset($_SESSION['Username']))
{
	echo '<script>location.href="index.php"</script>';
	die();
}

ConnectDb();
$message = '';


if(isset($_POST['PID']))
{
	if($_POST['PID'] == 0 AND ($_POST['n1'] != '' OR $_POST['n6'] != ''))
	{
		$nd = date('Y-m-d');
		$ud = date('Y-m-d');
		$queryinsert =
		'
			insert into product (CID, ND, UD, N1, N2, N3, N4, N5, N6, N7, N8, P1, P2, P3, PDF, Cost, CostType, Stok, Description) values 
			("'.$_POST['upperc'].'", "'.$nd.'", "'.$ud.'", "'.$_POST['n1'].'", "'.$_POST['n2'].'", "'.$_POST['n3'].'", "'.$_POST['n4'].'", "'.$_POST['n5'].'", "'.$_POST['n6'].'", "'.$_POST['n7'].'", "'.$_POST['n8'].'", 
			"'.$_POST['picture1'].'", "'.$_POST['picture2'].'", "'.$_POST['picture3'].'", "'.$_POST['acrobat'].'", "'.$_POST['cost'].'", "'.$_POST['costtype'].'", "'.$_POST['stok'].'", "'.$_POST['description'].'")
		';
		QueryDb($queryinsert);
		$message = '<b>Yeni ÜRÜN başarıyla eklendi.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/shopping.product.green.01.png" width="32" height="32" style="border: 0; alt="Kategori işlemi tamamlandı. "/> '.$message.'<br /><br /></div><br />';
	}
	else if($_POST['PID'] AND ($_POST['n1'] != "" OR $_POST['n6'] != ''))
	{
		$ud = date('Y-m-d');
		$queryupdate =
		'
			update product set CID="'.$_POST['upperc'].'", UD="'.$ud.'", N1="'.$_POST['n1'].'", N2="'.$_POST['n2'].'", N3="'.$_POST['n3'].'", N4="'.$_POST['n4'].'", N5="'.$_POST['n5'].'", N6="'.$_POST['n6'].'", N7="'.$_POST['n7'].'",  N8="'.$_POST['n8'].'", 
			P1="'.$_POST['picture1'].'", P2="'.$_POST['picture2'].'", P3="'.$_POST['picture3'].'", PDF="'.$_POST['acrobat'].'" , Cost="'.$_POST['cost'].'", CostType="'.$_POST['costtype'].'", Stok="'.$_POST['stok'].'", Description="'.$_POST['description'].'" where ID="'.$_POST['PID'].'"
		';
		QueryDb($queryupdate);
		$message = '<b>ÜRÜN başarıyla güncellendi.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/shopping.product.green.01.png" width="32" height="32" style="border: 0;" alt="Kategori işlemi tamamlandı." /> '.$message.'<br /><br /></div><br />';
	}
}

if(isset($_GET['Delete']) && isset($_GET['DeleteID']))
{
	if($_GET['DeleteID'] != 0)
	{
		$querydelete = 'delete from product where ID="'.$_GET['DeleteID'].'"';
		QueryDb($querydelete);
		$message = '<b>ÜRÜN başarıyla silindi.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/delete.32.32.green.png" width="32" height="32" style="border: 0;" alt="Kategori işlemi tamamlandı." /> '.$message.'<br /><br /></div><br />';
	}
}

$currentCID	= '';

if(isset($_GET['ProductID']) || isset($_POST['PID'])) 
{
	if(isset($_POST['PID']) != '')
	{
		$wherec3 = $_POST['upperc'];
		$query = 'select * from product where ID="'.$_POST['PID'].'"';
	}
	else if( isset($_GET['ProductID']) != '' )
	{
		$wherec3 = $_GET['ProductID'];
		$query = 'select * from product where ID="'.$_GET['ProductID'].'"';
	}
	else
	{
		$wherec3 = 0;
		$query = 'select * from product where ID="0"';
	}

	$ResultC = FetchDb($query);
	if(isset($ResultC->ID) > 0)
	{	
		if(isset($_POST['upperc']))
		{
			$upperc = $_POST['upperc'];
			$wherec3 = $_POST['upperc'];
		}
		else
		{
			$upperc = $ResultC->CID;
			$wherec3 = $ResultC->CID;
		}

		$n1 = $ResultC->N1;
		$n2 = $ResultC->N2;
		$n3 = $ResultC->N3;
		$n4 = $ResultC->N4;
		$n5 = $ResultC->N5;
		$n6 = $ResultC->N6;
		$n7 = $ResultC->N7;
		$n8 = $ResultC->N8;
		$picture1 = $ResultC->P1;
		$picture2 = $ResultC->P2;
		$picture3 = $ResultC->P3;
		$acrobat = $ResultC->PDF;
		$cost = $ResultC->Cost;
		$costtype = $ResultC->CostType;
		$stok = $ResultC->Stok;
		$description = $ResultC->Description;
		$pid = $ResultC->ID;
		$formname = 'Ürün Düzenle';
		$coloredit = 'style="background: #00FF00;"'; //'#00FF00';
		$coloredit2 = 'style="background: #CCCCCC;"'; //'#00FF00';
		$coloredit3 = 'style="background: #FFFFFF;"'; //'#00FF00';
		$coloredit4 = 'style="background: #FF0000;"'; //'#00FF00';
		$coloredit6 = 'style="background: #f09c2f;"'; //'#00FF00';
		$coloredit7 = 'style="background: #AAAAAA;"'; //'#AAAAAA';
		$coloredit8 = 'style="background: #EEEEEE;"'; //'#AAAAAA';
	}
	else
	{
		$upperc = 0;
		$n1 = 'Ürün Adı '.rand(100,999);
		$n2 = 'Ürün Alt Adı '.rand(100,999);
		$n3 = 'Ürün Türü '.rand(100,999);
		$n4 = 'Ürün Alt Türü '.rand(100,999);
		$n5 = 'Model Adı '.rand(100,999);
		$n6 = rand(100000,999999);
		$n7 = date('d'.'.'.'m'.'.'.'Y');
		$n8 = 'Markası '.rand(100,999);
		$picture1 = 'basket.002.100.100.png';
		$picture2 = 'basket.002.250.250.png';
		$picture3 = 'basket.002.X.Y.png';
		$acrobat = '';
		$cost = rand(1000,9999);
		$costtype = '₺';
		$stok = rand(0,50);
		$description = 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. ';
		$pid = 0;
		$formname = 'Yeni Ürün Ekle';
		$coloredit = 'style="background: #0000FF;"';; //'#0000FF';
		$coloredit2 = 'style="background: #CCCCCC;"';; //'#0000FF';
		$coloredit3 = 'style="background: #FFFFFF;"'; //'#00FF00';
		$coloredit4 = 'style="background: #FF0000;"'; //'#00FF00';
		$coloredit6 = 'style="background: #f09c2f;"'; //'#00FF00';
		$coloredit7 = 'style="background: #AAAAAA;"'; //'#AAAAAA';
		$coloredit8 = 'style="background: #EEEEEE;"'; //'#AAAAAA';
	}
}
else
{
	$upperc = 0;
	$n1 = 'Ürün Adı '.rand(100,999);
	$n2 = 'Ürün Alt Adı '.rand(100,999);
	$n3 = 'Ürün Türü '.rand(100,999);
	$n4 = 'Ürün Alt Türü '.rand(100,999);
	$n5 = 'Model Adı '.rand(100,999);
	$n6 = rand(100000,999999);
	$n7 = date('d'.'.'.'m'.'.'.'Y');
	$n8 = 'Markası '.rand(100,999);
	$picture1 = 'basket.002.100.100.png';
	$picture2 = 'basket.002.250.250.png';
	$picture3 = 'basket.002.X.Y.png';
	$acrobat = '';
	$cost = rand(1000,9999);
	$costtype = '₺';
	$stok = rand(0,50);
	$description = 'Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. Uzun açıklama metni. ';
	$pid = 0;
	$formname = 'Yeni Ürün Ekle';
	$coloredit = 'style="background: #0000FF;"'; //'#0000FF';
	$coloredit2 = 'style="background: #CCCCCC;"'; //'#0000FF';
	$coloredit3 = 'style="background: #FFFFFF;"'; //'#00FF00';
	$coloredit4 = 'style="background: #FF0000;"'; //'#00FF00';
	$coloredit6 = 'style="background: #f09c2f;"'; //'#00FF00';
	$coloredit7 = 'style="background: #AAAAAA;"'; //'#AAAAAA';
	$coloredit8 = 'style="background: #EEEEEE;"'; //'#AAAAAA';
}

if(isset($_GET['C']))
{
	if($_GET['C'] > 0)
	{
		$wherec = $_GET['C'];
		$wherec2 = $_GET['C'];
	}
	else
	{
		$wherec = -1;
		$wherec2 = 0;
	}
}
else
{
	$wherec = -1;
	$wherec2 = 0;
}

if(isset($_POST['upperc']))
{
	if($_POST['upperc'] > 0)
	{
		$wherec = $_POST['upperc'];
		$wherec2 = $_POST['upperc'];
	}
	else
	{
		$wherec = -1;
		$wherec2 = 0;
	}
}

if($wherec == -1)$queryp0 = 'select COUNT(*) as LAST from product where 1';
else $queryp0 = 'select COUNT(*) as LAST from product where CID="'.$wherec.'"';
$ResultPL0 = FetchDb2($queryp0);

$queryp4 = 'select COUNT(*) as LAST from product where 1';
$ResultPL4 = FetchDb2($queryp4);

if($wherec == -1)$queryp1 = 'select COUNT(*) as LAST from product where 1';
else $queryp1 = 'select COUNT(*) as LAST from product where CID="'.$wherec2.'"';
$ResultPL1 = FetchDb($queryp1);

if($wherec == -1)$queryp2 = 'select * from product where 1 order by CID ASC, N1 ASC';
else $queryp2 = 'select * from product where CID="'.$wherec2.'" order by CID ASC, N1 ASC';
$ResultPL2 = QueryDb($queryp2);

$queryc3 = 'select * from category where 1';
$ResultCL3 = QueryDb($queryc3);

$categorylist = '<select name="upperc">';
$i = 0;

$CList[0] = 'ANA KATEGORİ';
$ResultCL1= $mysqli->query($queryc3);

$ResultCL = '';
while($ResultCL = $ResultCL1->fetch_object())
{
	if($ResultCL->ID == 0)
	{
		;
	}
	else
	{
		if($ResultCL->ID == $wherec2)$categorylist .= '<option value="'.$ResultCL->ID.'" selected="selected">'.$ResultCL->Name.'</option>';
		else $categorylist .= '<option value="'.$ResultCL->ID.'">'.$ResultCL->Name.'</option>';
		$CList[$ResultCL->ID] = $ResultCL->Name;
	}

	$i++;
}
$categorylist .= '</select>';

echo 
'
      <form name="form2" method="post" action="indexadmin.php?Product=OK&amp;C='.$wherec2.'" class="f01" >
        <table cellpadding="0">
          <tr> 
            <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow12" >
                <tr> 
                  <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>'.$formname.'</b></td>
                  <td align="left"></td>
                  <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
                </tr>
              </table></td>
          </tr>
          <tr> 
            <td '.$coloredit3.' class="cattable5"><table width="100%">
                <tr> 
                  <td>Kategori *</td>
                  <td>'.$categorylist.'</td>
                </tr>
                <tr> 
                  <td>Ürün Adı *</td>
                  <td><input name="n1" type="text" id="n1" value="'.$n1.'" /></td>
                </tr>
                <tr> 
                  <td>Ürün Alt Adı</td>
                  <td><input name="n2" type="text" id="n2" value="'.$n2.'" /></td>
                </tr>
                <tr> 
                  <td>Ürün Türü</td>
                  <td><input name="n3" type="text" id="n3" value="'.$n3.'" /></td>
                </tr>
                <tr> 
                  <td>Ürün Alt Türü</td>
                  <td><input name="n4" type="text" id="n4" value="'.$n4.'" /></td>
                </tr>
                <tr> 
                  <td>Model Adı</td>
                  <td><input name="n5" type="text" id="n5" value="'.$n5.'" /></td>
                </tr>
                <tr> 
                  <td>Seri No *</td>
                  <td><input name="n6" type="text" id="n6" value="'.$n6.'" /></td>
                </tr>
                <tr> 
                  <td>Tarih Kodu</td>
                  <td><input name="n7" type="text" id="n7" value="'.$n7.'" /></td>
                </tr>
                <tr> 
                  <td>Markası</td>
                  <td><input name="n8" type="text" id="n8" value="'.$n8.'" /></td>
                </tr>
                <tr> 
                  <td>Küçük Resim 
                    (100x100)</td>
                  <td><input name="picture1" type="text" id="picture1" value="'.$picture1.'" /></td>
                </tr>
                <tr> 
                  <td>Orta Resim 
                    (250x250)</td>
                  <td><input name="picture2" type="text" id="picture2" value="'.$picture2.'" /></td>
                </tr>
                <tr> 
                  <td>Büyük Resim 
                    (..X..)</td>
                  <td><input name="picture3" type="text" id="picture3" value="'.$picture3.'" /></td>
                </tr>
                <tr> 
                  <td>Acrobat Dosyası (.pdf)
                    </td>
                  <td><input name="acrobat" type="text" id="acrobat" value="'.$acrobat.'" /></td>
                </tr>
                <tr> 
                  <td>Birim Fiyatı (KDV Hariç)</td>
                  <td><input name="cost" type="text" id="cost" value="'.$cost.'" /></td>
                </tr>
                <tr> 
                  <td>Para Birimi</td>
                  <td><input name="costtype" type="text" id="costtype" value="'.$costtype.'" /></td>
                </tr>
                <tr> 
                  <td>Stok Miktarı</td>
                  <td><input name="stok" type="text" id="stok" value="'.$stok.'" /></td>
                </tr>
                <tr> 
                  <td>Açıklama *</td>
                  <td>
				  	<textarea name="description" id="description" rows="4" cols="50">'.$description.'</textarea>
				  </td>
                </tr>
                <tr align="center"> 
                  <td colspan="2"> <input name="SubmitGiris" type="submit" id="SubmitGiris" value="Onayla" />
                    <input type="hidden" name="PID" value="'.$pid.'" /> </td>
                </tr>
              </table></td>
          </tr>
          <tr> 
            <td>
			<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow11" >
                <tr> 
                  <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                  <td align="right" valign="top"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
                  <td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
                </tr>
            </table></td>
          </tr>
        </table>
      </form><br />
';
echo $message;

if( ($ResultPL1->LAST > 0) )
{
	echo
	'
	<table width="100%" cellpadding="0" cellspacing="0" class="f01" >
			<tr> 
			<td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow6" >
				<tr> 
					<td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>Ürün 
					Listesi [ '.$ResultPL1->LAST.' / '.$ResultPL4->LAST.' ]</b></td>
					<td align="left"></td>
					<td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
				</tr>
				</table>
			</td>
			</tr>
			<tr> 
			<td '.$coloredit2.' class="cattable2"><table width="100%">
				<tr align="center" '.$coloredit7.'> 
					<td align="left" colspan="2" ><b>Kategori</b></td>
					<td align="left" colspan="2" ><b>Ürün Adı</b></td>
					<td align="left"><b>Ürün Kodu</b></td>
					<td align="left"><b>Seri No</b></td>
					<td><b>Ürün Detayları</b></td>
					<td align="right"><b>Birim Fiyatı</b></td>
					<td><b>Stok Miktarı</b></td>
					<td><b>Açıklama</b></td>
					<td><b>Sil</b></td>
					<td><b>Düzenle</b></td>
				</tr>';

	$i = 0;

	$ResultPL = ''; 
	$ResultPL2 = QueryDb($queryp2);
	while(($ResultPL = $ResultPL2->fetch_object()) )
	{
		if($ResultPL->ID != 0)
		{
			if(($i%2) == 0) echo '<tr '.$coloredit8.' >';
			else echo '<tr>';
			$alttitle = 'Ürün Alt Adı: '.$ResultPL->N2.', Ürün Türü: '.$ResultPL->N3.', Ürün Alt Türü: '.$ResultPL->N4.', Model Adı: '.$ResultPL->N5.', Tarih Kodu: '.$ResultPL->N7.', Markası: '.$ResultPL->N8.', Resim 1 (100x100): '.$ResultPL->P1.', Resim 2 (250x250): '.$ResultPL->P2.', Resim 3 (...x...): '.$ResultPL->P3;
			
			echo
			' 
				<td><img src="img/shopping.basket.01.png" style="border: 0;" alt="'.$ResultPL->N1.' >> Kategoriye Git" title="'.$ResultPL->N1.' >> Kategoriye Git" /></td>
				<td style="border: 0;"><a href="indexadmin.php?Product=OK&amp;C='.$ResultPL->CID.'" title="'.$ResultPL->N1.' >> Kategoriye Git">'.$CList[$ResultPL->CID].'</a></td>
				<td align="left" valign="middle"><img src="img/shopping.product.01.png" style="border: 0;" alt="'.$ResultPL->N1.' >> Ürüne Git" /></td>
				<td align="left" valign="middle"><a href="indexadmin.php?Product=OK&amp;ProductID='.$ResultPL->ID.'&amp;C='.$ResultPL->CID.'" title="'.$ResultPL->N1.' >> Düzenle"><b>'.$ResultPL->N1.'</b></a></td>
				<td align="center" valign="middle">';

				// CALL BARCODE IMAGE BEGIN
				//P2 L0090 A2 N?
				$EAN_13_Code = '8690000000000';

				$output['PLAN']['P'] = '2';
				$output['PLAN']['L'] = '0090';
				$output['PLAN']['A'] = '2';
				$output['PLAN']['N'] = ''.$ResultPL->ID.'';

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
				echo '<a href="indexadmin.php?Product=OK&amp;ProductID='.$ResultPL->ID.'&amp;C='.$ResultPL->CID.'" title="'.$injection_to_get_php2.' >> Düzenle">';
				echo '<img src="'.$barcodeHTMLCSSLIB.'?code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.'" style="border: 0;" />';
				echo ' </a>';
				// CALL BARCODE IMAGE END

				echo '</td>
				<td align="center" valign="middle"><b>'.$ResultPL->N6.'</b></td>';

			echo
			'	<td align="center"><b><img src="img/page_text.gif" title="'.$alttitle.'" alt="'.$alttitle.'" /></b></td>
				<td align="right" ><b>'.$ResultPL->Cost.' '.$ResultPL->CostType.'</b></td>
				<td align="center" ><b>'.$ResultPL->Stok.'</b></td>';
				if ($ResultPL->Description != "")echo '<td align="center"><img src="img/info.gif" title="'.$ResultPL->Description.'" alt="'.$ResultPL->Description.'" /></td>';
				else echo '<td align="center"><img src="img/info.disable.gif" title="'.$ResultPL->Description.'" alt="'.$ResultPL->Description.'" /></td>';
			
			echo
			'
				<td align="center"><a href="indexadmin.php?Product=OK&amp;Delete=OK&amp;DeleteID='.$ResultPL->ID.'&amp;C='.$ResultPL->CID.'" title="'.$ResultPL->N1.' >> Sil"><img src="img/delete.32.32.black.png" style="border: 0;" alt="'.$ResultPL->N1.' >> Sil" /></a></td>
				<td align="center"><a href="indexadmin.php?Product=OK&amp;ProductID='.$ResultPL->ID.'&amp;C='.$ResultPL->CID.'" title="'.$ResultPL->N1.' >> Düzenle"><img src="img/edit.32.32.black.png" style="border: 0;" alt="'.$ResultPL->N1.' >> Düzenle" /></a></td>
				</tr>
			';
		}
		$i++;
	}

	echo
	'
		</table></td>
		</tr>
		<tr> 
		<td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow5" >
		<tr> 
		<td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
		<td align="right" valign="top"><img src="img/blank.gif" width="1" height="38" alt="corner_blank" /></td>
		<td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
		</tr>
		</table></td>
		</tr>
		</table>
	';
}
?>