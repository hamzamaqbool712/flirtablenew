<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_one_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_two_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->unique(['user_one_id', 'user_two_id']);
        });

        Schema::create('messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['conversation_id', 'created_at']);
        });

        Schema::create('message_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->string('reason', 120);
            $table->text('details')->nullable();
            $table->timestamps();
        });

        Schema::create('package_features', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('limit_type')->nullable();
            $table->boolean('enabled')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('package_feature_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('premium_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_feature_id')->constrained()->cascadeOnDelete();
            $table->boolean('enabled')->default(true);
            $table->unsignedInteger('limit_value')->nullable();
            $table->timestamps();
            $table->unique(['premium_package_id', 'package_feature_id'], 'pkg_feature_assignment_unique');
        });

        Schema::create('profile_photos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false)->index();
            $table->string('moderation_status')->default('approved')->index();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['user_id', 'sort_order']);
        });

        Schema::create('analytics_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('profile_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('story_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type', 60)->index();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('country', 80)->nullable()->index();
            $table->string('country_code', 2)->nullable()->index();
            $table->string('device', 30)->nullable();
            $table->string('source', 120)->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestamps();
            $table->index(['event_type', 'created_at']);
            $table->index(['profile_user_id', 'created_at']);
            $table->index(['story_id', 'created_at']);
        });

        $features = [
            ['live_chat', 'Live chat', 'Send and receive direct messages.', 'message-circle', null],
            ['phone_calls', 'Phone calls', 'Share contact details for phone calls.', 'phone', null],
            ['video_calls', 'Video calls', 'Start private video calls.', 'video', null],
            ['profile_visibility', 'Profile visibility', 'Control who can discover the profile.', 'eye', null],
            ['discover_visibility', 'Discover directory visibility', 'Appear in Discover People.', 'users-round', null],
            ['submit_stories', 'Submit stories', 'Submit stories for review.', 'pen-line', 'count'],
            ['publish_stories', 'Publish stories', 'Publish approved stories.', 'book-open', null],
            ['premium_stories', 'Premium stories', 'Access premium stories.', 'crown', null],
            ['multiple_profile_photos', 'Upload multiple profile photos', 'Add more than one profile image.', 'images', 'count'],
            ['photo_gallery', 'Photo gallery', 'Display an approved profile gallery.', 'image', null],
            ['bookmark_profiles', 'Bookmark profiles', 'Save profiles for later.', 'bookmark', null],
            ['save_stories', 'Save stories', 'Bookmark stories to read later.', 'bookmark', null],
            ['priority_listing', 'Priority listing', 'Appear higher in Discover results.', 'sparkles', null],
            ['verified_badge', 'Verified badge', 'Show a verified profile badge.', 'badge-check', null],
            ['hide_online_status', 'Hide online status', 'Hide online availability.', 'eye-off', null],
            ['read_receipts', 'Read receipts', 'Show when messages are read.', 'check-check', null],
            ['typing_indicator', 'Typing indicator', 'Show when someone is typing.', 'ellipsis', null],
            ['unlimited_messages', 'Unlimited messages', 'Remove daily message limits.', 'infinity', null],
            ['message_history', 'Message history', 'Keep conversation history.', 'history', null],
            ['no_advertisements', 'No advertisements', 'Remove member advertisements.', 'ban', null],
            ['premium_support', 'Premium support', 'Get priority support.', 'headphones', null],
        ];

        foreach ($features as $index => [$key, $title, $description, $icon, $limitType]) {
            DB::table('package_features')->insert([
                'key' => $key,
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                'limit_type' => $limitType,
                'sort_order' => $index,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        foreach (['analytics_events', 'profile_photos', 'package_feature_assignments', 'package_features', 'message_reports', 'messages', 'conversations'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
