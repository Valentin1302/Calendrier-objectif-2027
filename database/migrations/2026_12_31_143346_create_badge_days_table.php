<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('badge_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->timestamps();

            $table->unique(['badge_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge_days');
    }
};
