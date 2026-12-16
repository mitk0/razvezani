<?php
// $Id: view.php,v 1.10 2002/02/22 14:46:09 smoonen Exp $

require_once(TemplateDir . '/common.php');

// The view template is passed an associative array with the following
// elements:
//
//   page      => A string containing the name of the wiki page being viewed.
//   html      => A string containing the XHTML rendering of the wiki page.
//   editable  => An integer.  Will be nonzero if user is allowed to edit page.
//   timestamp => Timestamp of last edit to page.
//   archive   => An integer.  Will be nonzero if this is not the most recent
//                version of the page.
//   version   => Version number of page version being viewed.

function template_view($args)
{
  template_common_prologue(array('norobots' => $args['archive'],
                                 'title'    => $args['page'],
                                 'heading'  => '',
                                 'headlink' => $args['page'],
                                 'headsufx' => $args['archive'] ?
                                                 ' (' . html_timestamp($args['timestamp']) . ')'
                                                 : '',
                                 'toolbar'  => 0,
                                 'podlipo'		=> $args['page'],
                                 'twin'      => $args['page'],
                                 'edit'      => $args['page'],
                                 'editver'   => !$args['editable'] ? -1
                                                : ($args['archive']
                                                   ? $args['version'] : 0),
                                 'history'   => $args['page'],
                                 'timestamp' => $args['timestamp'],
                                 'nosearch'  => 1,
                                 'menu'	=> $args['menu']));

?>

<?php print $args['html']; ?>

<div align="right" style="color:#ddd"><br /><br /><!-- -- <? echo strlen(strip_tags($args['html'])); ?> -- -->
</div>
<?php
if ($args['skrbina'] AND !preg_match("/(.*)(PosebnaStran)(.*)/",$args['keywords']) AND !preg_match("#(.*)/pripomni$#", $args['page'])) {
	
	$html = <<<EOH
<table id="tabelca4"><tr><td>
Ta naslov je škrbina. Lahko prispevate k odprtemu slovarju žive slovenščine in jo uredite in dopolnite, da postane pravi članek.
</td></tr></table>
EOH;
	print $html;
}


// keywords ////////////////////////////////
if (preg_match("/(.*)(PosebnaStran)(.*)/",$args['keywords'])) {
	/* Posebna Stran, don't display anything */
} elseif ($args['keywords']) {
  $kwda = explode(',',str_replace(', ',',',$args['keywords']));
 	$out = array();
 	foreach($kwda as $kwd) {
 		$out[] = '<a href="/?page=KljučneBesede&tag='.urlencode($kwd).'">'."$kwd</a>";
 	}
  $args['keywords'] = implode(', ',$out);

	echo "<div id=\"keywords\">\n";
	if (array_key_exists('network', $args) && $args['network']) { // added by fry
          foreach ($args['network'] as $pagez) {
            echo " > <a href=\"".viewUrl($pagez)."\">$pagez</a>";
	  }
	} // added by fry
	echo "<div align=\"right\" style=\"margin-top:6px;\">";
	echo "ključne besede: ". $args['keywords'];
	echo " [<a href=\"".viewUrl("Ključne besede")."\">?</a>]</div></div>";
}

?>

</div>

<?php
  template_common_epilogue(array('twin'      => '',
                                 'edit'      => '',
                                 'editver'   => '',
                                 'history'   => '',
                                 'timestamp' => '',
                                 'nosearch'  => 1));
}
?>
