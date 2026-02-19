<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIkmiEmailDomain
{
    /**
     * Allow only the specified email to delete mahasiswa data.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $allowedEmail = 'sultanprayoga2023@gmail.com';

        if (! $user || strtolower($user->email) !== strtolower($allowedEmail)) {
            return redirect()
                ->route('mahasiswa.index')
                ->with('error', 'Akses ditolak. Hanya email '.$allowedEmail.' yang boleh menghapus data mahasiswa.');
        }

        return $next($request);
    }
}
