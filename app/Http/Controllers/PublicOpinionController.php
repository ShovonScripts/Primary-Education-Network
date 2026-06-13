<?php

namespace App\Http\Controllers;

use App\Models\Opinion;
use App\Services\PublicOpinionService;
use Illuminate\Http\Request;

class PublicOpinionController extends Controller
{
    public function __construct(
        private PublicOpinionService $opinionService,
    ) {}

    public function index(Request $request)
    {
        $latest = $this->opinionService->getLatestOpinions(
            categoryId: $request->input('category_id'),
            authorId: $request->input('author_id'),
        );

        // Only show featured if no filter is active
        $showFeatured = !$request->filled('category_id') && !$request->filled('author_id') && !$request->filled('search');
        $featured = $showFeatured ? $this->opinionService->getFeaturedOpinion() : null;
        $popular = $this->opinionService->getPopularOpinions();
        $categories = $this->opinionService->getCategoriesWithCounts();
        $authors = $this->opinionService->getFeaturedAuthors();
        $stats = $this->opinionService->getStats();

        if ($request->wantsJson()) {
            return response()->json(compact('featured', 'latest', 'popular', 'categories', 'authors', 'stats'));
        }

        return view('public.opinions.index', compact(
            'featured', 'latest', 'popular', 'categories', 'authors', 'stats'
        ));
    }

    public function show(Opinion $opinion)
    {
        abort_unless($opinion->status->value === 'published', 404);

        $opinion->load(['author', 'category', 'author.district', 'author.division', 'author.teacherProfile']);

        $related = $this->opinionService->getRelatedOpinions($opinion);

        $authorOpinionCount = $opinion->author->publishedOpinions()->count();

        if (request()->wantsJson()) {
            return response()->json(compact('opinion', 'related', 'authorOpinionCount'));
        }

        return view('public.opinions.show', compact('opinion', 'related', 'authorOpinionCount'));
    }
}
