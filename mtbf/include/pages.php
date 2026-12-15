<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://mtbf.polimore.com/'; </script>");

$WEB["en"][0]["Name"] = "MTBF Calculator";
$WEB["en"][0]["Title"] = "MTBF Calculator";
$WEB["en"][0]["Root"] = 0;
$WEB["en"][0]["Node"] = 0;
$WEB["en"][0]["Type"] = "Page";
$WEB["en"][0]["Order"] = 1;
$WEB["en"][0]["Icon"] = "";
$WEB["en"][0]["Text"][0] = "MTBF Calculator main page is here.";
$WEB["en"][0]["Text"][1] = "MTBF Calculator main page is here.";

$WEB["en"][1]["Name"] = "Electronic";
$WEB["en"][1]["Title"] = "Electronic";
$WEB["en"][1]["Root"] = 0;
$WEB["en"][1]["Node"] = 1;
$WEB["en"][1]["Order"] = 1;
$WEB["en"][1]["Type"] = "Page";
$WEB["en"][1]["Icon"] = "calculator.gif";
$WEB["en"][1]["Text"][0] = "Electronic main page is here.";
$WEB["en"][1]["Text"][1] = "Electronic main page is here.";

$WEB["en"][5]["Name"] = "Mechanic";
$WEB["en"][5]["Title"] = "Mechanic";
$WEB["en"][5]["Root"] = 0;
$WEB["en"][5]["Node"] = 5;
$WEB["en"][5]["Order"] = 2;
$WEB["en"][5]["Type"] = "Page";
$WEB["en"][5]["Icon"] = "calculator.gif";
$WEB["en"][5]["Text"][0] = "Mechanic main page is here.";
$WEB["en"][5]["Text"][1] = "Mechanic main page is here.";

$WEB["en"][6]["Name"] = "Organic";
$WEB["en"][6]["Title"] = "Organic";
$WEB["en"][6]["Root"] = 0;
$WEB["en"][6]["Node"] = 6;
$WEB["en"][6]["Order"] = 3;
$WEB["en"][6]["Type"] = "Page";
$WEB["en"][6]["Icon"] = "calculator.gif";
$WEB["en"][6]["Text"][0] = "Organic main page is here.";
$WEB["en"][6]["Text"][1] = "Organic main page is here.";

$WEB["en"][7]["Name"] = "Chemical";
$WEB["en"][7]["Title"] = "Chemical";
$WEB["en"][7]["Root"] = 0;
$WEB["en"][7]["Node"] = 7;
$WEB["en"][7]["Order"] = 4;
$WEB["en"][7]["Type"] = "Page";
$WEB["en"][7]["Icon"] = "calculator.gif";
$WEB["en"][7]["Text"][0] = "Chemical main page is here.";
$WEB["en"][7]["Text"][1] = "Chemical main page is here.";

$WEB["en"][8]["Name"] = "Solid";
$WEB["en"][8]["Title"] = "Solid";
$WEB["en"][8]["Root"] = 0;
$WEB["en"][8]["Node"] = 8;
$WEB["en"][8]["Order"] = 5;
$WEB["en"][8]["Type"] = "Page";
$WEB["en"][8]["Icon"] = "calculator.gif";
$WEB["en"][8]["Text"][0] = "Solid main page is here.";
$WEB["en"][8]["Text"][1] = "Solid main page is here.";

$WEB["en"][9]["Name"] = "Liquid";
$WEB["en"][9]["Title"] = "Liquid";
$WEB["en"][9]["Root"] = 0;
$WEB["en"][9]["Node"] = 9;
$WEB["en"][9]["Order"] = 6;
$WEB["en"][9]["Type"] = "Page";
$WEB["en"][9]["Icon"] = "calculator.gif";
$WEB["en"][9]["Text"][0] = "Liquid main page is here.";
$WEB["en"][9]["Text"][1] = "Liquid main page is here.";

$WEB["en"][101]["Name"] = "Microcircuits";
$WEB["en"][101]["Title"] = "Microcircuits";
$WEB["en"][101]["Root"] = 1;
$WEB["en"][101]["Node"] = 101;
$WEB["en"][101]["Order"] = 1;
$WEB["en"][101]["Type"] = "Page";
$WEB["en"][101]["Icon"] = "menu.1.gif";
$WEB["en"][101]["Text"][0] = "Microcircuits main page is here.";
$WEB["en"][101]["Text"][1] = "Microcircuits main page is here.";

$WEB["en"][10101]["Name"] = "Gate/Logic Arrays and Microprocessors";
$WEB["en"][10101]["Title"] = "Gate/Logic Arrays and Microprocessors";
$WEB["en"][10101]["Root"] = 101;
$WEB["en"][10101]["Node"] = 10101;
$WEB["en"][10101]["Order"] = 1;
$WEB["en"][10101]["Type"] = "Form";
$WEB["en"][10101]["Icon"] = "menu.3.gif";
$WEB["en"][10101]["Text"][0] = "Gate/Logic Arrays and Microprocessors main page is here.";
$WEB["en"][10101]["Text"][1] = "Gate/Logic Arrays and Microprocessors main page is here.";

$WEB["en"][10102]["Name"] = "Memories";
$WEB["en"][10102]["Title"] = "Memories";
$WEB["en"][10102]["Root"] = 101;
$WEB["en"][10102]["Node"] = 10102;
$WEB["en"][10102]["Order"] = 2;
$WEB["en"][10102]["Type"] = "Form";
$WEB["en"][10102]["Icon"] = "menu.3.gif";
$WEB["en"][10102]["Text"][0] = "Memories main page is here.";
$WEB["en"][10102]["Text"][1] = 'Memories main page is here.';

$WEB["en"][10103]["Name"] = "VHSIC/VHSIC Like";
$WEB["en"][10103]["Title"] = "VHSIC/VHSIC Like";
$WEB["en"][10103]["Root"] = 101;
$WEB["en"][10103]["Node"] = 10103;
$WEB["en"][10103]["Order"] = 3;
$WEB["en"][10103]["Type"] = "Form";
$WEB["en"][10103]["Icon"] = "menu.3.gif";
$WEB["en"][10103]["Text"][0] = "VHSIC/VHSIC Like main page is here.";
$WEB["en"][10103]["Text"][1] = "VHSIC/VHSIC Like main page is here.";

$WEB["en"][10104]["Name"] = "GaAs MMIC and Digital Devices";
$WEB["en"][10104]["Title"] = "GaAs MMIC and Digital Devices";
$WEB["en"][10104]["Root"] = 101;
$WEB["en"][10104]["Node"] = 10104;
$WEB["en"][10104]["Order"] = 4;
$WEB["en"][10104]["Type"] = "Form";
$WEB["en"][10104]["Icon"] = "menu.3.gif";
$WEB["en"][10104]["Text"][0] = "GaAs MMIC and Digital Devices main page is here.";
$WEB["en"][10104]["Text"][1] = "GaAs MMIC and Digital Devices main page is here.";

$WEB["en"][10105]["Name"] = "Hybrids";
$WEB["en"][10105]["Title"] = "Hybrids";
$WEB["en"][10105]["Root"] = 101;
$WEB["en"][10105]["Node"] = 10105;
$WEB["en"][10105]["Order"] = 5;
$WEB["en"][10105]["Type"] = "Form";
$WEB["en"][10105]["Icon"] = "menu.3.gif";
$WEB["en"][10105]["Text"][0] = "Hybrids main page is here.";
$WEB["en"][10105]["Text"][1] = "Hybrids main page is here.";

$WEB["en"][10106]["Name"] = "SAW Devices";
$WEB["en"][10106]["Title"] = "SAW Devices";
$WEB["en"][10106]["Root"] = 101;
$WEB["en"][10106]["Node"] = 10106;
$WEB["en"][10106]["Order"] = 6;
$WEB["en"][10106]["Type"] = "Form";
$WEB["en"][10106]["Icon"] = "menu.3.gif";
$WEB["en"][10106]["Text"][0] = "SAW Devices main page is here.";
$WEB["en"][10106]["Text"][1] = "SAW Devices main page is here.";

$WEB["en"][10107]["Name"] = "Magnetic Bubble Memories";
$WEB["en"][10107]["Title"] = "Magnetic Bubble Memories";
$WEB["en"][10107]["Root"] = 101;
$WEB["en"][10107]["Node"] = 10107;
$WEB["en"][10107]["Order"] = 7;
$WEB["en"][10107]["Type"] = "Form";
$WEB["en"][10107]["Icon"] = "menu.3.gif";
$WEB["en"][10107]["Text"][0] = "Magnetic Bubble Memories main page is here.";
$WEB["en"][10107]["Text"][1] = "Magnetic Bubble Memories main page is here.";

$WEB["en"][10108]["Name"] = "Create Microcircuits";
$WEB["en"][10108]["Title"] = "Create Microcircuits";
$WEB["en"][10108]["Root"] = 101;
$WEB["en"][10108]["Node"] = 10108;
$WEB["en"][10108]["Order"] = 8;
$WEB["en"][10108]["Type"] = "Form";
$WEB["en"][10108]["Icon"] = "menu.5.gif";
$WEB["en"][10108]["Text"][0] = "Create Microcircuits main page is here.";
$WEB["en"][10108]["Text"][1] = "Create Microcircuits main page is here.";

$WEB["en"][10109]["Name"] = "Microcircuits List";
$WEB["en"][10109]["Title"] = "Microcircuits List";
$WEB["en"][10109]["Root"] = 101;
$WEB["en"][10109]["Node"] = 10109;
$WEB["en"][10109]["Order"] = 9;
$WEB["en"][10109]["Type"] = "Form";
$WEB["en"][10109]["Icon"] = "menu.6.gif";
$WEB["en"][10109]["Text"][0] = "Microcircuits List main page is here.";
$WEB["en"][10109]["Text"][1] = "Microcircuits List main page is here.";

$WEB["en"][10110]["Name"] = "My Microcircuits";
$WEB["en"][10110]["Title"] = "My Microcircuits";
$WEB["en"][10110]["Root"] = 101;
$WEB["en"][10110]["Node"] = 10110;
$WEB["en"][10110]["Order"] = 10;
$WEB["en"][10110]["Type"] = "Form";
$WEB["en"][10110]["Icon"] = "menu.4.gif";
$WEB["en"][10110]["Text"][0] = "My Microcircuits main page is here.";
$WEB["en"][10110]["Text"][1] = "My Microcircuits main page is here.";

$WEB["en"][10111]["Name"] = "Other Microcircuits";
$WEB["en"][10111]["Title"] = "Other Microcircuits";
$WEB["en"][10111]["Root"] = 101;
$WEB["en"][10111]["Node"] = 10111;
$WEB["en"][10111]["Order"] = 11;
$WEB["en"][10111]["Type"] = "Form";
$WEB["en"][10111]["Icon"] = "menu.4.gif";
$WEB["en"][10111]["Text"][0] = "Other Microcircuits main page is here.";
$WEB["en"][10111]["Text"][1] = "Other Microcircuits main page is here.";

$WEB["en"][102]["Name"] = "Discrete Semiconductors";
$WEB["en"][102]["Title"] = "Discrete Semiconductors";
$WEB["en"][102]["Root"] = 1;
$WEB["en"][102]["Node"] = 102;
$WEB["en"][102]["Order"] = 2;
$WEB["en"][102]["Type"] = "Page";
$WEB["en"][102]["Icon"] = "menu.1.gif";
$WEB["en"][102]["Text"][0] = "Discrete Semiconductors main page is here.";
$WEB["en"][102]["Text"][1] = "Discrete Semiconductors main page is here.";

$WEB["en"][10201]["Name"] = "Diodes, Low Frequency";
$WEB["en"][10201]["Title"] = "Diodes, Low Frequency";
$WEB["en"][10201]["Root"] = 102;
$WEB["en"][10201]["Node"] = 10201;
$WEB["en"][10201]["Order"] = 1;
$WEB["en"][10201]["Type"] = "Page";
$WEB["en"][10201]["Icon"] = "menu.3.gif";
$WEB["en"][10201]["Text"][0] = "Diodes, Low Frequency main page is here.";
$WEB["en"][10201]["Text"][1] = "Diodes, Low Frequency main page is here.";

$WEB["en"][10202]["Name"] = "Diodes, High Frequency (Microwave, RF)";
$WEB["en"][10202]["Title"] = "Diodes, High Frequency (Microwave, RF)";
$WEB["en"][10202]["Root"] = 102;
$WEB["en"][10202]["Node"] = 10202;
$WEB["en"][10202]["Order"] = 2;
$WEB["en"][10202]["Type"] = "Page";
$WEB["en"][10202]["Icon"] = "menu.3.gif";
$WEB["en"][10202]["Text"][0] = "Diodes, High Frequency (Microwave, RF) main page is here.";
$WEB["en"][10202]["Text"][1] = "Diodes, High Frequency (Microwave, RF) main page is here.";

$WEB["en"][10203]["Name"] = "Transistors, Low Frequency, Bipolar (Microwave, RF)";
$WEB["en"][10203]["Title"] = "Transistors, Low Frequency, Bipolar (Microwave, RF)";
$WEB["en"][10203]["Root"] = 102;
$WEB["en"][10203]["Node"] = 10203;
$WEB["en"][10203]["Order"] = 3;
$WEB["en"][10203]["Type"] = "Page";
$WEB["en"][10203]["Icon"] = "menu.3.gif";
$WEB["en"][10203]["Text"][0] = "Transistors, Low Frequency, Bipolar (Microwave, RF) main page is here.";
$WEB["en"][10203]["Text"][1] = "Transistors, Low Frequency, Bipolar (Microwave, RF) main page is here.";

$WEB["en"][10204]["Name"] = "Transistors, Low Frequency, SI FET";
$WEB["en"][10204]["Title"] = "Transistors, Low Frequency, SI FET";
$WEB["en"][10204]["Root"] = 102;
$WEB["en"][10204]["Node"] = 10204;
$WEB["en"][10204]["Order"] = 4;
$WEB["en"][10204]["Type"] = "Page";
$WEB["en"][10204]["Icon"] = "menu.3.gif";
$WEB["en"][10204]["Text"][0] = "Transistors, Low Frequency, SI FET main page is here.";
$WEB["en"][10204]["Text"][1] = "Transistors, Low Frequency, SI FET main page is here.";

$WEB["en"][10205]["Name"] = "Transistors, Unijunction";
$WEB["en"][10205]["Title"] = "Transistors, Unijunction";
$WEB["en"][10205]["Root"] = 102;
$WEB["en"][10205]["Node"] = 10205;
$WEB["en"][10205]["Order"] = 5;
$WEB["en"][10205]["Type"] = "Page";
$WEB["en"][10205]["Icon"] = "menu.3.gif";
$WEB["en"][10205]["Text"][0] = "Transistors, Unijunction main page is here.";
$WEB["en"][10205]["Text"][1] = "Transistors, Unijunction main page is here.";

$WEB["en"][10206]["Name"] = "Transistors, Low Noise, High Frequency, Bipolar";
$WEB["en"][10206]["Title"] = "Transistors, Low Noise, High Frequency, Bipolar";
$WEB["en"][10206]["Root"] = 102;
$WEB["en"][10206]["Node"] = 10206;
$WEB["en"][10206]["Order"] = 6;
$WEB["en"][10206]["Type"] = "Page";
$WEB["en"][10206]["Icon"] = "menu.3.gif";
$WEB["en"][10206]["Text"][0] = "Transistors, Low Noise, High Frequency, Bipolar main page is here.";
$WEB["en"][10206]["Text"][1] = "Transistors, Low Noise, High Frequency, Bipolar main page is here.";

$WEB["en"][10207]["Name"] = "Transistors, High Power, High Frequency, Bipolar";
$WEB["en"][10207]["Title"] = "Transistors, High Power, High Frequency, Bipolar";
$WEB["en"][10207]["Root"] = 102;
$WEB["en"][10207]["Node"] = 10207;
$WEB["en"][10207]["Order"] = 7;
$WEB["en"][10207]["Type"] = "Page";
$WEB["en"][10207]["Icon"] = "menu.3.gif";
$WEB["en"][10207]["Text"][0] = "Transistors, High Power, High Frequency, Bipolar main page is here.";
$WEB["en"][10207]["Text"][1] = "Transistors, High Power, High Frequency, Bipolar main page is here.";

$WEB["en"][10208]["Name"] = "Transistors, High Frequency, GaAs FET";
$WEB["en"][10208]["Title"] = "Transistors, High Frequency, GaAs FET";
$WEB["en"][10208]["Root"] = 102;
$WEB["en"][10208]["Node"] = 10208;
$WEB["en"][10208]["Order"] = 8;
$WEB["en"][10208]["Type"] = "Page";
$WEB["en"][10208]["Icon"] = "menu.3.gif";
$WEB["en"][10208]["Text"][0] = "Transistors, High Frequency, GaAs FET main page is here.";
$WEB["en"][10208]["Text"][1] = "Transistors, High Frequency, GaAs FET main page is here.";

$WEB["en"][10209]["Name"] = "Transistors, High Frequency, SI FET";
$WEB["en"][10209]["Title"] = "Transistors, High Frequency, SI FET";
$WEB["en"][10209]["Root"] = 102;
$WEB["en"][10209]["Node"] = 10209;
$WEB["en"][10209]["Order"] = 9;
$WEB["en"][10209]["Type"] = "Page";
$WEB["en"][10209]["Icon"] = "menu.3.gif";
$WEB["en"][10209]["Text"][0] = "Transistors, High Frequency, SI FET main page is here.";
$WEB["en"][10209]["Text"][1] = "Transistors, High Frequency, SI FET main page is here.";

$WEB["en"][10210]["Name"] = "Thyristors and SCRs";
$WEB["en"][10210]["Title"] = "Thyristors and SCRs";
$WEB["en"][10210]["Root"] = 102;
$WEB["en"][10210]["Node"] = 10210;
$WEB["en"][10210]["Order"] = 10;
$WEB["en"][10210]["Type"] = "Page";
$WEB["en"][10210]["Icon"] = "menu.3.gif";
$WEB["en"][10210]["Text"][0] = "Thyristors and SCRs main page is here.";
$WEB["en"][10210]["Text"][1] = "Thyristors and SCRs main page is here.";

$WEB["en"][10211]["Name"] = "Optoelectronics, Detectors, Isolators, Emitters";
$WEB["en"][10211]["Title"] = "Optoelectronics, Detectors, Isolators, Emitters";
$WEB["en"][10211]["Root"] = 102;
$WEB["en"][10211]["Node"] = 10211;
$WEB["en"][10211]["Order"] = 11;
$WEB["en"][10211]["Type"] = "Page";
$WEB["en"][10211]["Icon"] = "menu.3.gif";
$WEB["en"][10211]["Text"][0] = "Optoelectronics, Detectors, Isolators, Emitters main page is here.";
$WEB["en"][10211]["Text"][1] = "Optoelectronics, Detectors, Isolators, Emitters main page is here.";

$WEB["en"][10212]["Name"] = "Optoelectronics, Alphanumeric Displays";
$WEB["en"][10212]["Title"] = "Optoelectronics, Alphanumeric Displays";
$WEB["en"][10212]["Root"] = 102;
$WEB["en"][10212]["Node"] = 10212;
$WEB["en"][10212]["Order"] = 12;
$WEB["en"][10212]["Type"] = "Page";
$WEB["en"][10212]["Icon"] = "menu.3.gif";
$WEB["en"][10212]["Text"][0] = "Optoelectronics, Alphanumeric Displays main page is here.";
$WEB["en"][10212]["Text"][1] = "Optoelectronics, Alphanumeric Displays main page is here.";

$WEB["en"][10213]["Name"] = "Optoelectronics, Laser Diode";
$WEB["en"][10213]["Title"] = "Optoelectronics, Laser Diode";
$WEB["en"][10213]["Root"] = 102;
$WEB["en"][10213]["Node"] = 10213;
$WEB["en"][10213]["Order"] = 13;
$WEB["en"][10213]["Type"] = "Page";
$WEB["en"][10213]["Icon"] = "menu.3.gif";
$WEB["en"][10213]["Text"][0] = "Optoelectronics, Laser Diode main page is here.";
$WEB["en"][10213]["Text"][1] = "Optoelectronics, Laser Diode main page is here.";

$WEB["en"][10214]["Name"] = "Create Discrete Semiconductors";
$WEB["en"][10214]["Title"] = "Create Discrete Semiconductors";
$WEB["en"][10214]["Root"] = 102;
$WEB["en"][10214]["Node"] = 10214;
$WEB["en"][10214]["Order"] = 14;
$WEB["en"][10214]["Type"] = "Page";
$WEB["en"][10214]["Icon"] = "menu.5.gif";
$WEB["en"][10214]["Text"][0] = "Create Discrete Semiconductors main page is here.";
$WEB["en"][10214]["Text"][1] = "Create Discrete Semiconductors main page is here.";

$WEB["en"][10215]["Name"] = "Discrete Semiconductors List";
$WEB["en"][10215]["Title"] = "Discrete Semiconductors List";
$WEB["en"][10215]["Root"] = 102;
$WEB["en"][10215]["Node"] = 10215;
$WEB["en"][10215]["Order"] = 15;
$WEB["en"][10215]["Type"] = "Page";
$WEB["en"][10215]["Icon"] = "menu.6.gif";
$WEB["en"][10215]["Text"][0] = "Other Microcircuits main page is here.";
$WEB["en"][10215]["Text"][1] = "Other Microcircuits main page is here.";

$WEB["en"][10216]["Name"] = "My Discrete Semiconductors";
$WEB["en"][10216]["Title"] = "My Discrete Semiconductors";
$WEB["en"][10216]["Root"] = 102;
$WEB["en"][10216]["Node"] = 10216;
$WEB["en"][10216]["Order"] = 16;
$WEB["en"][10216]["Type"] = "Page";
$WEB["en"][10216]["Icon"] = "menu.4.gif";
$WEB["en"][10216]["Text"][0] = "My Discrete Semiconductors main page is here.";
$WEB["en"][10216]["Text"][1] = "My Discrete Semiconductors main page is here.";

$WEB["en"][10217]["Name"] = "Other Discrete Semiconductors";
$WEB["en"][10217]["Title"] = "Other Discrete Semiconductors";
$WEB["en"][10217]["Root"] = 102;
$WEB["en"][10217]["Node"] = 10217;
$WEB["en"][10217]["Order"] = 17;
$WEB["en"][10217]["Type"] = "Page";
$WEB["en"][10217]["Icon"] = "menu.4.gif";
$WEB["en"][10217]["Text"][0] = "Other Discrete Semiconductors main page is here.";
$WEB["en"][10217]["Text"][1] = "Other Discrete Semiconductors main page is here.";

$WEB["en"][103]["Name"] = "Tubes";
$WEB["en"][103]["Title"] = "Tubes";
$WEB["en"][103]["Root"] = 1;
$WEB["en"][103]["Node"] = 103;
$WEB["en"][103]["Order"] = 103;
$WEB["en"][103]["Type"] = "Page";
$WEB["en"][103]["Icon"] = "menu.1.gif";
$WEB["en"][103]["Text"][0] = "Tubes main page is here.";
$WEB["en"][103]["Text"][1] = "Tubes main page is here.";

$WEB["en"][10301]["Name"] = "Tubes, All Types except TWT and Magnetron";
$WEB["en"][10301]["Title"] = "Tubes, All Types except TWT and Magnetron";
$WEB["en"][10301]["Root"] = 103;
$WEB["en"][10301]["Node"] = 10301;
$WEB["en"][10301]["Order"] = 1;
$WEB["en"][10301]["Type"] = "Page";
$WEB["en"][10301]["Icon"] = "menu.3.gif";
$WEB["en"][10301]["Text"][0] = "Tubes, All Types except TWT and Magnetron main page is here.";
$WEB["en"][10301]["Text"][1] = "Tubes, All Types except TWT and Magnetron main page is here.";

$WEB["en"][10302]["Name"] = "Tubes, Traveling Wave";
$WEB["en"][10302]["Title"] = "Tubes, Traveling Wave";
$WEB["en"][10302]["Root"] = 103;
$WEB["en"][10302]["Node"] = 10302;
$WEB["en"][10302]["Order"] = 2;
$WEB["en"][10302]["Type"] = "Page";
$WEB["en"][10302]["Icon"] = "menu.3.gif";
$WEB["en"][10302]["Text"][0] = "Tubes, Traveling Wave main page is here.";
$WEB["en"][10302]["Text"][1] = "Tubes, Traveling Wave main page is here.";

$WEB["en"][10303]["Name"] = "Tubes, Magnetron";
$WEB["en"][10303]["Title"] = "Tubes, Magnetron";
$WEB["en"][10303]["Root"] = 103;
$WEB["en"][10303]["Node"] = 10303;
$WEB["en"][10303]["Order"] = 3;
$WEB["en"][10303]["Type"] = "Page";
$WEB["en"][10303]["Icon"] = "menu.3.gif";
$WEB["en"][10303]["Text"][0] = "Tubes, Magnetron main page is here.";
$WEB["en"][10303]["Text"][1] = "Tubes, Magnetron main page is here.";

$WEB["en"][10304]["Name"] = "Create Tubes";
$WEB["en"][10304]["Title"] = "Create Tubes";
$WEB["en"][10304]["Root"] = 103;
$WEB["en"][10304]["Node"] = 10304;
$WEB["en"][10304]["Order"] = 4;
$WEB["en"][10304]["Type"] = "Page";
$WEB["en"][10304]["Icon"] = "menu.5.gif";
$WEB["en"][10304]["Text"][0] = "Create Tubes main page is here.";
$WEB["en"][10304]["Text"][1] = "Create Tubes main page is here.";

$WEB["en"][10305]["Name"] = "Tubes List";
$WEB["en"][10305]["Title"] = "Tubes List";
$WEB["en"][10305]["Root"] = 103;
$WEB["en"][10305]["Node"] = 10305;
$WEB["en"][10305]["Order"] = 5;
$WEB["en"][10305]["Type"] = "Page";
$WEB["en"][10305]["Icon"] = "menu.6.gif";
$WEB["en"][10305]["Text"][0] = "Tubes List main page is here.";
$WEB["en"][10305]["Text"][1] = "Tubes List main page is here.";

$WEB["en"][10306]["Name"] = "My Tubes";
$WEB["en"][10306]["Title"] = "My Tubes";
$WEB["en"][10306]["Root"] = 103;
$WEB["en"][10306]["Node"] = 10306;
$WEB["en"][10306]["Order"] = 6;
$WEB["en"][10306]["Type"] = "Page";
$WEB["en"][10306]["Icon"] = "menu.4.gif";
$WEB["en"][10306]["Text"][0] = "My Tubes main page is here.";
$WEB["en"][10306]["Text"][1] = "My Tubes main page is here.";

$WEB["en"][10307]["Name"] = "Other Tubes";
$WEB["en"][10307]["Title"] = "Other Tubes";
$WEB["en"][10307]["Root"] = 103;
$WEB["en"][10307]["Node"] = 10307;
$WEB["en"][10307]["Order"] = 7;
$WEB["en"][10307]["Type"] = "Page";
$WEB["en"][10307]["Icon"] = "menu.4.gif";
$WEB["en"][10307]["Text"][0] = "Other Tubes main page is here.";
$WEB["en"][10307]["Text"][1] = "Other Tubes main page is here.";

$WEB["en"][104]["Name"] = "Lasers";
$WEB["en"][104]["Title"] = "Lasers";
$WEB["en"][104]["Root"] = 1;
$WEB["en"][104]["Node"] = 104;
$WEB["en"][104]["Order"] = 4;
$WEB["en"][104]["Type"] = "Page";
$WEB["en"][104]["Icon"] = "menu.1.gif";
$WEB["en"][104]["Text"][0] = "Lasers main page is here.";
$WEB["en"][104]["Text"][1] = "Lasers main page is here.";

$WEB["en"][10401]["Name"] = "Lasers, Helium and Argon";
$WEB["en"][10401]["Title"] = "Lasers, Helium and Argon";
$WEB["en"][10401]["Root"] = 104;
$WEB["en"][10401]["Node"] = 10401;
$WEB["en"][10401]["Order"] = 1;
$WEB["en"][10401]["Type"] = "Page";
$WEB["en"][10401]["Icon"] = "menu.3.gif";
$WEB["en"][10401]["Text"][0] = "Lasers, Helium and Argon main page is here.";
$WEB["en"][10401]["Text"][1] = "Lasers, Helium and Argon main page is here.";

$WEB["en"][10402]["Name"] = "Lasers, Carbon Dioxide, Sealed";
$WEB["en"][10402]["Title"] = "Lasers, Carbon Dioxide, Sealed";
$WEB["en"][10402]["Root"] = 104;
$WEB["en"][10402]["Node"] = 10402;
$WEB["en"][10402]["Order"] = 2;
$WEB["en"][10402]["Type"] = "Page";
$WEB["en"][10402]["Icon"] = "menu.3.gif";
$WEB["en"][10402]["Text"][0] = "Lasers, Carbon Dioxide, Sealed main page is here.";
$WEB["en"][10402]["Text"][1] = "Lasers, Carbon Dioxide, Sealed main page is here.";

$WEB["en"][10403]["Name"] = "Lasers, Carbon Dioxide, Flowing";
$WEB["en"][10403]["Title"] = "Lasers, Carbon Dioxide, Flowing";
$WEB["en"][10403]["Root"] = 104;
$WEB["en"][10403]["Node"] = 10403;
$WEB["en"][10403]["Order"] = 3;
$WEB["en"][10403]["Type"] = "Page";
$WEB["en"][10403]["Icon"] = "menu.3.gif";
$WEB["en"][10403]["Text"][0] = "Lasers, Carbon Dioxide, Flowing main page is here.";
$WEB["en"][10403]["Text"][1] = "Lasers, Carbon Dioxide, Flowing main page is here.";

$WEB["en"][10404]["Name"] = "Lasers, Solid State, ND:YAG and Ruby Rod";
$WEB["en"][10404]["Title"] = "Lasers, Solid State, ND:YAG and Ruby Rod";
$WEB["en"][10404]["Root"] = 104;
$WEB["en"][10404]["Node"] = 10404;
$WEB["en"][10404]["Order"] = 4;
$WEB["en"][10404]["Type"] = "Page";
$WEB["en"][10404]["Icon"] = "menu.3.gif";
$WEB["en"][10404]["Text"][0] = "Lasers, Solid State, ND:YAG and Ruby Rod main page is here.";
$WEB["en"][10404]["Text"][1] = "Lasers, Solid State, ND:YAG and Ruby Rod main page is here.";

$WEB["en"][10405]["Name"] = "Create Lasers";
$WEB["en"][10405]["Title"] = "Create Lasers";
$WEB["en"][10405]["Root"] = 104;
$WEB["en"][10405]["Node"] = 10405;
$WEB["en"][10405]["Order"] = 5;
$WEB["en"][10405]["Type"] = "Page";
$WEB["en"][10405]["Icon"] = "menu.6.gif";
$WEB["en"][10405]["Text"][0] = "Create Lasers main page is here.";
$WEB["en"][10405]["Text"][1] = "Create Lasers main page is here.";

$WEB["en"][10406]["Name"] = "Lasers List";
$WEB["en"][10406]["Title"] = "Lasers List";
$WEB["en"][10406]["Root"] = 104;
$WEB["en"][10406]["Node"] = 10406;
$WEB["en"][10406]["Order"] = 6;
$WEB["en"][10406]["Type"] = "Page";
$WEB["en"][10406]["Icon"] = "menu.5.gif";
$WEB["en"][10406]["Text"][0] = "Lasers List main page is here.";
$WEB["en"][10406]["Text"][1] = "Lasers List main page is here.";

$WEB["en"][10407]["Name"] = "My Lasers";
$WEB["en"][10407]["Title"] = "My Lasers";
$WEB["en"][10407]["Root"] = 104;
$WEB["en"][10407]["Node"] = 10407;
$WEB["en"][10407]["Order"] = 7;
$WEB["en"][10407]["Type"] = "Page";
$WEB["en"][10407]["Icon"] = "menu.4.gif";
$WEB["en"][10407]["Text"][0] = "My Lasers main page is here.";
$WEB["en"][10407]["Text"][1] = "My Lasers main page is here.";

$WEB["en"][10408]["Name"] = "Other Lasers";
$WEB["en"][10408]["Title"] = "Other Lasers";
$WEB["en"][10408]["Root"] = 104;
$WEB["en"][10408]["Node"] = 10408;
$WEB["en"][10408]["Order"] = 8;
$WEB["en"][10408]["Type"] = "Page";
$WEB["en"][10408]["Icon"] = "menu.4.gif";
$WEB["en"][10408]["Text"][0] = "Other Lasers main page is here.";
$WEB["en"][10408]["Text"][1] = "Other Lasers main page is here.";

$WEB["en"][105]["Name"] = "Resistors";
$WEB["en"][105]["Title"] = "Resistors";
$WEB["en"][105]["Root"] = 1;
$WEB["en"][105]["Node"] = 105;
$WEB["en"][105]["Order"] = 5;
$WEB["en"][105]["Type"] = "Page";
$WEB["en"][105]["Icon"] = "menu.1.gif";
$WEB["en"][105]["Text"][0] = "Resistors main page is here.";
$WEB["en"][105]["Text"][1] = "Resistors main page is here.";

$WEB["en"][10501]["Name"] = "Resistors";
$WEB["en"][10501]["Title"] = "Resistors";
$WEB["en"][10501]["Root"] = 105;
$WEB["en"][10501]["Node"] = 10501;
$WEB["en"][10501]["Order"] = 1;
$WEB["en"][10501]["Type"] = "Page";
$WEB["en"][10501]["Icon"] = "menu.3.gif";
$WEB["en"][10501]["Text"][0] = "Resistors main page is here.";
$WEB["en"][10501]["Text"][1] = "Resistors main page is here.";

$WEB["en"][10502]["Name"] = "Create Resistors";
$WEB["en"][10502]["Title"] = "Create Resistors";
$WEB["en"][10502]["Root"] = 105;
$WEB["en"][10502]["Node"] = 10502;
$WEB["en"][10502]["Order"] = 2;
$WEB["en"][10502]["Type"] = "Page";
$WEB["en"][10502]["Icon"] = "menu.5.gif";
$WEB["en"][10502]["Text"][0] = "Create Resistors main page is here.";
$WEB["en"][10502]["Text"][1] = "Create Resistors main page is here.";

$WEB["en"][10503]["Name"] = "Resistors List";
$WEB["en"][10503]["Title"] = "Resistors List";
$WEB["en"][10503]["Root"] = 105;
$WEB["en"][10503]["Node"] = 10503;
$WEB["en"][10503]["Order"] = 3;
$WEB["en"][10503]["Type"] = "Page";
$WEB["en"][10503]["Icon"] = "menu.6.gif";
$WEB["en"][10503]["Text"][0] = "Resistors List main page is here.";
$WEB["en"][10503]["Text"][1] = "Resistors List main page is here.";

$WEB["en"][10504]["Name"] = "My Resistors";
$WEB["en"][10504]["Title"] = "My Resistors";
$WEB["en"][10504]["Root"] = 105;
$WEB["en"][10504]["Node"] = 10504;
$WEB["en"][10504]["Order"] = 4;
$WEB["en"][10504]["Type"] = "Page";
$WEB["en"][10504]["Icon"] = "menu.4.gif";
$WEB["en"][10504]["Text"][0] = "My Resistors main page is here.";
$WEB["en"][10504]["Text"][1] = "My Resistors main page is here.";

$WEB["en"][10505]["Name"] = "Other Resistors";
$WEB["en"][10505]["Title"] = "Other Resistors";
$WEB["en"][10505]["Root"] = 105;
$WEB["en"][10505]["Node"] = 10505;
$WEB["en"][10505]["Order"] = 5;
$WEB["en"][10505]["Type"] = "Page";
$WEB["en"][10505]["Icon"] = "menu.4.gif";
$WEB["en"][10505]["Text"][0] = "Other Resistors main page is here.";
$WEB["en"][10505]["Text"][1] = "Other Resistors main page is here.";

$WEB["en"][106]["Name"] = "Capacitors";
$WEB["en"][106]["Title"] = "Capacitors";
$WEB["en"][106]["Root"] = 1;
$WEB["en"][106]["Node"] = 106;
$WEB["en"][106]["Order"] = 6;
$WEB["en"][106]["Type"] = "Page";
$WEB["en"][106]["Icon"] = "menu.1.gif";
$WEB["en"][106]["Text"][0] = "Capacitors main page is here.";
$WEB["en"][106]["Text"][1] = "Capacitors main page is here.";

$WEB["en"][10601]["Name"] = "Capacitors";
$WEB["en"][10601]["Title"] = "Capacitors";
$WEB["en"][10601]["Root"] = 106;
$WEB["en"][10601]["Node"] = 10601;
$WEB["en"][10601]["Order"] = 1;
$WEB["en"][10601]["Type"] = "Page";
$WEB["en"][10601]["Icon"] = "menu.3.gif";
$WEB["en"][10601]["Text"][0] = "Capacitors main page is here.";
$WEB["en"][10601]["Text"][1] = "Capacitors main page is here.";

$WEB["en"][10602]["Name"] = "Create Capacitors";
$WEB["en"][10602]["Title"] = "Create Capacitors";
$WEB["en"][10602]["Root"] = 106;
$WEB["en"][10602]["Node"] = 10602;
$WEB["en"][10602]["Order"] = 2;
$WEB["en"][10602]["Type"] = "Page";
$WEB["en"][10602]["Icon"] = "menu.5.gif";
$WEB["en"][10602]["Text"][0] = "Create Capacitors main page is here.";
$WEB["en"][10602]["Text"][1] = "Create Capacitors main page is here.";

$WEB["en"][10603]["Name"] = "Capacitors List";
$WEB["en"][10603]["Title"] = "Capacitors List";
$WEB["en"][10603]["Root"] = 106;
$WEB["en"][10603]["Node"] = 10603;
$WEB["en"][10603]["Order"] = 3;
$WEB["en"][10603]["Type"] = "Page";
$WEB["en"][10603]["Icon"] = "menu.6.gif";
$WEB["en"][10603]["Text"][0] = "Capacitors List main page is here.";
$WEB["en"][10603]["Text"][1] = "Capacitors List main page is here.";

$WEB["en"][10604]["Name"] = "My Capacitors";
$WEB["en"][10604]["Title"] = "My Capacitors";
$WEB["en"][10604]["Root"] = 106;
$WEB["en"][10604]["Node"] = 10604;
$WEB["en"][10604]["Order"] = 4;
$WEB["en"][10604]["Type"] = "Page";
$WEB["en"][10604]["Icon"] = "menu.4.gif";
$WEB["en"][10604]["Text"][0] = "My Capacitors main page is here.";
$WEB["en"][10604]["Text"][1] = "My Capacitors main page is here.";

$WEB["en"][10605]["Name"] = "Other Capacitors";
$WEB["en"][10605]["Title"] = "Other Capacitors";
$WEB["en"][10605]["Root"] = 106;
$WEB["en"][10605]["Node"] = 10605;
$WEB["en"][10605]["Order"] = 5;
$WEB["en"][10605]["Type"] = "Page";
$WEB["en"][10605]["Icon"] = "menu.4.gif";
$WEB["en"][10605]["Text"][0] = "Other Capacitors main page is here.";
$WEB["en"][10605]["Text"][1] = "Other Capacitors main page is here.";

$WEB["en"][107]["Name"] = "Inductive Devices";
$WEB["en"][107]["Title"] = "Inductive Devices";
$WEB["en"][107]["Root"] = 1;
$WEB["en"][107]["Node"] = 107;
$WEB["en"][107]["Order"] = 7;
$WEB["en"][107]["Type"] = "Page";
$WEB["en"][107]["Icon"] = "menu.1.gif";
$WEB["en"][107]["Text"][0] = "Inductive Devices main page is here.";
$WEB["en"][107]["Text"][1] = "Inductive Devices main page is here.";

$WEB["en"][10701]["Name"] = "Inductive Devices, Transformers";
$WEB["en"][10701]["Title"] = "Inductive Devices, Transformers";
$WEB["en"][10701]["Root"] = 107;
$WEB["en"][10701]["Node"] = 10701;
$WEB["en"][10701]["Order"] = 1;
$WEB["en"][10701]["Type"] = "Page";
$WEB["en"][10701]["Icon"] = "menu.3.gif";
$WEB["en"][10701]["Text"][0] = "Inductive Devices, Transformers main page is here.";
$WEB["en"][10701]["Text"][1] = "Inductive Devices, Transformers main page is here.";

$WEB["en"][10702]["Name"] = "Inductive Devices, Coils";
$WEB["en"][10702]["Title"] = "Inductive Devices, Coils";
$WEB["en"][10702]["Root"] = 107;
$WEB["en"][10702]["Node"] = 10702;
$WEB["en"][10702]["Order"] = 2;
$WEB["en"][10702]["Type"] = "Page";
$WEB["en"][10702]["Icon"] = "menu.3.gif";
$WEB["en"][10702]["Text"][0] = "Inductive Devices, Coils main page is here.";
$WEB["en"][10702]["Text"][1] = "Inductive Devices, Coils main page is here.";

$WEB["en"][10703]["Name"] = "Create Inductive Devices";
$WEB["en"][10703]["Title"] = "Create Inductive Devices";
$WEB["en"][10703]["Root"] = 107;
$WEB["en"][10703]["Node"] = 10703;
$WEB["en"][10703]["Order"] = 3;
$WEB["en"][10703]["Type"] = "Page";
$WEB["en"][10703]["Icon"] = "menu.5.gif";
$WEB["en"][10703]["Text"][0] = "Create Inductive Devices main page is here.";
$WEB["en"][10703]["Text"][1] = "Create Inductive Devices main page is here.";

$WEB["en"][10704]["Name"] = "Inductive Devices List";
$WEB["en"][10704]["Title"] = "Inductive Devices List";
$WEB["en"][10704]["Root"] = 107;
$WEB["en"][10704]["Node"] = 10704;
$WEB["en"][10704]["Order"] = 4;
$WEB["en"][10704]["Type"] = "Page";
$WEB["en"][10704]["Icon"] = "menu.6.gif";
$WEB["en"][10704]["Text"][0] = "Inductive Devices List main page is here.";
$WEB["en"][10704]["Text"][1] = "Inductive Devices List main page is here.";

$WEB["en"][10705]["Name"] = "My Inductive Devices";
$WEB["en"][10705]["Title"] = "My Inductive Devices";
$WEB["en"][10705]["Root"] = 107;
$WEB["en"][10705]["Node"] = 10705;
$WEB["en"][10705]["Order"] = 5;
$WEB["en"][10705]["Type"] = "Page";
$WEB["en"][10705]["Icon"] = "menu.4.gif";
$WEB["en"][10705]["Text"][0] = "My Inductive Devices main page is here.";
$WEB["en"][10705]["Text"][1] = "My Inductive Devices main page is here.";

$WEB["en"][10706]["Name"] = "Other Inductive Devices";
$WEB["en"][10706]["Title"] = "Other Inductive Devices";
$WEB["en"][10706]["Root"] = 107;
$WEB["en"][10706]["Node"] = 10705;
$WEB["en"][10706]["Order"] = 6;
$WEB["en"][10706]["Type"] = "Page";
$WEB["en"][10706]["Icon"] = "menu.4.gif";
$WEB["en"][10706]["Text"][0] = "Other Inductive Devices main page is here.";
$WEB["en"][10706]["Text"][1] = "Other Inductive Devices main page is here.";

$WEB["en"][108]["Name"] = "Rotating Devices";
$WEB["en"][108]["Title"] = "Rotating Devices";
$WEB["en"][108]["Root"] = 1;
$WEB["en"][108]["Node"] = 108;
$WEB["en"][108]["Order"] = 8;
$WEB["en"][108]["Type"] = "Page";
$WEB["en"][108]["Icon"] = "menu.1.gif";
$WEB["en"][108]["Text"][0] = "Rotating Devices main page is here.";
$WEB["en"][108]["Text"][1] = "Rotating Devices main page is here.";

$WEB["en"][10801]["Name"] = "Rotating Devices, Motors";
$WEB["en"][10801]["Title"] = "Rotating Devices, Motors";
$WEB["en"][10801]["Root"] = 108;
$WEB["en"][10801]["Node"] = 10801;
$WEB["en"][10801]["Order"] = 1;
$WEB["en"][10801]["Type"] = "Page";
$WEB["en"][10801]["Icon"] = "menu.3.gif";
$WEB["en"][10801]["Text"][0] = "Rotating Devices, Motors main page is here.";
$WEB["en"][10801]["Text"][1] = "Rotating Devices, Motors main page is here.";

$WEB["en"][10802]["Name"] = "Rotating Devices, Synchros and Resolvers";
$WEB["en"][10802]["Title"] = "Rotating Devices, Synchros and Resolvers";
$WEB["en"][10802]["Root"] = 108;
$WEB["en"][10802]["Node"] = 10802;
$WEB["en"][10802]["Order"] = 2;
$WEB["en"][10802]["Type"] = "Page";
$WEB["en"][10802]["Icon"] = "menu.3.gif";
$WEB["en"][10802]["Text"][0] = "Rotating Devices, Synchros and Resolvers main page is here.";
$WEB["en"][10802]["Text"][1] = "Rotating Devices, Synchros and Resolvers main page is here.";

$WEB["en"][10803]["Name"] = "Rotating Devices, Elapsed Time Meters";
$WEB["en"][10803]["Title"] = "Rotating Devices, Elapsed Time Meters";
$WEB["en"][10803]["Root"] = 108;
$WEB["en"][10803]["Node"] = 10803;
$WEB["en"][10803]["Order"] = 3;
$WEB["en"][10803]["Type"] = "Page";
$WEB["en"][10803]["Icon"] = "menu.3.gif";
$WEB["en"][10803]["Text"][0] = "Rotating Devices, Elapsed Time Meters main page is here.";
$WEB["en"][10803]["Text"][1] = "Rotating Devices, Elapsed Time Meters main page is here.";

$WEB["en"][10804]["Name"] = "Create Rotating Devices";
$WEB["en"][10804]["Title"] = "Create Rotating Devices";
$WEB["en"][10804]["Root"] = 108;
$WEB["en"][10804]["Node"] = 10804;
$WEB["en"][10804]["Order"] = 4;
$WEB["en"][10804]["Type"] = "Page";
$WEB["en"][10804]["Icon"] = "menu.5.gif";
$WEB["en"][10804]["Text"][0] = "Create Rotating Devices main page is here.";
$WEB["en"][10804]["Text"][1] = "Create Rotating Devices main page is here.";

$WEB["en"][10805]["Name"] = "Rotating Devices List";
$WEB["en"][10805]["Title"] = "Rotating Devices List";
$WEB["en"][10805]["Root"] = 108;
$WEB["en"][10805]["Node"] = 10805;
$WEB["en"][10805]["Order"] = 5;
$WEB["en"][10805]["Type"] = "Page";
$WEB["en"][10805]["Icon"] = "menu.6.gif";
$WEB["en"][10805]["Text"][0] = "Rotating Devices List main page is here.";
$WEB["en"][10805]["Text"][1] = "Rotating Devices List main page is here.";

$WEB["en"][10806]["Name"] = "My Rotating Devices";
$WEB["en"][10806]["Title"] = "My Rotating Devices";
$WEB["en"][10806]["Root"] = 108;
$WEB["en"][10806]["Node"] = 10806;
$WEB["en"][10806]["Order"] = 6;
$WEB["en"][10806]["Type"] = "Page";
$WEB["en"][10806]["Icon"] = "menu.4.gif";
$WEB["en"][10806]["Text"][0] = "My Rotating Devices main page is here.";
$WEB["en"][10806]["Text"][1] = "My Rotating Devices main page is here.";

$WEB["en"][10807]["Name"] = "Other Rotating Devices";
$WEB["en"][10807]["Title"] = "Other Rotating Devices";
$WEB["en"][10807]["Root"] = 108;
$WEB["en"][10807]["Node"] = 10807;
$WEB["en"][10807]["Order"] = 7;
$WEB["en"][10807]["Type"] = "Page";
$WEB["en"][10807]["Icon"] = "menu.4.gif";
$WEB["en"][10807]["Text"][0] = "Other Rotating Devices main page is here.";
$WEB["en"][10807]["Text"][1] = "Other Rotating Devices main page is here.";

$WEB["en"][109]["Name"] = "Relays";
$WEB["en"][109]["Title"] = "Relays";
$WEB["en"][109]["Root"] = 1;
$WEB["en"][109]["Node"] = 109;
$WEB["en"][109]["Order"] = 9;
$WEB["en"][109]["Type"] = "Page";
$WEB["en"][109]["Icon"] = "menu.1.gif";
$WEB["en"][109]["Text"][0] = "Relays main page is here.";
$WEB["en"][109]["Text"][1] = "Relays main page is here.";

$WEB["en"][10901]["Name"] = "Relays, Mechanical";
$WEB["en"][10901]["Title"] = "Relays, Mechanical";
$WEB["en"][10901]["Root"] = 109;
$WEB["en"][10901]["Node"] = 10901;
$WEB["en"][10901]["Order"] = 1;
$WEB["en"][10901]["Type"] = "Page";
$WEB["en"][10901]["Icon"] = "menu.3.gif";
$WEB["en"][10901]["Text"][0] = "Relays, Mechanical main page is here.";
$WEB["en"][10901]["Text"][1] = "Relays, Mechanical main page is here.";

$WEB["en"][10902]["Name"] = "Relays, Solid State and Time Delay";
$WEB["en"][10902]["Title"] = "Relays, Solid State and Time Delay";
$WEB["en"][10902]["Root"] = 109;
$WEB["en"][10902]["Node"] = 10902;
$WEB["en"][10902]["Order"] = 2;
$WEB["en"][10902]["Type"] = "Page";
$WEB["en"][10902]["Icon"] = "menu.3.gif";
$WEB["en"][10902]["Text"][0] = "Relays, Solid State and Time Delay main page is here.";
$WEB["en"][10902]["Text"][1] = "Relays, Solid State and Time Delay main page is here.";

$WEB["en"][10903]["Name"] = "Create Relays";
$WEB["en"][10903]["Title"] = "Create Relays";
$WEB["en"][10903]["Root"] = 109;
$WEB["en"][10903]["Node"] = 10903;
$WEB["en"][10903]["Order"] = 3;
$WEB["en"][10903]["Type"] = "Page";
$WEB["en"][10903]["Icon"] = "menu.5.gif";
$WEB["en"][10903]["Text"][0] = "Create Relays main page is here.";
$WEB["en"][10903]["Text"][1] = "Create Relays main page is here.";

$WEB["en"][10904]["Name"] = "Relays List";
$WEB["en"][10904]["Title"] = "Relays List";
$WEB["en"][10904]["Root"] = 109;
$WEB["en"][10904]["Node"] = 10904;
$WEB["en"][10904]["Order"] = 4;
$WEB["en"][10904]["Type"] = "Page";
$WEB["en"][10904]["Icon"] = "menu.6.gif";
$WEB["en"][10904]["Text"][0] = "Relays List main page is here.";
$WEB["en"][10904]["Text"][1] = "Relays List main page is here.";

$WEB["en"][10905]["Name"] = "My Relays";
$WEB["en"][10905]["Title"] = "My Relays";
$WEB["en"][10905]["Root"] = 109;
$WEB["en"][10905]["Node"] = 10905;
$WEB["en"][10905]["Order"] = 5;
$WEB["en"][10905]["Type"] = "Page";
$WEB["en"][10905]["Icon"] = "menu.4.gif";
$WEB["en"][10905]["Text"][0] = "My Relays main page is here.";
$WEB["en"][10905]["Text"][1] = "My Relays main page is here.";

$WEB["en"][10906]["Name"] = "Other Relays";
$WEB["en"][10906]["Title"] = "Other Relays";
$WEB["en"][10906]["Root"] = 109;
$WEB["en"][10906]["Node"] = 10906;
$WEB["en"][10906]["Order"] = 6;
$WEB["en"][10906]["Type"] = "Page";
$WEB["en"][10906]["Icon"] = "menu.4.gif";
$WEB["en"][10906]["Text"][0] = "Other Relays main page is here.";
$WEB["en"][10906]["Text"][1] = "Other Relays main page is here.";

$WEB["en"][110]["Name"] = "Switches";
$WEB["en"][110]["Title"] = "Switches";
$WEB["en"][110]["Root"] = 1;
$WEB["en"][110]["Node"] = 110;
$WEB["en"][110]["Order"] = 10;
$WEB["en"][110]["Type"] = "Page";
$WEB["en"][110]["Icon"] = "menu.1.gif";
$WEB["en"][110]["Text"][0] = "Switches main page is here.";
$WEB["en"][110]["Text"][1] = "Switches main page is here.";

$WEB["en"][11001]["Name"] = "Switches";
$WEB["en"][11001]["Title"] = "Switches";
$WEB["en"][11001]["Root"] = 110;
$WEB["en"][11001]["Node"] = 11001;
$WEB["en"][11001]["Order"] = 1;
$WEB["en"][11001]["Type"] = "Page";
$WEB["en"][11001]["Icon"] = "menu.3.gif";
$WEB["en"][11001]["Text"][0] = "Switches main page is here.";
$WEB["en"][11001]["Text"][1] = "Switches main page is here.";

$WEB["en"][11002]["Name"] = "Switches, Circuit Breakers";
$WEB["en"][11002]["Title"] = "Switches, Circuit Breakers";
$WEB["en"][11002]["Root"] = 110;
$WEB["en"][11002]["Node"] = 11002;
$WEB["en"][11002]["Order"] = 2;
$WEB["en"][11002]["Type"] = "Page";
$WEB["en"][11002]["Icon"] = "menu.3.gif";
$WEB["en"][11002]["Text"][0] = "Switches, Circuit Breakers main page is here.";
$WEB["en"][11002]["Text"][1] = "Switches, Circuit Breakers main page is here.";

$WEB["en"][11003]["Name"] = "Create Switches";
$WEB["en"][11003]["Title"] = "Create Switches";
$WEB["en"][11003]["Root"] = 110;
$WEB["en"][11003]["Node"] = 11003;
$WEB["en"][11003]["Order"] = 3;
$WEB["en"][11003]["Type"] = "Page";
$WEB["en"][11003]["Icon"] = "menu.5.gif";
$WEB["en"][11003]["Text"][0] = "Create Switches main page is here.";
$WEB["en"][11003]["Text"][1] = "Create Switches main page is here.";

$WEB["en"][11004]["Name"] = "Switches List";
$WEB["en"][11004]["Title"] = "Switches List";
$WEB["en"][11004]["Root"] = 110;
$WEB["en"][11004]["Node"] = 11004;
$WEB["en"][11004]["Order"] = 4;
$WEB["en"][11004]["Type"] = "Page";
$WEB["en"][11004]["Icon"] = "menu.6.gif";
$WEB["en"][11004]["Text"][0] = "Switches List main page is here.";
$WEB["en"][11004]["Text"][1] = "Switches List main page is here.";

$WEB["en"][11005]["Name"] = "My Switches";
$WEB["en"][11005]["Title"] = "My Switches";
$WEB["en"][11005]["Root"] = 110;
$WEB["en"][11005]["Node"] = 11005;
$WEB["en"][11005]["Order"] = 5;
$WEB["en"][11005]["Type"] = "Page";
$WEB["en"][11005]["Icon"] = "menu.4.gif";
$WEB["en"][11005]["Text"][0] = "My Switches main page is here.";
$WEB["en"][11005]["Text"][1] = "My Switches main page is here.";

$WEB["en"][11006]["Name"] = "Other Switches";
$WEB["en"][11006]["Title"] = "Other Switches";
$WEB["en"][11006]["Root"] = 110;
$WEB["en"][11006]["Node"] = 11006;
$WEB["en"][11006]["Order"] = 6;
$WEB["en"][11006]["Type"] = "Page";
$WEB["en"][11006]["Icon"] = "menu.4.gif";
$WEB["en"][11006]["Text"][0] = "Other Switches main page is here.";
$WEB["en"][11006]["Text"][1] = "Other Switches main page is here.";

$WEB["en"][111]["Name"] = "Connectors";
$WEB["en"][111]["Title"] = "Connectors";
$WEB["en"][111]["Root"] = 1;
$WEB["en"][111]["Node"] = 111;
$WEB["en"][111]["Order"] = 11;
$WEB["en"][111]["Type"] = "Page";
$WEB["en"][111]["Icon"] = "menu.1.gif";
$WEB["en"][111]["Text"][0] = "Connectors main page is here.";
$WEB["en"][111]["Text"][1] = "Connectors main page is here.";	

$WEB["en"][11101]["Name"] = "Connectors, General";
$WEB["en"][11101]["Title"] = "Connectors, General";
$WEB["en"][11101]["Root"] = 111;
$WEB["en"][11101]["Node"] = 11101;
$WEB["en"][11101]["Order"] = 1;
$WEB["en"][11101]["Type"] = "Page";
$WEB["en"][11101]["Icon"] = "menu.3.gif";
$WEB["en"][11101]["Text"][0] = "Connectors, General main page is here.";
$WEB["en"][11101]["Text"][1] = "Connectors, General main page is here.";

$WEB["en"][11102]["Name"] = "Connectors, Sockets";
$WEB["en"][11102]["Title"] = "Connectors, Sockets";
$WEB["en"][11102]["Root"] = 111;
$WEB["en"][11102]["Node"] = 11102;
$WEB["en"][11102]["Order"] = 2;
$WEB["en"][11102]["Type"] = "Page";
$WEB["en"][11102]["Icon"] = "menu.3.gif";
$WEB["en"][11102]["Text"][0] = "Connectors, Sockets main page is here.";
$WEB["en"][11102]["Text"][1] = "Connectors, Sockets main page is here.";

$WEB["en"][11103]["Name"] = "Create Connectors";
$WEB["en"][11103]["Title"] = "Create Connectors";
$WEB["en"][11103]["Root"] = 111;
$WEB["en"][11103]["Node"] = 11103;
$WEB["en"][11103]["Order"] = 3;
$WEB["en"][11103]["Type"] = "Page";
$WEB["en"][11103]["Icon"] = "menu.5.gif";
$WEB["en"][11103]["Text"][0] = "Create Connectors main page is here.";
$WEB["en"][11103]["Text"][1] = "Create Connectors main page is here.";

$WEB["en"][11104]["Name"] = "Connectors List";
$WEB["en"][11104]["Title"] = "Connectors List";
$WEB["en"][11104]["Root"] = 111;
$WEB["en"][11104]["Node"] = 11104;
$WEB["en"][11104]["Order"] = 4;
$WEB["en"][11104]["Type"] = "Page";
$WEB["en"][11104]["Icon"] = "menu.6.gif";
$WEB["en"][11104]["Text"][0] = "Connectors List main page is here.";
$WEB["en"][11104]["Text"][1] = "Connectors List main page is here.";

$WEB["en"][11105]["Name"] = "My Connectors";
$WEB["en"][11105]["Title"] = "My Connectors";
$WEB["en"][11105]["Root"] = 111;
$WEB["en"][11105]["Node"] = 11105;
$WEB["en"][11105]["Order"] = 5;
$WEB["en"][11105]["Type"] = "Page";
$WEB["en"][11105]["Icon"] = "menu.4.gif";
$WEB["en"][11105]["Text"][0] = "My Connectors main page is here.";
$WEB["en"][11105]["Text"][1] = "My Connectors main page is here.";

$WEB["en"][11106]["Name"] = "Other Connectors";
$WEB["en"][11106]["Title"] = "Other Connectors";
$WEB["en"][11106]["Root"] = 111;
$WEB["en"][11106]["Node"] = 11106;
$WEB["en"][11106]["Order"] = 6;
$WEB["en"][11106]["Type"] = "Page";
$WEB["en"][11106]["Icon"] = "menu.4.gif";
$WEB["en"][11106]["Text"][0] = "Other Connectors main page is here.";
$WEB["en"][11106]["Text"][1] = "Other Connectors main page is here.";

$WEB["en"][112]["Name"] = "Interconnection Assemblies";
$WEB["en"][112]["Title"] = "Interconnection Assemblies";
$WEB["en"][112]["Root"] = 1;
$WEB["en"][112]["Node"] = 112;
$WEB["en"][112]["Order"] = 12;
$WEB["en"][112]["Type"] = "Page";
$WEB["en"][112]["Icon"] = "menu.1.gif";
$WEB["en"][112]["Text"][0] = "Interconnection Assemblies main page is here.";
$WEB["en"][112]["Text"][1] = "Interconnection Assemblies main page is here.";

$WEB["en"][11201]["Name"] = "Interconnection Assemblies with Plated Through Holes";
$WEB["en"][11201]["Title"] = "Interconnection Assemblies with Plated Through Holes";
$WEB["en"][11201]["Root"] = 112;
$WEB["en"][11201]["Node"] = 11201;
$WEB["en"][11201]["Order"] = 1;
$WEB["en"][11201]["Type"] = "Page";
$WEB["en"][11201]["Icon"] = "menu.3.gif";
$WEB["en"][11201]["Text"][0] = "Interconnection Assemblies with Plated Through Holes main page is here.";
$WEB["en"][11201]["Text"][1] = "Interconnection Assemblies with Plated Through Holes main page is here.";

$WEB["en"][11202]["Name"] = "Interconnection Assemblies, Surface Mount Technology";
$WEB["en"][11202]["Title"] = "Interconnection Assemblies, Surface Mount Technology";
$WEB["en"][11202]["Root"] = 112;
$WEB["en"][11202]["Node"] = 11202;
$WEB["en"][11202]["Order"] = 2;
$WEB["en"][11202]["Type"] = "Page";
$WEB["en"][11202]["Icon"] = "menu.3.gif";
$WEB["en"][11202]["Text"][0] = "Interconnection Assemblies, Surface Mount Technology main page is here.";
$WEB["en"][11202]["Text"][1] = "Interconnection Assemblies, Surface Mount Technology main page is here.";

$WEB["en"][11203]["Name"] = "Create Interconnection Assemblies";
$WEB["en"][11203]["Title"] = "Create Interconnection Assemblies";
$WEB["en"][11203]["Root"] = 112;
$WEB["en"][11203]["Node"] = 11203;
$WEB["en"][11203]["Order"] = 3;
$WEB["en"][11203]["Type"] = "Page";
$WEB["en"][11203]["Icon"] = "menu.5.gif";
$WEB["en"][11203]["Text"][0] = "Create Interconnection Assemblies main page is here.";
$WEB["en"][11203]["Text"][1] = "Create Interconnection Assemblies main page is here.";

$WEB["en"][11204]["Name"] = "Interconnection Assemblies List";
$WEB["en"][11204]["Title"] = "Interconnection Assemblies List";
$WEB["en"][11204]["Root"] = 112;
$WEB["en"][11204]["Node"] = 11204;
$WEB["en"][11204]["Order"] = 4;
$WEB["en"][11204]["Type"] = "Page";
$WEB["en"][11204]["Icon"] = "menu.6.gif";
$WEB["en"][11204]["Text"][0] = "Interconnection Assemblies List main page is here.";
$WEB["en"][11204]["Text"][1] = "Interconnection Assemblies List main page is here.";

$WEB["en"][11205]["Name"] = "My Interconnection Assemblies";
$WEB["en"][11205]["Title"] = "My Interconnection Assemblies";
$WEB["en"][11205]["Root"] = 112;
$WEB["en"][11205]["Node"] = 11205;
$WEB["en"][11205]["Order"] = 5;
$WEB["en"][11205]["Type"] = "Page";
$WEB["en"][11205]["Icon"] = "menu.4.gif";
$WEB["en"][11205]["Text"][0] = "My Interconnection Assemblies main page is here.";
$WEB["en"][11205]["Text"][1] = "My Interconnection Assemblies main page is here.";

$WEB["en"][11206]["Name"] = "Other Interconnection Assemblies";
$WEB["en"][11206]["Title"] = "Other Interconnection Assemblies";
$WEB["en"][11206]["Root"] = 112;
$WEB["en"][11206]["Node"] = 11206;
$WEB["en"][11206]["Order"] = 6;
$WEB["en"][11206]["Type"] = "Page";
$WEB["en"][11206]["Icon"] = "menu.4.gif";
$WEB["en"][11206]["Text"][0] = "Other Interconnection Assemblies main page is here.";
$WEB["en"][11206]["Text"][1] = "Other Interconnection Assemblies main page is here.";

$WEB["en"][113]["Name"] = "Connections";
$WEB["en"][113]["Title"] = "Connections";
$WEB["en"][113]["Root"] = 1;
$WEB["en"][113]["Node"] = 113;
$WEB["en"][113]["Order"] = 13;
$WEB["en"][113]["Type"] = "Page";
$WEB["en"][113]["Icon"] = "menu.1.gif";
$WEB["en"][113]["Text"][0] = "Connections main page is here.";
$WEB["en"][113]["Text"][1] = "Connections main page is here.";

$WEB["en"][11301]["Name"] = "Connections";
$WEB["en"][11301]["Title"] = "Connections";
$WEB["en"][11301]["Root"] = 113;
$WEB["en"][11301]["Node"] = 11301;
$WEB["en"][11301]["Order"] = 1;
$WEB["en"][11301]["Type"] = "Page";
$WEB["en"][11301]["Icon"] = "menu.3.gif";
$WEB["en"][11301]["Text"][0] = "Connections main page is here.";
$WEB["en"][11301]["Text"][1] = "Connections main page is here.";

$WEB["en"][11302]["Name"] = "Create Connections";
$WEB["en"][11302]["Title"] = "Create Connections";
$WEB["en"][11302]["Root"] = 113;
$WEB["en"][11302]["Node"] = 11302;
$WEB["en"][11302]["Order"] = 2;
$WEB["en"][11302]["Type"] = "Page";
$WEB["en"][11302]["Icon"] = "menu.5.gif";
$WEB["en"][11302]["Text"][0] = "Create Connections main page is here.";
$WEB["en"][11302]["Text"][1] = "Create Connections main page is here.";

$WEB["en"][11303]["Name"] = "Connections List";
$WEB["en"][11303]["Title"] = "Connections List";
$WEB["en"][11303]["Root"] = 113;
$WEB["en"][11303]["Node"] = 11303;
$WEB["en"][11303]["Order"] = 3;
$WEB["en"][11303]["Type"] = "Page";
$WEB["en"][11303]["Icon"] = "menu.6.gif";
$WEB["en"][11303]["Text"][0] = "Connections List main page is here.";
$WEB["en"][11303]["Text"][1] = "Connections List main page is here.";

$WEB["en"][11304]["Name"] = "My Connections";
$WEB["en"][11304]["Title"] = "My Connections";
$WEB["en"][11304]["Root"] = 113;
$WEB["en"][11304]["Node"] = 11304;
$WEB["en"][11304]["Order"] = 4;
$WEB["en"][11304]["Type"] = "Page";
$WEB["en"][11304]["Icon"] = "menu.4.gif";
$WEB["en"][11304]["Text"][0] = "My Connections main page is here.";
$WEB["en"][11304]["Text"][1] = "My Connections main page is here.";

$WEB["en"][11305]["Name"] = "Other Connections";
$WEB["en"][11305]["Title"] = "Other Connections";
$WEB["en"][11305]["Root"] = 113;
$WEB["en"][11305]["Node"] = 11305;
$WEB["en"][11305]["Order"] = 5;
$WEB["en"][11305]["Type"] = "Page";
$WEB["en"][11305]["Icon"] = "menu.4.gif";
$WEB["en"][11305]["Text"][0] = "Other Connections main page is here.";
$WEB["en"][11305]["Text"][1] = "Other Connections main page is here.";

$WEB["en"][114]["Name"] = "Meters";
$WEB["en"][114]["Title"] = "Meters";
$WEB["en"][114]["Root"] = 1;
$WEB["en"][114]["Node"] = 114;
$WEB["en"][114]["Order"] = 14;
$WEB["en"][114]["Type"] = "Page";
$WEB["en"][114]["Icon"] = "menu.1.gif";
$WEB["en"][114]["Text"][0] = "Meters main page is here.";
$WEB["en"][114]["Text"][1] = "Meters main page is here.";

$WEB["en"][11401]["Name"] = "Meters, Panel";
$WEB["en"][11401]["Title"] = "Meters, Panel";
$WEB["en"][11401]["Root"] = 114;
$WEB["en"][11401]["Node"] = 11401;
$WEB["en"][11401]["Order"] = 1;
$WEB["en"][11401]["Type"] = "Page";
$WEB["en"][11401]["Icon"] = "menu.3.gif";
$WEB["en"][11401]["Text"][0] = "Meters, Panel main page is here.";
$WEB["en"][11401]["Text"][1] = "Meters, Panel main page is here.";

$WEB["en"][11402]["Name"] = "Create Meters";
$WEB["en"][11402]["Title"] = "Create Meters";
$WEB["en"][11402]["Root"] = 114;
$WEB["en"][11402]["Node"] = 11402;
$WEB["en"][11402]["Order"] = 2;
$WEB["en"][11402]["Type"] = "Page";
$WEB["en"][11402]["Icon"] = "menu.5.gif";
$WEB["en"][11402]["Text"][0] = "Create Meters main page is here.";
$WEB["en"][11402]["Text"][1] = "Create Meters main page is here.";

$WEB["en"][11403]["Name"] = "Meters List";
$WEB["en"][11403]["Title"] = "Meters List";
$WEB["en"][11403]["Root"] = 114;
$WEB["en"][11403]["Node"] = 11403;
$WEB["en"][11403]["Order"] = 3;
$WEB["en"][11403]["Type"] = "Page";
$WEB["en"][11403]["Icon"] = "menu.6.gif";
$WEB["en"][11403]["Text"][0] = "Meters List main page is here.";
$WEB["en"][11403]["Text"][1] = "Meters List main page is here.";

$WEB["en"][11404]["Name"] = "My Meters";
$WEB["en"][11404]["Title"] = "My Meters";
$WEB["en"][11404]["Root"] = 114;
$WEB["en"][11404]["Node"] = 11404;
$WEB["en"][11404]["Order"] = 4;
$WEB["en"][11404]["Type"] = "Page";
$WEB["en"][11404]["Icon"] = "menu.4.gif";
$WEB["en"][11404]["Text"][0] = "My Meters main page is here.";
$WEB["en"][11404]["Text"][1] = "My Meters main page is here.";

$WEB["en"][11405]["Name"] = "Other Meters";
$WEB["en"][11405]["Title"] = "Other Meters";
$WEB["en"][11405]["Root"] = 114;
$WEB["en"][11405]["Node"] = 11405;
$WEB["en"][11405]["Order"] = 5;
$WEB["en"][11405]["Type"] = "Page";
$WEB["en"][11405]["Icon"] = "menu.4.gif";
$WEB["en"][11405]["Text"][0] = "Other Meters main page is here.";
$WEB["en"][11405]["Text"][1] = "Other Meters main page is here.";

$WEB["en"][115]["Name"] = "Quartz Crystals";
$WEB["en"][115]["Title"] = "Quartz Crystals";
$WEB["en"][115]["Root"] = 1;
$WEB["en"][115]["Node"] = 115;
$WEB["en"][115]["Order"] = 15;
$WEB["en"][115]["Type"] = "Page";
$WEB["en"][115]["Icon"] = "menu.1.gif";
$WEB["en"][115]["Text"][0] = "Quartz Crystals main page is here.";
$WEB["en"][115]["Text"][1] = "Quartz Crystals main page is here.";

$WEB["en"][11501]["Name"] = "Quartz Crystals";
$WEB["en"][11501]["Title"] = "Quartz Crystals";
$WEB["en"][11501]["Root"] = 115;
$WEB["en"][11501]["Node"] = 11501;
$WEB["en"][11501]["Order"] = 1;
$WEB["en"][11501]["Type"] = "Page";
$WEB["en"][11501]["Icon"] = "menu.3.gif";
$WEB["en"][11501]["Text"][0] = "Quartz Crystals main page is here.";
$WEB["en"][11501]["Text"][1] = "Quartz Crystals main page is here.";

$WEB["en"][11502]["Name"] = "Create Quartz Crystals";
$WEB["en"][11502]["Title"] = "Create Quartz Crystals";
$WEB["en"][11502]["Root"] = 115;
$WEB["en"][11502]["Node"] = 11502;
$WEB["en"][11502]["Order"] = 2;
$WEB["en"][11502]["Type"] = "Page";
$WEB["en"][11502]["Icon"] = "menu.5.gif";
$WEB["en"][11502]["Text"][0] = "Create Quartz Crystals main page is here.";
$WEB["en"][11502]["Text"][1] = "Create Quartz Crystals main page is here.";

$WEB["en"][11503]["Name"] = "Quartz Crystals List";
$WEB["en"][11503]["Title"] = "Quartz Crystals List";
$WEB["en"][11503]["Root"] = 115;
$WEB["en"][11503]["Node"] = 11503;
$WEB["en"][11503]["Order"] = 3;
$WEB["en"][11503]["Type"] = "Page";
$WEB["en"][11503]["Icon"] = "menu.6.gif";
$WEB["en"][11503]["Text"][0] = "Quartz Crystals List main page is here.";
$WEB["en"][11503]["Text"][1] = "Quartz Crystals List main page is here.";

$WEB["en"][11504]["Name"] = "My Quartz Crystals";
$WEB["en"][11504]["Title"] = "My Quartz Crystals";
$WEB["en"][11504]["Root"] = 115;
$WEB["en"][11504]["Node"] = 11504;
$WEB["en"][11504]["Order"] = 4;
$WEB["en"][11504]["Type"] = "Page";
$WEB["en"][11504]["Icon"] = "menu.4.gif";
$WEB["en"][11504]["Text"][0] = "My Quartz Crystals main page is here.";
$WEB["en"][11504]["Text"][1] = "My Quartz Crystals main page is here.";

$WEB["en"][11505]["Name"] = "Other Quartz Crystals";
$WEB["en"][11505]["Title"] = "Other Quartz Crystals";
$WEB["en"][11505]["Root"] = 115;
$WEB["en"][11505]["Node"] = 11505;
$WEB["en"][11505]["Order"] = 5;
$WEB["en"][11505]["Type"] = "Page";
$WEB["en"][11505]["Icon"] = "menu.4.gif";
$WEB["en"][11505]["Text"][0] = "Other Quartz Crystals main page is here.";
$WEB["en"][11505]["Text"][1] = "Other Quartz Crystals main page is here.";

$WEB["en"][116]["Name"] = "Lamps";
$WEB["en"][116]["Title"] = "Lamps";
$WEB["en"][116]["Root"] = 1;
$WEB["en"][116]["Node"] = 116;
$WEB["en"][116]["Order"] = 16;
$WEB["en"][116]["Type"] = "Page";
$WEB["en"][116]["Icon"] = "menu.1.gif";
$WEB["en"][116]["Text"][0] = "Lamps main page is here.";
$WEB["en"][116]["Text"][1] = "Lamps main page is here.";

$WEB["en"][11601]["Name"] = "Lamps";
$WEB["en"][11601]["Title"] = "Lamps";
$WEB["en"][11601]["Root"] = 116;
$WEB["en"][11601]["Node"] = 11601;
$WEB["en"][11601]["Order"] = 1;
$WEB["en"][11601]["Type"] = "Page";
$WEB["en"][11601]["Icon"] = "menu.3.gif";
$WEB["en"][11601]["Text"][0] = "Lamps main page is here.";
$WEB["en"][11601]["Text"][1] = "Lamps main page is here.";

$WEB["en"][11602]["Name"] = "Create Lamps";
$WEB["en"][11602]["Title"] = "Create Lamps";
$WEB["en"][11602]["Root"] = 116;
$WEB["en"][11602]["Node"] = 11602;
$WEB["en"][11602]["Order"] = 2;
$WEB["en"][11602]["Type"] = "Page";
$WEB["en"][11602]["Icon"] = "menu.5.gif";
$WEB["en"][11602]["Text"][0] = "Create Lamps main page is here.";
$WEB["en"][11602]["Text"][1] = "Create Lamps main page is here.";

$WEB["en"][11603]["Name"] = "Lamps List";
$WEB["en"][11603]["Title"] = "Lamps List";
$WEB["en"][11603]["Root"] = 116;
$WEB["en"][11603]["Node"] = 11603;
$WEB["en"][11603]["Order"] = 3;
$WEB["en"][11603]["Type"] = "Page";
$WEB["en"][11603]["Icon"] = "menu.6.gif";
$WEB["en"][11603]["Text"][0] = "Lamps List main page is here.";
$WEB["en"][11603]["Text"][1] = "Lamps List main page is here.";

$WEB["en"][11604]["Name"] = "My Lamps";
$WEB["en"][11604]["Title"] = "My Lamps";
$WEB["en"][11604]["Root"] = 116;
$WEB["en"][11604]["Node"] = 11604;
$WEB["en"][11604]["Order"] = 4;
$WEB["en"][11604]["Type"] = "Page";
$WEB["en"][11604]["Icon"] = "menu.4.gif";
$WEB["en"][11604]["Text"][0] = "My Lamps main page is here.";
$WEB["en"][11604]["Text"][1] = "My Lamps main page is here.";

$WEB["en"][11605]["Name"] = "Other Lamps";
$WEB["en"][11605]["Title"] = "Other Lamps";
$WEB["en"][11605]["Root"] = 116;
$WEB["en"][11605]["Node"] = 11605;
$WEB["en"][11605]["Order"] = 5;
$WEB["en"][11605]["Type"] = "Page";
$WEB["en"][11605]["Icon"] = "menu.4.gif";
$WEB["en"][11605]["Text"][0] = "Other Lamps main page is here.";
$WEB["en"][11605]["Text"][1] = "Other Lamps main page is here.";

$WEB["en"][117]["Name"] = "Electronic Filters";
$WEB["en"][117]["Title"] = "Electronic Filters";
$WEB["en"][117]["Root"] = 1;
$WEB["en"][117]["Node"] = 117;
$WEB["en"][117]["Order"] = 17;
$WEB["en"][117]["Type"] = "Page";
$WEB["en"][117]["Icon"] = "menu.1.gif";
$WEB["en"][117]["Text"][0] = "Electronic Filters main page is here.";
$WEB["en"][117]["Text"][1] = "Electronic Filters main page is here.";

$WEB["en"][11701]["Name"] = "Electronic Filters, Non Tunable";
$WEB["en"][11701]["Title"] = "Electronic Filters, Non Tunable";
$WEB["en"][11701]["Root"] = 117;
$WEB["en"][11701]["Node"] = 11701;
$WEB["en"][11701]["Order"] = 1;
$WEB["en"][11701]["Type"] = "Page";
$WEB["en"][11701]["Icon"] = "menu.3.gif";
$WEB["en"][11701]["Text"][0] = "Electronic Filters, Non Tunable main page is here.";
$WEB["en"][11701]["Text"][1] = "Electronic Filters, Non Tunable main page is here.";

$WEB["en"][11702]["Name"] = "Create Electronic Filters";
$WEB["en"][11702]["Title"] = "Create Electronic Filters";
$WEB["en"][11702]["Root"] = 117;
$WEB["en"][11702]["Node"] = 11702;
$WEB["en"][11702]["Order"] = 2;
$WEB["en"][11702]["Type"] = "Page";
$WEB["en"][11702]["Icon"] = "menu.5.gif";
$WEB["en"][11702]["Text"][0] = "Create Electronic Filters main page is here.";
$WEB["en"][11702]["Text"][1] = "Create Electronic Filters main page is here.";

$WEB["en"][11703]["Name"] = "Electronic Filters List List";
$WEB["en"][11703]["Title"] = "Electronic Filters List List";
$WEB["en"][11703]["Root"] = 117;
$WEB["en"][11703]["Node"] = 11703;
$WEB["en"][11703]["Order"] = 3;
$WEB["en"][11703]["Type"] = "Page";
$WEB["en"][11703]["Icon"] = "menu.6.gif";
$WEB["en"][11703]["Text"][0] = "Electronic Filters List List main page is here.";
$WEB["en"][11703]["Text"][1] = "Electronic Filters List List main page is here.";

$WEB["en"][11704]["Name"] = "My Electronic Filters";
$WEB["en"][11704]["Title"] = "My Electronic Filters";
$WEB["en"][11704]["Root"] = 117;
$WEB["en"][11704]["Node"] = 11704;
$WEB["en"][11704]["Order"] = 4;
$WEB["en"][11704]["Type"] = "Page";
$WEB["en"][11704]["Icon"] = "menu.4.gif";
$WEB["en"][11704]["Text"][0] = "My Electronic Filters main page is here.";
$WEB["en"][11704]["Text"][1] = "My Electronic Filters main page is here.";

$WEB["en"][11705]["Name"] = "Other Electronic Filters";
$WEB["en"][11705]["Title"] = "Other Electronic Filters";
$WEB["en"][11705]["Root"] = 117;
$WEB["en"][11705]["Node"] = 11705;
$WEB["en"][11705]["Order"] = 5;
$WEB["en"][11705]["Type"] = "Page";
$WEB["en"][11705]["Icon"] = "menu.4.gif";
$WEB["en"][11705]["Text"][0] = "Other Electronic Filters main page is here.";
$WEB["en"][11705]["Text"][1] = "Other Electronic Filters main page is here.";

$WEB["en"][118]["Name"] = "Fuses";
$WEB["en"][118]["Title"] = "Fuses";
$WEB["en"][118]["Root"] = 1;
$WEB["en"][118]["Node"] = 118;
$WEB["en"][118]["Order"] = 18;
$WEB["en"][118]["Type"] = "Page";
$WEB["en"][118]["Icon"] = "menu.1.gif";
$WEB["en"][118]["Text"][0] = "Fuses main page is here.";
$WEB["en"][118]["Text"][1] = "Fuses main page is here.";

$WEB["en"][11801]["Name"] = "Fuses";
$WEB["en"][11801]["Title"] = "Fuses";
$WEB["en"][11801]["Root"] = 118;
$WEB["en"][11801]["Node"] = 11801;
$WEB["en"][11801]["Order"] = 1;
$WEB["en"][11801]["Type"] = "Page";
$WEB["en"][11801]["Icon"] = "menu.3.gif";
$WEB["en"][11801]["Text"][0] = "Fuses main page is here.";
$WEB["en"][11801]["Text"][1] = "Fuses main page is here.";

$WEB["en"][11802]["Name"] = "Create Fuses";
$WEB["en"][11802]["Title"] = "Create Fuses";
$WEB["en"][11802]["Root"] = 118;
$WEB["en"][11802]["Node"] = 11802;
$WEB["en"][11802]["Order"] = 2;
$WEB["en"][11802]["Type"] = "Page";
$WEB["en"][11802]["Icon"] = "menu.5.gif";
$WEB["en"][11802]["Text"][0] = "Create Fuses main page is here.";
$WEB["en"][11802]["Text"][1] = "Create Fuses main page is here.";

$WEB["en"][11803]["Name"] = "Fuses List";
$WEB["en"][11803]["Title"] = "Fuses List";
$WEB["en"][11803]["Root"] = 118;
$WEB["en"][11803]["Node"] = 11803;
$WEB["en"][11803]["Order"] = 3;
$WEB["en"][11803]["Type"] = "Page";
$WEB["en"][11803]["Icon"] = "menu.6.gif";
$WEB["en"][11803]["Text"][0] = "Fuses List main page is here.";
$WEB["en"][11803]["Text"][1] = "Fuses List main page is here.";

$WEB["en"][11804]["Name"] = "My Fuses";
$WEB["en"][11804]["Title"] = "My Fuses";
$WEB["en"][11804]["Root"] = 118;
$WEB["en"][11804]["Node"] = 11804;
$WEB["en"][11804]["Order"] = 4;
$WEB["en"][11804]["Type"] = "Page";
$WEB["en"][11804]["Icon"] = "menu.4.gif";
$WEB["en"][11804]["Text"][0] = "My Fuses main page is here.";
$WEB["en"][11804]["Text"][1] = "My Fuses main page is here.";

$WEB["en"][11805]["Name"] = "Other Fuses";
$WEB["en"][11805]["Title"] = "Other Fuses";
$WEB["en"][11805]["Root"] = 118;
$WEB["en"][11805]["Node"] = 11805;
$WEB["en"][11805]["Order"] = 5;
$WEB["en"][11805]["Type"] = "Page";
$WEB["en"][11805]["Icon"] = "menu.4.gif";
$WEB["en"][11805]["Text"][0] = "Other Fuses main page is here.";
$WEB["en"][11805]["Text"][1] = "Other Fuses main page is here.";

$WEB["en"][119]["Name"] = "Miscellaneous";
$WEB["en"][119]["Title"] = "Miscellaneous";
$WEB["en"][119]["Root"] = 1;
$WEB["en"][119]["Node"] = 119;
$WEB["en"][119]["Order"] = 19;
$WEB["en"][119]["Type"] = "Page";
$WEB["en"][119]["Icon"] = "menu.1.gif";
$WEB["en"][119]["Text"][0] = "Miscellaneous main page is here.";
$WEB["en"][119]["Text"][1] = "Miscellaneous main page is here.";

$WEB["en"][11901]["Name"] = "Miscellaneous Parts";
$WEB["en"][11901]["Title"] = "Miscellaneous Parts";
$WEB["en"][11901]["Root"] = 119;
$WEB["en"][11901]["Node"] = 11901;
$WEB["en"][11901]["Order"] = 1;
$WEB["en"][11901]["Type"] = "Page";
$WEB["en"][11901]["Icon"] = "menu.3.gif";
$WEB["en"][11901]["Text"][0] = "Miscellaneous Parts main page is here.";
$WEB["en"][11901]["Text"][1] = "Miscellaneous Parts main page is here.";

$WEB["en"][11902]["Name"] = "Create Miscellaneous";
$WEB["en"][11902]["Title"] = "Create Miscellaneous";
$WEB["en"][11902]["Root"] = 119;
$WEB["en"][11902]["Node"] = 11902;
$WEB["en"][11902]["Order"] = 2;
$WEB["en"][11902]["Type"] = "Page";
$WEB["en"][11902]["Icon"] = "menu.5.gif";
$WEB["en"][11902]["Text"][0] = "Create Miscellaneous main page is here.";
$WEB["en"][11902]["Text"][1] = "Create Miscellaneous main page is here.";

$WEB["en"][11903]["Name"] = "Miscellaneous List";
$WEB["en"][11903]["Title"] = "Miscellaneous List";
$WEB["en"][11903]["Root"] = 119;
$WEB["en"][11903]["Node"] = 11903;
$WEB["en"][11903]["Order"] = 3;
$WEB["en"][11903]["Type"] = "Page";
$WEB["en"][11903]["Icon"] = "menu.6.gif";
$WEB["en"][11903]["Text"][0] = "Miscellaneous List main page is here.";
$WEB["en"][11903]["Text"][1] = "Miscellaneous List main page is here.";

$WEB["en"][11904]["Name"] = "My Miscellaneous";
$WEB["en"][11904]["Title"] = "My Miscellaneous";
$WEB["en"][11904]["Root"] = 119;
$WEB["en"][11904]["Node"] = 11904;
$WEB["en"][11904]["Order"] = 4;
$WEB["en"][11904]["Type"] = "Page";
$WEB["en"][11904]["Icon"] = "menu.4.gif";
$WEB["en"][11904]["Text"][0] = "My Miscellaneous main page is here.";
$WEB["en"][11904]["Text"][1] = "My Miscellaneous main page is here.";

$WEB["en"][11905]["Name"] = "Other Miscellaneous";
$WEB["en"][11905]["Title"] = "Other Miscellaneous";
$WEB["en"][11905]["Root"] = 119;
$WEB["en"][11905]["Node"] = 11905;
$WEB["en"][11905]["Order"] = 5;
$WEB["en"][11905]["Type"] = "Page";
$WEB["en"][11905]["Icon"] = "menu.4.gif";
$WEB["en"][11905]["Text"][0] = "Other Miscellaneous main page is here.";
$WEB["en"][11905]["Text"][1] = "Other Miscellaneous main page is here.";
	
$WEB["en"][120]["Name"] = "Constant MTBF";
$WEB["en"][120]["Title"] = "Constant MTBF";
$WEB["en"][120]["Root"] = 1;
$WEB["en"][120]["Node"] = 120;
$WEB["en"][120]["Order"] = 20;
$WEB["en"][120]["Type"] = "Page";
$WEB["en"][120]["Icon"] = "menu.1.gif";
$WEB["en"][120]["Text"][0] = "Constant MTBF main page is here.";
$WEB["en"][120]["Text"][1] = "Constant MTBF main page is here.";

$WEB["en"][12001]["Name"] = "Create a New MTBF";
$WEB["en"][12001]["Title"] = "Create a New MTBF";
$WEB["en"][12001]["Root"] = 120;
$WEB["en"][12001]["Node"] = 12001;
$WEB["en"][12001]["Order"] = 1;
$WEB["en"][12001]["Type"] = "Page";
$WEB["en"][12001]["Icon"] = "menu.5.gif";
$WEB["en"][12001]["Text"][0] = "Create a New MTBF main page is here.";
$WEB["en"][12001]["Text"][1] = "Create a New MTBF main page is here.";

$WEB["en"][12002]["Name"] = "Constant MTBF List";
$WEB["en"][12002]["Title"] = "Constant MTBF List";
$WEB["en"][12002]["Root"] = 120;
$WEB["en"][12002]["Node"] = 12002;
$WEB["en"][12002]["Order"] = 2;
$WEB["en"][12002]["Type"] = "Page";
$WEB["en"][12002]["Icon"] = "menu.6.gif";
$WEB["en"][12002]["Text"][0] = "Constant MTBF List main page is here.";
$WEB["en"][12002]["Text"][1] = "Constant MTBF List main page is here.";

$WEB["en"][12003]["Name"] = "My Constant MTBF";
$WEB["en"][12003]["Title"] = "My Constant MTBF";
$WEB["en"][12003]["Root"] = 120;
$WEB["en"][12003]["Node"] = 12003;
$WEB["en"][12003]["Order"] = 3;
$WEB["en"][12003]["Type"] = "Page";
$WEB["en"][12003]["Icon"] = "menu.4.gif";
$WEB["en"][12003]["Text"][0] = "My Constant MTBF main page is here.";
$WEB["en"][12003]["Text"][1] = "My Constant MTBF main page is here.";

$WEB["en"][12004]["Name"] = "Other Constant MTBF";
$WEB["en"][12004]["Title"] = "Other Constant MTBF";
$WEB["en"][12004]["Root"] = 120;
$WEB["en"][12004]["Node"] = 12004;
$WEB["en"][12004]["Order"] = 4;
$WEB["en"][12004]["Type"] = "Page";
$WEB["en"][12004]["Icon"] = "menu.4.gif";
$WEB["en"][12004]["Text"][0] = "Other Constant MTBF main page is here.";
$WEB["en"][12004]["Text"][1] = "Other Constant MTBF main page is here.";

$WEB["en"][121]["Name"] = "Power Unit";
$WEB["en"][121]["Title"] = "Power Unit";
$WEB["en"][121]["Root"] = 1;
$WEB["en"][121]["Node"] = 121;
$WEB["en"][121]["Order"] = 21;
$WEB["en"][121]["Type"] = "Page";
$WEB["en"][121]["Icon"] = "menu.1.gif";
$WEB["en"][121]["Text"][0] = "Power Unit main page is here.";
$WEB["en"][121]["Text"][1] = "Power Unit main page is here.";

$WEB["en"][12101]["Name"] = "Create Power Unit";
$WEB["en"][12101]["Title"] = "Create Power Unit";
$WEB["en"][12101]["Root"] = 121;
$WEB["en"][12101]["Node"] = 12101;
$WEB["en"][12101]["Order"] = 1;
$WEB["en"][12101]["Type"] = "Page";
$WEB["en"][12101]["Icon"] = "menu.5.gif";
$WEB["en"][12101]["Text"][0] = "Create Power Unit main page is here.";
$WEB["en"][12101]["Text"][1] = "Create Power Unit main page is here.";

$WEB["en"][12102]["Name"] = "Power Unit List";
$WEB["en"][12102]["Title"] = "Power Unit List";
$WEB["en"][12102]["Root"] = 121;
$WEB["en"][12102]["Node"] = 12102;
$WEB["en"][12102]["Order"] = 2;
$WEB["en"][12102]["Type"] = "Page";
$WEB["en"][12102]["Icon"] = "menu.6.gif";
$WEB["en"][12102]["Text"][0] = "Power Unit List main page is here.";
$WEB["en"][12102]["Text"][1] = "Power Unit List main page is here.";

$WEB["en"][12103]["Name"] = "My Power Unit";
$WEB["en"][12103]["Title"] = "My Power Unit";
$WEB["en"][12103]["Root"] = 121;
$WEB["en"][12103]["Node"] = 12103;
$WEB["en"][12103]["Order"] = 3;
$WEB["en"][12103]["Type"] = "Page";
$WEB["en"][12103]["Icon"] = "menu.4.gif";
$WEB["en"][12103]["Text"][0] = "My Power Unit main page is here.";
$WEB["en"][12103]["Text"][1] = "My Power Unit main page is here.";

$WEB["en"][12104]["Name"] = "Other Power Unit";
$WEB["en"][12104]["Title"] = "Other Power Unit";
$WEB["en"][12104]["Root"] = 121;
$WEB["en"][12104]["Node"] = 12104;
$WEB["en"][12104]["Order"] = 4;
$WEB["en"][12104]["Type"] = "Page";
$WEB["en"][12104]["Icon"] = "menu.4.gif";
$WEB["en"][12104]["Text"][0] = "Other Power Unit main page is here.";
$WEB["en"][12104]["Text"][1] = "Other Power Unit main page is here.";

$WEB["en"][122]["Name"] = "Battery Unit";
$WEB["en"][122]["Title"] = "Battery Unit";
$WEB["en"][122]["Root"] = 1;
$WEB["en"][122]["Node"] = 122;
$WEB["en"][122]["Order"] = 22;
$WEB["en"][122]["Type"] = "Page";
$WEB["en"][122]["Icon"] = "menu.1.gif";
$WEB["en"][122]["Text"][0] = "Battery Unit main page is here.";
$WEB["en"][122]["Text"][1] = "Battery Unit main page is here.";

$WEB["en"][12201]["Name"] = "Create Battery Unit";
$WEB["en"][12201]["Title"] = "Create Battery Unit";
$WEB["en"][12201]["Root"] = 122;
$WEB["en"][12201]["Node"] = 12201;
$WEB["en"][12201]["Order"] = 1;
$WEB["en"][12201]["Type"] = "Page";
$WEB["en"][12201]["Icon"] = "menu.5.gif";
$WEB["en"][12201]["Text"][0] = "Create Battery Unit main page is here.";
$WEB["en"][12201]["Text"][1] = "Create Battery Unit main page is here.";

$WEB["en"][12202]["Name"] = "Battery Unit List";
$WEB["en"][12202]["Title"] = "Battery Unit List";
$WEB["en"][12202]["Root"] = 122;
$WEB["en"][12202]["Node"] = 12202;
$WEB["en"][12202]["Order"] = 2;
$WEB["en"][12202]["Type"] = "Page";
$WEB["en"][12202]["Icon"] = "menu.6.gif";
$WEB["en"][12202]["Text"][0] = "Battery Unit List main page is here.";
$WEB["en"][12202]["Text"][1] = "Battery Unit List main page is here.";

$WEB["en"][12203]["Name"] = "My Battery Unit";
$WEB["en"][12203]["Title"] = "My Battery Unit";
$WEB["en"][12203]["Root"] = 122;
$WEB["en"][12203]["Node"] = 12203;
$WEB["en"][12203]["Order"] = 3;
$WEB["en"][12203]["Type"] = "Page";
$WEB["en"][12203]["Icon"] = "menu.4.gif";
$WEB["en"][12203]["Text"][0] = "My Battery Unit main page is here.";
$WEB["en"][12203]["Text"][1] = "My Battery Unit main page is here.";

$WEB["en"][12204]["Name"] = "Other Battery Unit";
$WEB["en"][12204]["Title"] = "Other Battery Unit";
$WEB["en"][12204]["Root"] = 122;
$WEB["en"][12204]["Node"] = 12204;
$WEB["en"][12204]["Order"] = 4;
$WEB["en"][12204]["Type"] = "Page";
$WEB["en"][12204]["Icon"] = "menu.4.gif";
$WEB["en"][12204]["Text"][0] = "Other Battery Unit main page is here.";
$WEB["en"][12204]["Text"][1] = "Other Battery Unit main page is here.";

$WEB["en"][123]["Name"] = "Control Unit";
$WEB["en"][123]["Title"] = "Control Unit";
$WEB["en"][123]["Root"] = 1;
$WEB["en"][123]["Node"] = 123;
$WEB["en"][123]["Order"] = 23;
$WEB["en"][123]["Type"] = "Page";
$WEB["en"][123]["Icon"] = "menu.1.gif";
$WEB["en"][123]["Text"][0] = "Control Unit main page is here.";
$WEB["en"][123]["Text"][1] = "Control Unit main page is here.";

$WEB["en"][12301]["Name"] = "Create Control Unit";
$WEB["en"][12301]["Title"] = "Create Control Unit";
$WEB["en"][12301]["Root"] = 123;
$WEB["en"][12301]["Node"] = 12301;
$WEB["en"][12301]["Order"] = 1;
$WEB["en"][12301]["Type"] = "Page";
$WEB["en"][12301]["Icon"] = "menu.5.gif";
$WEB["en"][12301]["Text"][0] = "Create Control Unit main page is here.";
$WEB["en"][12301]["Text"][1] = "Create Control Unit main page is here.";

$WEB["en"][12302]["Name"] = "Control Unit List";
$WEB["en"][12302]["Title"] = "Control Unit List";
$WEB["en"][12302]["Root"] = 123;
$WEB["en"][12302]["Node"] = 12302;
$WEB["en"][12302]["Order"] = 2;
$WEB["en"][12302]["Type"] = "Page";
$WEB["en"][12302]["Icon"] = "menu.6.gif";
$WEB["en"][12302]["Text"][0] = "Control Unit List main page is here.";
$WEB["en"][12302]["Text"][1] = "Control Unit List main page is here.";

$WEB["en"][12303]["Name"] = "My Control Unit";
$WEB["en"][12303]["Title"] = "My Control Unit";
$WEB["en"][12303]["Root"] = 123;
$WEB["en"][12303]["Node"] = 12303;
$WEB["en"][12303]["Order"] = 3;
$WEB["en"][12303]["Type"] = "Page";
$WEB["en"][12303]["Icon"] = "menu.4.gif";
$WEB["en"][12303]["Text"][0] = "My Control Unit main page is here.";
$WEB["en"][12303]["Text"][1] = "My Control Unit main page is here.";

$WEB["en"][12304]["Name"] = "Other Control Unit";
$WEB["en"][12304]["Title"] = "Other Control Unit";
$WEB["en"][12304]["Root"] = 123;
$WEB["en"][12304]["Node"] = 12304;
$WEB["en"][12304]["Order"] = 4;
$WEB["en"][12304]["Type"] = "Page";
$WEB["en"][12304]["Icon"] = "menu.4.gif";
$WEB["en"][12304]["Text"][0] = "Other Control Unit main page is here.";
$WEB["en"][12304]["Text"][1] = "Other Control Unit main page is here.";

$WEB["en"][124]["Name"] = "Display Unit";
$WEB["en"][124]["Title"] = "Display Unit";
$WEB["en"][124]["Root"] = 1;
$WEB["en"][124]["Node"] = 124;
$WEB["en"][124]["Order"] = 24;
$WEB["en"][124]["Type"] = "Page";
$WEB["en"][124]["Icon"] = "menu.1.gif";
$WEB["en"][124]["Text"][0] = "Display Unit main page is here.";
$WEB["en"][124]["Text"][1] = "Display Unit main page is here.";

$WEB["en"][12401]["Name"] = "Create Display Unit";
$WEB["en"][12401]["Title"] = "Create Display Unit";
$WEB["en"][12401]["Root"] = 124;
$WEB["en"][12401]["Node"] = 12401;
$WEB["en"][12401]["Order"] = 1;
$WEB["en"][12401]["Type"] = "Page";
$WEB["en"][12401]["Icon"] = "menu.5.gif";
$WEB["en"][12401]["Text"][0] = "Create Display Unit main page is here.";
$WEB["en"][12401]["Text"][1] = "Create Display Unit main page is here.";

$WEB["en"][12402]["Name"] = "Display Unit List";
$WEB["en"][12402]["Title"] = "Display Unit List";
$WEB["en"][12402]["Root"] = 124;
$WEB["en"][12402]["Node"] = 12402;
$WEB["en"][12402]["Order"] = 2;
$WEB["en"][12402]["Type"] = "Page";
$WEB["en"][12402]["Icon"] = "menu.6.gif";
$WEB["en"][12402]["Text"][0] = "Display Unit List main page is here.";
$WEB["en"][12402]["Text"][1] = "Display Unit List main page is here.";

$WEB["en"][12403]["Name"] = "My Display Unit";
$WEB["en"][12403]["Title"] = "My Display Unit";
$WEB["en"][12403]["Root"] = 124;
$WEB["en"][12403]["Node"] = 12403;
$WEB["en"][12403]["Order"] = 3;
$WEB["en"][12403]["Type"] = "Page";
$WEB["en"][12403]["Icon"] = "menu.4.gif";
$WEB["en"][12403]["Text"][0] = "My Display Unit main page is here.";
$WEB["en"][12403]["Text"][1] = "My Display Unit main page is here.";

$WEB["en"][12404]["Name"] = "Other Display Unit";
$WEB["en"][12404]["Title"] = "Other Display Unit";
$WEB["en"][12404]["Root"] = 124;
$WEB["en"][12404]["Node"] = 12404;
$WEB["en"][12404]["Order"] = 4;
$WEB["en"][12404]["Type"] = "Page";
$WEB["en"][12404]["Icon"] = "menu.4.gif";
$WEB["en"][12404]["Text"][0] = "Other Display Unit main page is here.";
$WEB["en"][12404]["Text"][1] = "Other Display Unit main page is here.";

$WEB["en"][125]["Name"] = "Internal Unit";
$WEB["en"][125]["Title"] = "Internal Unit";
$WEB["en"][125]["Root"] = 1;
$WEB["en"][125]["Node"] = 125;
$WEB["en"][125]["Order"] = 25;
$WEB["en"][125]["Type"] = "Page";
$WEB["en"][125]["Icon"] = "menu.1.gif";
$WEB["en"][125]["Text"][0] = "Internal Unit main page is here.";
$WEB["en"][125]["Text"][1] = "Internal Unit main page is here.";

$WEB["en"][12501]["Name"] = "Create Internal Unit";
$WEB["en"][12501]["Title"] = "Create Internal Unit";
$WEB["en"][12501]["Root"] = 125;
$WEB["en"][12501]["Node"] = 12501;
$WEB["en"][12501]["Order"] = 1;
$WEB["en"][12501]["Type"] = "Page";
$WEB["en"][12501]["Icon"] = "menu.5.gif";
$WEB["en"][12501]["Text"][0] = "Create Internal Unit main page is here.";
$WEB["en"][12501]["Text"][1] = "Create Internal Unit main page is here.";

$WEB["en"][12502]["Name"] = "Internal Unit List";
$WEB["en"][12502]["Title"] = "Internal Unit List";
$WEB["en"][12502]["Root"] = 125;
$WEB["en"][12502]["Node"] = 12502;
$WEB["en"][12502]["Order"] = 2;
$WEB["en"][12502]["Type"] = "Page";
$WEB["en"][12502]["Icon"] = "menu.6.gif";
$WEB["en"][12502]["Text"][0] = "Internal Unit List main page is here.";
$WEB["en"][12502]["Text"][1] = "Internal Unit List main page is here.";

$WEB["en"][12503]["Name"] = "My Internal Unit";
$WEB["en"][12503]["Title"] = "My Internal Unit";
$WEB["en"][12503]["Root"] = 125;
$WEB["en"][12503]["Node"] = 12503;
$WEB["en"][12503]["Order"] = 3;
$WEB["en"][12503]["Type"] = "Page";
$WEB["en"][12503]["Icon"] = "menu.4.gif";
$WEB["en"][12503]["Text"][0] = "My Internal Unit main page is here.";
$WEB["en"][12503]["Text"][1] = "My Internal Unit main page is here.";

$WEB["en"][12504]["Name"] = "Other Internal Unit";
$WEB["en"][12504]["Title"] = "Other Internal Unit";
$WEB["en"][12504]["Root"] = 125;
$WEB["en"][12504]["Node"] = 12504;
$WEB["en"][12504]["Order"] = 4;
$WEB["en"][12504]["Type"] = "Page";
$WEB["en"][12504]["Icon"] = "menu.4.gif";
$WEB["en"][12504]["Text"][0] = "Other Internal Unit main page is here.";
$WEB["en"][12504]["Text"][1] = "Other Internal Unit main page is here.";

$WEB["en"][126]["Name"] = "External Unit";
$WEB["en"][126]["Title"] = "External Unit";
$WEB["en"][126]["Root"] = 1;
$WEB["en"][126]["Node"] = 126;
$WEB["en"][126]["Order"] = 26;
$WEB["en"][126]["Type"] = "Page";
$WEB["en"][126]["Icon"] = "menu.1.gif";
$WEB["en"][126]["Text"][0] = "External Unit main page is here.";
$WEB["en"][126]["Text"][1] = "External Unit main page is here.";

$WEB["en"][12601]["Name"] = "Create External Unit";
$WEB["en"][12601]["Title"] = "Create External Unit";
$WEB["en"][12601]["Root"] = 126;
$WEB["en"][12601]["Node"] = 12601;
$WEB["en"][12601]["Order"] = 1;
$WEB["en"][12601]["Type"] = "Page";
$WEB["en"][12601]["Icon"] = "menu.5.gif";
$WEB["en"][12601]["Text"][0] = "Create External Unit main page is here.";
$WEB["en"][12601]["Text"][1] = "Create External Unit main page is here.";

$WEB["en"][12602]["Name"] = "External Unit List";
$WEB["en"][12602]["Title"] = "External Unit List";
$WEB["en"][12602]["Root"] = 126;
$WEB["en"][12602]["Node"] = 12602;
$WEB["en"][12602]["Order"] = 2;
$WEB["en"][12602]["Type"] = "Page";
$WEB["en"][12602]["Icon"] = "menu.6.gif";
$WEB["en"][12602]["Text"][0] = "External Unit List main page is here.";
$WEB["en"][12602]["Text"][1] = "External Unit List main page is here.";

$WEB["en"][12603]["Name"] = "My External Unit";
$WEB["en"][12603]["Title"] = "My External Unit";
$WEB["en"][12603]["Root"] = 126;
$WEB["en"][12603]["Node"] = 12603;
$WEB["en"][12603]["Order"] = 3;
$WEB["en"][12603]["Type"] = "Page";
$WEB["en"][12603]["Icon"] = "menu.4.gif";
$WEB["en"][12603]["Text"][0] = "My External Unit main page is here.";
$WEB["en"][12603]["Text"][1] = "My External Unit main page is here.";

$WEB["en"][12604]["Name"] = "Other External Unit";
$WEB["en"][12604]["Title"] = "Other External Unit";
$WEB["en"][12604]["Root"] = 126;
$WEB["en"][12604]["Node"] = 12604;
$WEB["en"][12604]["Order"] = 4;
$WEB["en"][12604]["Type"] = "Page";
$WEB["en"][12604]["Icon"] = "menu.4.gif";
$WEB["en"][12604]["Text"][0] = "Other External Unit main page is here.";
$WEB["en"][12604]["Text"][1] = "Other External Unit main page is here.";

$WEB["en"][127]["Name"] = "Input Unit";
$WEB["en"][127]["Title"] = "Input Unit";
$WEB["en"][127]["Root"] = 1;
$WEB["en"][127]["Node"] = 127;
$WEB["en"][127]["Order"] = 27;
$WEB["en"][127]["Type"] = "Page";
$WEB["en"][127]["Icon"] = "menu.1.gif";
$WEB["en"][127]["Text"][0] = "Input Unit main page is here.";
$WEB["en"][127]["Text"][1] = "Input Unit main page is here.";

$WEB["en"][12701]["Name"] = "Create Input Unit";
$WEB["en"][12701]["Title"] = "Create Input Unit";
$WEB["en"][12701]["Root"] = 127;
$WEB["en"][12701]["Node"] = 12701;
$WEB["en"][12701]["Order"] = 1;
$WEB["en"][12701]["Type"] = "Page";
$WEB["en"][12701]["Icon"] = "menu.5.gif";
$WEB["en"][12701]["Text"][0] = "Create Input Unit main page is here.";
$WEB["en"][12701]["Text"][1] = "Create Input Unit main page is here.";

$WEB["en"][12702]["Name"] = "Input Unit List";
$WEB["en"][12702]["Title"] = "Input Unit List";
$WEB["en"][12702]["Root"] = 127;
$WEB["en"][12702]["Node"] = 12702;
$WEB["en"][12702]["Order"] = 2;
$WEB["en"][12702]["Type"] = "Page";
$WEB["en"][12702]["Icon"] = "menu.6.gif";
$WEB["en"][12702]["Text"][0] = "Input Unit List main page is here.";
$WEB["en"][12702]["Text"][1] = "Input Unit List main page is here.";

$WEB["en"][12703]["Name"] = "My Input Unit";
$WEB["en"][12703]["Title"] = "My Input Unit";
$WEB["en"][12703]["Root"] = 127;
$WEB["en"][12703]["Node"] = 12703;
$WEB["en"][12703]["Order"] = 3;
$WEB["en"][12703]["Type"] = "Page";
$WEB["en"][12703]["Icon"] = "menu.4.gif";
$WEB["en"][12703]["Text"][0] = "My Input Unit main page is here.";
$WEB["en"][12703]["Text"][1] = "My Input Unit main page is here.";

$WEB["en"][12704]["Name"] = "Other Input Unit";
$WEB["en"][12704]["Title"] = "Other Input Unit";
$WEB["en"][12704]["Root"] = 127;
$WEB["en"][12704]["Node"] = 12704;
$WEB["en"][12704]["Order"] = 4;
$WEB["en"][12704]["Type"] = "Page";
$WEB["en"][12704]["Icon"] = "menu.4.gif";
$WEB["en"][12704]["Text"][0] = "Other Input Unit main page is here.";
$WEB["en"][12704]["Text"][1] = "Other Input Unit main page is here.";

$WEB["en"][128]["Name"] = "Output Unit";
$WEB["en"][128]["Title"] = "Output Unit";
$WEB["en"][128]["Root"] = 1;
$WEB["en"][128]["Node"] = 128;
$WEB["en"][128]["Order"] = 28;
$WEB["en"][128]["Type"] = "Page";
$WEB["en"][128]["Icon"] = "menu.1.gif";
$WEB["en"][128]["Text"][0] = "Output Unit main page is here.";
$WEB["en"][128]["Text"][1] = "Output Unit main page is here.";

$WEB["en"][12801]["Name"] = "Create Output Unit";
$WEB["en"][12801]["Title"] = "Create Output Unit";
$WEB["en"][12801]["Root"] = 128;
$WEB["en"][12801]["Node"] = 12801;
$WEB["en"][12801]["Order"] = 1;
$WEB["en"][12801]["Type"] = "Page";
$WEB["en"][12801]["Icon"] = "menu.5.gif";
$WEB["en"][12801]["Text"][0] = "Create Output Unit main page is here.";
$WEB["en"][12801]["Text"][1] = "Create Output Unit main page is here.";

$WEB["en"][12802]["Name"] = "Output Unit List";
$WEB["en"][12802]["Title"] = "Output Unit List";
$WEB["en"][12802]["Root"] = 128;
$WEB["en"][12802]["Node"] = 12802;
$WEB["en"][12802]["Order"] = 2;
$WEB["en"][12802]["Type"] = "Page";
$WEB["en"][12802]["Icon"] = "menu.6.gif";
$WEB["en"][12802]["Text"][0] = "Output Unit List main page is here.";
$WEB["en"][12802]["Text"][1] = "Output Unit List main page is here.";

$WEB["en"][12803]["Name"] = "My Output Unit";
$WEB["en"][12803]["Title"] = "My Output Unit";
$WEB["en"][12803]["Root"] = 128;
$WEB["en"][12803]["Node"] = 12803;
$WEB["en"][12803]["Order"] = 3;
$WEB["en"][12803]["Type"] = "Page";
$WEB["en"][12803]["Icon"] = "menu.4.gif";
$WEB["en"][12803]["Text"][0] = "My Output Unit main page is here.";
$WEB["en"][12803]["Text"][1] = "My Output Unit main page is here.";

$WEB["en"][12804]["Name"] = "Other Output Unit";
$WEB["en"][12804]["Title"] = "Other Output Unit";
$WEB["en"][12804]["Root"] = 128;
$WEB["en"][12804]["Node"] = 12804;
$WEB["en"][12804]["Order"] = 4;
$WEB["en"][12804]["Type"] = "Page";
$WEB["en"][12804]["Icon"] = "menu.4.gif";
$WEB["en"][12804]["Text"][0] = "Other Output Unit main page is here.";
$WEB["en"][12804]["Text"][1] = "Other Output Unit main page is here.";

$WEB["en"][129]["Name"] = "CPU Unit";
$WEB["en"][129]["Title"] = "CPU Unit";
$WEB["en"][129]["Root"] = 1;
$WEB["en"][129]["Node"] = 129;
$WEB["en"][129]["Order"] = 29;
$WEB["en"][129]["Type"] = "Page";
$WEB["en"][129]["Icon"] = "menu.1.gif";
$WEB["en"][129]["Text"][0] = "CPU Unit main page is here.";
$WEB["en"][129]["Text"][1] = "CPU Unit main page is here.";

$WEB["en"][12901]["Name"] = "Create CPU Unit";
$WEB["en"][12901]["Title"] = "Create CPU Unit";
$WEB["en"][12901]["Root"] = 129;
$WEB["en"][12901]["Node"] = 12901;
$WEB["en"][12901]["Order"] = 1;
$WEB["en"][12901]["Type"] = "Page";
$WEB["en"][12901]["Icon"] = "menu.5.gif";
$WEB["en"][12901]["Text"][0] = "Create CPU Unit main page is here.";
$WEB["en"][12901]["Text"][1] = "Create CPU Unit main page is here.";

$WEB["en"][12902]["Name"] = "CPU Unit List";
$WEB["en"][12902]["Title"] = "CPU Unit List";
$WEB["en"][12902]["Root"] = 129;
$WEB["en"][12902]["Node"] = 12902;
$WEB["en"][12902]["Order"] = 2;
$WEB["en"][12902]["Type"] = "Page";
$WEB["en"][12902]["Icon"] = "menu.6.gif";
$WEB["en"][12902]["Text"][0] = "CPU Unit List main page is here.";
$WEB["en"][12902]["Text"][1] = "CPU Unit List main page is here.";

$WEB["en"][12903]["Name"] = "My CPU Unit";
$WEB["en"][12903]["Title"] = "My CPU Unit";
$WEB["en"][12903]["Root"] = 129;
$WEB["en"][12903]["Node"] = 12903;
$WEB["en"][12903]["Order"] = 3;
$WEB["en"][12903]["Type"] = "Page";
$WEB["en"][12903]["Icon"] = "menu.4.gif";
$WEB["en"][12903]["Text"][0] = "My CPU Unit main page is here.";
$WEB["en"][12903]["Text"][1] = "My CPU Unit main page is here.";

$WEB["en"][12904]["Name"] = "Other CPU Unit";
$WEB["en"][12904]["Title"] = "Other CPU Unit";
$WEB["en"][12904]["Root"] = 129;
$WEB["en"][12904]["Node"] = 12904;
$WEB["en"][12904]["Order"] = 4;
$WEB["en"][12904]["Type"] = "Page";
$WEB["en"][12904]["Icon"] = "menu.4.gif";
$WEB["en"][12904]["Text"][0] = "Other CPU Unit main page is here.";
$WEB["en"][12904]["Text"][1] = "Other CPU Unit main page is here.";

$WEB["en"][130]["Name"] = "Board Unit";
$WEB["en"][130]["Title"] = "Board Unit";
$WEB["en"][130]["Root"] = 1;
$WEB["en"][130]["Node"] = 130;
$WEB["en"][130]["Order"] = 30;
$WEB["en"][130]["Type"] = "Page";
$WEB["en"][130]["Icon"] = "menu.1.gif";
$WEB["en"][130]["Text"][0] = "Board Unit main page is here.";
$WEB["en"][130]["Text"][1] = "Board Unit main page is here.";

$WEB["en"][13001]["Name"] = "Create Board Unit";
$WEB["en"][13001]["Title"] = "Create Board Unit";
$WEB["en"][13001]["Root"] = 130;
$WEB["en"][13001]["Node"] = 13001;
$WEB["en"][13001]["Order"] = 1;
$WEB["en"][13001]["Type"] = "Page";
$WEB["en"][13001]["Icon"] = "menu.5.gif";
$WEB["en"][13001]["Text"][0] = "Create Board Unit main page is here.";
$WEB["en"][13001]["Text"][1] = "Create Board Unit main page is here.";

$WEB["en"][13002]["Name"] = "Board Unit List";
$WEB["en"][13002]["Title"] = "Board Unit List";
$WEB["en"][13002]["Root"] = 130;
$WEB["en"][13002]["Node"] = 13002;
$WEB["en"][13002]["Order"] = 2;
$WEB["en"][13002]["Type"] = "Page";
$WEB["en"][13002]["Icon"] = "menu.6.gif";
$WEB["en"][13002]["Text"][0] = "Board Unit List main page is here.";
$WEB["en"][13002]["Text"][1] = "Board Unit List main page is here.";

$WEB["en"][13003]["Name"] = "My Board Unit";
$WEB["en"][13003]["Title"] = "My Board Unit";
$WEB["en"][13003]["Root"] = 130;
$WEB["en"][13003]["Node"] = 13003;
$WEB["en"][13003]["Order"] = 3;
$WEB["en"][13003]["Type"] = "Page";
$WEB["en"][13003]["Icon"] = "menu.4.gif";
$WEB["en"][13003]["Text"][0] = "My Board Unit main page is here.";
$WEB["en"][13003]["Text"][1] = "My Board Unit main page is here.";

$WEB["en"][13004]["Name"] = "Other Board Unit";
$WEB["en"][13004]["Title"] = "Other Board Unit";
$WEB["en"][13004]["Root"] = 130;
$WEB["en"][13004]["Node"] = 13004;
$WEB["en"][13004]["Order"] = 4;
$WEB["en"][13004]["Type"] = "Page";
$WEB["en"][13004]["Icon"] = "menu.4.gif";
$WEB["en"][13004]["Text"][0] = "Other Board Unit main page is here.";
$WEB["en"][13004]["Text"][1] = "Other Board Unit main page is here.";
?>