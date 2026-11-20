<?php

namespace App\Http\Middleware;

use App\Services\InternCleanupService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class CleanupExpiredInterns
{
    public function __construct(private InternCleanupService $cleanupService)
    {
    }

    /**
     * Handle an incoming request.
     * Cleanup hanya dijalankan maksimal sekali per jam (throttled via cache).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cacheKey = 'intern_cleanup_last_run';

        if (!Cache::has($cacheKey)) {
            // Jalankan cleanup dan tandai di cache selama 1 jam
            $this->cleanupService->cleanup();
            Cache::put($cacheKey, now()->toDateTimeString(), now()->addHour());
        }

        return $next($request);
    }
}
