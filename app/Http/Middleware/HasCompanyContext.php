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
        $user = $request->user();

        // Validate existing session company context
        if ($user && Session::has('company_id')) {
            $companyId = Session::get('company_id');
            
            // If not Super Admin, ensure user belongs to the company in session
            if (method_exists($user, 'isSuperAdmin') && !$user->isSuperAdmin()) {
                if (!$user->companies()->where('companies.id', $companyId)->exists()) {
                    Session::forget('company_id');
                }
            }
        }

        if (Session::has('company_id')) {
            return $next($request);
        }

        // Try user companies first, otherwise any company in the system
        $firstCompany = $request->user()?->companies()->first();
        
        // If user has no companies but is Super Admin, maybe fallback to any company?
        // But for now, let's stick to user's companies or first system company if user is null (rare)
        if (!$firstCompany) {
             $firstCompany = \App\Models\Company::first();
        }

        if ($firstCompany) {
            Session::put('company_id', $firstCompany->id);
            return $next($request);
        }

        // No companies exist at all
        Session::flash('error', 'Please add a company to access this section.');
        return redirect()->route('companies.index');
    }
}
