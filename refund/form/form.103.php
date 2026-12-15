<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");

	global $template;
	
if(
	(
	isset($_SESSION["ORGID"])
	)
	&& 
	(
		$_SESSION["ORGID"] == $_SESSION["USRID"] || 
		$_SESSION["USERLEVEL"] == "All+Management" || 
		$_SESSION["USERLEVEL"] == "All+One" || 
		$_SESSION["USERLEVEL"] == "All+Personnel"
	)
	)
	{
?>
        <table style="margin: 0 auto; border-collapse: separate; border-spacing: 0;" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
<?php
				print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong> ".$WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." : ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."</strong></legend>";
				print "<h1>Dosya uzantısı <strong> .XLS </strong> olmalıdır.<br /><br />
				Aktarım işleminden önce excel dosyanızda bulunan tüm alanları METİN (Text) olarak değiştirin. Değişiklikten sonra tarih alanlarının '01.01.19XX' veya '01/01/19XX' formatında olduğunu kontrol edin. Parabirimi ve rakamların ise '12345.67' veya '879' formatında olduğunu kontrol edin. Excel formülü veya programlanmış veri ve gizli satır aktarmayın. Bir seferde en fazla 501 satır aktarabilirsiniz.
				</h1><br /><br />";
				print
				'
					<form enctype="multipart/form-data" 
					  action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'" method="post">
					  <fieldset>
					  <input type="hidden" name="MAX_FILE_SIZE" value="2000000" />
					  <table>
					  <tr>
					  <td>Dosya adı:</td>
					  <td><input type="file" name="file" /></td>
					  <td><input type="submit" value="Dosya İçerisini Listele" /><input name="VALIDATE" type="hidden" id="VALIDATE" value="'.$URLPE["PageId"].'" /></td>
					  </tr>
					  </table>
					  </fieldset>
					</form>
				';
					
				print "</fieldset>";
				print "</td></tr></table>";			
			
		?>
              </td>
          </tr>
        </table>
        
	<?php
		}
	?>