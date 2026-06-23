<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestDuration
{
    /**
     * After middleware — логує час виконання запиту після отримання відповіді.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $start = microtime(true);

        $response = $next($request); // <- після цього рядка: after-логіка

        $duration = round((microtime(true) - $start) * 1000, 2);

        Log::channel('single')->info('Request duration', [
            'method'   => $request->method(),
            'url'      => $request->url(),
            'status'   => $response->getStatusCode(),
            'duration' => $duration . ' ms',
            'user_id'  => $request->user()?->id,
        ]);

        return $response;
    }
}
