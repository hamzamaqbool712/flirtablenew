<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $features = [
            ['send_messages', 'Send text messages', 'Send text messages in live chat.', 'message-circle', null],
            ['multiple_image_messages', 'Multiple image messages', 'Send multiple images in one message.', 'images', 'count'],
            ['message_attachments', 'Message attachments', 'Attach supported files to messages.', 'paperclip', 'count'],
            ['cam_to_cam_video_calls', 'Cam-to-cam video calls', 'Start two-way video calls.', 'video', 'minutes'],
            ['daily_gift_limit', 'Daily gift limit', 'Maximum gifts sent per day.', 'gift', 'count'],
            ['profile_visitor_count', 'Profile visitor count', 'See the number of profile visitors.', 'users', null],
            ['maximum_profile_photos', 'Maximum profile photo limit', 'Maximum photos in the profile gallery.', 'images', 'count'],
            ['image_lightbox_gallery', 'Image lightbox/gallery', 'View profile images in a lightbox gallery.', 'scan', null],
            ['monthly_story_submission_limit', 'Monthly story submission limit', 'Maximum stories submitted each month.', 'book-open', 'count'],
            ['premium_story_access', 'Premium story access', 'Read premium stories.', 'crown', null],
            ['story_gallery', 'Story gallery', 'Add a gallery of images to stories.', 'images', 'count'],
            ['story_bookmarks', 'Story bookmarks', 'Bookmark stories for later.', 'bookmark', null],
            ['early_access_stories', 'Early access to stories', 'Read selected stories before public release.', 'clock', null],
            ['engagement_statistics', 'Engagement statistics', 'View engagement performance summaries.', 'chart-no-axes-combined', null],
        ];

        foreach ($features as $index => [$key, $title, $description, $icon, $limitType]) {
            DB::table('package_features')->updateOrInsert(['key' => $key], [
                'title' => $title,
                'description' => $description,
                'icon' => $icon,
                'limit_type' => $limitType,
                'enabled' => true,
                'sort_order' => 300 + $index,
                'updated_at' => now(),
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('package_features')->whereIn('key', [
            'send_messages', 'multiple_image_messages', 'message_attachments', 'cam_to_cam_video_calls',
            'daily_gift_limit', 'profile_visitor_count', 'maximum_profile_photos', 'image_lightbox_gallery',
            'monthly_story_submission_limit', 'premium_story_access', 'story_gallery', 'story_bookmarks',
            'early_access_stories', 'engagement_statistics',
        ])->delete();
    }
};
