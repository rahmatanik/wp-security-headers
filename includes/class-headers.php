<?php
namespace WPSH;

/** Pure header-building logic (no WordPress calls) so it can be unit tested. */
final class Headers {
    public const DEFAULT_PERMISSIONS = 'camera=(), microphone=(), geolocation=()';

    /**
     * @param array<string,mixed> $in
     * @param bool $from_form true when $in comes from the settings form (unchecked boxes are absent = off)
     * @return array{nosniff:bool,referrer:bool,frame:bool,hsts:bool,permissions:string}
     */
    public static function sanitize(array $in, bool $from_form = false): array {
        $flag = static fn(string $k, bool $default) => $from_form ? !empty($in[$k]) : (array_key_exists($k, $in) ? !empty($in[$k]) : $default);
        $perm = array_key_exists('permissions', $in) ? (string) $in['permissions'] : self::DEFAULT_PERMISSIONS;
        // Header values must never contain control characters (header injection).
        $perm = trim((string) preg_replace('/[\x00-\x1F\x7F]+/', '', $perm));
        return [
            'nosniff'     => $flag('nosniff', true),
            'referrer'    => $flag('referrer', true),
            'frame'       => $flag('frame', true),
            'hsts'        => $flag('hsts', false),
            'permissions' => $perm,
        ];
    }

    /** @return array<string,string> header name => value */
    public static function build(array $s, bool $is_https): array {
        $h = [];
        if (!empty($s['nosniff']))  { $h['X-Content-Type-Options'] = 'nosniff'; }
        if (!empty($s['referrer'])) { $h['Referrer-Policy'] = 'strict-origin-when-cross-origin'; }
        if (!empty($s['frame']))    { $h['X-Frame-Options'] = 'SAMEORIGIN'; }
        if (($s['permissions'] ?? '') !== '') { $h['Permissions-Policy'] = $s['permissions']; }
        // HSTS must only ever be sent over HTTPS, and without includeSubDomains/preload so it cannot lock out subdomains.
        if (!empty($s['hsts']) && $is_https) { $h['Strict-Transport-Security'] = 'max-age=31536000'; }
        return $h;
    }
}
