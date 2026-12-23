<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $featureIds = DB::table('package_features')
            ->whereIn('key', ['country_analytics', 'profile_visitors', 'advanced_analytics'])
            ->pluck('id');
        DB::table('package_feature_assignments')->whereIn('package_feature_id', $featureIds)->delete();
        DB::table('package_features')->whereIn('key', ['country_analytics', 'profile_visitors', 'advanced_analytics'])->delete();
    }

    public function down(): void
    {
        // This feature is intentionally not restored when rolling migrations back.
    }
};
