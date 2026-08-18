<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('production_settings')
            ->where('key', 'glue_gap_mm')
            ->delete();
    }

    public function down(): void
    {
        DB::table('production_settings')->updateOrInsert(
            ['key' => 'glue_gap_mm'],
            ['value' => 0, 'created_at' => now(), 'updated_at' => now()]
        );
    }
};
