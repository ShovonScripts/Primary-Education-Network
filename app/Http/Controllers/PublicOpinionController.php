<?php

namespace App\Http\Controllers;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Services\OpinionService;
use App\Services\PublicOpinionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PublicOpinionController extends Controller
{
    public function __construct(
        private PublicOpinionService $publicOpinionService,
        private OpinionService $opinionService,
    ) {}

    public function index(Request $request)
    {
        $latest = $this->publicOpinionService->getLatestOpinions(
            perPage: 10,
            categoryId: $request->input('category_id'),
            authorId: $request->input('author_id'),
        );

        $categories = $this->publicOpinionService->getCategoriesWithCounts();
        $authors = $this->publicOpinionService->getFeaturedAuthors(limit: 5);
        $stats = $this->publicOpinionService->getStats();
        $popularOpinions = $this->publicOpinionService->getPopularOpinions(limit: 10);

        $allCategories = OpinionCategory::where('is_active', true)->orderBy('sort_order')->get();

        if ($request->wantsJson()) {
            return response()->json(compact('popularOpinions', 'latest', 'categories', 'authors', 'stats'));
        }

        return view('public.opinions.index', compact(
            'popularOpinions', 'latest', 'categories', 'authors', 'stats', 'allCategories'
        ));
    }

    public function quickStore(Request $request)
    {
        Gate::authorize('create', Opinion::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:50'],
            'category_id' => ['required', 'integer', 'exists:opinion_categories,id'],
        ]);

        $opinion = $this->opinionService->createAndPublish($request->user(), $validated);

        return redirect()->route('opinions.show', $opinion)
            ->with('success', __('আপনার মতামত প্রকাশিত হয়েছে।'));
    }

    public function show(Opinion $opinion)
    {
        abort_unless($opinion->status === OpinionStatus::Published, 404);

        $opinion->load(['author', 'category', 'author.district', 'author.division', 'author.teacherProfile']);

        $related = $this->publicOpinionService->getRelatedOpinions($opinion, limit: 8);

        $authorOpinionCount = $opinion->author?->publishedOpinions()->count() ?? 0;

        $popularOpinions = $this->publicOpinionService->getPopularOpinions(limit: 10);

        if (request()->wantsJson()) {
            return response()->json(compact('opinion', 'related', 'authorOpinionCount', 'popularOpinions'));
        }

        return view('public.opinions.show', compact('opinion', 'related', 'authorOpinionCount', 'popularOpinions'));
    }
}
