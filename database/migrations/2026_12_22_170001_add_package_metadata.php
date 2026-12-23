<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('premium_packages', function (Blueprint $table): void {
            if (! Schema::hasColumn('premium_packages', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('premium_packages', 'benefits')) {
                $table->json('benefits')->nullable();
            }
            if (! Schema::hasColumn('premium_packages', 'active')) {
                $table->boolean('active')->default(true)->index();
            }
            if (! Schema::hasColumn('premium_packages', 'popular')) {
                $table->boolean('popular')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('premium_packages', function (Blueprint $table): void {
            foreach (['description', 'benefits', 'active', 'popular'] as $column) {
                if (Schema::hasColumn('premium_packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
