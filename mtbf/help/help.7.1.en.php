<?php
$Title = "MTBF Calculation Tutorial";
$Message = "
The parts count method is a technique for developing an estimate or prediction of the average life, the Mean Time Between Failures (MTBF), of an electronic product.  It is a prediction process where by a numerical estimate is made of the ability, with respect to failure; of a design to perform its intended function.
<br><br>
Mean time between failures (MTBF) is the mean (average) time between failures of a system, the reciprocal of the failure rate in the special case when the failure rate is constant. Calculations of MTBF assume that a system is 'renewed', i.e. fixed, after each failure, and then returned to service immediately after failure. A related term, mean distance between failures, with a similar and more intuitive sense, is widely used in transport industries such as railways and trucking. The average time between failing and being returned to service is termed mean down time (MDT).
<br/>
<br/>
<strong>Example 1:</strong><br/>
----------------------------------------------------------------------<br/>
Refference Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Failures<br/>
----------------------------------------------------------------------<br/>
R0001&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;10000/10^6 Hours<br/>
R0002&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;30000/10^6 Hours<br/>
R0003&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;50000/10^6 Hours<br/>
R0004&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;60000/10^6 Hours<br/>
R0005&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;80000/10^6 Hours<br/>
----------------------------------------------------------------------<br/>
MTBF (Estimate)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4.34 Hours<br/>
----------------------------------------------------------------------<br/>
<br/>
<br/>
<strong>Example 2:</strong><br/>
----------------------------------------------------------------------<br/>
Refference Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Failures<br/>
----------------------------------------------------------------------<br/>
R0001&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.5/10^6 Hours<br/>
R0002&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.1/10^6 Hours<br/>
R0003&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.2/10^6 Hours<br/>
R0004&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.1/10^6 Hours<br/>
R0005&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0.1/10^6 Hours<br/>
----------------------------------------------------------------------<br/>
MTBF (Estimate)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1,000,000 Hours<br/>
----------------------------------------------------------------------<br/><br/><br/>
			• MTBF Calculator Manual: <a href='MTBF.Calculator.pdf' class='SectionLink' title='MTBF Calculator Manual'>MTBF Calculator Manual</a><br/>
			• How-To Product-Sharing: <a href='MTBF Calculator | REDBACK-EYES-100S.pdf' class='SectionLink' title='How-To Product-Sharing'> REDBACK-EYES-100S</a> <br/> 
			• How-To Component-Sharing: <a href='MTBF Calculator | LT8410.pdf' class='SectionLink' title='How-To Component-Sharing LT8410'> LT8410</a>,
			<a href='MTBF Calculator | OPR2800.pdf' class='SectionLink' title='How-To Component-Sharing OPR2800'> OPR2800</a>,
			<a href='MTBF Calculator | MAX803L.pdf' class='SectionLink' title='How-To Component-Sharing MAX803L'> MAX803L</a>,
			<a href='MTBF Calculator | KEL1001L.pdf' class='SectionLink' title='How-To Component-Sharing KEL1001L'> KEL1001L</a>,
			<a href='MTBF Calculator | TSL250R.pdf' class='SectionLink' title='How-To Component-Sharing TSL250R'> TSL250R</a><br/>
			• Fault Tree Graphic Analysis: <a href='index.php?Filename=help.1.12.en.php' class='SectionLink' title='Fault Tree Graphic Analysis'>Fault Tree Graphic Analysis</a><br/>
			• Base Protocol of The Space: <a href='http://www.polimore.com/Base Protocol of The Space.pdf' class='SectionLink' title='Base Protocol of The Space'> Base Protocol of The Space prepared by the methods of PFTA analysis</a><br/>
			• Prediction Hand Books: <a href='http://www.techstreet.com/standards/MIL/MIL_HDBK_217F_Change_Notice_1?product_id=1481708' class='SectionLink' title='MIL-HDBK-217F N1 (for Electronics)'>MIL-HDBK-217F N1</a>, 
			<a href='http://www.techstreet.com/standards/MIL/MIL_HDBK_217F_Change_Notice_2?product_id=18296' class='SectionLink' title='MIL-HDBK-217F N2 (for Electronics)'>MIL-HDBK-217F N2</a>,
			<a href='http://www.hq.nasa.gov/office/codeq/doctree/SP2009569.pdf' class='SectionLink' title='NASA Risk and Reliability Analysis'>NASA Risk and Reliability Analysis</a>, 
			<a href='http://www.publicatiereeksgevaarlijkestoffen.nl/publicaties/PGS2.html' class='SectionLink' title='Methods for the Calculation of Physical Effects (for Liquids and Gases)'>Methods for the Calculation of Physical Effects</a>,
			<a href='http://www.techstreet.com/cgi-bin/detail?doc_no=MISC%7CNSWC_98_LE1&product_id=232402' class='SectionLink' title='NSWC 98 / LE1 (Handbook of Reliability Prediction Procedures for Mechanical Equipment)'>NSWC 98 / LE1</a>
			<br/><br/>
";
?>