<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminCompanyRestriction
{
    /**
     * Handle an incoming request.
     * Ensures Admin users can only access their own company's data
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        // Super admin has no restrictions
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Admin and HR Admin should only have access to their assigned companies
        if ($user->isAdmin() || $user->isHrAdmin()) {
            $companyId = session('company_id');
            $userCompanies = $user->companies()->pluck('companies.id')->toArray();

            if (!$companyId || !in_array($companyId, $userCompanies)) {
                // Reset to user's first company or redirect
                $firstCompany = $user->companies()->first();
                if ($firstCompany) {
                    session(['company_id' => $firstCompany->id]);
                    return $next($request);
                }

                session()->flash('error', 'You do not have access to this company.');
                return redirect('/dashboard');
            }
        }

        return $next($request);
    }
}
