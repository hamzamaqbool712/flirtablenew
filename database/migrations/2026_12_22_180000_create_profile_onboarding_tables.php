<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('gender')->nullable();
            $t->string('gender_preference')->nullable();
            $t->unsignedTinyInteger('age')->nullable();
            $t->boolean('age_confirmed')->default(false);
            $t->string('country')->nullable()->index();
            $t->string('city_region')->nullable();
            $t->string('photo_path')->nullable();
            $t->string('username')->nullable()->unique();
            $t->text('bio')->nullable();
            $t->boolean('available_to_connect')->default(true);
            $t->boolean('show_in_discover')->default(true)->index();
            $t->boolean('completed')->default(false);
            $t->timestamps();
        });
        Schema::create('profile_onboarding_progress', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('current_step')->default(1);
            $t->json('payload')->nullable();
            $t->boolean('completed')->default(false);
            $t->timestamps();
        });
        Schema::create('interests', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::create('discover_interests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_profile_id')->constrained('user_profiles')->cascadeOnDelete();
            $t->foreignId('interest_id')->constrained()->cascadeOnDelete();
            $t->unique(['user_profile_id', 'interest_id']);
        });
        Schema::create('discover_contact_methods', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_profile_id')->constrained('user_profiles')->cascadeOnDelete();
            $t->string('method');
            $t->text('value');
            $t->boolean('visible')->default(false);
            $t->timestamps();
            $t->unique(['user_profile_id', 'method']);
        });
    }

    public function down(): void
    {
        foreach (['discover_contact_methods', 'discover_interests', 'interests', 'profile_onboarding_progress', 'user_profiles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
