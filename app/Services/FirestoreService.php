<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Minimal Firestore writer using service account JWT exchange and REST API.
 *
 * Requires a Google service account JSON placed at the path configured by
 * FIREBASE_SERVICE_ACCOUNT environment variable or storage/firebase-service-account.json
 */
class FirestoreService
{
    protected static function serviceAccountPath(): ?string
    {
        return env('FIREBASE_SERVICE_ACCOUNT') ?: storage_path('firebase-service-account.json');
    }

    protected static function getServiceAccount(): ?array
    {
        $path = self::serviceAccountPath();
        if (!file_exists($path)) {
            Log::warning('Firestore service account file not found: ' . $path);
            return null;
        }

        $json = json_decode(file_get_contents($path), true);
        return is_array($json) ? $json : null;
    }

    protected static function base64UrlEncode(string $input): string
    {
        return rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
    }

    protected static function getAccessToken(): ?string
    {
        $sa = self::getServiceAccount();
        if (!$sa) return null;

        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $aud = 'https://oauth2.googleapis.com/token';

        $claims = [
            'iss' => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/datastore https://www.googleapis.com/auth/cloud-platform',
            'aud' => $aud,
            'exp' => $now + 3600,
            'iat' => $now,
        ];

        $jwt = self::base64UrlEncode(json_encode($header)) . '.' . self::base64UrlEncode(json_encode($claims));

        $privateKey = $sa['private_key'] ?? null;
        if (!$privateKey) {
            Log::error('Firestore service account missing private_key');
            return null;
        }

        $signature = '';
        $ok = openssl_sign($jwt, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        if (!$ok) {
            Log::error('Failed to sign JWT for Firestore access token');
            return null;
        }

        $assertion = $jwt . '.' . self::base64UrlEncode($signature);

        $resp = @file_get_contents('https://oauth2.googleapis.com/token', false, stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ], '', '&'),
                'timeout' => 10,
            ],
        ]));

        if (!$resp) {
            Log::error('Empty response requesting Firestore access token');
            return null;
        }

        $data = json_decode($resp, true);
        return $data['access_token'] ?? null;
    }

    /**
     * Write order document to Firestore 'montego_orders' collection.
     * Uses order id as document name if no firebase_id present.
     */
    public static function writeOrder(array $orderData, ?string $docId = null): bool
    {
        $sa = self::getServiceAccount();
        if (!$sa) return false;

        $projectId = $sa['project_id'] ?? env('FIREBASE_PROJECT_ID');
        if (!$projectId) {
            Log::error('Firestore project id not found in service account or FIREBASE_PROJECT_ID');
            return false;
        }

        $token = self::getAccessToken();
        if (!$token) return false;

        $docId = $docId ?: ('order-' . ($orderData['id'] ?? Str::random(8)));

        // Write to two collections to support admin UI and mobile app listeners.
        $collections = ['orders', 'montego_orders'];

        // Convert simple PHP array to Firestore document fields (string/number/bool)
        $fields = [];
        foreach ($orderData as $k => $v) {
            if (is_null($v)) continue;
            if (is_bool($v)) {
                $fields[$k] = ['booleanValue' => $v];
            } elseif (is_int($v)) {
                $fields[$k] = ['integerValue' => (string) $v];
            } elseif (is_numeric($v)) {
                $fields[$k] = ['doubleValue' => (float) $v];
            } elseif (is_array($v)) {
                // store arrays as mapValue with fields by index
                $fields[$k] = ['arrayValue' => ['values' => array_map(function ($item) {
                    return ['stringValue' => json_encode($item)];
                }, $v)]];
            } else {
                $fields[$k] = ['stringValue' => (string) $v];
            }
        }

        $body = json_encode(['fields' => $fields]);

        $opts = [
            'http' => [
                'method' => 'PATCH',
                'header' => "Content-Type: application/json\r\nAuthorization: Bearer {$token}\r\n",
                'content' => $body,
                'timeout' => 10,
            ],
        ];

        $allOk = true;
        foreach ($collections as $collection) {
            $url = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/{$collection}/" . urlencode($docId);
            $result = @file_get_contents($url, false, stream_context_create($opts));
            if (!$result) {
                Log::error('Failed to write order to Firestore', ['collection' => $collection, 'url' => $url, 'body' => $body]);
                $allOk = false;
            } else {
                Log::info('Wrote order to Firestore', ['collection' => $collection, 'docId' => $docId]);
            }
        }

        return $allOk;
    }

    /**
     * Recursively convert a PHP value into a Firestore REST API "value" object.
     * Handles nested arrays (as Firestore arrayValue) and associative arrays (as mapValue),
     * unlike the flat encoder used in writeOrder().
     */
    protected static function encodeValue($v): array
    {
        if (is_null($v)) {
            return ['nullValue' => null];
        }
        if (is_bool($v)) {
            return ['booleanValue' => $v];
        }
        if (is_int($v)) {
            return ['integerValue' => (string) $v];
        }
        if (is_float($v)) {
            return ['doubleValue' => $v];
        }
        if (is_array($v)) {
            $isAssoc = count($v) > 0 && array_keys($v) !== range(0, count($v) - 1);
            if ($isAssoc) {
                $fields = [];
                foreach ($v as $k => $val) {
                    $fields[$k] = self::encodeValue($val);
                }
                return ['mapValue' => ['fields' => $fields]];
            }
            return ['arrayValue' => ['values' => array_map(
                fn($item) => self::encodeValue($item),
                $v
            )]];
        }
        return ['stringValue' => (string) $v];
    }

    protected static function encodeFields(array $data): array
    {
        $fields = [];
        foreach ($data as $k => $v) {
            if (is_null($v)) continue;
            $fields[$k] = self::encodeValue($v);
        }
        return $fields;
    }

    /**
     * Write (create or update) a meal document in Firestore's 'montego_meals' collection.
     */
    public static function writeMeal(array $mealData, ?string $docId = null): ?string
    {
        $sa = self::getServiceAccount();
        if (!$sa) return null;

        $projectId = $sa['project_id'] ?? env('FIREBASE_PROJECT_ID');
        if (!$projectId) {
            Log::error('Firestore project id not found in service account or FIREBASE_PROJECT_ID');
            return null;
        }

        $token = self::getAccessToken();
        if (!$token) return null;

        $isNew = empty($docId);
        $docId = $docId ?: ('meal-' . Str::random(16));

        $fields = self::encodeFields($mealData);

        // customizationGroups/toppingOptions are always maps in the schema, even when empty.
        // encodeValue() cannot tell an empty "map" from an empty "list", so force it here.
        foreach (['customizationGroups', 'toppingOptions'] as $mapField) {
            if (array_key_exists($mapField, $mealData) && empty($mealData[$mapField])) {
                $fields[$mapField] = ['mapValue' => ['fields' => new \stdClass()]];
            }
        }
        $body = json_encode(['fields' => $fields]);

        $url = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/montego_meals/" . urlencode($docId);

        $opts = [
            'http' => [
                'method' => 'PATCH',
                'header' => "Content-Type: application/json\r\nAuthorization: Bearer {$token}\r\n",
                'content' => $body,
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ];

        $result = @file_get_contents($url, false, stream_context_create($opts));
        $status = self::lastHttpStatus($http_response_header ?? []);

        if ($result === false || $status >= 300) {
            Log::error('Failed to write meal to Firestore', [
                'docId' => $docId,
                'status' => $status,
                'response' => $result,
                'body' => $body,
            ]);
            return null;
        }

        Log::info('Wrote meal to Firestore', ['docId' => $docId, 'isNew' => $isNew]);
        return $docId;
    }

    /**
     * Delete a meal document from Firestore's 'montego_meals' collection.
     */
    public static function deleteMeal(string $docId): bool
    {
        $sa = self::getServiceAccount();
        if (!$sa) return false;

        $projectId = $sa['project_id'] ?? env('FIREBASE_PROJECT_ID');
        if (!$projectId) return false;

        $token = self::getAccessToken();
        if (!$token) return false;

        $url = "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents/montego_meals/" . urlencode($docId);

        $opts = [
            'http' => [
                'method' => 'DELETE',
                'header' => "Authorization: Bearer {$token}\r\n",
                'timeout' => 10,
                'ignore_errors' => true,
            ],
        ];

        $result = @file_get_contents($url, false, stream_context_create($opts));
        $status = self::lastHttpStatus($http_response_header ?? []);

        if ($result === false || $status >= 300) {
            Log::error('Failed to delete meal from Firestore', ['docId' => $docId, 'status' => $status]);
            return false;
        }

        Log::info('Deleted meal from Firestore', ['docId' => $docId]);
        return true;
    }

    protected static function lastHttpStatus(array $headers): int
    {
        if (empty($headers)) return 0;
        if (preg_match('#HTTP/\S+\s+(\d+)#', $headers[0], $m)) {
            return (int) $m[1];
        }
        return 0;
    }
}
