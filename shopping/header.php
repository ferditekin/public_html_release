<?php
require_once('connect.php');
$Company = 'Shopping';

ConnectDb();

if(isset($_POST['password']))
{
	if($_POST['password'] != '')
	{
		global $mysqli;	
		ConnectDb();
		$query8 = 'select * from category where ID=0 AND Name="'.$_POST["password"].'"';
		$Result8 = FetchDb($query8);

		if($_POST['username'] == $Result8->Name)
		{
			$_SESSION['Username'] = $Result8->Name;
		}
		else
		{
			$_SESSION['Username'] = '';
			//session_unset($_SESSION["Username"]);
			unset($_SESSION['Username']);
		}
	}
}



if(isset($_GET['P']))
{
	//echo ' burası 1 '; exit();
	
	if($_GET['P'])
	{
		$queryt = 'select * from product where ID="'.$_GET['P'].'"';
		$ResultT = FetchDb($queryt);
		
		if($ResultT->N1 != '')$Name = $ResultT->N1;
		else if($ResultT->N6 != '')$Name = $ResultT->N6;
		else if($ResultT->N2 != '')$Name = $ResultT->N2;
		else if($ResultT->N3 != '')$Name = $ResultT->N3;
		else if($ResultT->N4 != '')$Name = $ResultT->N4;
		else if($ResultT->N5 != '')$Name = $ResultT->N5;
		else if($ResultT->N7 != '')$Name = $ResultT->N7;
		else if($ResultT->N8 != '')$Name = $ResultT->N8;
		$title = $Name;
		$titled = '';
		if($ResultT->Stok < 0)$stext = 'Yok';
		else $stext = 'Var';
		
		if($ResultT->Cost != '')$titled .= 'Ücret: '.$ResultT->Cost.', ';
		$titled .= 'Stok Miktarı: '.$stext.', ';
		$titled .= $ResultT->Description;
		$titled = substr($titled, 0, 250); 
	}
	else
	{
		$title = $Company;
		$titled = 'Özel ürünlerimizi yanda bulunan kategorilerden inceleyebilir ve online siparis verebilirsiniz.';
		$titled = substr($titled, 0, 250);
	}
}
else if(isset($_GET['C']))
{ 
	if($_GET['C'] >= 0)
	{ 
		if($_GET['C'] == 0)
		{
			$title = 'Ürünler ('.$Company.')';
			$titled = 'Özel ürünlerimizi yanda bulunan kategorilerden inceleyebilir ve online siparis verebilirsiniz.';
			$titled = substr($titled, 0, 250); 
		}
		else
		{
			$queryt = 'select * from category where ID="'.$_GET['C'].'"';
			$ResultT = FetchDb($queryt);
			//$title = $ResultT->Name;
			
			if(isset($ResultT->Name) != '')$title = $ResultT->Name;
			else $title = $Company;

			if(isset($ResultT->Description) != '')$titled = substr($ResultT->Description, 0, 250);
			else $titled = $title;
		}
	}
	else
	{
		if(isset($Company))$titled = $Company;
		else $titled = 'Shopping basket.';

		if(isset($ResultT->Name))$title = $ResultT->Name;
		else $title = $Company;
	}
}
else if(isset($_GET['I']))
{
	if($_GET['I'] == 1)
	{
		$title = 'Hakkımızda ('.$Company.')';
		$titled = 'Polimore Bilgi ve İletişim Teknolojileri.';
		$titled = substr($titled, 0, 250);
	}
	else if($_GET['I'] == 2)
	{
		$title = 'İletişim ('.$Company.')';
		$titled = 'Polimore Bilgi ve İletişim Teknolojileri. 06450 Dİkmen Çankaya/ANKARA TÜRKİYE';
	}
}
else
{
	$title = ''.$Company.'';
	$titled = 'Polimore Bilgi ve İletişim Teknolojileri';
}

?>