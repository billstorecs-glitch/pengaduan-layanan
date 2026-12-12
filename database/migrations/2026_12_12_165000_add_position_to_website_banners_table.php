<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_banners', function (Blueprint $table) {
            $table->unsignedTinyInteger('position_x')->default(50);
            $table->unsignedTinyInteger('position_y')->default(40);
        });
    }

    public function down(): void
    {
        Schema::table('website_banners', function (Blueprint $table) {
            $table->dropColumn(['position_x', 'position_y']);
        });
    }
};
