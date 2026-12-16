<?php
// $Id: prefs.php,v 1.7 2003/12/16 20:23:08 holroy Exp $

require(TemplateDir . '/prefs.php');
require('parse/macros.php');

// View or set a user's preferences.
function action_prefs()
{
  global $Save, $referrer, $user, $rows, $cols, $days, $min, $auth, $hist, $pagestore, $ParseEngine;
  global $CookieName, $tzoff;
  global $SideMenu;
  $menu = $pagestore->page($SideMenu);
  $menu->read();
  $Save = $_REQUEST['Save'];
  $referrer = $_REQUEST['referrer'];
  $user = $_REQUEST['user'];

  if(!empty($Save))
  {



    if(!empty($user))
    {
      if(!validate_page($user))
        { die(ACTION_ErrorNameMatch); }
    }



    preg_match("/([[:digit:]]*)/", $rows, $result);
    if(($rows = $result[1]) <= 0)
      { $rows = 20; }
    preg_match("/([[:digit:]]*)/", $cols, $result);
    if(($cols = $result[1]) <= 0)
      { $cols = 65; }
    if(strcmp($auth, "") != 0)
      { $auth = 1; }
    else
      { $auth = 0; }
    $value = "rows=$rows&amp;cols=$cols&amp;auth=$auth";
    if(strcmp($user, "") != 0)
      { $value = $value . "&amp;user=" . urlencode($user); }
    if(strcmp($days, "") != 0)
      { $value = $value . "&amp;days=$days"; }
    if(strcmp($min, "") != 0)
      { $value = $value . "&amp;min=$min"; }
    if(strcmp($hist, "") != 0)
      { $value = $value . "&amp;hist=$hist"; }
    if(strcmp($tzoff, "") != 0)
      { $value = $value . "&amp;tzoff=$tzoff"; }
    setcookie($CookieName, $value, time() + 157680000, "/", "");
    header("Location: $referrer");
  }
  else
    { template_prefs(array('menu' => parseText($menu->text, $ParseEngine, $SideMenu))); }
}

?>
