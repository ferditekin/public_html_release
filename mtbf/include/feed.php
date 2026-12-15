<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	header('Content-type: application/rss+xml');
	global $HOSTNAME, $URLPE;
?>
<?php
	print "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
	print "<rss version=\"2.0\">\n";
	print "\t<channel>\n";
	print "\t\t<title>".$_LANG["Rss"]." | ".$page["Title"]."</title>\n";
	$tempname = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $page["Node"]);
	$tempname = str_replace("&", "&amp;", $tempname);
    print "\t\t<link>".$tempname."</link>\n";
    print "\t\t<description>".$title." site syndication.</description>\n";
	if($_LANG["Language"] == "")$_LANG["Language"] = "en";
    if($_LANG["Language"] == "en" || $_LANG["Language"] == "us")print "\t\t<language>en-us</language>\n";
	else print "\t\t<language>".$URLPE["Language"]."</language>\n";
    print "\t\t<pubDate>".date("D, d M Y H:m:s \G\M\T")."</pubDate>\n";
    print "\t\t<lastBuildDate>".date("D, d M Y H:m:s \G\M\T")."</lastBuildDate>\n";
    print "\t\t<generator>Polimore Feeds Generator</generator>\n";
    print "\t\t<managingEditor>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</managingEditor>\n";
    print "\t\t<webMaster>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</webMaster>\n";
    print "\t\t<image>\n";
    print "\t\t\t<url>".$HOSTNAME.$template."print.logo.gif</url>\n";
    print "\t\t\t<title>".$_LANG["Rss"]." | ".$page["Title"]."</title>\n";
    $tempname = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $page["Node"]);
    $tempname = str_replace("&", "&amp;", $tempname);
    print "\t\t\t<link>".$tempname."</link>\n";
    print "\t\t\t<description>Polimore ".$page["Title"]." site syndication.</description>\n";
    print "\t\t</image>\n\n";

	if(1)
	{
		//$treeuparray = NodeToUpper($L, $URLPE["PageId"]);
		
		$treeuparray = getWebMenuPath($L, $URLPE["PageId"]);
		//print_r($treeuparray2);die();

		$tempnode = $URLPE["PageId"] + 0;
		
		if($tempnode == 0)
		{
			$query = "SELECT * FROM Mtbf_Constants where SHARE!=0 order by DateUpdate DESC limit 0,40";
			$title = $_LANG["Product"];
			$Result1 = FetchDb2($query);
			$i = 0;
			
			while($i < $Result1[0]["_count"])
			{
				if($Result1[$i]["Name"] != "")$title = $Result1[$i]["Name"]." ".$Result1[$i]["Model"];
				else $title = $Result1[$i]["Model"];
				$description = utf8_substr($Result1[$i]["INFO"], 0, 200)."...";
				$description = str_replace("\\", "", $description);
				$description = $Result1[$i]["Model"]." | ".$Result1[$i]["MTBF"]." ".$_LANG["Hours"]." | ".$_LANG["ProductCost"]." ".$Result1[$i]["ProductCost"]." | ".$_LANG["PFTA"]." ".$Result1[$i]["PFTA"]." | ".$description;
				$description = str_replace("&", "&amp;", $description);
				print "\t\t<item>\n";
				print "\t\t\t<title>".$_LANG["SharedMtbf"]." | ".$title."</title>\n";
				$tempname = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["MSSID"]);
				$tempname = str_replace("&", "&amp;", $tempname);
				print "\t\t\t<link>".$tempname."&amp;SHAREDMTBF=OK&amp;ID=".$Result1[$i]["ID"]."</link>\n";
				print "\t\t\t<description>".$description."</description>\n";
				print "\t\t\t<pubDate>".date("D, d M Y H:m:s \G\M\T")."</pubDate>\n";
				print "\t\t\t<author>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</author>\n";
				$tempname = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["MSSID"]);
				$tempname = str_replace("&", "&amp;", $tempname);
				print "\t\t\t<guid>".$tempname."&amp;SHAREDMTBF=OK&amp;ID=".$Result1[$i]["ID"]."</guid>\n";
				print "\t\t</item>\n\n";
				$i++;
			}
		}
		else
		{
			$title = $_LANG["Product"]." : ".$WEB[$language][$URLPE["PageId"]]["Title"];
			
			$k = 40;
			
			for($j = 0; $j < $treeuparray[0]["_count"]; $j++)
			{
				$query = "select * from Mtbf_Constants where (SHARE!=0 AND (MSID='".$treeuparray[$j]["Node"]."' OR MSSID='".$treeuparray[$j]["Node"]."')) order by DateUpdate DESC limit 0,".$k;
				
				$Result1 = FetchDb2($query);
				$i = 0;
				$k = $k - $Result1[0]["_count"] + 10;
				while($i < $Result1[0]["_count"])
				{
					if($Result1[$i]["Name"] != "")$title = $Result1[$i]["Name"]." ".$Result1[$i]["Model"];
					else $title = $Result1[$i]["Model"];
					$description = utf8_substr($Result1[$i]["INFO"], 0, 200)."...";
					$description = str_replace("\\", "", $description);
					$description = $Result1[$i]["Model"]." | ".$Result1[$i]["MTBF"]." ".$_LANG["Hours"]." | ".$_LANG["ProductCost"]." ".$Result1[$i]["ProductCost"]." | ".$_LANG["PFTA"]." ".$Result1[$i]["PFTA"]." | ".$description;
					$description = str_replace("&", "&amp;", $description);
					print "\t\t<item>\n";
					print "\t\t\t<title>".$_LANG["SharedMtbf"]." | ".$title."</title>\n";
					$tempname = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["MSSID"]);
					$tempname = str_replace("&", "&amp;", $tempname);
					print "\t\t\t<link>".$tempname."&amp;SHAREDMTBF=OK&amp;ID=".$Result1[$i]["ID"]."</link>\n";
					print "\t\t\t<description>".$description."</description>\n";
					print "\t\t\t<pubDate>".date("D, d M Y H:m:s \G\M\T")."</pubDate>\n";
					print "\t\t\t<author>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</author>\n";
					$tempname = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $Result1[$i]["MSSID"]);
					$tempname = str_replace("&", "&amp;", $tempname);
					print "\t\t\t<guid>".$tempname."&amp;SHAREDMTBF=OK&amp;ID=".$Result1[$i]["ID"]."</guid>\n";
					print "\t\t</item>\n\n";
					$i++;
				}
			}
		}
	}



	$feedpage = NULL;
	$feedpage = getWebPage($URLPE["Language"], $page["Root"]);
	
	$title = $feedpage["Title"];
	$description = utf8_substr($feedpage["Description"], 0, 200)."...";
	$description = str_replace("\\", "", $description);
	$link = str_replace("&", "&amp;", $feedpage["Link"]);
	$description = str_replace("&", "&amp;", $description);
	print "\t\t<item>\n";
	print "\t\t\t<title>".$title."</title>\n";
	print "\t\t\t<link>".$link."</link>\n";
	print "\t\t\t<description>".$description."</description>\n";
	print "\t\t\t<pubDate>".date("D, d M Y H:m:s \G\M\T")."</pubDate>\n";
	print "\t\t\t<author>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</author>\n";
	print "\t\t\t<guid>".$link."</guid>\n";
	print "\t\t</item>\n\n";

	$i = 0;
	$menu2 = getWebMenu($URLPE["Language"], $page["Root"]);
	
	foreach($menu2 as $key => $value)
	{
		$feedpage = NULL;
		$feedpage = getWebPage($URLPE["Language"], $value["Node"]);
		
		$title = $feedpage["Title"];
		$description = substr($feedpage["Description"], 0, 200)."...";
		$description = str_replace("\\", "", $description);
		$link = str_replace("&", "&amp;", $feedpage["Link"]);
		$description = str_replace("&", "&amp;", $description);
		print "\t\t<item>\n";
		print "\t\t\t<title>".$title."</title>\n";
		print "\t\t\t<link>".$link."</link>\n";
		print "\t\t\t<description>".$description."</description>\n";
		print "\t\t\t<pubDate>".date("D, d M Y H:m:s \G\M\T")."</pubDate>\n";
		print "\t\t\t<author>info@mtbf.polimore.com (Info MTBF Calculator Polimore)</author>\n";
		print "\t\t\t<guid>".$link."</guid>\n";
		print "\t\t</item>\n\n";
	}	
	
	print "\t</channel>\n";
	print "</rss>";
?>
