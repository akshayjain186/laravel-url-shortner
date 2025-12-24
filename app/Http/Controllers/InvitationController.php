<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvitationRequest;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function createAdminInNewCompany(): View
    {
        abort_unless(Gate::allows('invite-admin-new-company'), 403);

        return view('invitations.create_admin_new_company');
    }

    public function storeAdminInNewCompany(StoreInvitationRequest $request): RedirectResponse
    {
        abort_unless(Gate::allows('invite-admin-new-company'), 403);

        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
        ]);

        $company = Company::create([
            'name' => $data['company_name'],
        ]);

        $adminRoleId = Role::query()->where('name', Role::ADMIN)->value('id');

        Invitation::create([
            'company_id' => $company->id,
            'email' => $data['email'],
            'role_id' => $adminRoleId,
            'token' => Str::random(48),
            'invited_by_user_id' => $request->user()->id,
        ]);

        return redirect()->route('dashboard')->with('status', 'Invitation created.');
    }

    public function createMember(): View
    {
        abort_unless(Gate::allows('invite-user-own-company', Role::MEMBER), 403);

        return view('invitations.create_member');
    }

    public function storeMember(StoreInvitationRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:'.Role::ADMIN.','.Role::MEMBER],
        ]);

        abort_unless(Gate::allows('invite-user-own-company', $data['role']), 403);

        $roleId = Role::query()->where('name', $data['role'])->value('id');

        Invitation::create([
            'company_id' => $request->user()->company_id,
            'email' => $data['email'],
            'role_id' => $roleId,
            'token' => Str::random(48),
            'invited_by_user_id' => $request->user()->id,
        ]);

        return redirect()->route('dashboard')->with('status', 'Invitation created.');
    }

    public function acceptForm(string $token): View
    {
        $invitation = Invitation::query()->where('token', $token)->firstOrFail();

        abort_if($invitation->accepted_at !== null, 410);

        return view('invitations.accept', [
            'invitation' => $invitation,
        ]);
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::query()->where('token', $token)->firstOrFail();

        abort_if($invitation->accepted_at !== null, 410);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($invitation, $data): void {
            $user = User::create([
                'name' => $data['name'],
                'email' => $invitation->email,
                'password' => Hash::make($data['password']),
                'company_id' => $invitation->company_id,
            ]);

            $user->roles()->attach($invitation->role_id);

            $invitation->forceFill([
                'accepted_at' => now(),
            ])->save();
        });

        return redirect()->route('login')->with('status', 'Account created. Please login.');
    }
}
