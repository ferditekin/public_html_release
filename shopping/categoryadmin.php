<?php
if(!isset($_SESSION['Username']))
{
	echo '<script>location.href="index.php"</script>';
	die();
}

$message = '';

ConnectDb();

if(isset($_POST['CID']))
{
	if($_POST['CID'] == 0 AND $_POST['name'] != '')
	{
		$queryinsert = 'insert into category (C, Name, Picture, Type, Description) values ("'.$_POST['upperc'].'", "'.$_POST['name'].'", "'.$_POST['picture'].'", "'.$_POST['type'].'", "'.$_POST['description'].'")';
		QueryDb($queryinsert);
		$message = '<b>Yeni kategori başarıyla EKLENDİ.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/shopping.basket.green.01.png" width="32" height="32" style="border: 0; vertical-align: middle;" alt="Kategori ekleme işlemi tamamlandı. "/> '.$message.'</div>';
	}
	else if($_POST['CID'] AND $_POST['name'] != '')
	{
		$queryupdate = 'update category set C="'.$_POST['upperc'].'", Name="'.$_POST['name'].'", Picture="'.$_POST['picture'].'", Type="'.$_POST['type'].'", Description="'.$_POST['description'].'" where ID="'.$_POST['CID'].'"';
		QueryDb($queryupdate);
		$message = '<b>Kategori başarıyla GÜNCELLENDİ.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/shopping.basket.green.01.png" width="32" height="32" style="border: 0; vertical-align: middle;" alt="Kategori güncelleme işlemi tamamlandı. "/> '.$message.'</div>';
	}
}

if(isset($_GET['Delete']) && isset($_GET['DeleteID']))
{
	
	$query1 = 'select COUNT(*) as LAST from product where CID="'.$_GET["DeleteID"].'"';
	$ResultCount = FetchDb($query1);

	$query2 = 'select COUNT(*) as LAST from category where C="'.$_GET["DeleteID"].'"';
	$ResultCount2 = FetchDb($query2);
	
	$CCount = $ResultCount->LAST + $ResultCount2->LAST;

	if($_GET['DeleteID'] != 0 AND $CCount == 0)
	{ 	
		$querydelete = 'delete from category where ID="'.$_GET["DeleteID"].'"';
		QueryDb($querydelete);
		$message = '<b>Kategori başarıyla SİLİNDİ.</b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/delete.32.32.green.png" width="32" height="32" style="border: 0; vertical-align: middle;" alt="Kategori silme işlemi tamamlandı. "/> '.$message.'</div>';
	}
	else
	{
		$message = '<b>Kategori, içerisinde alt kategoriler veya ürünler içermektedir. SİLME işlemi BAŞARISIZ. </b>';
		$message = '<div style="display: flex; justify-content: center; align-items: center;"><img src="img/shopping.category.01.png" width="32" height="32" style="border: 0; vertical-align: middle;" alt="Kategori silme işlemi tamamlanamadı. "/> '.$message.'</div>';
	}	

}

if($message != '')
{
	$message = '<br />'.$message.'<br />';
}

if(isset($_GET['CategoryID']) || isset($_POST['CID']) != '') 
{
	if(isset($_POST['CID']) > 0)$query = 'select * from category where ID="'.$_POST['CID'].'" order by Name ASC, C ASC, ID ASC';
	else $query = 'select * from category where ID="'.$_GET['CategoryID'].'" order by Name ASC, C ASC, ID ASC';

	$ResultC = FetchDb($query);
	if($ResultC->ID > 0)
	{
		$upperc = $ResultC->C;
		$upperc2 = $ResultC->C;

		if(isset($_POST['upperc']) && $_POST['upperc'] >= 0)
		{
			$upperc2 = $_POST['upperc'];
			$upperc = $upperc2;
		}
		else if(isset($_GET['C']) && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	
		else
		{
			$upperc2 = $ResultC->C;
		}

		$name = $ResultC->Name;
		$picture = $ResultC->Picture;
		$description = $ResultC->Description;
		$cid = $ResultC->ID;
		$type = $ResultC->Type;
		$formname = 'Kategori Düzenle';
		$coloredit = 'style="background: #00FF00;"'; //'style="background: #00FF00;";' // '#00FF00';
	}
	else
	{
		$upperc = 0;
		if(isset($_POST['upperc']) && $_POST['upperc'] >= 0)
		{
			$upperc2 = $_POST['upperc'];
			$upperc = $upperc2;
		}
		else if(isset($_GET['C']) && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	
		else
		{
			$upperc2 = 0;
			$upperc = $upperc2;
		}
		
		/*
		if($_GET['Delete'] == 'OK' && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	

		if($_GET['Category'] == 'OK' && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}
		*/	

		$name = 'Kategori '.rand(100,999);
		$picture = '';
		$description = 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.';
		$cid = 0;
		$type = rand(0,1);
		$formname = 'Yeni Kategori Ekle';
		$coloredit = 'style="background: #0000FF;"'; //'#0000FF';
	}
}
else
{
		$upperc = 0;
		if(isset($_POST['upperc']) && $_POST['upperc'] >= 0)
		{
			$upperc2 = $_POST['upperc'];
			$upperc = $upperc2;
		}
		else if(isset($_GET['C']) && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	
		else
		{
			$upperc2 = 0;
			$upperc = $upperc2;
		}
		
		/*
		if($_GET['Delete'] == 'OK' && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	

		if($_GET['Category'] == 'OK' && $_GET['C'] >= 0)
		{
			$upperc2 = $_GET['C'];
			$upperc = $upperc2;
		}	
		*/

	$name = 'Kategori '.rand(100,999);
	$picture = '';
	$description = 'Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni. Kategori için uzun açıklama metni.';
	$cid = 0;
	$type = rand(0,1);
	$formname = 'Yeni Kategori Ekle';
	$coloredit = 'style="background: #306ea8;"'; //'#306ea8';
}

if($type == 0)
{
	$typebox = 
	'
		<select name="type">
		<option value="0" selected="selected">Resimli Görünüm</option>
		<option value="1">Listeli Görünüm</option>
		</select>
	';
}
else
{
	$typebox = 
	'
		<select name="type">
		<option value="0">Sıralı Görünüm</option>
		<option value="1" selected="selected">Listeli Görünüm</option>
		</select>
	';
}

$queryc1 = 'select * from category where ID != 0 order by C ASC, Name ASC';
$ResultCL1 = QueryDb($queryc1);

$queryc12 = 'select * from category where ID >= 0 order by C ASC, Name ASC';
$ResultCL12 = QueryDb($queryc12);

$queryc2 = 'select COUNT(*) as LAST from category where 1';
$ResultCL2 = FetchDb2($queryc2);

$categorylist = '<select name="upperc">';
$i = 0;

$CList[0] = 'ANA KATEGORİ';
$CList2[0]['Name']= 'ANA KATAGORİ';
$CList2[0]['ID']= '0';

while($ResultCL = $ResultCL12->fetch_object())
{
	if($ResultCL->ID == '0')
	{ 
		if($ResultCL->ID == $upperc2)$categorylist .= '<option value="'.$ResultCL->ID.'" selected="selected">ANA KATEGORİ</option>';
		else $categorylist .= '<option value="'.$ResultCL->ID.'">ANA KATEGORİ</option>';
	}
	else if(isset($_GET['CategoryID']) && $_GET['CategoryID'] == $ResultCL->ID)
	{
		;
	}	
	else
	{
		if($cid == $ResultCL->ID)
		{
			if($ResultCL->ID == $upperc2)$categorylist .= '<option value="'.$ResultCL->ID.'" selected="selected">'.$ResultCL->Name.'</option>';
			else $categorylist .= '<option value="'.$ResultCL->ID.'">'.$ResultCL->Name.'</option>';
		}
		else
		{
			if($ResultCL->ID == $upperc2)$categorylist .= '<option value="'.$ResultCL->ID.'" selected="selected">'.$ResultCL->Name.'</option>';
			else $categorylist .= '<option value="'.$ResultCL->ID.'">'.$ResultCL->Name.'</option>';
		}
		$CList[$ResultCL->ID] = $ResultCL->Name;
		$CList2[$ResultCL->ID]['Name']= $ResultCL->Name;
		$CList2[$ResultCL->ID]['CID']= $ResultCL->ID;
	}
	$i++;
}

$categorylist .= '</select>';

echo 
'
      <form name="form2" method="post" action="indexadmin.php?Category=OK&amp;C='.$upperc.'" class="f01" >
        <table cellpadding="0" cellspacing="0" >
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
            <td class="cattable2"><table width="100%">
                <tr> 
                  <td>Üst Kategori</td>
                  <td>'.$categorylist.'</td>
                </tr>
                <tr> 
                  <td>Kategori 
                    Adı</td>
                  <td><input name="name" type="text" id="name" value="'.$name.'" /></td>
                </tr>
                <tr> 
                  <td>Resim 
                    (100x100)</td>
                  <td><input name="picture" type="text" id="picture" value="'.$picture.'" /></td>
                </tr>
                <tr> 
                  <td>Liste Görünümü</td>
                  <td>'.$typebox.'</td>
                </tr>
                <tr> 
                  <td>Açıklama</td>
                  <td>
				  	<textarea name="description" id="description" rows="4" cols="50">'.$description.'</textarea>
				  </td>
                </tr>
                <tr align="center"> 
                  <td colspan="2"> <input name="SubmitGiris" type="submit" id="SubmitGiris" value="Onayla" />
                    <input type="hidden" name="CID" value="'.$cid.'" /> </td>
                </tr>
              </table></td>
          </tr>
          <tr> 
            <td>
			<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow11" >
                <tr> 
                  <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                  <td align="left" valign="top"><img src="img/blank.gif" width="1" height="25" alt="corner_blank" /></td>
                  <td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
                </tr>
            </table>
			 '.$message.'</td>
          </tr>
        </table>
      </form><br />
';

$query5 = 'select COUNT(*) as LAST from category where 1';
$ResultCategoryCount = FetchDb($query5);

		echo
		'
		<table cellpadding="0" cellspacing="0" class="f01">
        <tr> 
          <td><table width="720" border="0" cellpadding="0" cellspacing="0" class="innershadow15">
              <tr> 
                <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /><b>Kategori 
                  Listesi [ '.$ResultCategoryCount->LAST.' ]</b></td>
                <td align="left"></td>
                <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
              </tr>
            </table></td>
        </tr>
		';

		echo
		'
        <tr> 
          <td class="cattable5"><table width="100%">
              <tr align="center" style="background: #aaaaaa;" > 
                <td align="left"><b>Üst Kategori</b></td>
                <td align="left"><b>Kategori Adı</b></td>
                <td align="left"><b>Resim (100x100)</b></td>
                <td><b>Açıklama</b></td>
                <td><b>Sil</b></td>
                <td><b>Düzenle</b></td>
              </tr>';

$ResultCL1 = QueryDb($queryc1);

$i = 0;
while($ResultCL = $ResultCL1->fetch_object())
{
	if( ($ResultCL->C == $upperc2) && $upperc2 >= 0)
	{
		$query5 = 'select COUNT(*) as LAST from product where CID = "'.$ResultCL->ID.'"';
		$RCount = FetchDb($query5);
		$PCount = $RCount->LAST;
		
		if(($i%2) == 0) echo '<tr style="background: #eeeeee;" >';
		else echo '<tr valign="middle">';
		echo
		'
			<td>
		';
		if( ( (isset($_GET['DeleteID']) >= 0 ) || ( $_GET['EditID'] >= 0 ) ) )
		{
			if($upperc2 == $ResultCL->C)
			{	
				echo
				'
					<a href="indexadmin.php?Category=OK&amp;C='.$ResultCL->C.'" title="'.$CList2[$ResultCL->C]['Name'].' >> Düzenle" >
					<img src="img/shopping.category.01.png" style="border: 0; vertical-align: middle;" alt="'.$CList2[$ResultCL->C]['Name'].' >> Düzenle" />
					'.$CList2[$ResultCL->C]['Name'].'
					</a>
					
				';
			}
		}
		else
		{	
			;
		}

		echo
		'
			</td>
		';
		echo
		'
			<td><b><a href="indexadmin.php?Product=OK&amp;C='.$ResultCL->ID.'" title="ÜRÜN SAYISI >> '.$PCount.'"><img src="img/shopping.product.01.png" style="border: 0; vertical-align: middle;" alt="KATAGORİLERİ >> Düzenle" /><b>'.$ResultCL->Name.'</b></a> ['.$PCount.']</b></td>
			<td>'.$ResultCL->Picture.'</td>
		';
		if ($ResultCL->Description != '')echo '<td align="center"><img src="img/info.gif" title="'.$ResultCL->Description.'" alt="'.$ResultCL->Description.'" /></td>';
		else echo '<td><img src="img/info.disable.gif" alt="'.$ResultCL->Description.'"  /></td>';
		
		echo
		'
			<td align="center"><a href="indexadmin.php?Category=OK&amp;Delete=OK&amp;DeleteID='.$ResultCL->ID.'&amp;C='.$ResultCL->C.'" title="'.$ResultCL->Name.' >> Sil"><img src="img/delete.32.32.black.png" style="border: 0; vertical-align: middle;" alt="'.$ResultCL->Name.' >> Sil" /></a></td>
			<td align="center"><a href="indexadmin.php?Category=OK&amp;Edit=OK&amp;EditID='.$ResultCL->ID.'&amp;CategoryID='.$ResultCL->ID.'&amp;C='.$ResultCL->C.'" title="'.$ResultCL->Name.' >> Düzenle"><img src="img/edit.32.32.black.png" style="border: 0; vertical-align: middle;" alt="'.$ResultCL->Name.' >> Düzenle" /></a></td>
			 </tr>
		';
	}
	else if(isset($_GET['C']) && $_GET['C'] == -1 )
	{
		$query5 = 'select COUNT(*) as LAST from product where CID = "'.$ResultCL->ID.'"';
		$RCount = FetchDb($query5);
		$PCount = $RCount->LAST;
		
		if(($i%2) == 0) echo '<tr style="background: #eeeeee;" >';
		else echo '<tr valign="middle">';
		
		echo
		'
			<td>
		';

		if( ( isset($_GET['DeleteID']) >= 0 || $_GET['EditID'] >= 0 ) && $_GET['C'] == -1 )
		{
			echo
			'
				<a href="indexadmin.php?Category=OK&amp;C='.$ResultCL->C.'" title="'.$CList2[$ResultCL->C]['Name'].' >> Düzenle">
				<img src="img/shopping.category.01.png" style="border: 0; vertical-align: middle;" alt="'.$CList2[$ResultCL->C]['Name'].' >> Düzenle" />
				'.$CList2[$ResultCL->C]['Name'].'
				</a>
			';

		}
		else
		{
			;
		}
			
		echo
		'
			</td>
		';
		echo
		'
			<td><b><a href="indexadmin.php?Product=OK&amp;C='.$ResultCL->ID.'" title="ÜRÜN SAYISI >> '.$PCount.'"><img src="img/shopping.product.01.png" style="border: 0; vertical-align: middle;" alt="KATAGORİLERİ >> Düzenle" /><b>'.$ResultCL->Name.'</b></a> ['.$PCount.']</b></td>
			<td>'.$ResultCL->Picture.'</td>
		';
		if ($ResultCL->Description != '')echo '<td align="center"><img src="img/info.gif" alt="'.$ResultCL->Description.'" /></td>';
		else echo '<td><img src="img/info.disable.gif" alt="'.$ResultCL->Description.'"  /></td>';
		
		echo
		'
			<td align="center"><a href="indexadmin.php?Category=OK&amp;Delete=OK&amp;DeleteID='.$ResultCL->ID.'&amp;C='.$ResultCL->C.'" title="'.$ResultCL->Name.' >> Sil"><img src="img/delete.32.32.black.png" style="border: 0; vertical-align: middle;" alt="'.$ResultCL->Name.' >> Sil" /></a></td>
			<td align="center"><a href="indexadmin.php?Category=OK&amp;Edit=OK&amp;EditID='.$ResultCL->ID.'&amp;CategoryID='.$ResultCL->ID.'&amp;C='.$ResultCL->C.'" title="'.$ResultCL->Name.' >> Düzenle"><img src="img/edit.32.32.black.png" style="border: 0; vertical-align: middle;" alt="'.$ResultCL->Name.' >> Düzenle" /></a></td>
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
          <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow14">
              <tr> 
                <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                <td align="right" valign="top"><img src="img/blank.gif" width="1" height="24" alt="corner_blank" /></td>
                <td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
              </tr>
            </table></td>
        </tr>
      </table>
';
?>