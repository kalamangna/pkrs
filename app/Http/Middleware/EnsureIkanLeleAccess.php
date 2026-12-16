<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIkanLeleAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->canManageIkanLele(), 403, 'Akun ini tidak memiliki akses ke modul IKAN LELE.');

        return $next($request);
    }
}
