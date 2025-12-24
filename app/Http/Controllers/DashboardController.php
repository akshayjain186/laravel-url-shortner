<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $companies = collect();
        $teamMembers = collect();
        $shortUrls = collect();

        if ($user->isSuperAdmin()) {
            $companies = Company::query()->withCount('users')->orderBy('name')->get();
        } else {
            if ($user->company) {
                $teamMembers = $user->company->users()->with('roles')->orderBy('name')->get();
            }

            if (Gate::forUser($user)->allows('short-urls.viewAny')) {
                $query = ShortUrl::query()
                    ->with(['createdBy', 'company'])
                    ->latest();

                if ($user->isAdmin()) {
                    $query->where('company_id', '!=', $user->company_id);
                }

                if ($user->isMember()) {
                    $query->where('created_by_user_id', '!=', $user->id);
                }

                $shortUrls = $query->limit(10)->get();
            }
        }

        return view('dashboard', [
            'companies' => $companies,
            'teamMembers' => $teamMembers,
            'shortUrls' => $shortUrls,
        ]);
    }
}
