<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('display_name')->nullable();
            $table->string('country')->nullable()->index();
            $table->string('country_code', 2)->nullable()->index();
            $table->string('gender')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_image')->nullable();
            $table->boolean('whatsapp_enabled')->default(false)->index();
            $table->boolean('phone_enabled')->default(false)->index();
            $table->text('whatsapp_number')->nullable();
            $table->text('phone_number')->nullable();
            $table->string('availability_status')->default('offline')->index();
            $table->boolean('show_in_directory')->default(false)->index();
            $table->timestamp('consent_given_at')->nullable();
            $table->timestamps();
        });
        Schema::create('contact_access_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('viewer_id')->constrained('users')->cascadeOnDelete();
            $table->string('method');
            $table->timestamps();
            $table->index(['owner_id', 'viewer_id']);
        });
        Schema::create('contact_blocks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('blocker_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blocked_id')->constrained('users')->cascadeOnDelete();
            $table->unique(['blocker_id', 'blocked_id']);
            $table->timestamps();
        });
        Schema::create('contact_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reported_id')->constrained('users')->cascadeOnDelete();
            $table->string('reason');
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_reports', 'contact_blocks', 'contact_access_logs', 'contact_profiles'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
