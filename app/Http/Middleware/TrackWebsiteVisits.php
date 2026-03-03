<?php

namespace App\Http\Middleware;

use App\Models\WebsiteVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrackWebsiteVisits
{
    public function handle(Request $request, Closure $next)
    {
        if (
            $request->is('admin', 'admin/*') ||
            $request->is('livewire/*') ||
            $request->is('storage/*') ||
            $request->is('vendor/*')
        ) {
            return $next($request);
        }

        if (! $request->isMethod('get')) {
            return $next($request);
        }

        $today = now()->toDateString();

        DB::table('website_visits')->upsert(
            [['date' => $today, 'count' => 1]],
            ['date'],
            ['count' => DB::raw('count + 1')]
        );

        return $next($request);
    }
}
