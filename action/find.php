<?php
// $Id: find.php,v 1.7 2003/06/26 21:15:52 kimmo Exp $

require('parse/main.php');
require('parse/macros.php');
require('parse/html.php');
require(TemplateDir . '/find.php');

// Find a string in the database.
function action_find()
{
  global $pagestore, $find, $ParseEngine, $style, $SeparateLinkWords;
  global $SideMenu;
  
  $menu = $pagestore->page($SideMenu);
  $menu->read();
  $list = $pagestore->find($find);
  $find = htmlspecialchars($find);

  switch ($style) {
    case 'meta':
      $SeparateLinkWords = 0;
      break;
  }

  $text = '';
  foreach($list as $page)
    { $text = $text . html_ref($page, $page) . html_newline(); }

  template_find(array('find'  => $find,
  'menu' => parseText($menu->text, $ParseEngine, $SideMenu),
                      'pages' => $text));
}
?>
