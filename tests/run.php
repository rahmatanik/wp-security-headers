<?php
require __DIR__ . '/bootstrap.php';
require __DIR__ . '/../includes/class-headers.php';

use WPSH\Headers as H;

test('defaults are conservative: HSTS is off', function () {
    $s = H::sanitize([]);
    eq(true, $s['nosniff']);
    eq(false, $s['hsts']);
    $h = H::build($s, true);
    eq('nosniff', $h['X-Content-Type-Options']);
    eq('SAMEORIGIN', $h['X-Frame-Options']);
    eq(false, isset($h['Strict-Transport-Security']));
    eq('camera=(), microphone=(), geolocation=()', $h['Permissions-Policy']);
});

test('HSTS is only sent over HTTPS, without includeSubDomains', function () {
    $s = H::sanitize(['hsts' => 1]);
    eq(false, isset(H::build($s, false)['Strict-Transport-Security']));
    eq('max-age=31536000', H::build($s, true)['Strict-Transport-Security']);
});

test('form submissions treat missing checkboxes as off', function () {
    $s = H::sanitize(['nosniff' => '1', 'permissions' => ''], true);
    eq(true, $s['nosniff']);
    eq(false, $s['frame']);
    eq(false, isset(H::build($s, true)['Permissions-Policy']));
});

test('strips control characters from the permissions policy (header injection)', function () {
    $s = H::sanitize(['permissions' => "camera=()\r\nSet-Cookie: x=1"]);
    eq('camera=()Set-Cookie: x=1', $s['permissions']);
    eq(false, str_contains($s['permissions'], "\n"));
});

done();
