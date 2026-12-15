<?php
// *********************
// VARIABLES
// *********************
$web_root = $_SERVER['DOCUMENT_ROOT'];
$current_dir = __DIR__;
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$domain_root = $protocol . $_SERVER['HTTP_HOST'] . '/';
$web_path = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__);
define('UPP_ROOT', dirname(__DIR__)); // Moves up one level from public/
// *********************
// *********************

// *********************
// SOME SERVER VALUES
// *********************
echo "\$_SERVER['DOCUMENT_ROOT'] = <br/>".$web_root."<br/><br/>";
echo "__DIR__ = <br/>".$current_dir."<br/><br/>";
echo "(!empty(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] !== 'off') ? \"https://\" : \"http://\" <br/>".$protocol."<br/><br/>";
echo "\$protocol . \$_SERVER['HTTP_HOST'] . '/' = <br/>".$domain_root."<br/><br/>";
echo "str_replace(\$_SERVER['DOCUMENT_ROOT'], '', __DIR__) = <br/>".$web_path."<br/><br/>";

echo UPP_ROOT."/src/app_root_config.php = <br/>";
require_once UPP_ROOT . '/src/app_root_config.php';
echo "<br/><br/>";

echo "/srv/app_root_config.php = <br/>";
require_once '/srv/app_root_config.php';
echo "<br/><br/>";
// *********************
// *********************
?>
