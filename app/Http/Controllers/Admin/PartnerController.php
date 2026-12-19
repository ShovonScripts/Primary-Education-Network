<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Partner\StorePartnerRequest;
use App\Http\Requests\Partner\UpdatePartnerRequest;
use App\Models\Partner;
use App\Services\PartnerService;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function __construct(
        protected PartnerService $partnerService,
    ) {}

    public function index(Request $request)
    {
        $query = Partner::with('creator:id,name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('url', 'like', "%{$search}%");
            });
        }

        $partners = $query->ordered()->paginate(20)->withQueryString();

        $stats = [
            'total' => Partner::count(),
            'active' => Partner::where('is_active', true)->count(),
            'inactive' => Partner::where('is_active', false)->count(),
        ];

        return view('admin.partners.index', compact('partners', 'stats'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(StorePartnerRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $this->partnerService->create($request->user(), $data);

        return redirect()->route('admin.partners')
            ->with('success', __('Partner created successfully.'));
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $this->partnerService->update($partner, $data);

        return redirect()->route('admin.partners')
            ->with('success', __('Partner updated successfully.'));
    }

    public function destroy(Request $request, Partner $partner)
    {
        $this->partnerService->delete($partner);

        if ($request->wantsJson()) {
            return response()->json(['message' => __('Partner deleted successfully.')]);
        }

        return redirect()->route('admin.partners')
            ->with('success', __('Partner deleted successfully.'));
    }

    public function toggleActive(Request $request, Partner $partner)
    {
        $partner->update(['is_active' => ! $partner->is_active]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $partner->fresh()->is_active,
                'message' => $partner->is_active ? __('Partner activated.') : __('Partner deactivated.'),
            ]);
        }

        return back()->with('success',
            $partner->is_active ? __('Partner activated.') : __('Partner deactivated.')
        );
    }
}
