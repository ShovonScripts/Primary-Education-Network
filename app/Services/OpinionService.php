<?php

namespace App\Services;

use App\Enums\OpinionStatus;
use App\Events\OpinionSubmitted;
use App\Models\Opinion;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OpinionService
{
    public function createDraft(User $user, array $data): Opinion
    {
        $opinion = new Opinion();
        $opinion->user_id = $user->id;
        $opinion->status = OpinionStatus::Draft;

        $this->fillFields($opinion, $data);

        $opinion->slug = Str::slug($opinion->title) . '-' . Str::random(6);

        if (!empty($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            $opinion->featured_image = $data['featured_image']->store('opinions', 'public');
        }

        $opinion->save();

        return $opinion;
    }

    public function updateDraft(Opinion $opinion, array $data): Opinion
    {
        $this->fillFields($opinion, $data);

        if (!empty($data['featured_image']) && $data['featured_image'] instanceof UploadedFile) {
            if ($opinion->featured_image) {
                Storage::disk('public')->delete($opinion->featured_image);
            }
            $opinion->featured_image = $data['featured_image']->store('opinions', 'public');
        }

        $opinion->save();

        return $opinion;
    }

    public function createAndPublish(User $user, array $data): Opinion
    {
        $opinion = new Opinion();
        $opinion->user_id = $user->id;
        $opinion->status = OpinionStatus::Published;
        $opinion->published_at = now();

        $this->fillFields($opinion, $data);

        $opinion->slug = Str::slug($opinion->title) . '-' . Str::random(6);
        $opinion->save();

        return $opinion;
    }

    public function submitForReview(Opinion $opinion, User $user, ?string $note = null): Opinion
    {
        $opinion->status = OpinionStatus::Pending;
        $opinion->submitted_at = now();
        $opinion->save();

        OpinionSubmitted::dispatch($opinion, $user, $note);

        return $opinion;
    }

    protected function fillFields(Opinion $opinion, array $data): void
    {
        $opinion->title = $data['title'];
        $opinion->content = $data['content'];
        $opinion->summary = $data['summary'] ?? null;
        $opinion->category_id = $data['category_id'];

        if (empty($data['remove_featured_image'])) {
            return;
        }

        if ($opinion->featured_image) {
            Storage::disk('public')->delete($opinion->featured_image);
        }

        $opinion->featured_image = null;
    }
}
