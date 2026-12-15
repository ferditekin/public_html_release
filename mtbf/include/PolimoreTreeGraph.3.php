<?php


			
class CaptchaSecurityImages {
	//var $font = 'monofont.ttf';
	
	var $font = './include/ITCKRIST.TTF';
	var $PFTA;
	var $FT;

	function generateCode($characters) {
		global $_GET;
		$TREENUMBER = -$_GET["TREENUMBER"];
		$TREENAME = GetTreeName($TREENUMBER);
		$TREE = Tree($TREENUMBER);
		
		$this->FT = $TREE;
		$LOGICTREE = $TREE;
		$FTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
		$this->PFTA = $FTA;
		
		
		/* list all possible characters, similar looking characters and vowels have been removed */
		$possible = '23456789bcdfghjkmnpqrstvwxyz';
		$code = '';
		$i = 0;
		while ($i < $characters) {
			$code .= substr($possible, mt_rand(0, strlen($possible)-1), 1);
			$i++;
		}
		return $code;
	}

	function CaptchaSecurityImages($width='120',$height='40',$characters='6', $language='en') {
		$code = $this->generateCode($characters);
		/* font size will be 75% of the image height */
		$font_size = $height * 0.15;
		$image = @imagecreate($width, $height) or die('Cannot initialize new GD image stream');
		/* set the colours */
		//if($characters != '4')$background_color = imagecolorallocate($image, 228, 228, 228);
		//else $background_color = imagecolorallocate($image, 255, 255, 255);
		$background_color = imagecolorallocate($image, 255, 255, 255);
		$text_color = imagecolorallocate($image, 20, 40, 100);
		if($characters != '4')$noise_color = imagecolorallocate($image, rand(0,256), rand(0,256), rand(0,256));
		else $noise_color = imagecolorallocate($image, rand(254,255), rand(254,255), rand(254,255));
		/* generate random dots in background */
		for( $i=0; $i<($width*$height)/3; $i++ ) {
			imagefilledellipse($image, mt_rand(0,$width), mt_rand(0,$height), 1, 1, $noise_color);
		}
		/* generate random lines in background */
		//for( $i=0; $i<($width*$height)/150; $i++ ) {
		//	imageline($image, mt_rand(0,$width), mt_rand(0,$height), mt_rand(0,$width), mt_rand(0,$height), $noise_color);
		//}
		/* create textbox and add text */
		//$white = imagecolorallocate($image, 200, 55, 255);
		//imagefilledrectangle($image, 14, 14, 150, 125, $white);
		
		//$textbox = imagettfbbox($font_size, 0, $this->font, $code) or die('Error in imagettfbbox function');
		//$x = ($width - $textbox[4])/2;
		//$y = ($height - $textbox[5])/2;
		//imagettftext($image, $font_size, 0, $x, $y, $text_color, $this->font , $code) or die('Error in imagettftext function');
		//for($z = 0; $z < $characters; $z++)
		//{
		//	$text_color = imagecolorallocate($image, (rand(0,255)), (rand(0,255)), ($z+1));
		//	imagettftext($image, $font_size, 0, $x+(($z)*20), $y-(rand(1,7)), $text_color, $this->font , $code[$z]) or die('Error in imagettftext function');
		//}
		/* output captcha image to browser */
		$TEMP = $this->PFTA;
		$max = 0;
		$maxrow = 0;
		$last = -1;
		$old = -2;
		$istart = 0;
		$next = 0;
		foreach($TEMP as $key => $value)
		{
			if($istart == 0)
			{
				$next = $value["High"];
				$istart = 1;
				$maxrow = $max = 0;
			}
			
			{
				if($next != $value["High"])
				{
					if($maxrow < $max)
					{
						$maxrow = $max;
					}
					$max = 1;
				}
				else
				{
					$max++;
				}
			}
		}
		
		
		$treewmax = $maxrow;
		//print $treewmax."\n";
		//print "<br/>".$maxrow;
		$TEMP = $this->PFTA;
		$max = 0;
		$maxrow = 0;
		$last = -1;
		$old = -2;
		$istart = 0;
		$next = 0;
		foreach($TEMP as $key => $value)
		{
			if($istart == 0)
			{
				$next = $value["High"];
				$istart = 1;
				$maxrow = $max = 0;
			}
			
			{
				if($next != $value["High"])
				{
					if($maxrow < $max)
					{
						$maxrow = $max;						
						//print " ".$maxrow;
					}
					$max = 1;
					$next = $value["High"];
					//print "\n";
				}
				else
				{
					$max++;
				}
			}
			//if($value["High"] == 0)print str_pad($value["Node"],6*$treewmax," ", STR_PAD_BOTH);
			//else print str_pad($value["Node"],6," ", STR_PAD_BOTH);
		}
		
		//print "<br/>";
		$TEMP = $this->PFTA;
		usort($TEMP, "TreeLowSort");
		
		$iindex = 0;
		$x1 = 0;
		$y1 = 0;
		$x2 = 0;
		$y2 = 0;
		$next = -1;
		foreach($TEMP as $key => $value)
		{
			if($iindex == 0)
			{
				$this->PFTA[$value["Node"]]["X1"] = 0;
				$iindex++;
			}
			
			if($next != $value["High"])
			{
				$y1 += 20;
				$next = $value["High"];
			}
			
			if($iindex == 1)
			{
				$x1 = $this->PFTA[$value["Node"]]["X1"];
				$iindex++;
			}
			else
			{
				$x1 = $this->PFTA[$value["Root"]]["X1"];
				$iindex++;
				$this->PFTA[$value["Root"]]["X1"] += $value["Weight"];
			}
			
			$white = imagecolorallocate($image, 200, rand(0,255), rand(0,255));
			imagefilledrectangle($image, $x1*10, $y1, (10*($x1+$value["Weight"])-2), $y1+15, $white);
			
			$this->PFTA[$value["Node"]]["X1"] = $x1;
			$x1 += $value["Weight"];
		}
		
		//print_r($TEMP);
		//die();
		//print_r($this->PFTA); die();
		
		header('Content-Type: image/jpeg');
		imagejpeg($image);
		imagedestroy($image);
		//$_SESSION['security_code'] = $code;
		//$_SESSION["LANGUAGE"] = $language;
	}

}

$width = isset($_GET['width']) ? $_GET['width'] : '500';
$height = isset($_GET['height']) ? $_GET['height'] : '500';
$characters = isset($_GET['characters']) && $_GET['characters'] > 1 ? $_GET['characters'] : '6';
$language = isset($_GET['language']) ? $_GET['language'] : 'en';

$captcha = new CaptchaSecurityImages($width,$height,$characters, $language);

?>