<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('courses')->exists()) {
            throw new RuntimeException('Workshop 4 requires an empty courses table. Run the migration against a separate Workshop 4 database.');
        }

        Schema::table('courses', function (Blueprint $table): void {
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
