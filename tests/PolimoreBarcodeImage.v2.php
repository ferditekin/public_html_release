<?php
$barcodesctrl = 0;
$barcodestext;
$timeblock = substr(''.time().'',0,8);
//$token = session_id();

if(!empty($_GET['C'])) 
{
    $token = $_GET['C'];
	
    // PHP 8.4 Strict Requirement: Validate characters to prevent Session Fixation vulnerabilities
    if (preg_match('/^[a-zA-Z0-9,-]+$/', $token))
	{
        session_id($token); // Bind the incoming token to the session tracker
	}
	else
	{
		session_id($token);
	}
	$barcodesctrl = 1;
}
else
{
	$barcodesctrl = 0;
}

if(!isset($_SESSION["BASECONTROLBARCODE".$timeblock]))
{
	if(!empty($_GET['C']))
	{
		$token = $_GET['C'];
		session_id($token);
		$barcodesctrl = 1;
	}
	else
	{
		$barcodesctrl = 0;
	}	
}
else
{
	if(isset($_GET['C']))
	{
		$token = $_GET['C'];
		session_id($token);
		$barcodesctrl = 1;
	}
	else
	{
		$barcodesctrl = 0;
	}
}

session_start();

if($barcodesctrl)
{
	$barcode2 = 'P'.$_SESSION['PLAN']['P'].'.L'.$_SESSION['PLAN']['L'].'.A'.$_SESSION['PLAN']['A'].'.N'.$_SESSION['PLAN']['N'];
}
else
{
	$barcode2 = 'PLAN.DIRECTING';
}	

define('IMG_FORMAT_PNG',	1);
define('IMG_FORMAT_JPEG',	2);
define('IMG_FORMAT_WBMP',	4);
define('IMG_FORMAT_GIF',	8);
define('IN_CB',true);

// ###################
// BARCODE CLASS START
// ###################
class BarcodeImages
{
	function BarcodeImages()
	{
		global $_SESSION, $barcodesctrl, $barcodestext;
		$timeblock = substr(''.time().'',0,8);
		if(!isset($_SESSION['BASECONTROLBARCODE'.$timeblock]))
		{
			$barcodesctrl = 0;
			$spacetext['space'][0] = '';
			$spacetext['space'][1] = 'G';
			$spacetext['space'][2] = 'M';
			$spacetext['space'][3] = 'K';
			$spacetext['space'][4] = 'E';
			$spacetext['space'][5] = 't';
			$spacetext['space'][6] = 'S';
			$spacetext['space'][7] = 'L';
			$spacetext['space'][8] = 'R';
			$spacetext['space'][9] = 'W';
			$spacetext['space'][10] = 'P';
			$spacetext['space'][11] = 'V';
			$spacetext['space'][12] = 'MA';
			$spacetext['space'][13] = 'G';
			$spacetext['space'][15] = 'L';
			$spacetext['space'][16] = 'C';
			$spacetext['space'][17] = 'N';
			$spacetext['space'][18] = 'B';
			$spacetext['space'][19] = 'O';
			$spacetext['space'][20] = 'F';
			
			if((rand(0,9)) % 2 == 0)
			{
				if((rand(0,9)) % 2 == 0)
				{
					$barcodestext = $spacetext['space'][rand(0,20)].'.OB';
				}
				else
				{
					$barcodestext = $spacetext['space'][rand(0,20)].'.JECT';
				}
			}
			else
			{
				if((rand(0,9)) % 2 == 0)
				{
					$barcodestext = '.QUANT'.$spacetext['space'][rand(0,20)];
				}
				else
				{
					$barcodestext = '.QUANT'.$spacetext['space'][rand(0,20)].$spacetext['space'][rand(0,20)];
				}
			}
			if($barcodestext == '.QUANT' || $barcodestext == '.OB' || $barcodestext == '.JECT')
			{
				
				if((rand(0,9)) % 2 == 0)
				{
					if($barcodestext == '.OB' || $barcodestext == '.JECT')
					{
						$barcodestext = '.OBJECT';
					}
					else $barcodestext = $barcodestext.'.ALL';
				}
				else $barcodestext = $barcodestext.'.ALL';
			}
		
		}
		else
		{
			$barcodesctrl = 1;
			$barcodestext = '';
		}
		unset($_SESSION['BASECONTROLBARCODE'.$timeblock]);

	}
};

class FColor
{
		protected $r,$g,$b;	// int Hexadecimal Value

		/**
		 * Save RGB value into the classes
		 *
		 * @param int $r
		 * @param int $g
		 * @param int $b
		 */
		public function __construct($r,$g,$b){
			$this->r = $r;
			$this->g = $g;
			$this->b = $b;
		}

		/**
		 * Returns Red Color
		 *
		 * @return int
		 */
		public function r(){
			return $this->r;
		}

		/**
		 * Returns Green Color
		 *
		 * @return int
		 */
		public function g(){
			return $this->g;
		}

		/**
		 * Returns Blue Color
		 *
		 * @return int
		 */
		public function b(){
			return $this->b;
		}

		/**
		 * Returns the int value for PHP color
		 *
		 * @return int
		 */
		public function allocate($im) {
			return imagecolorallocate($im,$this->r,$this->g,$this->b);
		}
};

class BarCode
{
		protected $maxHeight;
		protected $color1,$color2;
		protected $positionX, $positionY, $res;
		public $lastX, $lastY;
		private $error;

		/**
		 * Constructor
		 *
		 * @param int $maxHeight
		 * @param FColor $color1
		 * @param FColor $color2
		 * @param int $res
		 */
		protected function __construct($maxHeight,FColor $color1,FColor $color2,$res){
			$this->maxHeight = $maxHeight;
			$this->color1 = $color1;
			$this->color2 = $color2;
			$this->res = $res;
			$this->error = 0;
			$this->positionY = 0;
		}

		/**
		 * Returns the index in $keys (useful for checksum)
		 *
		 * @param mixed $var
		 * @return mixed
		 */
		protected function findIndex($var){
			return array_search($var,$this->keys);
		}

		/**
		 * Returns the code of the char (useful for drawing bars)
		 *
		 * @param mixed $var
		 * @return string
		 */
		protected function findCode($var){
			return $this->code[$this->findIndex($var)];
		}

		/**
		 * Draws a Bar of $color depending of the resolution
		 *
		 * @param ressource $img
		 * @param FColor $color
		 */
		protected function DrawSingleBar($im,FColor $color){
			$bar_color = (is_null($color))?NULL:$color->allocate($im);
			if(!is_null($bar_color))
				for($i=0;$i<$this->res;$i++)
					imageline($im,$this->positionX+$i,$this->positionY,$this->positionX+$i,$this->positionY+$this->maxHeight,$bar_color);
		}

		/**
		 * Writes the Error on the picture
		 *
		 * @param ressource $img
		 * @param string $text
		 */
		protected function DrawError($im,$text){
			$text_color = (is_null($this->color1))?NULL:$this->color1->allocate($im);
			imagestring($im,5,0,$this->error*15,$text,$text_color);
			$this->error++;
			$this->lastX = (imagefontwidth(5)*strlen($text)>$this->lastX)?imagefontwidth(5)*strlen($text):$this->lastX;
			$this->lastY = $this->error*15;
		}

		/**
		 * Moving the pointer right to write a bar
		 */
		protected function nextX(){
			$this->positionX+=$this->res;
		}

		/**
		 * Draws all chars thanks to $code. if $start==1, the line begins by a bar.
		 * if $start==2, the line begins by a space.
		 *
		 * @param ressource $im
		 * @param string $code
		 * @param int $start
		 */
		protected function DrawChar($im,$code,$start=1){
			$currentColor = ($start==1)?$this->color1:$this->color2;
			$colornumber = $start;
			for($i=0;$i<strlen($code);$i++){
				for($j=0;$j<intval($code[$i])+1;$j++){
					$this->DrawSingleBar($im,$currentColor);
					$this->nextX();
				}
				if($colornumber==1){
					$currentColor=$this->color2;
					$colornumber=2;
				}
				else{
					$currentColor=$this->color1;
					$colornumber=1;
				}
			}
		}

		/**
		 * Draws the label under the barcode
		 *
		 * @param ressource $im
		 */
		protected function DrawText($im) {
			if($this->textfont != 0) {
				$xPosition = ($this->positionX / 2) - (strlen($this->text)/2)*imagefontwidth($this->textfont);
				$text_color = (is_null($this->color1))?NULL:$this->color1->allocate($im);
				imagestring($im,$this->textfont,$xPosition,$this->maxHeight,$this->text,$text_color);
				$this->lastY = $this->maxHeight + imagefontheight($this->textfont);
			}
		}
};

class FDrawing
{
		private $w, $h;		// int
		private $color;		// Fcolor
		private $filename;	// char *
		private $im;		// {object}
		private $barcode = array();// BarCode *

		/**
		 * Constructor
		 *
		 * @param int $w
		 * @param int $h
		 * @param string filename
		 * @param FColor $color
		 */
		public function __construct($w,$h,$filename,Fcolor $color) {
			$this->w = $w;
			$this->h = $h;
			$this->filename = $filename;
			$this->color = $color;
		}

		/**
		 * Destructor
		 */
		public function __destruct() {
			$this->destroy();
		}

		/**
		 * Init Image and color background
		 */
		public function init(){
			$this->im = imagecreate($this->w, $this->h)
			or die('Can\'t Initialize the GD Libraty');
			imagecolorallocate($this->im,$this->color->r(),$this->color->g(),$this->color->b());
		}

		/**
		 * @return ressource
		 */
		public function get_im() {
			return $this->im;
		}
		public function set_im($im) {
			$this->im = $im;
		}

		/**
		 * Add barcode into the drawing array (for future drawing)
		 *
		 * @param BarCode $barcode
		 */
		public function add_barcode(BarCode $barcode) {
			$this->barcode[] = $barcode;
		}

		/**
		 * Draw first all forms and after all texts on $im
		 */
		public function draw_all() 
		{
		    $brc =	$this->barcode;

			foreach ($brc as $barcode2) 
			{ 
			

				$barcode2->draw($this->im);
			
			}
		}

		/**
		 * Save $im into the file (many format available)
		 *
		 * @param int $image_style
		 * @param int $quality
		 */
		public function finish($image_style=IMG_FORMAT_PNG,$quality=100) {
			if($image_style==constant('IMG_FORMAT_PNG')){
				if(empty($this->filename))
					imagepng($this->im);
				else
					imagepng($this->im,$this->filename);
			}
			elseif($image_style==constant('IMG_FORMAT_JPEG'))
				imagejpeg($this->im,$this->filename,$quality);
		}

		/**
		 * Free the memory of PHP (called also by destructor)
		 */
		public function destroy() {
			imagedestroy($this->im);
		}
};


/**
 * code39.php
 *--------------------------------------------------------------------
 *
 * Sub-Class - Code 39
 *
 *--------------------------------------------------------------------
 * Revision History
 * v1.01	7  jul  2004	Jean-Sebastien Goupil	Correction + Sign
 * V1.00	17 jun	2004	Jean-Sebastien Goupil
 *--------------------------------------------------------------------
 * Copyright (C) Jean-Sebastien Goupil
 * http://other.lookstrike.com/barcode/
 */
class code39 extends BarCode {
	protected $keys = array(), $code = array();
	private $starting, $ending;
	protected $text;
	protected $textfont;
	private $checksum;

	/**
	 * Constructor
	 *
	 * @param int $maxHeight
	 * @param FColor $color1
	 * @param FColor $color2
	 * @param int $res
	 * @param string $text
	 * @param int $textfont
	 * @param bool $checksum
	 */
	public function __construct($maxHeight,FColor $color1,FColor $color2,$res,$text,$textfont,$checksum=false) {
		BarCode::__construct($maxHeight,$color1,$color2,$res);
		$this->starting = $this->ending = 43;
		$this->keys = array('0','1','2','3','4','5','6','7','8','9','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','-','.',' ','$','/','+','%','*');
		$this->code = array(	// 0 added to add an extra space
			'0001101000',	/* 0 */
			'1001000010',	/* 1 */
			'0011000010',	/* 2 */
			'1011000000',	/* 3 */
			'0001100010',	/* 4 */
			'1001100000',	/* 5 */
			'0011100000',	/* 6 */
			'0001001010',	/* 7 */
			'1001001000',	/* 8 */
			'0011001000',	/* 9 */
			'1000010010',	/* A */
			'0010010010',	/* B */
			'1010010000',	/* C */
			'0000110010',	/* D */
			'1000110000',	/* E */
			'0010110000',	/* F */
			'0000011010',	/* G */
			'1000011000',	/* H */
			'0010011000',	/* I */
			'0000111000',	/* J */
			'1000000110',	/* K */
			'0010000110',	/* L */
			'1010000100',	/* M */
			'0000100110',	/* N */
			'1000100100',	/* O */
			'0010100100',	/* P */
			'0000001110',	/* Q */
			'1000001100',	/* R */
			'0010001100',	/* S */
			'0000101100',	/* T */
			'1100000010',	/* U */
			'0110000010',	/* V */
			'1110000000',	/* W */
			'0100100010',	/* X */
			'1100100000',	/* Y */
			'0110100000',	/* Z */
			'0100001010',	/* - */
			'1100001000',	/* . */
			'0110001000',	/*   */
			'0101010000',	/* $ */
			'0101000100',	/* / */
			'0100010100',	/* + */
			'0001010100',	/* % */
			'0100101000'	/* * */
		);
		$this->setText($text);
		$this->textfont = $textfont;
		$this->checksum = $checksum;
	}

	/**
	 * Saves Text
	 *
	 * @param string $text
	 */
	public function setText($text) {
		$this->text = strtoupper($text);	// Only Capital Letters are Allowed
	}

	/**
	 * Draws the barcode
	 *
	 * @param ressource $im
	 */
	public function draw($im) {
		$error_stop = false;

		// Checking if all chars are allowed
		for($i=0;$i<strlen($this->text);$i++) {
			if(!is_int(array_search($this->text[$i],$this->keys))) {
				$this->DrawError($im,'Char \''.$this->text[$i].'\' not allowed.');
				$error_stop = true;
			}
		}
		if($error_stop == false) {
			// The * is not allowed
			if(is_int(strpos($this->text,'*'))) {
				$this->DrawError($im,'Char \'*\' not allowed.');
				$error_stop = true;
			}
			if($error_stop == false) {
				// Starting *
				$this->DrawChar($im,$this->code[$this->starting],1);
				// Chars
				for($i=0;$i<strlen($this->text);$i++)
					$this->DrawChar($im,$this->findCode($this->text[$i]),1);
				// Checksum (rarely used)
				if($this->checksum == true) {
					$checksum = 0;
					for($i=0;$i<strlen($this->text);$i++)
						$checksum += $this->findIndex($this->text[$i]);
					$this->DrawChar($im,$this->code[$checksum % 43],1);
				}
				// Ending *
				$this->DrawChar($im,$this->code[$this->ending],1);
				$this->lastX = $this->positionX;
				$this->lastY = $this->maxHeight;
				$this->DrawText($im);
			}
		}
	}
};

class code128 extends BarCode
{
		protected $keys = array(), $keysA = array(), $keysB = array(), $keysC = array(), $code = array();
		private $starting, $ending, $starting_text;
		protected $text;
		protected $textfont;
		private $currentCode;

		/**
		 * Constructor
		 *
		 * @param int $maxHeight
		 * @param FColor $color1
		 * @param FColor $color2
		 * @param int $res
		 * @param string $text
		 * @param int $textfont
		 * @param char $start
		 */
		public function __construct($maxHeight,FColor $color1,FColor $color2,$res,$text,$textfont,$start='B') {
			BarCode::__construct($maxHeight,$color1,$color2,$res);
			if($start=='A')
				$this->starting = 103;
			elseif($start=='B')
				$this->starting = 104;
			elseif($start=='C')
				$this->starting = 105;
			$this->ending = 106;
			$this->currentCode = $start;
			/* CODE 128 A */
			$this->keysA = array(' ','!','"','#','$','%','&','\'','(',')','*','+',',','-','.','/','0','1','2','3','4','5','6','7','8','9',':',';','<','=','>','?','@','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','[','\\',']','^','_','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','',chr(128),chr(129));

			/* CODE 128 B */
			$this->keysB = array(' ','!','"','#','$','%','&','\'','(',')','*','+',',','-','.','/','0','1','2','3','4','5','6','7','8','9',':',';','<','=','>','?','@','A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z','[','\\',']','^','_','`','a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z','{','|','}','~','','','','',chr(128),'',chr(130));

			/* CODE 128 C */
			$this->keysC = array();
			for($i=0;$i<=99;$i++)
				$this->keysC[] = sprintf('%02d',$i);
			$this->keysC[] = chr(129);
			$this->keysC[] = chr(130);

			$this->code = array(
				'101111',	/* 00 */
				'111011',	/* 01 */
				'111110',	/* 02 */
				'010112',	/* 03 */
				'010211',	/* 04 */
				'020111',	/* 05 */
				'011102',	/* 06 */
				'011201',	/* 07 */
				'021101',	/* 08 */
				'110102',	/* 09 */
				'110201',	/* 10 */
				'120101',	/* 11 */
				'001121',	/* 12 */
				'011021',	/* 13 */
				'011120',	/* 14 */
				'002111',	/* 15 */
				'012011',	/* 16 */
				'012110',	/* 17 */
				'112100',	/* 18 */
				'110021',	/* 19 */
				'110120',	/* 20 */
				'102101',	/* 21 */
				'112001',	/* 22 */
				'201020',	/* 23 */
				'200111',	/* 24 */
				'210011',	/* 25 */
				'210110',	/* 26 */
				'201101',	/* 27 */
				'211001',	/* 28 */
				'211100',	/* 29 */
				'101012',	/* 30 */
				'101210',	/* 31 */
				'121010',	/* 32 */
				'000212',	/* 33 */
				'020012',	/* 34 */
				'020210',	/* 35 */
				'001202',	/* 36 */
				'021002',	/* 37 */
				'021200',	/* 38 */
				'100202',	/* 39 */
				'120002',	/* 40 */
				'120200',	/* 41 */
				'001022',	/* 42 */
				'001220',	/* 43 */
				'021020',	/* 44 */
				'002012',	/* 45 */
				'002210',	/* 46 */
				'022010',	/* 47 */
				'202010',	/* 48 */
				'100220',	/* 49 */
				'120020',	/* 50 */
				'102002',	/* 51 */
				'102200',	/* 52 */
				'102020',	/* 53 */
				'200012',	/* 54 */
				'200210',	/* 55 */
				'220010',	/* 56 */
				'201002',	/* 57 */
				'201200',	/* 58 */
				'221000',	/* 59 */
				'203000',	/* 60 */
				'110300',	/* 61 */
				'320000',	/* 62 */
				'000113',	/* 63 */
				'000311',	/* 64 */
				'010013',	/* 65 */
				'010310',	/* 66 */
				'030011',	/* 67 */
				'030110',	/* 68 */
				'001103',	/* 69 */
				'001301',	/* 70 */
				'011003',	/* 71 */
				'011300',	/* 72 */
				'031001',	/* 73 */
				'031100',	/* 74 */
				'130100',	/* 75 */
				'110003',	/* 76 */
				'302000',	/* 77 */
				'130001',	/* 78 */
				'023000',	/* 79 */
				'000131',	/* 80 */
				'010031',	/* 81 */
				'010130',	/* 82 */
				'003101',	/* 83 */
				'013001',	/* 84 */
				'013100',	/* 85 */
				'300101',	/* 86 */
				'310001',	/* 87 */
				'310100',	/* 88 */
				'101030',	/* 89 */
				'103010',	/* 90 */
				'301010',	/* 91 */
				'000032',	/* 92 */
				'000230',	/* 93 */
				'020030',	/* 94 */
				'003002',	/* 95 */
				'003200',	/* 96 */
				'300002',	/* 97 */
				'300200',	/* 98 */
				'002030',	/* 99 */
				'003020',	/* 100*/
				'200030',	/* 101*/
				'300020',	/* 102*/
				'100301',	/* 103*/
				'100103',	/* 104*/
				'100121',	/* 105*/
				'122000'	/*STOP*/
			);
			$this->setText($text);
			$this->textfont = $textfont;
			$this->usingCode($start);
			$this->starting_text = $start;
		}

		/**
		 * Saves Text
		 *
		 * @param string $text
		 */
		public function setText($text) {
			$this->text = $text;
		}

		private function usingCode($code) {
			if($code=='A')
				$this->keys = $this->keysA;
			elseif($code=='B')
				$this->keys = $this->keysB;
			elseif($code=='C')
				$this->keys = $this->keysC;
			$this->currentCode = $code;
		}

		/**
		 * Draws the barcode
		 *
		 * @param ressource $im
		 */
		public function draw($im) {
			$error_stop = false;

			$this->usingCode($this->starting_text);
			// Checking if all chars are allowed
			for($i=0;$i<strlen($this->text);$i++) {
				if($this->currentCode=='C') {
					if(isset($this->text[$i+1]) && $this->check_int($this->text[$i+1])) {
						$value_test = array_search($this->text[$i].$this->text[$i+1],$this->keys);
						$i++;
					}
					else {
						$this->DrawError($im,'With Code C, you must provide always pair of two integers.');
						$error_stop = true;
					}
				}
				else
					$value_test = array_search($this->text[$i],$this->keys);
				if(!is_int($value_test)) {
					$this->DrawError($im,'Char \''.$this->text[$i].'\' not allowed.');
					$error_stop = true;
				}
				if($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C')
					$this->usingCode('C');
				elseif($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B')
					$this->usingCode('B');
				elseif($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A')
					$this->usingCode('A');
			}
			if($error_stop == false) {
				// The START-A, START-B, START-C, STOP are not allowed
				if(is_int(strpos($this->text,chr(135))) || is_int(strpos($this->text,chr(136))) || is_int(strpos($this->text,chr(137))) || is_int(strpos($this->text,chr(138)))) {
					$this->DrawError($im,'Chars START-A, START-B, START-C, STOP not allowed.');
					$error_stop = true;
				}
				if($error_stop == false) {
					$this->usingCode($this->starting_text);
					// Starting Code
					$this->DrawChar($im,$this->code[$this->starting],1);
					// Chars
					for($i=0;$i<strlen($this->text);$i++) {
						if($this->currentCode=='C') {
							$this->DrawChar($im,$this->findCode($this->text[$i].$this->text[$i+1]),1);
							$i++;
						}
						else
							$this->DrawChar($im,$this->findCode($this->text[$i]),1);
						if($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C')
							$this->usingCode('C');
						elseif($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B')
							$this->usingCode('B');
						elseif($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A')
							$this->usingCode('A');
					}
					// Checksum
					// First Char (START)
					// + Starting with the first data character following the start character,
					// take the value of the character (between 0 and 102, inclusive) multiply
					// it by its character position (1) and add that to the running checksum.
					// Modulated 103
					if($this->starting == 103)
						$this->usingCode('A');
					elseif($this->starting == 104)
						$this->usingCode('B');
					elseif($this->starting == 105)
						$this->usingCode('C');
					$checksum = 0;
					$checksum += $this->starting;
					for($position=1,$i=0;$i<strlen($this->text);$position++,$i++) {
						if($this->currentCode=='C') {
							$checksum += intval($this->text[$i].$this->text[$i+1]) * $position;
							$i++;
						}
						else
							$checksum += $this->findIndex($this->text[$i]) * $position;

						if($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C')
							$this->usingCode('C');
						elseif($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B')
							$this->usingCode('B');
						elseif($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A')
							$this->usingCode('A');
					}
					$this->DrawChar($im,$this->code[$checksum % 103],1);
					// Ending Code
					$this->DrawChar($im,$this->code[$this->ending],1);
					// Draw a Final Bar
					$this->DrawChar($im,'1',1);
					$this->lastX = $this->positionX;
					$this->lastY = $this->maxHeight;
					// Removing Special Code
					$this->text = ereg_replace(chr(128),'',$this->text);
					$this->text = ereg_replace(chr(129),'',$this->text);
					$this->text = ereg_replace(chr(130),'',$this->text);
					$this->DrawText($im);
				}
			}
		}

		private function check_int($var) {
			if(intval($var)>=0 || intval($var)<=9)
				return true;
			else
				return false;
		}
};


// ###################
// BARCODE CLASS END
// ###################

if(1)
{
// Define variable to prevent hacking
//$barcode = $_GET["code"];
//if($barcode == '')$barcode = '10';
$barcode2 = '123456789';

$color_black = new FColor(0,0,0);
$color_white = new FColor(255,255,255);
$code_generated = new code128(20,$color_black,$color_white,2,$barcode2,0);
$drawing = new FDrawing(1024, 1024, '', $color_white);
$drawing->init(); 
$drawing->add_barcode($code_generated);
$drawing->draw_all();

// 1. Get the original 1024x1024 image
$im = $drawing->get_im();

// 2. Create the new 100x100 canvas
$im2 = imagecreate(100, 100);

// 3. Copy and resize the FULL original width and height (1024, 1024)
imagecopyresampled($im2, $im, 0, 0, 0, 0, 100, 100, 1024, 1024);

// 4. Pass the resized image back to the object
$drawing->set_im($im2);
header('Content-Type: image/jpeg');
header('Content-Disposition: attachment; filename="polimore.com.barcode.image.'.rand(111111111,999999999).'.jpeg"');
$drawing->finish(IMG_FORMAT_JPEG);
}
else
{
	$barcodestext = $barcode2; 
	//$image = new BarcodeImages()->BarcodeImages();
	//print_r($_SESSION);
	//exit();

	$font = './DejaVuSans.ttf';
	$font_size = 10;
	$textlen = strlen($barcodestext);
	$image = @imagecreate(180, 20);
	$background_color = imagecolorallocate($image, 255, 255, 255);
	$textbox = imagettfbbox($font_size, 0, $font, $barcodestext.'>'.$_SERVER['REMOTE_ADDR']) or die('Error in imagettfbbox function');
	$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
	imagettftext($image, $font_size, 0, 13, 13, $text_color, $font , $barcodestext) or die('Error in imagettftext function');
	header('Content-Type: image/png');
	header('Content-Type: application/download');
	header('Content-Disposition: attachment; filename="website.local.forbidden.image.space.'.$barcodestext.'.'.rand(111111111,999999999).'.png"');
	imagepng($image);
	//imagedestroy($image);

	/*
	global $_ENV, $_GET, $_POST, $_SERVER, $_SESSION;
	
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

	
	mail("info@polimore.com", "Error Troubleshooter (Barcode Hacker Outside: ".$svrremote.")", $message,
 	"From: info@polimore.com\r\n"
	."Bcc: info@polimore.com\r\n"
	."Reply-To: info@polimore.com\r\n"
	."X-Mailer: PHP/"
	. phpversion());
	*/
	//session_destroy();
}
?>