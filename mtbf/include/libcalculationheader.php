<script type="text/javascript">

var regiondb = new Object()
<?php
SelectTreeNodeBoxScript();
?>

function setCities(chooser) {
    var newElem;
    var where = (navigator.appName == "Microsoft Internet Explorer") ? -1 : null;
    var cityChooser = chooser.form.elements["node"];
    while (cityChooser.options.length) {
        cityChooser.remove(0);
    }
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    newElem = document.createElement("option");
    newElem.text = "<?php echo "Select tree's node..."; ?>";
    newElem.value = "";
    cityChooser.add(newElem, where);
    if (choice != "") {
        for (var i = 0; i < db.length; i++) {
            newElem = document.createElement("option");
            newElem.text = db[i].text;
            newElem.value = db[i].value;
            cityChooser.add(newElem, where);
        }
    }
}

/**********
  DOM LEVEL 0 ALTERNATE
 **********
function setCities(chooser) {
    var cityChooser = chooser.form.elements["city"];
    // empty previous settings
    cityChooser.options.length = 0;
    // get chosen value to act as index to regiondb hash table
    var choice = chooser.options[chooser.selectedIndex].value;
    var db = regiondb[choice];
    // insert default first item
    cityChooser.options[0] = new Option("Choose a City:", "", true, false);
    if (choice != "") {
        // loop through array of the hash table entry, and populate options
        for (var i = 0; i < db.length; i++) {
            cityChooser.options[i + 1] = new Option(db[i].text, db[i].value);
        }
    }
}
**********/
</script>
	  <?php 
	  	//**********************
	  	$controlpost = 1;
		$LOG = "";
		$LOGDATA;
		$new = $_POST;
		foreach($new as $key => $v)
		{
			if($key != "CEDIT" && $key != "RESULT" && $key != "ADD1" && $key != "CompInfo" && $key != "CompName" && $key != "CompCost" && $key != "CompPFTA" && $key != "node" && $key != "tree" && $key != "LOG" && $key != "PHPSESSID" && $key != "Submit" && $key != "SECTION" && $key != "PART" && $key != "SECTIONNO" && $key != "PARTNO" && $key != "LANGUAGE" && $key != "MSID" && $key != "MSSID")
			{
				$LOG .= "[".$key." = ".$_POST[$key]."] ";
				$LOGDATA[$key] = $_POST[$key];
				if($_POST[$key] == "")$controlpost = 0;
			}
			//print $key." = ".$_POST[$key]."<br>";
			
		}
		$LOGTEXT = serialize($LOGDATA);
		//echo $LOG;
		$SECTION = $_POST["SECTION"];
		$PART = $_POST["PART"];
		//**********************
	  ?>
<table border="0" class="FormWhite" width="100%"><tr><td>
<fieldset>
<legend><strong><?php if($_POST["CEDIT"] > 0)echo $_LANG["Update"]; else echo $_LANG["Calculation"]; print " (".$WEB[$language][$page]["Title"].")";?></strong></legend>
<table border="0" width="100%"  class="Yazi2">
  <tr>
    <td>
	<?php
	  	//**********************
		echo "############################<br>";
		echo "############ ".$_LANG["Log"]." ############<br>";
		echo $LOG;
		//$SECTION = $_POST["SECTION"];
		//$PART = $_POST["PART"];
		echo "<br>############ ".$_LANG["Log"]." ############<br>";
		echo "############################<br><br>";
		//echo "<h2>".$_LANG['Result']." = ".$result." <small>".$_LANG['FailuresHours']."</small></h2>";
		//**********************	
	?>
