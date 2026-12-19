<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBankManager
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canManageBankSampah()) {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Akses ditolak. Hanya Administrator atau Petugas Bank Sampah.'], 403);
            }

            return redirect()->route('bank-sampah')->with('error', 'Aksi ini hanya dapat dilakukan oleh Administrator atau Petugas Bank Sampah.');
        }

        return $next($request);
    }
}
