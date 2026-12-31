<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The whole application now requires signing in: visibility flags are obsolete.
     */
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('is_public');
        });

        Schema::table('badges', function (Blueprint $table) {
            $table->dropColumn('is_private');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->boolean('is_public')->default(false);
        });

        Schema::table('badges', function (Blueprint $table) {
            $table->boolean('is_private')->default(false);
        });
    }
};
