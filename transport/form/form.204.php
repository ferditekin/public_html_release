<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");

	require_once("include/libsql.php");
?>
<?php
	global $template;
?>
<script type="text/javascript" >
<?php
echo 'const regiondb = {};';
SelectTreeNodeBoxScript();
?>

function setCities(chooser)
{
    const cityChooser = chooser.form.elements["node"];
    const choice = chooser.value;
    const db = regiondb[choice] || [];
    cityChooser.innerHTML = '<option value="">Bölüm seç...</option>';
    db.forEach(item => {
        const option = new Option(item.text, item.value);
        cityChooser.add(option);
    });
}
</script>

<?php
	$check0 = '<img src="'.$template.'16-em-check-0.gif" width="16" height="16" align="absmiddle" />';
	$check1 = '<img src="'.$template.'16-em-check-1.gif" width="16" height="16" align="absmiddle" />';


	
?>
      <table width="100%" border="0" cellpadding="0" cellspacing="0" >
        <tr> 
          <td> 
              <fieldset>
              <legend><strong><?php echo $WEB[$URLPE["Language"]][$URLPE["PageId"]]["Title"]."  (1. Aşama)"; ?></strong></legend> Öncelikle taşıyacağınız kayıtların bulunduğu şema alt bölümünü seçiniz.
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
                    <tr> 
                      <td colspan="2" align="center"> 
                        <br/> <table border="0" cellspacing="1" cellpadding="1">
                          <tr></td> <form method="POST">
                                <?php SelectTreeBoxScript("tree"); ?>
                                <select name="node">
                                  <option value="0" selected >Bölüm seç...</option>
                                </select>
                                <input name="Input" type="submit" value="Sonraki aşamaya geç" />
                                <input name="VALIDATE" type="hidden" id="VALIDATE" value="<?php print $URLPE["PageId"]; ?>" />
                              </form>
                              </td>
                          </tr>
                        </table>
                      </td>
              </tr>
            </table>
            </fieldset>
			</td>
        </tr>
      </table>