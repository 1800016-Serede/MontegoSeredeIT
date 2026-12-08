<?php

namespace App\Support;

/**
 * Centralised options for outbound HTTP calls.
 *
 * These requests carry supplier and payment credentials (Amadeus, Stripe,
 * M-Pesa, Google) across the public internet, so TLS verification is always
 * on. If a host has a stale CA store, point CURL_CA_BUNDLE at a current
 * cacert.pem instead of disabling verification.
 */
final class HttpClientOptions
{
    /**
     * Options for a verified request.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    public static function secure(array $overrides = []): array
    {
        $options = [
            'verify'          => self::verify(),
            'timeout'         => 30,
            'connect_timeout' => 15,
        ];

        // Some shared hosts advertise IPv6 but cannot route it; allow forcing
        // IPv4 without touching certificate validation.
        if (self::forceIpv4()) {
            $options['curl'] = [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4];
        }

        return array_replace($options, $overrides);
    }

    /**
     * The value Guzzle should use for the "verify" option.
     *
     * @return bool|string true uses the system CA store, a string is a bundle path.
     */
    public static function verify(): bool|string
    {
        $bundle = env('CURL_CA_BUNDLE');

        if (is_string($bundle) && $bundle !== '' && is_file($bundle)) {
            return $bundle;
        }

        return true;
    }

    public static function forceIpv4(): bool
    {
        return filter_var(env('HTTP_FORCE_IPV4', false), FILTER_VALIDATE_BOOLEAN) === true;
    }
}
