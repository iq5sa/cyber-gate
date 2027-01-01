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
        // The create migration now includes this column, so fresh databases already have it
        if (Schema::hasColumn('security_tips', 'video_path')) {
            return;
        }

        Schema::table('security_tips', function (Blueprint $table) {
            $table->string('video_path')->nullable()->after('image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('security_tips', function (Blueprint $table) {
            $table->dropColumn('video_path');
        });
    }
};
