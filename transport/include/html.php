<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html lang="<?php print $DOCTYPELang; ?>" dir="<?php print $DOCTYPEDir; ?>" xmlns="http://www.w3.org/1999/xhtml">
<head>
 				  <?php
 				  	$URLPDF = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $PG);
 				  	$URLPRINT = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", $PG);
 				  	$URLRSS = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $PG);
					if(!isset($_GET["P"]))
					{
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", 0);
						$urlprint = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", 0);
						$url3 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", 0);
					}
					else
					{
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $PG);
						$urlprint = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", $PG);
						$url3 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $PG);
					}
					$url2 = urlencode($url1);
 				  ?>
 
  <meta content="text/html; charset=utf-8" http-equiv="content-type" />
  <title><?php print $page["Title"]; ?></title>
  <meta name="keywords" content="<?php
   $fromtemp = array('/  /', '/\t/', '/\n/');
   $totemp = array('', '', '');
   $pagekeys1 = (preg_replace($fromtemp, $totemp, $page["Key"]));
   echo $pagekeys1;
   ?>" />
  <meta name="description" content="<?php
   $fromtemp = array('/  /', '/\t/', '/\n/');
   $totemp = array('', '', '');
   $pagekeys2 = (preg_replace($fromtemp, $totemp, $page["Description"]));
   echo $pagekeys2;
  ?>" />
  <meta name="copyright" content="&copy; <?php print date("Y"); ?> Polimore" />
  <meta name="pragma" content="no-cache">
  <meta http-equiv="cache-control" content="no-cache">
  <meta http-equiv="expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <meta name="date" content="<?php echo date("Y-m-d\TH:m:s")."+0100"; ?>" />
  <link href="<?php print $template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $template; ?>polimore.css" rel="stylesheet" />
  <link rel="alternate" type="application/rss+xml" title="Yeniler RSS Beslemesi" href="<?php print $url3; ?>" />
<?php
if(isset($_GET["SESSION"]) && $_GET["SESSION"] == "CLOSE")
{
	if(isset($_SESSION["USRID"]) OR isset($_SESSION["USRNM"]))
	{
		unset($_SESSION["USRID"]);
		unset($_SESSION["USRNM"]);
	}
}

$css_table_rthv = "table_a_rthv";
$css_table_rthl = "table_a_rthl";
$css_table_a_rthvb = "table_a_rthvb";
$etra_color = "#e1e1e1";
$extra_table_tr = '<tr>
      <td class="table_a_rhl"></td>
      <td class="table_a_rvb"></td>
      <td class="table_a_rhr"></td>
    </tr>';
if(isset($_SESSION["USRID"]))
{
	$css_table_rthv = "table_a_rthv2";
	$css_table_rthl = "table_a_rthl2";
	$extra_table_tr = "";
	$css_table_a_rthvb = "table_a_rthvb2";
	$etra_color = "#dedefe";
}
?>

</head>
<body>
<table class="<?php print $css_table_rthv; ?>" align="center" cellpadding="0" cellspacing="0" >
  <tbody>
    <tr>
      <td class="table_a_rlt"></td>
      <td class="table_a_rvt"></td>
      <td class="table_a_rrt"></td>
    </tr>
    <tr>
      <td class="table_a_rhl"></td>
      <td class="<?php print $css_table_rthl; ?>"></td>
      <td class="table_a_rhr"></td>
    </tr>
    <?php print $extra_table_tr; ?>
    <tr class="<?php print $css_table_a_rthvb; ?>">
      <td class="table_a_rhl"></td>
      <td rowspan="2" class="<?php print $css_table_a_rthvb; ?>"><span class="table_b_ttext2lb">
		<?php
			print "<img style='width: 17px; height: 16px; border: 0px' alt='".$WEB[$URLPE["Language"]][0]["Title"]."' title='".$WEB[$URLPE["Language"]][0]["Title"]."' align='absmiddle' src='".$template."arac.".rand(1,4).".17x16.gif'/>";
			print $toplink; 
			if(isset($_SESSION["USRID"]))print " <span class='table_a_ttext1'><font size='2'><strong>".$_SESSION["UCOMPANY"]."</strong></font></span> | ";
			print getWebFlags($L);
		?>
		</span></td>
      <td class="table_a_rhr"></td>
    </tr>
    <tr style="background-color: <?php print $etra_color; ?>;">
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
            <td valign="top" width="180">
            <table cellpadding="0" cellspacing="0" width="100%">
              <tbody>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1">
				  <?php
				  if(isset($_SESSION["USRID"]))
				  {
				  ?>
                  <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="img/template/design1/16-arrow-left.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="img/template/design1/16-arrow-right.gif" /></a>
				  <?php $uplink = getWebUpLink($URLPE["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="img/template/design1/16-em-open.gif" /></a>
				  <a href="javascript:bookmarksite('<?php print $page["Title"]; ?>', '<?php print 'http://'. $_SERVER['HTTP_HOST']. $_SERVER['REQUEST_URI']; ?>')"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Bookmarks"]; ?>" src="img/template/design1/16-star-hot.gif" /></a>
 				  <a href="<?php print $urlprint; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="img/template/design1/printer.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&TREEVIEW=OK"; ?>' title='<?php print $_LANG["SystemTreeView"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeView"]; ?>' src="<?php print $template; ?>tree_component_white.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&TREEMANAGEMENT=OK"; ?>' title='<?php print $_LANG["SystemTreeManagement"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeManagement"]; ?>' src="<?php print $template; ?>tree_organisation_add.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&CHANGEINFO=OK"; ?>' title='<?php print $_LANG["ChangeInfo"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["ChangeInfo"]; ?>' src="<?php print $template; ?>status_online_blue.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&SESSION=CLOSE"; ?>' title='<?php print $_LANG["Logout"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' src="<?php print $template; ?>16-em-cross.gif" /></a>
				  <?php 
				  }
				  else
				  {
				  ?>
                  <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="img/template/design1/16-arrow-left-grey.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="img/template/design1/16-arrow-right-grey.gif" /></a>
				  <?php $uplink = getWebUpLink($URLPE["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="img/template/design1/16-em-open-grey.gif" /></a>
				  <a href="javascript:bookmarksite('<?php print $page["Title"]; ?>', '<?php print 'http://'. $_SERVER['HTTP_HOST']. $_SERVER['REQUEST_URI']; ?>')"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Bookmarks"]; ?>" src="img/template/design1/16-star-hot-grey.gif" /></a>
 				  <a href="<?php print $urlprint; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="img/template/design1/printer-grey.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeView"]; ?>' title='<?php print $_LANG["SystemTreeView"]; ?>' src="<?php print $template; ?>tree_component_grey.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeManagement"]; ?>' title='<?php print $_LANG["SystemTreeManagement"]; ?>' src="<?php print $template; ?>tree_organisation_add_grey.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["ChangeInfo"]; ?>' title='<?php print $_LANG["ChangeInfo"]; ?>' src="<?php print $template; ?>status_offline.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' title='<?php print $_LANG["Logout"]; ?>' src="<?php print $template; ?>16-em-cross-grey.gif" />
				  <?php } ?>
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
					foreach($menu as $key => $value)
					{
						if($value["Icon"] != "")print "<img style='width: 17px; height: 16px;' border='0' alt='".$value["Name"]."' title='".$value["Name"]."' align='absmiddle' src='".$template.$value["Icon"]."'/>";
						print "<a href='".$value["Link"]."' class='table_a_ttext1lb' title='".$value["Name"]."'>".$value["Name"]."</a><br/>";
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

                <tr style="background-color: #efefef;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1">
					<form method="post" action="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&SEARCH=OK">
					<?php
						print  $_LANG["Search"].' <input type="text" name="search" size="11" /> ';
						print '<input type="image" name="SearchButton" value="OK" alt="'.$_LANG["Search"].'" title="'.$_LANG["Search"].'" border="0" src="'.$template.'search.gif" />';
					?>
					</form>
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

                <tr style="background-color: #efefef;">
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1">
					<a href="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&RECYCLEBIN=OK" class='table_a_ttext1lb' title="<?php print $_LANG["Recyclebin"]; ?>"> Silinmiş Öğeler <img src="<?php print $template; ?>recyclebin.gif" align="absmiddle"  alt="<?php print $_LANG["Recyclebin"]; ?>" style="width: 24px; height: 24px; border: 0px;" /></a>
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

			    <?php HelpLink("help.".$page["Root"], "php"); ?>
			    
                <tr style="background-color: #e1e1e1;"> <!-- sponsor links -->
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1"><?php print $_LANG["SponsorLinks"]; ?><br />
                  <?php print getSponsor(); ?><br/>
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
                <tr style="background-color: #efefef;"> <!-- rss feed -->
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #efefef;">
                  <td class="table_a_rhl"></td>
                  <td>
				  <?php
				  if(isset($_SESSION["USRID"]))
				  {
				  ?>
                  <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="img/template/design1/16-arrow-left.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="img/template/design1/16-arrow-right.gif" /></a>
				  <?php $uplink = getWebUpLink($URLPE["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="img/template/design1/16-em-open.gif" /></a>
                  <a href="<?php print $url3; ?>" title="<?php print $_LANG["Rss"]; ?> | <?php print $page["Title"]; ?>"><img src="img/template/design1/feed.gif" style="width: 16px; height: 16px; border: 0px;" /></a>
 				  <a href="<?php print $urlprint; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="img/template/design1/printer.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FUTURES=OK"; ?>' title='<?php print $_LANG["Futures"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Futures"]; ?>' src="<?php print $template; ?>polimore.16x16.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&SUPPORT=OK"; ?>' title='<?php print $_LANG["SupportCenter"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SupportCenter"]; ?>' src="<?php print $template; ?>wrench_orange.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&BARCODE=OK"; ?>' title='<?php print $_LANG["Barcode"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Barcode"]; ?>' src="<?php print $template; ?>barcode.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&SESSION=CLOSE"; ?>' title='<?php print $_LANG["Logout"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' src="<?php print $template; ?>16-em-cross.gif" /></a>
				  <?php 
				  }
				  else
				  {
				  ?>
                  <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="img/template/design1/16-arrow-left-grey.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="img/template/design1/16-arrow-right-grey.gif" /></a>
				  <?php $uplink = getWebUpLink($URLPE["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="img/template/design1/16-em-open-grey.gif" /></a>
                  <a href="<?php print $url3; ?>" title="<?php print $_LANG["Rss"]; ?> | <?php print $page["Title"]; ?>"><img src="img/template/design1/feed-grey.gif" style="width: 16px; height: 16px; border: 0px;" /></a>
 				  <a href="<?php print $urlprint; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="img/template/design1/printer-grey.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&FUTURES=OK"; ?>' title='<?php print $_LANG["Futures"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Futures"]; ?>' src="<?php print $template; ?>polimore.16x16.grey.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SupportCenter"]; ?>' title='<?php print $_LANG["SupportCenter"]; ?>' src="<?php print $template; ?>wrench_orange_grey.gif" />
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&BARCODE=OK"; ?>' title='<?php print $_LANG["Barcode"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Barcode"]; ?>' src="<?php print $template; ?>barcode.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' title='<?php print $_LANG["Logout"]; ?>' src="<?php print $template; ?>16-em-cross-grey.gif" />
				  <?php } ?>
				  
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
            <table border="0" cellpadding="0" cellspacing="0" width="100%">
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
                  	print $page["Text"].$relate;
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
            <td><a href='http://www.polimore.com'><span class="poli">Poli</span><span class="more">more</span></a><span class="copyright"> &copy; <a href='http://transport.polimore.com' class='copyright'><?php print $_LANG["Product"]; ?></a> <?php print date("Y"); ?><br/></span><span class="copyright"><?php print $_LANG["AllRightsReserved"]; ?></span></td>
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
<?php
	unset($_GET["P"]);
	
	if(isset($_POST))
	{
		$TEMPPOST = $_POST;
		$_SESSION["CACHE_POST"] = $TEMPPOST;
	}
	else session_unregister ("CACHE_POST");
	if(isset($_GET))
	{
		$TEMPGET = $_GET;
		$_SESSION["CACHE_GET"] = $TEMPGET;
	}
	else session_unregister ("CACHE_GET");
?>
</body>
</html>
