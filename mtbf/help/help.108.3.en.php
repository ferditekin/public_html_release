<?php
$Title = "Resolver";
$Message = "A resolver is a type of rotary electrical transformer used for measuring degrees of rotation. It is considered an analog device, and has a digital counterpart, the rotary (or pulse) encoder.
<br/><br/>
The most common type of resolver is the brushless transmitter resolver (other types are described at the end). On the outside, this type of resolver may look like a small electrical motor having a stator and rotor. On the inside, the configuration of the wire windings makes it different. The stator portion of the resolver houses three windings: an exciter winding and two two-phase windings (usually labeled 'x' and 'y') (case of a brushless resolver). The exciter winding is located on the top, it is in fact a coil of a turning transformer. This transformer empowers the rotor, thus there is no need for brushes, or no limit to the rotation of the rotor. The two other windings are on the bottom, wound on a lamination. They are configured at 90 degrees from each other. The rotor houses a coil, which is the secondary winding of the turning transformer, and a primary winding in a lamination, exciting the two two-phase windings on the stator.
<br/><br/>
The primary winding of the transformer, fixed to the stator, is excited by a sinusoidal electric current, which by electromagnetic induction induces current to flow though the secondary windings along the stator. The two two-phase windings, fixed at right 90° angles to each other on the stator, produce a sine and cosine feedback current by the same induction process. The relative magnitudes of the two-phase voltages are measured and used to determine the angle of the rotor relative to the stator. Upon one full revolution, the feedback signals repeat their waveforms.
<br/><br/>
This device may also appear in non-brushless type, i.e., only consisting in two stacks of sheets, rotor and stator.
<br/><br/>
Basic resolvers are two-poles resolvers, meaning that the angular information is the mechanical angle of the stator. These devices can deliver the absolute angle position. Other types of resolver are multipole resolvers. They have 2*p number of poles, and thus can deliver p number of cycles in one rotation of the rotor : electrical angle = mechanical angle / p. Some types of resolvers includes the two types, the 2-pole windings is used for absolute position and the multipole windings for accurate position. Two-pole resolvers can reach angular accuracy up to usually about +/-5', whereas multipole resolver can provide better accuracy, up to 10'' for 16-pole resolvers, to even 1'', for instance for 128-pole resolvers.
<br/><br/>
Multipole resolvers may also be used for monitoring multipole electrical motors.
<br/><br/>
This device can be used in any application in which the exact rotation of an object relative to another object is needed, such as in a rotary antenna platform or a robot. In practice, the resolver is usually directly mounted to an electric motor. The resolver feedback signals are usually monitored for multiple revolutions by another device. This allows for geared reduction of assemblies being rotated and improved accuracy from the resolver system.
<br/><br/>
Because the power supplied to the resolvers produce no actual work, the voltages used are usually low (<24 VAC) for all resolvers. Resolvers designed for terrestrial use tend to be driven at 50-60 Hz (mains power frequency), while those for marine or aeronautical use tend to operate at 400 Hz (the frequency of the on-board generator driven by the engines). Control systems tend to use higher frequencies (5 kHz).
<br/><br/>
Other types of resolver includes :
<br/><br/>
- receiver resolvers These resolvers are used in the opposite way of transmitter resolver (type described above). The two diphased windings are energized, the ratio between the sine and the cosine representing the electrical angle. The system turns the rotor to obtain a zero voltage in the rotor winding. At this position, the mechanical angle of the rotor equals the electrical angle applied to the stator.
<br/><br/>
- differential resolvers These types combines two diphased primary windings in one of the stack of sheet, like for the receiver, and two diphased secondary windings in the other. The relation of the electrical angle delivered by the two secondary windings and the other angles is : secondary electrical angle = mechanical angle - primary electrical angle
<br/><br/>
These types were for instance used to calculate trigonometric functions without electronic computer.
<br/><br/>
- a related type is also the transolver, combining a two-phase winding like the resolver and a triphased winding like the synchro.";
?>