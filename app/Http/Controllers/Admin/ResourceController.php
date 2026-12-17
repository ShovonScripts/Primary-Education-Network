<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Resource\StoreResourceRequest;
use App\Http\Requests\Resource\UpdateResourceRequest;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Services\ResourceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResourceController extends Controller
{
    public function __construct(
        protected ResourceService $resourceService,
    ) {}

    public function index(Request $request)
    {
        $query = Resource::with('category:id,name', 'uploader:id,name');

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        if ($request->filled('category_id')) {
            $query->byCategory($request->category_id);
        }

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $resources = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total' => Resource::count(),
            'published' => Resource::where('is_published', true)->count(),
            'draft' => Resource::where('is_published', false)->count(),
            'totalDownloads' => Resource::sum('download_count'),
        ];

        $categories = ResourceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.resources.index', compact('resources', 'stats', 'categories'));
    }

    public function review(Resource $resource)
    {
        $resource->load(['category', 'uploader:id,name,email']);

        $downloadStats = [
            'total' => $resource->downloads()->count(),
            'recent' => $resource->downloads()
                ->when(auth()->check(), fn ($q) => $q->with('user:id,name'))
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('admin.resources.review', compact('resource', 'downloadStats'));
    }

    public function create()
    {
        $categories = ResourceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.resources.create', compact('categories'));
    }

    public function store(StoreResourceRequest $request)
    {
        $resource = $this->resourceService->upload(
            $request->user(),
            array_merge($request->validated(), [
                'tags' => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
                'is_featured' => $request->boolean('is_featured'),
                'is_published' => $request->boolean('is_published'),
            ]),
            $request
        );

        return redirect()->route('admin.resources.review', $resource)
            ->with('success', __('Resource has been uploaded!'));
    }

    public function edit(Resource $resource)
    {
        Gate::authorize('update', $resource);
        $categories = ResourceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.resources.edit', compact('resource', 'categories'));
    }

    public function update(UpdateResourceRequest $request, Resource $resource)
    {
        Gate::authorize('update', $resource);

        $this->resourceService->update($resource, array_merge($request->validated(), [
            'tags' => $request->tags ? array_map('trim', explode(',', $request->tags)) : null,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]), $request);

        return redirect()->route('admin.resources.review', $resource)
            ->with('success', __('Resource has been updated!'));
    }

    public function destroy(Request $request, Resource $resource)
    {
        Gate::authorize('delete', $resource);

        $resource->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Resource has been deleted!')]);
        }

        return redirect()->route('admin.resources')
            ->with('success', __('Resource has been deleted!'));
    }

    public function publish(Request $request, Resource $resource)
    {
        Gate::authorize('publish', $resource);

        $this->resourceService->publish($resource, $request->user());

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Resource has been published!')]);
        }

        return redirect()->route('admin.resources.review', $resource)
            ->with('success', __('Resource has been published!'));
    }

    public function unpublish(Request $request, Resource $resource)
    {
        Gate::authorize('publish', $resource);

        $this->resourceService->unpublish($resource);

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Resource has been unpublished!')]);
        }

        return redirect()->route('admin.resources.review', $resource)
            ->with('success', __('Resource has been unpublished!'));
    }

    public function toggleFeature(Request $request, Resource $resource)
    {
        Gate::authorize('toggleFeature', $resource);

        $resource = $this->resourceService->toggleFeature($resource);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $resource->is_featured ? __('Resource has been featured!') : __('Resource has been unfeatured!'),
                'is_featured' => $resource->is_featured,
            ]);
        }

        return back()->with('success', $resource->is_featured ? __('Resource has been featured!') : __('Resource has been unfeatured!'));
    }
}
