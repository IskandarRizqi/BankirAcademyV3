<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('scraper_api_keys', function (Blueprint $table) {
            $table->string('scope', 20)->default('loker')->after('name')->index();
        });
    }

    public function down(): void
    {
        Schema::table('scraper_api_keys', function (Blueprint $table) {
            $table->dropIndex(['scope']);
            $table->dropColumn('scope');
        });
    }
};
