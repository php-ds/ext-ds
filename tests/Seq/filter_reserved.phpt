--TEST--
Seq::filter does not duplicate unused reserved storage
--SKIPIF--
<?php
if (!memory_get_usage()) die('skip requires Zend memory manager');
?>
--FILE--
<?php
$seq = new Ds\Seq(range(1, 10));
$seq->allocate(1 << 18);
$before = memory_get_usage();
$all = $seq->filter();
$even = $seq->filter(fn($v) => $v % 2 === 0);
var_dump(memory_get_usage() - $before < 1024 * 1024);
var_dump($all->toArray() === range(1, 10));
var_dump($even->toArray() === [2, 4, 6, 8, 10]);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
