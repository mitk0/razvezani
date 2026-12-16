<?php
// $Id: index.php,v 1.11 2002/01/07 18:13:58 smoonen Exp $
require('lib/main.php');

function time_sort($a,$b) {
  return $a['time']<$b['time'] ? 1 : ($a['time']>$b['time'] ? -1 : 0);
}

if (($_GET['mitko'] ?? '') === 'db') {
  $qrys = $pagestore->dbh->qrys;
  uasort($qrys,time_sort);
	echo "<pre>".print_r($qrys,1)."</pre>";
}
?>
