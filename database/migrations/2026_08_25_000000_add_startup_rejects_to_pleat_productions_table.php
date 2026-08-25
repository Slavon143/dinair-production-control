<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pleat_productions', function (Blueprint $table) {
            // Existing records remain unchanged; new entries provide an explicit value.
            $table->unsignedInteger('machine_starts')->default(0)->after('quantity');
            $table->unsignedInteger('startup_rejects')->default(0)->after('machine_starts');
            $table->decimal('startup_reject_waste_m2', 12, 3)->default(0)->after('empty_slot_waste_m2');
        });
    }

    public function down(): void
    {
        Schema::table('pleat_productions', function (Blueprint $table) {
            $table->dropColumn([
                'machine_starts',
                'startup_rejects',
                'startup_reject_waste_m2',
            ]);
        });
    }
};
