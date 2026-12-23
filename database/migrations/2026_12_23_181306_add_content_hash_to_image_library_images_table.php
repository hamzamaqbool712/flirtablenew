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
        Schema::table('image_library_images', function (Blueprint $table): void {
            $table->string('content_hash', 64)->nullable()->unique()->after('file_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('image_library_images', function (Blueprint $table): void {
            $table->dropUnique(['content_hash']);
            $table->dropColumn('content_hash');
        });
    }
};
