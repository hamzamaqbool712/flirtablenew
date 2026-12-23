<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $features = [
            ['send_images_chat', 'Send images in chat', 'Send image attachments in messages.', 'image', null],
            ['emoji_picker', 'Emoji picker', 'Use emojis in messages.', 'smile', null],
            ['send_gifts', 'Send gifts', 'Send gifts to other members.', 'gift', 'count'],
            ['receive_gifts', 'Receive gifts', 'Receive gifts from other members.', 'gift', null],
            ['video_call_minutes', 'Video-call minutes', 'Monthly video-call allowance.', 'video', 'minutes'],
            ['story_image_uploads', 'Story image uploads', 'Upload images to stories.', 'images', 'count'],
            ['followers_following', 'Followers and following', 'Follow other members.', 'users', null],
            ['social_links', 'Social links', 'Show approved social links.', 'link', 'count'],
            ['profile_analytics', 'Profile analytics', 'View profile engagement statistics.', 'chart-no-axes-combined', null],
            ['story_analytics', 'Story analytics', 'View story engagement statistics.', 'bar-chart-3', null],
            ['profile_views', 'Profile views', 'See profile view totals.', 'eye', null],
            ['profile_impressions', 'Profile impressions', 'See profile impression totals.', 'scan-eye', null],
            ['gift_history', 'Gift history', 'View sent and received gifts.', 'history', null],
            ['advanced_profile_customization', 'Advanced profile customization', 'Unlock profile customization controls.', 'sliders-horizontal', null],
            ['phone_call_minutes', 'Phone-call minutes', 'Monthly phone-call allowance.', 'phone', 'minutes'],
            ['daily_message_limit', 'Daily message limit', 'Maximum messages per day.', 'message-circle', 'count'],
            ['monthly_message_limit', 'Monthly message limit', 'Maximum messages per month.', 'message-circle', 'count'],
            ['onlyfans_fansly_links', 'OnlyFans/Fansly links', 'Show approved creator links.', 'link', 'count'],
            ['story_image_limit', 'Maximum story images', 'Maximum images per story.', 'images', 'count'],
            ['report_block_tools', 'Report/block tools', 'Report and block other members.', 'shield-alert', null],
            ['eighteen_plus_content', '18+ content access', 'Access age-restricted content.', 'shield-check', null],
            ['package_expiry_grace', 'Package expiry grace period', 'Grace period after package expiry.', 'clock', 'days'],
            ['early_access_features', 'Early access features', 'Access selected beta features early.', 'sparkles', null],
            ['hide_online_status', 'Hide online status', 'Hide online availability.', 'eye-off', null],
            ['priority_listing', 'Priority listing', 'Appear higher in directory results.', 'sparkles', null],
            ['verified_badge', 'Verified badge', 'Display verified profile status.', 'badge-check', null],
            ['no_advertisements', 'No advertisements', 'Remove member advertisements.', 'ban', null],
        ];

        foreach ($features as $index => [$key, $title, $description, $icon, $limitType]) {
            DB::table('package_features')->updateOrInsert(['key' => $key], [
                'title' => $title, 'description' => $description, 'icon' => $icon, 'limit_type' => $limitType,
                'enabled' => true, 'sort_order' => 100 + $index, 'updated_at' => now(), 'created_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('package_features')->whereIn('key', ['send_images_chat', 'emoji_picker', 'send_gifts', 'receive_gifts', 'video_call_minutes', 'story_image_uploads', 'followers_following', 'social_links', 'profile_analytics', 'story_analytics', 'profile_views', 'profile_impressions', 'gift_history', 'advanced_profile_customization'])->delete();
    }
};
