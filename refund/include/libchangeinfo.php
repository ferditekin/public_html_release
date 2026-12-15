<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	global $URLPE, $template, $HOSTNAME, $mysqli;
	ConnectDb();
?>
<?php
if(isset($_SESSION["USRNM"]))
{
	if(isset($_GET['Registered']))
	{
		echo '<table width="100%" border="0" cellpadding="0"><tr><td align="center" valign="top">';
		echo '<fieldset><legend>
			<b><img src="'.$HOSTNAME.$template.'status_online_blue.gif" width="16" height="16" alt="'.$_LANG["ChangeInfo"].'" style="margin: 0 auto; border: 0px;" /> '.$_LANG["ChangeInfo"].'</b>
			</legend>';
		ActivateNewAccount($_GET['Registered']);
		echo '</fieldset></td></tr></table>';
	}
	else if( isset($_POST['submit']))
	{
		if( 1 )
		{
			if(!isset($_POST['password'])) $_POST['password'] = "";
			if(!isset($_POST['passwordconfirm'])) $_POST['passwordconfirm'] = "";
			if(!isset($_POST['uname'])) $_POST['uname'] = "";
			if(!isset($_POST['usirname'])) $_POST['usirname'] = "";
			if(!isset($_POST['company'])) $_POST['company'] = "";
			if(!isset($_POST['companyaddress'])) $_POST['companyaddress'] = "";
			if(!isset($_POST['companytelephone'])) $_POST['companytelephone'] = "";
			if(!isset($_POST['companybankname'])) $_POST['companybankname'] = "";
			if(!isset($_POST['companybankno'])) $_POST['companybankno'] = "";
			if(!isset($_POST['companytaxsplace'])) $_POST['companytaxsplace'] = "";
			if(!isset($_POST['companytaxsno'])) $_POST['companytaxsno'] = "";
			if(!isset($_POST['companybillserial'])) $_POST['companybillserial'] = "";
			if(!isset($_POST['companybillno'])) $_POST['companybillno'] = "";
			echo '<table width="100%" border="0" cellpadding="0"><tr><td align="center" valign="top">';
			echo '		  <fieldset><legend>
			<b><img src="'.$HOSTNAME.$template.'status_online_blue.gif" width="16" height="16" alt="'.$_LANG["ChangeInfo"].'" style="margin: 0 auto; border: 0px;" /> '.$_LANG["ChangeInfo"].'</b>
			</legend>';
			echo ChangeInformation2($_POST['email'], $_POST['password'], $_POST['passwordconfirm'], $_POST['uname'], $_POST['usirname'], 
			$_POST['company'], $_POST['companysite'], $_POST['companyaddress'], $_POST['companytelephone'], $_POST['companyfaxs'], $_POST['companybankname'], 
			$_POST['companybankno'], $_POST['companytaxsplace'], $_POST['companytaxsno'], $_POST['companybillserial'], $_POST['companybillno']);
			echo '</fieldset></td></tr></table>';
			unset($_SESSION['security_code']);
		}
	}
else {
?>

<?php
	$str = "select * from Refund_User where (UID='".$_SESSION["USRID"]."')";
	$Row = FetchDb($str);
?>
<form action="" method="post" name="form7" id="form7">
      <table width="100%" border="0" cellpadding="0">
        <tr>
          <td >
		  <fieldset><legend><b>
		  <img src="<?php print $HOSTNAME.$template; ?>status_online_blue.gif" width="16" height="16" alt="<?php echo $_LANG["ChangeInfo"]; ?>" style="margin: 0 auto; border: 0px;" /> <?php echo $_LANG["ChangeInfo"]; ?></b>
		  </legend>
            <br /><?php echo $_LANG['Notice']['33']; ?>
            <br />
            <br />

            <fieldset>
				<legend><b>* <?php echo $_LANG['Name']; ?></b></legend>
				<table cellpadding="0" cellspacing="3" border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['2']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Name']; ?>:<br />
						<input type="text"  name="uname" size="25" maxlength="50" value="<?php echo $Row->UNAME; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Sirname']; ?>:<br />
						<input type="text"  name="usirname" size="25" maxlength="50" value="<?php echo $Row->USIRNAME; ?>" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
			<br />
            <fieldset>
				<legend><b>* <?php echo $_LANG['emailAddress']; ?></b></legend>
				<table cellpadding="0" cellspacing="3" style="margin: 0 auto; border: 0px;" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['3']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['4']; ?>:<br />
						<input type="text"  name="xemail" size="25"  disabled="disabled" value="<?php echo $Row->UIN; ?>" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['5']; ?>:<br />
						<input type="text"  name="xemailconfirm" size="25" disabled="disabled"  value="<?php echo $Row->UIN; ?>" dir="ltr" />
					</td>
				</tr>
				</table>
			</fieldset>

            <?php
				if($Row->ORGID == 0)
				{
					$Action = $HOSTNAME."index.php?".encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;SUPPORT=OK";
			?>
			<br />
            <fieldset>
				<legend><b>Firma Bilgileri</b></legend>
            <table cellpadding="0" cellspacing="3" border="0" width="100%">
              <tr> 
                <td colspan="2"> 
                  Üyelik işleminizi tamamladığınız için teşekkür ederiz. 
                  <br /><br />
                  <span style="color: #3bae0e"><b>1.</b> Vergi istisnası konusunda firmalara hizmet sağlıyorsanız <b>Firma Üyeliğiniz</b> için lütfen bizimle iletişime geçiniz. İletişim yöntemi olarak sol tarafta bulunan menünün alt tarafında yer alan <a class="Yazi1" href="<?php print $Action; ?>">Destek Merkezi</a>'ni kullanabilirsiniz.</span>
                  <br /><br />
                  <span style="color: #0327ac"><b>2.</b> Eğer vergi istisnası hizmeti veren bir firmadan hizmet almak istiyorsanız aşağıdaki firmalardan bir tanesini seçerek size hizmet vermesini sağlayabilirsiniz. Seçim işleminden sonra <b>"Bilgilerimi değiştir"</b> tuşuna basın ve talebinizi kaydedin. Talebiniz kabul edildikten sonra bu alanda firma bilgilerinizi doldurmanız için detaylı bir bölüm açılacaktır.
                 <br /><br /></span>
				 <span style="color: #666666">
                 <b>Vergi İstisnası Hizmeti Veren Firmalar:</b><br />
				<?php
					$QueryS = "select UCOMPANY, ORGID from Refund_User where ORGID=UID order by UCOMPANY";
					ComboBoxList3($QueryS, "company", $Row->UCOMPANY, "Vergi istisnası hizmeti veren firmalardan seçin.", "ORGID", "UCOMPANY", "copyright", 80);
                ?> 
                  </span><br /><br /><br />
                </td>
              </tr>
            </table>
			</fieldset>
			<?php
			}
			else
			{
            ?>
			<br />
            <fieldset>
				<legend><b>Firma Bilgileri</b></legend>
            <table cellpadding="0" cellspacing="3" border="0" width="100%">
              <tr> 
                <td colspan="2"> 
                  Firmanıza ait bilgileri yazınız.
                </td>
              </tr>
              <tr> 
                <td> Adı:<br /> <input type="text"  name="company" size="25" maxlength="50" value="<?php echo $Row->UCOMPANY; ?>" dir="ltr" /> 
                </td>
                <td> 
                  <?php echo $_LANG['WebSite']; ?>
                  :<br /> <input type="text"  name="companysite" size="25" maxlength="50" value="<?php echo $Row->UCOMPANYSITE; ?>" dir="ltr" /> 
                </td>
              </tr>
              <tr> 
                <td colspan="2"> Adresi:<br /> <input type="text"  name="companyaddress" size="50" maxlength="150" value="<?php echo $Row->CompanyAddress; ?>" dir="ltr" />
                </td>
              </tr>
              <tr> 
				<td> Telefon:<br /> <input type="text"  name="companytelephone" size="25" maxlength="50" value="<?php echo $Row->CompanyTelephone; ?>" dir="ltr" /> 
                </td>
                <td> Faks:<br /> <input type="text"  name="companyfaxs" size="25" maxlength="50" value="<?php echo $Row->CompanyFaxs; ?>" dir="ltr" /> 
                </td>
              </tr>
              <tr> 
                <td> Banka Adı:<br /> <input type="text"  name="companybankname" size="25" maxlength="50" value="<?php echo $Row->CompanyBankName; ?>" dir="ltr" /> 
                </td>
                <td> Hesap Numarası:<br /> <input type="text"  name="companybankno" size="25" maxlength="50" value="<?php echo $Row->CompanyBankNo; ?>" dir="ltr" /> 
                </td>
              </tr>
              <tr> 
                <td> Vergi Dairesi:<br /> <input type="text"  name="companytaxsplace" size="25" maxlength="50" value="<?php echo $Row->CompanyTaxsPlace; ?>" dir="ltr" /> 
                </td>
                <td> Vergi Numarası:<br /> <input type="text"  name="companytaxsno" size="25" maxlength="50" value="<?php echo $Row->CompanyTaxsNo; ?>" dir="ltr" /> 
                </td>
              </tr>
              <tr> 
                <td> Fatura Seri:<br /> <input type="text"  name="companybillserial" size="25" maxlength="50" value="<?php echo $Row->CompanyBillSerial; ?>" dir="ltr" /> 
                </td>
                <td> Fatura No:<br /> <input type="text"  name="companybillno" size="25" maxlength="50" value="<?php echo $Row->CompanyBillNo; ?>" dir="ltr" /> 
                </td>
              </tr>
            </table>
			</fieldset>
			<?php 
			} 
			?>
			<br />
			<fieldset>
				<legend><b><?php echo $_LANG['Password']; ?></b></legend>
				<table cellpadding="0" cellspacing="3" border="0" width="100%">
				<tr>
					<td colspan="2"><?php echo $_LANG['Notice']['28']; ?></td>
				</tr>
				<tr>
					<td>
						<?php echo $_LANG['Notice']['6']; ?>:<br />
						<input type="password"  name="password" size="25" maxlength="50" value="" dir="ltr" />
					</td>
					<td>
						<?php echo $_LANG['Notice']['7']; ?>:<br />
						<input type="password"  name="passwordconfirm" size="25" maxlength="50" value="" dir="ltr" />
					</td>
				</tr>
				
				</table>
			</fieldset>
			<br />
            <table cellpadding="0" cellspacing="3" border="0" width="100%">
              <tr> 
                <td align="center"> 
				  <input type="hidden" name="email" value="<?php echo $Row->UIN; ?>" dir="ltr" />
				  <input type="hidden" name="CHANGEINFO" value="OK" />
				  <input type="hidden" name="LANGUAGE" value="<?php echo $_LANG["Lang"]; ?>" />
                  <input type="submit" name="submit" value="<?php echo $_LANG['ChangeInfoButton']; ?>" />
                  <input name="Reset" type="reset" value="<?php echo $_LANG['ClearButton']; ?>" /></td>
              </tr>
            </table>
            <br />
          </fieldset>
		  </td>
        </tr></table>
	</form>
<?php
	}
}
?>