<?php
	session_start();
	$L = "";


	$pageURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	$_SESSION["BASECONTROL"] = $pageURL;
	
	require_once("include/liburl.php");

	if(isset($_GET["P"]))
	{
		$URLPE = decodeUrlAttribute("P", $_GET["P"]);
	}
	else $URLPE = decodeUrlAttribute("P", "");
	
	if($URLPE["FileType"] == "print")
	{
		if(isset($_SESSION["CACHE_POST"]))
		{
			$TEMPPOST = $_SESSION["CACHE_POST"];
			$_POST = $TEMPPOST;
		}
		if(isset($_SESSION["CACHE_POST"]) || isset($_SESSION["CACHE_GET"]))
		{
			$TEMPGET = $_SESSION["CACHE_GET"];
			$_GET = $TEMPGET;
		}
	}
	
	if(isset($_POST))
	{
		$clean = NULL;
		$clean = $_POST;
		foreach($clean as $key => $value)
		{
			if(!is_array($_POST[$key]))
			{
				$_POST[$key] = index_strip_html_tags($value);	
			}
			else
			{
				$clean1 = NULL;
				$clean1 = $_POST[$key];
				foreach($clean1 as $key1 => $value1)
				{
					if(!is_array($_POST[$key][$key1]))
					{
						$_POST[$key][$key1] = index_strip_html_tags($value1);	
					}
					else
					{
						$clean2 = NULL;
						$clean2 = $_POST[$key][$key1];
						foreach($clean2 as $key2 => $value2)
						{
							if(!is_array($_POST[$key][$key1][$key2]))
							{
								$_POST[$key][$key1][$key2] = index_strip_html_tags($value2);	
							}
							else
							{
								;
							}
						}
						$clean2 = NULL;
					}
				}
				$clean1 = NULL;
			}
		}
		$clean = NULL;
	}
	
	if(isset($_GET))
	{
		$clean = NULL;
		$clean = $_GET;
		foreach($clean as $key => $value)
		{
			if(!is_array($_GET[$key]))
			{
				$_GET[$key] = index_strip_html_tags($value);	
			}
			else
			{
				$clean1 = NULL;
				$clean1 = $_GET[$key];
				foreach($clean1 as $key1 => $value1)
				{
					if(!is_array($_GET[$key][$key1]))
					{
						$_GET[$key][$key1] = index_strip_html_tags($value1);	
					}
					else
					{
						$clean2 = NULL;
						$clean2 = $_GET[$key][$key1];
						foreach($clean2 as $key2 => $value2)
						{
							if(!is_array($_GET[$key][$key1][$key2]))
							{
								$_GET[$key][$key1][$key2] = index_strip_html_tags($value2);	
							}
							else
							{
								;
							}
						}
						$clean2 = NULL;
					}
				}
				$clean1 = NULL;
			}
		}
		$clean = NULL;
	}
	
	if(isset($URLPE["Language"]))
	{
		if($URLPE["Language"] == "tr"){ $L = "tr"; $DOCTYPELang = "tr"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "en"){ $L = "en"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "us"){ $L = "us"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "fr"){ $L = "fr"; $DOCTYPELang = "fr"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "es"){ $L = "es"; $DOCTYPELang = "es"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "it"){ $L = "it"; $DOCTYPELang = "it"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "de"){ $L = "de"; $DOCTYPELang = "de"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "jp"){ $L = "jp"; $DOCTYPELang = "jp"; $DOCTYPEDir = "ltr"; }
		else if($URLPE["Language"] == "il"){ $L = "il"; $DOCTYPELang = "il"; $DOCTYPEDir = "rtl"; }
		else { $L = "en"; $DOCTYPELang = "en-US"; $DOCTYPEDir = "ltr"; }
	}
	else
	{
		$L = "en";
		$DOCTYPELang = "en-US";
		$DOCTYPEDir = "ltr";
	}

	require_once("lang/en.php");
	require_once("lang/".$L.".php");
	require_once("lang/common.php");
	require_once("include/libpage.php");
	require_once("include/pages.".$L.".php");
	require_once("include/libsecurity.php");

	$tlink[0] = 0;
	$tlink[1] = 15;
	
	if(isset($URLPE["PageId"]))
	{
		$PG = getCheckWebPage($L, $URLPE["PageId"]);
	}
	else $PG = 0;
	
	$menu = getWebMenuPath($L, $URLPE["PageId"]);
	$page = getWebPage($L, $URLPE["PageId"]);
	$relate = getWebPageRelated($L, $URLPE["PageId"]);
	$toplink = getWebTopLink($L, $tlink);

	if($URLPE["FileType"] == "print")
	{
		ob_start(); 
		require_once("include/print.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "rss")
	{
		ob_start();
		require_once("include/feed.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "excel" AND $_GET["POLIMORETREEGRAPH"] == "OK")
	{
		ob_start();
		require_once($template."PolimoreTreeGraph.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "excel" AND $_GET["POLIMOREFAULTTREEGRAPH"] == "OK")
	{
		ob_start();
		require_once($template."PolimoreFaultTreeGraph.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "excel" AND $_GET["EXCELTREE"] == "ALL")
	{
		ob_start();
		require_once("include/excel.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
	else if($URLPE["FileType"] == "ghtml" AND $_GET["P"])
	{
		ob_start();
		require_once("include/html.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		$artan = 0;
		function next_year($matches)
		{
			global $artan;
			$artan++;
			return '<div id="root'.$artan.'" style="position: relative; left:0; top:0;">';
		}
		
		function next_year2($matches)
		{
			global $artan;
			$artan++;
		  	return '<div id="handle'.$artan.'">';
		}
		
		$outputhtml = preg_replace_callback(
            "|(<fieldset>)|",
            "next_year",
            $outputhtml);
            
        $artan = 0;
        
		$outputhtml = preg_replace(
            "|(<\/fieldset>)|",
            "</div>",
            $outputhtml);
            
        $artan = 0;
            
		$outputhtml = preg_replace_callback(
            "|(<legend>)|",
            "next_year2",
            $outputhtml);
        
		$outputhtml = preg_replace(
            "|(<\/legend>)|",
            "</div>",
            $outputhtml);
        
           $etsc = "";
           $etsc2 = "";
        for($i=1; $i<=$artan; $i++)
        {
        	$viewhandle = "handle"; //"gVh".rand(10000,99999);
        	$viewroot = "root"; //"gVr".rand(10000,99999);
        	$etsc .=
        	'
 			var pj_'.$viewhandle.$i.' = document.getElementById("'.$viewhandle.$i.'");
			var pj_'.$viewroot.$i.'   = document.getElementById("'.$viewroot.$i.'");
			Drag.init(pj_'.$viewhandle.$i.', pj_'.$viewroot.$i.');
        	';
        	
        	$etsc2 .= 
        	'
			#'.$viewroot.$i.' {
			position:absolute;
			background-color:rgba(221,221,221,0.2);
			border:1px solid rgb(191,191,191);
			filter:alpha(opacity=70);
			-moz-opacity:0.7;
			-khtml-opacity: 0.7;
			opacity: 0.7;
			}
			#'.$viewroot.$i.':hover
			{
				border: 1px solid rgb(91,91,91);
				background: rgb(251,251,251);
			}
			#'.$viewhandle.$i.' {
			color:white;
			background-color: rgb(21,21,21);
			font-weight: bold;
			}';
        }
        
        $drsc = 
        '
	<script type="text/javascript">
	function bookmarksite(title,url){
	if (window.sidebar) 
		window.sidebar.addPanel(title, url, "");
	else if(window.opera && window.print){ 
		var elem = document.createElement(\'a\');
		elem.setAttribute(\'href\',url);
		elem.setAttribute(\'title\',title);
		elem.setAttribute(\'rel\',\'sidebar\');
		elem.click();
	} 
	else if(document.all)
		window.external.AddFavorite(url, title);
	}
	

var Drag = {

	obj : null,

	init : function(o, oRoot, minX, maxX, minY, maxY, bSwapHorzRef, bSwapVertRef, fXMapper, fYMapper)
	{
		o.onmousedown	= Drag.start;

		o.hmode			= bSwapHorzRef ? false : true ;
		o.vmode			= bSwapVertRef ? false : true ;

		o.'.$viewroot.' = oRoot && oRoot != null ? oRoot : o ;

		if (o.hmode  && isNaN(parseInt(o.'.$viewroot.'.style.left  ))) o.'.$viewroot.'.style.left   = "0px";
		if (o.vmode  && isNaN(parseInt(o.'.$viewroot.'.style.top   ))) o.'.$viewroot.'.style.top    = "0px";
		if (!o.hmode && isNaN(parseInt(o.'.$viewroot.'.style.right ))) o.'.$viewroot.'.style.right  = "0px";
		if (!o.vmode && isNaN(parseInt(o.'.$viewroot.'.style.bottom))) o.'.$viewroot.'.style.bottom = "0px";

		o.minX	= typeof minX != \'undefined\' ? minX : null;
		o.minY	= typeof minY != \'undefined\' ? minY : null;
		o.maxX	= typeof maxX != \'undefined\' ? maxX : null;
		o.maxY	= typeof maxY != \'undefined\' ? maxY : null;

		o.xMapper = fXMapper ? fXMapper : null;
		o.yMapper = fYMapper ? fYMapper : null;

		o.'.$viewroot.'.onDragStart	= new Function();
		o.'.$viewroot.'.onDragEnd	= new Function();
		o.'.$viewroot.'.onDrag		= new Function();
	},

	start : function(e)
	{
		var o = Drag.obj = this;
		e = Drag.fixE(e);
		var y = parseInt(o.vmode ? o.'.$viewroot.'.style.top  : o.'.$viewroot.'.style.bottom);
		var x = parseInt(o.hmode ? o.'.$viewroot.'.style.left : o.'.$viewroot.'.style.right );
		o.root.onDragStart(x, y);

		o.lastMouseX	= e.clientX;
		o.lastMouseY	= e.clientY;

		if (o.hmode) {
			if (o.minX != null)	o.minMouseX	= e.clientX - x + o.minX;
			if (o.maxX != null)	o.maxMouseX	= o.minMouseX + o.maxX - o.minX;
		} else {
			if (o.minX != null) o.maxMouseX = -o.minX + e.clientX + x;
			if (o.maxX != null) o.minMouseX = -o.maxX + e.clientX + x;
		}

		if (o.vmode) {
			if (o.minY != null)	o.minMouseY	= e.clientY - y + o.minY;
			if (o.maxY != null)	o.maxMouseY	= o.minMouseY + o.maxY - o.minY;
		} else {
			if (o.minY != null) o.maxMouseY = -o.minY + e.clientY + y;
			if (o.maxY != null) o.minMouseY = -o.maxY + e.clientY + y;
		}

		document.onmousemove	= Drag.drag;
		document.onmouseup		= Drag.end;

		return false;
	},

	drag : function(e)
	{
		e = Drag.fixE(e);
		var o = Drag.obj;

		var ey	= e.clientY;
		var ex	= e.clientX;
		var y = parseInt(o.vmode ? o.'.$viewroot.'.style.top  : o.'.$viewroot.'.style.bottom);
		var x = parseInt(o.hmode ? o.'.$viewroot.'.style.left : o.'.$viewroot.'.style.right );
		var nx, ny;

		if (o.minX != null) ex = o.hmode ? Math.max(ex, o.minMouseX) : Math.min(ex, o.maxMouseX);
		if (o.maxX != null) ex = o.hmode ? Math.min(ex, o.maxMouseX) : Math.max(ex, o.minMouseX);
		if (o.minY != null) ey = o.vmode ? Math.max(ey, o.minMouseY) : Math.min(ey, o.maxMouseY);
		if (o.maxY != null) ey = o.vmode ? Math.min(ey, o.maxMouseY) : Math.max(ey, o.minMouseY);

		nx = x + ((ex - o.lastMouseX) * (o.hmode ? 1 : -1));
		ny = y + ((ey - o.lastMouseY) * (o.vmode ? 1 : -1));

		if (o.xMapper)		nx = o.xMapper(y)
		else if (o.yMapper)	ny = o.yMapper(x)

		Drag.obj.'.$viewroot.'.style[o.hmode ? "left" : "right"] = nx + "px";
		Drag.obj.'.$viewroot.'.style[o.vmode ? "top" : "bottom"] = ny + "px";
		Drag.obj.lastMouseX	= ex;
		Drag.obj.lastMouseY	= ey;

		Drag.obj.'.$viewroot.'.onDrag(nx, ny);
		return false;
	},

	end : function()
	{
		document.onmousemove = null;
		document.onmouseup   = null;
		Drag.obj.'.$viewroot.'.onDragEnd(	parseInt(Drag.obj.'.$viewroot.'.style[Drag.obj.hmode ? "left" : "right"]), 
									parseInt(Drag.obj.'.$viewroot.'.style[Drag.obj.vmode ? "top" : "bottom"]));
		Drag.obj = null;
	},

	fixE : function(e)
	{
		if (typeof e == \'undefined\') e = window.event;
		if (typeof e.layerX == \'undefined\') e.layerX = e.offsetX;
		if (typeof e.layerY == \'undefined\') e.layerY = e.offsetY;
		return e;
	}
};
	</script>
        ';
        
        $etsc = '<script language="javascript">'.$etsc.'</script>';
        
		$outputhtml = preg_replace(
            "|(<!-- ENDDRAGDROP -->)|",
            $etsc,
            $outputhtml);
            
		$outputhtml = preg_replace(
            "|(<!-- DRAGSCRIPT -->)|",
            $drsc.'<style type="text/css">'.$etsc2.'</style>',
            $outputhtml);
            
            print $outputhtml;
	}
	else
	{
		ob_start();
		require_once("include/html.php");
		$outputhtml = ob_get_contents();
		ob_end_clean();
		print $outputhtml;
	}
?>
