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

// PHP 7.2 introduced parameter type widening.
if (PHP_VERSION_ID >= 70200) {
	class UntypedWrapper extends Memcached
	{
		public function addServers($servers): bool
		{
			return true;
		}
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
	$type = $param->getType();
	// ReflectionType::__toString() is deprecated on PHP 7.4; getName() needs PHP 7.1.
	$type = method_exists($type, 'getName') ? $type->getName() : (string) $type;
	echo $method, '($', $param->getName(), '): ', $type, "\n";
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
