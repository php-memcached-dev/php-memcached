--TEST--
Delayed result fields remain independent with and without CAS
--SKIPIF--
<?php include "skipif.inc"; ?>
--FILE--
<?php
include __DIR__ . '/config.inc';
$m = memc_get_instance();
$m->setMulti(['first' => [1], 'second' => [2]]);
foreach ([false, true] as $cas) {
    $m->getDelayed(['first', 'second'], $cas);
    $rows = $m->fetchAll();
    $fields = $cas ? ['key', 'value', 'cas', 'flags'] : ['key', 'value'];
    var_dump(array_keys($rows[0]) === $fields);
    unset($rows[0]['key'], $rows[0]['value']);
    var_dump(array_keys($rows[1]) === $fields);
    var_dump($rows[1]['key'] === 'second' && $rows[1]['value'] === [2]);
}
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
