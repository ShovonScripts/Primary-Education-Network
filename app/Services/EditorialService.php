<?php

namespace App\Services;

use App\Enums\OpinionStatus;
use App\Events\ArticleApproved;
use App\Events\ArticlePublished;
use App\Events\ArticleRejected;
use App\Events\ArticleUnpublished;
use App\Events\RevisionRequested;
use App\Models\Opinion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EditorialService
{
    public function approve(Opinion $opinion, User $editor, ?string $note = null): Opinion
    {
        return DB::transaction(function () use ($opinion, $editor, $note) {
            $opinion->status = OpinionStatus::Approved;
            $opinion->save();

            ArticleApproved::dispatch($opinion, $editor, $note);

            return $opinion;
        });
    }

    public function reject(Opinion $opinion, User $editor, string $reason): Opinion
    {
        return DB::transaction(function () use ($opinion, $editor, $reason) {
            $opinion->status = OpinionStatus::Rejected;
            $opinion->save();

            ArticleRejected::dispatch($opinion, $editor, $reason);

            return $opinion;
        });
    }

    public function requestRevision(Opinion $opinion, User $editor, string $note): Opinion
    {
        return DB::transaction(function () use ($opinion, $editor, $note) {
            $opinion->status = OpinionStatus::Draft;
            $opinion->submitted_at = null;
            $opinion->save();

            RevisionRequested::dispatch($opinion, $editor, $note);

            return $opinion;
        });
    }

    public function publish(Opinion $opinion, User $editor, ?Carbon $scheduledFor = null, bool $isFeatured = false, bool $isOnHomepage = false): Opinion
    {
        return DB::transaction(function () use ($opinion, $editor, $scheduledFor, $isFeatured, $isOnHomepage) {
            $opinion->status = OpinionStatus::Published;
            $opinion->published_at = $scheduledFor ?? now();
            $opinion->scheduled_at = null;
            $opinion->is_featured = $isFeatured;
            $opinion->is_on_homepage = $isOnHomepage;
            $opinion->save();

            ArticlePublished::dispatch($opinion, $editor);

            return $opinion;
        });
    }

    public function unpublish(Opinion $opinion, User $editor): Opinion
    {
        return DB::transaction(function () use ($opinion, $editor) {
            $opinion->status = OpinionStatus::Approved;
            $opinion->published_at = null;
            $opinion->save();

            ArticleUnpublished::dispatch($opinion, $editor);

            return $opinion;
        });
    }

    public function toggleFeature(Opinion $opinion): Opinion
    {
        $opinion->is_featured = ! $opinion->is_featured;
        $opinion->save();

        return $opinion;
    }

    public function updateSchedule(Opinion $opinion, ?Carbon $scheduledAt): Opinion
    {
        $opinion->scheduled_at = $scheduledAt;
        $opinion->save();

        return $opinion;
    }
}
