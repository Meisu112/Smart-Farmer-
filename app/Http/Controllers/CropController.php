<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCropRequest;
use App\Http\Requests\UpdateCropRequest;
use App\Models\Crop;
use App\Models\CropType;
use App\Models\Farm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CropController extends Controller
{
    /**
     * Display farmer's crops.
     */
    public function index(Request $request): View
    {
        $crops = Crop::query()
            ->with(['farm', 'cropType'])
            ->whereHas('farm', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->paginate(10);

        return view('crops.index', compact('crops'));
    }

    /**
     * Show create form.
     */
    public function create(Request $request): View
    {
        $farms = $request->user()
            ->farms()
            ->orderBy('farm_name')
            ->get();

        $cropTypes = CropType::query()
            ->where('is_active', true)
            ->orderBy('name_mm')
            ->get();

        return view('crops.create', compact('farms', 'cropTypes'));
    }

    /**
     * Store a new crop.
     */
    public function store(StoreCropRequest $request): RedirectResponse
    {
        $farm = $request->user()
            ->farms()
            ->findOrFail($request->validated('farm_id'));

        $farm->crops()->create($request->validated());

        return redirect()
            ->route('farmer.crops.index')
            ->with('success', 'Crop ကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');
    }

    /**
     * Show edit form.
     */
    public function edit(Request $request, Crop $crop): View
    {
        $this->ensureCropOwner($request, $crop);

        $farms = $request->user()
            ->farms()
            ->orderBy('farm_name')
            ->get();

        $cropTypes = CropType::query()
            ->where('is_active', true)
            ->orderBy('name_mm')
            ->get();

        return view('crops.edit', compact('crop', 'farms', 'cropTypes'));
    }

    /**
     * Update crop.
     */
    public function update(
        UpdateCropRequest $request,
        Crop $crop
    ): RedirectResponse {
        $farm = $request->user()
            ->farms()
            ->findOrFail($request->validated('farm_id'));

        $crop->update([
            ...$request->validated(),
            'farm_id' => $farm->id,
        ]);

        return redirect()
            ->route('farmer.crops.index')
            ->with('success', 'Crop ကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Delete crop.
     */
    public function destroy(Request $request, Crop $crop): RedirectResponse
    {
        $this->ensureCropOwner($request, $crop);

        $crop->delete();

        return redirect()
            ->route('farmer.crops.index')
            ->with('success', 'Crop ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။');
    }

    /**
     * Ensure the crop belongs to the logged-in farmer.
     */
    private function ensureCropOwner(Request $request, Crop $crop): void
    {
        abort_unless(
            $crop->farm()
                ->where('user_id', $request->user()->id)
                ->exists(),
            403
        );
    }
}
