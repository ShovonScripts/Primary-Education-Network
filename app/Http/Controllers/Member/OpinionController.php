<?php

namespace App\Http\Controllers\Member;

use App\Enums\OpinionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Opinion\StoreOpinionRequest;
use App\Http\Requests\Opinion\SubmitOpinionRequest;
use App\Http\Requests\Opinion\UpdateOpinionRequest;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Services\OpinionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class OpinionController extends Controller
{
    public function __construct(
        private OpinionService $opinionService,
    ) {}

    public function index()
    {
        $user = Auth::user();
        $opinions = $user->opinions()
            ->with('category')
            ->latest()
            ->paginate(20);

        if (request()->wantsJson()) {
            return response()->json($opinions);
        }

        return view('member.opinions.index', [
            'opinions' => $opinions,
            'categories' => OpinionCategory::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        $categories = OpinionCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('member.opinions.create', compact('categories'));
    }

    public function store(StoreOpinionRequest $request)
    {
        $user = Auth::user();

        Gate::authorize('create', Opinion::class);

        $opinion = $this->opinionService->createDraft($user, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => __('Draft has been saved'),
                'opinion' => $opinion->load('category'),
            ], 201);
        }

        return redirect()->route('member.opinions.edit', $opinion)
            ->with('success', __('Draft has been saved'));
    }

    public function edit(Opinion $opinion)
    {
        Gate::authorize('update', $opinion);

        $categories = OpinionCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $opinion->load('category');

        return view('member.opinions.edit', compact('opinion', 'categories'));
    }

    public function update(UpdateOpinionRequest $request, Opinion $opinion)
    {
        Gate::authorize('update', $opinion);

        $opinion = $this->opinionService->updateDraft($opinion, $request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'message' => __('Draft has been saved'),
                'opinion' => $opinion->load('category'),
            ]);
        }

        return redirect()->route('member.opinions.edit', $opinion)
            ->with('success', __('Draft has been saved'));
    }

    public function preview(Opinion $opinion)
    {
        Gate::authorize('view', $opinion);

        $opinion->load(['author', 'category']);

        return view('member.opinions.preview', compact('opinion'));
    }

    public function submitForReview(SubmitOpinionRequest $request, Opinion $opinion)
    {
        Gate::authorize('update', $opinion);

        if ($opinion->status !== OpinionStatus::Draft) {
            return $request->wantsJson()
                ? response()->json(['message' => __('Only draft opinions can be submitted')], 422)
                : back()->withErrors(['status' => __('Only draft opinions can be submitted')]);
        }

        $opinion = $this->opinionService->submitForReview(
            $opinion,
            Auth::user(),
            $request->input('note'),
        );

        if ($request->wantsJson()) {
            return response()->json([
                'message' => __('Opinion has been submitted for review'),
                'opinion' => $opinion->load('category'),
            ]);
        }

        return redirect()->route('member.opinions')
            ->with('success', __('Opinion has been submitted for review'));
    }
}
