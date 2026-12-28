
@extends('layouts.app')

@section('content')

<div
    class="space-y-6"
    x-data="{
        deleteUrl: '',
        deleteTitle: '',
        showDeleteModal: false,

        openDeleteModal(url, title) {
            this.deleteUrl = url;
            this.deleteTitle = title;
            this.showDeleteModal = true;
        },

        closeDeleteModal() {
            this.showDeleteModal = false;
            this.deleteUrl = '';
            this.deleteTitle = '';
        }
    }"
>

    {{-- Page Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">
                ဝင်ငွေ နှင့် အသုံးစရိတ်
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                စိုက်ပျိုးရေးလုပ်ငန်း၏ ငွေကြေးစာရင်းများ
            </p>
        </div>

        <a
            href="{{ route('farmer.transactions.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-green-600 px-5 py-3 text-sm font-medium text-white hover:bg-green-700"
        >
            + စာရင်းအသစ်ထည့်ရန်
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-700 dark:bg-green-500/10 dark:text-green-400">
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        {{-- Income --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                စုစုပေါင်းဝင်ငွေ
            </p>

            <h2 class="mt-3 text-2xl font-bold text-green-600">
                {{ number_format((float) $totalIncome) }} ကျပ်
            </h2>
        </div>

        {{-- Expense --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                စုစုပေါင်းအသုံးစရိတ်
            </p>

            <h2 class="mt-3 text-2xl font-bold text-red-500">
                {{ number_format((float) $totalExpense) }} ကျပ်
            </h2>

            <p class="mt-2 text-xs text-gray-400">
                လုပ်ငန်းကုန်ကျစရိတ်
                {{ number_format((float) $activityExpense) }} ကျပ် အပါအဝင်
            </p>
        </div>

        {{-- Balance --}}
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                အမြတ် / အရှုံး
            </p>

            <h2 class="mt-3 text-2xl font-bold {{ $balance >= 0 ? 'text-green-600' : 'text-red-500' }}">
                {{ number_format((float) $balance) }} ကျပ်
            </h2>
        </div>

    </div>

    {{-- Search & Filter --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="mb-5">
            <h3 class="font-semibold text-gray-800 dark:text-white">
                ငွေစာရင်းရှာဖွေရန်
            </h3>

            
        </div>

        <form action="{{ route('farmer.transactions.index') }}" method="GET">

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Search --}}
                <x-ui.field>
                    <x-ui.field.label for="search">
                        စာရင်းရှာရန်
                    </x-ui.field.label>

                    <x-ui.input
                        id="search"
                        type="text"
                        name="search"
                        :value="$search"
                        placeholder="စာရင်းအမည်၊ အမျိုးအစား..."
                    />
                </x-ui.field>

                {{-- Transaction Type --}}
                <x-ui.field>
                    <x-ui.field.label for="type">
                        စာရင်းအမျိုးအစား
                    </x-ui.field.label>

                    <select
                        id="type"
                        name="type"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">အားလုံး</option>

                        <option value="income" @selected($type === 'income')>
                            ဝင်ငွေ
                        </option>

                        <option value="expense" @selected($type === 'expense')>
                            အသုံးစရိတ်
                        </option>
                    </select>
                </x-ui.field>

                {{-- Start Date --}}
                <x-ui.field>
                    <x-ui.field.label for="date_from">
                        စတင်ရက်
                    </x-ui.field.label>

                    <div
                        class="relative"
                        x-init="
                            window.flatpickr($el.querySelector('input'), {
                                mode: 'single',
                                dateFormat: 'Y-m-d',
                                altInput: true,
                                altFormat: 'd/m/Y'
                            })
                        "
                    >
                        <x-ui.input
                            id="date_from"
                            type="text"
                            name="date_from"
                            :value="$dateFrom"
                            placeholder="စတင်ရက်ရွေးပါ"
                            class="pe-10"
                        />

                        <span class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <x-svg.calendar class="size-5" />
                        </span>
                    </div>
                </x-ui.field>

                {{-- End Date --}}
                <x-ui.field>
                    <x-ui.field.label for="date_to">
                        ဆုံးရက်
                    </x-ui.field.label>

                    <div
                        class="relative"
                        x-init="
                            window.flatpickr($el.querySelector('input'), {
                                mode: 'single',
                                dateFormat: 'Y-m-d',
                                altInput: true,
                                altFormat: 'd/m/Y'
                            })
                        "
                    >
                        <x-ui.input
                            id="date_to"
                            type="text"
                            name="date_to"
                            :value="$dateTo"
                            placeholder="ဆုံးရက်ရွေးပါ"
                            class="pe-10"
                        />

                        <span class="pointer-events-none absolute end-3.5 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">
                            <x-svg.calendar class="size-5" />
                        </span>
                    </div>
                </x-ui.field>

            </div>

            {{-- Filter Buttons --}}
            <div class="mt-5 flex flex-wrap justify-end gap-3">

                <a
                    href="{{ route('farmer.transactions.index') }}"
                    class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
                >
                    ပြန်ရှင်းရန်
                </a>

                <button
                    type="submit"
                    class="inline-flex h-10 items-center justify-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white hover:bg-brand-600"
                >
                    ရှာဖွေမည်
                </button>

            </div>

        </form>
    </div>

    {{-- Transaction Table --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

        <div class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">

            <h3 class="font-semibold text-gray-800 dark:text-white">
                ငွေစာရင်းမှတ်တမ်းများ
            </h3>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                စုစုပေါင်း {{ number_format($transactions->total()) }} ခု
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-sm">

                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr class="text-left text-gray-600 dark:text-gray-300">

                        <th class="px-5 py-4">ရက်စွဲ</th>
                        <th class="px-5 py-4">အမျိုးအစား</th>
                        <th class="px-5 py-4">စာရင်းအမည်</th>
                        <th class="px-5 py-4">ခြံ</th>
                        <th class="px-5 py-4">သီးနှံ</th>
                        <th class="px-5 py-4 text-right">ငွေပမာဏ</th>
                        <th class="px-5 py-4 text-center">လုပ်ဆောင်ချက်</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                    @forelse($transactions as $transaction)

                        <tr class="text-gray-700 dark:text-gray-300">

                            {{-- Date --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $transaction->transaction_date->format('d-m-Y') }}
                            </td>

                            {{-- Type --}}
                            <td class="px-5 py-4">
                                @if($transaction->transaction_type === 'income')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700 dark:bg-green-500/10 dark:text-green-400">
                                        ဝင်ငွေ
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700 dark:bg-red-500/10 dark:text-red-400">
                                        အသုံးစရိတ်
                                    </span>
                                @endif
                            </td>

                            {{-- Title --}}
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800 dark:text-white">
                                    {{ $transaction->title }}
                                </div>

                                <div class="mt-1 text-xs text-gray-400">
                                    {{ $transaction->category }}
                                </div>
                            </td>

                            {{-- Farm --}}
                            <td class="px-5 py-4">
                                {{ $transaction->farm?->farm_name ?? '-' }}
                            </td>

                            {{-- Crop --}}
                            <td class="px-5 py-4">
                                {{ $transaction->crop?->cropType?->name_mm
                                    ?? $transaction->crop?->cropType?->name
                                    ?? '-' }}
                            </td>

                            {{-- Amount --}}
                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold {{ $transaction->transaction_type === 'income' ? 'text-green-600' : 'text-red-500' }}">
                                {{ number_format((float) $transaction->amount) }} ကျပ်
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a
                                        href="{{ route('farmer.transactions.edit', $transaction) }}"
                                        class="text-blue-600 hover:underline"
                                    >
                                        ပြင်ဆင်ရန်
                                    </a>

                                    <button
                                        type="button"
                                        @click="openDeleteModal(
                                            '{{ route('farmer.transactions.destroy', $transaction) }}',
                                            @js($transaction->title)
                                        )"
                                        class="text-red-600 hover:underline"
                                    >
                                        ဖျက်ရန်
                                    </button>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">

                                <p class="text-gray-500 dark:text-gray-400">
                                    ရှာဖွေထားသော ငွေစာရင်းမှတ်တမ်း မရှိပါ။
                                </p>

                                <a
                                    href="{{ route('farmer.transactions.create') }}"
                                    class="mt-3 inline-block text-sm font-medium text-green-600 hover:underline"
                                >
                                    စာရင်းအသစ်ထည့်ရန်
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                {{ $transactions->links() }}
            </div>
        @endif

    </div>

    {{-- Delete Confirmation Modal --}}
    <div
        x-cloak
        x-show="showDeleteModal"
        x-transition.opacity
        @keydown.escape.window="closeDeleteModal()"
        class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/50 p-4"
    >

        <div
            @click.outside="closeDeleteModal()"
            x-transition
            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-gray-900"
        >

            {{-- Modal Icon --}}
            <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-red-100 dark:bg-red-500/10">

                <svg
                    class="size-7 text-red-600"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"
                    />
                </svg>

            </div>

            {{-- Modal Content --}}
            <div class="mt-4 text-center">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    စာရင်းဖျက်ရန် အတည်ပြုပါ
                </h3>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">

                    <span
                        class="font-semibold text-gray-800 dark:text-white"
                        x-text="deleteTitle"
                    ></span>

                    ဆိုသောစာရင်းကို ဖျက်မှာ သေချာပါသလား။

                </p>

                <p class="mt-2 text-xs text-red-500">
                    ဖျက်ပြီးပါက စာရင်းမှတ်တမ်းမှ ပျောက်သွားပါမည်။
                </p>

            </div>

            {{-- Modal Buttons --}}
            <div class="mt-6 flex justify-center gap-3">

                <button
                    type="button"
                    @click="closeDeleteModal()"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 px-5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-white/[0.03]"
                >
                    မဖျက်တော့ပါ
                </button>

                <form :action="deleteUrl" method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="inline-flex h-11 items-center justify-center rounded-lg bg-red-600 px-5 text-sm font-medium text-white hover:bg-red-700"
                    >
                        ဖျက်မည်
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
