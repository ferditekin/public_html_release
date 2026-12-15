<?php
global $template;
$Title = "MTBF Calculator Short Guide";
$Message = "
      <ol>
        <li>First, create model of system tree.
          <ol>
            <li>Open system tree management tool.<br>
              <a href='".$template."guide/Mtbf.Guide.01.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.01.gif' border='0'></a></li>
            <li>Enter system tree name <strong><code>TestBoard</code></strong>,
then
click add a new tree button.<br>
              <a href='".$template."guide/Mtbf.Guide.02.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.02.gif' border='0'></a>
            </li>
            <li>Select <strong><code>TestBoard</code></strong>,
then click select system tree button.
              <br>
              <a href='".$template."guide/Mtbf.Guide.03.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.03.gif' border='0'></a>
            </li>
            <li>Select root for node <strong><code>TestBoard</code></strong>,
Enter new node name <strong><code>Power</code></strong>,
              <strong><code>Cpu</code></strong>,
and <strong><code>Board</code></strong>
then click add a new node button.<br>
              <a href='".$template."guide/Mtbf.Guide.04.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.04.gif' border='0'></a><a
 href='".$template."guide/Mtbf.Guide.05.gif' target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.05.gif' border='0'></a><a
 href='".$template."guide/Mtbf.Guide.06.gif' target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.06.gif' border='0'></a>
            </li>
            <li>System tree is ready to use. To see tree
structure
from System Tree View -&gt; Tree Structure -&gt; <strong><code>TestBoard</code></strong><br>
              <a href='".$template."guide/Mtbf.Guide.07.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.07.gif' border='0'></a><a
 href='".$template."guide/Mtbf.Guide.08.gif' target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.08.gif' border='0'></a>
            </li>
          </ol>
        </li>
        <li>Second, calculate failure rate of component.
          <ol>
            <li>Open 9. Resistor section from section menu, then
open 9.1 Resistors part.<br>
              <a href='".$template."guide/Mtbf.Guide.09.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.09.gif' border='0'></a><a
 href='".$template."guide/Mtbf.Guide.10.gif' target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.10.gif' border='0'></a>
            </li>
            <li>Enter resistor parameters, then click CALCULATE
button.<br>
              <a href='".$template."guide/Mtbf.Guide.11.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.11.gif' border='0'></a>
            </li>
            <li>Component calculation is finished.<br>
              <a href='".$template."guide/Mtbf.Guide.12.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.12.gif' border='0'></a>
            </li>
          </ol>
        </li>
        <li>Third, entegration of component and system tree.
          <ol>
            <li>Calculation side shows failure rate of component.<br>
              <a href='".$template."guide/Mtbf.Guide.12.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.12.gif' border='0'></a>
            </li>
            <li>In Calculation, select system tree <strong><code>TestBoard</code></strong>,
tree nodes <strong><code>Board</code></strong>,
and enter component reference name <strong><code>R0001</code></strong>,
then click add the result to the
system.<br>
              <a href='".$template."guide/Mtbf.Guide.13.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.13.gif' border='0'></a>
            </li>
            <li>Component and system tree entegration is finished.</li>
          </ol>
        </li>
        <li>Fourth, show mtbf value of <strong><code>TestBoard</code></strong>
system.
          <ol>
            <li>Open system tree view tool.<br>
              <a href='".$template."guide/Mtbf.Guide.14.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.14.gif' border='0'></a>
            </li>
            <li>Open tree components of <strong><code>TestBoard</code></strong>.<br>
              <a href='".$template."guide/Mtbf.Guide.15.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.15.gif' border='0'></a>
            </li>
            <li>MTBF of <strong><code>TestBoard</code></strong>
system
is below the list.<br>
              <a href='".$template."guide/Mtbf.Guide.16.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.16.gif' border='0'></a>
            </li>
            <li>Last value of MTBF of <strong><code>TestBoard</code></strong>
system is shown in system trees table.<br>
              <a href='".$template."guide/Mtbf.Guide.17.gif'
 target='_blank'><img
 src='".$template."guide/Mtbf.Guide.Thumb.17.gif' border='0'></a>
            </li>
          </ol>
        </li>
      </ol>";
?>