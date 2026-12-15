<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->sanitizeTableBarcodes('products');
        $this->sanitizeTableBarcodes('product_variants');

        Schema::table('products', function (Blueprint $table) {
            $table->unique(['team_id', 'barcode']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->unique(['team_id', 'barcode']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['team_id', 'barcode']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropUnique(['team_id', 'barcode']);
        });
    }

    private function sanitizeTableBarcodes(string $table): void
    {
        // Normalize blank barcodes to NULL
        DB::table($table)
            ->whereRaw("TRIM(COALESCE(barcode, '')) = ''")
            ->update(['barcode' => null]);

        // Clear barcodes on soft-deleted rows so they don't block unique indexes
        DB::table($table)
            ->whereNotNull('deleted_at')
            ->whereNotNull('barcode')
            ->update(['barcode' => null]);

        // Deduplicate any remaining active duplicates within the same team (keep earliest ID)
        $duplicates = DB::table($table)
            ->select('team_id', 'barcode', DB::raw('MIN(id) as keep_id'))
            ->whereNotNull('barcode')
            ->groupBy('team_id', 'barcode')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            DB::table($table)
                ->where('team_id', $dup->team_id)
                ->where('barcode', $dup->barcode)
                ->where('id', '!=', $dup->keep_id)
                ->update(['barcode' => null]);
        }
    }
};
