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
<script type="text/javascript">

var regiondb = new Object()
<?php
SelectTreeNodeBoxScript();
?>

function setCities(chooser) {
    var newElem;
    var where = (navigator.appName == "Microsoft Internet Explorer") ? -1 : null;
    var cityChooser = chooser.form.elements["node"];
    while (cityChooser.options.length) {
        cityChooser.remove(0);
    }
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    newElem = document.createElement("option");
    newElem.text = "Bölüm seç...";
    newElem.value = "";
    cityChooser.add(newElem, where);
    if (choice != "") {
        for (var i = 0; i < db.length; i++) {
            newElem = document.createElement("option");
            newElem.text = db[i].text;
            newElem.value = db[i].value;
            cityChooser.add(newElem, where);
        }
    }
}

/**********
  DOM LEVEL 0 ALTERNATE
 **********
function setCities(chooser) {
    var cityChooser = chooser.form.elements["city"];
    // empty previous settings
    cityChooser.options.length = 0;
    // get chosen value to act as index to regiondb hash table
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    // insert default first item
    cityChooser.options[0] = new Option("Choose a City:", "", true, false);
    if (choice != "") {
        // loop through array of the hash table entry, and populate options
        for (var i = 0; i < db.length; i++) {
            cityChooser.options[i + 1] = new Option(db[i].text, db[i].value);
        }
    }
}
**********/
</script>
<?php
error_reporting(E_ALL ^ E_NOTICE);
$data = new Spreadsheet_Excel_Reader(); // instantiate the object

$data->setOutputEncoding('UTF-8'); // select output encoding

$data->read($_FILES['file']['tmp_name']); // specify the file to read
$j = 0;

echo "<table>";
echo "<tr>";
echo "
<th class='td2'>Araç Plakası</th>
<th class='td2'>Markası</th>
<th class='td2'>Modeli</th>
<th class='td2'>Model Yılı</th>
<th class='td2'>Kapasite</th>
<th class='td2'>Bağlı Olduğu Yer</th>
<th class='td2'>Şöför Adı</th>
<th class='td2'>Şöför Soyadı</th>
<th class='td2'>Şöför T.C. Kimlik</th>
<th class='td2'>Şöför Telefonu</th>
<th class='td2'>Şöför Ehliyet Türü</th>
<th class='td2'>Araç Kullanabilir Ruhsatı</th>
<th class='td2'>Servis No</th>
<th class='td2'>Gidiş</th>
<th class='td2'>Gidiş Başlangıç Saati</th>
<th class='td2'>Gidiş Bitiş Saati</th>
<th class='td2'>Gidiş Başlangıç Tarihi</th>
<th class='td2'>Gidiş Bitiş Tarihi</th>
<th class='td2'>Gidiş Mesafesi</th>
<th class='td2'>Gidiş Pazartesi</th>
<th class='td2'>Gidiş Salı</th>
<th class='td2'>Gidiş Çarşamba</th>
<th class='td2'>Gidiş Perşembe</th>
<th class='td2'>Gidiş Cuma</th>
<th class='td2'>Gidiş Cumartesi</th>
<th class='td2'>Gidiş Pazar</th>
<th class='td2'>Dönüş</th>
<th class='td2'>Dönüş Başlangıç Saati</th>
<th class='td2'>Dönüş Bitiş Saati</th>
<th class='td2'>Dönüş Başlangıç Tarihi</th>
<th class='td2'>Dönüş Bitiş Tarihi</th>
<th class='td2'>Dönüş Mesafesi</th>
<th class='td2'>Dönüş Pazartesi</th>
<th class='td2'>Dönüş Salı</th>
<th class='td2'>Dönüş Çarşamba</th>
<th class='td2'>Dönüş Perşembe</th>
<th class='td2'>Dönüş Cuma</th>
<th class='td2'>Dönüş Cumartesi</th>
<th class='td2'>Dönüş Pazar</th>
<th class='td2'>Açıklama</th>
";
echo "</tr>";
$querys = "";
$querycount = 0;
for ($j = 2; $j <= $data->sheets[0]['numRows']; $j++)
{
	$query = "";
	echo "<tr>";
	for($k = 1; $k <= 40; $k++)
	{
		if($k == 15 || $k == 16 || $k == 28 || $k == 29)
		{
			$strlenght = strlen($data->sheets[0]['cells'][$j][$k]);
			if($strlenght == 5)
			{
				$H = substr(strip_html_tags($data->sheets[0]['cells'][$j][$k]), 0, 2);
				$M = substr(strip_html_tags($data->sheets[0]['cells'][$j][$k]), 3, 5);
				$query .= "#".strip_html_tags($H)."#, ";
				$query .= "#".strip_html_tags($M)."#";
			}
			else
			{
				$query .= "'0', ";
				$query .= "'0'";
			}
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
		}
		else if($k == 17 || $k == 18 || $k == 30 || $k == 31)
		{
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			$D = ConvertHtmlToMysqlDate(strip_html_tags($data->sheets[0]['cells'][$j][$k]));
			$query .= "#".strip_html_tags($D)."#";
		}
		else if($k == 5)
		{
			$strlenght = strlen($data->sheets[0]['cells'][$j][$k]);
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
		else
		{
			//echo "<td class='td5'>".mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8", "Auto")."</td>";
			echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
			$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#";
		}
		
		if($k != 40)$query .= ", ";
	}
	echo "</tr>";
	$query .= ")";
	if($data->sheets[0]['cells'][$j][1] != "")
	{
		$querys .=  "<input type=\"hidden\" name=\"query".$j."\" value=\"".$query."\">\n";
		$querycount++;
	}
	
	if(($querycount)> 500)
	{
		print "<tr bgcolor='#FF0000'><td colspan='55' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
		break;
	}
}
echo "<tr><td colspan='55'>";
?>
	<table border="0" cellspacing="1" cellpadding="1">
	  <tr> 
		<td><form <?php print 'action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'"'; ?> method="POST">
			<input name="record" type="hidden" id="record" value="Edit" />
			<input name="Input" type="submit" value="&lt;&lt; Geri" />
		  </form></td>
		<td> 
		  <form action="index.php?<?php echo encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>" method="POST">
			<?php SelectTreeBoxScript("tree"); ?>
			<select name="node">
			  <option value="0" selected >Bölüm seç...</option>
			</select>
			<input type="hidden" name="querycount" value="<?php echo $querycount; ?>">
			<input type="submit" name="Submit" value="Araç Kaydını İçeri Aktar">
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