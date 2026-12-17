<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OpinionStatus;
use App\Http\Controllers\Controller;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\User;
use App\Services\EditorialService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class OpinionController extends Controller
{
    public function __construct(
        private EditorialService $editorialService,
    ) {}

    public function index(Request $request)
    {
        $query = Opinion::with(['author', 'category'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('author', fn ($a) => $a->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        $opinions = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => Opinion::count(),
            'pending' => Opinion::pending()->count(),
            'draft' => Opinion::draft()->count(),
            'published' => Opinion::published()->count(),
            'approved' => Opinion::approved()->count(),
            'rejected' => Opinion::rejected()->count(),
            'publishedToday' => Opinion::published()->whereDate('published_at', today())->count(),
            'authors' => Opinion::distinct('user_id')->count('user_id'),
            'newAuthors' => User::whereHas('opinions', fn ($q) => $q->where('created_at', '>=', now()->subDays(7)))->distinct()->count('id'),
            'thisMonth' => Opinion::where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $tabs = collect([
            ['key' => 'all', 'label' => __('All'), 'count' => $stats['total']],
            ['key' => 'pending', 'label' => __('Pending'), 'count' => $stats['pending']],
            ['key' => 'approved', 'label' => __('Approved'), 'count' => $stats['approved']],
            ['key' => 'published', 'label' => __('Published'), 'count' => $stats['published']],
            ['key' => 'draft', 'label' => __('Draft'), 'count' => $stats['draft']],
            ['key' => 'rejected', 'label' => __('Rejected'), 'count' => $stats['rejected']],
        ]);

        $categories = OpinionCategory::where('is_active', true)->orderBy('sort_order')->get();

        if ($request->wantsJson()) {
            return response()->json(compact('opinions', 'stats', 'tabs'));
        }

        return view('admin.opinions.index', compact('opinions', 'stats', 'tabs', 'categories'));
    }

    public function review(Opinion $opinion)
    {
        Gate::authorize('view', $opinion);

        $opinion->load([
            'author',
            'category',
            'statusHistories' => fn ($q) => $q->latest()->with('user'),
            'moderationNotes' => fn ($q) => $q->latest()->with('user'),
        ]);

        $statusHistories = $opinion->statusHistories;
        $moderationNotes = $opinion->moderationNotes;

        if (request()->wantsJson()) {
            return response()->json(compact('opinion', 'statusHistories', 'moderationNotes'));
        }

        return view('admin.opinions.review', compact('opinion', 'statusHistories', 'moderationNotes'));
    }

    public function approve(Request $request, Opinion $opinion)
    {
        Gate::authorize('approve', $opinion);

        if ($opinion->status !== OpinionStatus::Pending) {
            return $this->errorResponse(__('Only pending opinions can be approved'));
        }

        $opinion = $this->editorialService->approve(
            $opinion,
            Auth::user(),
            $request->input('note'),
        );

        return $this->successResponse(__('Opinion Approved'), $opinion);
    }

    public function reject(Request $request, Opinion $opinion)
    {
        Gate::authorize('reject', $opinion);

        if ($opinion->status !== OpinionStatus::Pending) {
            return $this->errorResponse(__('Only pending opinions can be rejected'));
        }

        $request->validate(['reason' => 'required|string|max:1000']);

        $opinion = $this->editorialService->reject(
            $opinion,
            Auth::user(),
            $request->input('reason'),
        );

        return $this->successResponse(__('Opinion Rejected'), $opinion);
    }

    public function requestRevision(Request $request, Opinion $opinion)
    {
        Gate::authorize('reject', $opinion);

        if ($opinion->status !== OpinionStatus::Pending) {
            return $this->errorResponse(__('Revision can only be requested for pending opinions'));
        }

        $request->validate(['note' => 'required|string|max:2000']);

        $opinion = $this->editorialService->requestRevision(
            $opinion,
            Auth::user(),
            $request->input('note'),
        );

        return $this->successResponse(__('Revision has been requested'), $opinion);
    }

    public function publish(Request $request, Opinion $opinion)
    {
        Gate::authorize('publish', $opinion);

        if ($opinion->status !== OpinionStatus::Approved) {
            return $this->errorResponse(__('Only approved opinions can be published'));
        }

        $scheduledFor = null;
        if ($request->filled('scheduled_at')) {
            $scheduledFor = Carbon::parse($request->input('scheduled_at'));
        }

        $isFeatured = $request->boolean('is_featured');
        $isOnHomepage = $request->boolean('is_on_homepage');

        $opinion = $this->editorialService->publish(
            $opinion,
            Auth::user(),
            $scheduledFor,
            $isFeatured,
            $isOnHomepage,
        );

        return $this->successResponse(
            $scheduledFor && $scheduledFor->isFuture()
                ? __('Opinion has been scheduled for publication')
                : __('Opinion Published'),
            $opinion,
        );
    }

    public function unpublish(Request $request, Opinion $opinion)
    {
        Gate::authorize('unpublish', $opinion);

        if ($opinion->status !== OpinionStatus::Published) {
            return $this->errorResponse(__('Only published opinions can be unpublished'));
        }

        $opinion = $this->editorialService->unpublish($opinion, Auth::user());

        return $this->successResponse(__('Opinion has been unpublished'), $opinion);
    }

    public function toggleFeature(Request $request, Opinion $opinion)
    {
        Gate::authorize('toggleFeature', $opinion);

        $opinion = $this->editorialService->toggleFeature($opinion);

        return response()->json([
            'message' => $opinion->is_featured
                ? __('Opinion has been featured')
                : __('Opinion has been unfeatured'),
            'is_featured' => $opinion->is_featured,
        ]);
    }

    public function schedule(Request $request, Opinion $opinion)
    {
        Gate::authorize('schedule', $opinion);

        $request->validate([
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $scheduledAt = $request->filled('scheduled_at')
            ? Carbon::parse($request->input('scheduled_at'))
            : null;

        $opinion = $this->editorialService->updateSchedule($opinion, $scheduledAt);

        return response()->json([
            'success' => true,
            'message' => $scheduledAt
                ? __('Publication time has been scheduled')
                : __('Schedule has been removed'),
            'scheduled_at' => $opinion->scheduled_at,
        ]);
    }

    public function edit(Opinion $opinion)
    {
        Gate::authorize('update', $opinion);

        $opinion->load(['author', 'category']);

        $categories = OpinionCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.opinions.edit', compact('opinion', 'categories'));
    }

    public function update(Request $request, Opinion $opinion)
    {
        Gate::authorize('update', $opinion);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'summary' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:opinion_categories,id'],
        ]);

        $opinion->title = $validated['title'];
        $opinion->content = $validated['content'];
        $opinion->summary = $validated['summary'];
        $opinion->category_id = $validated['category_id'];
        $opinion->save();

        return redirect()->route('admin.opinions.review', $opinion)
            ->with('success', __('Opinion has been updated.'));
    }

    public function destroy(Opinion $opinion)
    {
        Gate::authorize('delete', $opinion);

        $opinion->delete();

        return redirect()->route('admin.opinions')
            ->with('success', __('Opinion has been deleted.'));
    }

    protected function successResponse(string $message, Opinion $opinion)
    {
        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'opinion' => $opinion->load(['author', 'category', 'statusHistories', 'moderationNotes']),
            ]);
        }

        return redirect()->route('admin.opinions.review', $opinion)
            ->with('success', $message);
    }

    protected function errorResponse(string $message)
    {
        if (request()->wantsJson()) {
            return response()->json(['success' => false, 'message' => $message], 422);
        }

        return back()->withErrors(['error' => $message]);
    }
}
