<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template;
?>
<script type="text/javascript">

document.onkeypress = keypress;
var time1;
var time2;
var codetext = "";
var startcount = 0;
var timeresult = 0;

function debugOut( s ) {
var oDiv = document.getElementById("stdout");
oDiv.innerHTML += s;
}

function change() {
debugOut( event.keyCode+"change " );
}

function keypress() {

	if(startcount == 1 || startcount == 0)
	{
		var timeNow = new Date();
		time1 = timeNow.getTime();
		document['barcodeimage'].src = "<?php print $HOSTNAME.$template; ?>barcode.1.gif";
	}
	else
	{
		document['barcodeimage'].src = "<?php print $HOSTNAME.$template; ?>barcode.gif";
		goHo("Okunuyor");
	}
	
	
	if(event.keyCode == 48){ codetext += "0"; startcount++;}
	else if(event.keyCode == 49){ codetext += "1"; startcount++;}
	else if(event.keyCode == 50){ codetext += "2"; startcount++;}
	else if(event.keyCode == 51){ codetext += "3"; startcount++;}
	else if(event.keyCode == 52){ codetext += "4"; startcount++;}
	else if(event.keyCode == 53){ codetext += "5"; startcount++;}
	else if(event.keyCode == 54){ codetext += "6"; startcount++;}
	else if(event.keyCode == 55){ codetext += "7"; startcount++;}
	else if(event.keyCode == 56){ codetext += "8"; startcount++;}
	else if(event.keyCode == 57){ codetext += "9"; startcount++;}
	
	if(event.keyCode == 13)
	{
		if(startcount == 30)
		{
			var timeNow2 = new Date();
			time2 = timeNow2.getTime();
			timeresult = time2.valueOf()-time1.valueOf();
			if(timeresult &lt; 3000)
			{
				startcount = 0;
				document.forms.barcodescanner.keyboard.value = codetext;
				barcodescanner.submit();
			}
			else
			{
				alert ("Barcod girişi elle yapılamaz.\n Lütfen barcod okuyucu kullanın.");
				startcount = 0;
				codetext = "";
				goHo(" ");
			}
		}
		else
		{
			alert ("Okutulan barcod gümrük standartlarına uygun değildir.\n Lütfen doğru barcodu yeniden okutun.");
			startcount = 0;
			codetext = "";
			goHo(" ");
		}
		document['barcodeimage'].src = "<?php print $HOSTNAME.$template; ?>barcode.1.gif";
	}


function checkItem()
{
      if (event.keyCode==13) 
      {
      alert('hello');
            if(document.activeElement.type!='text'){ 
                  event.keyCode=9; 
                  return event.keyCode;
            }
      }
}

var i=0;
var keycode="";

function checkKeycode(e)
{
 i++;

 if (window.event)
  keycode+=window.event.keyCode+" ";
 else if (e)
  keycode+=e.which+" ";

 if (i==5)
 {
  alert("fazla geldi keycode: "+keycode);
  i=0;
  keycode="";
 }
 
 alert(keycode+"helle");
}

function goHo(text)
{
	if(text != "")hu.innerHTML=text;
	else hu.innerHTML=" ";
}
</script>
<table style="margin: 0 auto; border: 0px;" cellpadding="0" width="100%" >
          <tr>
            <td valign="top">
              <fieldset>
              
          <legend><strong><img title="Barcode" src="<?php print $HOSTNAME.$template; ?>barcode.gif" width="16" height="16" alt="Barcode" style="margin: 0 auto; border: 0px;"/> 
          Barcode</strong></legend>
          <table style="margin: 0 auto; border: 0px;" width="100%" >
            <tr> 
              <td valign="top"><img name="barcodeimage" title="Barcode" src="<?php print $HOSTNAME.$template; ?>barcode.1.gif" width="50" height="50" alt="Barcode" style="margin: 0 auto; border: 0px;"/>
				<h2>Barcode okuyucu ile barcode okutun.</h2>
				<p id="hu"></p>
<?php
if(isset($_POST["keyboard"]))
{
	if(!isset($_SESSION["barcodecount"]))
	{
		$barcodecount=1;
		$_SESSION["barcodecount"] = 1; 
	}
	else
	{
		$barcodecount = $_SESSION["barcodecount"]+1;
		$_SESSION["barcodecount"]++;
	}
	
	$strlen = strlen($_POST["keyboard"]);
	
	if($strlen != 30)
	{
		print "Bu barcod gümrük standartlarına uygun değildir.";
	}
	else
	{
		if($_SESSION["barcodecount"] < 30)
		{
			$barcode = decodeBarcode($_POST["keyboard"]);
			
			if($barcode["Result2"]["ID"] > 1)
			{
				$name1 = "";
				$name2 = "";
				$description;
				$company = "";
				$amount = 0;
				
				if($barcode["RecordType"] == "A")
				{
					$name1 = "Plake";
					$name11 = $barcode["Result2"]["VENumberPlate"];
					$name2 = "Şoför";
					$name22 = $barcode["Result1"]["VDName"].' '.$barcode["Result1"]["VDSirname"];
					$description = $barcode["Result2"]["VEDescription"];
					$company = $barcode["Result3"];
					$amount = $barcode["Result2"]["VEAmount"];
				}
				else if($barcode["RecordType"] == "B")
				{
					$name1 = "Organizasyon";
					$name11 = $barcode["Result2"]["OName"];
					$name2 = "Sorumlu";
					$name22 = $barcode["Result1"]["OCRName"].' '.$barcode["Result1"]["OCRSirname"];
					$description = $barcode["Result2"]["ODescription"];
					$company = $barcode["Result3"];
					$amount = $barcode["Result2"]["OAmount"];
				}
				else if($barcode["RecordType"] == "C")
				{
					$name1 = "Yolcu";
					$name11 = $barcode["Result1"]["PName"].' '.$barcode["Result1"]["PSirname"];
					$name2 = "Sorumlu";
					$name22 = $barcode["Result2"]["PName"].' '.$barcode["Result2"]["PSirname"];
					$description = $barcode["Result2"]["PDescription"];
					$company = $barcode["Result3"];
					$amount = $barcode["Result2"]["PAmount"];
				}
				
				print
				'
					<table>
						<tr>
							<td colspan="2"><img src="'.$HOSTNAME.$template.'PolimoreBarcodeImage.php?code='.encodeBarcode($barcode["Application"], $barcode["Language"], $barcode["FileType"], $barcode["RecordType"], $barcode["Random"], $barcode["RID1"], $barcode["RID2"]).'&amp;size=40" align="left" /></td>
						</tr>
						<tr>
							<td class="td1"><strong>'.$name1.'</strong></td>
							<td align="right" class="td2">'.$name11.'</td>
						</tr>
						<tr>
							<td class="td1"><strong>'.$name2.'</strong></td>
							<td align="right" class="td2">'.$name22.'</td>
						</tr>
						<tr>
							<td class="td1"><strong>Açıklama</strong></td>
							<td align="right" class="td2">'.$decsription.'</td>
						</tr>
						<tr>
							<td class="td1"><strong>İşlem Yapan Firma</strong></td>
							<td align="right" class="td2">'.$company.'</td>
						</tr>
						<tr>
							<td class="td1"><strong>İşlem Tutarı</strong></td>
							<td align="right" class="td2">'.$amount.' YTL</td>
						</tr>
						<tr>
							<td colspan="2" class="td1" align="center">
								<form name="barcodevalidate" id="barcodevalidate" method="post" action="" >
								<div>
								<input type="hidden" name="RID1" value="'.$barcode["RID1"].'">
								<input type="hidden" name="RecordType" value="'.$barcode["RecordType"].'">
								<input type="hidden" name="RID2" value="'.$barcode["RID2"].'">
								<input type="hidden" name="Random" value="'.$barcode["Random"].'">
								<input onclick="submit();" type="button" value="'.$amount.' YTL tutarındaki işlemi onaylıyorum.">
								</div>
								</form>
							</td>
						</tr>
					</table>
				';
			}
			else
			{
				print "<font color='#FF0000'><h2>BU BARCOD DAHA ÖNCE OKUTULMUŞ OLABİLİR VEYA GEÇERLİLİGİNİ YİTİRMİŞ OLABİLİR..!</h2><font>";
			}
		}
		else print "<font color='#FF0000'><h2>BU İŞLEM İÇİN ".$_SESSION["barcodecount"]." KEZ DENEME YAPTINIZ DAHA SONRA TEKRAR DENEYİNİZ..!</h2><font>";
	}
	
	print
	'
		<form name="barcodescanner2" id="barcodescanner2" method="post" action="">
			<div><input type="hidden" name="keyboard" id="keyboard" value="" />
			<input type="hidden" name="barcodecount" id="barcodecount" value="'.$barcodecount.'" /></div>
		</form>
	';
}
else
{
	if(!isset($_SESSION["barcodecount"]))
	{
		$_SESSION["barcodecount"] = 1;
		$barcodecount=1;
	}
	else
	{
		$barcodecount = $_SESSION["barcodecount"]+1;
		$_SESSION["barcodecount"]++;
	}
	
	if($_SESSION["barcodecount"] > 30)
	{
		print "<font color='#FF0000'><h2>BU İŞLEM İÇİN ".$_SESSION["barcodecount"]." KEZ DENEME YAPTINIZ DAHA SONRA TEKRAR DENEYİNİZ..!</h2><font>";
	}
	else
	{
		print
		'
			<form name="barcodescanner1" id="barcodescanner1" method="post" action="">
			<div>
				<input type="hidden" name="keyboard" id="keyboard" value="" />
				<input type="hidden" name="barcodecount" id="barcodecount" value="'.$barcodecount.'" />
			</div>
			</form>
		';		
	}
	
	if($_POST["RecordType"]== "A" && $_POST["RID1"] && $_POST["RID2"] && $_POST["Random"])
	{
		$sql = "update `Transport_VehicleExpense` set VEType = '', VPCollect=(-1 * VPCollect) where ID='".$_POST["RID2"]."' AND VehicleID='".$_POST["RID1"]."' AND VEType='".$_POST["Random"]."'";

		print "<font color='#00FF00'><h2>İŞLEM ONAYLANDI</h2><font>";
	}
	else if($_POST["RecordType"]== "B" && $_POST["RID1"] && $_POST["RID2"] && $_POST["Random"])
	{
		$sql = "update `Transport_OrganizationExpense` set OType = '', OPCollect=(-1 * OPCollect) where ID='".$_POST["RID2"]."' AND OrganizationID='".$_POST["RID1"]."' AND OType='".$_POST["Random"]."'";

		print "<font color='#00FF00'><h2>İŞLEM ONAYLANDI</h2><font>";
	}
	else if($_POST["RecordType"]== "C" && $_POST["RID1"] && $_POST["RID2"] && $_POST["Random"])
	{
		$sql = "update `Transport_Payment` set CTRL = '' where ID='".$_POST["RID2"]."' AND PassengerID='".$_POST["RID1"]."' AND CTRL='".$_POST["Random"]."'";

		print "<font color='#00FF00'><h2>İŞLEM ONAYLANDI</h2><font>";
	}
}
?>
			</td>
            </tr>
          </table>
              </fieldset></td>
		</tr>
        </table>