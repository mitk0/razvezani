<?php
// $Id: admin.php,v 1.12 2003/12/16 20:29:27 holroy Exp $

require_once(TemplateDir . '/common.php');

// The admin template is passed an associative array with the following
// elements:
//
//   html      => A string containing the XHTML markup of the form to be
//                displayed.

function template_admin($args)
{
  template_common_prologue(array('norobots' => 1,
                                 'title'    => TMPL_Administration,
                                 'heading'  => TMPL_Administration,
                                 'headlink' => '',
                                 'headsufx' => '',
                                 'toolbar'  => 0));
?>
<div id="inner-body">
<?php print $args['html']; ?>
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
