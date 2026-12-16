<?php
// $Id: save.php,v 1.10 2003/12/16 20:23:08 holroy Exp $

require(TemplateDir . '/save.php');
require('lib/category.php');
require('parse/save.php');

// Commit an edit to the database.
function action_save()
{
  global $pagestore, $comment, $categories, $archive;
  global $Save, $page, $document, $nextver, $REMOTE_ADDR;
  global $MaxPostLen, $UserName, $SaveMacroEngine, $keywords;
  

  // Now scripts will function as though register globals is on
  if (isset($_POST)) { extract($_POST); }

  //mi.tko - google re-captcha
  $url = 'https://www.google.com/recaptcha/api/siteverify';
  $data = array(
    'secret' => '6LfgrgsUAAAAADeMPLy3uKjMBUqFgFn8QhIdG4w4',
    'response' => $_POST['g-recaptcha-response'],
    'remoteip' => $_SERVER['REMOTE_ADDR']
  );
  // use key 'http' even if you send the request to https://...
  $options = array(
      'http' => array(
          'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
          'method'  => 'POST',
          'content' => http_build_query($data)
      )
  );
  $context  = stream_context_create($options);
  $result = file_get_contents($url, false, $context);
  $result = json_decode($result,true);

  if ($result['success']!=true) {
     echo "prosimo, odkljukajte 'potrjujem, da nisem spam robot' na dnu strani";
     die;
  }    




  if(empty($Save))                      // Didn't click the save button.
  {
    include('action/preview.php');
    action_preview();
    return;
  }

  $pagestore->lock();                   // Ensure atomicity.

  $pg = $pagestore->page($page);
  $pg->read();

  if(!$pg->mutable)                     // Edit disallowed.
    { die(ACTION_ErrorPageLocked); }

  if($pg->exists()                      // Page already exists.
     && $pg->version >= $nextver        // Someone has changed it.
     && $pg->hostname != gethostbyaddr($REMOTE_ADDR)  // Wasn't us.
     && !$archive)                      // Not editing an archive version.
  {
    $pagestore->unlock();
    include('action/conflict.php');
    action_conflict();
    return;
  }

  // Silently trim string to $MaxPostLen chars.

  $document = substr($document, 0, $MaxPostLen);
  $document = str_replace("\r", "", $document);

  $esc_doc = str_replace("\\", "\\\\", $document);
  $esc_doc = str_replace("'", "\\'", $esc_doc);

  $comment = str_replace("\\", "\\\\", $comment);
  $comment = str_replace("'", "\\'", $comment);

  $pg->text = $esc_doc;
  $pg->hostname = gethostbyaddr($REMOTE_ADDR);
  $pg->username = $UserName;
  if (empty($UserName) && !empty($noip)) {
    $pg->username = "ip-not-displayed";
  }
  $pg->comment  = $comment;
  $pg->keywords = $keywords;

  if($pg->exists)
    { $pg->version++; }
  else
    { $pg->version = 1; }
  $pg->write();

  if(!empty($categories))               // Editor asked page to be added to
  {                                     //   a category or categories.
    add_to_category($page, $categories);
  }

  template_save(array('page' => $page,
                      'text' => $document));

  // Process save macros (e.g., to define interwiki entries).
  parseText($document, $SaveMacroEngine, $page);

  $pagestore->unlock();                 // End "transaction".

}
?>
