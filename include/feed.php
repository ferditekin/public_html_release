<?php 
	$feedpage = NULL;
	$feedpage = getWebPage($L, $pagetmp['Root']);
	$title = $feedpage["Title"]; 



	echo '<rss version="2.0">';
	echo '<channel>';
	echo '<title>'.$_LANG['Rss'].' | '.$pagetmp['Title'].'</title>';
	$tempname = $HOSTNAME.'index.php?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'rss', $pagetmp['Node']);
	$tempname = str_replace('&F=', '&amp;F=test', $tempname);
	echo '<link>'.$tempname.'</link>';
    echo '<description>'.$title.' site syndication.</description>';
	if($_LANG['Language'] == '')$_LANG['Language'] = 'en';
    if($_LANG['Language'] == 'en' || $_LANG['Language'] == 'us')echo '<language>en-us</language>';
	else echo '<language>'.$_LANG['Language'].'</language>';
    echo '<pubDate>'.date('D, d M Y H:m:s \G\M').'</pubDate>';
    echo '<lastBuildDate>'.date('D, d M Y H:m:s \G\M').'</lastBuildDate>';
    echo '<generator>Polimore Feeds Generator</generator>';
    echo '<managingEditor>ferditekin@gmail.com (Info Polimore)</managingEditor>';
    echo '<webMaster>ferditekin@gmail.com (Info Polimore)</webMaster>';
    echo '<image>';
    echo '<url>'.$HOSTNAME.$template.'print.logo.gif</url>';
    echo '<title>'.$_LANG['Rss'].' | '.$pagetmp['Title'].'</title>';
    $tempname = $HOSTNAME.'index.php?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'rss', $pagetmp['Node']);
    $tempname = str_replace('&F=', '&amp;F=test', $tempname);
    echo '<link>'.$tempname.'</link>';
    echo '<description>Polimore '.$pagetmp['Title'].' site syndication.</description>';
    echo '</image>
	';

	$feedpage = NULL;
	$feedpage = getWebPage($L, $pagetmp['Root']);
	
	$title = $feedpage["Title"];
	$description = utf8_substr($feedpage['Description'], 0, 200).'...';
	$description = str_replace('\\', '', $description);
	$link = str_replace('&F=', '&amp;F=test', $feedpage['Link']);
	echo '<item>';
	echo '<link>'.$link.'</link>';
	echo '<description>'.$description.'</description>';
	echo '<pubDate>'.date('D, d M Y H:m:s \G\M').'</pubDate>';
	echo '<author>ferditekin@gmail.com (Info Polimore)</author>';
	echo '<guid>'.$link.'</guid>';
	echo '</item>
	';

	$i = 0;
	$menu2 = getWebMenu($L, $pagetmp['Root']);
	
	foreach($menu2 as $key => $value)
	{
		$feedpage = NULL;
		$feedpage = getWebPage($L, $value['Node']);
		
		$title = $feedpage['Title'];
		$description = utf8_substr($feedpage['Description'], 0, 200).'...';
		$description = str_replace('\\', '', $description);
		$link = str_replace('&F=', '&amp;F=test', $feedpage['Link']);
		echo '<item>';
		echo '<title>'.$title.'</title>';
		echo '<link>'.$link.'</link>';
		echo '<description>'.$description.'</description>';
		echo '<pubDate>'.date('D, d M Y H:m:s \G\M').'</pubDate>';
		echo '<author>ferditekin@gmail.com (Info Polimore)</author>';
		echo '<guid>'.$link.'</guid>';
		echo '</item>
		';
	}
	echo '</channel>';
	echo '</rss>';
?>