<?php
function decodeUrlAttribute($name = 'P', $value = 0)
{
	$url['Application']	= '';
	$url['Language']	= '';
	$url['FileType']	= '';
	$url['PageId']		= '';

	$lang[1]	='us';
	$lang[49]	='de';
	$lang[44]	= 'en';
	$lang[90]	= 'tr';
	$lang[31]	= 'nl';
	$lang[33]	= 'fr';
	$lang[34]	= 'es';
	$lang[972]	= 'il';
	$lang[39]	= 'it';
	$lang[81]	= 'jp';
	$lang[7]	= 'ru';
	$lang[86]	= 'cn';
	$lang[359]	= 'bg';
	$lang[30]	= 'gr';
	$lang[82]	= 'kr';
	$lang[351]	= 'pt';
	$lang[966]	= 'ur';

	$filetype[1] = 'html';
	$filetype[2] = 'pdf';
	$filetype[3] = 'print';
	$filetype[4] = 'text';
	$filetype[5] = 'excel';
	$filetype[6] = 'rss';
	$filetype[7] = 'xhtml';

	$app[1] = 'website';
	$app[2] = 'mtbf';
	$app[3] = 'transport';
	$app[4] = 'news';
	$app[5] = 'refund';

	if($name == 'P')
	{
		$valueStr = (string)$value;
		$temp = (int)substr($valueStr, 0, 1);
		$url['Application'] = $app[$temp] ?? 'website';
		$temp = (int)substr($valueStr, 1, 4);
		$url['Language'] = $lang[$temp] ?? 'tr';
		$temp = (int)substr($valueStr, 5, 1);
		$url['FileType'] = $filetype[$temp] ?? 'html';
		$temp = substr($valueStr, 6, 30);
		$url['PageId'] = (int)$temp;
	}
	return $url;
}

function encodeUrlAttribute($name = 'P', $urlapp = '', $urllang = '', $urlfile = '', $urlpage = '')
{
	global $WEB;
	
	$lang['us'] = '0001';
	$lang['de'] = '0049';
	$lang['en'] = '0044';
	$lang['tr'] = '0090';
	$lang['nl'] = '0031';
	$lang['fr'] = '0033';
	$lang['es'] = '0034';
	$lang['il'] = '0972';
	$lang['it'] = '0039';
	$lang['jp'] = '0081';
	$lang['ru'] = '0007';
	$lang['cn'] = '0086';
	$lang['bg'] = '0359';
	$lang['gr'] = '0030';
	$lang['kr'] = '0082';
	$lang['pt'] = '0351';
	$lang['ur'] = '0966';

	$file['html']	= '1';
	$file['pdf']	= '2';
	$file['print']	= '3';
	$file['text']	= '4';
	$file['excel']	= '5';
	$file['rss']	= '6';
	$file['xhtml']	= '7';

	$app['website']		= '1';
	$app['mtbf']		= '2';
	$app['transport']	= '3';
	$app['news']		= '4';
	$app['refund']		= '5';
	
	$url['Application'] = (isset($app[$urlapp]) && $app[$urlapp] !== '') ? $app[$urlapp] : '1';
	$url['Language']    = (isset($lang[$urllang]) && $lang[$urllang] !== '') ? $lang[$urllang] : '0090';
	$url['FileType']    = (isset($file[$urlfile]) && $file[$urlfile] !== '') ? $file[$urlfile] : '1';
	
	if (isset($urlpage) && $urlpage !== '')
	{
		$url['PageId'] = (string)$urlpage;
	}
	else
	{
		$url['PageId'] = '0';
	}	

	$rawTitle = $WEB[$urllang][$url['PageId']]['Title'] ?? '';
	$File = mb_convert_case($rawTitle, MB_CASE_LOWER, 'UTF-8');
	$File = str_replace('polimore | ', 'polimore.', $File);
	$File = strtr($File, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
    $File = str_replace(' ', '.', $File);
	$File = preg_replace('/[^a-z0-9\._\-]/', '', $File);
	
	
	if($File != '') {
		$File = '&amp;F='.str_replace(' ', '.', $File).'.xhtml';
	}

	if($name == '')
	{
		$result = $url['Application'].$url['Language'].$url['FileType'].$url['PageId'];
		if(strlen($result) % 2 != 0)$result = "0".$result;
	}
	else {
		$result = $name.'='.$url['Application'].$url['Language'].$url['FileType'].$url['PageId'];
	}

	return $result.$File;
}	

function index_strip_html_tags($text)
{
    $text = preg_replace(
        array(
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
            '@</?((address)|(blockquote)|(center)|(del))@iu',
            '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
            '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
            '@</?((table)|(th)|(td)|(caption))@iu',
            '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
            '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
            '@</?((frameset)|(frame)|(iframe))@iu',
        ),
        array(
            ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ', ' ',
            '\n\$0', '\n\$0', '\n\$0', '\n\$0', '\n\$0', '\n\$0',
            '\n\$0', '\n\$0',
        ),
        $text );
    return strip_tags( $text );
}
?>
