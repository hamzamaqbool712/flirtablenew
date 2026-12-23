<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->index();
            }
        });

        Schema::table('user_profiles', function (Blueprint $table): void {
            if (! Schema::hasColumn('user_profiles', 'profile_visibility')) {
                $table->string('profile_visibility')->default('members')->after('completed');
            }
            if (! Schema::hasColumn('user_profiles', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('profile_visibility');
            }
        });

        Schema::table('story_seo', function (Blueprint $table): void {
            $columns = [
                'canonical_url' => fn (Blueprint $table) => $table->string('canonical_url')->nullable(),
                'og_title' => fn (Blueprint $table) => $table->string('og_title')->nullable(),
                'og_description' => fn (Blueprint $table) => $table->text('og_description')->nullable(),
                'og_image' => fn (Blueprint $table) => $table->string('og_image')->nullable(),
                'twitter_title' => fn (Blueprint $table) => $table->string('twitter_title')->nullable(),
                'twitter_description' => fn (Blueprint $table) => $table->text('twitter_description')->nullable(),
                'twitter_image' => fn (Blueprint $table) => $table->string('twitter_image')->nullable(),
                'robots' => fn (Blueprint $table) => $table->string('robots')->default('index,follow'),
                'schema_type' => fn (Blueprint $table) => $table->string('schema_type')->default('Article'),
                'sitemap_included' => fn (Blueprint $table) => $table->boolean('sitemap_included')->default(true),
                'image_alt' => fn (Blueprint $table) => $table->string('image_alt')->nullable(),
            ];
            foreach ($columns as $name => $definition) {
                if (! Schema::hasColumn('story_seo', $name)) {
                    $definition($table);
                }
            }
        });

        Schema::table('submissions', function (Blueprint $table): void {
            if (! Schema::hasColumn('submissions', 'review_notes')) {
                $table->text('review_notes')->nullable();
            }
        });

        Schema::table('payments', function (Blueprint $table): void {
            foreach (['payment_method', 'provider_reference', 'invoice_reference'] as $column) {
                if (! Schema::hasColumn('payments', $column)) {
                    $table->string($column)->nullable();
                }
            }
            if (! Schema::hasColumn('payments', 'currency')) {
                $table->string('currency', 3)->default('USD');
            }
        });

        if (! Schema::hasTable('admin_audit_logs')) {
            Schema::create('admin_audit_logs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('action');
                $table->string('auditable_type')->nullable();
                $table->unsignedBigInteger('auditable_id')->nullable();
                $table->json('metadata')->nullable();
                $table->ipAddress('ip_address')->nullable();
                $table->timestamps();
                $table->index(['auditable_type', 'auditable_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_audit_logs');
        foreach (['phone', 'last_login_at'] as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
        foreach (['profile_visibility', 'notification_preferences'] as $column) {
            if (Schema::hasColumn('user_profiles', $column)) {
                Schema::table('user_profiles', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
        foreach (['canonical_url', 'og_title', 'og_description', 'og_image', 'twitter_title', 'twitter_description', 'twitter_image', 'robots', 'schema_type', 'sitemap_included', 'image_alt'] as $column) {
            if (Schema::hasColumn('story_seo', $column)) {
                Schema::table('story_seo', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
        if (Schema::hasColumn('submissions', 'review_notes')) {
            Schema::table('submissions', fn (Blueprint $table) => $table->dropColumn('review_notes'));
        }
        foreach (['payment_method', 'provider_reference', 'invoice_reference', 'currency'] as $column) {
            if (Schema::hasColumn('payments', $column)) {
                Schema::table('payments', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
