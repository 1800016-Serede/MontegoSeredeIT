# TLS verification for outbound HTTP

## What changed

Every outbound Guzzle call in the application now verifies the TLS certificate.
Previously 25 calls passed `'verify' => false`, which disables certificate
validation entirely: any network between the server and the supplier could read
or alter the API keys and customer data in those requests.

| File | Before | Now |
|---|---|---|
| `app/Services/AmadeusHotelService.php` | 15 bypasses, plus a hardcoded `CURLOPT_RESOLVE` pin to `test.api.amadeus.com` (18.192.38.254) and `goto`-based DNS fallbacks | Verified, fallbacks removed |
| `app/Http/Controllers/HotelBookingController.php` | 5 bypasses | Verified |
| `app/Services/GooglePlacesService.php` | 3 bypasses | Verified |
| `app/Http/Controllers/HomeController.php` | 2 bypasses | Verified |

All of them now use `App\Support\HttpClientOptions`:

```php
Http::withOptions(HttpClientOptions::secure([
    'timeout' => 30,
]))->get($url);
```

`HttpClientOptions::verify()` returns `true` (system CA store) unless
`CURL_CA_BUNDLE` points at a readable bundle.

## Why the hacks were there

The old code fell back to a hardcoded IP because DNS resolution was failing on
the host, and then disabled TLS because the resolved host name did not match the
certificate. Both symptoms point at the server, not at Amadeus. Pinning an IP is
not a fix: Amadeus can change it at any time, and the fallback only ever worked
for the test host, so production keys could never have used it.

## If outbound HTTPS fails after deploying

Check these in order, on the server:

1. **DNS** — `getent hosts api.amadeus.com` (or `nslookup`). No answer means the
   resolver is broken, which is a hosting issue, not application code.
2. **CA store** — `curl -I https://api.amadeus.com`. A certificate error means
   the system bundle is stale. Download a current bundle and point at it:

   ```env
   CURL_CA_BUNDLE=/home/<user>/cacert.pem
   ```

3. **IPv6** — some cPanel hosts advertise IPv6 without routing it. If IPv4 works and IPv6 does not, force IPv4 without touching certificate
   validation:

   ```env
   HTTP_FORCE_IPV4=true
   ```

Never re-enable `'verify' => false` to get past a certificate error. It hides the
problem and exposes the credentials in every request.

## Note on the Amadeus test endpoint

`AmadeusHotelService` used to fall back to the test host implicitly. It no longer
does: the endpoint comes from the `providers` table (`endpoint` column), exactly
as configured in Admin → Providers. Test keys only work against
`https://test.api.amadeus.com`, live keys only against `https://api.amadeus.com`.
