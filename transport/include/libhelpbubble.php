<?php
	$baseURL = $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
	if($baseURL != $_SESSION["BASECONTROL"]) die("<script type='text/javascript'>window.location = 'http://transport.polimore.com/'; </script>");
?>
<?php
if( isset($_GET['Filename']))
{
	HelpFile($_GET['Filename']);
}
else if(isset($_GET['String']) AND isset($_GET['Extension']))
{
	HelpBoard($_GET['String'], $_GET['Extension']);
}
?>