<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Services\PublicResourceService;
use App\Services\ResourceService;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function __construct(
        protected PublicResourceService $publicService,
        protected ResourceService $resourceService,
    ) {}

    public function index(Request $request)
    {
        $categoryId = $request->get('category_id');
        $type = $request->get('type');
        $search = $request->get('search');

        $resources = $this->publicService->getPublishedResources(12, $categoryId, $type, $search);
        $featured = $this->publicService->getFeaturedResources();
        $popular = $this->publicService->getPopularResources();
        $categories = $this->publicService->getCategoriesWithCounts();
        $stats = $this->publicService->getStats();

        if ($request->wantsJson()) {
            return response()->json(compact('resources', 'featured', 'popular', 'categories', 'stats'));
        }

        return view('public.resources.index', compact('resources', 'featured', 'popular', 'categories', 'stats', 'categoryId', 'type', 'search'));
    }

    public function show(Resource $resource)
    {
        abort_unless($resource->is_published, 404);

        $resource->load(['category:id,name,slug', 'uploader:id,name']);

        $related = Resource::published()
            ->when($resource->category_id, fn ($q) => $q->where('category_id', $resource->category_id))
            ->where('id', '!=', $resource->id)
            ->with(['category:id,name,slug'])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        if (request()->wantsJson()) {
            return response()->json(compact('resource', 'related'));
        }

        return view('public.resources.show', compact('resource', 'related'));
    }

    public function download(Request $request, Resource $resource)
    {
        abort_unless($resource->is_published, 404);

        $this->resourceService->recordDownload(
            $resource,
            $request->user(),
            $request->ip()
        );

        if ($resource->resource_type === \App\Enums\ResourceType::Video) {
            if (!$resource->file_url) {
                abort(404, __('File not found'));
            }

            return redirect()->away($resource->file_url);
        }

        if (!$resource->file || !\Illuminate\Support\Facades\Storage::disk('public')->exists($resource->file)) {
            abort(404, __('File not found'));
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($resource->file, $resource->title . '.' . $resource->resource_type->value);
    }
}
