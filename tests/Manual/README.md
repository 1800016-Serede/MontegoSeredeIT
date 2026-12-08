# Manual verification scripts

These are plain PHP scripts, not PHPUnit tests, because `composer install`
(with dev dependencies) does not resolve on every host this project is built
on. They boot the real application, fake the gateways with `Http::fake()`, and
assert on the result, so they can be run anywhere `vendor/` exists:

```bash
php tests/Manual/verify-payment-callbacks.php    # 27 assertions, service level
php tests/Manual/verify-callback-endpoints.php   # 19 assertions, real routes
```

Both exit non-zero on failure, so they can gate a deploy step.

`verify-payment-callbacks.php` covers `PaymentCallbackVerifier`: forged
successes, checkout/reference mismatches, amount and currency mismatches,
gateway outages (must stay pending), and unconfigured gateways (must refuse).

`verify-callback-endpoints.php` posts forged and genuine bodies at the real
callback routes against a throwaway SQLite database, and asserts that a forged
POST neither credits votes nor confirms a booking, that a replay does not
double-credit, and that a genuine payment does both.
