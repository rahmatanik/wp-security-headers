=== Security Headers Lite ===
Contributors: rahmatanik
Tags: security, headers, hsts, hardening
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later

Add safe HTTP security headers with conservative defaults and one settings page.

== Description ==

* X-Content-Type-Options: nosniff
* Referrer-Policy: strict-origin-when-cross-origin
* X-Frame-Options: SAMEORIGIN
* Permissions-Policy (editable; default disables camera, microphone, geolocation)
* Strict-Transport-Security - opt-in, HTTPS only, no includeSubDomains/preload

No Content-Security-Policy is added on purpose: a wrong CSP breaks sites, so write that one deliberately.
