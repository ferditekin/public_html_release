<?php
include_once ('/home/ferditekin/public_html/include/primeVectorClass/primeVectorClass.php');

function rand_color( )
{
	return '#' . str_pad( dechex( mt_rand( 0, 0xFFFFFF ) ), 6, '0', STR_PAD_LEFT );
}

if(isset($_POST['axvalue']) && isset($_POST['nrange']) && isset($_POST['brange']) && isset($_POST['Xrange']) && (isset($_GET['from']) && $_GET['from'] == "POST"))
{
	$form_ax = isset($_POST['axvalue']) && $_POST['axvalue'] !== '' ? (float)$_POST['axvalue'] : 1;
	$form_end = isset($_POST['nrange']) && $_POST['nrange'] > 0 && $_POST['nrange'] < 999999 ? (float)$_POST['nrange'] : 32;
	$form_begin = isset($_POST['brange']) && $_POST['brange'] < $form_end ? (float)$_POST['brange'] : 0;
	$form_visual = isset($_POST['visual']) && $_POST['visual'] == 'checked' ? 'checked' : 'unchecked';
	$form_XXA = isset($_POST['Xrange']) && $_POST['Xrange'] > 3 ? (float)$_POST['Xrange'] : 32;
	$form_YYA = (float)0.0;
	$form_ZZA = (float)0.0;
	$form_Xrange = (float)$form_XXA;

	$form_visual = 'checked';
	$form_visualchecked = 'checked="checked"';

	if( isset( $_POST['axvalue'] ) && !isset( $_POST['visual'] ) )
	{
		$form_visual = 'unchecked';
		$form_visualchecked = '';
		$form_XXA = 3;
		$form_Xrange = $form_XXA;
	}
	else if( !isset( $_POST['axvalue'] ) && !isset( $_POST['visual'] ) )
	{
		$form_visual = 'checked';
		$form_visualchecked = 'checked="checked"';
	}

	if($URLPE['FileType'] == 'xhtml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $page['Node']);
	else if($URLPE['FileType'] == 'html')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $page['Node']);
	else if($URLPE['FileType'] == 'xml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xml', $page['Node']);
	else if($URLPE['FileType'] == 'pdf')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $page['Node']);
	else if($URLPE['FileType'] == 'print')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $page['Node']);
	else $NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);

	$action_to_get = $HOSTNAME.'?'.$NODENAME.'&amp;axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;urlXXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=POST';
}
else if (!isset( $_POST['axvalue'] ) && ( isset($_GET['from']) && $_GET['from'] == 'GET'))
{
	$form_ax = isset($_GET['axvalue']) && $_GET['axvalue'] !== '' ? (float)$_GET['axvalue'] : 1;
	$form_end = isset($_GET['nrange']) && $_GET['nrange'] > 0 && $_GET['nrange'] < 999999 ? (float)$_GET['nrange'] : 32;
	$form_begin = isset($_GET['brange']) && $_GET['brange'] < $form_end ? (float)$_GET['brange'] : 0;
	$form_visual = isset($_GET['visual']) && $_GET['visual'] == 'checked' ? 'checked' : 'unchecked';
	$form_XXA = isset($_GET['Xrange']) && $_GET['Xrange'] > 3 ? (float)$_GET['Xrange'] : 32;
	$form_YYA = (float)0.0;
	$form_ZZA = (float)0.0;
	$form_Xrange = (float)$form_XXA;

	if ( $form_visual == 'unchecked' )
	{
		$form_visualchecked = '';
		$form_XXA = 3;
		$form_Xrange = $form_XXA;
	}
	else if( $form_visual == 'checked' )
	{
		$form_visualchecked = 'checked="checked"';
	}
	else if( !isset($_GET['visual']))
	{
		$form_visualchecked = '';
		$form_XXA = 3;
		$form_Xrange = $form_XXA;
	}

	if($URLPE['FileType'] == 'xhtml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $page['Node']);
	else if($URLPE['FileType'] == 'html')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $page['Node']);
	else if($URLPE['FileType'] == 'xml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xml', $page['Node']);
	else if($URLPE['FileType'] == 'pdf')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $page['Node']);
	else if($URLPE['FileType'] == 'print')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $page['Node']);
	else $NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);

	$action_to_get = $HOSTNAME.'?'.$NODENAME.'&amp;axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;urlXXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=POST';
}
else
{
	$form_ax = isset($_GET['axvalue']) && $_GET['axvalue'] !== '' ? (float)$_GET['axvalue'] : 1;
	$form_end = isset($_GET['nrange']) && $_GET['nrange'] > 0 && $_GET['nrange'] < 999999 ? (float)$_GET['nrange'] : 32;
	$form_begin = isset($_GET['brange']) && $_GET['brange'] < $form_end ? (float)$_GET['brange'] : 0;
	$form_visual = isset($_GET['visual']) && $_GET['visual'] == 'checked' ? 'checked' : 'unchecked';
	$form_XXA = isset($_GET['Xrange']) && $_GET['Xrange'] > 3 ? (float)$_GET['Xrange'] : 32;
	$form_YYA = (float)0.0;
	$form_ZZA = (float)0.0;
	$form_Xrange = (float)$form_XXA;

	$form_visual = 'checked';
	$form_visualchecked = 'checked="checked"';

	if( isset( $_GET['axvalue'] ) && !isset( $_GET['visual'] ) )
	{
		$form_visual = 'unchecked';
		$form_visualchecked = '';
		$form_XXA = 3;
		$form_Xrange = $form_XXA;
	}
	else if( !isset( $_GET['axvalue'] ) && !isset( $_GET['visual'] ) )
	{
		$form_visual = 'checked';
		$form_visualchecked = 'checked="checked"';
	}

	if($URLPE['FileType'] == 'xhtml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $page['Node']);
	else if($URLPE['FileType'] == 'html')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $page['Node']);
	else if($URLPE['FileType'] == 'xml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xml', $page['Node']);
	else if($URLPE['FileType'] == 'pdf')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $page['Node']);
	else if($URLPE['FileType'] == 'print')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $page['Node']);
	else $NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);

	$action_to_get = $HOSTNAME.'?'.$NODENAME.'&amp;axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;urlXXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=POST';
}	

echo '<div><b>'.$_LANG[0]['primenumberfinding'].'</b>';
echo '<form name="htmlform" method="post" id="prime_number" action="'.$action_to_get.'">';
echo '<div><hr /><br /><a title="'.$_LANG[0]['axvalue'].'"><b>ax</b></a> : <input value="'.$form_ax.'" type="text" name="axvalue" maxlength="20" size="5" /> ';
echo '<a title="'.$_LANG[0]['b0value'].'"><b>..0</b></a> : <input value="'.$form_begin.'" type="text" name="brange" maxlength="15" size="5" /> ';
echo '<a title="'.$_LANG[0]['bnvalue'].'"><b>..n</b></a> : <input value="'.$form_end.'" type="text" name="nrange" maxlength="15" size="5" /> ';
echo ' <input style="font-family: \'DejaVu Sans\', \'Arial\', \'Geneva\', \'Helvetica\', \'Verdana\', sans-serif;" type="submit" value="'.$_LANG[0]['calculateprimes'].'" /> ';
echo '<a title="'.$_LANG[0]['Xrange'].'"> <b>X</b></a> : <input value="'.$form_Xrange.'" type="text" name="Xrange" maxlength="15" size="3" /> ';
echo '<input type="checkbox" id="visual" name="visual" '.$form_visualchecked.' value="'.$form_visual.'" /> <label>'.$_LANG[0]['visual'].'</label><br /><br />';
echo '</div></form>';
echo '<hr /><p style="font-size:12px; font-family:\'Courier New\'; color:black"><b>'.$_LANG[0]['primes'].' = ( ax:'.$form_ax.' )+( ( ( 0..n:'.$form_begin.'..'.$form_end.' )+1 )*2 )+( ( ( ( 0..n:'.$form_begin.'..'.$form_end.' )*2 )-1 )*2 ) = Ax, Ay or Az</b></p><hr />';
echo '</div>';

$primeclass = new PrimeVector( $form_ax, $form_begin, $form_end, $form_XXA, 0, 0 );

if($form_visualchecked != 'checked="checked"')
{
	$primeclass->startPrimeVector( );
	$rawprime = $primeclass->getPrimeVectorRaw( );
	
	echo '<div>';

	if (isset($rawprime['XPRIME']) && is_array($rawprime['XPRIME'])) {
		foreach ($rawprime['XPRIME'] as $key => $value)
		{
			$label = htmlspecialchars($rawprime['XAREA'][$key] ?? '');
			if($value == 1)
			{
				echo '<a title="'.$label.' '.$_LANG[0]['p_mex'].'" style="color : '.rand_color().';"><b>'.$label.'</b> </a>
				';
			}
			else
			{
				echo '<a title="'.$label.' '.$_LANG[0]['p_fex_mox_fox'].'" style="color: lightgrey;">'.$label.' </a>
				';
			}
		}
	}
	echo "<br />";

	while( $primeclass->setNextPrimeVector( ) )
	{
		$rawprime = $primeclass->getPrimeVectorRaw( );
		if (isset($rawprime['XPRIME']) && is_array($rawprime['XPRIME'])) {
			foreach ($rawprime['XPRIME'] as $key => $value)
			{
				$label = htmlspecialchars($rawprime['XAREA'][$key] ?? '');
				if($value == 1)
				{
					echo '<a title="'.$label.' '.$_LANG[0]['p_mex'].'" style="color: '.rand_color().'"><b>'.$label.'</b> </a>
					';
				} else
				{
					echo '<a title="'.$label.' '.$_LANG[0]['p_fex_mox_fox'].'" style="color: lightgrey;">'.$label.' </a>
					';
				}
			}
		}
		echo "<br />";
	}
	echo '</div>';
}
else
{
	$primeclass->startPrimeVector( );
	$rawprime = $primeclass->getPrimeVectorRaw( );
	
	echo '<div>';

	if (isset($rawprime['XPRIME']) && is_array($rawprime['XPRIME'])) {
		foreach ($rawprime['XPRIME'] as $key => $value)
		{
			$label = htmlspecialchars($rawprime['XAREA'][$key] ?? '');
			if($value == 1) {
				echo '<a title="'.$label.' '.$_LANG[0]['p_mex'].'" style="color: '.rand_color().'"><b>O </b></a>
				';
			} else {
				echo '<a title="'.$label.' '.$_LANG[0]['p_fex_mox_fox'].'" style="color: lightgrey"><b>O </b></a>
				';
			}
		}
	}
	echo "<br />";

	while( $primeclass->setNextPrimeVector( ) )
	{
		$rawprime = $primeclass->getPrimeVectorRaw( );
		if (isset($rawprime['XPRIME']) && is_array($rawprime['XPRIME'])) {
			foreach ($rawprime['XPRIME'] as $key => $value)
			{
				$label = htmlspecialchars($rawprime['XAREA'][$key] ?? '');
				if($value == 1) {
					echo '<a title="'.$label.' '.$_LANG[0]['p_mex'].'" style="color: '.rand_color().'"><b>O </b></a>
					';
				} else {
					echo '<a title="'.$label.' '.$_LANG[0]['p_fex_mox_fox'].'" style="color: lightgrey"><b>O </b></a>
					';
				}
			}
		}
		echo "<br />";
	}
	echo '</div>';
}
echo '<div><hr /><br /><br /> '.$_LANG[0]['primecount'].' : <b>'.$primeclass->getRatio().'</b> , <b>'.$primeclass->getPercentage().'</b> '.$_LANG[0]['percentage'].', '.$_LANG[0]['executed'].': <b>'.$primeclass->getTime().'</b> '.$_LANG[0]['seconds'].'<br /></div>';
echo "<div><br /><br /><img src='".$HOSTNAME."include/primeVectorClass/primeVectorImageClass.php?xresolution=10&amp;yresolution=10&amp;border=10&amp;random=1&amp;urlax=".$form_ax."&amp;urlb0x=".$form_begin."&amp;urlbnx=".$form_end."&amp;urlXXA=".$form_XXA."&amp;urlYYA=".$form_YYA."&amp;urlZZA=".$form_ZZA."' title='".$_LANG[0]['primevicc']."' /></div>";
echo "<div><br /><br /><img src='".$HOSTNAME."include/primeVectorClass/primeVectorImageClass.php?xresolution=10&amp;yresolution=10&amp;border=10&amp;random=0&amp;urlax=".$form_ax."&amp;urlb0x=".$form_begin."&amp;urlbnx=".$form_end."&amp;urlXXA=".$form_XXA."&amp;urlYYA=".$form_YYA."&amp;urlZZA=".$form_ZZA."' title='".$_LANG[0]['primevicbw']."' />";
echo "<br /><br /></div>";
?>