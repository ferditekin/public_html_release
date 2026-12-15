<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

	global $template;
?>
<table align="center" width="100%" class="FormWhite">
          <tr>
            <td valign="top">
              <fieldset>
              <legend><strong><img title="MTBF CALCULATOR FEATURES" src="<?php print $template; ?>polimore.24x24.gif" width="24" height="24" alt="MTBF CALCULATOR FEATURES" align="absmiddle"/>
              <font color="#F83D12" size="2">MTBF CALCULATOR FEATURES</font></strong></legend>
              <table border="0" align="center">
                <tr>
                  <td valign="top"> <fieldset>
                <legend><strong>1. CALCULATIONS</strong></legend>
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.1 <strong>MTBF Calculation of System/Product</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.2 <strong>MTBF Calculation of Components</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.3 <strong>MTBF Calculation of Fault Tree</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.4 <strong>MTBF Calculation of Event Tree</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.5 <strong>MTBF Calculation of RDB</strong> <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.6 <strong>FIT (Failure in Time) Calculation</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.7 <strong>COST (System Overall Cost) Calculation</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.8 <strong>MTBF Calculation of Sub-Nodes</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.9 <strong>Polimore Fault Tree Analysis</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.10 <strong>Polimore Event Tree Analysis</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.11 <strong>Polimore RDB Analysis</strong> <br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" />1.12 <strong>Hybrid MTBF Calculation</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    </fieldset>
                    <fieldset>
                    <legend><strong>2. SYSTEM (PRODUCT) TREE</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.1 <strong>Tree Management</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.2 <strong>Tree Structure</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.3 <strong>Tree View</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />2.4 <strong>Tree to Component/Product</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset>
                    <fieldset>
                    <legend><strong>3. COMPONENTS</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.1 <strong>Component Management</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.2 <strong>Component Creation</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                	<img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.3 <strong>Component Sharing Management</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />3.4 <strong>Component Sharing</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset>
                    <fieldset>
                    <legend><strong>4. REGISTRATION</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.1 <strong>Sign Up</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.2 <strong>Forgot Password</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.3 <strong>Share</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />4.4 <strong>Change Information</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset>
                    <fieldset>
                    <legend><strong>6. FORUM</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />6.1 <strong>Discussion Forum</strong>
                    </fieldset>
                    <fieldset>
                    <legend><strong>8. SUPPORT</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />8.1 <strong>Support Center</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset>
                    <fieldset>
                    <legend><strong>9. SECURITY</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />9.1 <strong>Special Online Security</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset></td>
                  <td valign="top"> <fieldset>
                    <legend><strong>5. STYLE</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.1 <strong>Style Management</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />5.2 <strong>Language Management</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.1 <strong><img src="<?php print $template; ?>en.gif" width="16" height="11" align="absmiddle" />
                    English</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.2 <strong><img src="<?php print $template; ?>us.gif" width="16" height="11" align="absmiddle" />
                    English U.S.</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.3 <strong><img src="<?php print $template; ?>tr.gif" width="16" height="11" align="absmiddle" />
                    Turkish</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.4 <strong><img src="<?php print $template; ?>de.gif" width="16" height="11" align="absmiddle" />
                    German</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.5 <strong><img src="<?php print $template; ?>it.gif" width="16" height="11" align="absmiddle" />
                    Italian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.6 <strong><img src="<?php print $template; ?>fr.gif" width="16" height="11" align="absmiddle" />
                    French</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.7 <strong><img src="<?php print $template; ?>es.gif" width="16" height="11" align="absmiddle" />
                    Spanish</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.8 <strong><img src="<?php print $template; ?>jp.gif" width="16" height="11" align="absmiddle" />
                    Japanese</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.9 <strong><img src="<?php print $template; ?>no.gif" width="16" height="11" align="absmiddle" />
                    Norwegian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.10 <strong><img src="<?php print $template; ?>cn.gif" width="16" height="11" align="absmiddle" />
                    Chinese</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.11 <strong><img src="<?php print $template; ?>ru.gif" width="16" height="11" align="absmiddle" />
                    Russian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.12 <strong><img src="<?php print $template; ?>pt.gif" width="16" height="11" align="absmiddle" />
                    Portuguese</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.13 <strong><img src="<?php print $template; ?>in.gif" width="16" height="11" align="absmiddle" />
                    Indian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.14 <strong><img src="<?php print $template; ?>tw.gif" width="16" height="11" align="absmiddle" />
                    Taiwanese</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.15 <strong><img src="<?php print $template; ?>bg.gif" width="16" height="11" align="absmiddle" />
                    Bulgarian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.16 <strong><img src="<?php print $template; ?>fi.gif" width="16" height="11" align="absmiddle" />
                    Finnish</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.17 <strong><img src="<?php print $template; ?>hu.gif" width="16" height="11" align="absmiddle" />
                    Hungarian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.18 <strong><img src="<?php print $template; ?>mk.gif" width="16" height="11" align="absmiddle" />
                    Macedonian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.19 <strong><img src="<?php print $template; ?>ie.gif" width="16" height="11" align="absmiddle" />
                    Irish</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.20 <strong><img src="<?php print $template; ?>ua.gif" width="16" height="11" align="absmiddle" />
                    Ukrainian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.21 <strong><img src="<?php print $template; ?>gr.gif" width="16" height="11" align="absmiddle" />
                    Greek</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.22 <strong><img src="<?php print $template; ?>hr.gif" width="16" height="11" align="absmiddle" />
                    Croatian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.23 <strong><img src="<?php print $template; ?>ee.gif" width="16" height="11" align="absmiddle" />
                    Estonian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.24 <strong><img src="<?php print $template; ?>ro.gif" width="16" height="11" align="absmiddle" />
                    Romanian</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.25 <strong><img src="<?php print $template; ?>se.gif" width="16" height="11" align="absmiddle" />
                    Swedish</strong><br />
                    <img src="<?php print $template; ?>blank.gif" width="20" height="1" />5.2.26 <strong><img src="<?php print $template; ?>cz.gif" width="16" height="11" align="absmiddle" />
                    Czech</strong>
                    </fieldset>
                    <fieldset>
                    <legend><strong>7. HELP</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.1 <strong>MTBF Calculator Manual</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.2 <strong>MTBF Help</strong>(<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />7.3 <strong>Theoretical Help</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset>
                    <fieldset>
                    <legend><strong>10. ADDITIONAL</strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.1 <strong>Error Troubleshooter</strong>(<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.2 <strong>Dashboard</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.3 <strong>Enterprise Live Print</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.4 <strong>Special RSS</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.5 <strong>Internal Messaging (with feedback reports)</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.6 <strong>Tree Graphic Analysis</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.7 <strong>Fault Tree Graphic Analysis</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)<br/>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" />10.8 <strong>Eventboard</strong> (<img src="<?php print $template; ?>16-em-check.gif" width="16" height="16" align="absmiddle" />~Finish)
                    </fieldset></td>
                </tr>
                <tr>
                  <td colspan="2" class='copyright'>
                  <fieldset><legend>MTBF Calculator (Business)</legend>
                   <a href="MTBF%20Calculator%20(Business).pdf" class='table_a_ttext1lb' title='MTBF Calculator (Business)'>Enterprise unlimited installation is avaliable for the technical work teams (30-500). Send request for on-demand about MTBF Calculator (Business) information.</a>
                   </fieldset>
                  </td>
                </tr>
                <tr>
                  <td colspan="2" valign="middle">
                    <fieldset>
                    <legend><strong><font color="#F83D12">11. INFO / CONTACT</font></strong></legend>
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><font color="#F83D12"><strong>Project:</strong></font>
                    MTBF Calculator (Reliability Calculation System)<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><font color="#F83D12"><strong>Project
                    Manager:</strong></font> Ferdi Tekin, Computer Engineer, 2003 B.Sc, 2008 M.Sc.<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><font color="#F83D12"><strong>Purpose:</strong></font>
                    MTBF Calculation System<br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><font color="#F83D12"><strong>MTBF:</strong></font>
                    Mean time between failures (MTBF) is the mean (average) time
                    between failures of a system, the reciprocal of the failure
                    rate in the special case when the failure rate is constant.
                    Calculations of MTBF assume that a system is &quot;renewed&quot;,
                    i.e. fixed, after each failure, and then returned to service
                    immediately after failure. A related term, mean distance between
                    failures, with a similar and more intuitive sense, is widely
                    used in transport industries such as railways and trucking.
                    The average time between failing and being returned to service
                    is termed mean down time (MDT).<br />
                    <hr />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><strong><font color="#F83D12">Bilgi:</font> 
                <font color="#000000"> &nbsp;&nbsp;i&nbsp; n <img src="<?php print $template; ?>blank.gif" width="1" height="1" />f &nbsp;o &nbsp;<code> <img src="<?php print $template; ?>blank.gif" width="1" height="1" />@&nbsp;</code> p<img src="<?php print $template; ?>blank.gif" width="1" height="1" />&nbsp; o &nbsp; l i<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> m &nbsp;o r e &nbsp;<code>. </code> c &nbsp; o <img src="<?php print $template; ?>blank.gif" width="1" height="1" />m </font></strong><br />
                <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><strong><font color="#F83D12">Destek:</font> 
                <font color="#000000"> &nbsp;&nbsp;s &nbsp;u p&nbsp; p<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> o&nbsp; r <img src="<?php print $template; ?>blank.gif" width="1" height="1" />t <code>&nbsp;@ </code> &nbsp;p o l &nbsp; i<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> m o&nbsp; r e &nbsp;<code> &nbsp;. <img src="<?php print $template; ?>blank.gif" width="1" height="1" /></code> c&nbsp; o &nbsp;m </font>
                    <br />
                    <img src="<?php print $template; ?>blank.gif" width="10" height="1" /><strong><font color="#F83D12">Project
                    Manager:</font></strong> <font color="#000000"> f <img src="<?php print $template; ?>blank.gif" width="1" height="1" />e &nbsp;r<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> d i t<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> e&nbsp; k &nbsp;i n <code>&nbsp;@ &nbsp;<img src="<?php print $template; ?>blank.gif" width="1" height="1" /></code> &nbsp;p o<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> l &nbsp; i<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> m<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> o&nbsp; r e &nbsp;<code> &nbsp;. </code> c&nbsp; o<img src="<?php print $template; ?>blank.gif" width="1" height="1" /> &nbsp;m </font></strong>
                    </fieldset>

				  </td>
              </table>
              </fieldset></td>
          <tr>
        </table>
