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
        Schema::create('lineup_slot_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lineup_slot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('priority_order');
            $table->timestamps();

            $table->unique(['lineup_slot_id', 'player_id']);
            $table->index(['lineup_slot_id', 'priority_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lineup_slot_players');
    }
};
