--TEST--
Seq array construction preserves values and append position at capacity boundaries
--FILE--
<?php
foreach ([7, 8, 9, 16, 17] as $count) {
    $values = range(0, $count);
    unset($values[2]);
    $seq = new Ds\Seq($values);
    $seq->shift();
    $seq->push($count + 1);
    array_shift($values);
    $values[] = $count + 1;
    var_dump($seq->toArray() === $values);
}

$rows = ['first' => (object) ['id' => 1], 'second' => ['id' => 2]];
$seq = new Ds\Seq($rows);
unset($rows);
$seq->push('end');
echo json_encode($seq), PHP_EOL;
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
[{"id":1},{"id":2},"end"]
