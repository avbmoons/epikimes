<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CountSiteVisits
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Log::info('CountSiteVisits hit', [
        //     'url' => $request->fullUrl(),
        //     'method' => $request->method(),
        //     'us' => $request->userAgent(),
        //     'is_admin' => $request->is('admin'),
        //     'is_ajax' => $request->ajax(),
        // ]);
        // Count only general GET-requests on public part
        if ($request->isMethod('GET') && !$request->is('admin*') && !$request->ajax()) {
            $userAgent = strtolower((string) $request->userAgent());
            $isBot = preg_match('/bot|crawl|slurp|mediapartners|yandex|google/i', $userAgent);
            $today = now()->toDateString();
            $sessionKey = 'site_visited_' . $today;

            if (!$isBot && !$request->session()->has($sessionKey)) {
                $request->session()->put($sessionKey, true);

                DB::table('site_visits')->upsert(
                    [['visit_date' => $today, 'visit_count' => 1]],
                    ['visit_date'],
                    ['visit_count' => DB::raw('visit_count + 1')]
                );
            }
        }
        return $next($request);
    }
}
