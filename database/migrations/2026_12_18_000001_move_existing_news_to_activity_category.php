<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('news')->update(['category' => 'activity']);
    }

    public function down(): void
    {
        DB::table('news')->update(['category' => 'news']);
    }
};
