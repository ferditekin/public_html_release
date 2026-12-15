<?php
ConnectDb();
global $mysqli; 

if(isset($_GET['C']))
{
	if($_GET['C'] <= 0)$Category = 0;
	else
	{
		$Category = $_GET['C'];
	}
}
else $Category = 0;


if(isset($_POST['search']))
{
	$searchlen = strlen($_POST['search']);
	if($_POST["search"] == '')$Search = '';
	else if($searchlen >= 2)
	{
		$Search = $_POST['search'];
	}
	else $Search = '';
}
else $Search = '';

if($Search != '')
{
	$tempsearch = explode(' ', $Search);
	$iindex = 0;
	$wherenamex = '(';
	foreach($tempsearch as $key => $value)
	{
		if($iindex == 0)
		{
			$wherenamex .= 'N1 like "%'.$value.'%"';
			$iindex = 1;
		}
		else
		{
			$wherenamex .= ' and N1 like "%'.$value.'%"';
		}
	}
	$wherenamex .= ')';
	
	$query1 = 'select * from product where (ID like "%'.$Search.'%" OR '.$wherenamex.' OR N2 like "%'.$Search.'%" OR N3 like "%'.$Search.'%" OR N4 like "%'.$Search.'%" OR 
			N5 like "%'.$Search.'%" OR N6 like "%'.$Search.'%" OR N7 like "%'.$Search.'%" OR Description like "%'.$Search.'%" OR Cost like "%'.$Search.'%")';
	$ResultP1 = FetchDb2($query1);

	$query2 = 'select COUNT(*) as LAST from product where (ID like "%'.$Search.'%" OR '.$wherenamex.' OR N2 like "%'.$Search.'%" OR N3 like "%'.$Search.'%" OR N4 like "%'.$Search.'%" OR 
			N5 like "%'.$Search.'%" OR N6 like "%'.$Search.'%" OR N7 like "%'.$Search.'%" OR Description like "%'.$Search.'%" OR Cost like "%'.$Search.'%")';
	$ResultP2 = FetchDb2($query2);
}
else $Search = '';

$i = 0;
$itemp = 0;

echo
'
      <table width="100%" cellpadding="0" cellspacing="0">
        <tr> 
          <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow5">
              <tr> 
                <td align="left" valign="top"><img src="img/tl.gif" width="14" height="12" alt="corner_tl" /><b>ARAMA SONUÇLARI : </b> [';
				if(isset($ResultP2->LAST) && $ResultP2->LAST >= 0)echo $ResultP2->LAST;
				echo']</td>
                <td align="left" valign="top"></td>
                <td align="right" valign="top"><img src="img/tr.gif" width="14" height="12" alt="corner_tr" /></td>
              </tr>
            </table></td>
        </tr>
        <tr> 
          <td align="center" class="cattable2"> 
';
echo '<table border="0" cellpadding="5">';


if($Search == '')$count = $PROCOUNT;
else $count = $ResultP2->LAST;

if($Search != '')
{
	$ResultP1 = $mysqli->query($query1);
	while($ResultP = $ResultP1->fetch_object())
	{
		if(($itemp % $CATCOUNT) == 0)echo '<tr>';
		echo '<td valign="top">';
		
		if($Category == 0)
		{
			$j = $i;
		}
		else
		{
			$j = $i;
		}

		if($ResultP->P1 != '')$picture = 'img/upload/'.$ResultP->P1;
		else $picture = 'img/cpu.1.gif';

		if($ResultP->N1 != '')$Name = $ResultP->N1;
		else if($ResultP->N6 != '')$Name = $ResultP->N6;
		else if($ResultP->N2 != '')$Name = $ResultP->PN2;
		else if($ResultP->N3 != '')$Name = $ResultP->N3;
		else if($ResultP->N4 != '')$Name = $ResultP->N4;
		else if($ResultP->N5 != '')$Name = $ResultP->N5;
		else if($ResultP->N7 != '')$Name = $ResultP->N7;

		if($Name != '')
		{
			echo
			'
				<table border="0" cellpadding="0" cellspacing="0" class="cattable6" style="height: 100px; width: 100px; background-image: url('.$picture.'); padding: 0px 0px 0px 0px;" onclick="window.location.href=\'index.php?C='.$ResultP->CID.'&amp;P='.$ResultP->ID.'\'">
					<tr> 
					<td></td>
					</tr>
				</table>
				
			';
			echo '<div style="text-align:center;" >';
			echo '<a href="index.php?C='.$ResultP->CID.'&amp;P='.$ResultP->ID.'" class="blink2">'.$Name.'</a>';
			echo '<br/> Fiyat: '.$ResultP->Cost.' '.$ResultP->CostType.'';

			if($ResultP->Stok >= 0)
			{
				echo
				'
					
					<form style="margin: 0px;" method="post" action="index.php?C='.$ResultP->CID.'" name="formz'.$ResultP->ID.'" >
					<fieldset style="border: 0px #FFFFFF solid; ">
					<input type="hidden" name="PID" value="'.$ResultP->ID.'" />
					<input type="text" name="QUANT" size="1" value="1" />
					<input type="image" src="img/shopping.32.32.green.png" value="Sepete Ekle" name="sepet" size="32,32" />
					</fieldset>
					</form>
					
				';
			}

			if(isset($_SESSION['Username']))
			{
				echo
				'
					<a href="indexadmin.php?Product=OK&amp;ProductID='.$ResultP->ID.'&amp;C='.$ResultP->CID.'" title="'.$ResultP->N1.' >> Düzenle"><br /><img src="img/edit.32.32.black.png" style="border: 0;" alt="'.$ResultP->N1.' >> Düzenle" /></a>
				';
			}
				
			echo
			'
			</div>
			';
		}
		else '&nbsp;';
		
		echo "</td>";
		if(($itemp % ($CATCOUNT)) == ($CATCOUNT-1))echo '</tr>';
		$i++;
		$itemp++;
	}

	if(($itemp % ($CATCOUNT)) != 0)echo '</tr>';

	if($count == 0)echo '<tr><td><b>"'.$Search.'"</b> kriterine ait hiç sonuç bulunamadı.</td></tr>';

	
}
else echo '<tr><td>UYARI!: Arama kriteriniz en az <b>2</b> karakterden oluşmalıdır."</td></tr>';
echo '</table>';
echo
'
          </td>
        </tr>
        <tr> 
          <td>
		    <table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow5">
              <tr> 
                <td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl" /></td>
                <td align="right" valign="bottom"><img src="img/blank.gif" width="4" height="38" alt="corner_blank" /></td>
                <td align="right" valign="bottom"><img src="img/br.gif" width="14" height="12" alt="corner_br" /></td>
              </tr>
            </table></td>
        </tr>
      </table>
';
?>