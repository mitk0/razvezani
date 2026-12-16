<?php
// $Id: edit.php,v 1.11 2003/12/16 20:29:27 holroy Exp $

require_once(TemplateDir . '/common.php');

// The edit template is passed an associative array with the following
// elements:
//
//   page      => A string containing the name of the wiki page being edited.
//   text      => A string containing the wiki markup of the wiki page.
//   timestamp => Timestamp of last edit to page.
//   nextver   => An integer; the expected version of this document when saved.
//   archive   => An integer.  Will be nonzero if this is not the most recent
//                version of the page.

function template_edit($args)
{
  global $EditRows, $EditCols, $UserName, $PrefsScript;

  template_common_prologue(array('norobots' => 1,
                                 'title'    => TMPL_Editing .' '. $args['page'],
                                 'heading'  => TMPL_Editing .' ',
                                 'headlink' => $args['page'],
                                 'headsufx' => '',
                                 'edit'      => '',
                                 'history'   => $args['page'],
                                 'menu'	=> $args['menu'],
                                 'toolbar'  => 1));


?>

<form method="post" action="<?php print saveURL($args['page']); ?>">
<div class="form">
<input type="submit" name="Save" value="<?php echo TMPL_ButtonSave; ?>" />
<input type="submit" name="Preview" value="<?php echo TMPL_ButtonPreview; ?>" />
<?php
  if($UserName != '')
    { print TMPL_YourUsername .' '. $UserName.' (<a href="logout.php">odjavi</a>)'; }
  else
  { echo TMPL_VisitPrefs . "\n"; }
 ?><br />
  <input type="hidden" name="nextver" value="<?php print $args['nextver']; ?>" />
<?php  if($args['archive'])
    {?>
  <input type="hidden" name="archive" value="1" />
<?php  }?>
  <textarea name="document" rows="<?php
    print $EditRows; ?>" cols="<?php
    print $EditCols; ?>" wrap="virtual"><?php
  print str_replace('<', '&lt;', str_replace('&', '&amp;', $args['text']));
?></textarea><br />
<!--  <?php echo TMPL_SummaryOfChange; ?>
  <input type="text" name="comment" size="40" value="" /><br />
  <?php echo TMPL_AddToCategory; ?>

-->
<table id="tabelca3"><tr><td>
**<b>krepko</b>**  //<i>ležeče</i>//  ((<a href="http://razvezanijezik.org/?page=Kako+naj+se+lotim%3F">notranji link</a>))<br />
[http://domena.com/povezava <a href="http://razvezanijezik.org/?page=Kako+naj+se+lotim%3F">zunanji link</a>]
</tr></td></table>
Ključne besede:  <input type="text" name="keywords" size="40" value="<?php
if (preg_match("#/pripomni$#", $args['page'])) {
	print "PosebnaStran";
} else {
	print $args['keywords'];
}
?>"" />
<br />
<div class="g-recaptcha" data-sitekey="6LfgrgsUAAAAAIcbsy-GA-eALUjzEHJCLej_99w2"></div>
<script src='https://www.google.com/recaptcha/api.js?hl=sl'></script>
<?php if (empty($UserName)) { ?><br />
Ne želim, da se prikazuje moj ip naslov: <input type="checkbox" name="noip"><?php } ?>
</div>
</form>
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
