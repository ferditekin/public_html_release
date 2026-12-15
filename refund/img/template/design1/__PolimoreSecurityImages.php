<?php
session_start();

class CaptchaSecurityImages {
	//var $font = 'monofont.ttf';
	var $font = './ITCKRIST.TTF';

	function generateCode($characters) {
		/* list all possible characters, similar looking characters and vowels have been removed */
		$possible = '23456789bcdfgkmnprstvwxyz';
		$code = '';
		$i = 0;
		while ($i < $characters) {
			$code .= substr($possible, mt_rand(0, strlen($possible)-1), 1);
			$i++;
		}
		return $code;
	}

	function CaptchaSecurityImages($width='120',$height='40',$characters='6', $language='en')
	{
		global $_SESSION;
		$timeblock = substr("".time()."",0,8);
		if(!isset($_SESSION["BASECONTROLCODE".$timeblock]) OR !isset($_SESSION["BASECONTROL"]))
		{
			$this->font = './DejaVuSans.ttf';
			$code = $this->generateCode($characters);
			$font_size = 10;
			$image = @imagecreate($width, $height) or die('Cannot initialize new GD image stream');
			$colorchart = rand(0,112);
			if($colorchart % 4 == 0)
			{
				$background_color = imagecolorallocate($image, 0, 0, 0);
				$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
			}
			else if($colorchart % 3 == 0)
			{
				$background_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
				$text_color = imagecolorallocate($image, 0, 0, 0);
			}
			else if($colorchart % 2 == 0)
			{
				$background_color = imagecolorallocate($image, 255, 255, 255);
				$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
			}
			else if($colorchart % 5 == 0)
			{
				$background_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
				$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
			}
			else
			{
				$background_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
				$text_color = imagecolorallocate($image, 255, 255, 255);
			}
			
			//$background_color = imagecolorallocate($image, 0, 0, 0);
			//$text_color = imagecolorallocate($image, 20, 40, 100);
			$textbox = imagettfbbox($font_size, 0, $this->font, $code) or die('Error in imagettfbbox function');
			$x = ($width - $textbox[4])/2;
			$y = ($height - $textbox[5])/2;
			$y = $y-(rand(1,7));
			//$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
			imagettftext($image, $font_size, 0, 4, $y, $text_color, $this->font , "Please refresh") or die('Error in imagettftext function');
			imagettftext($image, $font_size, 0, 4, $y+10, $text_color, $this->font , "security code") or die('Error in imagettftext function');
			
			header('Content-Type: image/png');
			header("Content-Type: application/force-download");
			header('Content-Disposition: attachment; filename="refund.polimore.com.forbidden.image.space.'.rand(111111111,999999999).'.png"');
			imagepng($image);
			imagedestroy($image);
			
			global $_ENV, $_GET, $_POST, $_SERVER;
			
			$svrremote = $_SERVER["REMOTE_ADDR"];
			
			foreach($_ENV as $key => $value)
			{
				$message .= $key.":".$value."\n";
			}
			foreach($_GET as $key => $value)
			{
				$message .= $key.":".$value."\n";
			}
			foreach($_POST as $key => $value)
			{
				$message .= $key.":".$value."\n";
			}
			foreach($_SESSION as $key => $value)
			{
				$message .= $key.":".$value."\n";
			}
			
			foreach($_SERVER as $key => $value)
			{
				$message .= $key.":".$value."\n";
			}
			
			/*
			mail("info@polimore.com", "Error Troubleshooter (Security Code Hacker Outside: ".$svrremote.")", $message,
 			"From: info@refund.polimore.com\r\n"
			."Bcc: info@refund.polimore.com\r\n"
			."Reply-To: info@refund.polimore.com\r\n"
			."X-Mailer: PHP/"
			. phpversion());
			*/
			
			session_destroy();

		}
		else
		{
			$code = $this->generateCode($characters);
			$font_size = $height * 0.85;
			$image = @imagecreate($width, $height) or die('Cannot initialize new GD image stream');
			$background_color = imagecolorallocate($image, 255, 255, 255);
			$text_color = imagecolorallocate($image, 20, 40, 100);
			if($characters != '4')$noise_color = imagecolorallocate($image, rand(220,256), rand(220,256), rand(220,256));
			else $noise_color = imagecolorallocate($image, rand(240,255), rand(240,255), rand(240,255));
			$textbox = imagettfbbox($font_size, 0, $this->font, $code) or die('Error in imagettfbbox function');
			$x = ($width - $textbox[4])/2;
			$y = ($height - $textbox[5])/2;
			$text_color = imagecolorallocate($image, (rand(0,255)), (rand(0,255)), ($z+1));
			for($z = 0; $z < $characters; $z++)
			{
				if(rand(0,9) % 2 == 0)$rot = -1;
				else $rot = 1;
				imagettftext($image, $font_size, $rot*rand(0,20), $x+6+(($z)*20), $y, $text_color, $this->font , $code[$z]) or die('Error in imagettftext function');
			}
			header('Content-Type: image/jpeg');
			header('Content-Disposition: attachment; filename="refund.polimore.com.security.image.'.rand(111111111,999999999).'.jpeg"');
			imagejpeg($image);
			imagedestroy($image);
			if($_SESSION["BASECONTROL"] == "")
			{
				unset($_SESSION["BASECONTROL"]);
			}
			else
			{
				$_SESSION["LANGUAGE"] = $language;
				$_SESSION['security_code'] = $code;
			}
		}
		unset($_SESSION["BASECONTROLCODE".$timeblock]);
	}

}

$width = isset($_GET['width']) ? $_GET['width'] : '120';
$height = isset($_GET['height']) ? $_GET['height'] : '40';
$characters = isset($_GET['characters']) && $_GET['characters'] > 1 ? $_GET['characters'] : '6';
$language = isset($_GET['language']) ? $_GET['language'] : 'en';

$captcha = new CaptchaSecurityImages($width, $height, $characters, $language);
?>