<?php
// $Id: db.php,v 1.5 2003/12/16 18:07:46 holroy Exp $

// MySQL database abstractor.  It should be easy to port this to other
//   databases, such as PostgreSQL.
class WikiDB
{
  var $handle;
  var $qrys;

  function __construct($persistent, $server, $user, $pass, $database)
  {
    mysqli_report(MYSQLI_REPORT_OFF);
    // mysql_* treated an empty host as localhost. mysqli rejects the
    // persistent prefix alone, so "p:" is not a valid address.
    if($server === '' || $server === null)
      { $server = 'localhost'; }
    $host = $persistent ? 'p:'.$server : $server;
    $this->handle = mysqli_connect($host, $user, $pass);

    if($this->handle === false)
      { die(defined('LIB_ErrorDatabaseConnect') ? LIB_ErrorDatabaseConnect : 'Error connecting to database.'); }

    if(mysqli_select_db($this->handle, $database) == false)
      { die(defined('LIB_ErrorDatabaseSelect') ? LIB_ErrorDatabaseSelect : 'Error selecting database.'); }

    // Old mysql_* clients did not SET NAMES. mysqli on PHP 8 defaults to
    // utf8mb4, which would reinterpret bytes stored under that client.
    mysqli_set_charset($this->handle, 'latin1');

    if(($_GET['mitko'] ?? '') === 'db') $this->qrys = array();
  }

  function query($text)
  {
    $count = 1;
    $debug = (($_GET['mitko'] ?? '') === 'db');
    if($debug) $text = preg_replace("/^SELECT /i","SELECT SQL_NO_CACHE ",$text);
    $start = microtime(true);
    if(!($qid = mysqli_query($this->handle, $text)))
      { die("<strong>".LIB_ErrorDatabaseQuery."</strong><p>$text</p>"); }
    if($debug) {
    	if(isset($this->qrys[$text])) {
    		$this->qrys[$text]['count'] += 1;
    		$this->qrys[$text]['time'] += microtime(true) - $start;
    	} else {
    		$this->qrys[$text] = array(
    			'count' => 1,
    			'time' => microtime(true) - $start,
    		);
    	}
    }
    return $qid;
  }

  function result($qid)
  {
    return mysqli_fetch_row($qid);
  }

  function escape($str)
  {
    return mysqli_real_escape_string($this->handle, $str);
  }
}
?>
