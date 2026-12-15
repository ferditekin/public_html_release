<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
        <table border="0" align="center" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
<?php
				print "<table cellpadding='0' cellspacing='0' width='100%'><tr><td>";
				print "<fieldset><legend><strong> ".$WEB[$URLPE["Language"]][$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Root"]]["Title"]." &gt;&gt; ".$WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."</strong></legend>";
				
				print "İçeri aktarılacak olan dosya uzantısı <strong>'.CSV'</strong> ve içeriği CSV formatına uygun olmalıdır. 
				EXCEL dosyanızı 'CSV' formatında farklı kaydederken alan ayıracı olarak ';' kullanınız, metinler için herhangi bir ayıraç kullanmayınız.<br/><br/>
				İçeri aktarım sırasında satırlarda görünen renkler, ilgili satırın aktarıma uygun olup olmadığını göstermektedir.<br/><br/>
				Satır Renkleri:<br/>
				* [ BEYAZ ] Aktarıma <strong>UYGUN</strong>.<br>
				* [ GRİ ] Aktarıma <strong>UYGUN DEĞİL</strong>. Bu satır mevcut araç tanımlarınız arasında var.<br/>
				* [ KIRMIZI ] Aktarıma <strong>UYGUN DEĞİL</strong>. Bu satır eksik bilgi içeriyor veya tekrarlanmış.<br/><br/>";
				print
				'
					<form enctype="multipart/form-data" 
					  action="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "invoice", $URLPE["PageId"]).'" method="post">
					  <input type="hidden" name="MAX_FILE_SIZE" value="2000000" />
					  <table width="600">
					  <tr>
					  <td>Dosya adı<br/>( *.CSV ):</td>
					  <td><input type="file" name="file" /></td>
					  <td><input type="submit" value="Şema, Org. ve Araç Kayıtlarını İçeri Aktar" /><input name="VALIDATE" type="hidden" id="VALIDATE" value="'.$URLPE["PageId"].'" /></td>
					  
					  </tr>
					  </table>
					  </form>
				';
					
				print "</fieldset>";
				print "</td></tr></table>";			
			
		?>
              </td>
          </tr>
        </table>