--TEST--
Collection sums promote overflowing integers to float and continue adding
--FILE--
<?php
foreach ([[PHP_INT_MAX, 1, 4096], [PHP_INT_MIN, -1, -4096]] as $values) {
    $expected = $values[0] + $values[1] + $values[2];
    foreach ([new Ds\Seq($values), new Ds\Map($values), new Ds\Set($values)] as $collection) {
        var_dump($collection->sum() === $expected);
    }
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
