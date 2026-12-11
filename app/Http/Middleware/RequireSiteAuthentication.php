<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSiteAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $username = config('site.access.username');
        $password = config('site.access.password');

        if (! app()->isProduction() && blank($username) && blank($password)) {
            return $next($request);
        }

        if (blank($username) || blank($password)) {
            return response('Site access is not configured.', 503);
        }

        if (! hash_equals($username, (string) $request->getUser()) || ! hash_equals($password, (string) $request->getPassword())) {
            return response('Unauthorized.', 401, [
                'WWW-Authenticate' => 'Basic realm="Bubble Chart"',
            ]);
        }

        return $next($request);
    }
}
