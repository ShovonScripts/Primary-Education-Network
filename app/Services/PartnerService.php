<?php

namespace App\Services;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PartnerService
{
    public function create(User $user, array $data): Partner
    {
        $data['user_id'] = $user->id;

        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            $data['logo'] = $data['logo']->store('partners/logos', 'public');
        }

        return Partner::create($data);
    }

    public function update(Partner $partner, array $data): Partner
    {
        if (isset($data['logo']) && $data['logo'] instanceof UploadedFile) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $data['logo']->store('partners/logos', 'public');
        }

        $partner->update($data);

        return $partner->fresh();
    }

    public function delete(Partner $partner): void
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();
    }

    public function reorder(array $order): void
    {
        foreach ($order as $id => $position) {
            Partner::where('id', $id)->update(['sort_order' => $position]);
        }
    }
}
