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

        $crop->load(['cropType', 'farm']);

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
    public function store(
        StoreCropActivityRequest $request,
        Crop $crop
    ): RedirectResponse {
        $this->ensureCropOwner($request, $crop);

        $validated = $request->validated();

        $activityNames = [
            'land_preparation' => 'မြေပြင်ဆင်ခြင်း',
            'sowing' => 'မျိုးစေ့ချခြင်း',
            'planting' => 'စိုက်ပျိုးခြင်း',
            'transplanting' => 'ပျိုးပင်ပြောင်းစိုက်ခြင်း',
            'irrigation' => 'ရေပေးခြင်း',
            'fertilizing' => 'မြေဩဇာကျွေးခြင်း',
            'weeding' => 'ပေါင်းမြက်ရှင်းခြင်း',
            'pest_control' => 'ပိုးမွှားကာကွယ်ခြင်း',
            'pruning' => 'ကိုင်းဖြတ်ခြင်း',
            'harvesting' => 'ရိတ်သိမ်းခြင်း',
            'other' => 'အခြားလုပ်ငန်း',
        ];

        $activityType = $validated['activity_type'];

        $activityName = $activityNames[$activityType]
            ?? 'အခြားလုပ်ငန်း';

        $steps = $validated['steps'] ?? [];
        $costs = $validated['costs'] ?? [];

        // Main Activity Start Date
        $startDate = $validated['start_date']
            ?? collect($steps)
                ->pluck('start_date')
                ->filter()
                ->sort()
                ->first()
            ?? now()->toDateString();

        // Step များမှ End Date ရှာခြင်း
        $stepEndDates = collect($steps)->map(function ($step) {
            $start = Carbon::parse($step['start_date']);

            $duration = (int) ($step['duration_days'] ?? 1);

            return $start
                ->addDays(max(0, $duration - 1))
                ->toDateString();
        });

        $endDate = $validated['end_date']
            ?? $stepEndDates->sort()->last();

        // Irrigation setup ကို description ထဲသိမ်းခြင်း
        $description = $validated['description'] ?? null;

        if (
            $activityType === 'irrigation'
            && !empty($validated['irrigation_setup'])
        ) {
            $description = $validated['irrigation_setup'];
        }

        // Step Costs စုစုပေါင်း
        $stepCostTotal = collect($steps)->sum(function ($step) {
            return collect($step['costs'] ?? [])
                ->sum('amount');
        });

        // Activity Costs စုစုပေါင်း
        $activityCostTotal = collect($costs)->sum('amount');

        $totalCost = $stepCostTotal + $activityCostTotal;

        DB::transaction(function () use (
            $crop,
            $validated,
            $activityType,
            $activityName,
            $startDate,
            $endDate,
            $description,
            $steps,
            $costs,
            $totalCost
        ) {
            // 1. Main Activity
            $activity = $crop->cropActivities()->create([
                'crop_activity_template_id' =>
                    $validated['crop_activity_template_id'] ?? null,

                'activity_type' => $activityType,
                'activity_name' => $activityName,
                'method' => $validated['method'] ?? null,
                'start_date' => $startDate,
                'end_date' => $endDate,

                'material_name' => $validated['material_name'] ?? null,
                'quantity' => $validated['quantity'] ?? null,
                'unit' => $validated['unit'] ?? null,

                'cost' => $totalCost,

                'description' => $description,
                'notes' => $validated['notes'] ?? null,
            ]);

            // 2. Activity Steps
            foreach ($steps as $stepData) {
                $start = Carbon::parse($stepData['start_date']);

                $duration = (int) ($stepData['duration_days'] ?? 1);

                $end = $start
                    ->copy()
                    ->addDays(max(0, $duration - 1));

                $step = $activity->steps()->create([
                    'step_name' => $stepData['step_name'],
                    'method' => $stepData['method'] ?? null,
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'description' => $stepData['description'] ?? null,
                    'notes' => $stepData['notes'] ?? null,
                ]);

                // Step တစ်ခုချင်းစီ၏ Costs
                foreach ($stepData['costs'] ?? [] as $costData) {
                    $step->costs()->create([
                        'crop_activity_id' => $activity->id,
                        'cost_category' => $costData['cost_category'],
                        'item_name' => $costData['item_name'] ?? null,
                        'quantity' => $costData['quantity'] ?? null,
                        'unit' => $costData['unit'] ?? null,
                        'unit_price' => $costData['unit_price'] ?? null,
                        'amount' => $costData['amount'],
                        'notes' => $costData['notes'] ?? null,
                    ]);
                }
            }

            // 3. Activity-level Costs
            foreach ($costs as $costData) {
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
            ->with(
                'success',
                'လုပ်ငန်းမှတ်တမ်းကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။'
            );
    }

    /**
     * Activity အသေးစိတ်ကြည့်ရန်
     */
    public function show(
        Request $request,
        Crop $crop,
        CropActivity $cropActivity
    ): View {
        abort_unless(
            $cropActivity->crop_id === $crop->id,
            404
        );

        $this->ensureCropOwner($request, $crop);

        $crop->load(['farm', 'cropType']);

        $cropActivity->load([
            'steps.costs',
            'costs',
        ]);

        return view('crop-activities.show', compact(
            'crop',
            'cropActivity'
        ));
    }

    /**
     * Activity ပြင်ဆင်ရန် Form
     */public function edit(Request $request, Crop $crop, CropActivity $cropActivity): View
{
    $this->ensureCropOwner($request, $crop);

    abort_unless($cropActivity->crop_id === $crop->id, 404);

    $cropActivity->load([
        'crop.cropType',
        'crop.farm',
        'steps.costs',
        'costs',
    ]);

    $templates = CropActivityTemplate::query()
        ->where('crop_type_id', $crop->crop_type_id)
        ->where('is_active', true)
        ->with([
            'stepTemplates' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            },
        ])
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
        Crop $crop,
        CropActivity $cropActivity
    ): RedirectResponse {
        $this->ensureCropOwner($request, $crop);

        abort_unless(
            $cropActivity->crop_id === $crop->id,
            404
        );

        $data = $request->validated();

        $activityNames = [
            'land_preparation' => 'မြေပြင်ဆင်ခြင်း',
            'sowing' => 'မျိုးစေ့ချခြင်း',
            'planting' => 'စိုက်ပျိုးခြင်း',
            'transplanting' => 'ပျိုးပင်ပြောင်းစိုက်ခြင်း',
            'irrigation' => 'ရေပေးခြင်း',
            'fertilizing' => 'မြေဩဇာကျွေးခြင်း',
            'weeding' => 'ပေါင်းမြက်ရှင်းခြင်း',
            'pest_control' => 'ပိုးမွှားကာကွယ်ခြင်း',
            'pruning' => 'ကိုင်းဖြတ်ခြင်း',
            'harvesting' => 'ရိတ်သိမ်းခြင်း',
            'other' => 'အခြားလုပ်ငန်း',
        ];

        DB::transaction(function () use (
            $data,
            $request,
            $cropActivity,
            $activityNames
        ) {
            /*
            |--------------------------------------------------------------------------
            | 1. Update Main Activity
            |--------------------------------------------------------------------------
            */

            $activityData = collect($data)->only([
                'crop_activity_template_id',
                'activity_type',
                'method',
                'start_date',
                'end_date',
                'material_name',
                'quantity',
                'unit',
                'description',
                'notes',
            ])->all();

            // Activity အမည်ကို Activity Type အလိုက် သတ်မှတ်ခြင်း
            if (isset($data['activity_type'])) {
                $activityData['activity_name'] =
                    $activityNames[$data['activity_type']]
                    ?? 'အခြားလုပ်ငန်း';
            }

            // Irrigation setup ကို description ထဲသိမ်းထားခြင်း
            if (
                ($data['activity_type'] ?? $cropActivity->activity_type)
                    === 'irrigation'
                && $request->filled('irrigation_setup')
            ) {
                $activityData['description'] =
                    $request->input('irrigation_setup');
            }

            /*
             * Steps ပါလာလျှင် Activity ရဲ့ စတင်ရက်နှင့်
             * ပြီးဆုံးရက်ကို Steps များအပေါ် အခြေခံပြီး သတ်မှတ်မည်။
             */
            if (array_key_exists('steps', $data)) {
                $stepDates = collect($data['steps'] ?? [])
                    ->filter(fn ($step) => !empty($step['start_date']));

                if ($stepDates->isNotEmpty()) {
                    $startDates = $stepDates
                        ->pluck('start_date')
                        ->filter()
                        ->sort()
                        ->values();

                    $endDates = $stepDates->map(function ($step) {
                        if (!empty($step['duration_days'])) {
                            return Carbon::parse($step['start_date'])
                                ->addDays(
                                    max(0, (int) $step['duration_days'] - 1)
                                )
                                ->toDateString();
                        }

                        return $step['end_date'] ?? $step['start_date'];
                    })->filter()->sort()->values();

                    if ($startDates->isNotEmpty()) {
                        $activityData['start_date'] = $startDates->first();
                    }

                    if ($endDates->isNotEmpty()) {
                        $activityData['end_date'] = $endDates->last();
                    }
                }
            }

            $cropActivity->update($activityData);

            /*
            |--------------------------------------------------------------------------
            | 2. Synchronize Steps
            |--------------------------------------------------------------------------
            */

            if (array_key_exists('steps', $data)) {
                $keptStepIds = [];

                foreach ($data['steps'] ?? [] as $stepData) {
                    $stepId = $stepData['id'] ?? null;

                    $stepAttributes = collect($stepData)
                        ->only([
                            'step_name',
                            'method',
                            'start_date',
                            'description',
                            'notes',
                        ])
                        ->all();

                    // Duration အပေါ်မူတည်ပြီး End Date တွက်ခြင်း
                    if (!empty($stepData['start_date'])) {
                        $start = Carbon::parse($stepData['start_date']);

                        $duration = (int) (
                            $stepData['duration_days'] ?? 1
                        );

                        $stepAttributes['end_date'] = $start
                            ->copy()
                            ->addDays(max(0, $duration - 1))
                            ->toDateString();
                    } else {
                        $stepAttributes['end_date'] =
                            $stepData['end_date'] ?? null;
                    }

                    if ($stepId) {
                        // Existing Step Update
                        $step = $cropActivity->steps()
                            ->whereKey($stepId)
                            ->firstOrFail();

                        $step->update($stepAttributes);
                    } else {
                        // New Step Create
                        $step = $cropActivity->steps()
                            ->create($stepAttributes);
                    }

                    $keptStepIds[] = $step->id;

                    /*
                    |--------------------------------------------------------------------------
                    | 3. Synchronize Step Costs
                    |--------------------------------------------------------------------------
                    */

                    if (array_key_exists('costs', $stepData)) {
                        $keptStepCostIds = [];

                        foreach ($stepData['costs'] ?? [] as $costData) {
                            $costId = $costData['id'] ?? null;

                            $costAttributes = collect($costData)
                                ->only([
                                    'cost_category',
                                    'item_name',
                                    'quantity',
                                    'unit',
                                    'unit_price',
                                    'amount',
                                    'notes',
                                ])
                                ->all();

                            if ($costId) {
                                $stepCost = $step->costs()
                                    ->whereKey($costId)
                                    ->firstOrFail();

                                $stepCost->update($costAttributes);
                            } else {
                                $stepCost = $step->costs()->create(
                                    array_merge(
                                        $costAttributes,
                                        [
                                            'crop_activity_id' =>
                                                $cropActivity->id,
                                        ]
                                    )
                                );
                            }

                            $keptStepCostIds[] = $stepCost->id;
                        }

                        // ဖယ်ရှားထားသော Step Costs များကို Soft Delete
                        $step->costs()
                            ->whereNotIn('id', $keptStepCostIds)
                            ->delete();
                    }
                }

                // ဖယ်ရှားထားသော Steps များကို Soft Delete
                $removedSteps = $cropActivity->steps()
                    ->whereNotIn('id', $keptStepIds)
                    ->get();

                foreach ($removedSteps as $removedStep) {
                    $removedStep->costs()->delete();

                    $removedStep->delete();
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Synchronize Activity-level Costs
            |--------------------------------------------------------------------------
            */

            if (array_key_exists('costs', $data)) {
                $keptActivityCostIds = [];

                foreach ($data['costs'] ?? [] as $costData) {
                    $costId = $costData['id'] ?? null;

                    $costAttributes = collect($costData)
                        ->only([
                            'cost_category',
                            'item_name',
                            'quantity',
                            'unit',
                            'unit_price',
                            'amount',
                            'notes',
                        ])
                        ->all();

                    if ($costId) {
                        $activityCost = $cropActivity->costs()
                            ->whereNull('crop_activity_step_id')
                            ->whereKey($costId)
                            ->firstOrFail();

                        $activityCost->update($costAttributes);
                    } else {
                        $activityCost = $cropActivity->costs()->create(
                            array_merge(
                                $costAttributes,
                                [
                                    'crop_activity_step_id' => null,
                                ]
                            )
                        );
                    }

                    $keptActivityCostIds[] = $activityCost->id;
                }

                // ဖယ်ရှားထားသော Activity Costs များကို Soft Delete
                $cropActivity->costs()
                    ->whereNull('crop_activity_step_id')
                    ->whereNotIn('id', $keptActivityCostIds)
                    ->delete();
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Recalculate Total Cost
            |--------------------------------------------------------------------------
            */

            /*
             * CropActivityCost relation သည် crop_activity_id ဖြင့်
             * Activity-level နှင့် Step-level Costs နှစ်မျိုးလုံးကို
             * ရယူထားသောကြောင့် တစ်ခါတည်း ပေါင်းနိုင်သည်။
             */
            $totalCost = $cropActivity->costs()->sum('amount');

            $cropActivity->update([
                'cost' => $totalCost,
            ]);
        });

        return redirect()
            ->route('farmer.crops.activities.index', $crop)
            ->with(
                'success',
                'လုပ်ငန်းမှတ်တမ်းကို ပြင်ဆင်ပြီးပါပြီ။'
            );
    }

    /**
     * Activity ဖျက်ခြင်း
     */
    public function destroy(
        Request $request,
        Crop $crop,
        CropActivity $cropActivity
    ): RedirectResponse {
        $this->ensureCropOwner($request, $crop);

        abort_unless(
            $cropActivity->crop_id === $crop->id,
            404
        );

        $cropActivity->delete();

        return redirect()
            ->route('farmer.crops.activities.index', $crop)
            ->with(
                'success',
                'လုပ်ငန်းမှတ်တမ်းကို ဖျက်ပြီးပါပြီ။'
            );
    }

    /**
     * Crop ပိုင်ရှင်ဟုတ်၊ မဟုတ် စစ်ဆေးခြင်း
     */
    private function ensureCropOwner(
        Request $request,
        Crop $crop
    ): void {
        abort_unless(
            $crop->farm()
                ->where('user_id', $request->user()->id)
                ->exists()
            && $request->user()->isFarmer(),
            403
        );
    }
}
