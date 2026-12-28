
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                    လုပ်ငန်းမှတ်တမ်းများ
                </h1>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ $crop->cropType->name_mm ?: $crop->cropType->name }}
                    -
                    {{ $crop->farm->farm_name }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('farmer.crops.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    သီးနှံစာရင်းသို့ ပြန်သွားရန်
                </a>

                <a href="{{ route('farmer.crops.activities.create', $crop) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-green-700 px-4 py-2.5 text-sm font-medium text-white hover:bg-green-800">
                    + လုပ်ငန်းမှတ်တမ်းထည့်ရန်
                </a>
            </div>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-900 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Crop Information --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    သီးနှံအမည်
                </p>

                <p class="mt-2 text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $crop->cropType->name_mm ?: $crop->cropType->name }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    စိုက်ခင်း
                </p>

                <p class="mt-2 text-lg font-semibold text-gray-800 dark:text-white">
                    {{ $crop->farm->farm_name }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    စိုက်ပျိုးဧရိယာ
                </p>

                <p class="mt-2 text-lg font-semibold text-gray-800 dark:text-white">
                    {{ number_format((float) $crop->planted_area_acres, 2) }} ဧက
                </p>
            </div>

        </div>

        {{-- Activity Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">

            <div class="border-b border-gray-200 px-5 py-4 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                    လုပ်ငန်းမှတ်တမ်းစာရင်း
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    လုပ်ဆောင်ခဲ့သော စိုက်ပျိုးရေးလုပ်ငန်းများကို ကြည့်ရှုနိုင်ပါသည်။
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-4 font-medium">စဉ်</th>
                            <th class="px-5 py-4 font-medium">လုပ်ငန်းအမည်</th>
                            <th class="px-5 py-4 font-medium">စတင်သည့်နေ့</th>
                            <th class="px-5 py-4 font-medium">ပြီးဆုံးသည့်နေ့</th>
                            <th class="px-5 py-4 font-medium">အသုံးပြုသည့်ပစ္စည်း</th>
                            <th class="px-5 py-4 text-right font-medium">ကုန်ကျစရိတ်</th>
                            <th class="px-5 py-4 text-center font-medium">လုပ်ဆောင်ချက်</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                        @forelse ($activities as $activity)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">

                                <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                                    {{ $activities->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-800 dark:text-white">
                                        {{ $activity->activity_name }}
                                    </p>

                                    @if ($activity->method)
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                            {{ $activity->method }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $activity->start_date?->format('d/m/Y') }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    {{ $activity->end_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">
                                    @if ($activity->material_name)
                                        {{ $activity->material_name }}

                                        @if ($activity->quantity)
                                            <span class="text-xs text-gray-500">
                                                ({{ number_format((float) $activity->quantity, 2) }}
                                                {{ $activity->unit }})
                                            </span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-right font-medium text-gray-800 dark:text-white">
                                    {{ number_format((float) $activity->cost, 2) }}
                                    <span class="text-xs text-gray-500">MMK</span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-3">

                                        {{-- View --}}
                                        <a href="{{ route('farmer.crops.activities.show', [$crop, $activity]) }}"
                                            class="font-medium text-green-600 hover:text-green-800 dark:text-green-400">
                                            ကြည့်ရန်
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('farmer.crops.activities.edit', [$crop, $activity]) }}"
                                            class="font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                            ပြင်ရန်
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('farmer.crops.activities.destroy', [$crop, $activity]) }}"
                                            method="POST"
                                            onsubmit="return confirm('ဤလုပ်ငန်းမှတ်တမ်းကို ဖျက်ရန် သေချာပါသလား။')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800 dark:text-red-400">
                                                ဖျက်ရန်
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="text-base font-medium text-gray-700 dark:text-gray-300">
                                        လုပ်ငန်းမှတ်တမ်း မရှိသေးပါ။
                                    </p>

                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        ဤသီးနှံအတွက် လုပ်ဆောင်ခဲ့သော လုပ်ငန်းများကို စတင်မှတ်တမ်းတင်နိုင်ပါပြီ။
                                    </p>

                                    <a href="{{ route('farmer.crops.activities.create', $crop) }}"
                                        class="mt-4 inline-flex rounded-lg bg-green-700 px-4 py-2 text-sm font-medium text-white hover:bg-green-800">
                                        + ပထမဆုံးမှတ်တမ်းထည့်ရန်
                                    </a>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($activities->hasPages())
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    {{ $activities->links() }}
                </div>
            @endif

        </div>

    </div>
@endsection
