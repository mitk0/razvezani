<?php
// $Id: view.php,v 1.7 2002/01/07 16:28:32 smoonen Exp $

require('parse/main.php');
require('parse/macros.php');
require('parse/html.php');
require(TemplateDir . '/view.php');
require('lib/headers.php');

// Parse and display a page.
function action_view()
{
  global $page, $pagestore, $ParseEngine, $version, $SkrbinaLen;
  
  global $SideMenu;
  $menu = $pagestore->page($SideMenu);
  $menu->read();
  
  $pg = $pagestore->page($page);
  if($version != '')
    { $pg->version = $version; }
  $pg->read();

  gen_headers($pg->time);

  if (array_key_exists("keywords", $pg)) {
    $keywords = $pg->keywords;
  } else {
    $keywords = null;
    $pg->keywords = null;
  }
  if ($keywords) {	
      unset($pages);
  		$keywordsarr = explode(",", $keywords);
  		// if (!preg_match("/^(\s)*$/", $pagers[1])) {
  			foreach ($keywordsarr as $key => $keyword) {
  				$keyword = preg_replace("/^\s|\s$/","",$keyword);
  				if ($keyword == "") {
  				} else {
  				//echo " .<span style='background-color:yellow;'>$keyword</span>. ";
  				$netpage = $pagestore->keywords($keyword,"-1");
  				foreach ($netpage as $pagers) {
  					if ($pagers[1] != $page) {
						// print_r($pagers);  					
  						$pages[] = $pagers[1];
  					}
  				}
  				unset($pagers);
  				unset($netpage);
  			}
  			if (defined("pages")) {
                                $pages = array_unique($pages);
  			}
  		}
  	}

//$pages =$pagestore->keywords("arhitektura","-1");
if (!isset($pages)) {$pages = null;} // added by fry

  template_view(array('page'      => $page,
                      'menu'      => parseText($menu->text, $ParseEngine, $SideMenu),
                      'html'      => parseText($pg->text, $ParseEngine, $page),
                      'editable'  => $pg->mutable,
                      'timestamp' => $pg->time,
                      'archive'   => $version != '',
                      'version'   => $pg->version,
                      'keywords'  => $pg->keywords,
                      'skrbina' => $pg->length<$SkrbinaLen,
                      'network' => $pages));
}
?>
