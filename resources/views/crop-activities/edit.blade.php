
@extends('layouts.app')

@section('content')
@php
    $activityType = old('activity_type', $cropActivity->activity_type);

    // Existing steps with duration calculated from start_date and end_date
    $existingSteps = $cropActivity->steps->map(function ($step) {
        $start = $step->start_date
            ? \Carbon\Carbon::parse($step->start_date)
            : now();

        $end = $step->end_date
            ? \Carbon\Carbon::parse($step->end_date)
            : $start->copy();

        return [
            'id' => $step->id,
            'step_name' => $step->step_name,
            'method' => $step->method,
            'start_date' => $start->format('Y-m-d'),
            'duration_days' => max(1, $start->diffInDays($end) + 1),
            'end_date' => $end->format('Y-m-d'),
            'description' => $step->description,
            'notes' => $step->notes,
            'costs' => $step->costs->map(fn ($cost) => [
                'id' => $cost->id,
                'cost_category' => $cost->cost_category,
                'item_name' => $cost->item_name,
                'quantity' => $cost->quantity,
                'unit' => $cost->unit,
                'unit_price' => $cost->unit_price,
                'amount' => $cost->amount,
                'notes' => $cost->notes,
            ])->values(),
        ];
    })->values();

    // Activity-level costs only
    $existingCosts = $cropActivity->costs
        ->whereNull('crop_activity_step_id')
        ->map(fn ($cost) => [
            'id' => $cost->id,
            'cost_category' => $cost->cost_category,
            'item_name' => $cost->item_name,
            'quantity' => $cost->quantity,
            'unit' => $cost->unit,
            'unit_price' => $cost->unit_price,
            'amount' => $cost->amount,
            'notes' => $cost->notes,
        ])
        ->values();

    $irrigationSetup = $cropActivity->description
        ?: 'ရေပိုက်ဆင်ခြင်း သို့မဟုတ် ရေမြောင်းလုပ်ခြင်း';
@endphp

<div class="space-y-5 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                လုပ်ငန်းမှတ်တမ်း ပြင်ဆင်ရန်
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ $crop->cropType->name_mm ?: $crop->cropType->name }}
                — {{ $crop->farm->farm_name }}
            </p>
        </div>

        <x-ui.button
            as="a"
            href="{{ route('farmer.crops.activities.index', $crop) }}"
            variant="outline"
            size="sm"
        >
            နောက်သို့
        </x-ui.button>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950/30 dark:text-red-400">
            <p class="mb-2 font-semibold">
                အချက်အလက်များကို ပြန်စစ်ဆေးပါ။
            </p>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        id="activity_edit_form"
        action="{{ route('farmer.crops.activities.update', [$crop, $cropActivity]) }}"
        method="POST"
        class="space-y-5"
    >
        @csrf
        @method('PUT')

        <input
            type="hidden"
            name="activity_name"
            id="activity_name"
            value="{{ old('activity_name', $cropActivity->activity_name) }}"
        >

        <input
            type="hidden"
            name="start_date"
            id="activity_start_date"
            value="{{ old('start_date', optional($cropActivity->start_date)->format('Y-m-d')) }}"
        >

        {{-- MAIN ACTIVITY --}}
        <x-ui.card>
            <x-ui.card.title>
                လုပ်ငန်းအချက်အလက်
            </x-ui.card.title>

            <x-ui.card.content>
                <x-ui.field>
                    <x-ui.field.label>
                        လုပ်ငန်းအမျိုးအစား
                    </x-ui.field.label>

                    <select
                        id="activity_type"
                        name="activity_type"
                        required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm text-gray-800 shadow-theme-xs outline-hidden focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">လုပ်ငန်းအမျိုးအစားရွေးပါ</option>

                        @php
                            $types = [
                                'land_preparation' => 'မြေပြင်ဆင်ခြင်း',
                                'planting' => 'စိုက်ပျိုးခြင်း',
                                'sowing' => 'မျိုးစေ့ချခြင်း',
                                'transplanting' => 'ပျိုးပင်ပြောင်းစိုက်ခြင်း',
                                'fertilizing' => 'မြေဩဇာကျွေးခြင်း',
                                'irrigation' => 'ရေပေးခြင်း',
                                'weeding' => 'ပေါင်းရှင်းခြင်း',
                                'pest_control' => 'ပိုးမွှားကာကွယ်ခြင်း',
                                'pruning' => 'ကိုင်းဖြတ်ခြင်း',
                                'harvesting' => 'ရိတ်သိမ်းခြင်း',
                                'other' => 'အခြား',
                            ];
                        @endphp

                        @foreach ($types as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected($activityType === $value)
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>
            </x-ui.card.content>
        </x-ui.card>

        {{-- COMMON STEPS --}}
        <section id="common_steps_section" class="hidden">
            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <x-ui.card.title>
                            လုပ်ငန်းအဆင့်များ
                        </x-ui.card.title>

                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            လုပ်ငန်းအဆင့်တစ်ခုချင်းစီ၏ စတင်ရက်နှင့် ကြာချိန်ကို ထည့်ပါ။
                        </p>
                    </div>

                    <x-ui.button
                        type="button"
                        id="add_step_button"
                        size="sm"
                    >
                        + အဆင့်ထည့်ရန်
                    </x-ui.button>
                </div>

                <x-ui.card.content>
                    <div id="steps_container" class="space-y-3"></div>

                    <p id="empty_steps" class="py-6 text-center text-sm text-gray-400">
                        လုပ်ငန်းအဆင့် မရှိသေးပါ။
                    </p>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- TRANSPLANTING --}}
        <section id="transplanting_section" class="hidden">
            <x-ui.card>
                <x-ui.card.title>
                    ပျိုးပင်ပြောင်းစိုက်ခြင်း
                </x-ui.card.title>

                <x-ui.card.content>
                    <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                        လုပ်ဆောင်ခဲ့သော အဆင့်များကို ရက်စွဲနှင့်တကွ ဖြည့်ပါ။
                    </p>

                    <div id="transplanting_steps" class="space-y-3"></div>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- IRRIGATION --}}
        <section id="irrigation_section" class="hidden">
            <x-ui.card>
                <x-ui.card.title>
                    ရေပေးခြင်း
                </x-ui.card.title>

                <x-ui.card.content class="space-y-5">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            ရေပေးရန် ပြင်ဆင်မှု
                        </label>

                        <input
                            type="text"
                            name="irrigation_setup"
                            id="irrigation_setup"
                            value="{{ old('irrigation_setup', $irrigationSetup) }}"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                                ရေပေးသည့်အကြိမ်များ
                            </h3>

                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                ရေပေးသည့်နေ့နှင့် ဆီဖိုးကို တစ်ကြိမ်ချင်းစီ ထည့်ပါ။
                            </p>
                        </div>

                        <x-ui.button
                            type="button"
                            id="add_irrigation_button"
                            size="sm"
                        >
                            + အကြိမ်ထည့်ရန်
                        </x-ui.button>
                    </div>

                    <div id="irrigation_container" class="space-y-3"></div>

                    <p id="empty_irrigation" class="py-4 text-center text-sm text-gray-400">
                        ရေပေးသည့်အကြိမ် မထည့်ရသေးပါ။
                    </p>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- FERTILIZER --}}
        <section id="fertilizer_section" class="hidden">
            <x-ui.card>
                <x-ui.card.title>
                    မြေဩဇာကျွေးခြင်း
                </x-ui.card.title>

                <x-ui.card.content>
                    <div id="fertilizer_costs" class="space-y-3"></div>

                    <x-ui.button
                        type="button"
                        id="add_fertilizer_button"
                        size="sm"
                        variant="outline"
                        class="mt-4"
                    >
                        + မြေဩဇာထပ်ထည့်ရန်
                    </x-ui.button>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- WEEDING --}}
        <section id="weeding_section" class="hidden">
            <x-ui.card>
                <x-ui.card.title>
                    ပေါင်းရှင်းခြင်း
                </x-ui.card.title>

                <x-ui.card.content class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            ပေါင်းရှင်းသည့်နည်းလမ်း
                        </label>

                        <select
                            name="method"
                            id="weeding_method"
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                            <option value="manual">
                                လက်ဖြင့်ပေါင်းရှင်းခြင်း
                            </option>

                            <option value="chemical">
                                ပေါင်းသတ်ဆေးဖြန်းခြင်း
                            </option>
                        </select>
                    </div>

                    {{-- Manual --}}
                    <div id="weeding_manual_fields">
                        <div id="weeding_manual_costs" class="space-y-3"></div>

                        <x-ui.button
                            type="button"
                            id="add_weeding_manual_cost_button"
                            size="sm"
                            variant="outline"
                            class="mt-3"
                        >
                            + လုပ်သားခထည့်ရန်
                        </x-ui.button>
                    </div>

                    {{-- Chemical --}}
                    <div id="weeding_chemical_fields" class="hidden">
                        <div id="weeding_costs" class="space-y-3"></div>

                        <x-ui.button
                            type="button"
                            id="add_weeding_cost_button"
                            size="sm"
                            variant="outline"
                            class="mt-3"
                        >
                            + ဆေးထပ်ထည့်ရန်
                        </x-ui.button>
                    </div>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- PEST CONTROL --}}
        <section id="pest_control_section" class="hidden">
            <x-ui.card>
                <x-ui.card.title>
                    ပိုးမွှားကာကွယ်ခြင်း
                </x-ui.card.title>

                <x-ui.card.content>
                    <div id="pest_costs" class="space-y-3"></div>

                    <x-ui.button
                        type="button"
                        id="add_pest_cost_button"
                        size="sm"
                        variant="outline"
                        class="mt-4"
                    >
                        + ဆေးထပ်ထည့်ရန်
                    </x-ui.button>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- GENERAL COSTS --}}
        <section id="general_costs_section" class="hidden">
            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <x-ui.card.title>
                            ကုန်ကျစရိတ်
                        </x-ui.card.title>

                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            လုပ်ငန်းတစ်ခုလုံးအတွက် ကုန်ကျစရိတ်များ ထည့်ပါ။
                        </p>
                    </div>

                    <x-ui.button
                        type="button"
                        id="add_cost_button"
                        size="sm"
                    >
                        + ကုန်ကျစရိတ်ထည့်ရန်
                    </x-ui.button>
                </div>

                <x-ui.card.content>
                    <div id="costs_container" class="space-y-3"></div>

                    <p id="empty_costs" class="py-5 text-center text-sm text-gray-400">
                        ကုန်ကျစရိတ် မထည့်ရသေးပါ။
                    </p>
                </x-ui.card.content>
            </x-ui.card>
        </section>

        {{-- GRAND TOTAL --}}
        <div class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-900 dark:bg-green-950/30">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-200">
                စုစုပေါင်းကုန်ကျစရိတ်
            </span>

            <span
                id="grand_total"
                class="text-xl font-bold text-green-700 dark:text-green-400"
            >
                0 ကျပ်
            </span>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3">
            <x-ui.button
                as="a"
                href="{{ route('farmer.crops.activities.index', $crop) }}"
                variant="outline"
            >
                မလုပ်တော့ပါ
            </x-ui.button>

            <x-ui.button type="submit">
                ပြင်ဆင်သိမ်းမည်
            </x-ui.button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('activity_type');

    const sections = {
        common: document.getElementById('common_steps_section'),
        transplanting: document.getElementById('transplanting_section'),
        irrigation: document.getElementById('irrigation_section'),
        fertilizer: document.getElementById('fertilizer_section'),
        weeding: document.getElementById('weeding_section'),
        pest: document.getElementById('pest_control_section'),
        generalCosts: document.getElementById('general_costs_section'),
    };

    const activityName = document.getElementById('activity_name');
    const activityStartDate = document.getElementById('activity_start_date');

    const stepsContainer = document.getElementById('steps_container');
    const costsContainer = document.getElementById('costs_container');
    const irrigationContainer = document.getElementById('irrigation_container');

    const emptySteps = document.getElementById('empty_steps');
    const emptyCosts = document.getElementById('empty_costs');
    const emptyIrrigation = document.getElementById('empty_irrigation');

    const grandTotal = document.getElementById('grand_total');

    // Existing database data; old input takes priority after validation errors.
    const existingSteps = @json($existingSteps);
    const existingCosts = @json($existingCosts);

    const oldSteps = @json(old('steps', $existingSteps));
    const oldCosts = @json(old('costs', $existingCosts));

    const oldMethod = @json(old('method', $cropActivity->method ?: 'manual'));

    const oldIrrigationSetup = @json(
        old('irrigation_setup', $irrigationSetup)
    );

    const originalActivityType = @json($cropActivity->activity_type);

    let stepIndex = 0;
    let costIndex = 0;

    const labels = {
        land_preparation: 'မြေပြင်ဆင်ခြင်း',
        planting: 'စိုက်ပျိုးခြင်း',
        sowing: 'မျိုးစေ့ချခြင်း',
        transplanting: 'ပျိုးပင်ပြောင်းစိုက်ခြင်း',
        fertilizing: 'မြေဩဇာကျွေးခြင်း',
        irrigation: 'ရေပေးခြင်း',
        weeding: 'ပေါင်းမြက်ရှင်းခြင်း',
        pest_control: 'ပိုးမွှားကာကွယ်ခြင်း',
        pruning: 'ကိုင်းဖြတ်ခြင်း',
        harvesting: 'ရိတ်သိမ်းခြင်း',
        other: 'အခြား',
    };

    const categories = {
        labor_rent: 'လုပ်သားခ / ငှားရမ်းခ',
        seed: 'မျိုးစေ့ဖိုး',
        fertilizer: 'မြေဩဇာဖိုး',
        pesticide: 'ဆေးဖိုး',
        transport: 'သယ်ယူပို့ဆောင်ခ',
        other: 'အခြား',
    };

    const units = [
        'ယောက်', 'ရက်', 'ကြိမ်', 'အိတ်',
        'ကီလိုဂရမ်', 'ပိဿာ', 'ဂရမ်',
        'လီတာ', 'မီလီလီတာ', 'ဗူး', 'ထုပ်',
    ];

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[char]);
    }

    function initDatePicker(element) {
        if (!element || !window.flatpickr) return null;

        if (element._flatpickr) {
            return element._flatpickr;
        }

        return window.flatpickr(element, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'd/m/Y',
            allowInput: true,
            disableMobile: true,
            locale: {
                firstDayOfWeek: 1,
            },
        });
    }

    function updateHiddenStartDate() {
        const dates = [
            ...document.querySelectorAll('.step-start, .irrigation-date')
        ]
            .map(input => input.value)
            .filter(Boolean)
            .sort();

        activityStartDate.value =
            dates[0] || new Date().toISOString().slice(0, 10);
    }

    function updateTotal() {
        let total = 0;

        document.querySelectorAll('.cost-amount, .irrigation-fuel').forEach(input => {
            if (!input.disabled) {
                total += Number(input.value) || 0;
            }
        });

        grandTotal.textContent =
            new Intl.NumberFormat('en-US').format(total) + ' ကျပ်';
    }

    function calculateCostAmount(row) {
        const quantity = row.querySelector('.cost-quantity');
        const unitPrice = row.querySelector('.cost-unit-price');
        const amount = row.querySelector('.cost-amount');

        if (
            quantity &&
            unitPrice &&
            amount &&
            quantity.value !== '' &&
            unitPrice.value !== ''
        ) {
            amount.value = (
                Number(quantity.value) * Number(unitPrice.value)
            ).toFixed(2);
        }

        updateTotal();
    }

    function unitOptions(selected = '') {
        return `
            <option value="">ယူနစ်ရွေးပါ</option>

            ${units.map(unit => `
                <option
                    value="${escapeHtml(unit)}"
                    ${selected === unit ? 'selected' : ''}
                >
                    ${escapeHtml(unit)}
                </option>
            `).join('')}
        `;
    }

    /*
    |--------------------------------------------------------------------------
    | Cost Card
    |--------------------------------------------------------------------------
    */

    function costCard({
        index,
        prefix,
        itemLabel = 'ကုန်ကျစရိတ်အမည်',
        itemPlaceholder = 'ဥပမာ - လုပ်သားခ',
        defaultCategory = 'other',
        data = {},
    }) {
        const row = document.createElement('div');

        row.className =
            'cost-row rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-white/3';

        const categoryOptions = Object.entries(categories).map(([value, label]) => `
            <option
                value="${value}"
                ${value === (data.cost_category || defaultCategory) ? 'selected' : ''}
            >
                ${label}
            </option>
        `).join('');

        row.innerHTML = `
            ${data.id ? `
                <input
                    type="hidden"
                    name="${prefix}[${index}][id]"
                    value="${data.id}"
                >
            ` : ''}

            <div class="mb-4 flex justify-end">
                <button
                    type="button"
                    class="remove-cost rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                >
                    ဖယ်ရှားရန်
                </button>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        ${itemLabel}
                    </label>

                    <input
                        type="text"
                        name="${prefix}[${index}][item_name]"
                        value="${escapeHtml(data.item_name || '')}"
                        placeholder="${itemPlaceholder}"
                        required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        ကုန်ကျစရိတ်အမျိုးအစား
                    </label>

                    <select
                        name="${prefix}[${index}][cost_category]"
                        required
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        ${categoryOptions}
                    </select>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            ပမာဏ
                        </label>

                        <input
                            type="number"
                            name="${prefix}[${index}][quantity]"
                            value="${escapeHtml(data.quantity ?? '')}"
                            min="0.01"
                            step="0.01"
                            required
                            class="cost-quantity h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            ယူနစ်
                        </label>

                        <select
                            name="${prefix}[${index}][unit]"
                            required
                            class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                            ${unitOptions(data.unit || '')}
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        တစ်ယူနစ်ဈေးနှုန်း (ကျပ်)
                    </label>

                    <input
                        type="number"
                        name="${prefix}[${index}][unit_price]"
                        value="${escapeHtml(data.unit_price ?? '')}"
                        min="0"
                        step="0.01"
                        required
                        class="cost-unit-price h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                        စုစုပေါင်းကုန်ကျစရိတ် (ကျပ်)
                    </label>

                    <input
                        type="number"
                        name="${prefix}[${index}][amount]"
                        value="${escapeHtml(data.amount ?? '')}"
                        min="0"
                        step="0.01"
                        required
                        class="cost-amount h-11 w-full rounded-[10px] border border-gray-300 bg-gray-100 px-3 text-sm font-semibold dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >
                </div>
            </div>
        `;

        row.querySelector('.remove-cost').addEventListener('click', () => {
            row.remove();
            updateTotal();
        });

        row.querySelector('.cost-quantity').addEventListener('input', () => {
            calculateCostAmount(row);
        });

        row.querySelector('.cost-unit-price').addEventListener('input', () => {
            calculateCostAmount(row);
        });

        row.querySelector('.cost-amount').addEventListener('input', updateTotal);

        return row;
    }

    function addGeneralCost(data = {}) {
        const index = costIndex++;

        const row = costCard({
            index,
            prefix: 'costs',
            defaultCategory: data.cost_category || 'other',
            data,
        });

        costsContainer.appendChild(row);

        updateEmptyMessages();
        updateTotal();
    }

    function addSpecialCost(
        container,
        prefix,
        category,
        itemLabel,
        placeholder,
        data = {}
    ) {
        const index = costIndex++;

        const row = costCard({
            index,
            prefix,
            defaultCategory: category,
            itemLabel,
            itemPlaceholder: placeholder,
            data,
        });

        container.appendChild(row);

        updateTotal();

        return row;
    }

    /*
    |--------------------------------------------------------------------------
    | Common Steps
    |--------------------------------------------------------------------------
    */

    function addStep(data = {}) {
        const index = stepIndex++;

        const card = document.createElement('div');

        card.className =
            'step-card rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-white/3';

        card.innerHTML = `
            ${data.id ? `
                <input
                    type="hidden"
                    name="steps[${index}][id]"
                    value="${data.id}"
                >
            ` : ''}

            <div class="mb-4 flex items-center justify-between">
                <span class="step-title text-sm font-semibold text-gray-800 dark:text-white"></span>

                <button
                    type="button"
                    class="remove-step rounded-lg px-3 py-1.5 text-xs text-red-600"
                >
                    ဖယ်ရှားရန်
                </button>
            </div>

            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        အဆင့်အမည်
                    </label>

                    <input
                        type="text"
                        name="steps[${index}][step_name]"
                        value="${escapeHtml(data.step_name || '')}"
                        required
                        placeholder="လုပ်ငန်းအဆင့်အမည်"
                        class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            စတင်မည့်နေ့
                        </label>

                        <input
                            type="text"
                            name="steps[${index}][start_date]"
                            value="${escapeHtml(data.start_date || '')}"
                            placeholder="ရက်စွဲရွေးပါ"
                            required
                            autocomplete="off"
                            class="step-start h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                            ကြာချိန် (ရက်)
                        </label>

                        <input
                            type="number"
                            name="steps[${index}][duration_days]"
                            value="${escapeHtml(data.duration_days || 1)}"
                            min="1"
                            max="365"
                            required
                            class="step-duration h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                    </div>
                </div>

                <input
                    type="hidden"
                    name="steps[${index}][end_date]"
                    class="step-end"
                >

                <p class="step-end-display text-xs font-medium text-green-700 dark:text-green-400"></p>
            </div>
        `;

        stepsContainer.appendChild(card);

        const start = card.querySelector('.step-start');

        initDatePicker(start);

        start.addEventListener('change', () => updateStepDate(card));

        card.querySelector('.step-duration').addEventListener('input', () => {
            updateStepDate(card);
        });

        card.querySelector('.remove-step').addEventListener('click', () => {
            if (start._flatpickr) {
                start._flatpickr.destroy();
            }

            card.remove();

            refreshStepTitles();
            updateEmptyMessages();
            updateHiddenStartDate();
        });

        updateStepDate(card);
        refreshStepTitles();
        updateEmptyMessages();
    }

    function updateStepDate(card) {
        const start = card.querySelector('.step-start').value;
        const duration = Number(card.querySelector('.step-duration').value);

        const endInput = card.querySelector('.step-end');
        const display = card.querySelector('.step-end-display');

        if (!start || !duration) {
            endInput.value = '';
            display.textContent = 'ပြီးဆုံးမည့်နေ့ - မရွေးရသေးပါ';
            return;
        }

        const date = new Date(start + 'T00:00:00');

        date.setDate(date.getDate() + duration - 1);

        const end = [
            date.getFullYear(),
            String(date.getMonth() + 1).padStart(2, '0'),
            String(date.getDate()).padStart(2, '0'),
        ].join('-');

        endInput.value = end;

        display.textContent =
            'ပြီးဆုံးမည့်နေ့ - ' + end.split('-').reverse().join('/');

        updateHiddenStartDate();
    }

    function refreshStepTitles() {
        stepsContainer.querySelectorAll('.step-card').forEach((card, index) => {
            card.querySelector('.step-title').textContent =
                `လုပ်ငန်းအဆင့် ${index + 1}`;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Transplanting Steps
    |--------------------------------------------------------------------------
    */

    function addTransplantingStep(name, data = {}) {
        const index = stepIndex++;

        const card = document.createElement('div');

        card.className =
            'rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-white/3';

        card.innerHTML = `
            ${data.id ? `
                <input
                    type="hidden"
                    name="steps[${index}][id]"
                    value="${data.id}"
                >
            ` : ''}

            <div class="mb-3 text-sm font-semibold text-gray-800 dark:text-white">
                ${escapeHtml(name)}
            </div>

            <input
                type="hidden"
                name="steps[${index}][step_name]"
                value="${escapeHtml(name)}"
            >

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    လုပ်ဆောင်သည့်နေ့
                </label>

                <input
                    type="text"
                    name="steps[${index}][start_date]"
                    value="${escapeHtml(data.start_date || '')}"
                    placeholder="ရက်စွဲရွေးပါ"
                    required
                    autocomplete="off"
                    class="step-start h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                >
            </div>

            <input
                type="hidden"
                name="steps[${index}][duration_days]"
                value="1"
            >

            <input
                type="hidden"
                name="steps[${index}][end_date]"
                class="step-end"
            >
        `;

        document.getElementById('transplanting_steps').appendChild(card);

        const input = card.querySelector('.step-start');

        initDatePicker(input);

        input.addEventListener('change', () => {
            updateHiddenStartDate();
            card.querySelector('.step-end').value = input.value;
        });

        card.querySelector('.step-end').value = data.start_date || '';
    }

    /*
    |--------------------------------------------------------------------------
    | Irrigation Events
    |--------------------------------------------------------------------------
    */

    function addIrrigationEvent(data = {}) {
        const index = stepIndex++;

        const stepCost = data.costs?.[0] || {};

        const card = document.createElement('div');

        card.className =
            'irrigation-row rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-white/3';

        card.innerHTML = `
            ${data.id ? `
                <input
                    type="hidden"
                    name="steps[${index}][id]"
                    value="${data.id}"
                >
            ` : ''}

            <div class="mb-3 flex items-center justify-between">
                <span class="irrigation-title text-sm font-semibold text-gray-800 dark:text-white"></span>

                <button
                    type="button"
                    class="remove-irrigation rounded-lg px-3 py-1.5 text-xs text-red-600"
                >
                    ဖယ်ရှားရန်
                </button>
            </div>

            <input
                type="hidden"
                name="steps[${index}][step_name]"
                value="ရေပေးခြင်း"
            >

            <input
                type="hidden"
                name="steps[${index}][duration_days]"
                value="1"
            >

            <input
                type="hidden"
                name="steps[${index}][end_date]"
                class="step-end"
            >

            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        ရေပေးသည့်နေ့
                    </label>

                    <input
                        type="text"
                        name="steps[${index}][start_date]"
                        value="${escapeHtml(data.start_date || '')}"
                        placeholder="ရက်စွဲရွေးပါ"
                        required
                        autocomplete="off"
                        class="irrigation-date h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        ဆီဖိုး (ကျပ်)
                    </label>

                    ${stepCost.id ? `
                        <input
                            type="hidden"
                            name="steps[${index}][costs][0][id]"
                            value="${stepCost.id}"
                        >
                    ` : ''}

                    <input
                        type="number"
                        name="steps[${index}][costs][0][amount]"
                        value="${escapeHtml(stepCost.amount ?? '')}"
                        min="0"
                        step="0.01"
                        placeholder="ဆီဖိုးထည့်ပါ"
                        required
                        class="irrigation-fuel cost-amount h-11 w-full rounded-[10px] border border-gray-300 bg-white px-3 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >

                    <input
                        type="hidden"
                        name="steps[${index}][costs][0][cost_category]"
                        value="${escapeHtml(stepCost.cost_category || 'other')}"
                    >

                    <input
                        type="hidden"
                        name="steps[${index}][costs][0][item_name]"
                        value="${escapeHtml(stepCost.item_name || 'ရေပေးရန် ဆီဖိုး')}"
                    >

                    <input
                        type="hidden"
                        name="steps[${index}][costs][0][quantity]"
                        value="${escapeHtml(stepCost.quantity ?? 1)}"
                    >

                    <input
                        type="hidden"
                        name="steps[${index}][costs][0][unit]"
                        value="${escapeHtml(stepCost.unit || 'ကြိမ်')}"
                    >

                    <input
                        type="hidden"
                        name="steps[${index}][costs][0][unit_price]"
                        value="${escapeHtml(stepCost.unit_price ?? stepCost.amount ?? 0)}"
                    >
                </div>
            </div>
        `;

        irrigationContainer.appendChild(card);

        const dateInput = card.querySelector('.irrigation-date');

        initDatePicker(dateInput);

        dateInput.addEventListener('change', () => {
            card.querySelector('.step-end').value = dateInput.value;
            updateHiddenStartDate();
        });

        card.querySelector('.step-end').value = data.start_date || '';

        const fuel = card.querySelector('.irrigation-fuel');

        fuel.addEventListener('input', () => {
            const unitPrice = card.querySelector(
                'input[name$="[unit_price]"]'
            );

            if (unitPrice) {
                unitPrice.value = fuel.value;
            }

            updateTotal();
        });

        card.querySelector('.remove-irrigation').addEventListener('click', () => {
            if (dateInput._flatpickr) {
                dateInput._flatpickr.destroy();
            }

            card.remove();

            refreshIrrigationTitles();
            updateIrrigationEmpty();
            updateTotal();
            updateHiddenStartDate();
        });

        refreshIrrigationTitles();
        updateIrrigationEmpty();
        updateTotal();
    }

    function refreshIrrigationTitles() {
        irrigationContainer.querySelectorAll('.irrigation-row').forEach((row, index) => {
            row.querySelector('.irrigation-title').textContent =
                `ရေပေးသည့်အကြိမ် ${index + 1}`;
        });
    }

    function updateIrrigationEmpty() {
        emptyIrrigation.classList.toggle(
            'hidden',
            irrigationContainer.children.length > 0
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Manual Weeding
    |--------------------------------------------------------------------------
    */

    function addManualWeedingCost(data = {}) {
        const index = costIndex++;

        const row = document.createElement('div');

        row.className =
            'cost-row rounded-xl border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-white/3';

        row.innerHTML = `
            ${data.id ? `
                <input
                    type="hidden"
                    name="costs[${index}][id]"
                    value="${data.id}"
                >
            ` : ''}

            <div class="mb-4 flex justify-end">
                <button
                    type="button"
                    class="remove-cost rounded-lg px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                >
                    ဖယ်ရှားရန်
                </button>
            </div>

            <input
                type="hidden"
                name="costs[${index}][item_name]"
                value="${escapeHtml(data.item_name || 'ပေါင်းရှင်းလုပ်သားခ')}"
            >

            <input
                type="hidden"
                name="costs[${index}][cost_category]"
                value="${escapeHtml(data.cost_category || 'labor_rent')}"
            >

            <input
                type="hidden"
                name="costs[${index}][unit]"
                value="${escapeHtml(data.unit || 'ယောက်')}"
            >

            <input
                type="hidden"
                name="costs[${index}][unit_price]"
                value="${escapeHtml(data.unit_price ?? 0)}"
            >

            <div class="space-y-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    လုပ်သားအရေအတွက် (ယောက်)
                </label>

                <input
                    type="number"
                    name="costs[${index}][quantity]"
                    value="${escapeHtml(data.quantity ?? '')}"
                    min="1"
                    step="1"
                    required
                    placeholder="ဥပမာ - 5"
                    class="h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                >
            </div>

            <div class="mt-4 space-y-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    လုပ်သားခစုစုပေါင်း (ကျပ်)
                </label>

                <input
                    type="number"
                    name="costs[${index}][amount]"
                    value="${escapeHtml(data.amount ?? '')}"
                    min="0"
                    step="1"
                    required
                    class="cost-amount h-11 w-full rounded-[10px] border border-gray-300 bg-white px-4 text-sm font-semibold dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                >
            </div>
        `;

        row.querySelector('.remove-cost').addEventListener('click', () => {
            row.remove();
            updateTotal();
        });

        row.querySelector('.cost-amount').addEventListener('input', updateTotal);

        document.getElementById('weeding_manual_costs').appendChild(row);

        updateTotal();
    }

    /*
    |--------------------------------------------------------------------------
    | Weeding Method
    |--------------------------------------------------------------------------
    */

    function toggleWeedingMethod() {
        const chemical =
            document.getElementById('weeding_method').value === 'chemical';

        const chemicalFields =
            document.getElementById('weeding_chemical_fields');

        const manualFields =
            document.getElementById('weeding_manual_fields');

        chemicalFields.classList.toggle('hidden', !chemical);
        manualFields.classList.toggle('hidden', chemical);

        chemicalFields.querySelectorAll('input, select').forEach(input => {
            input.disabled = !chemical;
        });

        manualFields.querySelectorAll('input, select').forEach(input => {
            input.disabled = chemical;
        });

        updateTotal();
    }

    /*
    |--------------------------------------------------------------------------
    | Dynamic Sections
    |--------------------------------------------------------------------------
    */

    function clearDynamicSections() {
        Object.values(sections).forEach(section => {
            section.classList.add('hidden');
        });

        document.getElementById('transplanting_steps').innerHTML = '';
        stepsContainer.innerHTML = '';
        costsContainer.innerHTML = '';
        irrigationContainer.innerHTML = '';

        document.getElementById('fertilizer_costs').innerHTML = '';
        document.getElementById('weeding_costs').innerHTML = '';
        document.getElementById('weeding_manual_costs').innerHTML = '';
        document.getElementById('pest_costs').innerHTML = '';

        stepIndex = 0;
        costIndex = 0;

        updateTotal();
        updateEmptyMessages();
        updateIrrigationEmpty();
    }

    function updateEmptyMessages() {
        emptySteps.classList.toggle(
            'hidden',
            stepsContainer.children.length > 0
        );

        emptyCosts.classList.toggle(
            'hidden',
            costsContainer.children.length > 0
        );
    }

    function renderActivity(type, steps = [], costs = []) {
        clearDynamicSections();

        activityName.value = labels[type] || 'အခြား';

        if ([
            'land_preparation',
            'planting',
            'sowing',
            'pruning',
            'harvesting',
            'other',
        ].includes(type)) {
            sections.common.classList.remove('hidden');
            sections.generalCosts.classList.remove('hidden');

            if (steps.length) {
                steps.forEach(step => addStep(step));
            } else if (type === 'land_preparation') {
                [
                    'ထယ်ထိုးခြင်း',
                    'ထွန်မွှေခြင်းနှင့် အမှိုက်ရှင်းခြင်း',
                    'မြေညှိခြင်းနှင့် ဇယားဆွဲခြင်း',
                ].forEach(name => addStep({
                    step_name: name,
                }));
            }

            costs.forEach(cost => addGeneralCost(cost));
        }

        if (type === 'transplanting') {
            sections.transplanting.classList.remove('hidden');
            sections.generalCosts.classList.remove('hidden');

            const defaultNames = [
                'ပျိုးနုတ်ခြင်း',
                'ပျိုးသယ်ခြင်း',
                'ပျိုးစိုက်ခြင်း',
            ];

            if (steps.length) {
                steps.forEach((step, index) => {
                    addTransplantingStep(
                        step.step_name || defaultNames[index] || 'အခြားအဆင့်',
                        step
                    );
                });
            } else {
                defaultNames.forEach(name => {
                    addTransplantingStep(name);
                });
            }

            costs.forEach(cost => addGeneralCost(cost));
        }

        if (type === 'irrigation') {
            sections.irrigation.classList.remove('hidden');

            document.getElementById('irrigation_setup').value =
                oldIrrigationSetup;

            if (steps.length) {
                steps.forEach(step => addIrrigationEvent(step));
            } else {
                addIrrigationEvent();
            }
        }

        if (type === 'fertilizing') {
            sections.fertilizer.classList.remove('hidden');

            if (costs.length) {
                costs.forEach(cost => {
                    addSpecialCost(
                        document.getElementById('fertilizer_costs'),
                        'costs',
                        'fertilizer',
                        'မြေဩဇာအမည်',
                        'ဥပမာ - ယူရီးယား',
                        cost
                    );
                });
            } else {
                addSpecialCost(
                    document.getElementById('fertilizer_costs'),
                    'costs',
                    'fertilizer',
                    'မြေဩဇာအမည်',
                    'ဥပမာ - ယူရီးယား'
                );
            }
        }

        if (type === 'weeding') {
            sections.weeding.classList.remove('hidden');

            document.getElementById('weeding_method').value = oldMethod;

            if (costs.length) {
                costs.forEach(cost => {
                    if (oldMethod === 'chemical') {
                        addSpecialCost(
                            document.getElementById('weeding_costs'),
                            'costs',
                            'pesticide',
                            'ပေါင်းသတ်ဆေးအမည်',
                            'ဥပမာ - ပေါင်းသတ်ဆေး',
                            cost
                        );
                    } else {
                        addManualWeedingCost(cost);
                    }
                });
            } else if (oldMethod === 'chemical') {
                addSpecialCost(
                    document.getElementById('weeding_costs'),
                    'costs',
                    'pesticide',
                    'ပေါင်းသတ်ဆေးအမည်',
                    'ပေါင်းသတ်ဆေးအမည်'
                );
            } else {
                addManualWeedingCost();
            }

            toggleWeedingMethod();
        }

        if (type === 'pest_control') {
            sections.pest.classList.remove('hidden');

            if (costs.length) {
                costs.forEach(cost => {
                    addSpecialCost(
                        document.getElementById('pest_costs'),
                        'costs',
                        'pesticide',
                        'ပိုးသတ်ဆေးအမည်',
                        'ဥပမာ - ပိုးသတ်ဆေး',
                        cost
                    );
                });
            } else {
                addSpecialCost(
                    document.getElementById('pest_costs'),
                    'costs',
                    'pesticide',
                    'ပိုးသတ်ဆေးအမည်',
                    'ပိုးသတ်ဆေးအမည်'
                );
            }
        }

        updateHiddenStartDate();
        updateTotal();
    }

    /*
    |--------------------------------------------------------------------------
    | Buttons
    |--------------------------------------------------------------------------
    */

    document.getElementById('add_step_button').addEventListener('click', () => {
        addStep();
    });

    document.getElementById('add_cost_button').addEventListener('click', () => {
        addGeneralCost();
    });

    document.getElementById('add_irrigation_button').addEventListener('click', () => {
        addIrrigationEvent();
    });

    document.getElementById('add_fertilizer_button').addEventListener('click', () => {
        addSpecialCost(
            document.getElementById('fertilizer_costs'),
            'costs',
            'fertilizer',
            'မြေဩဇာအမည်',
            'မြေဩဇာအမည်'
        );
    });

    document.getElementById('add_weeding_cost_button').addEventListener('click', () => {
        addSpecialCost(
            document.getElementById('weeding_costs'),
            'costs',
            'pesticide',
            'ပေါင်းသတ်ဆေးအမည်',
            'ပေါင်းသတ်ဆေးအမည်'
        );
    });

    document.getElementById('add_weeding_manual_cost_button').addEventListener('click', () => {
        addManualWeedingCost();
    });

    document.getElementById('add_pest_cost_button').addEventListener('click', () => {
        addSpecialCost(
            document.getElementById('pest_costs'),
            'costs',
            'pesticide',
            'ပိုးသတ်ဆေးအမည်',
            'ပိုးသတ်ဆေးအမည်'
        );
    });

    document.getElementById('weeding_method').addEventListener('change', toggleWeedingMethod);

    /*
    |--------------------------------------------------------------------------
    | Activity Type Change
    |--------------------------------------------------------------------------
    */

    typeSelect.addEventListener('change', () => {
        renderActivity(
            typeSelect.value,
            [],
            []
        );
    });

    /*
    |--------------------------------------------------------------------------
    | Form Submit
    |--------------------------------------------------------------------------
    */

    document.getElementById('activity_edit_form').addEventListener('submit', function (event) {
        updateHiddenStartDate();

        if (!typeSelect.value) {
            event.preventDefault();

            alert('လုပ်ငန်းအမျိုးအစားကို ရွေးချယ်ပါ။');

            return;
        }

        // Ensure the irrigation end date follows its selected date.
        irrigationContainer.querySelectorAll('.irrigation-row').forEach(row => {
            const date = row.querySelector('.irrigation-date').value;
            row.querySelector('.step-end').value = date;
        });

        // Ensure transplanting end dates follow their selected dates.
        document.querySelectorAll('#transplanting_steps > div').forEach(card => {
            const date = card.querySelector('.step-start').value;
            card.querySelector('.step-end').value = date;
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Initial Render
    |--------------------------------------------------------------------------
    */

    typeSelect.value = @json($activityType);

    const initialSteps = oldSteps || [];
    const initialCosts = oldCosts || [];

    if (typeSelect.value) {
        renderActivity(
            typeSelect.value,
            initialSteps,
            initialCosts
        );
    }

    updateTotal();
    updateEmptyMessages();
});
</script>
@endsection
