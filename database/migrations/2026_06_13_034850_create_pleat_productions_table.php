<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pleat_productions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->foreignId('roll_width_id')->constrained()->cascadeOnDelete();

            $table->date('production_date');

            $table->unsignedInteger('quantity');

            $table->decimal('height_mm', 8, 2);
            $table->decimal('filter_width_mm', 8, 2);
            $table->decimal('filter_length_mm', 8, 2);

            $table->decimal('pleat_step_mm', 8, 2);

            $table->unsignedInteger('filters_per_cut');
            $table->unsignedInteger('cuts');
            $table->unsignedInteger('total_slots');
            $table->unsignedInteger('empty_slots');

            $table->decimal('total_roll_length_m', 12, 3);
            $table->decimal('used_material_m2', 12, 3);
            $table->decimal('useful_material_m2', 12, 3);
            $table->decimal('waste_m2', 12, 3);
            $table->decimal('waste_percent', 8, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pleat_productions');
    }
};
