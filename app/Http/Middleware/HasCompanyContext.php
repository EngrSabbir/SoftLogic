<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class HasCompanyContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::has('company_id')) {
            return $next($request);
        }

        // Try user companies first, otherwise any company in the system
        $firstCompany = $request->user()?->companies()->first()
            ?? \App\Models\Company::first();

        if ($firstCompany) {
            Session::put('company_id', $firstCompany->id);
            return $next($request);
        }

        // No companies exist at all
        Session::flash('error', 'Please add a company to access this section.');
        return redirect()->route('companies.index');
    }
}
