
@extends('layouts.app')

@section('content')
<div class="space-y-6 p-4 md:p-6">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-gray-800 dark:text-white">
                လုပ်ငန်းမှတ်တမ်း အသေးစိတ်
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                လုပ်ငန်းအချက်အလက်များနှင့် ကုန်ကျစရိတ်များကို ကြည့်ရှုရန်
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('farmer.crops.activities.edit', [$crop, $cropActivity]) }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                ပြင်ရန်
            </a>

            <a href="{{ route('farmer.crops.activities.index', $crop) }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300">
                နောက်သို့
            </a>
        </div>
    </div>

    {{-- Crop Information --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            သီးနှံအချက်အလက်
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Farm အမည်</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $crop->farm->farm_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">သီးနှံအမည်</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $crop->cropType->name_mm ?? $crop->cropType->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">စိုက်ပျိုးဧရိယာ</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $crop->planted_area_acres }} ဧက
                </p>
            </div>
        </div>
    </div>

    {{-- Activity Information --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            လုပ်ငန်းအချက်အလက်
        </h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">လုပ်ငန်းအမျိုးအစား</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $cropActivity->activity_name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">စတင်ရက်</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $cropActivity->start_date ? \Carbon\Carbon::parse($cropActivity->start_date)->format('d-m-Y') : '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">ပြီးဆုံးရက်</p>
                <p class="mt-1 font-medium text-gray-800 dark:text-white">
                    {{ $cropActivity->end_date ? \Carbon\Carbon::parse($cropActivity->end_date)->format('d-m-Y') : '-' }}
                </p>
            </div>

            @if($cropActivity->method)
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">လုပ်ဆောင်ပုံ</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $cropActivity->method }}
                    </p>
                </div>
            @endif

            @if($cropActivity->description)
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500 dark:text-gray-400">အခြားအချက်အလက်</p>
                    <p class="mt-1 font-medium text-gray-800 dark:text-white">
                        {{ $cropActivity->description }}
                    </p>
                </div>
            @endif

        </div>
    </div>

    {{-- Activity Steps --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            လုပ်ငန်းအဆင့်များ
        </h2>

        @forelse($cropActivity->steps as $index => $step)
            <div class="mb-4 rounded-lg border border-gray-200 p-4 last:mb-0 dark:border-gray-700">

                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-semibold text-gray-800 dark:text-white">
                        {{ $index + 1 }}. {{ $step->step_name }}
                    </h3>
                </div>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">စတင်ရက်</p>
                        <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">
                            {{ $step->start_date ? \Carbon\Carbon::parse($step->start_date)->format('d-m-Y') : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">ပြီးဆုံးရက်</p>
                        <p class="mt-1 text-sm text-gray-800 dark:text-gray-200">
                            {{ $step->end_date ? \Carbon\Carbon::parse($step->end_date)->format('d-m-Y') : '-' }}
                        </p>
                    </div>
                </div>

                {{-- Step Costs --}}
                @if($step->costs->isNotEmpty())
                    <div class="mt-4 overflow-x-auto">
                        <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                            ကုန်ကျစရိတ်
                        </p>

                        <table class="w-full min-w-[500px] text-sm">
                            <thead>
                                <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                                    <th class="px-3 py-2">အမျိုးအစား</th>
                                    <th class="px-3 py-2">ပစ္စည်း / အမည်</th>
                                    <th class="px-3 py-2 text-right">အရေအတွက်</th>
                                    <th class="px-3 py-2 text-right">ကျသင့်ငွေ</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($step->costs as $cost)
                                    <tr class="border-b border-gray-100 dark:border-gray-800">
                                        <td class="px-3 py-2">
                                            {{ $cost->cost_category }}
                                        </td>
                                        <td class="px-3 py-2">
                                            {{ $cost->item_name ?? '-' }}
                                        </td>
                                        <td class="px-3 py-2 text-right">
                                            {{ $cost->quantity ?? '-' }}
                                            {{ $cost->unit ?? '' }}
                                        </td>
                                        <td class="px-3 py-2 text-right">
                                            {{ number_format((float) $cost->amount) }} ကျပ်
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        @empty
            <p class="text-sm text-gray-500 dark:text-gray-400">
                လုပ်ငန်းအဆင့် မှတ်တမ်းမရှိသေးပါ။
            </p>
        @endforelse
    </div>

    {{-- Activity Level Costs --}}
    <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">
        <h2 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">
            အထွေထွေကုန်ကျစရိတ်
        </h2>

        @if($cropActivity->costs->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[500px] text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-left dark:border-gray-700">
                            <th class="px-3 py-2">အမျိုးအစား</th>
                            <th class="px-3 py-2">ပစ္စည်း / အမည်</th>
                            <th class="px-3 py-2 text-right">အရေအတွက်</th>
                            <th class="px-3 py-2 text-right">ကျသင့်ငွေ</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($cropActivity->costs as $cost)
                            <tr class="border-b border-gray-100 dark:border-gray-800">
                                <td class="px-3 py-2">{{ $cost->cost_category }}</td>
                                <td class="px-3 py-2">{{ $cost->item_name ?? '-' }}</td>
                                <td class="px-3 py-2 text-right">
                                    {{ $cost->quantity ?? '-' }} {{ $cost->unit ?? '' }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    {{ number_format((float) $cost->amount) }} ကျပ်
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">
                အထွေထွေကုန်ကျစရိတ် မရှိပါ။
            </p>
        @endif

        <div class="mt-5 border-t border-gray-200 pt-4 text-right dark:border-gray-700">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                စုစုပေါင်းကုန်ကျစရိတ်
            </p>
            <p class="mt-1 text-xl font-bold text-green-700 dark:text-green-400">
                {{ number_format((float) $cropActivity->cost) }} ကျပ်
            </p>
        </div>
    </div>

</div>
@endsection
