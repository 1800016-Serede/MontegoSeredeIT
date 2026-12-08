<?php

namespace App\Http\Middleware;

use App\Models\GateLink;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GateLinkNotRevoked
{
    /**
     * Reject requests whose gate token has been revoked by an admin.
     *
     * Laravel's built-in 'signed' middleware already verifies the HMAC
     * signature and expiry baked into the URL. This middleware adds the
     * extra check that the token hasn't been manually revoked since the
     * link was generated.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->query('token');

        if (!$token) {
            abort(403, 'Invalid gate link — missing token.');
        }

        $link = GateLink::where('token', $token)->first();

        if (!$link) {
            abort(403, 'Invalid gate link.');
        }

        if ($link->is_revoked) {
            abort(403, 'This gate link has been revoked by an administrator.');
        }

        // Attach the link to the request so the controller can use it
        $request->attributes->set('gate_link', $link);

        return $next($request);
    }
}
