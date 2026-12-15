<?php
session_start();

$barcodesctrl = 0;
$barcodestext = "";

class BarcodeImages {
    // PHP 8.4 uyumlu modern yapıcı metot
    public function __construct()
    {
        global $_SESSION, $barcodesctrl, $barcodestext;
        $timeblock = substr("" . time() . "", 0, 8);
        if (!isset($_SESSION["BASECONTROLBARCODE" . $timeblock])) {
            $barcodesctrl = 0;
            $spacetext["space"][0] = "";
            $spacetext["space"][1] = "G";
            $spacetext["space"][2] = "M";
            $spacetext["space"][3] = "K";
            $spacetext["space"][4] = "E";
            $spacetext["space"][5] = "t";
            $spacetext["space"][6] = "S";
            $spacetext["space"][7] = "L";
            $spacetext["space"][8] = "R";
            $spacetext["space"][9] = "W";
            $spacetext["space"][10] = "P";
            $spacetext["space"][11] = "V";
            $spacetext["space"][12] = "MA";
            $spacetext["space"][13] = "G'";
            $spacetext["space"][15] = "L'";
            $spacetext["space"][16] = "C";
            $spacetext["space"][17] = "N";
            $spacetext["space"][18] = "B";
            $spacetext["space"][19] = "O";
            $spacetext["space"][20] = "F";
            
            if ((rand(0, 9)) % 2 == 0) {
                if ((rand(0, 9)) % 2 == 0) {
                    $barcodestext = $spacetext["space"][rand(0, 20)] . "OB";
                } else {
                    $barcodestext = $spacetext["space"][rand(0, 20)] . "JECT";
                }
            } else {
                if ((rand(0, 9)) % 2 == 0) {
                    $barcodestext = "QUANT" . $spacetext["space"][rand(0, 20)];
                } else {
                    $barcodestext = "QUANT" . $spacetext["space"][rand(0, 20)] . $spacetext["space"][rand(0, 20)];
                }
            }
            if ($barcodestext == "QUANT" || $barcodestext == "OB" || $barcodestext == "JECT") {
                if ((rand(0, 9)) % 2 == 0) {
                    if ($barcodestext == "OB" || $barcodestext == "JECT") {
                        $barcodestext = "OBJECT";
                    } else {
                        $barcodestext = $barcodestext . "ALL";
                    }
                } else {
                    $barcodestext = $barcodestext . "ALL";
                }
            }
        } else {
            $barcodesctrl = 1;
            $barcodestext = "";
        }
        unset($_SESSION["BASECONTROLBARCODE" . $timeblock]);
    }
}

$barcodeimage = new BarcodeImages();

if ($barcodesctrl) {
    $barcode = $_GET["code"] ?? "";
    if ($barcode == "") {
        $barcode = "10";
    }

    // BARCODE CLASS START
    class BarCode {
        protected $maxHeight;
        protected $color1, $color2;
        protected $positionX = 0, $positionY = 0, $res; // Varsayılan değer eklendi
        public $lastX = 0, $lastY = 0; // Varsayılan değer eklendi
        private $error;
        protected $text = "";
        protected $textfont = 0;
        protected $keys = [];
        protected $code = [];

        protected function __construct($maxHeight, FColor $color1, FColor $color2, $res) {
            $this->maxHeight = $maxHeight;
            $this->color1 = $color1;
            $this->color2 = $color2;
            $this->res = $res;
            $this->error = 0;
            $this->positionY = 0;
        }

        protected function findIndex($var) {
            return array_search($var, $this->keys);
        }

        protected function findCode($var) {
            return $this->code[$this->findIndex($var)];
        }

        protected function DrawSingleBar($im, FColor $color) {
            $bar_color = (is_null($color)) ? NULL : $color->allocate($im);
            if (!is_null($bar_color)) {
                for ($i = 0; $i < $this->res; $i++) {
                    imageline($im, $this->positionX + $i, $this->positionY, $this->positionX + $i, $this->positionY + $this->maxHeight, $bar_color);
                }
            }
        }

        protected function DrawError($im, $text) {
            $text_color = (is_null($this->color1)) ? NULL : $this->color1->allocate($im);
            imagestring($im, 5, 0, $this->error * 15, $text, $text_color);
            $this->error++;
            $this->lastX = (imagefontwidth(5) * strlen($text) > $this->lastX) ? imagefontwidth(5) * strlen($text) : $this->lastX;
            $this->lastY = $this->error * 15;
        }

        protected function nextX() {
            $this->positionX += $this->res;
        }

        protected function DrawChar($im, $code, $start = 1) {
            $currentColor = ($start == 1) ? $this->color1 : $this->color2;
            $colornumber = $start;
            for ($i = 0; $i < strlen($code); $i++) {
                for ($j = 0; $j < intval($code[$i]) + 1; $j++) {
                    $this->DrawSingleBar($im, $currentColor);
                    $this->nextX();
                }
                if ($colornumber == 1) {
                    $currentColor = $this->color2;
                    $colornumber = 2;
                } else {
                    $currentColor = $this->color1;
                    $colornumber = 1;
                }
            }
        }

        protected function DrawText($im) {
            if ($this->textfont != 0) {
                $xPosition = ($this->positionX / 2) - (strlen($this->text) / 2) * imagefontwidth($this->textfont);
                $text_color = (is_null($this->color1)) ? NULL : $this->color1->allocate($im);
                imagestring($im, $this->textfont, $xPosition, $this->maxHeight, $this->text, $text_color);
                $this->lastY = $this->maxHeight + imagefontheight($this->textfont);
            }
        }
        
        // draw metodu alt sınıfta çağrıldığı için soyutlama hatasını önlemek adına boş bir metot eklendi
        public function draw($im) {} 
    }

    class FColor {
        protected $r, $g, $b;

        public function __construct($r, $g, $b) {
            $this->r = $r;
            $this->g = $g;
            $this->b = $b;
        }

        public function r() { return $this->r; }
        public function g() { return $this->g; }
        public function b() { return $this->b; }

        public function allocate($im) {
            return imagecolorallocate($im, $this->r, $this->g, $this->b);
        }
    }

    define('IMG_FORMAT_PNG', 1);

    class FDrawing {
        private $w, $h;
        private $color;
        private $filename;
        private $im;
        private $barcode = [];

        public function __construct($w, $h, $filename, Fcolor $color) {
            $this->w = $w;
            $this->h = $h;
            $this->filename = $filename;
            $this->color = $color;
        }

        public function __destruct() {
            $this->destroy();
        }

        public function init() {
            $this->im = imagecreate($this->w, $this->h) or die('Can\'t Initialize the GD Library');
            imagecolorallocate($this->im, $this->color->r(), $this->color->g(), $this->color->b());
        }

        public function get_im() { return $this->im; }
        public function set_im($im) { $this->im = $im; }

        public function add_barcode(BarCode $barcode) {
            $this->barcode[] = $barcode;
        }

        public function draw_all() {
            for ($i = 0; $i < count($this->barcode); $i++) {
                $this->barcode[$i]->draw($this->im);
            }
        }

        public function finish($image_style = IMG_FORMAT_PNG, $quality = 100) {
            if ($image_style == constant('IMG_FORMAT_PNG')) {
                if (empty($this->filename)) {
                    imagepng($this->im);
                } else {
                    imagepng($this->im, $this->filename);
                }
            }
        }

        public function destroy() {
            if (is_resource($this->im) || $this->im instanceof GdImage) {
                imagedestroy($this->im);
            }
        }
    }

    class code128 extends BarCode {
        protected $keysA = [], $keysB = [], $keysC = [];
        private $starting, $ending, $starting_text;
        private $currentCode;

        public function __construct($maxHeight, FColor $color1, FColor $color2, $res, $text, $textfont, $start = 'B') {
            // Ebeveyn kurucu metodu çağrısı PHP 8 standardına çekildi
            parent::__construct($maxHeight, $color1, $color2, $res);
            if ($start == 'A') $this->starting = 103;
            elseif ($start == 'B') $this->starting = 104;
            elseif ($start == 'C') $this->starting = 105;
            $this->ending = 106;
            $this->currentCode = $start;

            $this->keysA = array(' ', '!', '"', '#', '$', '%', '&', '\'', '(', ')', '*', '+', ',', '-', '.', '/', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ':', ';', '<', '=', '>', '?', '@', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '[', '\\', ']', '^', '_', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', chr(128), chr(129));
            $this->keysB = array(' ', '!', '"', '#', '$', '%', '&', '\'', '(', ')', '*', '+', ',', '-', '.', '/', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ':', ';', '<', '=', '>', '?', '@', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', '[', '\\', ']', '^', '_', '`', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '{', '|', '}', '~', '', '', '', '', chr(128), '', chr(130));
            
            for ($i = 0; $i <= 99; $i++) $this->keysC[] = sprintf('%02d', $i);
            $this->keysC[] = chr(129);
            $this->keysC[] = chr(130);
$this->code = array(
'101111', '111011', '111110', '010112', '010211', '020111', '011102', '011201', '021101', '110102',
'110201', '120101', '001121', '011021', '011120', '002111', '012011', '012110', '112100', '110021',
'110120', '102101', '112001', '201020', '200111', '210011', '210110', '201101', '211001', '211100',
'101012', '101210', '121010', '000212', '020012', '020210', '001202', '021002', '021200', '100202',
'120002', '120200', '001022', '001220', '021020', '002012', '002210', '022010', '202010', '100220',
'120020', '102002', '102200', '102020', '200012', '200210', '220010', '201002', '201200', '221000',
'203000', '110300', '320000', '000113', '000311', '010013', '010310', '030011', '030110', '001103',
'001301', '011003', '011300', '031001', '031100', '130100', '110003', '302000', '130001', '023000',
'000131', '010031', '010130', '003101', '013001', '013100', '300101', '310001', '310100', '101030',
'103010', '301010', '000032', '000230', '020030', '003002', '003200', '300002', '300200', '002030',
'003020', '200030', '300020', '100301', '100103', '100121', '122000'
);
$this->setText($text);
$this->textfont = $textfont;
$this->usingCode($start);
$this->starting_text = $start;
}
public function setText($text) { $this->text = $text; }
private function usingCode($code) {
if ($code == 'A') $this->keys = $this->keysA;
elseif ($code == 'B') $this->keys = $this->keysB;
elseif ($code == 'C') $this->keys = $this->keysC;
$this->currentCode = $code;
}
public function draw($im) {
$error_stop = false;
$this->usingCode($this->starting_text);
for ($i = 0; $i < strlen($this->text); $i++) {
if ($this->currentCode == 'C') {
if (isset($this->text[$i + 1]) && $this->check_int($this->text[$i + 1])) {
$value_test = array_search($this->text[$i] . $this->text[$i + 1], $this->keys);
$i++;
} else {
$this->DrawError($im, 'With Code C, you must provide always pair of two integers.');
$error_stop = true;
}
} else {
$value_test = array_search($this->text[$i], $this->keys);
}
if (!is_int($value_test)) {
$this->DrawError($im, 'Char '' . $this->text[$i] . '' not allowed.');
$error_stop = true;
}
if ($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C') $this->usingCode('C');
elseif ($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B') $this->usingCode('B');
elseif ($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A') $this->usingCode('A');
}
if ($error_stop == false) {
if (is_int(strpos($this->text, chr(135))) || is_int(strpos($this->text, chr(136))) || is_int(strpos($this->text, chr(137))) || is_int(strpos($this->text, chr(138)))) {
$this->DrawError($im, 'Chars START-A, START-B, START-C, STOP not allowed.');
$error_stop = true;
}
if ($error_stop == false) {
$this->usingCode($this->starting_text);
$this->DrawChar($im, $this->code[$this->starting], 1);
for ($i = 0; $i < strlen($this->text); $i++) {
if ($this->currentCode == 'C') {
$this->DrawChar($im, $this->findCode($this->text[$i] . $this->text[$i + 1]), 1);
$i++;
} else {
$this->DrawChar($im, $this->findCode($this->text[$i]), 1);
}
if ($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C') $this->usingCode('C');
elseif ($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B') $this->usingCode('B');
elseif ($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A') $this->usingCode('A');
}
if ($this->starting == 103) $this->usingCode('A');
elseif ($this->starting == 104) $this->usingCode('B');
elseif ($this->starting == 105) $this->usingCode('C');
$checksum = 0;
$checksum += $this->starting;
for ($position = 1, $i = 0; $i < strlen($this->text); $position++, $i++) {
if ($this->currentCode == 'C') {
$checksum += intval($this->text[$i] . $this->text[$i + 1]) * $position;
$i++;
} else {
$checksum += $this->findIndex($this->text[$i]) * $position;
}
if ($this->findIndex($this->text[$i]) == 99 && $this->currentCode != 'C') $this->usingCode('C');
elseif ($this->findIndex($this->text[$i]) == 100 && $this->currentCode != 'B') $this->usingCode('B');
elseif ($this->findIndex($this->text[$i]) == 101 && $this->currentCode != 'A') $this->usingCode('A');
}
$this->DrawChar($im, $this->code[$checksum % 103], 1);
$this->DrawChar($im, $this->code[$this->ending], 1);
$this->DrawChar($im, '1', 1);
$this->lastX = $this->positionX;
$this->lastY = $this->maxHeight;
// ereg_replace yerine modern PHP uyumlu preg_replace kullanıldı
$this->text = preg_replace('/' . chr(128) . '/', '', $this->text);
$this->text = preg_replace('/' . chr(129) . '/', '', $this->text);
$this->text = preg_replace('/' . chr(130) . '/', '', $this->text);
$this->DrawText($im);
}
}
}
private function check_int($var) {
return (intval($var) >= 0 && intval($var) <= 9);
}
}
// BARCODE CLASS END
$color_black = new FColor(0, 0, 0);
$color_white = new FColor(255, 255, 255);
$code_generated = new code128(20, $color_black, $color_white, 2, $barcode, 0);
$drawing = new FDrawing(1024, 1024, '', $color_white);
$drawing->init();
$drawing->add_barcode($code_generated);
$drawing->draw_all();
$im = $drawing->get_im();
$im2 = imagecreate($code_generated->lastX, $code_generated->lastY + 19);
$background_color = imagecolorallocate($im2, 255, 255, 255);
$text_color = imagecolorallocate($im2, 190, 190, 190);
$font = './DejaVuSans.ttf';
$font_size = 10;
$textbox = imagettfbbox($font_size, 0, $font, "polimore.com");
$text_width = $textbox - $textbox[0];
// Tanımlanmamış $image_width değişkeni hatası düzeltildi
$image_width = $code_generated->lastX;
$xtextalign = ($image_width / 2) - ($text_width / 2);
imagecopyresized($im2, $im, 0, 0, 0, 0, $code_generated->lastX, $code_generated->lastY + 19, $code_generated->lastX, $code_generated->lastY + 19);
imagettftext($im2, $font_size, 0, $xtextalign + $code_generated->lastX / 2, 34, $text_color, $font, "polimore.com");
$drawing->set_im($im2);
header('Content-Type: image/png');
header('Content-Disposition: attachment; filename="polimore.com.barcode.image.' . rand(111111111, 999999999) . '.png"');
$drawing->finish(IMG_FORMAT_PNG);
} else {
$font = './DejaVuSans.ttf';
$font_size = 10;
$textlen = strlen($barcodestext);
$image = @imagecreate(180, 20);
$background_color = imagecolorallocate($image, 255, 255, 255);
$remote_addr = $_SERVER["REMOTE_ADDR"] ?? '127.0.0.1';
$textbox = imagettfbbox($font_size, 0, $font, $barcodestext . ">" . $remote_addr) or die('Error in imagettfbbox function');
$text_color = imagecolorallocate($image, rand(0, 255), rand(0, 255), rand(0, 255));
imagettftext($image, $font_size, 0, 13, 13, $text_color, $font, $barcodestext) or die('Error in imagettftext function');
header('Content-Type: image/png');
header("Content-Type: application/force-download");
header('Content-Disposition: attachment; filename="polimore.com.forbidden.image.space.' . $barcodestext . '.' . rand(111111111, 999999999) . '.png"');
imagepng($image);
imagedestroy($image);
global $_ENV, $_GET, $_POST, $_SERVER, $_SESSION;
$svrremote = $_SERVER["REMOTE_ADDR"] ?? '127.0.0.1';
$message = ""; // İlk değer ataması yapıldı
foreach ($_ENV as $key => $value) { $message .= $key . ":" . $value . "\n"; }
foreach ($_GET as $key => $value) { $message .= $key . ":" . $value . "\n"; }
foreach ($_POST as $key => $value) { $message .= $key . ":" . $value . "\n"; }
foreach ($_SESSION as $key => $value) { $message .= $key . ":" . $value . "\n"; }
foreach ($_SERVER as $key => $value) { $message .= $key . ":" . $value . "\n"; }
session_destroy();
}
?>			