<?php
$template = 'img/template/design1/';
$HOSTNAME = 'http://192.168.0.14/~ferditekin/';
//$template = 'img/template/design1/';
//$HOSTNAME = 'http://ftekin/~ferditekin/';
//$template = 'img/template/design1/';
//$HOSTNAME = 'http://172.28.168.84/~ferditekin/';
// $HOSTNAME = 'http://website.local/~ferditekin/';
// $HOSTNAME = ''.$_SERVER['SERVER_NAME'].'/~ferditekin/';

function getWebMenu($language = 'tr', $pagetmp = 0)
{
	global $WEB, $URLPE;

	$T1WEB = $WEB[$language];
	$T2WEB = $WEB[$language];

	if($WEB[$language][$pagetmp] == '')$pagetmp = 0;
	if($pagetmp == '') $pagetmp = 0;
	if($pagetmp < 0) $pagetmp = 0;

	$i=0;

	if($T2WEB != NULL)
	foreach($T2WEB as $key => $value)
	{
		if($value['Root'] == $pagetmp && $value['Root'] != $value['Node'])
		{
			if($value['Type'] == 'Page')
			{
				$MENU2[$value['Order']]['Name'] = $value['Name'];
				$MENU2[$value['Order']]['Node'] = $value['Node'];
				$MENU2[$value['Order']]['Link'] = '?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $value['Node']);
				$i++;
			}
			else if($value['Type'] == 'Link')
			{
				$MENU2[$value['Order']]['Name'] = $value['Name'];
				$MENU2[$value['Order']]['Node'] = $value['Node'];
				$MENU2[$value['Order']]['Link'] = $value['Text']['0'];
				$i++;
			}
		}
	}

	if($i > 0)
	{
		$MENU['0']['_count'] = 0;
		$i = 0;
		foreach($MENU2 as $key => $value)
		{
			$MENU[$i]['Name'] = $value['Name'];
			$MENU[$i]['Link'] = $value['Link'];
			$MENU[$i]['Node'] = $value['Node'];
			$i++;
		}
	}

	$MENU['0']['_count'] = $i;
	return $MENU;
}

function getWebMenuPath($language = 'tr', $pagetmp = 0)
{
	global $WEB, $URLPE;
    
	if ($pagetmp == '' || $pagetmp < 0)
	{
        $pagetmp = 0;
    }

    if (!isset($WEB[$language][$pagetmp]) || $WEB[$language][$pagetmp] == '')
	{
        $pagetmp = 0;
    }	

	$MENU1 = getWebMenu($language, $pagetmp);
	$MENU['0']['_count'] = 0;
	if($MENU1['0']['_count'] == 0)
	{
		$MENU2 = getWebMenu($language, $WEB[$language][$pagetmp]['Root']);

		$i = 0;
		$menuid = $WEB[$language][$pagetmp]['Root'];
		$MENU3['0']['_count'] = 0;
		while($menuid != $WEB[$language][$menuid]['Root'])
		{
			if($WEB[$language][$menuid]['Type'] == 'Page')
			{
				$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
				$MENU3[$i]['Link'] = '?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $WEB[$language][$menuid]['Node']);
			}
			else if($WEB[$language][$menuid]['Type'] == 'Link')
			{
				$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
				$MENU3[$i]['Link'] = $WEB[$language][$menuid]['Text']['0'];
			}
			$menuid = $WEB[$language][$menuid]['Root'];
			$i++;
		}


		if (isset($WEB[$language][$menuid])) 
		{
    		$currentMenu = $WEB[$language][$menuid];
    		$type = $currentMenu['Type'] ?? '';

    		if ($type == 'Page')
    		{
        		$MENU3[$i]['Name'] = $currentMenu['Name'] ?? '';
        		$MENU3[$i]['Link'] = '?'.encodeUrlAttribute('P', $URLPE['Application'] ?? '', $URLPE['Language'] ?? '', 'html', $currentMenu['Node'] ?? '');
        		$i++;
		   }
    		else if ($type == 'Link')
    		{
        		$MENU3[$i]['Name'] = $currentMenu['Name'] ?? '';
        		$MENU3[$i]['Link'] = $currentMenu['Text']['0'] ?? ''; 
        		$i++;
    		}
		}

		if (!isset($MENU3['0'])) 
		{
    		$MENU3['0'] = [];
		}
		$MENU3['0']['_count'] = $i;

		$j = 0;
		$i = ($MENU3['0']['_count'] -1);
		while($i >= 0)
		{
			$MENU[$j]['Name'] = $MENU3[$i]['Name'];
			$MENU[$j]['Link'] = $MENU3[$i]['Link'];
			$i--;
			$j++;
		}

		foreach($MENU2 as $key => $value)
		{
			$MENU[$j]['Name'] = $value['Name'];
			$MENU[$j]['Link'] = $value['Link'];
			$j++;
		}

		$MENU['0']['_count'] = $j;
	}
	else
	{
		$i = 0;
		$menuid = $WEB[$language][$pagetmp]['Node'] ?? 0;
		$MENU3 = [];
		$MENU3['0']['_count'] = 0;

		if (!isset($WEB[$language]['Root'] )) $WEB[$menuid]['Root'] = 0;
		
		while($menuid != $WEB[$language][$menuid]['Root'])
		{
			if($WEB[$language][$menuid]['Type'] == 'Page')
			{
				$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
				$MENU3[$i]['Link'] = '?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $WEB[$language][$menuid]['Node']);
			}
			else if($WEB[$language][$menuid]['Type'] == 'Link')
			{
				$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
				$MENU3[$i]['Link'] = $WEB[$language][$menuid]['Text']['0'];
			}
			$menuid = $WEB[$language][$menuid]['Root'];
			$i++;
		}

		if($WEB[$language][$menuid]['Type'] == 'Page')
		{
			$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
			$MENU3[$i]['Link'] = '?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $WEB[$language][$menuid]['Node']);
			$i++;
		}
		else if($WEB[$language][$menuid]['Type'] == 'Link')
		{
			$MENU3[$i]['Name'] = $WEB[$language][$menuid]['Name'];
			$MENU3[$i]['Link'] = $WEB[$language][$menuid]['Text']['0'];
			$i++;
		}
		$MENU3['0']['_count'] = $i;

		$j = 0;
		$i = ($MENU3['0']['_count'] -1);
		while($i >= 0)
		{
			$MENU[$j]['Name'] = $MENU3[$i]['Name'];
			$MENU[$j]['Link'] = $MENU3[$i]['Link'];
			$i = $i -1;
			$j++;
		}

		foreach($MENU1 as $key => $value)
		{
			$MENU[$j]['Name'] = $value['Name'];
			$MENU[$j]['Link'] = $value['Link'];
			$j++;
		}

		$MENU['0']['_count'] = $j;
	}
	return $MENU;
}

function getWebPage($language = 'tr', $pagetmp = 0)
{
	global $WEB, $HOSTNAME, $URLPE;
	
	if($pagetmp == '')$pagetmp = 0;
	if($pagetmp < 0)$pagetmp = 0;
	
	if (isset($WEB[$language][$pagetmp]) && is_array($WEB[$language][$pagetmp]))
	{
		;
	}
	else
	{
		$pagetmp = 0;
	} 


	$T1WEB = $WEB[$language][$pagetmp];
	$T2WEB = $T1WEB['Text'];
	
	if($pagetmp == 0)
	{
		$PAGE['Title'] = 'Polimore | '.$T1WEB['Title'];
		$PAGE['Key'] = 'Polimore, polimore, POLİMORE, POLIMORE, MTBF Calculator, TRANSPORT, NEWS, ';
	}
	else
	{
		$PAGE['Title'] = $T1WEB['Title'];
		$PAGE['Key'] = '';
	}
	$PAGE['Node'] = $T1WEB['Node'];
	$PAGE['Root'] = $T1WEB['Root'];
	$PAGE['Link'] = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $PAGE['Node']);

	$ARRKEY['0']='A';
	$ai = 0;

	if($PAGE['Title'] != '')
	{
		foreach($T2WEB as $key => $value)
		{
			if($key == 0)
			{
				$PAGE['Text'] = '<strong>'.$PAGE['Title'].'</strong> <br /> <br />'.$value.'<br /> <br />';
			}
			else
			{
				if($value != '')$PAGE['Text'] .= $value.' <br /> <br />';
			}
		}
	}

	$i = 0;
	$removedtag = preg_replace('/<script[>\s]+.*?<\/script>/si', '', $PAGE['Text']);
	$removedtag = strip_tags($removedtag);
	$removedtag = str_replace('&nbsp;', ' ', $removedtag);
	$removedtag = str_replace(')', '', $removedtag);
	$removedtag = str_replace('.', '', $removedtag);
	$removedtag = str_replace('(', '', $removedtag);
	$removedtag = str_replace(':', '', $removedtag);
	$removedtag = preg_replace('/[[:space:]]+/', ' ', trim($removedtag));

	$temparr = explode(' ', $removedtag);
	$a = 0;
	$b = count($temparr);
	while($i < 15)
	{
		$rand = rand($a,($b-1));
		$value = $temparr[$rand];
		if(isset($value))
		{
			$templen = strlen($value);
			if($templen > 3)
			{
				if(in_array($value, $ARRKEY));
				else
				{
					$ARRKEY[$ai] = $value;
					$ai++;
					$PAGE['Key'] .= $value.', ';
				}
			}
		}
		$i++;
	}

	$PAGE['Description'] = utf8_substr($removedtag, 0, 160);
	$PAGE['Key'] = strip_tags($PAGE['Key']);

	return $PAGE;
}

function getWebPageRelated($language = 'tr', $pagetmp = 0)
{
	global $WEB, $_LANG, $URLPE, $HOSTNAME;

	if($pagetmp == '')$pagetmp = 0;
	if($pagetmp < 0)$pagetmp = 0;
    if (isset($WEB[$language][$pagetmp]) && is_array($WEB[$language][$pagetmp]))
	{
		;
	}
	else $pagetmp = 0;
   
	$T1WEB = $WEB[$language][$pagetmp];
	$root = $T1WEB['Root'];
   
	$related = getWebMenu($language, $root);
	$RELATED = '';
	if($related['0']['_count'] > 0 && $root != 0)
	{
		$RELATED = '';
		$i = 0;

		$RELATED = '<br /><br /><br /><hr /><strong>'.$_LANG['RelatedPages'].':</strong><br />';
		while($i < $related['0']['_count'])
		{
			if($related[$i]['Node'] != $pagetmp)$RELATED .= '<a href="'.$HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $related[$i]['Node']).'" class="table_a_ttext1lb">'.$related[$i]['Name'].'</a><br />';
			$i++;
		}
	}

	return $RELATED;
}

function getWebTopLink($language = 'tr', $pagetmp = '')
{
	global $WEB, $URLPE, $HOSTNAME;
	$TEMPWEB = $WEB[$language];
	$LINKS = '';
	if($pagetmp['0'] < 0)
	{
		$LINKS = '';
	}
	else
	{
		foreach($pagetmp as $key => $value)
		{
			if(isset($TEMPWEB[$value]['Node']))
			{

				$LINKS .= '<a href="'.$HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $TEMPWEB[$value]['Node']).'" title="'.$TEMPWEB[$value]['Title'].'" class="table_b_ttext2lb">'.$TEMPWEB[$value]['Name'].'</a> | ';
			}
		}
	}
	return $LINKS;
}

function getWebUpLink($language = 'tr', $pagetmp = '')
{
    global $WEB;

    if (!isset($WEB[$language]) || !is_array($WEB[$language])) {
        return ['Title' => 'Home', 'Node' => '0'];
    }

    $TEMPWEB = $WEB[$language];
    $LINKS = [];

    if (isset($TEMPWEB[$pagetmp]) && is_array($TEMPWEB[$pagetmp]) && isset($TEMPWEB[$pagetmp]['Root'])) {
        $ROOT = $TEMPWEB[$pagetmp]['Root'];
    } else {
        $ROOT = '0';
    }

    if (isset($TEMPWEB[$ROOT]) && is_array($TEMPWEB[$ROOT])) {
        $LINKS['Title'] = $TEMPWEB[$ROOT]['Name'] ?? $TEMPWEB[$ROOT]['Title'] ?? 'Ana Sayfa';
        $LINKS['Node'] = $TEMPWEB[$ROOT]['Node'] ?? '0';
    } 
    elseif (isset($TEMPWEB['0']) && is_array($TEMPWEB['0'])) {
        $LINKS['Title'] = $TEMPWEB['0']['Title'] ?? $TEMPWEB['0']['Name'] ?? 'Ana Sayfa';
        $LINKS['Node'] = $TEMPWEB['0']['Node'] ?? '0';
    } 
    else {
        $LINKS['Title'] = 'Ana Sayfa';
        $LINKS['Node'] = '0';
    }

    return $LINKS;
}

function getCheckWebPage($language = 'tr', $pagetmp = 0)
{
	global $WEB;

	if (!empty($WEB[$language][$pagetmp]['Title']))
	{
        return $pagetmp;
    }
    
    return 0;
}

function getWebFlags($language = 'tr')
{
	global $_LANG, $_SERVER, $_GET, $HOSTNAME, $template, $URLPE;
	$files['0']['_count'] = 0;
	$i = 0;
	if ($handle = opendir('lang/')) {
	    while (false !== ($file = readdir($handle)))
	    {
	    	if ($file != '.' && $file != '..')
	        {
	        	$strlen = strlen($file);
	        	 if($strlen == 6)
	        	 {
		            $files[$i]['Name'] = $file;
		            $files[$i]['Language'] = substr($file,0,2);
		            $i++;
	        	 }

	        }
	    }
	    $files['0']['_count'] = $i;
	    closedir($handle);
	}

	$links = '';
	if(!isset($_GET['P']))
	{
		$i = 0;
		while($i < $files['0']['_count'])
		{
			if($language != $files[$i]['Language'])
			{
				$files[$i]['Link'] = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $files[$i]['Language'], 'html', 0);
				$links .= '<a href="'.htmlspecialchars($files[$i]['Link']).'" title="'.$_LANG['LanguageLong'].' : '.$files[$i]['Language'].'"><img src="'.$HOSTNAME.$template.$files[$i]['Language'].'.gif" alt="Language" /></a> ';
			}
			$i++;
		}
	}
	else
	{
		$i = 0;
		while($i < $files['0']['_count'])
		{
			if($language != $files[$i]['Language'])
			{
				$files[$i]['Link'] = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $files[$i]['Language'], 'html', $URLPE['PageId']);
				$links .= '<a href="'.htmlspecialchars($files[$i]['Link']).'" title="'.$_LANG['LanguageLong'].' : '.$files[$i]['Language'].'"><img src="'.$HOSTNAME.$template.$files[$i]['Language'].'.gif" alt="Language"/></a> ';
			}
			$i++;
		}
	}
	return $links;
}

function getSponsor()
{
	global $sponsor, $HOSTNAME;
	require_once('include/libsponsor.php');
	
	$sponsor = (isset($sponsor) && is_array($sponsor)) ? $sponsor : [];
	$arraycount = count($sponsor);
	
	$result = [
		'Name' => '',
		'Image' => '',
		'Description' => '',
		'Link' => ''
	];
	
	$i = 0;

	if ($arraycount > 0) 
	{
		while(empty($result['Link']))
		{
			$rand = rand(0, $arraycount - 1);
			
			if (isset($sponsor[$rand])) {
				$result['Name']        = $sponsor[$rand]['Name'] ?? '';
				$result['Image']       = $sponsor[$rand]['Image'] ?? '';
				$result['Description'] = $sponsor[$rand]['Description'] ?? '';
				$result['Link']        = $sponsor[$rand]['Link'] ?? '';
			}
			
			if($i > 100)
			{
				$result['Name'] = 'Polimore';
				$result['Link'] = $HOSTNAME ?? '';
				break;
			}
			$i++;
		}
	}
	else 
	{
		$result['Name'] = 'Polimore';
		$result['Link'] = $HOSTNAME ?? '';
	}
	
	$resulttext = '<a href="'.$result['Link'].'" title="'.$result['Name'].'" class="sponsor">';
	if($result['Name'])$resulttext .= '<b>'.$result['Name'].'</b><br />';

	if($result['Image'] || 1)
	{
		list($width, $height, $type, $attr) = getimagesize($result['Image']);
		$ratio = 1;

		if($width > 120)
		{
			$ratio = (120 / $width);
			$width =(int) ($width * $ratio);
			$height = (int) ($height * $ratio);
		}
		$resulttext .= '<img src="'.$HOSTNAME.$result['Image'].'" style="border: 0px;" alt="'.$result['Name'].'" width="'.$width.'" height="'.$height.'" /><br />';
	}

	if($result['Description'])$resulttext .= $result['Description'].'<br />';
	$resulttext .= '</a>';
	return $resulttext;
}

function utf8_substr($str,$from,$len)
{
  return preg_replace('#^(?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$from.'}'.
                       '((?:[\x00-\x7F]|[\xC0-\xFF][\x80-\xBF]+){0,'.$len.'}).*#s',
                       '$1',$str);
}
?>
