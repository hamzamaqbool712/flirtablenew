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
        Schema::table('stories', function (Blueprint $table): void {
            $table->foreignId('thumbnail_image_id')->nullable()->after('cover_image_id')->constrained('image_library_images')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table): void {
            $table->dropForeign(['thumbnail_image_id']);
            $table->dropColumn('thumbnail_image_id');
        });
    }
};
