<?php
// $Id: find.php,v 1.12 2003/12/16 20:29:27 holroy Exp $

require_once(TemplateDir . '/common.php');

// The find template is passed an associative array with the following
// elements:
//
//   find      => A string containing the text that was searched for.
//   pages     => A string containing the XHTML markup for the list of pages
//                found containing the given text.

function template_find($args)
{
  template_common_prologue(array('norobots' => 1,
                                 'title'    => TMPL_Find .' '. $args['find'],
                                 'heading'  => TMPL_Find .' '. $args['find'],
                                 'headlink' => '',
                                 'headsufx' => '',
                                 'menu'	=> $args['menu'],
                                 'toolbar'  => 1));
?>

<?php print $args['pages']; ?>
</div>
<?php
  template_common_epilogue(array('twin'      => '',
                                 'edit'      => '',
                                 'editver'   => 0,
                                 'history'   => '',
                                 'timestamp' => '',
                                 'nosearch'  => 1));
}
?>
