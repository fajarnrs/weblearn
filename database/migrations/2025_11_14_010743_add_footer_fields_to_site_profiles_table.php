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
        Schema::table('site_profiles', function (Blueprint $table) {
            $table->string('site_icon')->nullable()->after('photo_path');
            $table->text('footer_description')->nullable()->after('social_links');
            $table->json('technology_stack')->nullable()->after('footer_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_profiles', function (Blueprint $table) {
            $table->dropColumn(['site_icon', 'footer_description', 'technology_stack']);
        });
    }
};
