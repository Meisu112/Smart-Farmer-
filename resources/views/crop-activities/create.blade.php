
@extends('layouts.app')

@section('content')
<div class="space-y-5 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                လုပ်ငန်းမှတ်တမ်း အသစ်ထည့်ရန်
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ $crop->cropType->name_mm ?: $crop->cropType->name }}
                — {{ $crop->farm->farm_name }}
            </p>
        </div>

        <a href="{{ route('farmer.crops.activities.index', $crop) }}"
           class="rounded-lg border px-4 py-2 text-sm dark:border-gray-700">
            နောက်သို့
        </a>
    </div>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('farmer.crops.activities.store', $crop) }}"
          method="POST"
          class="space-y-5">

        @csrf

        <input type="hidden" name="crop_id" value="{{ $crop->id }}">

        {{-- Main Activity --}}
        <div class="rounded-xl border bg-white p-5 dark:border-gray-800 dark:bg-gray-900">

            <h2 class="mb-4 font-semibold text-gray-800 dark:text-white">
                လုပ်ငန်းအချက်အလက်
            </h2>

            <div class="space-y-4">

                <div>
                    <label class="mb-1 block text-sm font-medium">
                        အကြံပြုလုပ်ငန်း
                    </label>

                    <select id="activity_template"
                            name="crop_activity_template_id"
                            class="w-full rounded-lg border px-3 py-2.5 dark:border-gray-700 dark:bg-gray-800">

                        <option value="">ကိုယ်တိုင်လုပ်ငန်းအမည် ဖြည့်မည်</option>

                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}"
                                    data-type="{{ $template->activity_type }}"
                                    data-name="{{ $template->activity_name_mm ?: $template->activity_name }}"
                                    data-steps="{{ json_encode($template->stepTemplates->pluck('step_name')->values(), JSON_UNESCAPED_UNICODE) }}"
                                    @selected(old('crop_activity_template_id') == $template->id)>

                                {{ $template->activity_name_mm ?: $template->activity_name }}

                            </option>
                        @endforeach

                    </select>
                </div>

                @php
                    $types = [
                        'land_preparation' => 'မြေပြင်ဆင်ခြင်း',
                        'planting' => 'စိုက်ပျိုးခြင်း',
                        'sowing' => 'မျိုးစေ့ချခြင်း',
                        'nursery' => 'ပျိုးထောင်ခြင်း',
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

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                    {{-- Activity Type --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            လုပ်ငန်းအမျိုးအစား
                        </label>

                        <select id="activity_type"
                                name="activity_type"
                                required
                                class="w-full rounded-lg border px-3 py-2.5 dark:border-gray-700 dark:bg-gray-800">

                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}"
                                    @selected(old('activity_type', 'other') == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Activity Name --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            လုပ်ငန်းအမည်
                        </label>

                        <input id="activity_name"
                               type="text"
                               name="activity_name"
                               value="{{ old('activity_name') }}"
                               required
                               class="w-full rounded-lg border px-3 py-2.5 dark:border-gray-700 dark:bg-gray-800">
                    </div>

                    {{-- Activity Start Date --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            လုပ်ငန်းစတင်သည့်နေ့
                        </label>

                        <div class="relative">
                            <input type="text"
                                   id="activity_start_date"
                                   name="start_date"
                                   value="{{ old('start_date') }}"
                                   placeholder="DD/MM/YYYY"
                                   required
                                   autocomplete="off"
                                   class="flatpickr-date w-full rounded-lg border px-3 py-2.5 pe-10 dark:border-gray-700 dark:bg-gray-800">

                            <span class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <x-svg.calendar class="size-5" />
                            </span>
                        </div>
                    </div>

                    {{-- Activity End Date --}}
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            လုပ်ငန်းပြီးဆုံးသည့်နေ့
                        </label>

                        <div class="relative">
                            <input type="text"
                                   id="activity_end_date"
                                   name="end_date"
                                   value="{{ old('end_date') }}"
                                   placeholder="DD/MM/YYYY"
                                   autocomplete="off"
                                   class="flatpickr-date w-full rounded-lg border px-3 py-2.5 pe-10 dark:border-gray-700 dark:bg-gray-800">

                            <span class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                                <x-svg.calendar class="size-5" />
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Steps --}}
        <div class="rounded-xl border bg-white p-5 dark:border-gray-800 dark:bg-gray-900">

            <div class="mb-4 flex items-center justify-between">

                <div>
                    <h2 class="font-semibold text-gray-800 dark:text-white">
                        လုပ်ငန်းအဆင့်များ
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        အဆင့်တစ်ခုချင်းစီအတွက် လုပ်မည့်ရက်နှင့် ကြာချိန်ကို ရွေးပါ။
                    </p>
                </div>

                <button type="button"
                        id="add_step_button"
                        class="rounded-lg bg-green-700 px-3 py-2 text-sm text-white">
                    + အဆင့်ထည့်ရန်
                </button>

            </div>

            <div id="steps_container" class="space-y-3"></div>

            <p id="empty_steps" class="py-5 text-center text-sm text-gray-400">
                လုပ်ငန်းအဆင့် မရှိသေးပါ။
            </p>

        </div>

        {{-- Costs --}}
        <div class="rounded-xl border bg-white p-5 dark:border-gray-800 dark:bg-gray-900">

            <div class="mb-4 flex items-center justify-between">

                <div>
                    <h2 class="font-semibold text-gray-800 dark:text-white">
                        ကုန်ကျစရိတ်
                    </h2>

                    <p class="mt-1 text-xs text-gray-500">
                        လုပ်ငန်းတစ်ခုလုံးအတွက် ကုန်ကျစရိတ်များ ထည့်ပါ။
                    </p>
                </div>

                <button type="button"
                        id="add_cost_button"
                        class="rounded-lg bg-green-700 px-3 py-2 text-sm text-white">
                    + ကုန်ကျစရိတ်ထည့်ရန်
                </button>

            </div>

            <div id="costs_container" class="space-y-3"></div>

            <p id="empty_costs" class="py-3 text-sm text-gray-400">
                ကုန်ကျစရိတ် မထည့်ရသေးပါ။
            </p>

        </div>

        {{-- Total --}}
        <div class="flex items-center justify-between rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-900 dark:bg-green-950">

            <span class="font-medium text-gray-700 dark:text-gray-200">
                စုစုပေါင်းကုန်ကျစရိတ်
            </span>

            <span id="grand_total" class="text-xl font-bold text-green-700 dark:text-green-400">
                0 ကျပ်
            </span>

        </div>

        {{-- Buttons --}}
        <div class="flex justify-end gap-3">

            <a href="{{ route('farmer.crops.activities.index', $crop) }}"
               class="rounded-lg border px-5 py-2.5 text-sm dark:border-gray-700">
                မလုပ်တော့ပါ
            </a>

            <button type="submit"
                    class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white">
                မှတ်တမ်းသိမ်းမည်
            </button>

        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const templateSelect = document.getElementById('activity_template');
    const typeSelect = document.getElementById('activity_type');
    const nameInput = document.getElementById('activity_name');

    const stepsContainer = document.getElementById('steps_container');
    const costsContainer = document.getElementById('costs_container');

    const emptySteps = document.getElementById('empty_steps');
    const emptyCosts = document.getElementById('empty_costs');
    const grandTotal = document.getElementById('grand_total');

    const oldSteps = @json(old('steps', []));
    const oldCosts = @json(old('costs', []));

    let stepIndex = 0;
    let costIndex = 0;

    const categories = {
        labor_rent: 'လုပ်သားခ / ငှားရမ်းခ',
        seed: 'မျိုးစေ့ဖိုး',
        fertilizer: 'မြေဩဇာဖိုး',
        pesticide: 'ဆေးဖိုး',
        transport: 'သယ်ယူပို့ဆောင်ခ',
        other: 'အခြား',
    };

    /*
    |--------------------------------------------------------------------------
    | Flatpickr Configuration
    |--------------------------------------------------------------------------
    */

    function initDatePicker(element) {

        if (!element || !window.flatpickr) {
            return;
        }

        // Prevent duplicate initialization
        if (element._flatpickr) {
            return element._flatpickr;
        }

        return window.flatpickr(element, {
            mode: 'single',

            // Backend format
            dateFormat: 'Y-m-d',

            // User display format
            altInput: true,
            altFormat: 'd/m/Y',

            allowInput: true,
            disableMobile: true,

            locale: {
                firstDayOfWeek: 1
            }
        });
    }

    // Main Activity Date Pickers
    initDatePicker(document.getElementById('activity_start_date'));
    initDatePicker(document.getElementById('activity_end_date'));

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        })[char]);
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function calculateEndDate(startDate, duration) {

        if (!startDate || !duration || Number(duration) < 1) {
            return '';
        }

        const date = new Date(startDate + 'T00:00:00');

        date.setDate(date.getDate() + Number(duration) - 1);

        return formatDate(date);
    }

    /*
    |--------------------------------------------------------------------------
    | Step Date Calculation
    |--------------------------------------------------------------------------
    */

    function updateStepDate(card) {

        const startInput = card.querySelector('.step-start');
        const durationInput = card.querySelector('.step-duration');
        const endInput = card.querySelector('.step-end');
        const display = card.querySelector('.step-end-display');

        const start = startInput.value;
        const duration = durationInput.value;

        const end = calculateEndDate(start, duration);

        endInput.value = end;

        display.textContent = end
            ? `ပြီးဆုံးမည့်နေ့ - ${end.split('-').reverse().join('/')}`
            : 'ပြီးဆုံးမည့်နေ့ - မရွေးရသေးပါ';
    }

    /*
    |--------------------------------------------------------------------------
    | Total Cost
    |--------------------------------------------------------------------------
    */

    function updateTotal() {

        let total = 0;

        document.querySelectorAll('.cost-amount').forEach(input => {
            total += Number(input.value) || 0;
        });

        grandTotal.textContent =
            new Intl.NumberFormat('en-US').format(total) + ' ကျပ်';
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

    /*
    |--------------------------------------------------------------------------
    | Add Step
    |--------------------------------------------------------------------------
    */

    function addStep(data = {}) {

        const index = stepIndex++;

        const card = document.createElement('div');

        card.className =
            'step-card rounded-lg border border-gray-200 p-4 dark:border-gray-700';

        let duration = data.duration_days || '';

        if (!duration && data.start_date && data.end_date) {

            const start = new Date(data.start_date + 'T00:00:00');
            const end = new Date(data.end_date + 'T00:00:00');

            duration = Math.max(
                1,
                Math.round((end - start) / 86400000) + 1
            );
        }

        card.innerHTML = `
            <div class="mb-3 flex items-center justify-between">

                <span class="step-title font-medium text-gray-800 dark:text-white"></span>

                <button type="button"
                        class="remove-step text-xs text-red-600">
                    ဖယ်ရှားရန်
                </button>

            </div>

            <div class="space-y-3">

                <input type="text"
                       name="steps[${index}][step_name]"
                       value="${escapeHtml(data.step_name || '')}"
                       required
                       placeholder="အဆင့်အမည်"
                       class="w-full rounded-lg border px-3 py-2.5 dark:border-gray-700 dark:bg-gray-800">

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="mb-1 block text-xs text-gray-500">
                            စတင်မည့်နေ့
                        </label>

                        <div class="relative">

                            <input type="text"
                                   name="steps[${index}][start_date]"
                                   value="${escapeHtml(data.start_date || '')}"
                                   placeholder="DD/MM/YYYY"
                                   autocomplete="off"
                                   required
                                   class="step-start flatpickr-date w-full rounded-lg border px-2 py-2 pe-9 text-sm dark:border-gray-700 dark:bg-gray-800">

                            <span class="pointer-events-none absolute end-3 top-1/2 -translate-y-1/2 text-gray-500">
                                <x-svg.calendar class="size-4" />
                            </span>

                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs text-gray-500">
                            ကြာချိန် (ရက်)
                        </label>

                        <input type="number"
                               name="steps[${index}][duration_days]"
                               value="${escapeHtml(duration)}"
                               min="1"
                               max="365"
                               required
                               placeholder="ဥပမာ - 2"
                               class="step-duration w-full rounded-lg border px-2 py-2 text-sm dark:border-gray-700 dark:bg-gray-800">
                    </div>

                </div>

                <input type="hidden"
                       name="steps[${index}][end_date]"
                       class="step-end"
                       value="">

                <p class="step-end-display text-xs text-green-700 dark:text-green-400"></p>

            </div>
        `;

        stepsContainer.appendChild(card);

        const startInput = card.querySelector('.step-start');

        // Initialize Flatpickr for dynamically created Step
        const picker = initDatePicker(startInput);

        if (picker) {
            picker.config.onChange.push(function () {
                updateStepDate(card);
            });
        } else {
            startInput.addEventListener('change', () => updateStepDate(card));
        }

        card.querySelector('.step-duration').addEventListener(
            'input',
            () => updateStepDate(card)
        );

        card.querySelector('.remove-step').addEventListener('click', () => {

            if (startInput._flatpickr) {
                startInput._flatpickr.destroy();
            }

            card.remove();

            refreshStepTitles();
            updateEmptyMessages();
        });

        updateStepDate(card);
        refreshStepTitles();
        updateEmptyMessages();
    }

    function refreshStepTitles() {

        stepsContainer.querySelectorAll('.step-card').forEach((card, index) => {

            card.querySelector('.step-title').textContent =
                `လုပ်ငန်းအဆင့် ${index + 1}`;

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Add Cost
    |--------------------------------------------------------------------------
    */

    function addCost(data = {}) {

        const index = costIndex++;

        const row = document.createElement('div');

        row.className =
            'cost-row rounded-lg border border-gray-200 p-4 dark:border-gray-700';

        const options = Object.entries(categories).map(([value, label]) => `
            <option value="${value}" ${data.cost_category === value ? 'selected' : ''}>
                ${label}
            </option>
        `).join('');

        row.innerHTML = `

            <div class="mb-3 flex justify-end">

                <button type="button"
                        class="remove-cost text-xs text-red-600">
                    ဖယ်ရှားရန်
                </button>

            </div>

            <div class="space-y-3">

                <select name="costs[${index}][cost_category]"
                        required
                        class="cost-category w-full rounded-lg border px-3 py-2.5 dark:border-gray-700 dark:bg-gray-800">

                    ${options}

                </select>

                <div class="grid grid-cols-2 gap-3">

                    <div>
                        <label class="cost-quantity-label mb-1 block text-xs text-gray-500">
                            အရေအတွက်
                        </label>

                        <input type="number"
                               name="costs[${index}][quantity]"
                               value="${escapeHtml(data.quantity ?? '')}"
                               min="0.01"
                               step="0.01"
                               placeholder="အရေအတွက်"
                               class="cost-quantity w-full rounded-lg border px-3 py-2 dark:border-gray-700 dark:bg-gray-800">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs text-gray-500">
                            ယူနစ်
                        </label>

                        <input type="text"
                               name="costs[${index}][unit]"
                               value="${escapeHtml(data.unit || '')}"
                               placeholder="ယောက်၊ အိတ်၊ ပိဿာ"
                               class="w-full rounded-lg border px-3 py-2 dark:border-gray-700 dark:bg-gray-800">
                    </div>

                </div>

                <div>
                    <label class="mb-1 block text-xs text-gray-500">
                        တစ်ယူနစ်ဈေးနှုန်း (ကျပ်)
                    </label>

                    <input type="number"
                           name="costs[${index}][unit_price]"
                           value="${escapeHtml(data.unit_price ?? '')}"
                           min="0"
                           step="0.01"
                           placeholder="တစ်ယူနစ်ဈေးနှုန်း"
                           class="cost-unit-price w-full rounded-lg border px-3 py-2 dark:border-gray-700 dark:bg-gray-800">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-300">
                        စုစုပေါင်းကုန်ကျစရိတ် (ကျပ်)
                    </label>

                    <input type="number"
                           name="costs[${index}][amount]"
                           value="${escapeHtml(data.amount ?? '')}"
                           min="0"
                           step="0.01"
                           required
                           class="cost-amount w-full rounded-lg border px-3 py-2 font-semibold dark:border-gray-700 dark:bg-gray-800">
                </div>

            </div>
        `;

        costsContainer.appendChild(row);

        const category = row.querySelector('.cost-category');
        const quantity = row.querySelector('.cost-quantity');
        const unitPrice = row.querySelector('.cost-unit-price');
        const amount = row.querySelector('.cost-amount');
        const quantityLabel = row.querySelector('.cost-quantity-label');

        function updateCategoryLabel() {

            quantityLabel.textContent =
                category.value === 'labor_rent'
                    ? 'လုပ်သားအရေအတွက်'
                    : 'အရေအတွက်';

            if (
                category.value === 'labor_rent' &&
                !row.querySelector('input[name$="[unit]"]').value
            ) {
                row.querySelector('input[name$="[unit]"]').value = 'ယောက်';
            }
        }

        function calculateAmount() {

            if (quantity.value !== '' && unitPrice.value !== '') {

                amount.value = (
                    Number(quantity.value) * Number(unitPrice.value)
                ).toFixed(2);

            }

            updateTotal();
        }

        category.addEventListener('change', updateCategoryLabel);

        quantity.addEventListener('input', calculateAmount);

        unitPrice.addEventListener('input', calculateAmount);

        amount.addEventListener('input', updateTotal);

        row.querySelector('.remove-cost').addEventListener('click', () => {

            row.remove();

            updateTotal();
            updateEmptyMessages();

        });

        updateCategoryLabel();
        updateTotal();
        updateEmptyMessages();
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
        addCost();
    });

    /*
    |--------------------------------------------------------------------------
    | Template Selection
    |--------------------------------------------------------------------------
    */

    templateSelect.addEventListener('change', function () {

        const selected = this.options[this.selectedIndex];

        if (!this.value) {

            nameInput.value = '';

            stepsContainer.querySelectorAll('.step-start').forEach(input => {
                if (input._flatpickr) {
                    input._flatpickr.destroy();
                }
            });

            stepsContainer.innerHTML = '';

            stepIndex = 0;

            refreshStepTitles();
            updateEmptyMessages();

            return;
        }

        typeSelect.value = selected.dataset.type;
        nameInput.value = selected.dataset.name;

        stepsContainer.querySelectorAll('.step-start').forEach(input => {
            if (input._flatpickr) {
                input._flatpickr.destroy();
            }
        });

        stepsContainer.innerHTML = '';

        stepIndex = 0;

        let stepNames = [];

        try {
            stepNames = JSON.parse(selected.dataset.steps || '[]');
        } catch (error) {
            stepNames = [];
        }

        stepNames.forEach(stepName => {
            addStep({
                step_name: stepName
            });
        });

        updateEmptyMessages();
    });

    /*
    |--------------------------------------------------------------------------
    | Restore Old Inputs
    |--------------------------------------------------------------------------
    */

    if (oldSteps.length > 0) {

        oldSteps.forEach(step => addStep(step));

    } else if (templateSelect.value) {

        templateSelect.dispatchEvent(new Event('change'));

    }

    if (oldCosts.length > 0) {

        oldCosts.forEach(cost => addCost(cost));

    }

    updateEmptyMessages();
    updateTotal();

});
</script>
@endsection
