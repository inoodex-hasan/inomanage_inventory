<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\TenantRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TenantRoleController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        $team = $user->currentTeam ?? Team::firstOrFail();

        if (!$user->isSuperAdmin() && !$user->ownsTeam($team)) {
            abort(403, 'Only the organization owner or super admin can create roles.');
        }

        $allKeys = TenantRole::allPermissionKeys();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tenant_roles', 'name')->where('team_id', $team->id),
            ],
            'description' => 'nullable|string|max:255',
            'permissions' => 'required|array|min:1',
            'permissions.*' => ['string', Rule::in($allKeys)],
        ]);

        TenantRole::create([
            'team_id' => $team->id,
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'permissions' => array_values(array_unique($validated['permissions'])),
            'is_default' => false,
        ]);

        return back()->with('success', "Role \"{$validated['name']}\" created.");
    }

    public function update(Request $request, TenantRole $role)
    {
        $user = $request->user();
        $team = $user->currentTeam ?? Team::firstOrFail();

        if ($role->team_id !== $team->id) {
            abort(403, 'Unauthorized.');
        }

        if (!$user->isSuperAdmin() && !$user->ownsTeam($team)) {
            abort(403, 'Only the organization owner or super admin can update roles.');
        }

        if ($role->is_default && strtolower($role->name) === 'administrator') {
            return back()->with('error', 'The Administrator role is read-only and cannot be modified.');
        }

        $allKeys = TenantRole::allPermissionKeys();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tenant_roles', 'name')
                    ->where('team_id', $team->id)
                    ->ignore($role->id),
            ],
            'description' => 'nullable|string|max:255',
            'permissions' => 'required|array|min:1',
            'permissions.*' => ['string', Rule::in($allKeys)],
        ]);

        $role->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'permissions' => array_values(array_unique($validated['permissions'])),
        ]);

        // Clear cached permissions for all users assigned to this role
        $userIds = DB::table('team_user')
            ->where('team_id', $team->id)
            ->where('tenant_role_id', $role->id)
            ->pluck('user_id');

        foreach ($userIds as $uid) {
            Cache::forget("user_auth_rp_{$uid}_{$team->id}");
        }

        return back()->with('success', "Role \"{$role->name}\" updated.");
    }

    public function destroy(Request $request, TenantRole $role)
    {
        $user = $request->user();
        $team = $user->currentTeam ?? Team::firstOrFail();

        if ($role->team_id !== $team->id) {
            abort(403, 'Unauthorized.');
        }

        if (!$user->isSuperAdmin() && !$user->ownsTeam($team)) {
            abort(403, 'Only the organization owner or super admin can delete roles.');
        }

        $inUse = DB::table('team_user')
            ->where('team_id', $team->id)
            ->where('tenant_role_id', $role->id)
            ->exists();

        if ($inUse) {
            return back()->with('error', "Cannot delete \"{$role->name}\" because it is assigned to one or more team members.");
        }

        $role->delete();

        return back()->with('success', "Role \"{$role->name}\" deleted.");
    }
}
