<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loker_applies', function (Blueprint $table) {
            $table->string('cv_file_path')->nullable()->after('status');
            $table->string('cv_original_name')->nullable()->after('cv_file_path');
            $table->string('cv_mime_type', 100)->nullable()->after('cv_original_name');
            $table->unsignedInteger('cv_file_size')->nullable()->after('cv_mime_type');
        });
    }

    public function down(): void
    {
        Schema::table('loker_applies', function (Blueprint $table) {
            $table->dropColumn([
                'cv_file_path',
                'cv_original_name',
                'cv_mime_type',
                'cv_file_size',
            ]);
        });
    }
};
