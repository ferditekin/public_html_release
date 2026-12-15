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
<th class='td2'>Organizasyon Adı</th>
<th class='td2'>Vergi Dairesi ve No</th>
<th class='td2'>Sosyal Güvenlik Numarası</th>
<th class='td2'>T.C. Kimlik</th>
<th class='td2'>Adres</th>
<th class='td2'>Posta Kodu</th>
<th class='td2'>Semt</th>
<th class='td2'>İlçe</th>
<th class='td2'>İl</th>
<th class='td2'>Telefon</th>
<th class='td2'>Sorumlu Adı</th>
<th class='td2'>Sorumlu Soyadı</th>
<th class='td2'>Sorumlu T.C. Kimlik</th>
<th class='td2'>Sorumlu Telefonu</th>
<th class='td2'>Sorumlu Açıklaması</th>
";
echo "</tr>";
$querys = "";
$querycount = 0;
for ($j = 2; $j <= $data->sheets[0]['numRows']; $j++)
{
	$query = "";
	echo "<tr>";
	for($k = 1; $k <= 15; $k++)
	{
		//echo "<td class='td5'>".mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8", "Auto")."</td>";
		echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
		$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#";

		if($k != 15)$query .= ", ";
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
		print "<tr bgcolor='#FF0000'><td colspan='15' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
		break;
	}
}
echo "<tr><td colspan='15'>";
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
			<input type="submit" name="Submit" value="Organizasyon Tanımlarını İçeri Aktar">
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