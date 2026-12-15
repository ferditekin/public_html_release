<?php
	session_start();

class PolimoreFaultTreeGraph
{
	var $font = './include/DejaVuSans.ttf';
	var $PFTA;
	var $FT;

	function generateCode($characters)
	{
		global $_GET, $_SESSION;
		
		if(class_exists("xorCrypt"))
		{
			$xorCrypt = new xorCrypt();
			$xorCrypt->set_key($_SESSION["XCRYPT"]);
			$MID = str_replace(" ", "+",$_GET["TREENUMBER"]);
			$xordTree = $xorCrypt->decrypt($MID);
			if(is_numeric($xordTree));
			else $xordTree = 0;
			
			$TREENUMBER = -$xordTree;
			$TREENAME = GetTreeName($TREENUMBER);
			$TREE = Tree($TREENUMBER);
			
			$this->FT = $TREE;
			$LOGICTREE = $TREE;
			$FTA = FaultTreeStructure($TREENAME["Node"], $LOGICTREE);
			$this->PFTA = $FTA;
	
			$i = 0;
			return $code;
		}
	}

	function PolimoreFaultTreeGraph($width='120',$height='40',$characters='6', $language='en')
	{
		global $_SESSION, $_LANG;
		if(!isset($_SESSION["BASECONTROL"]) OR !isset($_SESSION["USRID"]))
		{
			if(file_exists("./include/DejaVuSans.ttf"))$font = './include/DejaVuSans.ttf';
			else if(file_exists("./DejaVuSans.ttf"))$font = './DejaVuSans.ttf';
			else $font = './include/DejaVuSans.ttf';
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
			
			if((rand(0,9)) % 2 == 0)
			{
				if((rand(0,9)) % 2 == 0)
				{
					$barcodestext = $spacetext["space"][rand(0,20)]."OB";
				}
				else
				{
					$barcodestext = $spacetext["space"][rand(0,20)]."JECT";
				}
			}
			else
			{
				if((rand(0,9)) % 2 == 0)
				{
					$barcodestext = "QUANT".$spacetext["space"][rand(0,20)];
				}
				else
				{
					$barcodestext = "QUANT".$spacetext["space"][rand(0,20)].$spacetext["space"][rand(0,20)];
				}
			}
			if($barcodestext == "QUANT" || $barcodestext == "OB" || $barcodestext == "JECT")
			{
				
				if((rand(0,9)) % 2 == 0)
				{
					if($barcodestext == "OB" || $barcodestext == "JECT")
					{
						$barcodestext = "OBJECT";
					}
					else $barcodestext = $barcodestext."ALL";
				}
				else $barcodestext = $barcodestext."ALL";
			}
			
			
			$font_size = 10;
			$textlen = strlen($barcodestext);
			$image = @imagecreate(180, 20);
			$background_color = imagecolorallocate($image, 255, 255, 255);
			$textbox = imagettfbbox($font_size, 0, $font, $barcodestext) or die('Error in imagettfbbox function');
			$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
			imagettftext($image, $font_size, 0, 13, 13, $text_color, $font , $barcodestext) or die('Error in imagettftext function');
			header('Content-Type: image/png');
			header('Content-Disposition: attachment; filename="mtbf.polimore.com.faulttreegraph.image.space.'.$barcodestext.'.'.rand(111111111,999999999).'.png"');
			imagepng($image);
			imagedestroy($image);
			session_destroy();
		}
		else
		{
			if(class_exists("xorCrypt"))
			{
				$code = $this->generateCode($characters);
				
				$TEMP2 = FaultTreeGraphics($this->PFTA, $ax, $ay);
				usort($TEMP2, "TreeLowSort");
				$xratio = 110;
				$yratio = 40;
				$width = $ax*$xratio;
				if($width < 150)$width=220;
				$height = $ay+80+$yratio+14;
		
				$font_size = 8;
				$font_size2 = 7;
				$image = @imagecreate($width, $height) or die('Cannot initialize new GD image stream');
		
				$background_color = imagecolorallocate($image, 255, 255, 255);
		
				$black = imagecolorallocate($image, 0, 0, 0);
				$yellow = imagecolorallocate($image, 255, 255, 204);
				$logicand = imagecolorallocate($image, 253, 107, 107);
				$logicor = imagecolorallocate($image, 55, 110, 234);
				$logicvoid = imagecolorallocate($image, 173, 173, 248);
				$lightgrey = imagecolorallocate($image, 226, 226, 226);
				$lightred = imagecolorallocate($image, 253, 202, 171);
				$grey = imagecolorallocate($image, 146, 146, 146);
				$blue = imagecolorallocate($image, 0, 0, 255);
				$white = imagecolorallocate($image, 255, 255, 255);
		
				$outputfilename = "Empty";
				
				foreach($TEMP2 as $key => $value)
				{
					
		
					
					if($value["TOTAL"] == "CUTSET")$bgcolor = $lightgrey;
					else if($value["TOTAL"] == 0)$bgcolor = $lightred;
					else $bgcolor = $yellow;
					//RECTANGLE
					imagefilledrectangle($image, ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+4, $value["YY1"]+$yratio, ((($value["XX1"]+$value["XX2"])/2)*$xratio)+($xratio/2)-4, $value["YY2"]+$yratio+75, $bgcolor);
					imagerectangle($image, ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+4, $value["YY1"]+$yratio, ((($value["XX1"]+$value["XX2"])/2)*$xratio)+($xratio/2)-4, $value["YY2"]+$yratio+75, $grey);
					
					//LOWER PART
					if($value["XXX1"] != NULL)
					{ //LOWER LINE
						imagefilledrectangle($image, ($value["XXX1"]*$xratio), $value["YY2"]+$yratio+132, ($value["XXX2"]*$xratio), $value["YY2"]+$yratio+132, $black);
						imagefilledrectangle($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+75, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+132, $black);
						if($value["LOGIC"]=="AND")
						{ //LOWER AND
							imagefilledarc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 23, 45, 180, 0, $logicand, IMG_ARC_PIE);
							imagearc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 24, 45, 180, 0, $grey);
							imageline($image, (($value["XX1"]+$value["XX2"])/2)*$xratio-12, $value["YY2"]+$yratio+100, (($value["XX1"]+$value["XX2"])/2)*$xratio+12, $value["YY2"]+$yratio+100, $grey);
						}
						else if($value["LOGIC"]=="OR")
						{ //LOWER OR
							imagefilledarc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 23, 45, 180, 0, $logicor, IMG_ARC_PIE);
							imagearc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 23, 45, 180, 0, $grey);
							imagefilledarc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 19, 19, 180, 0, $white, IMG_ARC_PIE);
							imagearc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 22, 21, 180, 0, $grey);
							imagefilledrectangle($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+90, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, $black);
						}
						else
						{ //LOWER VOID
							imagefilledarc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 23, 45, 180, 0, $logicvoid, IMG_ARC_PIE);
							imagearc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 23, 45, 180, 0, $grey);
							imagefilledarc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 19, 19, 180, 0, $white, IMG_ARC_PIE);
							imagearc($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, 22, 21, 180, 0, $grey);
							imagefilledrectangle($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+90, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio+100, $black);
						}
					}
					
					//UPPER LINE
					if($value["High"] != 0)
					{
						imagefilledrectangle($image, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio-17, (($value["XX1"]+$value["XX2"])/2)*$xratio, $value["YY2"]+$yratio-1, $black);
					}
					else
					{
						$outputfilename = $value["Name"];
					}
					
					//TEXT
					$text1 = NULL;
					$text1[0] = utf8_substr($value["Name"],0,14);
					$text1[1] = utf8_substr($value["Name"],14,14);
					$text1[2] = utf8_substr($value["Name"],28,14);
					for($k = 0; $k < 3; $k++)
					{
						if(strlen($text1[$k])>0)
						{
							$textbox = imagettfbbox($font_size, 0, $this->font,  $text1[$k]) or die('Error in imagettfbbox function');
							$x = ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+6;
							$y = $value["YY1"]+$yratio+4+($k*12);
							imagettftext($image, $font_size, 0, $x, $y+8, $black, $this->font , $text1[$k]) or die('Error in imagettftext function');
						}
					}
		
					if($value["MTBF"] == "&infin;")$mtbfsubtotal = "∞";
					else $mtbfsubtotal = $value["MTBF"];
					
					$textbox = imagettfbbox($font_size2, 0, $this->font,  "MTBF=".$mtbfsubtotal) or die('Error in imagettfbbox function');
					$x = ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+6;
					$y = $value["YY1"]+$yratio+4+($k*12);
					imagettftext($image, $font_size2, 0, $x, $y+8, $blue, $this->font , "MTBF=".$mtbfsubtotal) or die('Error in imagettftext function');
		
					$k++;
					$textbox = imagettfbbox($font_size2, 0, $this->font,  "PFTA=".$value["TOTAL"]) or die('Error in imagettfbbox function');
					$x = ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+6;
					$y = $value["YY1"]+$yratio+4+($k*12);
					imagettftext($image, $font_size2, 0, $x, $y+8, $blue, $this->font , "PFTA=".$value["TOTAL"]) or die('Error in imagettftext function');			
					
					$k++;
					$textbox = imagettfbbox($font_size2, 0, $this->font,  "COST=".$value["COST"]) or die('Error in imagettfbbox function');
					$x = ((($value["XX1"]+$value["XX2"])/2)*$xratio)-($xratio/2)+6;
					$y = $value["YY1"]+$yratio+4+($k*12);
					imagettftext($image, $font_size2, 0, $x, $y+8, $blue, $this->font , "COST=".$value["COST"]) or die('Error in imagettftext function');						
				}
				
				ConnectDb();
				$query	= "select ORGID, UCOMPANY, UCOMPANYSITE, UNAME, USIRNAME from Mtbf_User where UID='".$_SESSION["USRID"]."'";
				$result = FetchDb($query);
				if($result["ORGID"] == 0)
				{
					$picturecompany = "Polimore";
					$picturesite = "http://mtbf.polimore.com";
					$picturename = "Guest Guest";
					$picturedate = date("d.m.Y");
				}
				else if($result["UCOMPANY"] != '')
				{
					$picturecompany = $result["UCOMPANY"];
					$picturesite = $result["UCOMPANYSITE"];
					$picturename = $result["UNAME"].' '.$result["USIRNAME"];
					$picturedate = date("d.m.Y");
				}
				else
				{
					$query	= "select Name from Mtbf_Group where ORGID='".$result["ORGID"]."'";
					$result2 = FetchDb($query);
					$picturecompany = $result2["Name"];
					$picturesite = $result["UCOMPANYSITE"];
					$picturename = $result["UNAME"].' '.$result["USIRNAME"];
					$picturedate = date("d.m.Y");
				}
				
				$textbox = imagettfbbox($font_size, 0, $this->font,  $picturecompany) or die('Error in imagettfbbox function');
				$x = 2;
				$y = 2;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , $picturecompany) or die('Error in imagettftext function');
				
				$textbox = imagettfbbox($font_size, 0, $this->font,  $picturesite) or die('Error in imagettfbbox function');
				$x = 2;
				$y = 14;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , $picturesite) or die('Error in imagettftext function');
				
				$textbox = imagettfbbox($font_size, 0, $this->font,  $outputfilename) or die('Error in imagettfbbox function');
				$x = 2;
				$y = 26;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , $outputfilename) or die('Error in imagettftext function');
				
				$textbox = imagettfbbox($font_size, 0, $this->font,  $picturename) or die('Error in imagettfbbox function');
				$x = $width - (5.8 * strlen($picturename))-2;
				$y = 2;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , $picturename) or die('Error in imagettftext function');
				
				$textbox = imagettfbbox($font_size, 0, $this->font,  $picturedate) or die('Error in imagettfbbox function');
				$x = $width - (6 * strlen($picturedate)) -2;
				$y = 14;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , $picturedate) or die('Error in imagettftext function');
		
				$textbox = imagettfbbox($font_size, 0, $this->font,  "Polimore © ".$_LANG["Product"]) or die('Error in imagettfbbox function');
				$x = 2;
				$y = $height-14;
				imagettftext($image, $font_size, 0, $x, $y+8, $grey, $this->font , "Polimore © ".$_LANG["Product"]) or die('Error in imagettftext function');		
				
				if($outputfilename == NULL)$outputfilename = $_LANG["Product"];
		
				header('Pragma: public');
				header('Expires: 0');
				header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
				header('Content-Type: image/png');
				header('Content-Disposition: attachment; filename="'.$outputfilename.'.png"');
				imagepng($image);
				imagedestroy($image);
				if($_SESSION["BASECONTROL"] == "")
				{
					unset($_SESSION["BASECONTROL"]);
					session_destroy();
				}
			}
			else
			{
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
				
				if((rand(0,9)) % 2 == 0)
				{
					if((rand(0,9)) % 2 == 0)
					{
						$barcodestext = $spacetext["space"][rand(0,20)]."OB";
					}
					else
					{
						$barcodestext = $spacetext["space"][rand(0,20)]."JECT";
					}
				}
				else
				{
					if((rand(0,9)) % 2 == 0)
					{
						$barcodestext = "QUANT".$spacetext["space"][rand(0,20)];
					}
					else
					{
						$barcodestext = "QUANT".$spacetext["space"][rand(0,20)].$spacetext["space"][rand(0,20)];
					}
				}
				if($barcodestext == "QUANT" || $barcodestext == "OB" || $barcodestext == "JECT")
				{
					
					if((rand(0,9)) % 2 == 0)
					{
						if($barcodestext == "OB" || $barcodestext == "JECT")
						{
							$barcodestext = "OBJECT";
						}
						else $barcodestext = $barcodestext."ALL";
					}
					else $barcodestext = $barcodestext."ALL";
				}

				if(file_exists("./include/DejaVuSans.ttf"))$font = './include/DejaVuSans.ttf';
				else if(file_exists("./DejaVuSans.ttf"))$font = './DejaVuSans.ttf';
				else $font = './include/DejaVuSans.ttf';
				
				$font_size = 10;
				$textlen = strlen($barcodestext);
				$image = @imagecreate(180, 20);
				$background_color = imagecolorallocate($image, 255, 255, 255);
				$textbox = imagettfbbox($font_size, 0, $font, $barcodestext) or die('Error in imagettfbbox function');
				$text_color = imagecolorallocate($image, rand(0,255), rand(0,255), rand(0,255));
				imagettftext($image, $font_size, 0, 13, 13, $text_color, $font , $barcodestext) or die('Error in imagettftext function');
				header('Content-Type: image/png');
				header('Content-Disposition: attachment; filename="mtbf.polimore.com.faulttreegraph.image.space.'.$barcodestext.'.'.rand(111111111,999999999).'.png"');
				imagepng($image);
				imagedestroy($image);
				session_destroy();
			}
		}
	}
}

$treegraphic = new PolimoreFaultTreeGraph();
?>