<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once('header.php');
?>
<?php
if(isset($_POST['sepet']) || isset($_POST['PID']))
{
	if(!isset($_SESSION['SepetOlayi']))$_SESSION['SepetOlayi'] = date('YmdHsm').rand(100000000,999999999);
}
?>
<?php
if(isset($_SESSION['SepetOlayi']) || isset($_POST['PID']))
{
	if(isset($_POST['sepet']) || isset($_POST['PID']))
	{
		if(isset($_SESSION['Product'][$_POST['PID']]))
		{
			if($_POST['QUANT'] > 0) $quant = $_POST['QUANT'];
			else $quant = 1;
			
			$_SESSION['Product'][$_POST['PID']] += $quant;
		}
		else
		{
			if($_POST['QUANT'] > 0) $quant = $_POST['QUANT'];
			else $quant = 1;
			
			$_SESSION['Product'][$_POST['PID']] = $quant;
		}
		
		if(isset($_SESSION['ProductCount']))$_SESSION['ProductCount'] += $quant;
		else $_SESSION['ProductCount'] = $quant;
	}
}
?>
<?php
if(isset($_SESSION['SepetOlayi']) || isset($_POST['PDID']))
{
	if(isset($_POST['sepettensil']) || isset($_POST['PDID']))
	{
		if(isset($_SESSION['ProductCount']))
		{
			if($_POST['QUANT'] > 0) $quant = $_POST['QUANT'];
			else $quant = 1;
			
			if($_SESSION['Product'][$_POST['PDID']] < $quant) $quant = $_SESSION['Product'][$_POST['PDID']];
			else $quant;
			
			if($_SESSION['ProductCount'] > $quant)$_SESSION['ProductCount'] -= $quant;
			else $_SESSION['ProductCount'] = 0;
		}
		else $_SESSION['ProductCount'] = 0;
		
		if(isset($_SESSION['Product'][$_POST['PDID']]))
		{
			if($_POST['QUANT'] > 0) $quant = $_POST['QUANT'];
			else $quant = 1;
			
			if($_SESSION['Product'][$_POST['PDID']] < $quant) $quant = $_SESSION['Product'][$_POST['PDID']];
			else $quant;
			
			if($_SESSION['Product'][$_POST['PDID']] > $quant)
			{ 
				$_SESSION['Product'][$_POST['PDID']] -= $quant;
			}
			else
			{ 
				unset($_SESSION['Product'][$_POST['PDID']]);
			}
		}
	}
}
?><?xml version="1.0" encoding="UTF-8" ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html version="-//W3C//DTD XHTML 1.1//EN" 
lang="tr" 
dir="ltr" 
xml:lang="tr" 
xmlns="http://www.w3.org/1999/xhtml" 
xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" 
xsi:schemaLocation="http://www.w3.org/1999/xhtml http://www.w3.org/MarkUp/SCHEMA/xhtml11.xsd" 
>
<head>
<title><?php if(isset($title)) echo $title; else echo 'Anasayfa'; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="keywords" content="<?php if(isset($title)) echo $title; else echo 'Anasayfa'; ?>" />
<meta name="description" content="<?php if(isset($titled)) echo $titled; else echo 'Anasayfa'; ?>" />
<meta http-equiv="Expires" content="<?php echo date('D, d M Y H:m:s \G\M\T'); ?>" />
<link rel="shortcut icon" href="favicon.ico" />
<link rel="stylesheet" href="COMPONENT.css" type="text/css" />
</head>
<body>
<table width="740" cellpadding="5" cellspacing="0" border="0" style="margin: 0px auto;" >
  <tr>
    <td><table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td><a href="index.php" title="Shopping"><img src="img/logo.3.png" style="border: 0;" alt="Logo"/></a></td>
          <td>
			<table width="100%" border="0">
              <tr> 
                <td><table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow1">
                    <tr>
                      <td align="left" valign="top"><img src="img/tl.gif" width="14" height="14" alt="corner_tl" /></td>
                      <td align="right" valign="top" ><a href="index.php" style="color:white" title="Anasayfa" >Anasayfa</a> 
                        | <a href="index.php?I=1" style="color:white" title="Hakkımızda" >Hakkımızda</a> 
                        | <a href="index.php?C=0" style="color:white" title="Ürünler" >Ürünler</a> 
                        | <a href="img/upload/kampanyalar.xls" style="color:white" title="Kampanyalar" onclick="window.open(this.href); return false;">Kampanyalar</a> 
                        | <a href="index.php?I=2" style="color:white" title="İletişim" >İletişim</a> 
						<?php
							if(isset($_SESSION['Username']) && $_SESSION['Username'] != '')
							{
								echo '| <a href="indexadmin.php';
								if(isset($_GET['C']) && $_GET['C']!='') echo '?Product=OK&amp;C='.$_GET['C'];
								echo '" title="Yönetici Oturumunu Aç"><img src="img/login.user.01.png" width="24" height="24" alt="Username" style="border: 0; vertical-align:top"  /> </a>';
								echo '| <a href="indexadmin.php?LOGOUT=OK" title="Yönetici Oturumunu Kapat"><img src="img/logout.01.black.png" style="border: 0; vertical-align:top"  width="24" height="24" alt="Logout" /> </a>';
							}	
						?>
                      </td>
                      <td align="right" valign="top"><img src="img/tr.gif" width="14" height="14" alt="corner_tr" /></td>
                    </tr>
                  </table></td>
              </tr>
              <tr> 
                <td>
					<table width="100%" border="0" cellpadding="0" cellspacing="0" class="innershadow2">
					<tr> 
						<td align="left" valign="bottom"><img src="img/bl.gif" width="14" height="12" alt="corner_bl"/>
						</td>
						<td align="right" valign="top">
							<?php
							if(isset($_SESSION['ProductCount']))
							{
								if($_SESSION['ProductCount'] > 0)
								{
									$url = curPageURL();
									$url = str_replace('&amp;S=OK','', $url);
									$url = str_replace('?S=OK','', $url);
									$url = str_replace('&amp;I=0','', $url);
									$url = str_replace('&I=0','', $url);
									$url = str_replace('?C=','&amp;C=', $url);
									$url = str_replace('&P=','&amp;P=', $url);
									$url = str_replace('&C=','&amp;C=', $url);
									$url = str_replace('index.php','index.php?S=OK&amp;I=0', $url);
									echo '<div style="text-align: left; vertical-align: top; padding-right: 0px; padding-bottom: 0px;">';
									echo '<a href="'.$url.'" title="Siparişlerin hazır seni bekliyor.">';
									echo '<b>'.$_SESSION['ProductCount'].'</b> Adet siparişin hazır <img src="img/shopping.32.32.black.png" style="border: 0;" alt="Siparişin seni hazır bekliyor." width="32" height="32" />';
									echo '</a> ';
									echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
									echo '</div>';									
								}
								else echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
							}
							else echo '<img src="img/blank.gif" width="4" height="38" alt="corner_blank" />';
							?>
						</td>
						<td align="right" valign="bottom">
							<form style="margin: 0px; margin-top: 0px; margin-left: 0px" action="index.php" name="formsearch1" method="post">
							<div style="text-align: right; vertical-align: middle; padding-right: 0px; padding-bottom: 0px;">
							<span class="blink1">Ürün ara (en az 2 karakter ile)</span>
							<input name="search" type="text" size="10" id="search" />
							<input name="SubmitSearch" type="submit" id="SubmitSearch" value="Ara" /> 
							</div>
							</form>
							<img src="img/br.gif" width="14" height="12" alt="corner_br" />
						</td>
					</tr>
                  </table></td>
              </tr>
            </table></td>
        </tr>
      </table></td>
  </tr>
  <tr>
    <td class="cattable4"> 
      <?php  
		  if(isset($_GET['S']) || isset($_GET['I']))
		  { 
		  	if(isset($_GET['S']) && $_GET['S'] == 'OK')
		  	{
		  		require_once('cart.php');
		  	}
		  	else if($_GET['I'] == 1)
			{
				require_once('page1.php');
			}
			else if($_GET['I'] == 2)
			{
				require_once('page2.php');
			}
		  }
		  else
		  { 
			if(!isset($_GET['P']) AND !isset($_POST['search']))require_once('category.php'); 
			if(!isset($_GET['P']) AND !isset($_POST['search']))require_once('product.php');
			if(isset($_GET['P']) AND !isset($_POST['search']))require_once('productdetail.php');
			if(isset($_POST['search']))require_once('productsearch.php');
		  }
		  
	  ?>
    </td> 
  </tr>
  <tr>
    <td align="right"></td>
  </tr>
  <tr>
    <td align="center">
		<a href="index.php" title="Shopping Basket">
  		<?php 
			echo '<span class="blink4">'.date('Y');
		?>
		&copy;
		<?php
			echo ''.$Company.'</span>';
		?>
		</a>
		<?php echo '<span class="polimore2"> <br />Designed by Polimore</span>'; ?>
		<p><a href="https://validator.w3.org/check?uri=referer"><img src="https://www.w3.org/Icons/valid-xhtml11" alt="Valid XHTML 1.1" height="31" width="88" /></a></p>
	</td>
  </tr>
</table>
</body>
</html>
<?php
// require_once("footer.php");
?>