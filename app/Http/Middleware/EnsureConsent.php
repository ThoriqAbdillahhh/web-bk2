<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureConsent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->hasRole('siswa') && ! $user->consent_at) {
            return redirect()->route('siswa.consent.show');
        }

        return $next($request);
    }
}