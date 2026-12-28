
@extends('layouts.app')

@section('content')

@php
    $transactionType = old('transaction_type', $transaction->transaction_type);

    $defaultCategory = old('category', $transaction->category);

    $defaultFarmId = old('farm_id', $transaction->farm_id);
    $defaultCropId = old('crop_id', $transaction->crop_id);

    $transactionDate = old(
        'transaction_date',
        $transaction->transaction_date?->format('Y-m-d') ?? now()->toDateString()
    );
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    {{-- Header --}}
    <div>
        <a href="{{ route('farmer.transactions.index') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-brand-500 dark:text-gray-400">
            <span aria-hidden="true">←</span>
            စာရင်းသို့ ပြန်သွားရန်
        </a>

        <h1 class="mt-3 text-2xl font-semibold text-gray-800 dark:text-white">
            ငွေစာရင်းပြင်ဆင်ရန်
        </h1>

        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            ရှိပြီးသား ငွေစာရင်းအချက်အလက်များကို ပြင်ဆင်ပါ။
        </p>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-500/30 dark:bg-red-500/10">
            <p class="mb-2 text-sm font-semibold text-red-700 dark:text-red-400">
                အချက်အလက်များကို ပြန်လည်စစ်ဆေးပေးပါ။
            </p>

            <ul class="list-inside list-disc space-y-1 text-sm text-red-600 dark:text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('farmer.transactions.update', $transaction) }}"
        method="POST"
        x-data="{
            transactionType: @js($transactionType),
            category: @js($defaultCategory),
            farmId: @js((string) $defaultFarmId),
            cropId: @js((string) $defaultCropId),

            changeTransactionType(value) {
                this.transactionType = value;

                const incomeCategories = [
                    'သီးနှံရောင်းရငွေ',
                    'အခြားဝင်ငွေ'
                ];

                const expenseCategories = [
                    'မြေငှားခ',
                    'ရေ/မီးခ',
                    'သယ်ယူပို့ဆောင်ခ',
                    'စက်ပစ္စည်းပြုပြင်ခ',
                    'အခြားအသုံးစရိတ်'
                ];

                const availableCategories =
                    value === 'income'
                        ? incomeCategories
                        : expenseCategories;

                if (!availableCategories.includes(this.category)) {
                    this.category = availableCategories[0];
                }

                this.$nextTick(() => {
                    if (this.$refs.categorySelect) {
                        Alpine.$data(this.$refs.categorySelect).value = this.category;
                    }
                });
            },

            updateFarm(value) {
                this.farmId = value;
                this.cropId = '';

                if (this.$refs.cropSelect) {
                    Alpine.$data(this.$refs.cropSelect).value = null;
                }
            }
        }"
        class="space-y-6 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03] sm:p-7"
    >

        @csrf
        @method('PUT')

        {{-- Transaction Type --}}
        <x-ui.field>
            <x-ui.field.label>
                စာရင်းအမျိုးအစား
                <span class="text-red-500">*</span>
            </x-ui.field.label>

            <input type="hidden" name="transaction_type" x-model="transactionType">

            <x-ui.radio-group
                :default-value="$transactionType"
                class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                x-on:click="
                    const selected = $event.target.closest('[role=radio]');

                    if (selected) {
                        changeTransactionType(selected.getAttribute('value'));
                    }
                "
            >
                {{-- Income --}}
                <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <span class="flex size-10 items-center justify-center rounded-full bg-green-100 text-lg font-bold text-green-600 dark:bg-green-500/10">
                        ↑
                    </span>

                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            ဝင်ငွေ
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            ရရှိလာသောငွေ
                        </p>
                    </div>

                    <x-ui.radio-group.item value="income" aria-label="ဝင်ငွေ" />
                </div>

                {{-- Expense --}}
                <div class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <span class="flex size-10 items-center justify-center rounded-full bg-red-100 text-lg font-bold text-red-600 dark:bg-red-500/10">
                        ↓
                    </span>

                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">
                            အသုံးစရိတ်
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            ကုန်ကျသွားသောငွေ
                        </p>
                    </div>

                    <x-ui.radio-group.item value="expense" aria-label="အသုံးစရိတ်" />
                </div>
            </x-ui.radio-group>
        </x-ui.field>

        {{-- Category --}}
        <x-ui.field>
            <x-ui.field.label>
                စာရင်းအမျိုးအစားခွဲ
                <span class="text-red-500">*</span>
            </x-ui.field.label>

            <input type="hidden" name="category" x-model="category">

            <x-ui.select
                x-ref="categorySelect"
                :default-value="$defaultCategory"
                x-on:change="category = $event.detail.value"
            >
                <x-ui.select.trigger>
                    <x-ui.select.value placeholder="အမျိုးအစားရွေးချယ်ပါ" />
                </x-ui.select.trigger>

                <x-ui.select.content>
                    <template x-if="transactionType === 'income'">
                        <div>
                            <x-ui.select.item value="သီးနှံရောင်းရငွေ">
                                သီးနှံရောင်းရငွေ
                            </x-ui.select.item>

                            <x-ui.select.item value="အခြားဝင်ငွေ">
                                အခြားဝင်ငွေ
                            </x-ui.select.item>
                        </div>
                    </template>

                    <template x-if="transactionType === 'expense'">
                        <div>
                            <x-ui.select.item value="မြေငှားခ">
                                မြေငှားခ
                            </x-ui.select.item>

                            <x-ui.select.item value="ရေ/မီးခ">
                                ရေ / မီးခ
                            </x-ui.select.item>

                            <x-ui.select.item value="သယ်ယူပို့ဆောင်ခ">
                                သယ်ယူပို့ဆောင်ခ
                            </x-ui.select.item>

                            <x-ui.select.item value="စက်ပစ္စည်းပြုပြင်ခ">
                                စက်ပစ္စည်းပြုပြင်ခ
                            </x-ui.select.item>

                            <x-ui.select.item value="အခြားအသုံးစရိတ်">
                                အခြားအသုံးစရိတ်
                            </x-ui.select.item>
                        </div>
                    </template>
                </x-ui.select.content>
            </x-ui.select>
        </x-ui.field>

        {{-- Title --}}
        <x-ui.field>
            <x-ui.field.label for="title">
                စာရင်းအမည်
                <span class="text-red-500">*</span>
            </x-ui.field.label>

            <x-ui.input
                id="title"
                type="text"
                name="title"
                :value="old('title', $transaction->title)"
                maxlength="255"
                required
                placeholder="ဥပမာ - စပါးရောင်းရငွေ"
            />
        </x-ui.field>

        {{-- Amount and Date --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Amount --}}
            <x-ui.field>
                <x-ui.field.label for="amount">
                    ငွေပမာဏ (ကျပ်)
                    <span class="text-red-500">*</span>
                </x-ui.field.label>

                <x-ui.input
                    id="amount"
                    type="number"
                    name="amount"
                    :value="old('amount', $transaction->amount)"
                    min="0.01"
                    step="0.01"
                    required
                    placeholder="ဥပမာ - 500000"
                />
            </x-ui.field>

            {{-- Date --}}
            <x-ui.field>
                <x-ui.field.label for="transaction_date">
                    စာရင်းရက်စွဲ
                    <span class="text-red-500">*</span>
                </x-ui.field.label>

                <div
                    class="relative"
                    x-init="
                        window.flatpickr($el.querySelector('input'), {
                            mode: 'single',
                            dateFormat: 'Y-m-d',
                            altInput: true,
                            altFormat: 'd/m/Y',
                            defaultDate: '{{ $transactionDate }}'
                        })
                    "
                >
                    <x-ui.input
                        id="transaction_date"
                        type="text"
                        name="transaction_date"
                        :value="$transactionDate"
                        placeholder="ရက်စွဲရွေးချယ်ပါ"
                        class="pe-10"
                        required
                    />

                    <span class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                        <x-svg.calendar class="size-5" />
                    </span>
                </div>
            </x-ui.field>

        </div>

        {{-- Farm --}}
        <x-ui.field>
            <x-ui.field.label>
                သက်ဆိုင်ရာခြံ
            </x-ui.field.label>

            <input type="hidden" name="farm_id" x-model="farmId">

            <x-ui.select
                :default-value="$defaultFarmId"
                x-on:change="updateFarm($event.detail.value)"
            >
                <x-ui.select.trigger>
                    <x-ui.select.value placeholder="ခြံမရွေးလည်းရပါတယ်" />
                </x-ui.select.trigger>

                <x-ui.select.content>
                    @foreach ($farms as $farm)
                        <x-ui.select.item value="{{ $farm->id }}">
                            {{ $farm->farm_name }}
                        </x-ui.select.item>
                    @endforeach
                </x-ui.select.content>
            </x-ui.select>
        </x-ui.field>

        {{-- Crop --}}
        <x-ui.field>
            <x-ui.field.label>
                သက်ဆိုင်ရာသီးနှံ
            </x-ui.field.label>

            <input type="hidden" name="crop_id" x-model="cropId">

            <x-ui.select
                x-ref="cropSelect"
                :default-value="$defaultCropId"
                x-on:change="cropId = $event.detail.value"
            >
                <x-ui.select.trigger>
                    <x-ui.select.value placeholder="သီးနှံမရွေးလည်းရပါတယ်" />
                </x-ui.select.trigger>

                <x-ui.select.content>
                    @foreach ($farms as $farm)
                        @foreach ($farm->crops as $crop)
                            <x-ui.select.item
                                value="{{ $crop->id }}"
                                x-show="!farmId || farmId === '{{ $farm->id }}'"
                            >
                                {{ $farm->farm_name }} -
                                {{ $crop->cropType?->name_mm ?? $crop->cropType?->name ?? 'သီးနှံ' }}
                            </x-ui.select.item>
                        @endforeach
                    @endforeach
                </x-ui.select.content>
            </x-ui.select>
        </x-ui.field>

        {{-- Notes --}}
        <x-ui.field>
            <x-ui.field.label for="notes">
                မှတ်ချက်
            </x-ui.field.label>

            <x-ui.textarea
                id="notes"
                name="notes"
                rows="4"
                maxlength="2000"
                placeholder="လိုအပ်ပါက မှတ်ချက်ရေးသားပါ..."
            >{{ old('notes', $transaction->notes) }}</x-ui.textarea>
        </x-ui.field>

        {{-- Buttons --}}
        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 dark:border-gray-800 sm:flex-row sm:justify-end">

            <a
                href="{{ route('farmer.transactions.index') }}"
                class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 px-5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
            >
                မလုပ်တော့ပါ
            </a>

            <button
                type="submit"
                class="inline-flex h-11 items-center justify-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
            >
                ပြင်ဆင်ချက်သိမ်းမည်
            </button>

        </div>

    </form>
</div>

@endsection
