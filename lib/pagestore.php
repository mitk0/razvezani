<?php
// $Id: pagestore.php,v 1.10 2003/12/16 18:07:46 holroy Exp $

require('lib/db.php');
require('lib/page.php');

// Abstractor for the page database.  Note that page.php contains the actual
//   code to read/write pages; this serves more general query functions.
class PageStore
{
  var $dbh;

  function __construct()
  {
    global $DBPersist, $DBServer, $DBUser, $DBPasswd, $DBName;

    $this->dbh = new WikiDB($DBPersist, $DBServer, $DBUser, $DBPasswd, $DBName);
  }

  // Create a page object.
  function page($name = '')
  {
    return new WikiPage($this->dbh, $name);
  }

  // Find text in the database.
  function find($text,$fullrecord=false)
  {
    global $PgTbl;

# SLOWER (4+s)
#    $qid = $this->dbh->query("SELECT t1.title, t1.body, t1.version, " .
#                             "MAX(t2.version) " .
#                             "FROM $PgTbl AS t1, $PgTbl AS t2 " .
#                             "WHERE t1.title = t2.title " .
#                             "GROUP BY t2.title, t1.version " .
#                             "HAVING t1.version = MAX(t2.version) " .
#                             "AND (body LIKE '%$text%' OR title LIKE '%$text%')");
# MUCH FASTER (.1s)
    $text = $this->dbh->escape($text);
    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, t1.time, " .
                             "t1.username, length, t1.comment, t1.mutable, t1.keywords, t1.body " .
                             "FROM $PgTbl t1 INNER JOIN " .
                             "(SELECT title, max(version) as version " .
                             "FROM $PgTbl GROUP BY title) t2 " .
                             "ON t1.title=t2.title AND t1.version=t2.version " .
                             "WHERE t1.title COLLATE LATIN1_GENERAL_CI LIKE '%$text%' OR t1.body COLLATE LATIN1_GENERAL_CI LIKE '%$text%'");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = $fullrecord 
                  ? array($result[3], $result[0], $result[2], $result[4],
                      $result[5], $result[6], $result[7] == 'on', $result[1], $result[8], $result[9])
                  : $result[0];
    }

    return $list;
  }

  // Retrieve a page's edit history.
  function history($page)
  {
    global $PgTbl;

    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    $qid = $this->dbh->query("SELECT time, author, version, username, " .
                             "comment " .
                             "FROM $PgTbl WHERE title='$page' " .
                             "ORDER BY version DESC");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = array($result[0], $result[1], $result[2], $result[3],
                      $result[4]);
    }

    return $list;
  }

  // Look up an interwiki prefix.
  function interwiki($name)
  {
    global $IwTbl;

    //$name = addslashes($name);
    $name = $this->dbh->escape($name);
    $qid = $this->dbh->query("SELECT url FROM $IwTbl WHERE prefix='$name'");
    if(($result = $this->dbh->result($qid)))
      { return $result[0]; }
    return '';
  }

  // Clear all the links cached for a particular page.
  function clear_link($page)
  {
    global $LkTbl;

    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    $this->dbh->query("DELETE FROM $LkTbl WHERE page='$page'");
  }

  // Clear all the interwiki definitions for a particular page.
  function clear_interwiki($page)
  {
    global $IwTbl;

    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    $this->dbh->query("DELETE FROM $IwTbl WHERE where_defined='$page'");
  }

  // Clear all the sisterwiki definitions for a particular page.
  function clear_sisterwiki($page)
  {
    global $SwTbl;

    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    $this->dbh->query("DELETE FROM $SwTbl WHERE where_defined='$page'");
  }

  // Add a link for a given page to the link table.
  function new_link($page, $link)
  {
    // Assumption: this will only ever be called with one page per
    //   script invocation.  If this assumption should change, $links should
    //   be made a 2-dimensional array.

    global $LkTbl;
    static $links = array();

    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    //$link = addslashes($link);
    $link = $this->dbh->escape($link);
    
    if(empty($links[$link]))
    {
      $this->dbh->query("INSERT INTO $LkTbl VALUES('$page', '$link', 1)");
      $links[$link] = 1;
    }
    else
    {
      $links[$link]++;
      $this->dbh->query("UPDATE $LkTbl SET count=" . $links[$link] .
                        " WHERE page='$page' AND link='$link'");
    }
  }

  // Add an interwiki definition for a particular page.
  function new_interwiki($where_defined, $prefix, $url)
  {
    global $IwTbl;

    $url = str_replace("'", "\\'", $url);
    if (preg_match("/(.*)\?(.*)/", $url, $match)) 
    {
      $match[2] = preg_replace("/&(?!amp;)/", '&amp;', $match[2]);
      $url = $match[1] . '?'. $match[2];
    }
    
    //$where_defined = addslashes($where_defined);
    $where_defined = $this->dbh->escape($where_defined);

    $qid = $this->dbh->query("SELECT where_defined FROM $IwTbl " .
                             "WHERE prefix='$prefix'");
    if($this->dbh->result($qid))
    {
      $this->dbh->query("UPDATE $IwTbl SET where_defined='$where_defined', " .
                        "url='$url' WHERE prefix='$prefix'");
    }
    else
    {
      $this->dbh->query("INSERT INTO $IwTbl(prefix, where_defined, url) " .
                        "VALUES('$prefix', '$where_defined', '$url')");
    }
  }

  // Add a sisterwiki definition for a particular page.
  function new_sisterwiki($where_defined, $prefix, $url)
  {
    global $SwTbl;

    $url = str_replace("'", "\\'", $url);
    if (preg_match("/(.*)\?(.*)/", $url, $match)) 
    {
      $match[2] = preg_replace("/&(?!amp;)/", '&amp;', $match[2]);
      $url = $match[1] . '?'. $match[2];
    }

    //$where_defined = addslashes($where_defined);
    $where_defined = $this->dbh->escape($where_defined);

    $qid = $this->dbh->query("SELECT where_defined FROM $SwTbl " .
                             "WHERE prefix='$prefix'");
    if($this->dbh->result($qid))
    {
      $this->dbh->query("UPDATE $SwTbl SET where_defined='$where_defined', " .
                        "url='$url' WHERE prefix='$prefix'");
    }
    else
    {
      $this->dbh->query("INSERT INTO $SwTbl(prefix, where_defined, url) " .
                        "VALUES('$prefix', '$where_defined', '$url')");
    }
  }

  // Find all twins of a page at sisterwiki sites.
  function twinpages($page)
  {
    global $RemTbl;

    $list = array();
    //$page = addslashes($page);
    $page = $this->dbh->escape($page);
    $q2 = $this->dbh->query("SELECT site, page FROM $RemTbl " .
                            "WHERE page LIKE '$page'");
    while(($twin = $this->dbh->result($q2)))
      { $list[] = array($twin[0], $twin[1]); }

    return $list;
  }

  // Lock the database tables.
  function lock()
  {
    global $PgTbl, $IwTbl, $SwTbl, $LkTbl;

    $this->dbh->query("LOCK TABLES $PgTbl WRITE, $IwTbl WRITE, $SwTbl WRITE, " .
                      "$LkTbl WRITE");
  }

  // Unlock the database tables.
  function unlock()
  {
    $this->dbh->query("UNLOCK TABLES");
  }

  // Retrieve a list of all of the pages in the wiki.
  function allpages($limit='',$sort='')
  {
    global $PgTbl;

# SLOWER (.4s)
#    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, t1.time, " .
#                             "t1.username, length, t1.comment, " .
#                             "t1.mutable, MAX(t2.version) " .
#                             "FROM $PgTbl AS t1, $PgTbl AS t2 " .
#                             "WHERE t1.title = t2.title " .
#                             "GROUP BY t2.title, t1.version " .
#                             "HAVING t1.version = MAX(t2.version)");
# FASTER (.1s)
    $limit = $limit ? "LIMIT $limit" : "";
    $sort = $sort ? "ORDER BY $sort" : "";
    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, t1.time, " .
                             "t1.username, length, t1.comment, t1.mutable, t1.keywords, t1.body " .
                             "FROM $PgTbl t1 INNER JOIN " .
                             "(SELECT title, max(version) as version " .
                             "FROM $PgTbl GROUP BY title) t2 " .
                             "ON t1.title=t2.title AND t1.version=t2.version $sort $limit");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = array($result[3], $result[0], $result[2], $result[4],
                      $result[5], $result[6], $result[7] == 'on', $result[1],$result[8],$result[9]);
    }

    return $list;
  }

  // Retrieve a list of all new pages in the wiki.
  function newpages($limit=0)
  {
    global $PgTbl;
    $limit = $limit ? "LIMIT $limit" : "";
    $qid = $this->dbh->query("SELECT title, author, time, username, " .
                             "length, comment " .
                             "FROM $PgTbl WHERE version=1 $limit");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = array($result[2], $result[0], $result[1], $result[3],
                      $result[4], $result[5]);
    }

    return $list;
  }

  // Return a list of all empty (deleted) pages in the wiki.
  function emptypages()
  {
    global $PgTbl;

# SLOW AS HELL (5s)
#    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, " .
#                             "t1.time, t1.username, t1.comment, t1.body, " .
#                             "MAX(t2.version) " .
#                             "FROM $PgTbl AS t1, $PgTbl AS t2 " .
#                             "WHERE t1.title = t2.title " .
#                             "GROUP BY t2.title, t1.version " .
#                             "HAVING t1.version = MAX(t2.version) " .
#                             "AND t1.body=''");
# MUCH FASTER (.1s)
    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, " .
                             "t1.time, t1.username, t1.comment " .
                             "FROM $PgTbl t1 INNER JOIN " .
                             "(SELECT title, max(version) as version " .
                             "FROM $PgTbl GROUP BY title) t2 " .
                             "ON t1.title=t2.title AND t1.version=t2.version" .
                             "WHERE t1.body=''");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = array($result[3], $result[0], $result[2],
                      $result[4], 0, $result[5]);
    }

    return $list;
  }

  // Return a list of information about a particular set of pages.
  function givenpages($names)
  {
    global $PgTbl;

    $list = array();
    foreach($names as $page)
    {
      //$esc_page = addslashes($page);
      $esc_page = $this->dbh->escape($page);
      $qid = $this->dbh->query("SELECT time, author, username, length, " .
                               "comment FROM $PgTbl WHERE title='$esc_page' " .
                               "ORDER BY version DESC");

      if(!($result = $this->dbh->result($qid)))
        { continue; }

      $list[] = array($result[0], $page, $result[1], $result[2],
                      $result[3], $result[4]);
    }

    return $list;
  }

  // Return a list of pages (not)containing specific keyword
  function keywords($keyword, $skrbina='',$limit='',$sort='')
  {
    global $PgTbl,$SkrbinaLen;
    /* if (preg_match("/^-/", $keyword)) {
    	$notlike = "NOT ";
    	$keyword = preg_replace("/^-/", "", $keyword);
    	$keyword = "-".$keyword; 
    } else { $notlike = ""; $keyword = "+".$keyword; }
    */
    if (preg_match("/^-/", $keyword)) {
    	$notmatch = "NOT ";
    	$keyword = substr($keyword,1);
    } else { $notmatch = ""; }    
    
    if ($skrbina == 1) {
    	$skrbinastr = "AND length<".$SkrbinaLen;
    } else if ($skrbina == -1) { 
      $skrbinastr = "AND length>".$SkrbinaLen;
    } else { $skrbinastr = ""; }
    
    $list = array();

#    $qid = $this->dbh->query("SELECT t1.title, t1.version, t1.author, t1.time, " .
#                             "t1.username, length, t1.comment, " .
#                             "t1.mutable, t1.keywords, MAX(t2.version), t1.body " .
#                             "FROM $PgTbl AS t1, $PgTbl AS t2 " .
#                             "WHERE t1.title = t2.title " .
#                             "AND (t1.keywords IS NOT NULL) " . 
#                             "AND $notmatch MATCH (t1.keywords) AGAINST ('$keyword') " .
#                             "$skrbinastr " .
#                             "GROUP BY t2.title, t1.version " .
#                             "HAVING t1.version = MAX(t2.version)");
#                             //"AND (t1.keywords $notlike RLIKE '\[\[:<:\]\]$keyword\[\[:>:\]\]' " .
#                             //"OR keywords IS NULL) $skrbinastr");
#				     //"AND (t1.keywords $notlike LIKE '$keyword' OR keywords IS NULL) $skrbinastr");
#				     //);
#				     //"AND (MATCH (t1.keywords) AGAINST ('$keyword') OR t1.keywords IS NULL) $skrbinastr");
#

    $limit = $limit ? "LIMIT $limit" : "";
    $sort = $sort ? "ORDER BY $sort" : "";
    $qry = "SELECT t1.title, t1.version, t1.author, t1.time, " .
                             "t1.username, length, t1.comment, " .
                             "t1.mutable, t1.keywords " .
                             #", t1.keywords, MAX(t2.version), t1.body " .
                             "FROM $PgTbl t1 INNER JOIN " .
                             "(SELECT title, max(version) as version " .
                             "FROM pages GROUP BY title) t2 " . 
                             "ON t1.title=t2.title AND t1.version=t2.version " .
                             "WHERE (t1.keywords IS NOT NULL) AND " . 
//                             "$notmatch MATCH (t1.keywords) AGAINST ('$keyword') $skrbinastr $sort $limit");
                             "$notmatch FIND_IN_SET('$keyword',REPLACE( t1.keywords,  ', ',  ',' )) $skrbinastr $sort $limit";

//if ($_SERVER['REMOTE_ADDR']=='193.77.151.137') echo 'evo qry '.$qry.'<br>';
                             
    $qid = $this->dbh->query($qry);
       			
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = array($result[3], $result[0], $result[2], $result[4],
                      $result[5], $result[6], $result[7] == 'on', $result[1], $result[8]);
    }
 
    return $list;
  }
 
 
  
 
   // get random page
  function random()
  {
    global $PgTbl, $SkrbinaLen;

# SLOW AS HELL (5s)
#    $qid = $this->dbh->query("SELECT t1.title, t1.body, t1.version, t1.keywords, " .
#                             "MAX(t2.version), length " .
#                             "FROM $PgTbl AS t1, $PgTbl AS t2 " .
#                             "WHERE t1.title = t2.title " .
#                             "GROUP BY t2.title, t1.version " .
#                             "HAVING t1.version = MAX(t2.version) " .
#                             "AND (t1.keywords NOT LIKE '%PosebnaStran%' " .
#                             "OR keywords IS NULL) AND length>$SkrbinaLen");
# MUCH FASTER (.1s)
    $qid = $this->dbh->query("SELECT t1.title " .
                             "FROM $PgTbl t1 INNER JOIN " .
                             "(SELECT title, max(version) as version " .
                             "FROM $PgTbl GROUP BY title) t2 " .
                             "ON t1.title=t2.title AND t1.version=t2.version " .
                             "WHERE (t1.keywords NOT LIKE '%PosebnaStran%' " .
                             "OR t1.keywords IS NULL) AND length>$SkrbinaLen");

    $list = array();
    while(($result = $this->dbh->result($qid)))
    {
      $list[] = $result[0];
    }
   
    
    $num = count($list);
    $choice = mt_rand(0,$num-1); 
    $page = $list[$choice];
    header('Location: ' . viewURL($page));
   
      
  }

 
 
 
 
  // Expire old versions of pages.
  function maintain()
  {
    global $PgTbl, $RtTbl, $ExpireLen, $RatePeriod;

    $qid = $this->dbh->query("SELECT title, MAX(version) FROM $PgTbl " .
                             "GROUP BY title");

    if ($ExpireLen != 0) 
    {
      while(($result = $this->dbh->result($qid)))
      {
        //$result[0] = addslashes($result[0]);
        $result[0] = $this->dbh->escape($result[0]);
        $this->dbh->query("DELETE FROM $PgTbl WHERE title='$result[0]' AND " .
                          "(version < $result[1] OR body='') AND " .
                          "TO_DAYS(NOW()) - TO_DAYS(supercede) > $ExpireLen");
      }
    }

    if($RatePeriod)
    {
      $this->dbh->query("DELETE FROM $RtTbl " .
                        "WHERE ip NOT LIKE '%.*' " .
                        "AND TO_DAYS(NOW()) > TO_DAYS(time)");
    }
  }
}
?>
