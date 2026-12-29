--TEST--
Delayed reads and multi-delete leave shared, non-sequential key arrays unchanged
--SKIPIF--
<?php include "skipif.inc"; ?>
--FILE--
<?php
include __DIR__ . '/config.inc';
$m = memc_get_instance();
$keys = [101 => 'one', 205 => 2];
$copy = $keys;
foreach ([false, true] as $byKey) {
    $m->setMulti(['one' => 1, 2 => 2]);
    $rows = [];
    $callback = function ($client, $item) use (&$rows) {
        $rows[$item['key']] = $item['value'];
    };
    if ($byKey) {
        $m->getDelayedByKey('group', $keys, false, $callback);
        $deleted = $m->deleteMultiByKey('group', $keys);
    } else {
        $m->getDelayed($keys, false, $callback);
        $deleted = $m->deleteMulti($keys);
    }
    var_dump($rows === ['one' => 1, 2 => 2]);
    var_dump($deleted === ['one' => true, 2 => true]);
    var_dump($keys === $copy && $keys === [101 => 'one', 205 => 2]);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
