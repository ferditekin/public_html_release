<?php

ConnectDb();

if(isset($_GET['C']))
{
	if($_GET['C'] <= 0 || $_GET['C'] == '')$Category = 0;
	else
	{
		$Category = $_GET['C'];
	}
}
else $Category = 0;

$LINK = 1;
$query1 = 'select * from category where (C = '.$Category.' AND ID > 0)';
$Result = FetchDb2($query1);

$query2 = 'select * from category where (ID = '.$Category.')';
$Result2 = FetchDb($query2);

$query4 = 'select COUNT(*) as LAST from category where (C = '.$Category.' AND ID > 0)';
$Result4 = FetchDb2($query4);

$query6 = 'select COUNT(*) as LAST from category where ID > 0';
$Result6 = FetchDb2($query6);

if($Result4->LAST == 0)
{
	$query3 = 'select * from category where (ID = '.$Category.' AND ID > 0)';
	$Result5 = FetchDb2($query3);
	$LINK = 0;
}

$i = 0;
$itemp = 0;
$i=0;
$itemp=0;
$result6 = $mysqli->query($query1);
$CATCOUNT = $result6->num_rows;
$CATCOUNT2 = 6;

echo
'
      <table width="100%" cellpadding="0" cellspacing="0" >
        <tr>
          <td>
		  	<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow3">
              <tr> 
                <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /> <b>'.$title.'</b></td>
                <td align="left" valign="top" ></td>
                <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
              </tr>
            </table></td>
        </tr>
        <tr>
          <td align="center" valign="middle" class="cattable5">
';

echo '<table width="100" border="0" cellpadding="5">';

if($Category != 0)
{
	echo 
	'
	  <tr align="center" valign="top"> 
		<td colspan="'.$CATCOUNT2.'"><a href="index.php?C='.$Result2->C.'" title="Üst Kategori : '.$Result2->C.'"><img src="img/up.category.64.64.01.png" alt="Üst Kategori" width="32" height="32" style="border: 0;"/></a></td>
	  </tr>
	';
}

if ($result = $mysqli->query($query1))
{
    while($obj = $result->fetch_object())
	{
		if(($itemp % $CATCOUNT2) == 0)echo '<tr align="center" valign="top" >';
		echo '<td>';
	
		if($obj->Picture != '')$picture = 'img/upload/'.$obj->Picture;
		else $picture = 'img/circuit.1.gif';
	
		if($obj->Name != '')
		{
			if($LINK != 0) $tlink = 'onclick="window.location.href=\'index.php?C='.$obj->ID.'\'"';
			else $tlink = '';
			
			echo
			'	
				<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" '.$tlink.' >
					<tr> 
					<td></td>	
					</tr>
				</table>
				';
				
				if($LINK != 0) echo '<div><a href="index.php?C='.$obj->ID.'" >'.$obj->Name.'</a></div>';
				else echo '<div><a href="index.php?C='.$obj->ID.'" >'.$obj->Name.'</a></div>';
				
				if(isset($_SESSION['Username']))
				{
					echo
					'
						<div>
						<br />
						<a href="indexadmin.php?Category=OK&amp;CategoryID='.$obj->ID.'&amp;C='.$obj->C.'" >
						<img src="img/shopping.basket.01.png" alt="'.$obj->Name.' >> Düzenle" style="border: 0; vertical-align: middle;" />
						</a>
						</div>
					';
				}
				
				echo
				'
				';
		}
		else '&nbsp;';

		echo '</td>';
		$itemp2 = ($itemp % ($CATCOUNT2));	
		if($itemp2 == ($CATCOUNT2-1))echo '</tr>';
		$i++;
		$itemp++;
	}

		// Eğer döngü tam satır kapanmadan bittiyse açık kalan tr'yi kapatıyoruz
		if(($itemp % 6) != 0)
		{
			echo '</tr>';
		}
		//echo "</table>";
	//if((($itemp) % 6) != 0)echo '</tr>';

	//echo '</tr>';

	if( $Result4->LAST == 0 && $Result2->ID >= 0 )
	{
		if($Result2->Picture != '')$picture = 'img/upload/'.$Result2->Picture;
		else $picture = 'img/circuit.1.gif';

		echo
		'<tr><td align="center">
			<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;">
				<tr> 
				<td></td>	
				</tr>
			</table>
		';
			
		if($LINK != 0) echo '<div>'.$Result2->Name.'</div>';
		else echo '<div>'.$Result2->Name.'</div>';

		if(isset($_SESSION['Username']))
		{
			echo
			'
				<div>
				<br />
				<a href="indexadmin.php?Category=OK&amp;CategoryID='.$Result2->ID.'&amp;C='.$Result2->C.'" >
				<img src="img/shopping.basket.01.png" alt="'.$Result2->Name.' >> Düzenle" style="border: 0; vertical-align: middle;" />
				</a>
				</div>
			';
		}
		echo
		'
		</td></tr>
		';
	}
}
echo '</table>';
echo
'
		  </td>
        </tr>
        <tr>
          <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow4">
              <tr> 
                <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                <td align="right" valign="top"><img src="img/blank.gif" width="1" height="38" alt="corner_blank" /></td>
                <td align="right" valign="bottom"><div>';
				if ($Result4->LAST >= 0) echo '<b>Toplam Kategori Sayısı : </b> [ '.$Result4->LAST.' / '.$Result6->LAST.' ]';
				echo '</div><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
              </tr>
            </table>
		  </td>
		</tr>
      </table>
';
?>