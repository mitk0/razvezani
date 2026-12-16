<?php
// $Id: preview.php,v 1.7 2002/01/07 16:28:32 smoonen Exp $

require(TemplateDir . '/preview.php');


// Preview what a page will look like when it is saved.
function action_preview()
{
  global $ParseEngine, $archive;
  global $page, $document, $nextver, $pagestore;
  global $SideMenu, $keywords;
  $menu = $pagestore->page($SideMenu);
  $menu->read();

  $document = str_replace("\r", "", $document);
  $pg = $pagestore->page($page);
  $pg->read();

  template_preview(array('page'      => $page,
  								 'menu' => parseText($menu->text, $ParseEngine, $SideMenu),
                         'text'      => $document,
                         'html'      => parseText($document,
                                                  $ParseEngine, $page),
                         'timestamp' => $pg->time,
                         'nextver'   => $nextver,
                         'archive'   => $archive));
}
?>
