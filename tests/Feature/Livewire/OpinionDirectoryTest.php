<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Public\OpinionDirectory;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use Livewire\Livewire;
use Tests\TestCase;

class OpinionDirectoryTest extends TestCase
{
    public function test_opinion_directory_filters_by_search_and_category(): void
    {
        $catA = OpinionCategory::factory()->create(['is_active' => true, 'name_bn' => 'পাঠদান']);
        $catB = OpinionCategory::factory()->create(['is_active' => true, 'name_bn' => 'প্রশিক্ষণ']);

        Opinion::factory()->published()->create(['title' => 'Bangla Reading Tips', 'category_id' => $catA->id]);
        Opinion::factory()->published()->create(['title' => 'Math Workshop Note', 'category_id' => $catB->id]);
        Opinion::factory()->draft()->create(['title' => 'Bangla Draft Hidden', 'category_id' => $catA->id]);

        Livewire::test(OpinionDirectory::class)
            ->assertSee('Bangla Reading Tips')
            ->assertSee('Math Workshop Note')
            ->assertDontSee('Bangla Draft Hidden')
            ->set('search', 'Bangla')
            ->assertSee('Bangla Reading Tips')
            ->assertDontSee('Math Workshop Note')
            ->set('search', '')
            ->call('setCategory', (string) $catB->id)
            ->assertSee('Math Workshop Note')
            ->assertDontSee('Bangla Reading Tips');
    }
}
