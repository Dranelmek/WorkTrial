<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Search;

class HandleSearch
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->input('search')) {
            return $next($request);
        }

        // add or increment search in db then pass request on
        $search = Search::firstOrCreate([
            'query' => $request->input('search')
        ]);
        $search->update([
            'count' => ($search['count'] + 1)
        ]);

        return $next($request);
    }
}
