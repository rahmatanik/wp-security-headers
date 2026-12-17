# wp-security-headers

[![CI](https://github.com/rahmatanik/wp-security-headers/actions/workflows/ci.yml/badge.svg)](https://github.com/rahmatanik/wp-security-headers/actions/workflows/ci.yml) ![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white) ![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-21759B?logo=wordpress&logoColor=white) 

A tiny WordPress plugin that sends the security headers every site should have — and nothing that
can quietly break it. Install, activate, done. Settings live under **Settings → Security Headers**.

| Header | Default |
|---|---|
| `X-Content-Type-Options: nosniff` | on |
| `Referrer-Policy: strict-origin-when-cross-origin` | on |
| `X-Frame-Options: SAMEORIGIN` | on |
| `Permissions-Policy` | on (camera, microphone, geolocation off; editable) |
| `Strict-Transport-Security: max-age=31536000` | **off** — opt-in, sent over HTTPS only |

**Deliberately not included:** `Content-Security-Policy`. A generic CSP breaks page builders, analytics
and payment widgets; write yours deliberately and test it. HSTS never uses `includeSubDomains` or
`preload`, so you cannot lock out a subdomain by accident.

Verify with `curl -I https://your-site.com`.

## Development

```bash
php tests/run.php     # pure-PHP tests, no WordPress or PHPUnit needed
```

## License

GPL-2.0-or-later © Rahmat Ullah
