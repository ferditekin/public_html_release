<?php
$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

		global $template, $URLPE;
		echo '
			<table class="FormWhite" width="100%"><tr><td>
			<fieldset><legend><strong><img src="'.$template.'polimore.24x24.gif" align="absmiddle" title="'.$_LANG['Dashboard'].'" alt="'.$_LANG['Dashboard'].'" /> '.$_LANG['Dashboard'].'</strong></legend><br/>
			'.$_LANG['Dear'].' <strong>'.$_SESSION["UNAME"].' '.$_SESSION["USIRNAME"].'</strong>, '.$_LANG['WelcomeToDashboard'].'
			<br/><br/>
			';

		echo '
		<script type="text/javascript">
		var rowVisible = true;
		function toggleDisplay(tbl) {
		   var tblRows = tbl.rows;
		   for (i = 0; i < tblRows.length; i++)
		   {
		      if (tblRows[i].className != "DocumentsHead")
		      {
		         tblRows[i].style.display = (rowVisible) ? "none" : "";
		      }
		   }
		   rowVisible = !rowVisible;
		}
		</script>';
		
		echo '
		<table id="theTable" border="0" width="100%" cellpadding="0" cellspacing="0">
		<tr class="DocumentsHead">
	      <td width="150"><strong>Documents</strong> <input type="button" value="+" onclick="toggleDisplay(document.getElementById(\'theTable\'))" /></td>
	      <td>'.EventBoard().'</td>
	      <td align="right" width="250">'.MailBoard().'</td>
		</tr>
		';
		
		echo '
		<tr class="DocumentsBody"><td colspan="3"><br/><br/>
		• <a class="SectionLink" href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&Filename=help.1.1.en.php" title="MTBF Calculation Tutorial">MTBF Calculation Tutorial</a> |
			• <a class="SectionLink" href="index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]).'&Filename=help.1.2.en.php" title="MTBF Calculator Short Guide">MTBF Calculator Short Guide</a> | 
			• <a href="MTBF.Calculator.pdf" class="SectionLink" title="MTBF Calculator Manual">MTBF Calculator Manual (Version P.2.011)</a><br/>
			• How-To Product-Sharing: <a href="MTBF Calculator | REDBACK-EYES-100S.pdf" class="SectionLink" title="How-To Product-Sharing"> REDBACK-EYES-100S</a> <br/> 
			• How-To Component-Sharing: <a href="MTBF Calculator | LT8410.pdf" class="SectionLink" title="How-To Component-Sharing LT8410"> LT8410</a>,
			<a href="MTBF Calculator | OPR2800.pdf" class="SectionLink" title="How-To Component-Sharing OPR2800"> OPR2800</a>,
			<a href="MTBF Calculator | MAX803L.pdf" class="SectionLink" title="How-To Component-Sharing MAX803L"> MAX803L</a>,
			<a href="MTBF Calculator | KEL1001L.pdf" class="SectionLink" title="How-To Component-Sharing KEL1001L"> KEL1001L</a>,
			<a href="MTBF Calculator | TSL250R.pdf" class="SectionLink" title="How-To Component-Sharing TSL250R"> TSL250R</a><br/>		
			• Fault Tree Graphic Analysis: <a href="index.php?Filename=help.1.12.en.php" class="SectionLink" title="Fault Tree Graphic Analysis">Fault Tree Graphic Analysis</a><br/>
			• Base Protocol of The Space: <a href="http://www.polimore.com/Base Protocol of The Space.pdf" class="SectionLink" title="Base Protocol of The Space"> Base Protocol of The Space prepared by the methods of PFTA analysis</a><br/>
			• Prediction Hand Books: <a href="http://www.techstreet.com/standards/MIL/MIL_HDBK_217F_Change_Notice_1?product_id=1481708" class="SectionLink" title="MIL-HDBK-217F N1 (for Electronics)">MIL-HDBK-217F N1</a>, 
			<a href="http://www.techstreet.com/standards/MIL/MIL_HDBK_217F_Change_Notice_2?product_id=18296" class="SectionLink" title="MIL-HDBK-217F N2 (for Electronics)">MIL-HDBK-217F N2</a>,
			<a href="http://www.hq.nasa.gov/office/codeq/doctree/SP2009569.pdf" class="SectionLink" title="NASA Risk and Reliability Analysis">NASA Risk and Reliability Analysis</a>, 
			<a href="http://www.publicatiereeksgevaarlijkestoffen.nl/publicaties/PGS2.html" class="SectionLink" title="Methods for the Calculation of Physical Effects (for Liquids and Gases)">Methods for the Calculation of Physical Effects</a>,
			<a href="http://www.techstreet.com/cgi-bin/detail?doc_no=MISC%7CNSWC_98_LE1&product_id=232402" class="SectionLink" title="NSWC 98 / LE1 (Handbook of Reliability Prediction Procedures for Mechanical Equipment)">NSWC 98 / LE1</a>
			<br/>

			<br/><br/>
		</td></tr>
		</table>
		
		<script type="text/javascript">
		toggleDisplay(document.getElementById(\'theTable\'));
		</script><br/>
			';
		
		DashBoard();
		
		echo '
		<br/><br/>
		'.$_LANG['Now'].', '.date("d M Y H:m:s").'
		<br/>
		<i>'.$_LANG['LastAccessYourAccount'].' '.$_SESSION["LASTACCESS"].' '.$_LANG['FromThisIp'].':'.$_SESSION["UIIP"].'</i>
			</fieldset>
			</td></tr></table>
			 '; 
?>
