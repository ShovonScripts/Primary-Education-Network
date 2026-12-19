<?php

namespace App\Livewire\Public;

use App\Models\Opinion;
use App\Models\OpinionCategory;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class OpinionDirectory extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'category_id', except: '')]
    public string $categoryId = '';

    #[Url(as: 'author_id', except: '')]
    public string $authorId = '';

    #[Url(except: 'latest')]
    public string $sort = 'latest';

    /** @var Collection<int, OpinionCategory> */
    public Collection $categories;

    public function mount(?Collection $categories = null, string $categoryId = '', string $authorId = ''): void
    {
        $this->categories = $categories ?? OpinionCategory::where('is_active', true)
            ->withCount(['opinions' => fn ($q) => $q->published()])
            ->orderBy('name_bn')
            ->get();

        if ($categoryId !== '' && $this->categoryId === '') {
            $this->categoryId = $categoryId;
        }

        if ($authorId !== '' && $this->authorId === '') {
            $this->authorId = $authorId;
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSort(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $id = ''): void
    {
        $this->categoryId = $id;
        $this->resetPage();
    }

    public function clearAuthor(): void
    {
        $this->authorId = '';
        $this->resetPage();
    }

    public function render()
    {
        $opinions = Opinion::published()
            ->with(['author', 'category'])
            ->when($this->categoryId !== '', fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->authorId !== '', fn ($q) => $q->where('user_id', $this->authorId))
            ->when(trim($this->search) !== '', function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'like', "%{$term}%")
                        ->orWhere('summary', 'like', "%{$term}%")
                        ->orWhere('content', 'like', "%{$term}%");
                });
            })
            ->when(
                $this->sort === 'popular',
                fn ($q) => $q->orderByDesc('view_count')->orderByDesc('published_at'),
                fn ($q) => $q->orderByDesc('published_at')
            )
            ->paginate(10);

        return view('livewire.public.opinion-directory', [
            'opinions' => $opinions,
        ]);
    }
}
