<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Services\ResourceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResourceController extends Controller
{
    public function __construct(
        protected ResourceService $resourceService,
    ) {}

    public function index()
    {
        $downloads = ResourceDownload::where('user_id', auth()->id())
            ->with('resource:id,title,slug,resource_type,file,file_url')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $recentResources = Resource::published()
            ->with(['category:id,name,slug'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('member.resources.index', compact('downloads', 'recentResources'));
    }

    public function download(Request $request, Resource $resource)
    {
        Gate::authorize('download', $resource);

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
