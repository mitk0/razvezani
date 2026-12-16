<?php
// $Id: common.php,v 1.13 2003/12/16 20:29:27 holroy Exp $

// This function generates the common prologue and header
// for the various templates.
//
// Its parameters are passed as an associative array with the following
// members:
//
//   'norobots' => An integer; if nonzero, robots will be forbidden to
//                 index the page or follow links from the page.
//   'title'    => A string containing the page title.  This function
//                 will append ' - WikiName' to the title.
//   'heading'  => A string containing the page's heading.
//   'headlink' => A string.  If not empty, it will be appended to the
//                 page's heading as a link to find the contents of the
//                 string in the database.
//   'headsufx' => A string containing the heading suffix.  If not
//                 empty, it will be printed after the heading link.
//   'toolbar'  => An integer; if nonzero, the toolbar will be displayed.

function template_common_prologue($args)
{
  global $WikiName, $HomePage, $WikiLogo, $MetaKeywords, $MetaDescription;
  global $StyleScript, $SeparateTitleWords, $SeparateHeaderWords, $pagestore;

  $keywords = ' ' . html_split_name($args['headlink']);
  $keywords = str_replace('"', '&quot;', $keywords);
  $edit = $args['title'];

  preg_match("/^(.*)\//", $args['headlink'], $path); // Find startpath of page
  ob_start();                           // Start buffering output.

  if($SeparateTitleWords)
    { $args['title'] = html_split_name($args['title']); }
?>
<!DOCTYPE html
          PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
          "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transtitional.dtd">
<html   xmlns   = "http://www.w3.org/1999/xhtml">
<head>
<meta name="KEYWORDS" content="<?php print $MetaKeywords . $keywords; ?>" />
<meta name="DESCRIPTION" content="<?php print $MetaDescription; ?>" />
<?php
  if($args['norobots'])
  {
?>
<meta name="ROBOTS" content="NOINDEX, NOFOLLOW" />
<?php
  }
?>
<link rel="STYLESHEET" href="<?php print $StyleScript; ?>" type="text/css" />
<title><?php print $args['title'] . ' - ' . $WikiName; ?></title>

</head>
<body>
  
<div id="logobabe">
<table border="0" cellpadding="0" cellspacing="0">
<tr>
<td height="100"><a href="?"><img src="/images/1-1.png" width="290" height="100" border="0" /></a></td>
<td height="100"><a href="?"><img src="/images/1-2.png" width="174" height="100" border="0" /></a></td>
<td height="100"><a href="?"><img src="/images/1-3.png" width="159" height="100" border="0" /></a></td>
</tr>
<tr>
<td height="26"><img src="/images/t.png" width="290" height="26" border="0" /></td>
<td height="26"><a href="?"><img src="/images/2-2.png" width="174" height="26" border="0" /></a></td>
<td height="26"><a href="?"><img src="/images/2-3.png" width="159" height="26" border="0" /></a></td>
</tr>
<tr>
<td height="115"><img src="/images/t.png" width="290" height="115" border="0" /></td>
<td height="115"><img src="/images/t.png" width="174" height="115" border="0" /></td>
<td height="115"><a href="?"><img src="/images/3-3.png" width="160" height="115" border="0" alt="" /></a></td>
</tr>
</table>
</div>
<div id="toolbar-top">
<?php

if($args['edit'])
{
	if($args['editver'] == 0)
    	{
      	echo '<span class=uredi><a href="'. editUrl($args['edit']) . '">'.TMPL_EditDocument.'</a></span>'; 
    	}
   else if($args['editver'] == -1)
    {
      echo '<span class=uredi>'.TMPL_NoEditDocument.'</span>';
    }
   else
    {
      echo '<span class=uredi><a href="' . editUrl($args['edit'], $args['editver']) . '">'.
           TMPL_EditArchiveVersion . '</a></span>';
    }
}


print html_toolbar_top2($path[1]);


if($args['podlipo'])
	{ 
	if (preg_match("/pod\ lipo$/", $args['podlipo'])) {
		echo '';
	} else {
	echo '<span class=uredi><a href="' .viewUrl($args['podlipo']) . '/pod lipo">pod lipo</a></span>';
	}

	}
	
if($args['history'])
  {
    echo '<span class=uredi><a href="'. historyURL($args['history']). '">'.
         TMPL_ViewDocHistory . '</a></span>';
  }
  
 
 ?>

</div>
<div id="leftmenu">
<?php print $args['menu']; ?>
</div>
<div id="body">
<h1>
<?php
    print $args['heading'];
    if($args['headlink'] != '')
    {
?>
<a class="title" href="<?php print findURL($args['headlink']); ?>">
<?php
    if($SeparateHeaderWords)
      { print html_split_name($args['headlink']); }
    else
      { print $args['headlink']; }
?></a>
<?php
    }
    print $args['headsufx'];
?>
  </h1>
<?php
}

// This function generates the common prologue and header
// for the various templates.
//
// Its parameters are passed as an associative array with the following
// members:
//
//   'twin'      => A string containing the page's name; if not empty,
//                  twin pages will be sought and printed.
//   'edit'      => A string containing the page's name; if not empty,
//                  an edit link will be printed.
//   'editver'   => An integer containing the page's version; if not
//                  zero, the edit link will be directed at the given
//                  version.  If it is -1, the page cannot be edited,
//                  and a message to that effect will be printed.
//   'history'   => A string containing the page's name; if not empty,
//                  a history link will be printed.
//   'timestamp' => Timestamp for the page.  If not empty, a 'document
//                  last modified' note will be printed.
//   'nosearch'  => An integer; if nonzero, the search form will not appear.

function template_common_epilogue($args)
{
  global $FindScript, $pagestore;

?>
<div id="footer">

<div id="toolbar-bottom">
<?php
  if($args['edit'])
  {
    if($args['editver'] == 0)
    {
      echo '<a href="'. editUrl($args['edit']) . '">'.TMPL_EditDocument.'</a>'; 
    }
    else if($args['editver'] == -1)
    {
      echo TMPL_NoEditDocument;
    }
    else
    {
      echo '<a href="' . editUrl($args['edit'], $args['editver']) . '">'.
           TMPL_EditArchiveVersion . '</a>';
    }

    if($args['history'])
      { print ' | '; }
  }
  if($args['history'])
  {
    echo '<a href="'. historyURL($args['history']). '">'.
         TMPL_ViewDocHistory . '</a><br />';
  }
  if($args['timestamp'])
  {
    echo "\n</div>\n". TMPL_DocLastModified . ' '. 
         html_time($args['timestamp']) . '<br />';
  }
  if($args['twin'] != '')
  {
    if(count($twin = $pagestore->twinpages($args['twin'])))
    {
      echo TMPL_TwinPages . ' ';
      for($i = 0; $i < count($twin); $i++)
        { print html_twin($twin[$i][0], $twin[$i][1]) . ' <br />'; } 
    }
  }
  if(!$args['nosearch'])
  {
?>
<form method="get" action="<?php print $FindScript; ?>">
<div class="form">
  <input type="hidden" name="action" value="find" />
  <?php print TMPL_Search; ?><input type="text" name="find" size="20" />
</div>
</form>
<?php
  }
?>
<div class=disclaimer>



<!-- Creative Commons License -->
<a rel="license" href="http://creativecommons.org/licenses/by-nc-sa/2.0/"><img alt="Creative Commons License" border="0" src="http://creativecommons.org/images/public/somerights20.gif" /></a>
<!-- This work is licensed under a <a rel="license" href="http://creativecommons.org/licenses/by-nc-sa/2.0/">Creative Commons License</a>.-->
<!-- /Creative Commons License -->

<!-- firefox -->
<a href="http://www.spreadfirefox.com/?q=affiliates&amp;id=0&amp;t=68"><img border="0" alt="Get Firefox!" title="Get Firefox!" src="http://sfx-images.mozilla.org/affiliates/Buttons/88x31/take.gif"/></a>
<!-- /firefox -->

<!--

<rdf:RDF xmlns="http://web.resource.org/cc/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#">
<Work rdf:about="">
   <dc:type rdf:resource="http://purl.org/dc/dcmitype/Text" />
   <license rdf:resource="http://creativecommons.org/licenses/by-nc-sa/2.0/" />
</Work>

<License rdf:about="http://creativecommons.org/licenses/by-nc-sa/2.0/">
   <permits rdf:resource="http://web.resource.org/cc/Reproduction" />
   <permits rdf:resource="http://web.resource.org/cc/Distribution" />
   <requires rdf:resource="http://web.resource.org/cc/Notice" />
   <requires rdf:resource="http://web.resource.org/cc/Attribution" />
   <prohibits rdf:resource="http://web.resource.org/cc/CommercialUse" />
   <permits rdf:resource="http://web.resource.org/cc/DerivativeWorks" />
   <requires rdf:resource="http://web.resource.org/cc/ShareAlike" />
</License>

</rdf:RDF>

-->

</div>

</div>
</body>
</html>
<?php
  $size = ob_get_length();
  header("Content-Length: $size");
  ob_end_flush();
}
?>
