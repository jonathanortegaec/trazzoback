<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpFoundation\Response;
use Closure;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }
    protected function unauthenticated($request, array $guards)
    {
        abort(response()->json(['message' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED));
    }
    public function handle($request, Closure $next, ...$guards)
    {
        $this->authenticate($request, $guards);

        if (auth()->check()) {
            $user = auth()->user();

            //aumentamos el empresaid en para usarlo en todos lados
            session()->put('empresaId', $request->header('idempresa'));
            \Log::info($request->header('idempresa'));

            /*if (!$user->activo) {
                abort(403, 'Tu cuenta está inactiva.');
            }*/
        }

        return $next($request);
    }
}
