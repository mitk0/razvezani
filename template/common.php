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
<!-- <link rel="STYLESHEET" href="<?php print $StyleScript; ?>" type="text/css" /> -->
<link rel="STYLESHEET" href="/?action=style" type="text/css" />
<title><?php print $args['title'] . ' - ' . $WikiName; ?></title>

<!-- google analytics -->

<script type="text/javascript">
var gaJsHost = (("https:" == document.location.protocol) ? "https://ssl." : "http://www.");
document.write(unescape("%3Cscript src='" + gaJsHost + "google-analytics.com/ga.js' type='text/javascript'%3E%3C/script%3E"));
</script>
<script type="text/javascript">
var pageTracker = _gat._getTracker("UA-3904520-1");
pageTracker._initData();
pageTracker._trackPageview();
</script>

<!-- google analytics end -->
<style>.archive-info {width:100%;font-size:16px;line-height:32px;background:yellow;color:black;text-align:center;}</style>
</head>
<body>

<div class="archive-info">Ta stran je arhivske narave</div>
  
<div id="logobabe">
<table border="0" cellpadding="0" cellspacing="0">
<tr>
<td height="100"><a href="?"><img src="/images/1-1.gif" width="290" height="100" border="0" /></a></td>
<td height="100"><a href="?"><img src="/images/1-2.gif" width="174" height="100" border="0" /></a></td>
<td height="100"><a href="?"><img src="/images/1-3.gif" width="159" height="100" border="0" /></a></td>
</tr>
<tr>
<td height="26"><img src="/images/t.gif" width="290" height="26" border="0" /></td>
<td height="26"><a href="?"><img src="/images/2-2.gif" width="174" height="26" border="0" /></a></td>
<td height="26"><a href="?"><img src="/images/2-3.gif" width="159" height="26" border="0" /></a></td>
</tr>
<tr>
<td height="115"><img src="/images/t.gif" width="290" height="115" border="0" /></td>
<td height="115"><img src="/images/t.gif" width="174" height="115" border="0" /></td>
<td height="115"><a href="?"><img src="/images/3-3.gif" width="160" height="115" border="0" alt="" /></a></td>
</tr>
</table>
</div>
<div id="toolbar-top">
<?php

if(array_key_exists("edit", $args)) // changed from $args['edit'] by fry
{
	if (array_key_exists('editver', $args)) {$editver = $args['editver'];}else{$editver = null;} // added by fry
	if($editver == 0) // changed to use $editver by fry
    	{
      	echo '<span class=uredi><a href="'. editUrl($args['edit']) . '">'.TMPL_EditDocument.'</a></span>'; 
    	}
   else if($editver == -1) // changed to use $editver by fry
    {
      echo '<span class=uredi>'.TMPL_NoEditDocument.'</span>';
    }
   else
    {
      echo '<span class=uredi><a href="' . editUrl($args['edit'], $args['editver']) . '">'.
           TMPL_EditArchiveVersion . '</a></span>';
    }
}

if (count($path) >= 2) { // added by fry
print html_toolbar_top2($path[1]);
} // added by fry

if(array_key_exists('podlipo', $args)) // changed from $args['podlipo'] by fry
	{ 
	if (preg_match("/pripomni$/", $args['podlipo'])) {
		echo '';
	} else {
	echo '<span class=uredi><a href="' .viewUrl($args['podlipo']) . '/pripomni">pripomni</a></span>';
	}

	}
	
if(array_key_exists('history', $args)) // changed from $args['history'] by fry
  {
    echo '<span class=uredi><a href="'. historyURL($args['history']). '">'.
         TMPL_ViewDocHistory . '</a></span>';
  }
  
 
 ?>

</div>
<?php
  global $ParseEngine;
  $side = $pagestore->page('DesniMenu');
  $side->read();
  echo '<div class="desni">'.parseText($side->text, $ParseEngine, 'DesniMenu').'</div>';
?>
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




<!-- tavi logo -->
&nbsp;
<a href="http://tavi.sf.net/"><img alt"created with wikitikitavi" src="/images/tavilogo.gif" border="0" /></a>
&nbsp;
<!-- /tavi logo -->

<!-- skylined logo -->
&nbsp;
<a href="http://ljudmila.org"><img src="images/ljudmila.png" border="0"></a>
&nbsp;&nbsp;

<!-- firefox -->
<a href="http://www.spreadfirefox.com/?q=affiliates&amp;id=0&amp;t=209"><img border="0" alt="Firefox 2" title="Firefox 2" src="http://sfx-images.mozilla.org/affiliates/Buttons/firefox2/firefox-spread-btn-1.png"/></a>
<!-- /firefox -->
&nbsp;&nbsp;

<!-- Creative Commons License -->
<a rel="license" href="http://creativecommons.org/licenses/by-sa/3.0/"><img alt="Creative Commons License" style="border-width:0" src="http://creativecommons.org/images/public/somerights20.png"/></a>
<!-- <br/>To delo je licencirano z <a rel="license" href="http://creativecommons.org/licenses/by-sa/3.0/">Creative Commons Priznanje avtorstva-Deljenje pod enakimi pogoji 3.0 Unported licenco</a> -->

<!-- /Creative Commons License -->

<!--

<rdf:RDF xmlns="http://web.resource.org/cc/"
    xmlns:dc="http://purl.org/dc/elements/1.1/"
    xmlns:rdf="http://www.w3.org/1999/02/22-rdf-syntax-ns#">
<Work rdf:about="">
   <dc:type rdf:resource="http://purl.org/dc/dcmitype/Text" />
   <license rdf:resource="http://creativecommons.org/licenses/by-sa/3.0/" />
</Work>

<License rdf:about="http://creativecommons.org/licenses/by-sa/3.0/">
   <permits rdf:resource="http://web.resource.org/cc/Reproduction" />
   <permits rdf:resource="http://web.resource.org/cc/Distribution" />
   <requires rdf:resource="http://web.resource.org/cc/Notice" />
   <requires rdf:resource="http://web.resource.org/cc/Attribution" />
   <permits rdf:resource="http://web.resource.org/cc/DerivativeWorks" />
   <requires rdf:resource="http://web.resource.org/cc/ShareAlike" />
</License>

</rdf:RDF>

-->

</div>
</div>
</div>

<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-51134603-1', 'razvezanijezik.org');
  ga('send', 'pageview');

</script>

<script async src="https://novice.kulturnik.si/static/widget.js"></script>


</body>
</html>
<?php
  $size = ob_get_length();
  header("Content-Length: $size");
  ob_end_flush();
}
?>
