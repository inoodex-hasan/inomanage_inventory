<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->json('permissions');
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['team_id', 'name']);
        });

        Schema::table('team_user', function (Blueprint $table) {
            $table->foreignId('tenant_role_id')->nullable()->after('role')->constrained('tenant_roles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('team_user', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tenant_role_id');
        });

        Schema::dropIfExists('tenant_roles');
    }
};
