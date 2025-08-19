<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockIp
{
    private $allowIPs = ['109.69.0.95', '127.0.0.1'];
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(in_array($request->ip(), $this->allowIPs)){
            return $next($request);
        }
        
        return redirect()->back()->with('error', 'You are restricted to access the site with this IP. Try to login from the office.');
    }
}
