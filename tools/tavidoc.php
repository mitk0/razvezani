<?php
// $Id: tavidoc.php,v 1.3 2003/10/22 13:16:05 holroy Exp $

?><html>
 <head>
  <title>TaviDoc</title>	
 </head>
 <body><?php

//////////////////////////////////////////////////////////////////////////
//
//	S t a t i c
//

// Required for database connectivity
require_once('config.php');

// Required for rendering
require_once('lib/defaults.php');
require_once('parse/main.php');
require_once('parse/html.php');
require_once('parse/transforms.php');

// TaviDoc defaults
$TDOutputPath		= 'tavidoc/';
$TDTemplateFile		= 'tavidoc.template.html';
$TDPageQueue			= array();

// Tavi defaults
$CustomParseEngine 	= array('parse_elem_flag',
					'parse_raw_html',
					'custom_parse_hyperlink_description',
					'parse_hyperlink',
					'custom_parse_freelink',
					'parse_bold',
					'parse_italic',
					'parse_teletype',
					'parse_heading',
					'parse_table',
					'parse_horiz',
					'parse_indents',
					'parse_newline',
					'parse_elements');
$DisplayEngine['hr']		= 'custom_display_html_hr';
$DisplayEngine['ref']		= 'custom_display_html_ref';
$FlgChr						= chr(255);

//////////////////////////////////////////////////////////////////////////
//
//	M a i n l i n e
//

// Report
echo '<h1>TaviDoc</h1>';

// Check if the user has properly set a configuration page name
parse_str($QUERY_STRING);
if (!isset($page))
  die('No page specified');

// Load the template
$TDTemplate = join('', file($TDTemplateFile));

// Open the database
mysqli_report(MYSQLI_REPORT_OFF);
$TDLink = mysqli_connect($DBServer, $DBUser, $DBPasswd);
if($TDLink === false)
  die('Database connection failed');
if(mysqli_select_db($TDLink, $DBName) == false)
  die('Database selection failed');
mysqli_set_charset($TDLink, 'utf8mb4');

// Report
echo 'Processing configuration page <a href="',
  "index.php?page=$page", '">', $page, "</a>.<br />\n";
echo 'Using template <a href="', $TDTemplateFile, '">',
  $TDTemplateFile, "</a>.<br />\n";
echo 'Output into path <a href="', $TDOutputPath, '">',
  $TDOutputPath, "</a>.<br />\n",
  '<ol>';

$TDPageQueue[] = $page;
$i = 0;
while ($i < count($TDPageQueue))
{
  $Title	= $TDPageQueue[$i];
  $Messages	= array();
  $PageCount	= count($TDPageQueue);

  // Render using Tavi
  $Entity	= array();
  $body		= parseText(query_page_body($Title),
			    $CustomParseEngine, '');

  // Macros
  $body		= str_replace(array('[TITLE]',
				    '[BODY]',
				    '[TIMESTAMP]',
				    '[YEAR]'),
			      array($Title,
				    $body,
				    date('w, F jS Y, G:i'),
				    date('Y')),
			      $TDTemplate);

  // Write file
  $filename	= $TDOutputPath.filename($Title);
  $fid 		= fopen($filename, 'w');
  fwrite($fid, $body);
  fclose($fid);

  // Report
  $dif = (count($TDPageQueue) - $PageCount);
  echo '<li>',
    'Writing page <a href="index.php?page=', $Title, '">', $Title, '</a>',
    ' to file <a href="'.$filename.'">', $filename, '</a>',
    ($dif > 0 ? ", $dif new pages found" : '');

  if (count($Messages) > 0)
  {
    echo '<ol>';
    foreach ($Messages as $Message)
      echo '<li>'.$Message.'</li>';
    echo '</ol>';
  }

  echo '</li>';
  flush();
  ++$i;
}

// Close the database
mysqli_close($TDLink);

echo "</ol>\n", "Succesfully completed.\n";

//////////////////////////////////////////////////////////////////////////
//
//	F u n c t i o n s
//

//------------------------------------------------------------------------
// Create the filename from a page title
function filename($Title)
{
  return strtolower(urlencode(str_replace(' ', '_', $Title))).'.html';
}

//------------------------------------------------------------------------
// Die with a nice error
function query_error($sql)
{
  global $TDLink;
  die('<big>MySQL Error '.mysqli_errno($TDLink).': '.mysqli_error($TDLink)
    .'</big><br /><code>'.nl2br($sql).'</code>');
}

//------------------------------------------------------------------------
// Extract the body from a page
function query_page_body($Title)
{
  global $DBTablePrefix, $TDLink;

  $Title = mysqli_real_escape_string($TDLink, $Title);

  $sql	= 'select body
	   from '.$DBTablePrefix."pages
	   where title = '$Title'
	   order by version desc";
  $qid	= mysqli_query($TDLink, $sql)	or query_error($sql);
  $row	= mysqli_fetch_row($qid)	or query_error($sql);
  mysqli_free_result($qid)	or query_error($sql);

  return $row[0];
}

//------------------------------------------------------------------------
// Query the Wiki whether a page exists with given title
function query_page_exists($Title)
{
  global $DBTablePrefix, $TDLink;

  $Title = mysqli_real_escape_string($TDLink, $Title);

  $sql	= 'select count(*)
	   from '.$DBTablePrefix."pages
	   where title = '$Title'";
  $qid	= mysqli_query($TDLink, $sql)	or query_error($sql);
  $row	= mysqli_fetch_row($qid) or query_error($sql);
  mysqli_free_result($qid)	or query_error($sql);

  return($row[0] > 0? TRUE : FALSE);
}

//------------------------------------------------------------------------
// Custom renderer for horizontal rulers
function custom_display_html_hr()
{
  return "<hr noshade size=\"2\" />\n";
}

//------------------------------------------------------------------------
// Custom parser which strips of the braces from links
function custom_parse_hyperlink_description($text)
{
  global $UrlPtn;

  return preg_replace_callback("/\\[($UrlPtn) ([^]]+)]/",
    function ($m) { return url_token($m[1] ?? '', $m[4] ?? ''); },
    $text);
}

//------------------------------------------------------------------------
// Custom display engine which nullifies non-existing pages
function custom_display_html_ref($page, $appearance, $hover = '',
				 $anchor = '', $anchor_appearance = '')
{
  global $SeparateLinkWords, $TDPageQueue, $Messages;

  if ($hover != '')
    $hover = ' title="' . $hover . '"';

  if (query_page_exists($page)) {
    $found = FALSE;
    foreach($TDPageQueue as $t)
      if ($t == $page)
	$found = TRUE;

    if (!$found)
      $TDPageQueue[] = $page;

    if ($SeparateLinkWords && $page == $appearance)
      $appearance = html_split_name($page);

    return '<a href="'.viewURL($page).$anchor.'"'.$hover.'>'
      .$appearance.$anchor_appearance.'</a>';
  } else {
    $Messages[] = 'Page <a href="index.php?action=edit&page='.$page.'">'
      .$page.'</a> missing from Wiki.';

    return $appearance;
  }
}

//------------------------------------------------------------------------
// Custom parser which strips of the braces from links
function custom_parse_freelink($text)
{
  return preg_replace_callback(
    "/\\(\\(([-A-Za-z0-9 _+\\/.,;:!?'\"\\[\\]\\{\\}&\xc0-\xff]+)()()\\)\\)/",
    function ($m) {
      return freelink_token($m[1] ?? '', $m[2] ?? '', $m[3] ?? '', '', '');
    },
    $text);
}

//------------------------------------------------------------------------
// Overwrite the normal viewURL code to return the filename
function viewURL($page, $version = '', $full = '')
{
  return filename($page);
}

?> </body>
</html>
