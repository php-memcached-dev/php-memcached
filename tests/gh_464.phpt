--TEST--
Issue #464: array parameters keep their type in PHP 7 arginfo
--SKIPIF--
<?php
if (!extension_loaded("memcached")) {
	die("skip memcached is not loaded\n");
}
?>
--FILE--
<?php
class MemcachedWrapper extends Memcached
{
	public function addServers(array $a_servers): bool
	{
		return true;
	}
}

class UntypedWrapper extends Memcached
{
	public function addServers($servers): bool
	{
		return true;
	}
}

$params = array(
	'addServers' => 0,
	'getMulti' => 0,
	'getMultiByKey' => 1,
	'getDelayed' => 0,
	'getDelayedByKey' => 1,
	'setMulti' => 0,
	'setMultiByKey' => 1,
);
foreach ($params as $method => $position) {
	$param = (new ReflectionMethod('Memcached', $method))->getParameters()[$position];
	echo $method, '($', $param->getName(), '): ', $param->getType()->getName(), "\n";
}
?>
--EXPECT--
addServers($servers): array
getMulti($keys): array
getMultiByKey($keys): array
getDelayed($keys): array
getDelayedByKey($keys): array
setMulti($items): array
setMultiByKey($items): array
