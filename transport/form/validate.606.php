<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<?php
if(isset($_FILES['file']['tmp_name']))
{
	$filename = $_FILES['file']['name'];
	if($filename != "")
	{
		$tempstring = strtolower(substr($filename, -4));
		if($tempstring != ".csv")$filename = "";
		else $filename = $_FILES['file']['tmp_name'];
	}
}
else $filename = "";

if($filename == "")
{
	$message = "Dosya uzantısı '.CSV' olmak zorundadır. EXCEL dosyanızı csv formatında farklı kaydedin. Alan ayıracı olarak ';' ve metinler için herhangi bir eklenti kullanmayınız.";
}
else $message = "";

if($filename != "")
{
	$fd = fopen ($filename, "r");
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
	<tr/>";	
	
	$querys = "";
	$querycount = 0;
	$j = 2;
	$t = 0;
	$keycontrol[0] = "";
	
	while (!feof ($fd))
	{
		$buffer = fgetcsv($fd, 4096); // declare an array to hold all of the contents of each
		for ($i = 0; $i < 5; ++$i)
		{
				if ($buffer[$i] == "")
				{
					$buffer[$i] = " ";
				}
				else
				{
					if($t != 0)
					{
						$query = "";
						$pieces = explode(";", $buffer[$i]);
						$platenumbercheck = 0;
						
						$platenumber = 0;
						
						if(isset($pieces[0]))
						{
							$platenumber = ConvertISO88599ToUTF8($pieces[0]);
							if($platenumber != "" && $platenumber != "0")
							{
								$controlquery = "select count(*) from `Transport_OrgVehicle` where (ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$platenumber."')";
								ConnectDb();
								$controlresult = FetchDb($controlquery);
								if($controlresult["count(*)"] == 0)
								{
									$platenumbercheck = 0;
								}
								else $platenumbercheck = $controlresult["count(*)"];
							}
							else $platenumbercheck = -1; 
						}
						else $platenumbercheck = -1;
						
						$keycheck = array_search($platenumber, $keycontrol);
						$keycheck += 0;

						if($keycheck >= 1)
						{
							$platenumbercheck = -1;
						}
						
						if($platenumbercheck == 0)echo "<tr>";
						else if($platenumbercheck > 0)echo "<tr class='td3'>";
						else if($platenumbercheck < 0)echo "<tr class='attension1'>";
						else echo "<tr>";
						
						for($k = 0; $k < 17; $k++)
						{
							if(isset($pieces[$k]))$value = ConvertISO88599ToUTF8($pieces[$k]);
							else $value = "";
							
							if($k == 8)
							{
								$strlenght = strlen($value);
								$strtmp = $value;
								$i = 0;
					
								$C = "";
								while($i < $strlenght)
								{
									if($strtmp{$i} == '+')$C = $i;
									$i++;
								}
								$A = substr($value, 0, ($C-1));
								$B = substr($value, ($C+2), ($strlenght-1));
								
								$query .= "#".$A."#, ";
								$query .= "#".$B."#";
								echo "<td class='td5'>".$value."</td>";
							}
							else if($k == 10)
							{
								$tempstringold = ConvertISO88599ToUTF8($pieces[($k-1)]);
								
								$tempstringnext = ConvertISO88599ToUTF8($pieces[($k+1)]);
								
								$tempstring = ConvertISO88599ToUTF8($pieces[$k]);
								
								if($tempstringold == "Şahıs" && ($tempstringnext == 0 || $tempstringnext == ""))
								{
									$strlenght = strlen($tempstring);
									$strpos = strpos($tempstring, " ");
						
									$A = substr($tempstring, ($strpos+1), $strlenght);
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
								$query .= "#".$value."#";
								echo "<td class='td5'>".$value."</td>";
							}
							if($k != 16)$query .= ", ";
						}
						$query .= ")";
						echo "</tr>";

						
						
						if($platenumbercheck == 0 && $keycheck <= 1)
						{
							$tempstring = ConvertISO88599ToUTF8($pieces[0]);
							$querys .=  "<input type=\"hidden\" name=\"query".$j."\" value=\"".$query."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"querycontrol".$j."\" value=\"".$tempstring."\">\n";
							$querycount++;
							$keycontrol[$querycount] = $tempstring;
							$j++;
						}
						
					}
				}
		}
		$t++;
		
		if(($querycount)> 500)
		{
			print "<tr bgcolor='#FF0000'><td colspan='17' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
			break;
		}
	}
	fclose ($fd);
	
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
			<input type="hidden" name="SAVE" value="<?php print $URLPE["PageId"]; ?>">
			<?php
			if($querycount > 0)
			{
				printf ("<input type='submit' name='Submit' value='Aktarıma uygun olan [%d] adet araç tanımı kaydını içeri aktar'>",$querycount);
				echo $querys;
			}
			?>
		  </form>
		</td>
	  </tr>
	</table>
<?php	
	echo "</td></tr>";
	echo "</table>";	
}
else
{
	echo
	'
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
		<tr><td >
			<fieldset>
			<legend>'.$WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"].'</legend>
			<table border="0" cellspacing="1" cellpadding="1">
			  <tr><td class="attension1">'.$message.'</td></tr>
			  <tr> 
				<td><form method="POST" action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'">
					<input name="record" type="hidden" id="record" value="Edit" />
					<input name="Input" type="submit" value="&lt;&lt; Geri" />
				  </form></td>
			  </tr>
			</table>
		</fieldset>
		</td></tr>
	</table>
	';
}
?>