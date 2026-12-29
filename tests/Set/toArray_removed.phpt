--TEST--
Set::toArray skips removed entries and preserves the next free index
--FILE--
<?php
$set = new Ds\Set(['a', 'b', 'c', (object) ['id' => 4]]);
$set->remove('b');
$values = $set->toArray();
$set->clear();
$values[] = 'e';
var_dump(array_is_list($values));
echo json_encode($values), "\n";
var_dump($set->toArray());
?>
--EXPECT--
bool(true)
["a","c",{"id":4},"e"]
array(0) {
}
