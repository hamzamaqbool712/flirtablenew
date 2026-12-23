<?php

namespace App\Console\Commands;

use App\Models\Profile;
use App\Models\Story;
use App\Models\Submission;
use App\Models\User;
use App\Notifications\StoryDecision;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\OutputInterface;

#[Signature('stories:moderate {id?} {decision? : publish or reject} {--revision= : Revision shown during review}')]
#[Description('List pending stories, inspect a submission, or decide on a reviewed revision')]
class ModerateStory extends Command
{
    public function handle(): int
    {
        $query = Story::whereStatus('pending');
        if (! $this->argument('id')) {
            $this->table(['ID', 'Revision', 'Title'], $query->get(['id', 'revision', 'title'])->toArray());

            return self::SUCCESS;
        }
        $story = $query->findOrFail($this->argument('id'));
        $status = match ($this->argument('decision')) {
            'publish' => 'published','reject' => 'rejected',null => null,default => 'invalid'
        };
        if (! $status) {
            $this->line('Revision '.$story->revision);
            $this->output->writeln(json_encode([$story->title, $story->byline, $story->slug, $story->seo, $story->html()], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), OutputInterface::OUTPUT_RAW);

            return self::SUCCESS;
        }
        if ($status === 'invalid' || (int) $this->option('revision') !== $story->revision) {
            $this->error('Inspect the pending version, then use publish or reject with --revision=N.');

            return self::FAILURE;
        }
        DB::transaction(function () use ($status, $story): void {
            $changed = Story::whereKey($story->id)->whereStatus('pending')->whereRevision($story->revision)->update(['status' => $status, 'published_at' => $status === 'published' ? now() : null, 'revision' => DB::raw('revision+1')]);
            if (! $changed) {
                throw new \RuntimeException('This revision is no longer pending.');
            }
            Submission::whereStoryId($story->id)->whereRevision($story->revision)->update(['status' => $status]);
        });
        if (Profile::whereUserId($story->user_id)->where('updates', true)->exists()) {
            User::findOrFail($story->user_id)->notify(new StoryDecision($story->title, $status));
        }
        $this->info('Story '.$status);

        return self::SUCCESS;
    }
}
