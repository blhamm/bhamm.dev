<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetHomeCachePolicy
{
    /**
     * Drop no-store on the public home page so the back-forward cache can
     * restore it. A signed-in guestbook visit stays no-store: that HTML
     * includes the visitor's name and a logout form, and Livewire keeps its
     * own no-store header for that case.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->routeIs('home') || ! $response->isSuccessful()) {
            return $response;
        }

        if (Auth::guard('signee')->check() || $request->has('guestbook')) {
            return $response;
        }

        $response->headers->set('Cache-Control', 'private, no-cache');
        $response->headers->remove('Pragma');
        $response->headers->remove('Expires');

        return $response;
    }
}
