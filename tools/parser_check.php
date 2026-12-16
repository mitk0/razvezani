<?php
// Fails if a markup callback drops a capture or strips quotes the way /e did.
$FlgChr = chr(255);
$Entity = array();
require __DIR__ . '/../parse/transforms.php';
require __DIR__ . '/../parse/html.php';

function fail($msg)
{
  fwrite(STDERR, $msg . "\n");
  exit(1);
}

$Entity = array();
$bold = parse_bold("'''hello\"world'''");
if (strpos($bold, 'hello"world') === false)
  fail('bold dropped the captured text');

$Entity = array();
$italic = parse_italic("''lean''");
if (strpos($italic, 'lean') === false)
  fail('italic dropped the captured text');

$Entity = array();
$tt = parse_teletype('{{code}}');
if (strpos($tt, 'code') === false)
  fail('teletype dropped the captured text');

$Entity = array();
parse_horiz('----');
if (!isset($Entity[0][0]) || $Entity[0][0] !== 'hr')
  fail('horizontal rule was not recognized');

$Entity = array();
$row = parse_table("|| cell ||\n");
if (strpos($row, 'cell') === false)
  fail('table row dropped the cell text');
$raw = '';
foreach ($Entity as $ent)
{
  if ($ent[0] === 'raw' && isset($ent[1]))
    $raw .= $ent[1];
}
if (strpos($raw, '<td') === false)
  fail('table row did not open a cell');

echo "ok\n";
