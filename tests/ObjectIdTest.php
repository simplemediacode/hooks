<?php
// Run: php -d error_reporting=-1 -d display_errors=1 tests/ObjectIdTest.php
require __DIR__ . '/../vendor/autoload.php';

use Simplemediacode\Hooks\HooksManager;

class Cb { public function m($v) { return $v . 'm'; } public function __invoke($v) { return $v . 'i'; } public static function s($v) { return $v . 's'; } }

$fail = 0;
$check = function (string $name, bool $ok) use (&$fail) { echo ($ok ? 'ok   ' : 'FAIL ') . $name . "\n"; $fail += $ok ? 0 : 1; };

$h = new HooksManager();
$o = new Cb();
$c = fn($v) => $v . 'c';

$h->add('t', $c);
$h->add('t', [$o, 'm']);
$h->add('t', $o);
$h->add('t', ['Cb', 's']);
$check('has closure', $h->has('t', $c) === 10);
$check('has method', $h->has('t', [$o, 'm']) === 10);
$check('has invokable', $h->has('t', $o) === 10);
$check('filter runs all', $h->filter('t', 'x') === 'xcmis');

$check('remove closure', $h->remove('t', $c));
$check('remove method', $h->remove('t', [$o, 'm']));
$check('remove invokable', $h->remove('t', $o));
$check('remove static', $h->remove('t', ['Cb', 's']));
$check('empty after remove', $h->filter('t', 'x') === 'x');

$o2 = new Cb();
$h->add('t', [$o2, 'm']);
$check('distinct objects differ', $h->has('t', [$o, 'm']) === false);

exit($fail ? 1 : 0);
