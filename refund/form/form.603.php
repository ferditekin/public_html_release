<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<script type="text/javascript">

function stopRKey(evt) {
  var evt = (evt) ? evt : ((event) ? event : null);
  var node = (evt.target) ? evt.target : ((evt.srcElement) ? evt.srcElement : null);
  if ((evt.keyCode == 13) amp;&amp; (node.type=="text"))  {return false;}
}

document.onkeypress = stopRKey;

</script>
<?php
	if(isset($_SESSION["ORGID"]) && $_SESSION["ORGID"] != '')$orgid_temp = $_SESSION["ORGID"];
	else $orgid_temp = 0;

	$query = "select * from Refund_User where (ORGID='".$orgid_temp."' AND ORGID != 0)";

	ConnectDb();
	$error = -1;
	$Result = FetchDb2($query);
	if($Result[0]["_count"] > 0)
	{
		$ULIST[0]["Name"] = "";
		$i = 0;
		while($i < $Result[0]["_count"])
		{
			if($Result[$i]["UID"] == $Result[$i]["ORGID"])
			{
				$ULIST["-".$Result[$i]["UID"]]["Name"] = $Result[$i]["UCOMPANY"];
			}
			$ULIST[$Result[$i]["UID"]]["Name"] = $Result[$i]["UNAME"]." ".$Result[$i]["USIRNAME"];
			$i++;
		}
	}
?>

      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
<?php
if(isset($_GET["MID"]))
{
$query = "select * from Refund_Message where (UID='".$_SESSION["USRID"]."' AND ID='".$_GET["MID"]."')";
$ResultQM = FetchDb($query);

if($ResultQM->Readed == 0)
{
	$query = "update Refund_Message set Readed='1' where ID='".$ResultQM->ID."'";
	QueryDb($query);
}
?>
			<fieldset>                    
                  <legend><strong>Giden Mesaj</strong></legend>
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr> 
                <td><strong>Gönderen:</strong>
                <?php echo $ULIST[$ResultQM->MFrom]["Name"]; ?><br />
				<strong>Alıcı:</strong>
                <?php echo $ULIST[$ResultQM->MTo]["Name"]; ?><br />
				<strong>Tarih:</strong>
				<?php echo ConvertMysqlToHtmlDate($ResultQM->MDate, ".")." ".$ResultQM->MTime; ?><br />
				<strong>Konu:</strong>
				<?php echo $ResultQM->Subject; ?><br /><br />
				<?php
				$Metin = str_replace("\n", "<br />", $ResultQM->Message);
				echo $Metin."<br /><br />"; 
				?><br />
				</td>
              </tr>
            </table>
                          </fieldset>
<?php
}
else if(isset($_GET["DID"]))
{
	if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != '')$usrid_temp = $_SESSION["USRID"];
	else $usrid_temp = 0;

	$query = "update Refund_Message set Box='Deleted' where (ID='".$_GET["DID"]."' AND UID='".$usrid_temp."')";
	QueryDb($query);
}
?>

	<?php 
		// BEGIN GELEN MESAJLAR
		if(isset($_SESSION["USRID"]) && $_SESSION["USRID"] != '')$usrid_temp = $_SESSION["USRID"];
		else $usrid_temp = 0;

		$querym = "select * from Refund_Message where (UID='".$usrid_temp."' AND UID != 0 AND Box='Send') order by ID DESC";
		$ResultM = FetchDb2($querym);
		// END GELEN MESAJLAR
	?>

		<fieldset>                    
                  <legend><strong>Giden Mesajlar</strong></legend>

            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
              <tr class="tdtree1"> 
                <td><strong>Durum</strong></td>
                <td><strong>Alıcı</strong></td>
                <td><strong>Konu Başlığı</strong></td>
                <td><strong>Tarih</strong></td>
                <td><strong>Sil</strong></td>
                <td><strong>Oku</strong></td>
              </tr>
              <?php
			  	$qouta = 50;
				if($ResultM[0]["_count"] > $qouta)
				{
					$query = "select * from Refund_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send') order by ID DESC limit ".$qouta.",1";
					$ResultD = FetchDbl($query);
					$query = "delete from Refund_Message where (UID='".$_SESSION["USRID"]."' AND UID != 0 AND Box='Send' AND ID < ".$ResultD->ID.")";
					QueryDb($query);
				}

			  $i = 0;
			  while($i < $ResultM[0]["_count"])
			  {
			  		if($ResultM[$i]["Readed"] != 0)echo '<tr>';
					else echo '<tr style="background-color: #DDDDDD;">';
					
					$QMessage = substr($ResultM[$i]["Message"],0,50);
					
					if($ResultM[$i]["Readed"] == 0)echo '<td><img src="'.$HOSTNAME.$template.'mail.send.gif" width="16" height="16" alt="Okunmadı" title="Okunmadı" /></td>';
					else echo '<td><img src="'.$HOSTNAME.$template.'mail.read.black.gif" width="16" height="16" alt="Okundu" title="Okundu" /></td>';
					echo '<td>'.$ULIST[$ResultM[$i]["MTo"]]["Name"].'</td>';
					if(strlen($ResultM[$i]["Subject"]) > 30)$Sub = substr($ResultM[$i]["Subject"], 0, 27)."...";
					else $Sub = $ResultM[$i]["Subject"];
					echo '<td>'.$Sub.'</td>';
					echo '<td>'.ConvertMysqlToHtmlDate($ResultM[$i]["MDate"], ".").' '.$ResultM[$i]["MTime"].'</td>';
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;DID='.$ResultM[$i]["ID"].'"><img src="'.$HOSTNAME.$template.'16-em-cross.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Sil >> '.$QMessage.'" title="Sil >> '.$QMessage.'" /></a></td>';
					echo '<td><a href="'.$HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&amp;MID='.$ResultM[$i]["ID"].'"><img src="'.$HOSTNAME.$template.'newspaper_go.gif" width="16" height="16" style="margin: 0 auto; border: 0px;" alt="Oku >> '.$QMessage.'" title="Oku >> '.$QMessage.'" /></a></td>';
					echo '</tr>';
					$i++;
			  }
			  ?>
            </table>
                          </fieldset>	

			</td>
        </tr>
      </table>