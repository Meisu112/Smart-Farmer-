
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- Page Heading --}}
        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Farmer Dashboard
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                မင်္ဂလာပါ {{ auth()->user()->name }}။
                သင့်စိုက်ပျိုးရေးလုပ်ငန်းများ၏ အခြေအနေကို ကြည့်ရှုနိုင်ပါသည်။
            </p>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- My Farms --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            ကျွန်ုပ်၏ စိုက်ခင်းများ
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ number_format($totalFarms ?? 0) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01" />
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    မှတ်ပုံတင်ထားသော စိုက်ခင်းစုစုပေါင်း
                </p>
            </div>

            {{-- Total Land Area --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            စိုက်ခင်းဧရိယာ စုစုပေါင်း
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ number_format((float) ($totalLandArea ?? 0), 2) }}
                            <span class="text-sm font-medium">ဧက</span>
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 4h16v16H4zM4 9h5M9 4v5M15 4v5M20 9h-5M4 15h5M9 20v-5M15 20v-5M20 15h-5" />
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    စိုက်ခင်းအားလုံး၏ ဧရိယာပေါင်း
                </p>
            </div>

            {{-- Active Crops --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            စိုက်ပျိုးဆဲ သီးနှံ
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                            {{ number_format($activeCrops ?? 0) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 22V12m0 0C7 12 4 9 4 4c5 0 8 3 8 8Zm0 0c0-5 3-8 8-8 0 5-3 8-8 8Z" />
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    လက်ရှိ စိုက်ပျိုးနေသော သီးနှံအရေအတွက်
                </p>
            </div>

            {{-- Farm Activities --}}
            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            စိုက်ပျိုးရေးလုပ်ငန်းမှတ်တမ်း
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                            0
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                    မှတ်တမ်းတင်ထားသော စိုက်ပျိုးရေးလုပ်ငန်းများ
                </p>
            </div>

        </div>

        {{-- Main Dashboard Content --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

            {{-- Expenses and Income --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                    ဝင်ငွေနှင့် အသုံးစရိတ်
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    သင့်စိုက်ပျိုးရေးလုပ်ငန်း၏ ဝင်ငွေနှင့် ကုန်ကျစရိတ်များကို ကြည့်ရှုပါ။
                </p>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-lg bg-green-50 p-5 dark:bg-green-900/20">
                        <p class="text-sm text-green-700 dark:text-green-400">
                            စုစုပေါင်း ဝင်ငွေ
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-green-700 dark:text-green-400">
                            0 ကျပ်
                        </h3>
                    </div>

                    <div class="rounded-lg bg-red-50 p-5 dark:bg-red-900/20">
                        <p class="text-sm text-red-700 dark:text-red-400">
                            စုစုပေါင်း အသုံးစရိတ်
                        </p>

                        <h3 class="mt-2 text-2xl font-bold text-red-700 dark:text-red-400">
                            0 ကျပ်
                        </h3>
                    </div>

                </div>
            </div>

            {{-- Weather Information --}}
            <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                    ရာသီဥတု အချက်အလက်
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    သင့်စိုက်ခင်းတည်နေရာအလိုက် ရာသီဥတုအခြေအနေ။
                </p>

                <div class="mt-6 flex flex-col items-center justify-center rounded-lg bg-green-50 px-4 py-8 text-center dark:bg-green-900/20">
                    <svg class="h-12 w-12 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.05 16.95l-1.42 1.42m12.72 0-1.42-1.42M7.05 7.05 5.64 5.64M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                    </svg>

                    <h3 class="mt-3 font-semibold text-gray-800 dark:text-white">
                        ရာသီဥတုအချက်အလက် မရရှိသေးပါ။
                    </h3>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        ရာသီဥတုစနစ်နှင့် ချိတ်ဆက်ပြီးပါက အချက်အလက်များကို ဤနေရာတွင် ဖော်ပြပေးပါမည်။
                    </p>
                </div>
            </div>

        </div>

        {{-- Getting Started --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                စတင်အသုံးပြုရန်
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Smart Farmer Assistant ဖြင့် သင့်စိုက်ပျိုးရေးလုပ်ငန်းကို စတင်စီမံခန့်ခွဲပါ။
            </p>

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <h3 class="font-medium text-gray-800 dark:text-white">
                        ၀၁။ စိုက်ခင်းမှတ်ပုံတင်ပါ
                    </h3>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        စိုက်ခင်းအမည်၊ တည်နေရာနှင့် မြေဧရိယာကို ထည့်သွင်းပါ။
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <h3 class="font-medium text-gray-800 dark:text-white">
                        ၀၂။ သီးနှံများကို စီမံပါ
                    </h3>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        စိုက်ပျိုးထားသော သီးနှံများနှင့် စိုက်ပျိုးရေးလုပ်ငန်းများကို မှတ်တမ်းတင်ပါ။
                    </p>
                </div>

                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <h3 class="font-medium text-gray-800 dark:text-white">
                        ၀၃။ ငွေစာရင်းများ မှတ်တမ်းတင်ပါ
                    </h3>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        စိုက်ပျိုးရေးလုပ်ငန်းမှ ဝင်ငွေနှင့် အသုံးစရိတ်များကို မှတ်တမ်းတင်ပါ။
                    </p>
                </div>

            </div>
        </div>

    </div>
@endsection
