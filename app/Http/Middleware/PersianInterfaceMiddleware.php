<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

final class PersianInterfaceMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        App::setLocale('fa');
        date_default_timezone_set('Asia/Tehran');

        return $next($request);
    }
}
