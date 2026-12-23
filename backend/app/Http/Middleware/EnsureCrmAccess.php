<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCrmAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user->canAccessCrm() || ! $user->tokenCan('company:'.$user->company_id)) {
            $user->currentAccessToken()->delete();
            abort(403, 'Acesso indisponível para esta conta ou empresa.');
        }

        $request->validate(['company_id' => ['missing']]);

        return $next($request);
    }
}
