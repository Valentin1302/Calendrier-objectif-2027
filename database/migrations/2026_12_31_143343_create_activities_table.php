<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('space');
            $table->date('date');
            $table->string('starts_at', 5)->nullable();
            $table->string('ends_at', 5)->nullable();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('location', 150)->nullable();
            $table->string('status')->default('todo');
            $table->boolean('is_planned')->default(true);
            $table->boolean('is_public')->default(false);
            $table->date('postponed_to')->nullable();
            $table->timestamps();

            $table->index(['date', 'space']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
