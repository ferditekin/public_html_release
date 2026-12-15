<?php
error_reporting(E_ALL ^ E_NOTICE);
session_start();

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

	$HOST	= '127.0.0.1';
	$DB		= 'shopping2';
	$USER	= 'ferditekin';
	$PASS	= '123456';
	$CATCOUNT = 6;
	$PROCOUNT = 24;
	$HOSTNAME = 'http://192.168.0.14/~ferditekin/shopping/';

	$mysqli = new mysqli();

	function ConnectDb()
	{
		global $HOST, $DB, $PASS, $USER, $mysqli;

		mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

		try
		{
			$mysqli = new mysqli($HOST, $USER, $PASS, $DB);
			$mysqli->set_charset('utf8mb4');
		}
		catch (mysqli_sql_exception $e)
		{
			error_log($e->getMessage());
			die('Database connection failed.');
		}
	}

	function CloseDb()
	{
		global $mysqli;
		return $mysqli->close();
	}

	function QueryDb($querystring)
	{
		global $mysqli;
		return $mysqli->query($querystring);
	}

	function FetchDb($querystring)
	{
		global $mysqli;
		$result = $mysqli->query($querystring);
		return $result->fetch_object();
	}

	function FetchDb2($querystring)
	{
		global $mysqli;
		$result = $mysqli->query($querystring);
		return $result->fetch_object();
	}

function ConvertMysqlToHtmlDate($CurrentDate, $format = '.')
{
    if ($format === '')
	{
        $format = '.';
    }
    
    $cleanDate = str_replace(['/', '.'], '-', $CurrentDate);

    $parts = explode('-', $cleanDate);
    
    if (count($parts) < 3) {
        return $CurrentDate;
    }
    
    return $parts[2] . $format . $parts[1] . $format . $parts[0];
}

function curPageURL()
{

  if (isset($_SERVER['REQUEST_URI'])) {
    $uri = $_SERVER['REQUEST_URI'];
  }
  else {
    if (isset($_SERVER['argv'])) {
      $uri = $_SERVER['SCRIPT_NAME'] .'?'. $_SERVER['argv'][0];
    }
    elseif (isset($_SERVER['QUERY_STRING'])) {
      $uri = $_SERVER['SCRIPT_NAME'] .'?'. $_SERVER['QUERY_STRING'];
    }
    else {
      $uri = $_SERVER['SCRIPT_NAME'];
    }
  }

  $uri = '/'.ltrim($uri, '/');

  return $uri;
}
?>