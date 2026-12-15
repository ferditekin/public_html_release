<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	global $template;

	require_once("include/reader.php");
?>

<?php

function FormatPrice($price) {
	$price = preg_replace("/[^0-9\.]/", "", str_replace(',','.',$price));
    if (substr($price,-3,1)=='.') {
        $sents = '.'.substr($price,-2);
        $price = substr($price,0,strlen($price)-3);
    } elseif (substr($price,-2,1)=='.') {
        $sents = '.'.substr($price,-1);
        $price = substr($price,0,strlen($price)-2);
    } else {
        $sents = '.00';
    }
    $price = preg_replace("/[^0-9]/", "", $price);
    return number_format($price.$sents,2,'.','');
}

error_reporting(E_ALL ^ E_NOTICE);
$data = new Spreadsheet_Excel_Reader(); // instantiate the object

$data->setOutputEncoding('UTF-8'); // select output encoding

$data->read($_FILES['file']['tmp_name']); // specify the file to read
$j = 0;

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Sıra No</th>
<th class='td2'>Fatura No</th>
<th class='td2'>Müşteri Adı ve Soyadı</th>
<th class='td2'>Fatura Tarihi</th>
<th class='td2'>Müşteri Çıkış Tarihi</th>
<th class='td2'>Uçak Şirketi</th>
<th class='td2'>Uçuş Kodu</th>
<th class='td2'>Uçuş Saati</th>
<th class='td2'>Çıkış Terminali</th>
<th class='td2'>Gideceği Ülke</th>
<th class='td2'>Gideceği Şehir</th>
<th class='td2'>Pasaport No</th>
<th class='td2'>Acenta İsmi</th>
<th class='td2'>Acenta Rehberi</th>
<th class='td2'>Shop Rehberi</th>
<th class='td2'>Otel Rehberi</th>
<th class='td2'>Müşteri Oteli</th>
<th class='td2'>Gümrük Onay No</th>
<th class='td2'>Gümrük Onay Tarihi</th>
<th class='td2'>Kdv Matrahı</th>
<th class='td2'>Kdv Tutarı</th>
<th class='td2'>Genel Toplam</th>
<th class='td2'>Ürün Cinsi</th>
<th class='td2'>KDV Oranı</th>
<th class='td2'>Bayi Adı</th>
<th class='td2'>Bayi Şubesi</th>
<th class='td2'>Açıklama</th>
";
echo "</tr>";
$querys = "";
$querys2 = "";
$querycount = 0;
$querycount2 = 0;
$hatasayisi = 0;
$hatasizsayisi = 0;
for ($j = 2; $j <= $data->sheets[0]['numRows']; $j++)
{
	$faturanokontrol = strip_html_tags($data->sheets[0]['cells'][$j][2]);
	$hatasayisikontrol = 0;
	$hatasizsayisikontrol = 0;
	
	if($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management")
	{
		$sql = "select INVNo from Refund_INV where INVNo='".$faturanokontrol."' AND INVORGID='".$_SESSION["ORGID"]."'";
	}
	else $sql = "select INVNo from Refund_INV where INVNo='".$faturanokontrol."' AND INVUID='".$_SESSION["USRID"]."'";

	if(1)
	{
		$ResultNo = FetchDb($sql);
		if($ResultNo->INVNo == $faturanokontrol OR $data->sheets[0]['cells'][$j][2] == "" OR $data->sheets[0]['cells'][$j][4] == "")
		{
			$hatasayisi++;
			$hatasayisikontrol = 1;
			$hatasizsayisikontrol = 0;
		}
		else
		{
			$hatasizsayisi++;
			$hatasizsayisikontrol = 1;
			$hatasayisikontrol = 0;
		}
	}
	
	$query = ""; $ctrl1 = 0; $ctrl2 = 0;
	if($hatasayisikontrol)
	{
		echo "<tr bgcolor='#FF0F0F'>";
	}
	else
	{
		echo "<tr>";
	}
	
	for($k = 1; $k <= 27; $k++)
	{
		if($k == 1)
		{
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
		}
		else if($k == 20 || $k == 21 || $k == 22)
		{
			$sayiformati = NULL;
			$sayiformati = strip_html_tags($data->sheets[0]['cells'][$j][$k]);
			$sayiformati = FormatPrice($sayiformati);
			
			if(strip_html_tags($data->sheets[0]['cells'][$j][2]) == "" OR strip_html_tags($data->sheets[0]['cells'][$j][4]) == "")
			{
				echo "<td class='td5' bgcolor='#FF9090' align='right'>".$sayiformati."</td>";
			}
			else echo "<td class='td5' align='right'>".$sayiformati."</td>";
			$D = $sayiformati;
			$query .= "#".$D."#";
		}
		else if($k == 4 || $k == 5 || $k == 19)
		{
			if(strip_html_tags($data->sheets[0]['cells'][$j][2]) == "" OR strip_html_tags($data->sheets[0]['cells'][$j][4]) == "")
			{
				echo "<td class='td5' bgcolor='#FF9090'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			}
			else 
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			$D = ConvertHtmlToMysqlDate(strip_html_tags($data->sheets[0]['cells'][$j][$k]));
			$query .= "#".$D."#";
		}
		else
		{
			if(strip_html_tags($data->sheets[0]['cells'][$j][2]) == "" OR strip_html_tags($data->sheets[0]['cells'][$j][4]) == "")
			{
				echo "<td class='td5' bgcolor='#FF9090'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			}
			else
			{
				echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			}
			$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#";
		}
		
		if($k != 27 AND $k != 1)
		{
			$query .= $tempquery.", ";
		}
		
		if($k == 9)
		{
			$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#, ";
		}
		
		if($k == 5)
		{
			$D = ConvertHtmlToMysqlDate(strip_html_tags($data->sheets[0]['cells'][$j][$k]));
			$query .= "#".$D."#, ";
		}
	}
	
	echo "</tr>";
	$query .= "";
	if($hatasayisikontrol)
	{
		$querys .=  "<input type=\"hidden\" name=\"xquery".($querycount2+2)."\" value=\"".$query."\">\n";
		$querycount2++;
	}
	else
	{
		$querys .=  "<input type=\"hidden\" name=\"query".($querycount+2)."\" value=\"".$query."\">\n";
		$querycount++;
	}
	
	if(($querycount + $querycount2)> 500)
	{
		print "<tr bgcolor='#FF0000'><td colspan='27' align='center'><br /><br /><br /><br /><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br /><br /><br /><br /></td></tr>";
		break;
	}
} 


echo "<tr><td colspan='27'>";
?>

	<table border="0" cellspacing="1" cellpadding="1" />
	  <tr> 
		<td><form <?php print 'action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="POST">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  <form action="index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" method="POST">
			<input type="hidden" name="querycount" value="<?php echo $querycount; ?>">
			<input type="hidden" name="querycount2" value="<?php echo $querycount2; ?>">
			<?php
			

			?>
			
			<?php
				echo "<br /><font color='#FF0F0F'><input type='checkbox' name='ExtraNOT' value='OK'> <strong>Aktarıma uygun olmayan (Fatura No Hatası, Fatura Tarihi Hatası veya Mükerrer Kayıt Hatası) ".$hatasayisi." kaydı aktarım listeme yinede dahil et.</strong></font>
				<br /><br />";
				echo "<font color='#0FFF0F'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Aktarıma uygun ".$hatasizsayisi." kayıt listenize otomatik olarak dahil edildi</strong></font><br /><br />";
				
				if($_SESSION["ORGID"] == $_SESSION["USRID"]
				OR $_SESSION["USERLEVEL"] == "All+Management")
				{
					echo "<input type='checkbox' name='ExtraArchive' value='OK'> Faturaları onaylanmış olarak arşive gönder <br /><br /><br />";
					
					$str = "select UID, UNAME, USIRNAME, UIN from Refund_User where ORGID='".$_SESSION["ORGID"]."'";
					$ResultAktarim = FetchDb2($str);
					
					print "<select name='Organization'>";
					for($i = 0; $i < $ResultAktarim[0]["_count"]; $i++)
					{
						/*
						$xorCrypt = new xorCrypt();
						$xorCrypt->set_key($_SESSION["XCRYPT"]);
						$xorUID = $xorCrypt->encrypt($ResultAktarim[$i]["UID"]);
						*/

						$xorCrypt = $ResultAktarim[$i]["UID"];
						$xorUID = $xorCrypt;

						if($ResultAktarim[$i]["UID"] == $_SESSION["USRID"])
						{
							print "\n\t<option selected value=\"".$xorUID."\">".$ResultAktarim[$i]["UNAME"]." ".$ResultAktarim[$i]["USIRNAME"]." [".$ResultAktarim[$i]["UIN"]."]</option>";
						}
						else
						{
							print "\n\t<option value=\"".$xorUID."\">".$ResultAktarim[$i]["UNAME"]." ".$ResultAktarim[$i]["USIRNAME"]." [".$ResultAktarim[$i]["UIN"]."]</option>";
						}
					}
					print "</select>";
				}
			?>
			
			<input type="submit" name="Submit" value="Faturaları Aktar">
			<input type="hidden" name="SAVE" value="<?php print $URLPE["PageId"]; ?>">
			

			
			<?php echo $querys; ?>
		  </form>
		</td>
	  </tr>
	</table>
<?php
echo "</td></tr>";
echo "</table>";
?>