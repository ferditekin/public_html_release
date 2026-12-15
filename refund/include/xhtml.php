<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"])die("<script type='text/javascript'>window.location = '".$HOSTNAME."'; </script>");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="<?php echo $DOCTYPELang; ?>" 
dir="<?php echo $DOCTYPEDir; ?>" 
xml:lang="<?php echo $DOCTYPELang; ?>" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
><?php
global $HOSTNAME;

 				  	$URLPDF = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $PG);
 				  	$URLPRINT = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", $PG);
 				  	$URLRSS = encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $PG);
            $URLXHTML = encodeUrlAttribute('P', $URLPE['Application'], $URLPE['Language'], 'xhtml', $PG);
					if(!isset($_GET["P"]))
					{
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", 0);
						$url4 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", 0);
						$url3 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", 0);
            $url5 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "xhtml", 0);
					}
					else
					{
						$url = $HOSTNAME;
						$url1 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $PG);
						$url4 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "print", $PG);
						$url3 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "rss", $PG);
            $url5 = $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "xhtml", $PG);
					}
					$url2 = urlencode($url1);

           
?><head>
  <meta content="text/html; charset=UTF-8" http-equiv="content-type" />
  <meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8"/>
  <title><?php print $page["Title"]; ?></title>
  <meta name="keywords" content="<?php print $page["Key"]; ?>" />
  <meta name="description" content="<?php print $page["Description"]; ?>" />
  <meta name="copyright" content="&copy; <?php print date("Y"); ?> Polimore" />
  <meta name="pragma" content="no-cache" />
  <meta http-equiv="cache-control" content="no-cache" />
  <meta http-equiv="expires" content="<?php echo date("D, d M Y H:m:s \G\M\T"); ?>" />
  <meta name="date" content="<?php echo date("Y-m-d\TH:m:s")."+0100"; ?>" />
  <link type="image/x-icon" href="<?php print $HOSTNAME.$template; ?>favicon.ico" rel="shortcut icon" />
  <link type="text/css" href="<?php print $HOSTNAME.$template; ?>polimore.css" rel="stylesheet" />
     <?php 
      $filenametemp = str_replace('.xhtml', '.xml', $url3);
      $filenametemp = mb_convert_case($filenametemp, MB_CASE_LOWER, 'UTF-8');
      $filenametemp = strtr($filenametemp, array('ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'));
      $filenametemp = str_replace('p=', 'P=', $filenametemp);
      $filenametemp = str_replace('f=', 'F=', $filenametemp);
      $filenametemp = str_replace('&F=', '&amp;F=', $filenametemp);
      $url1 = str_replace('.xhtml', '.pdf', $url1);
    ?>  
  <link rel="alternate" type="application/rss+xml" title="Yeniler RSS Beslemesi" href="<?php print $filenametemp; ?>" />
  <link rel="canonical" href="<?php echo $HOSTNAME.$_LANG['Canonical']; ?>" />
<?php

if((isset($_GET["SESSION"]) && $_GET["SESSION"] == "CLOSE"))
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
<table class="<?php print $css_table_rthv; ?>" style="margin: 0 auto; border-collapse: separate; border-spacing: 0;" cellpadding="0" cellspacing="0" >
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

			print "<img style='width: 17px; height: 16px; border: 0px' alt='".$WEB[$URLPE["Language"]][0]["Title"]."' title='".$WEB[$URLPE["Language"]][0]["Title"]."' src='".$HOSTNAME.$template."money.gif'/>";
			print $toplink; 
			if(isset($_SESSION["USRID"]))print " <span class='table_a_ttext1'><b>".$_SESSION["UCOMPANY"]."</b></span> | ";
			echo getWebFlags($L);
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
            <td valign="top" style="width: 190px;">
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

          $tail=''; 
          if(isset($_GET))
          { 
            foreach ($_GET as $key => $value)
            {
              if($key == 'P' || $key == 'F');
              else 
              {
                  $tail .= '&amp;'.$key.'='.$value;
              } 
            }
          } 

				  if(isset($_SESSION["USRID"]))
				  {
            
				  ?>
          <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right.gif" /></a>
				  <?php $uplink = getWebUpLink($URLPE["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "xhtml", $URLPE["PageId"])."&amp;XHTML=OK"; ?>' title="<?php print $_LANG["XHTML"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["XHTML"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-star-hot.gif" /></a>
 				  <a href="<?php print $url4.$tail; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK"; ?>' title='<?php print "Fatura Şeması"; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeView"]; ?>' src="<?php print $HOSTNAME.$template; ?>action_go.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;TREEVIEW=OK&amp;CHECK=OK"; ?>' title='<?php print "Onaylanmış Fatura Şeması"; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeManagement"]; ?>' src="<?php print $HOSTNAME.$template; ?>accept.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;CHANGEINFO=OK"; ?>' title='<?php print $_LANG["ChangeInfo"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["ChangeInfo"]; ?>' src="<?php print $HOSTNAME.$template; ?>status_online_blue.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;SESSION=CLOSE"; ?>' title='<?php print $_LANG["Logout"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' src="<?php print $HOSTNAME.$template; ?>16-em-cross.gif" /></a>
				  <?php 
				  }
				  else
				  {
				  ?>
          <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left-grey.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right-grey.gif" /></a>
				  <?php $uplink = getWebUpLink($_LANG["Language"], $URLPE["PageId"]); ?>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Up"]; ?>' src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open-grey.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["XHTML"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-star-hot-grey.gif" />
 				  <a href="<?php print $url4.$tail; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer-grey.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeView"]; ?>' title='<?php print "Fatura Şeması"; ?>' src="<?php print $HOSTNAME.$template; ?>action_go.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SystemTreeManagement"]; ?>' title='<?php print "Onaylanmış Fatura Şeması"; ?>' src="<?php print $HOSTNAME.$template; ?>accept.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["ChangeInfo"]; ?>' title='<?php print $_LANG["ChangeInfo"]; ?>' src="<?php print $HOSTNAME.$template; ?>status_offline.gif" />
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' title='<?php print $_LANG["Logout"]; ?>' src="<?php print $HOSTNAME.$template; ?>16-em-cross-grey.gif" />
				  <?php } 
          ?>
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
						if($value["Icon"] != "")
            {
              print "<img style='width: 17px; height: 16px; border: 0px;' alt='".$value["Name"]."' title='".$value["Name"]."' src='".$HOSTNAME.$template.$value["Icon"]."' />";
            } 
            print " * <a href='".$HOSTNAME.$value["Link"]."' class='table_a_ttext1lb' title='".$value["Name"]."'> ".$value["Name"]."</a><br />";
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
					<form method="post" action="index.php?<?php print encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"]); ?>&amp;TREEVIEW=OK&amp;SEARCHVIEW=OK">
					<?php
						if(isset($_SESSION["SEARCH"]))
						{
							$SEARCH = $_SESSION["SEARCH"];
						}
            else $SEARCH = '';
            
						print  '<div>'.$_LANG["Search"].' <input type="text" name="search" value="'.$SEARCH.'" size="11" /> ';
						print '<input type="image" id="SearchButtonimage" name="SearchButton" value="OK" alt="'.$_LANG["Search"].'" src="'.$HOSTNAME.$template.'search.gif" /></div>';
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

			    <tr style="height: 1px;">
			      <td></td>
			      <td></td>
			      <td></td>
			    </tr>

			    <?php HelpLink("help.".$page["Root"], "php"); ?>
			    
                <tr style="background-color: #e1e1e1;"> 
                  <td class="table_a_rlt"></td>
                  <td class="table_a_rvt"></td>
                  <td class="table_a_rrt"></td>
                </tr>
                <tr style="background-color: #e1e1e1;">
                  <td class="table_a_rhl"></td>
                  <td class="table_a_ttext1"><?php print $_LANG["SponsorLinks"]; ?><br />
                  <?php print getSponsor(); ?><br />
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
                  <td>
				  <?php
				  if(isset($_SESSION["USRID"]))
				  {
				  ?>
          <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Up"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open.gif" /></a>
          <a href="<?php print $url3; ?>" title="<?php print $_LANG["Rss"]; ?> | <?php print $page["Title"]; ?>"><img src="<?php echo $HOSTNAME; ?>img/template/design1/feed.gif" style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Rss"]; ?>" /></a>
 				  <a href="<?php print $url4.$tail; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FUTURES=OK"; ?>' title='<?php print $_LANG["Futures"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Futures"]; ?>' src="<?php print $HOSTNAME.$template; ?>polimore.16x16.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;SUPPORT=OK"; ?>' title='<?php print $_LANG["SupportCenter"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SupportCenter"]; ?>' src="<?php print $HOSTNAME.$template; ?>wrench_orange.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $URLPE["PageId"])."&amp;PDF=OK"; ?>' title='<?php print $_LANG["Pdf"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Pdf"]; ?>' src="<?php print $HOSTNAME.$template; ?>page_white_acrobat.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;SESSION=CLOSE"; ?>' title='<?php print $_LANG["Logout"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' src="<?php print $HOSTNAME.$template; ?>16-em-cross.gif" /></a>
				  <?php 
				  }
				  else
				  {
				  ?>
          <a href='javascript:history.back(1)'  title='<?php print $_LANG["Back"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Back"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-left-grey.gif" /></a>
 				  <a href='javascript:history.forward(1)'  title='<?php print $_LANG["Forward"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Forward"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-arrow-right-grey.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $uplink["Node"]); ?>' title='<?php print $uplink["Title"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Up"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/16-em-open-grey.gif" /></a>
          <a href="<?php print $url3; ?>" title="<?php print $_LANG["Rss"]; ?> | <?php print $page["Title"]; ?>"><img src="<?php echo $HOSTNAME; ?>img/template/design1/feed-grey.gif" style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Rss"]; ?>" /></a>
 				  <a href="<?php print $url4.$tail; ?>" title="<?php print $_LANG["Print"]; ?> | <?php print $page["Title"]; ?>"><img style="width: 16px; height: 16px; border: 0px;" alt="<?php print $_LANG["Print"]; ?>" src="<?php echo $HOSTNAME; ?>img/template/design1/printer-grey.gif" /></a>
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "html", $URLPE["PageId"])."&amp;FUTURES=OK"; ?>' title='<?php print $_LANG["Futures"]; ?>'><<?php echo $HOSTNAME; ?>img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Futures"]; ?>' src="<?php print $template; ?>polimore.16x16.grey.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["SupportCenter"]; ?>' title='<?php print $_LANG["SupportCenter"]; ?>' src="<?php print $HOSTNAME.$template; ?>wrench_orange_grey.gif" />
				  <a href='<?php print $HOSTNAME.'index.php?'.encodeUrlAttribute("P", $URLPE["Application"], $URLPE["Language"], "pdf", $URLPE["PageId"])."&amp;PDF=OK"; ?>' title='<?php print $_LANG["Pdf"]; ?>'><img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Pdf"]; ?>' src="<?php print $HOSTNAME.$template; ?>page_white_acrobat.gif" /></a>
				  <img style="width: 16px; height: 16px; border: 0px;" alt='<?php print $_LANG["Logout"]; ?>' title='<?php print $_LANG["Logout"]; ?>' src="<?php print $HOSTNAME.$template; ?>16-em-cross-grey.gif" />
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
          <td><a href="<?php echo $BASENAME; ?>" title="<?php echo $BASENAME; ?>"><span class="poli">Poli</span><span class="more">more</span></a><span class="copyright"> © <a href='<?php print $HOSTNAME; ?>' title='<?php echo $_LANG["Product"]; ?>' class='copyright'><?php print $_LANG["Product"]; ?></a> <?php echo date('Y'); ?> </span><span class="copyright"><?php echo $_LANG['AllRightsReserved']; ?></span></td>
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
