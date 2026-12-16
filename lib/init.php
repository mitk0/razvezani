<?php
// $Id: init.php,v 1.14 2003/12/16 20:33:59 holroy Exp $

// General initialization code.

require('lib/defaults.php');
require('config.php');
require('lib/url.php');
require('lib/pagestore.php');
require('lib/rate.php');

$PgTbl = $DBTablePrefix . 'pages';
$IwTbl = $DBTablePrefix . 'interwiki';
$SwTbl = $DBTablePrefix . 'sisterwiki';
$LkTbl = $DBTablePrefix . 'links';
$RtTbl = $DBTablePrefix . 'rate';
$RemTbl = $DBTablePrefix . 'remote_pages';

$FlgChr = chr(255);                     // Flag character for parse engine.

// Language constants are used if the database connection fails.
if (defined("LANGUAGE_CODE")) { // added quotes around string by fry
  require('lang/lang_'. LANGUAGE_CODE . '.php');
} else {
  require('lang/default.php');
}

$pagestore = new PageStore();
$db = $pagestore->dbh;

$Entity = array();                      // Global parser entity list.

$RefList = array(); // Array of referenced links, see view_macro_reflist

// Read user preferences from cookie.

$prefstr = isset($_COOKIE[$CookieName])
           ? $_COOKIE[$CookieName] : '';

if(!empty($prefstr))
{
  if(preg_match("/rows=([[:digit:]]+)/", $prefstr, $result))
    { $EditRows = $result[1]; }
  if(preg_match("/cols=([[:digit:]]+)/", $prefstr, $result))
    { $EditCols = $result[1]; }
  if(preg_match("/user=([^&]*)/", $prefstr, $result))
    { $UserName = urldecode($result[1]); }
  if(preg_match("/days=([[:digit:]]+)/", $prefstr, $result))
    { $DayLimit = $result[1]; }
  if(preg_match("/auth=([[:digit:]]+)/", $prefstr, $result))
    { $AuthorDiff = $result[1]; }
  if(preg_match("/min=([[:digit:]]+)/", $prefstr, $result))
    { $MinEntries = $result[1]; }
  if(preg_match("/hist=([[:digit:]]+)/", $prefstr, $result))
    { $HistMax = $result[1]; }
  if(preg_match("/tzoff=(-?[[:digit:]]+)/", $prefstr, $result))
    { $TimeZoneOff = $result[1]; }
}

if($Charset != '')
  { header("Content-Type: text/html; charset=$Charset"); }

?>
