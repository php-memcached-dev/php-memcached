--TEST--
Memcached::GET_PRESERVE_ORDER handles numeric, duplicate and missing keys
--SKIPIF--
<?php include "skipif.inc"; ?>
--FILE--
<?php
include __DIR__ . '/config.inc';
$m = memc_get_instance();
$m->setMulti(['alpha' => 'A', '007' => 'B', 7 => 'C']);
$keys = ['missing', '007', 'alpha', 7, 'alpha', '7'];
$expected = ['missing' => null, '007' => 'B', 'alpha' => 'A', 7 => 'C'];
$first = $m->getMulti($keys, Memcached::GET_PRESERVE_ORDER);
$second = $m->getMultiByKey('group', $keys, Memcached::GET_PRESERVE_ORDER);
unset($keys);
var_dump($first === $expected, $second === $expected);
?>
--EXPECT--
bool(true)
bool(true)
