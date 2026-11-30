<?php

namespace App\Http\Middleware;

use App\Models\Pengunjung;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPengunjung
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('pakta')) {
            Pengunjung::create([
                'ip_address' => $request->ip(),
            ]);
        }

        return $next($request);
    }
}
