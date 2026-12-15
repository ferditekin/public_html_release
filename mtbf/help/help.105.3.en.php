<?php
$Title = "Nonideal Resistor Characteristics";
$Message = "A resistor has a maximum working voltage and current above which the resistance may change (drastically, in some cases) or the resistor may be physically damaged (overheat or burn up, for instance). Although some resistors have specified voltage and current ratings, most are rated with a maximum power which is determined by the physical size. Common power ratings for carbon composition and metal-film resistors are 1/8 watt, 1/4 watt, and 1/2 watt. Metal-film and carbon film resistors are more stable than carbon resistors against temperature changes and age. Larger resistors are able to dissipate more heat because of their larger surface area. Wire-wound and resistors embedded in sand (ceramic) are used when a high power rating is required.
<br/><br/>
Furthermore, all real resistors also introduce some inductance and a small amount of capacitance, which change the dynamic behavior of the resistor from the ideal.
<br/><br/>
Non-ideal characteristics include temperature dependence (when the resistor is not an NTC or PTC type - see below Types of Resistor), as well as inductance and/or capacitance, but it also includes types of noise, and voltage dependence.
<br/><br/>
All resistors will have some degree of voltage dependence. Some types, such as Carbon resistors, suffer from this more than others. Thick film resistors in small package sizes (0402,0603) can also have significant voltage dependence.
<br/><br/>
Most resistor manufacturers will not quote the voltage dependence on any of their resistors. Some will do so on some high voltage types, or on very specialised types that have an exceptionally low voltage dependence (at an exceptionally high cost).
<br/><br/>
Normally, voltage dependence has a negligible effect, but in applications with high voltages, or those with low distortions and wide dynamic ranges, it can be significant.
<br/><br/>
In (professional) audio applications, for instance, THD+N ratio, (Total Harmonic Distortion and Noise ratio), needs to be at levels above 100dB when measured at maximum signal levels (typically 12.4Vrms). In this environment, this non-ideal characteristic can become a problem. For this reason, one will usually see metal film (axial or MELF) resistors, wirewound, or thin film resistors, used in such applications.
<br/><br/>
Note that sometimes the voltage dependence of a resistor is deliberately used in an audio application to give an effect that is 'pleasing to the ear'. Valve amplifiers typically used carbon resistors, whose voltage dependence is approximately square law. The valves also have a square law grid voltage dependence and this gave 'valve amplifiers' the tone that many audio buffs enjoy. Remember that a musical chord consists of even order harmonics.
<br/><br/>
All resistors must have thermal noise, which is equal to: Vt = SQRT(4kTBR); where k is Boltmann's constant, T is the temperature in Kelvin, B is the frequency bandwidth over which one is measuring the noise, and R is the resistance. Such thermal noise is a simple consequence of thermodynamics, and isn't a 'non-ideal characteristic'.
<br/><br/>
On the other hand two other types of noise can be, or are associated with resistors, and these noise sources do form non-ideal characteristics.
<br/><br/>
These noise sources are usually referred to as Contact noise and Shot Noise.
<br/><br/>
Contact noise is dependent on both current and the resistor's shape and size.
<br/><br/>
Contact noise has a 1/f frequency characteristic.
<br/><br/>
Contact noise (also called flicker noise, excess noise, low frequency noise, or 1/f noise) is usually explained as being the result of dynamic variations in conductivity, due to imperfect contact between two (or more) materials.
<br/><br/>
Contact noise is particulary bad in carbon resistors because these resistors are made up of many tiny particles that are moulded together. Thick film resistors are also made by the fusion of finely sintered glass and this is the explanation for the Contact Noise from these resistors (usually significantly less than for carbon composition resistors).
<br/><br/>
Contact noise can be significant in metal oxide, and some metal film resistors as well, but wirewound resistors, by contrast, generally have negligible contact noise.";
?>