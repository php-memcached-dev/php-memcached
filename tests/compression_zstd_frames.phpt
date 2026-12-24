--TEST--
Compressed item with several zstd frames
--SKIPIF--
<?php
include "skipif.inc";
if (!Memcached::HAVE_ZSTD) die("skip zstd support not enabled\n");
?>
--FILE--
<?php
include dirname(__FILE__) . '/config.inc';
include dirname(__FILE__) . '/compression_length.inc';

$m = memc_get_instance(array(Memcached::OPT_SERIALIZER => Memcached::SERIALIZER_PHP));
$m->setOption(Memcached::OPT_COMPRESSION, true);
$m->setOption(Memcached::OPT_COMPRESSION_TYPE, Memcached::COMPRESSION_ZSTD);
$m->set('frames_test', str_repeat('abcdefgh', 500));
list($flags) = memc_raw_get('frames_test');

/* Frames that hold "abc", with and without a content size in the frame header. */
$sized = "\x28\xb5\x2f\xfd\x20\x03\x19\x00\x00abc";
$unsized = "\x28\xb5\x2f\xfd\x00\x00\x19\x00\x00abc";

$cases = array(
	'one frame' => array(3, $sized),
	'two frames' => array(6, $sized . $sized),
	'two frames, length of the first' => array(3, $sized . $sized),
	'two frames, length too large' => array(7, $sized . $sized),
	'second frame without size' => array(6, $sized . $unsized),
	'only frame without size' => array(3, $unsized),
	'second frame truncated' => array(6, $sized . substr($sized, 0, -1)),
);
foreach ($cases as $label => $case) {
	memc_raw_set('frames_test', $flags, pack('L', $case[0]) . $case[1]);
	error_clear_last();
	$result = @$m->get('frames_test');
	$error = error_get_last();
	printf("%s: %s%s\n", $label, var_export($result, true),
		$error ? ' (' . preg_replace('/^Memcached::get\(\): /', '', $error['message']) . ')' : '');
}
?>
--EXPECT--
one frame: 'abc'
two frames: 'abcabc'
two frames, length of the first: false (could not decompress value: stored length does not match the compressed data)
two frames, length too large: false (could not decompress value: stored length does not match the compressed data)
second frame without size: 'abcabc'
only frame without size: false (zstd streaming decompression not supported)
second frame truncated: false (could not decompress value)
