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
	$message = "Dosya uzantısı '.CSV' olmak zorundadır. EXCEL dosyanızı csc formatında farklı kaydedin. Alan ayıracı olarak ';' ve metinler için herhangi bir eklenti kullanmayınız.";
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
	<th class='td2'>Şema</th>
	<th class='td2'>Şema Alt Bölümü No</th>
	<th class='td2'>Şema Alt Bölümü</th>
	<th class='td2'>Organizasyon</th>
	<th class='td2'>Güzergah</th>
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
	<th class='td2'>Yevmiye Türü</th>
	<th class='td2'>Yevmiye Miktarı</th>
	<th class='td2'>Yevmiye KDV</th>
	<th class='td2'>Başlanğıç Servis Durumu</th>
	<th class='td2'>Bitiş Servis Durumu</th>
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
	</tr>";	
	
	$querys = "";
	$querycount = 0;
	$j = 2;
	$t = 0;
	
	$CPROC = date("Y-m-d").rand(10000000,99999999);
	
	ConnectDb();
	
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
						$pieces = 0;
						$pieces = explode(";", $buffer[$i]);
						
						if(isset($pieces[0]))
						{
							$platenumber = ConvertISO88599ToUTF8($pieces[0]);
							if($platenumber != "")
							{
								$controlquery = "select VNumberPlate, VMark, VModel, VModelYear, VCapacity1, VCapacity2, VDependent from `Transport_OrgVehicle` where (ORGID='".$_SESSION['ORGID']."' AND VNumberPlate='".$platenumber."')";
								
								$controlresult = FetchDb($controlquery);
								if($controlresult["VNumberPlate"] != "")
								{
									$pieces[6] = $controlresult["VMark"];
									$pieces[7] = $controlresult["VModel"];
									$pieces[8] = $controlresult["VModelYear"];
									$pieces[9] = $controlresult["VCapacity1"]." + ".$controlresult["VCapacity2"];
									$pieces[10] = $controlresult["VDependent"];
								}
							}
							else $platenumber = "";
						}
						else $platenumber = "";
						
						if($platenumber != "")
						{
							
							$S   = ConvertISO88599ToUTF8($pieces[17]);
							$S = str_replace(" ", "_", $S);
							$N   = ConvertISO88599ToUTF8($pieces[3]);
							$N = str_replace(" ", "_", $N);
							$T = ConvertISO88599ToUTF8($pieces[1]);
							$T = str_replace(" ", "_", $T);
							$N1 = 0;
							$T1 = 0;
							
							ConnectDb();
							if($S != "")
							{
								$controlquery = "select * from Mtbf_Tree where (Name like '".$S."' AND User='".$_SESSION['USRID']."')";
								$controlresult = FetchDb($controlquery);
								$N1 = $controlresult["Node"];
							}
							else if($N != "")
							{
								$controlquery = "select * from Mtbf_Tree where (Name like '".$N."' AND User='".$_SESSION['USRID']."')";
								$controlresult = FetchDb($controlquery);
								$N1 = $controlresult["Node"];
							}
							else if($T != "")
							{
								$controlquery = "select * from Mtbf_Tree where (Name like '".$T."' AND User='".$_SESSION['USRID']."')";
								$controlresult = FetchDb($controlquery);
								$N1 = $controlresult["Node"];
							}
							
							if($T != "")
							{
								$controlquery = "select * from Mtbf_Tree where (Name like '".$T."' AND User='".$_SESSION['USRID']."')";
								$controlresult = FetchDb($controlquery);
								$T1 = $controlresult["Node"];
							}
							
							$controlquery = "select count(*) from `Transport_Vehicle` where (
							VNumberPlate='".$platenumber."'  
							AND USERID='".$_SESSION['USRID']."' 
							AND (Tree='".$T1."' OR Tree='".-$T1."')
							AND Node='".$N1."')";
							$ctry = $controlquery;
							
							$controlresult = FetchDb($controlquery);
							
							if($controlresult["count(*)"] == 0)
							{
								$platenumbercheck = 0; 
							}
							else $platenumbercheck = $controlresult["count(*)"];
							
						}
						else $platenumbercheck = -1;
						
						$CTREE = ""; $CNODE = ""; $CORG = ""; $CROUTE = ""; $CSERVICE = ""; $CNODENUMBER = "";
						if($pieces[1] == "") $platenumbercheck = -1;
						else $CTREE = ConvertISO88599ToUTF8($pieces[1]);
						if($pieces[3] == "") $platenumbercheck = -2;
						else $CNODE = ConvertISO88599ToUTF8($pieces[3]);
						if($pieces[2] == "");
						else $CNODENUMBER = ConvertISO88599ToUTF8($pieces[2]);
						if($pieces[4] == "") $platenumbercheck = -3;
						else $CORG = ConvertISO88599ToUTF8($pieces[4]);
						if($pieces[5] == "") $platenumbercheck = -4;
						else $CROUTE = ConvertISO88599ToUTF8($pieces[5]);
						if($pieces[17] != "")$CSERVICE =  ConvertISO88599ToUTF8($pieces[17]);
						
						if($platenumbercheck == 0)echo "<tr>";
						else if($platenumbercheck < 0)echo "<tr class='attension1'>";
						else if($platenumbercheck > 0)echo "<tr class='td3'>";
						else echo "<tr>";
						
						for($k = 0; $k < 50; $k++)
						{
							if(isset($pieces[$k]))$value = ConvertISO88599ToUTF8($pieces[$k]);
							else $value = "";
							
							
							if($k == 1 || $k == 2 || $k == 3 || $k == 4 || $k == 5)
							{							
								echo "<td class='td5'>".$value."</td>";
							}
							else if($k == 9)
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
							else if($k == 11)
							{
								$tempstringnext = ConvertISO88599ToUTF8($pieces[($k+1)]);
								$tempstring = $value;
								
								if($tempstringnext == 0 || $tempstringnext == "")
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
							else if($k == 24 || $k == 25 || $k == 37 || $k == 38)
							{
								$tempstring = $value;
								
								if($tempstring != 0 && $tempstring != "")
								{
									$A = substr($tempstring, 0, 2);
									$B = substr($tempstring, 3, 5);
									
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#".$A."#, ";
									$query .= "#".$B."# ";
								}
								else
								{
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#0#, ";
									$query .= "#0# ";
								}
							}
							else if($k == 26 || $k == 27 || $k == 39 || $k == 40)
							{
								$tempstring = $value;
								
								if($tempstring != 0 && $tempstring != "")
								{
									$A = ConvertHtmlToMysqlDate($tempstring);
									
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#".$A."# ";
								}
								else
								{
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#0000-00-00# ";
								}
							}
							else if($k == 20)
							{
								$tempstring = $value;
								
								if($tempstring <= 100)
								{
									$A = 18;
									
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#".$A."# ";
								}
								else
								{
									echo "<td class='td5'>".$tempstring."</td>";
									
									$query .= "#18# ";
								}
							}
							else if($k == 49)
							{							
								$query .= "#".$value." ".$j.":".$CPROC."#";
								echo "<td class='td5'>".$value."</td>";
							}
							else
							{							
								$query .= "#".$value."#";
								echo "<td class='td5'>".$value."</td>";
							}
							if($k != 49 && $k != 1 && $k != 2 && $k != 3 && $k != 4 && $k != 5)$query .= ", ";
						}
						$query .= ")";
						echo "</tr>";

						if($platenumbercheck == 0)
						{
							$querys .=  "<input type=\"hidden\" name=\"query".$j."\" value=\"".$query."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"querycontrol".$j."\" value=\"".ConvertISO88599ToUTF8($pieces[0])."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"querytree".$j."\" value=\"".$CTREE."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"querynodenumber".$j."\" value=\"".$CNODENUMBER."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"querynode".$j."\" value=\"".$CNODE."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"queryorg".$j."\" value=\"".$CORG."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"queryroute".$j."\" value=\"".$CROUTE."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"queryservice".$j."\" value=\"".$CSERVICE."\">\n";
							$querys .=  "<input type=\"hidden\" name=\"queryproc".$j."\" value=\"".$CPROC."\">\n";
							
							$querycount++;
							$j++;
						}
					}
				}
		}
		$t++;
		if(($querycount)> 500)
		{
			print "<tr bgcolor='#FF0000'><td colspan='49' align='center'><br/><br/><br/><br/><h1>Bir seferde aktarım en fazla 501 ile sınırlıdır.</h1><br/><br/><br/><br/></td></tr>";
			break;
		}
	}
	fclose ($fd);
	
echo "<tr><td colspan='49'>";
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
				printf ("<input type='submit' name='Submit' value='Aktarıma uygun olan [%d] adet şema, organizasyon ve araç kaydını içeri aktar'>",$querycount);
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