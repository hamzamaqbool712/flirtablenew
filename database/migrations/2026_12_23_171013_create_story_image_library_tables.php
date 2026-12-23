<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('image_library_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 180);
            $table->text('description')->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->string('path');
            $table->string('thumbnail_path')->nullable();
            $table->json('responsive_paths')->nullable();
            $table->json('tags')->nullable();
            $table->string('source_credit', 180)->nullable();
            $table->string('image_type', 30)->default('gallery')->index();
            $table->string('moderation_status', 30)->default('approved')->index();
            $table->boolean('general')->default(true);
            $table->boolean('premium_only')->default(false);
            $table->boolean('adult_only')->default(false);
            $table->boolean('featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('display_order')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
            $table->index(['is_active', 'moderation_status', 'image_type'], 'img_lib_active_status_type_idx');
        });

        Schema::create('image_library_image_category', function (Blueprint $table): void {
            $table->foreignId('image_library_image_id')->constrained('image_library_images')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->primary(['image_library_image_id', 'category_id']);
        });

        Schema::table('stories', function (Blueprint $table): void {
            $table->foreignId('cover_image_id')->nullable()->after('photo')->constrained('image_library_images')->nullOnDelete();
            $table->json('gallery_image_ids')->nullable()->after('cover_image_id');
        });
    }

    public function down(): void
    {
        Schema::table('stories', function (Blueprint $table): void {
            $table->dropForeign(['cover_image_id']);
            $table->dropColumn(['cover_image_id', 'gallery_image_ids']);
        });
        Schema::dropIfExists('image_library_image_category');
        Schema::dropIfExists('image_library_images');
    }
};
