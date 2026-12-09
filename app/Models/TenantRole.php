<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantRole extends Model
{
    protected $fillable = [
        'team_id',
        'name',
        'description',
        'permissions',
        'is_default',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_default' => 'boolean',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Return all defined permission keys from config/permissions.php.
     */
    public static function allPermissionKeys(): array
    {
        $keys = [];
        foreach (config('permissions.modules', []) as $module) {
            foreach ($module['permissions'] as $key => $label) {
                $keys[] = $key;
            }
        }
        return $keys;
    }

    /**
     * Seed default roles for a team if none exist yet.
     */
    public static function ensureDefaultsForTeam(int $teamId): void
    {
        if (static::where('team_id', $teamId)->exists()) {
            return;
        }

        static::create([
            'team_id' => $teamId,
            'name' => 'Administrator',
            'description' => 'Full access to all operational, accounting, HR, and team settings.',
            'permissions' => static::allPermissionKeys(),
            'is_default' => true,
        ]);

        static::create([
            'team_id' => $teamId,
            'name' => 'Operational Staff',
            'description' => 'Day-to-day sales, inventory, and service ticket operations.',
            'permissions' => [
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
            ],
            'is_default' => true,
        ]);
    }
}
