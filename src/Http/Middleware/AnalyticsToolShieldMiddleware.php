<?php

namespace AnalyticsTool\Http\Middleware;

use AnalyticsTool\AnalyticsTool;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnalyticsToolShieldMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!AnalyticsTool::check($request)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
