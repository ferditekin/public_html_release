<?xml version="1.0" encoding="UTF-8"?>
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
<?php
 				  	$URLPDFBIG = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $PG);
 				  	$URLPRINTBIG = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $PG);
 				  	$URLRSSBIG = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'rss', $PG);
            $URLXHTMLBIG = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $PG);
            $URLHTMLBIG = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $PG);

					if(!isset($_GET['P']))
					{
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', 0);
						$urlprint = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', 0);
						$url3 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'rss', 0);
            $urlxhtml = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', 0);
            $urlhtml1 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', 0);
					}
					else
          {
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'pdf', $PG);
						$urlprint = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'print', $PG);
						$url3 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'rss', $PG);
            $urlxhtml = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $PG);
            $urlhtml1 = $HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $PG);
					}
					$url2 = urlencode($url1);

          $extrapage = 0;
          if($page['Node'] == 40 && $URLPE['Language'] == 'tr') { $extrapage = 1;  }
          else if($page['Node'] == 40 && $URLPE['Language'] == 'us') { $extrapage = 1;  }
          else if($page['Node'] == 40 && $URLPE['Language'] == 'en') { $extrapage = 1;  }

          if($extrapage == 1)
          {
            ;
          }
          else
          {
            ;
          }
?>
  <meta content="text/html; charset=UTF-8" http-equiv="content-type" />
  <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8"/>
  <meta name="keywords" content="<?php echo $page['Key']; ?>" />
  <meta name="description" content="<?php echo $page['Description']; ?>" />
  <meta name="copyright" content="© <?php echo date('Y'); ?> Polimore" />
  <meta name="pragma" content="no-cache" />
  <meta http-equiv="cache-control" content="no-cache" />
  <meta http-equiv="expires" content="<?php echo date('D, d M Y H:m:s \G\M\T'); ?>" />
  <meta name="date" content="<?php echo date('Y-m-d\TH:m:s').'+0100'; ?>" />
  <link href="<?php echo $HOSTNAME.$template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php echo $HOSTNAME.$template; ?>polimore.css" rel="stylesheet" />
   <?php 
      $filenametemp = str_replace('.xhtml', '.xml', $url3);
      $filenametemp = str_replace('p=', 'P=', $filenametemp);
      $filenametemp = str_replace('f=', 'F=', $filenametemp);
      $filenametemp = str_replace('&amp;F=', '&F=', $filenametemp);
      $filenametemp = str_replace('&F=', '&amp;F=', $filenametemp);

      $url1 = str_replace('.xhtml', '.pdf', $url1);
    ?>
  <link rel="alternate" type="application/rss+xml" title="RSS | <?php echo $page['Title']; ?>" href="<?php echo $filenametemp; ?>" />
  <link rel="canonical" href="<?php echo $HOSTNAME.$_LANG['Canonical']; ?>" />
  <title><?php echo $page['Title']; ?></title>
</head>
<body>
<table class="table_a_rthv" style="margin: 0 auto; border-collapse: separate; border-spacing: 0;" cellpadding="0" cellspacing="0">
  <tbody>
    <tr>
      <td class="table_a_rlt"></td>
      <td class="table_a_rvt"></td>
      <td class="table_a_rrt"></td>
    </tr>
    <tr>
      <td class="table_a_rhl"></td>
      <td class="table_a_rthl">&nbsp;</td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr>
      <td class="table_a_rhl"></td>
      <td class="table_a_rvb"></td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr class="table_a_rthvb">
      <td class="table_a_rhl"></td>
      <td rowspan="2" class="table_a_rthvb"><span class="table_b_ttext2lb">
        <?php
          $extrapage = 0;
          $action_to_get1 = '';
          $action_to_get2 = '';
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
              
              $action_to_get1 = 'axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;form_XXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=GET';
              $action_to_get2 = '&amp;'.$action_to_get1;
              $getWebFlag1 = '';
              $getWebFlag1 = str_replace(';amp;F=', ';'.$action_to_get1.'&amp;F=', ($toplink.getWebFlags($L)) );
              echo $getWebFlag1; 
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
            
              $action_to_get1 = 'axvalue='.$form_ax.'&amp;brange='.$form_begin.'&amp;nrange='.$form_end.'&amp;Xrange='.$form_Xrange.'&amp;form_XXA='.$form_XXA.'&amp;urlYYA='.$form_YYA.'&amp;urlZZA='.$form_ZZA.'&amp;visual='.$form_visual.'&amp;from=GET';
              $action_to_get2 = '&amp;'.$action_to_get1;
              $getWebFlag1 = '';
              $getWebFlag1 = str_replace(';amp;F=', ';'.$action_to_get1.'&amp;F=', ($toplink.getWebFlags($L)) );
              echo $getWebFlag1; 
            }
            else echo str_replace(';amp;F', ';F', $toplink.getWebFlags($L));
          }
          else
          {
            echo str_replace(';amp;F', ';F', $toplink.getWebFlags($L));
          } 
        ?>
        </span></td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr style="background-color: #e1e1e1;">
      <td class="table_b_rlb"></td>
      <td class="table_b_rrb"></td>
    </tr>
    <tr style="height: 1px;">
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr>
      <td class="table_a_rlt"></td>
      <td class="table_a_rvt"></td>
      <td class="table_a_rrt"></td>
    </tr>
    <tr>
      <td class="table_a_rhl"></td>
      <td class="table_a_ttext1">
      <table width="100%">
        <tbody>
          <tr>
            <td valign="top" style="width: 130px;">
            <table cellpadding="0" cellspacing="0" width="100%">
              <tbody>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1" style="border-collapse: separate; border-spacing: 0;">
<a href="javascript:history.back(1)"  title="<?php echo $_LANG['Back']; ?>"><img style="width: 16px; height: 16px; border: 0px;"  alt="<?php echo $_LANG['Back']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left.gif" /></a>
<a href="javascript:history.forward(1)"  title="<?php echo $_LANG['Forward']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Forward']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right.gif" /></a>
<?php $uplink = getWebUpLink($_LANG['Language'], $URLPE['PageId']); ?>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'html', $uplink['Node']))); ?>" title="<?php echo $uplink['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Up']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open.gif" /></a>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($urlxhtml)).$action_to_get2; ?>" title="<?php echo $_LANG['Xhtml']; ?> | <?php echo $page['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Xhtml']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-star-hot.gif" /></a>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($url1)).$action_to_get2; ?>" title="<?php echo $_LANG['Pdf']; ?> | <?php echo $page['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Pdf']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/page_white_acrobat.gif" /></a>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($urlprint)).$action_to_get2; ?>" title="<?php echo $_LANG['Print']; ?> | <?php echo $page['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Print']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer.gif" /></a>
         				  </td>
                  <td class="table_a_rhr"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rlb"></td>
                  <td class="table_a_rvb"></td>
                  <td class="table_a_rrb"></td>
                </tr>
			    <tr style="height: 1px;">
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1b">
                  <?php
					foreach($menutree as $key => $value)
					{
           $templink2 = $value['Link'];
           $templink2 = str_replace('&F', '&amp;F', $templink2);

						echo '• <a href="'.$templink2.'" class="table_a_ttext1lb" title="'.$value['Name'].'">'.$value['Name'].'</a><br />';
					}
                  ?>
                  </td>
                  <td class="table_a_rhr"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rlb"></td>
                  <td class="table_a_rvb"></td>
                  <td class="table_a_rrb"></td>
                </tr>
			    <tr style="height: 1px;">
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1"><?php echo $_LANG['SponsorLinks']; ?><br />
                  <?php echo getSponsor(); ?><br />
                  </td>
                  <td class="table_a_rhr"></td>
                </tr> 
                <tr style="background-color: #e1e1e1;"> 
                  <td class="table_a_rlb"></td>
                  <td class="table_a_rvb"></td>
                  <td class="table_a_rrb"></td>
                </tr>
			    <tr style="height: 1px;">
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rhl">
                  </td>
                  <td >
<a href="javascript:history.back(1)"  title="<?php echo $_LANG['Back']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Back']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left.gif" /></a>
<a href="javascript:history.forward(1)"  title="<?php echo $_LANG['Forward']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Forward']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right.gif" /></a>
<?php $uplink = getWebUpLink($_LANG['Language'], $URLPE['PageId']); ?>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($HOSTNAME.'?'.encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], "html", $uplink['Node']))); ?>" title="<?php echo $uplink['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Up']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open.gif" /></a>
<a href="<?php echo str_replace('.xhtml', '.xml', str_replace('amp;F', 'F',htmlspecialchars($url3))); ?>" title="<?php echo $_LANG['Rss']; ?> : <?php echo $page['Title']; ?>"><img src="<?php echo $HOSTNAME; ?>img/template/design1/feed.gif" alt="<?php echo $_LANG['Rss']; ?>" style="width: 16px; height: 16px; border: 0px;" /></a>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($url1)).$action_to_get2; ?>" title="<?php echo $_LANG['Pdf']; ?> : <?php echo $page['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Pdf']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/page_white_acrobat.gif" /></a>
<a href="<?php echo str_replace(';amp;F', ';F', htmlspecialchars($urlprint)).$action_to_get2; ?>" title="<?php echo $_LANG['Print']; ?> : <?php echo $page['Title']; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php echo $_LANG['Print']; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer.gif" /></a>
                  </td>
                  <td class="table_a_rhr"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rlb"></td>
                  <td class="table_a_rvb"></td>
                  <td class="table_a_rrb"></td>
                </tr>
              </tbody>
            </table>
            </td>
            <td valign="top">
            <table cellpadding="0" cellspacing="0" width="100%">
              <tbody>
                <tr>
                  <td class="table_b_rlt"></td>
                  <td class="table_b_rvt"></td>
                  <td class="table_b_rrt"></td>
                </tr>
                <tr>
                  <td class="table_b_rhl"></td>
                  <td class="table_b_ttext1j" valign="top">
                  <?php
                    $extrapage = 0;
                    if($page['Node'] == 40 && $URLPE['Language'] == 'tr') { $extrapage = 1;  }
                    else if($page['Node'] == 40 && $URLPE['Language'] == 'us') { $extrapage = 1;  }
                    else if($page['Node'] == 40 && $URLPE['Language'] == 'en') { $extrapage = 1;  }

                    if($extrapage == 1)
                    {
                      $extrapagename = "/home/ferditekin/public_html/include/primeVectorClass/primeVector.php";
                      echo $page['Text'];
                      require_once ($extrapagename);
                      echo $relate;
                    }
                    else echo $page['Text'].$relate;
                  ?>
		              </td>
                  <td class="table_b_rhr"></td>
                </tr>
                <tr>
                  <td class="table_b_rlb"></td>
                  <td class="table_b_rvb"></td>
                  <td class="table_b_rrb"></td>
                </tr>
              </tbody>
            </table>
            </td>
          </tr>
        </tbody>
      </table>
      </td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr>
      <td class="table_a_rlb"></td>
      <td class="table_a_rvb"></td>
      <td class="table_a_rrb"></td>
    </tr>
    <tr style="height: 1px;">
      <td></td>
      <td></td>
      <td></td>
    </tr>
    <tr style="background-color: #dedefe;">
      <td class="table_a_rlt"></td>
      <td class="table_a_rvt"></td>
      <td class="table_a_rrt"></td>
    </tr>
    <tr class="table_a_rthvr">
      <td class="table_a_rhl"></td>
      <td class="copyright">
        <table cellpadding="0" cellspacing="0" width="100%">
          <tr>
            <td><a href="<?php echo $HOSTNAME; ?>" title="<?php echo $HOSTNAME; ?>"><span class="poli">Poli</span><span class="more">more</span></a><span class="copyright"> © <?php echo date('Y'); ?> </span><span class="copyright"><?php echo $_LANG['AllRightsReserved']; ?></span></td>
            <td style="text-align: right;">
                <a href="https://validator.w3.org/check?uri=referer"><img src="https://www.w3.org/Icons/valid-xhtml11" alt="Valid XHTML 1.1" height="31" width="88" /></a>
            </td>
          </tr>
        </table>
      </td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr>
      <td class="table_a_rlb"></td>
      <td class="table_a_rvb"></td>
      <td class="table_a_rrb"></td>
    </tr>
  </tbody>
</table>
</body>
</html>
