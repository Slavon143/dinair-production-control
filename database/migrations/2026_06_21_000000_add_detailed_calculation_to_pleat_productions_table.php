<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pleat_productions', function (Blueprint $table) {
            $table->unsignedInteger('pleats_per_filter')->default(0)->after('pleat_step_mm');
            $table->decimal('material_length_per_filter_m', 12, 3)->default(0)->after('pleats_per_filter');

            $table->decimal('edge_margin_left_mm', 8, 2)->default(15)->after('material_length_per_filter_m');
            $table->decimal('edge_margin_right_mm', 8, 2)->default(15)->after('edge_margin_left_mm');
            $table->decimal('glue_gap_mm', 8, 2)->default(0)->after('edge_margin_right_mm');
            $table->decimal('usable_width_mm', 8, 2)->default(0)->after('glue_gap_mm');

            $table->decimal('edge_waste_m2', 12, 3)->default(0)->after('waste_percent');
            $table->decimal('glue_gap_waste_m2', 12, 3)->default(0)->after('edge_waste_m2');
            $table->decimal('free_width_waste_m2', 12, 3)->default(0)->after('glue_gap_waste_m2');
            $table->decimal('empty_slot_waste_m2', 12, 3)->default(0)->after('free_width_waste_m2');
        });
    }

    public function down(): void
    {
        Schema::table('pleat_productions', function (Blueprint $table) {
            $table->dropColumn([
                'pleats_per_filter',
                'material_length_per_filter_m',
                'edge_margin_left_mm',
                'edge_margin_right_mm',
                'glue_gap_mm',
                'usable_width_mm',
                'edge_waste_m2',
                'glue_gap_waste_m2',
                'free_width_waste_m2',
                'empty_slot_waste_m2',
            ]);
        });
    }
};
