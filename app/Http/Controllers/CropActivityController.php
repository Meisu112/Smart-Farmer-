<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCropActivityRequest;
use App\Http\Requests\UpdateCropActivityRequest;
use App\Models\Crop;
use App\Models\CropActivity;
use App\Models\CropActivityTemplate;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CropActivityController extends Controller
{
    /**
     * သီးနှံတစ်ခု၏ Activity မှတ်တမ်းများ
     */
    public function index(Request $request, Crop $crop): View
    {
        $this->ensureCropOwner($request, $crop);

        $crop->load(['farm', 'cropType']);

        $activities = $crop->cropActivities()
            ->latest('start_date')
            ->paginate(10);

        return view('crop-activities.index', compact(
            'crop',
            'activities'
        ));
    }

    /**
     * Activity အသစ်ထည့်ရန် Form
     */
    public function create(Request $request, Crop $crop): View
    {
        $this->ensureCropOwner($request, $crop);

        $crop->load('cropType', 'farm');

        $templates = CropActivityTemplate::query()
            ->with([
                'stepTemplates' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('sort_order');
                },
            ])
            ->where('crop_type_id', $crop->crop_type_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('crop-activities.create', compact(
            'crop',
            'templates'
        ));
    }

    /**
     * Activity, Steps နှင့် Costs များကို သိမ်းဆည်းခြင်း
     */
    public function store(StoreCropActivityRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $crop = $request->user()
            ->farms()
            ->whereHas('crops', function ($query) use ($validated) {
                $query->where('crops.id', $validated['crop_id']);
            })
            ->firstOrFail()
            ->crops()
            ->findOrFail($validated['crop_id']);

        // Template သည် သက်ဆိုင်ရာ Crop Type ဖြစ်ကြောင်း စစ်ဆေးခြင်း
        if (! empty($validated['crop_activity_template_id'])) {
            $templateExists = CropActivityTemplate::query()
                ->whereKey($validated['crop_activity_template_id'])
                ->where('crop_type_id', $crop->crop_type_id)
                ->where('is_active', true)
                ->exists();

            if (! $templateExists) {
                throw ValidationException::withMessages([
                    'crop_activity_template_id' =>
                        'ရွေးချယ်ထားသော Activity သည် ဤသီးနှံအတွက် မဟုတ်ပါ။',
                ]);
            }
        }

        DB::transaction(function () use ($crop, $validated) {

            // 1. Main Activity
            $activity = $crop->cropActivities()->create([
                'crop_activity_template_id' =>
                    $validated['crop_activity_template_id'] ?? null,

                'activity_type' => $validated['activity_type'],
                'activity_name' => $validated['activity_name'],
                'method' => $validated['method'] ?? null,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,

                // Legacy fields - ရှိပြီးသား Data များအတွက်
                'material_name' => $validated['material_name'] ?? null,
                'quantity' => $validated['quantity'] ?? null,
                'unit' => $validated['unit'] ?? null,
                'cost' => $validated['cost'] ?? 0,

                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // 2. Activity Steps
            foreach ($validated['steps'] ?? [] as $stepData) {

                $startDate = Carbon::parse($stepData['start_date']);

                $durationDays = (int) $stepData['duration_days'];

                // End date = Start date + Duration - 1
                $endDate = $startDate
                    ->copy()
                    ->addDays($durationDays - 1)
                    ->toDateString();

                $activity->steps()->create([
                    'step_name' => $stepData['step_name'],
                    'method' => $stepData['method'] ?? null,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate,
                    'description' => $stepData['description'] ?? null,
                    'notes' => $stepData['notes'] ?? null,
                ]);
            }

            // 3. Costs belonging to the whole Activity
            foreach ($validated['costs'] ?? [] as $costData) {
                $activity->costs()->create([
                    'crop_activity_step_id' => null,
                    'cost_category' => $costData['cost_category'],
                    'item_name' => $costData['item_name'] ?? null,
                    'quantity' => $costData['quantity'] ?? null,
                    'unit' => $costData['unit'] ?? null,
                    'unit_price' => $costData['unit_price'] ?? null,
                    'amount' => $costData['amount'],
                    'notes' => $costData['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('farmer.crops.activities.index', $crop)
            ->with('success', 'လုပ်ငန်းမှတ်တမ်းကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။');
    }

    /**
     * Activity ပြင်ဆင်ရန် Form
     */
    public function edit(
        Request $request,
        CropActivity $cropActivity
    ): View {
        $this->ensureActivityOwner($request, $cropActivity);

        $cropActivity->load('crop.cropType', 'crop.farm');

        $crop = $cropActivity->crop;

        $templates = CropActivityTemplate::query()
            ->where('crop_type_id', $crop->crop_type_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('crop-activities.edit', compact(
            'crop',
            'cropActivity',
            'templates'
        ));
    }

    /**
     * Activity ပြင်ဆင်သိမ်းဆည်းခြင်း
     */
    public function update(
        UpdateCropActivityRequest $request,
        CropActivity $cropActivity
    ): RedirectResponse {
        $this->ensureActivityOwner($request, $cropActivity);

        $cropActivity->update($request->validated());

        return redirect()
            ->route('farmer.crops.activities.index', $cropActivity->crop_id)
            ->with('success', 'လုပ်ငန်းမှတ်တမ်းကို အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    /**
     * Activity ဖျက်ခြင်း
     */
    public function destroy(
        Request $request,
        CropActivity $cropActivity
    ): RedirectResponse {
        $this->ensureActivityOwner($request, $cropActivity);

        $cropId = $cropActivity->crop_id;

        $cropActivity->delete();

        return redirect()
            ->route('farmer.crops.activities.index', $cropId)
            ->with('success', 'လုပ်ငန်းမှတ်တမ်းကို ဖျက်ပြီးပါပြီ။');
    }

    /**
     * Crop ပိုင်ရှင်ဟုတ်၊ မဟုတ် စစ်ဆေးခြင်း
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

    /**
     * Activity ပိုင်ရှင်ဟုတ်၊ မဟုတ် စစ်ဆေးခြင်း
     */
    private function ensureActivityOwner(
        Request $request,
        CropActivity $cropActivity
    ): void {
        abort_unless(
            $cropActivity->crop()
                ->whereHas('farm', function ($query) use ($request) {
                    $query->where('user_id', $request->user()->id);
                })
                ->exists(),
            403
        );
    }
}
