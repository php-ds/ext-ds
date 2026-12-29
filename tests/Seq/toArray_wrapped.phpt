--TEST--
Seq::toArray preserves order and ownership across the ring buffer boundary
--FILE--
<?php
$seq = new Ds\Seq(range(1, 8));
$seq->shift();
$seq->shift();
$seq->push((object) ['id' => 9], [10]);
$values = $seq->toArray();
$seq->clear();
$values[] = 11;
var_dump(array_is_list($values)); echo json_encode($values), PHP_EOL;
?>
--EXPECT--
bool(true)
[3,4,5,6,7,8,{"id":9},[10],11]
