<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");
	global $URLPE, $template, $mysqli;
	ConnectDb();
?>
<?php
	if(isset($_GET["DATEORDER"]))
	{
		if($_GET["DATEORDER"] > 0 AND $_GET["DATEORDER"] < 4)
		{
			$_SESSION["DATEORDER"] = $_GET["DATEORDER"];
		}
	}

	if(isset($_GET["VIEW1"]))
	{
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["ID"]);
		$xorINVID = $xorCrypt->decrypt($MID);
		print InvoiceView($MID, "INV");
		*/

		$xorCrypt = $_GET["ID"];
		$MID = $xorCrypt;
		$xorINVID = $MID;
		print InvoiceView($MID, "INV");
	}
	else if(isset($_GET["VIEW2"]))
	{
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["ID"]);
		$xorINVID = $xorCrypt->decrypt($MID);
		print InvoiceView($MID, "INV");
		print InvoiceFault($MID, "INV");
		print InvoiceFault2($MID, "INV");
		print InvoiceView($MID, "OUV");
		*/

		$xorCrypt = $_GET["ID"];
		$MID = $xorCrypt;
		$xorINVID = $MID;
		print InvoiceView($MID, "INV");
		print InvoiceFault($MID, "INV");
		print InvoiceFault2($MID, "INV");
		print InvoiceView($MID, "OUV");

	}
	else if(isset($_GET["VIEW3"]))
	{
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["ID"]);
		$xorINVID = $xorCrypt->decrypt($MID);
		print InvoiceFly($MID, "INV");
		*/

		$xorCrypt = $_GET["ID"];
		$MID = $xorCrypt;
		$xorINVID = $MID;
		print InvoiceFly($MID, "INV");
	}
	else if(isset($_GET["VIEW4"]))
	{
		/*
		$xorCrypt = new xorCrypt();
		$xorCrypt->set_key($_SESSION["XCRYPT"]);
		$MID = str_replace(" ", "+",$_GET["ID"]);
		$xorINVID = $xorCrypt->decrypt($MID);
		print InvoiceFlyName($MID, "INV");
		*/

		$xorCrypt = $_GET["ID"];
		$MID = $xorCrypt;
		$xorINVID = $MID;
		print InvoiceFlyName($MID, "INV");
	}
	else
	{
?>
       <table style="margin: 0 auto; border: 0px;" cellpadding="0" cellspacing="1" width="100%">
          <tr> 
            <td>
              <?php 
			  if($_SESSION["ORGID"] == $_SESSION["USRID"] 
			  OR $_SESSION["USERLEVEL"] == "All+Personnel"
			  OR $_SESSION["USERLEVEL"] == "All+One"
			  OR $_SESSION["USERLEVEL"] == "All+Management")
			  {
				/*
			  	$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["ID"]);
				$xorINVID = $xorCrypt->decrypt($MID);
				*/

				if(isset($_GET["ID"]) != '') $xorCrypt = $_GET["ID"];
				else $xorCrypt = 0;
				
				$MID = $xorCrypt;
				$xorINVID = $MID;
			  	
			  	if(isset($_GET["DELETE"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "delete from Refund_INV where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL4='0' AND INVCTRL5='0' AND INVCTRL6='0' AND INVCTRL7='0' AND INVCTRL8='0' AND INVCTRL9='0' AND INVCTRL10='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP9"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL9 = '".$_SESSION["USRID"]."', INVCTRLT9='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL9='0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP90"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL9 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL9>'0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP8"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL8 = '".$_SESSION["USRID"]."', INVCTRLT8='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL8='0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP80"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL8 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL8>'0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP7"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL7 = '".$_SESSION["USRID"]."', INVCTRLT7='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL7='0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP70"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL7 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL7>'0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP6"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL6 = '".$_SESSION["USRID"]."', INVCTRLT6='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL6='0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP60"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL6 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4>'0' AND INVCTRL5='0' AND INVCTRL6>'0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP4"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL4 = '".$_SESSION["USRID"]."', INVCTRLT4='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0' AND INVCTRL4='0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP3"]) AND isset($_GET["ID"]))
			  	{ 
			  		$str = "update Refund_INV set INVCTRL3 = '".$_SESSION["USRID"]."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3='0')";
			  		QueryDb($str);

			  		InvoiceCopy($_GET["ID"]);
			  	}
			  	else if(isset($_GET["STEP30"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL3 = '0', INVCTRL4 = '0', INVCTRL5 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2>'0' AND INVCTRL3>'0')";
			  		QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP2"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL2 = '".$_SESSION["USRID"]."', INVCTRLT2='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL2='0' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP1"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL1 = '".$_SESSION["USRID"]."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP0"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL1 = '0', INVCTRL2 = '0' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP10"]) AND isset($_GET["ID"]) AND ($_SESSION["ORGID"] == $_SESSION["USRID"] OR $_SESSION["USERLEVEL"] == "All+Management"))
			  	{
			  		$str = "update Refund_INV set INVCTRL10='".$_SESSION["USRID"]."', INVCTRLT10='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVORGID ='".$_SESSION["ORGID"]."')";
					QueryDb($str);
			  	}
			  	
			  	if(isset($_GET["FOCUS"]))
				{
					SystemInvoiceViewAll($_GET["FOCUS"]);
				}	
				else
				{
					SystemInvoiceViewAll("");
				}	
			  }
			  else
			  {
				/*
			  	$xorCrypt = new xorCrypt();
				$xorCrypt->set_key($_SESSION["XCRYPT"]);
				$MID = str_replace(" ", "+",$_GET["ID"]);
				$xorINVID = $xorCrypt->decrypt($MID);
				*/

				$xorCrypt = $_GET["ID"];
				$MID = $xorCrypt;
				$xorINVID = $MID;
			  	
			  	if(isset($_GET["DELETE"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "delete from Refund_INV where (INVID ='".$xorINVID."' AND INVUID='".$_SESSION["USRID"]."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL4='0' AND INVCTRL5='0' AND INVCTRL6='0' AND INVCTRL7='0' AND INVCTRL8='0' AND INVCTRL9='0' AND INVCTRL10='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP3"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL2 = '".$_SESSION["USRID"]."', INVCTRLT2='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVUID='".$_SESSION["USRID"]."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL1>'0' AND INVCTRL2='0' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP2"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL2 = '".$_SESSION["USRID"]."', INVCTRLT2='".date("Y-m-d")."' where (INVID ='".$xorINVID."' AND INVUID='".$_SESSION["USRID"]."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL2='0' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP1"]) AND isset($_GET["ID"]))
			  	{
			  	
			  		$str = "update Refund_INV set INVCTRL1 = '".$_SESSION["USRID"]."' where (INVID ='".$xorINVID."' AND INVUID='".$_SESSION["USRID"]."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	else if(isset($_GET["STEP0"]) AND isset($_GET["ID"]))
			  	{
			  		$str = "update Refund_INV set INVCTRL1 = '0', INVCTRL2 = '0' where (INVID ='".$xorINVID."' AND INVUID='".$_SESSION["USRID"]."' AND INVORGID ='".$_SESSION["ORGID"]."' AND INVCTRL3='0')";
					QueryDb($str);
			  	}
			  	
			  	SystemInvoiceView("SelectTreeBox");
			  }
			  ?>
              </td>
          </tr>
        </table>
<?php
	}
?>