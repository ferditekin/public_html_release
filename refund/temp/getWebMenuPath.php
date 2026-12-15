<?php
function getWebMenuPath($language = "tr", $page = 0)
{
	global $WEB, $URLPE;

	if($WEB[$language][$page] == "")$page = 0;
	if($page == "") $page = 0;
	if($page < 0) $page = 0;
	
	$MENU1 = getWebMenu($language, $page);
	$MENU[0]["_count"] = 0;
	if($MENU1[0]["_count"] == 0)
	{
		$MENU2 = getWebMenu($language, $WEB[$language][$page]["Root"]);
		
		$i = 0;
		$menuid = $WEB[$language][$page]["Root"];
		$MENU3[0]["_count"] = 0;

		
		while($menuid != $WEB[$language][$menuid]["Root"])
		{
			if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			
			//$menuid = $WEB[$language][$menuid]["Root"];
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
	
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			$i++;
		}
		$MENU3[0]["_count"] = $i;
		
		$j = 0;
		$i = ($MENU3[0]["_count"] -1);
		while($i >= 0)
		{
			$MENU[$j]["Name"] = $MENU3[$i]["Name"];
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i--;
			$j++;
		}
		
		foreach($MENU2 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	else
	{
		$i = 0;

		if((isset($WEB[$language][$page]["Node"])) != '')$menuid = $WEB[$language][$page]["Node"];
		else if(isset($WEB[$language][$menuid]["Root"]))$menuid = $WEB[$language][$menuid]["Root"];
		else $menuid = 0;

		if($menuid == '')$menuid = 0;

		$MENU3[0]["_count"] = 0;
		while($menuid != $WEB[$language][$menuid]["Root"])
		{
			if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
			{
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			}
			else if($WEB[$language][$menuid]["Type"] == "Link")
			{ 
				$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
				$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
				$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			}
			$menuid = $WEB[$language][$menuid]["Root"];
			$i++;
		}
		
		if($WEB[$language][$menuid]["Type"] == "Page" || $WEB[$language][$menuid]["Type"] == "Form")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = "index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $WEB[$language][$menuid]["Node"]);
			$i++;
		}
		else if($WEB[$language][$menuid]["Type"] == "Link")
		{
			$MENU3[$i]["Name"] = $WEB[$language][$menuid]["Name"];
			$MENU3[$i]["Icon"] = $WEB[$language][$menuid]["Icon"];
			$MENU3[$i]["Link"] = $WEB[$language][$menuid]["Text"][0];
			$i++;
		}
		$MENU3[0]["_count"] = $i;
		
		$j = 0;
		$i = ($MENU3[0]["_count"] -1); 
		while($i >= 0)
		{
			$MENU[$j]["Name"] = $MENU3[$i]["Name"];
			$MENU[$j]["Icon"] = $MENU3[$i]["Icon"];
			$MENU[$j]["Link"] = $MENU3[$i]["Link"];
			$i = $i -1;
			$j++;
		}
		
		foreach($MENU1 as $key => $value)
		{
			$MENU[$j]["Name"] = $value["Name"];
			$MENU[$j]["Icon"] = $value["Icon"];
			$MENU[$j]["Link"] = $value["Link"];
			$j++;
		}
		
		$MENU[0]["_count"] = $j;
	}
	return $MENU;
}
?>