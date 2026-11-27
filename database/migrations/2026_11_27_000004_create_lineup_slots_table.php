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
        Schema::create('lineup_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lineup_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('slot_index');
            $table->string('role_code', 10);
            $table->decimal('pos_x', 5, 4);
            $table->decimal('pos_y', 5, 4);
            $table->timestamps();

            $table->unique(['lineup_id', 'slot_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lineup_slots');
    }
};
