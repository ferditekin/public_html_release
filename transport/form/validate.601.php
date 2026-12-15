<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
	require_once("include/reader.php");
?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
?>

function setCities(chooser)
{
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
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
<th class='td2'>Güzergah</th>
<th class='td2'>Adresi</th>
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
	for($k = 1; $k <= 13; $k++)
	{
		//echo "<td class='td5'>".mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8", "Auto")."</td>";
		//$det = mb_detect_encoding($data->sheets[0]['cells'][$j][$k], "auto");
		//$str = mb_convert_encoding($data->sheets[0]['cells'][$j][$k], "UTF-8");
		echo "<td class='td5'>".strip_html_tags($data->sheets[0]['cells'][$j][$k])."</td>";
		$query .= "#".strip_html_tags($data->sheets[0]['cells'][$j][$k])."#";

		if($k != 13)$query .= ", ";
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
			<input type="submit" name="Submit" value="Organizasyon/Güzergah Kayıtlarını İçeri Aktar">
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