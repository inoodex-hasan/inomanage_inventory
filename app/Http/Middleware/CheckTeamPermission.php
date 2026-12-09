<?php

namespace App\Http\Middleware;

use App\Models\TenantRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CheckTeamPermission
{
    /**
     * Handle an incoming request.
     * Supports pipe-separated permissions: team.permission:sales.view|pos.access
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        $team = $user->currentTeam;

        if ($user->isSuperAdmin() || ($team && $user->ownsTeam($team))) {
            return $next($request);
        }

        if (!$team) {
            abort(403, 'No active workspace.');
        }

        $userPermissions = static::resolvePermissionsForUser($user->id, $team->id);
        $required = explode('|', $permission);

        foreach ($required as $perm) {
            if (in_array(trim($perm), $userPermissions, true)) {
                return $next($request);
            }
        }

        abort(403, 'You do not have permission to access this module.');
    }

    public static function resolvePermissionsForUser(int $userId, int $teamId): array
    {
        $pivot = DB::table('team_user')
            ->where('team_id', $teamId)
            ->where('user_id', $userId)
            ->first(['role', 'tenant_role_id']);

        if (!$pivot) {
            return [];
        }

        if ($pivot->tenant_role_id) {
            $role = TenantRole::find($pivot->tenant_role_id);
            return $role ? ($role->permissions ?? []) : [];
        }

        // Legacy fallback for existing members without tenant_role_id
        if ($pivot->role === 'admin') {
            return TenantRole::allPermissionKeys();
        }

        return [
            'dashboard.view',
            'pos.access',
            'sales.view',
            'sales.manage',
            'quotations.manage',
            'challans.manage',
            'returns.manage',
            'customer_dues.manage',
            'inventory.view',
            'products.manage',
            'purchases.manage',
            'warranties.manage',
            'services.manage',
        ];
    }
}
