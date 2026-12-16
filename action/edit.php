<?php
// $Id: edit.php,v 1.7 2003/12/16 20:23:08 holroy Exp $

require('parse/main.php');
require('parse/macros.php');
require('parse/html.php');
require(TemplateDir . '/edit.php');

// Edit a page (possibly an archive version).
function action_edit()
{
  global $page, $pagestore, $ParseEngine, $version;
  global $SideMenu;
  $menu = $pagestore->page($SideMenu);
  $menu->read();
  $pg = $pagestore->page($page);
  $pg->read();
  
  //editing is DISABLED!
  die(ACTION_ErrorPageLocked);

  if(!$pg->mutable)
    { die(ACTION_ErrorPageLocked); }

  $archive = 0;
  if($version != '')
  {
    $pg->version = $version;
    $pg->read();
    $archive = 1;
  }

  template_edit(array('page'      => $page,
  							 'menu' => parseText($menu->text, $ParseEngine, $SideMenu),
                      'text'      => $pg->text,
                      'timestamp' => $pg->time,
                      'nextver'   => $pg->version + 1,
                      'archive'   => $archive,
                      'keywords'  => $pg->keywords));
}
?>
