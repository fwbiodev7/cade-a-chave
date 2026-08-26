<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Acesso não autorizado. Apenas a administração pode realizar esta ação.'], 403);
            }
            return redirect()->route('key-tracker.index')->with('error', 'Acesso restrito à Vice-Diretoria e Administração.');
        }

        return $next($request);
    }
}
