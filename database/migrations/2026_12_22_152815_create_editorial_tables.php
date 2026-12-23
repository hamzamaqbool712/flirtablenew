<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('username')->nullable()->unique();
            $t->text('bio')->nullable();
            $t->string('avatar')->nullable();
            $t->boolean('anonymous')->default(1);
            $t->boolean('updates')->default(0);
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t): void {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('description');
            $t->string('photo');
            $t->timestamps();
        });
        Schema::create('stories', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt');
            $t->longText('body');
            $t->string('photo');
            $t->string('alias')->nullable();
            $t->boolean('anonymous')->default(1);
            $t->boolean('premium')->default(0);
            $t->string('status')->index();
            $t->timestamp('published_at')->nullable()->index();
            $t->unsignedInteger('revision')->default(0);
            $t->boolean('reviewed')->default(0);
            $t->unsignedSmallInteger('minutes')->default(0);
            $t->string('slot')->nullable()->unique();
            $t->unsignedInteger('popularity')->default(0);
            $t->index(['status', 'published_at']);
            $t->index(['user_id', 'status']);
            $t->softDeletes();
            $t->timestamps();
        });
        Schema::create('story_categories', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('story_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->unique(['story_id', 'category_id']);
            $t->timestamps();
        });
        Schema::create('story_seo', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('story_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('seo_title');
            $t->text('description');
            $t->string('keyword')->nullable();
            $t->string('secondary')->nullable();
            $t->unsignedTinyInteger('score')->default(0);
            $t->timestamps();
        });
        Schema::create('story_views', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('story_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['story_id', 'user_id']);
            $t->timestamps();
        });
        Schema::create('saved_stories', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('story_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['story_id', 'user_id']);
            $t->timestamps();
        });
        Schema::create('premium_packages', function (Blueprint $t): void {
            $t->id();
            $t->string('name')->unique();
            $t->unsignedInteger('cents')->default(0);
            $t->unsignedInteger('days')->nullable();
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('premium_package_id')->constrained()->restrictOnDelete();
            $t->string('reference')->unique();
            $t->unsignedInteger('cents')->default(0);
            $t->string('status')->index();
            $t->timestamps();
        });
        Schema::create('user_purchases', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('payment_id')->unique()->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('premium_package_id')->constrained()->restrictOnDelete();
            $t->timestamp('expires_at')->nullable()->index();
            $t->timestamps();
        });
        Schema::create('story_access', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('user_purchase_id')->constrained()->cascadeOnDelete();
            $t->foreignId('story_id')->constrained()->cascadeOnDelete();
            $t->unique(['user_purchase_id', 'story_id']);
            $t->timestamps();
        });
        Schema::create('submissions', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('story_id')->constrained()->cascadeOnDelete();
            $t->string('status')->index();
            $t->unsignedInteger('revision')->default(0);
            $t->timestamps();
        });
        Schema::create('site_settings', function (Blueprint $t): void {
            $t->id();
            $t->string('name')->unique();
            $t->text('value');
            $t->timestamps();
        });
        Schema::create('legal_pages', function (Blueprint $t): void {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->text('body');
            $t->timestamps();
        });
        Schema::create('subscribers', function (Blueprint $t): void {
            $t->id();
            $t->string('email')->unique();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['subscribers', 'legal_pages', 'site_settings', 'submissions', 'story_access', 'user_purchases', 'payments', 'premium_packages', 'saved_stories', 'story_views', 'story_seo', 'story_categories', 'stories', 'categories', 'profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
