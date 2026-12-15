<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	if(isset($_GET["EDIT"]))
	{
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["EDIT"]);
		$xordEdit = $xorCrypt->decrypt($MID);
		if(is_numeric($xordEdit));
		else $xordEdit = 0;
				
		if($xordEdit > 0)
		{	
			$CEDIT = $xordEdit;
			$str = "select LOG from Mtbf_Components where LOGID='".$_SESSION["USRID"]."' AND ID='".$CEDIT."'";
			$rst = FetchDb($str);
			if($rst["LOG"] != "")
			{
				$WR = unserialize($rst["LOG"]);
				foreach($WR as $key => $value)
				{
					$$key = $value;
				}
			}
		}
		else $CEDIT = 0;
	}
	else $CEDIT = 0;
?>