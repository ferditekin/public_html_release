<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="<?php echo $DOCTYPELang; ?>" 
dir="<?php echo $DOCTYPEDir; ?>" 
xml:lang="<?php echo $DOCTYPELang; ?>" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
>
<head>
  <meta content="text/html; charset=UTF-8" http-equiv="content-type" />
  <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8"/>
  <meta name="keywords" content="<?php print $page['Key']; ?>" />
  <meta name="description" content="<?php print $page['Description']; ?>" />
  <meta name="copyright" content="© <?php print date('Y'); ?> Polimore" />
  <meta name="pragma" content="no-cache" />
  <meta http-equiv="cache-control" content="no-cache" />
  <meta http-equiv="expires" content="<?php echo date('D, d M Y H:m:s \G\M\T'); ?>" />
  <meta name="date" content="2026-09-03T20:03:31+0300" />
  <link href="<?php echo $HOSTNAME.$template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $HOSTNAME.$template; ?>polimore.print.css" rel="stylesheet" />
  <title><?php print $_LANG['Print'].' | '.$page['Title']; ?></title>
</head>
<body>
<table cellpadding="0" style="border-collapse: collapse;" width="100%">
  <thead>
    <tr>
      <td>
		<?php
          $extrapage = 0;
          $action_to_get1 = '';
          if($page['Node'] == 40 && $URLPE['Language'] == 'tr') { $extrapage = 1;  }
          else if($page['Node'] == 40 && $URLPE['Language'] == 'us') { $extrapage = 1;  }
          else if($page['Node'] == 40 && $URLPE['Language'] == 'en') { $extrapage = 1;  }

          if($extrapage == 1)
          {
            if(isset($_GET['from']) && ($_GET['from'] == 'GET') && !isset( $_POST['axvalue']) && !isset( $_POST['nrange']) && !isset( $_POST['brange']) && !isset( $_POST['Xrange']))
            {
              $form_ax = isset($_GET['axvalue']) && $_GET['axvalue'] !== '' ? (float)$_GET['axvalue'] : 1;
              $form_end = isset($_GET['nrange']) && $_GET['nrange'] > 0 && $_GET['nrange'] < 999999 ? (float)$_GET['nrange'] : 32;
              $form_begin = isset($_GET['brange']) && $_GET['brange'] < $form_end ? (float)$_GET['brange'] : 0;
              $form_visual = isset($_GET['visual']) && $_GET['visual'] == 'checked' ? 'checked' : 'unchecked';
              $form_XXA = isset($_GET['Xrange']) && $_GET['Xrange'] > 3 ? (float)$_GET['Xrange'] : 32;
              $form_YYA = (float)0.0;
              $form_ZZA = (float)0.0;
              $form_Xrange = (float)$form_XXA;

              if( $_GET['visual'] == 'unchecked' )
              {
                $form_XXA = 3;
                $form_Xrange = $form_XXA;
              }
              else if( $_GET['visual'] == 'checked' )
              {
                ;
              }
              
              $action_to_get1 = '&amp;axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;form_XXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=GET';
              //$action_to_get2 = $action_to_get1;
              //$getWebFlag1 = '';
              //$getWebFlag1 = str_replace(';amp;F=', $action_to_get1.'&amp;F=', ($toplink.getWebFlags($L)) );
              //echo $getWebFlag1; 
            }  
            else if(isset($_GET['from']) && ($_GET['from'] == 'POST'))
            { 
              $form_ax = isset($_POST['axvalue']) && $_POST['axvalue'] !== '' ? (float)$_POST['axvalue'] : 1;
              $form_end = isset($_POST['nrange']) && $_POST['nrange'] > 0 && $_POST['nrange'] < 999999 ? (float)$_POST['nrange'] : 32;
              $form_begin = isset($_POST['brange']) && $_POST['brange'] < $form_end ? (float)$_POST['brange'] : 0;
              $form_visual = isset($_POST['visual']) && $_POST['visual'] == 'checked' ? 'checked' : 'unchecked';
              $form_XXA = isset($_POST['Xrange']) && $_POST['Xrange'] > 3 ? (float)$_POST['Xrange'] : 32;
              $form_YYA = (float)0.0;
              $form_ZZA = (float)0.0;
              $form_Xrange = (float)$form_XXA;

              $form_visual = 'checked';
              $form_visualchecked = 'checked="checked"';

              if( isset( $_POST['axvalue'] ) && !isset( $_POST['visual'] ) )
              {
                $form_visual = 'unchecked';
                $form_visualchecked = '';
                $form_XXA = 3;
                $form_Xrange = $form_XXA;
              }
              else if( isset( $_POST['axvalue'] ) && (isset( $_POST['visual'] ) && $_POST['visual']=='unchecked' ) )
              {
                $form_visualchecked = '';
                $form_XXA = 3;
                $form_Xrange = $form_XXA;
              }
              else if( isset( $_POST['axvalue'] ) && isset( $_POST['visual'] ) )
              {
                $form_visual = 'checked';
                $form_visualchecked = 'checked="checked"';
              }

              if(isset($_GET['form_YYA']))$form_YYA = $_GET['form_YYA']; else $form_YYA = 0;
              if(isset($_GET['form_ZZA']))$form_ZZA = $_GET['form_ZZA']; else $form_ZZA = 0;
              if(isset($_POST['form_YYA']))$form_YYA = $_GET['form_YYA']; else $form_YYA = 0;
              if(isset($_POST['form_ZZA']))$form_ZZA = $_GET['form_ZZA']; else $form_ZZA = 0;
            
              if($URLPE['FileType'] == 'xhtml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $page['Node']);
              else if($URLPE['FileType'] == 'html')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $page['Node']);
              else if($URLPE['FileType'] == 'xml')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xml', $page['Node']);
              else if($URLPE['FileType'] == 'pdf')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $page['Node']);
              else if($URLPE['FileType'] == 'print')$NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $page['Node']);
              else $NODENAME = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);
            
              $action_to_get1 = '&amp;axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;form_XXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=GET';
              //$action_to_get2 = $action_to_get1;
              //$getWebFlag1 = '';
              //$getWebFlag1 = str_replace(';amp;F=', $action_to_get1.'&amp;F=', ($toplink.getWebFlags($L)) );
              //echo $getWebFlag1; 
            }
          }
		?>
		    <?php
				if(isset($_LANG['RelatedPage']))
				{
					if($_LANG['RelatedPage'] != null)
					{
						$langtemp = $_LANG['RelatedPage'];
					}
					else $langtemp = $URLPE['Language'];
				}
				else $langtemp = $URLPE['Language'];

				$TEMP = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);
				echo '<a href="'.$HOSTNAME.'?'.$TEMP.$action_to_get1.'" title="'.$langtemp.' | '.$page['Title'].'">';
		    ?>
          <img src="<?php echo $HOSTNAME.$template; ?>print.logo.gif" alt="print header logo" style="left;" /></a>
          <hr />
      </td>
    </tr>
  </thead>
    <tfoot>
    <tr>
      <td>

	  <table cellpadding="0" cellspacing="0" style="width: 100%;">
		<tr><td colspan="4"><hr /></td></tr>
		<tr>
		<td style="width: 100%;"><a href="<?php echo $HOSTNAME; ?>" title="<?php echo $HOSTNAME; ?>"><span class="poli">Poli</span><span class="more">more</span></a>
	   	   <span class="copyright"> © <?php print date('Y'); ?></span>
	   	   <span class="copyright"> <?php print $_LANG['AllRightsReserved']; ?></span>
		</td>
		<?php
		$currentSessionId = session_id();
		$timeblock = substr(''.time().'',0,8);
		$_SESSION['BASECONTROLBARCODE'.$timeblock] = true;
		$_SESSION['BASECONTROLPAGEID'] = $URLPE['PageId'];

		$TEMP = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $URLPE['PageId']);
		parse_str($TEMP, $output);
		if(isset($output['amp;F'])){ $output['F'] = $output['amp;F']; unset($output['amp;F']); }

		$cut1 = mb_substr($output['P'], 0, 1, 'UTF-8');
		$cut2 = mb_substr($output['P'], 1, 4, 'UTF-8');
		$cut3 = mb_substr($output['P'], 5, 1, 'UTF-8');
		$cut4 = mb_substr($output['P'], 6, null, 'UTF-8');
		$output['C'] = $currentSessionId ?? '';
		$output['PLAN']['P'] = $cut1;
		$output['PLAN']['L'] = $cut2;
		$output['PLAN']['A'] = $cut3;
		$output['PLAN']['N'] = $cut4;
		$_SESSION['PLAN'] = $output['PLAN'];
		$EAN_13_Code = '8690000000000';
		$injection_to_get_php = ''.$cut1.''.$cut2.''.$cut3.''.$cut4.'';
		$countcutting = strlen($injection_to_get_php);
		$countcurrent1 = 13 - $countcutting;
		$countcurrent2 = 0;
		if($countcutting<13)
		{
  			$countcurrent1 = 13 - $countcutting;
  			$cut5 = mb_substr($EAN_13_Code, $countcurrent2, $countcurrent1, 'UTF-8');
  			$injection_to_get_php = ''.$cut5.''.$injection_to_get_php;
		} 
		else
		{
	  		$injection_to_get_php = $EAN_13_Code;
		} 
		$injection_to_get_php2 = 'P'.$cut1.'.L'.$cut2.'.A'.$cut3.'.N'.$cut4;
		$barcodeHTMLCSSLIB = $HOSTNAME.$template.'PolimoreBarcodeImage.v4.ean13.php';
	
		echo '<td><a href="'.$HOSTNAME.'?'.$TEMP.$action_to_get1.'" title="'.$injection_to_get_php2.'">';
		echo '<img src="'.$barcodeHTMLCSSLIB.'?C='.$currentSessionId.'&amp;code='.$injection_to_get_php.'" alt="'.$injection_to_get_php.'" style="float: right;" />';
		echo '</a></td>';
		?>
		<td>
		<a href="javascript:history.back(1);" title="<?php echo $_LANG['Back'].' | '.$page['Title']; ?>"><img src="<?php print $HOSTNAME.$template; ?>16-arrow-left.gif" alt="Arrow Left" style="float: right;" /></a>
		</td>
		<td>
   		  <a href="#" onclick="window.print();return false;" title="<?php echo $_LANG['Print'].' | '.$page['Title']; ?>"><img src="<?php print $HOSTNAME.$template; ?>printer.gif" alt="Printer" style="float: right;" /></a>
		</td>
		</tr>
		</table>      

      </td>
    </tr>
    </tfoot>
  <tbody>
    <tr>
      <td valign="top" class="table_b_ttext1j">
			<?php
				$extrapage = 0;
				if($page['Node'] == 40 && $URLPE['Language'] == 'tr') { $extrapage = 1;  }
				else if($page['Node'] == 40 && $URLPE['Language'] == 'us') { $extrapage = 1;  }
				else if($page['Node'] == 40 && $URLPE['Language'] == 'en') { $extrapage = 1;  }

				if($extrapage == 1)
				{
					$extrapagename = '/home/ferditekin/public_html/include/primeVectorClass/primeVector.php';
					echo $page['Text'];
					require_once ($extrapagename);
				}
				else{ echo $page['Text']; } 
			?>
      </td>
    </tr>
    </tbody>
</table>
</body>
</html>