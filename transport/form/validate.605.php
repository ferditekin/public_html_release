<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	require_once("include/reader.php");
?>

<?php
//error_reporting(E_ALL ^ E_NOTICE);
$data = new Spreadsheet_Excel_Reader(); // instantiate the object
$data->setOutputEncoding('UTF-8'); // select output encoding
$data->read($_FILES['file']['tmp_name']); // specify the file to read
$j = 0;

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Araç Plakası</th>
<th class='td2'>Ruhsat No</th>
<th class='td2'>Markası</th>
<th class='td2'>Modeli</th>
<th class='td2'>Model Yılı</th>
<th class='td2'>Araç No</th>
<th class='td2'>Türü</th>
<th class='td2'>Taşımacılık Ruhsatı</th>
<th class='td2'>Kapasite</th>
<th class='td2'>Bağlı Olduğu Yer</th>
<th class='td2'>Araç Sahibi Adı</th>
<th class='td2'>Araç Sahibi Soyadı</th>
<th class='td2'>Vergi Dairesi ve No</th>
<th class='td2'>Sosyal Güvenlik Numarası</th>
<th class='td2'>T.C. Kimlik</th>
<th class='td2'>Telefonu</th>
<th class='td2'>Açıklama</th>
";
echo "</tr>";
$querys = "";
$querycount = 0;
for ($j = 2; $j <= $data->sheets[0]['numRows']; $j++)
{
	$query = "";
	echo "<tr>";
	for($k = 1; $k <= 17; $k++)
	{
		if($k == 9)
		{
			$strlenght = strlen(strip_html_tags($data->sheets[0]['cells'][$j][$k]));
			$strtmp = strip_html_tags($data->sheets[0]['cells'][$j][$k]);
			$i = 0;

			$C = "";
			while($i < $strlenght)
			{
				if($strtmp{$i} == '+')$C = $i;
				$i++;
			}
			$A = substr(strip_html_tags($data->sheets[0]['cells'][$j][$k]), 0, ($C-1));
			$B = substr(strip_html_tags($data->sheets[0]['cells'][$j][$k]), ($C+2), ($strlenght-1));
			
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			$query .= "#".strip_html_tags($A)."#, ";
			$query .= "#".strip_html_tags($B)."#";
		}
		else if($k == 11)
		{
			$tempstringold = strip_html_tags($data->sheets[0]['cells'][$j][($k-1)]);
			$tempstringold = ConvertISO88599ToUTF8($tempstringold);
			
			$tempstringnext = strip_html_tags($data->sheets[0]['cells'][$j][($k+1)]);
			$tempstringnext = ConvertISO88599ToUTF8($tempstringnext);
			
			$tempstring = strip_html_tags($data->sheets[0]['cells'][$j][$k]);
			$tempstring = ConvertISO88599ToUTF8($tempstring);
			
			if($tempstringold == "Şahıs" && ($tempstringnext == 0 || $tempstringnext == ""))
			{
				$strlenght = strlen($tempstring);
				$strpos = strpos($tempstring, " ");
	
				$A = substr($tempstring, $strpos, $strlenght);
				$B = substr($tempstring, 0, $strpos);

				echo "<td class='td5'>".$A."</td>";
				echo "<td class='td5'>".$B."</td>";
				$query .= "#".$A."#, ";
				$query .= "#".$B."# ";
				$k++;
			}
			else
			{
				echo "<td class='td5'>".$tempstring."</td>";
				$query .= "#".$tempstring."# ";
			}
		}
		else
		{
			$tempstring = strip_html_tags($data->sheets[0]['cells'][$j][$k]);
			$tempstring = ConvertISO88599ToUTF8($tempstring);
			
			echo "<td class='td5'>".$tempstring."</td>";
			$query .= "#".$tempstring."#";
		}

		if($k != 17)$query .= ", ";
	}
	echo "</tr>";
	$query .= ")";
	if($data->sheets[0]['cells'][$j][1] != "")
	{
		$tempstring = strip_html_tags($data->sheets[0]['cells'][$j][1]);
		$tempstring = ConvertISO88599ToUTF8($tempstring);
		$querys .=  "<input type=\"hidden\" name=\"query".$j."\" value=\"".$query."\">\n";
		$querys .=  "<input type=\"hidden\" name=\"querycontrol".$j."\" value=\"".$tempstring."\">\n";
		$querycount++;
	}
	
	if(($querycount)> 500)
	{
		print "<tr bgcolor='#FF0000'><td colspan='17' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
		break;
	}
}
echo "<tr><td colspan='17'>";
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="POST">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  <form action="index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" method="POST">
			<input type="hidden" name="querycount" value="<?php echo $querycount; ?>">
			<input type="submit" name="Submit" value="Araç Tanımlarını İçeri Aktar">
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