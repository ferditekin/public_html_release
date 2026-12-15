<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $template;
?>
<table align="center" class="FormWhite" width="100%">
          <tr> 
            <td valign="top"> 
              <fieldset>
              
          <legend><strong><img title="MTBF CALCULATOR USE IN" src="<?php print $template; ?>polimore.24x24.gif" width="24" height="24" alt="MTBF Hesaplama Sistemi" align="absmiddle"/> 
          <font color="#F83D12" size="3">MTBF CALCULATOR USE IN</font></strong></legend>
              
          <table border="0" align="center" width="100%">
            <tr> 
              <td valign="top"> 
				<?php print "<div id=\"map_canvas\" style=\"width: 710px; height: 480px\"></div>"; ?>
				<br/>IP address geolocation (Geographical Location) data from Polimore.
				<br/>Location as the last <strong>200</strong> of the connection representation.
              </td>
            </tr>
          </table>
              </fieldset></td>
          <tr>
        </table>
