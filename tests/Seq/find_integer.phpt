--TEST--
Seq integer searches use strict comparison and logical positions after wraparound
--FILE--
<?php
$seq = new Ds\Seq([9, 8, '1', 1.0, true, '0', false, null]);
$seq->shift();
$seq->shift();
var_dump($seq->contains(1), $seq->find(0));
$seq->push(1, 0);
var_dump($seq->find(1), $seq->find(0), $seq->contains(0, 1));
var_dump($seq->find('1'), $seq->contains(1, 2));

$seq = new Ds\Seq([PHP_INT_MIN, PHP_INT_MAX, PHP_INT_MIN]);
var_dump($seq->find(PHP_INT_MIN), $seq->find(PHP_INT_MAX));
?>
--EXPECT--
bool(false)
bool(false)
int(6)
int(7)
bool(true)
int(0)
bool(false)
int(0)
int(1)
