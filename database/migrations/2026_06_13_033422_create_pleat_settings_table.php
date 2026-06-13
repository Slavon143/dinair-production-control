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
        Schema::create('pleat_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('height_mm')->unique(); // 45, 22
            $table->decimal('step_mm', 8, 2); // 5.3, 3.5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pleat_settings');
    }
};
