<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\PageSetting;
use App\Models\Partner;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request, ?PageSetting $pageSetting = null)
    {
        $query = $request->validate(['q' => 'required|string|min:2|max:100'])['q'];

        $opinions = Opinion::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%")
                    ->orWhere('summary', 'like', "%{$query}%");
            })
            ->with(['author:id,name', 'category:id,name'])
            ->orderBy('published_at', 'desc')
            ->limit(10)
            ->get();

        $authors = User::where('name', 'like', "%{$query}%")
            ->whereHas('opinions', fn ($q) => $q->published())
            ->withCount(['opinions' => fn ($q) => $q->published()])
            ->orderByDesc('opinions_count')
            ->limit(5)
            ->get();

        $categories = OpinionCategory::where('name', 'like', "%{$query}%")
            ->where('is_active', true)
            ->withCount(['opinions' => fn ($q) => $q->published()])
            ->limit(5)
            ->get();

        $events = Event::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('location', 'like', "%{$query}%");
            })
            ->withCount(['registrations'])
            ->orderBy('start_date', 'desc')
            ->limit(5)
            ->get();

        $resources = Resource::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('author', 'like', "%{$query}%");
            })
            ->with(['category:id,name,slug'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $teachers = User::where(function ($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
                ->orWhere('school', 'like', "%{$query}%")
                ->orWhere('designation', 'like', "%{$query}%")
                ->orWhere('bio', 'like', "%{$query}%");
        })
            ->where('status', 'active')
            ->limit(5)
            ->get();

        $partners = Partner::active()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('url', 'like', "%{$query}%");
            })
            ->ordered()
            ->limit(5)
            ->get();

        if ($request->wantsJson()) {
            return response()->json(compact('query', 'opinions', 'authors', 'categories', 'events', 'resources', 'teachers', 'partners'));
        }

        return view('public.search', compact('query', 'pageSetting', 'opinions', 'authors', 'categories', 'events', 'resources', 'teachers', 'partners'));
    }
}
