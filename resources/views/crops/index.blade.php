
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- စာမျက်နှာခေါင်းစဉ် --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                    သီးနှံစီမံခန့်ခွဲမှု
                </h1>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    သင့်စိုက်ခင်းများတွင် စိုက်ပျိုးထားသော သီးနှံများကို စီမံခန့်ခွဲပါ။
                </p>
            </div>

            <a href="{{ route('farmer.crops.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-green-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                + သီးနှံအသစ် ထည့်ရန်
            </a>
        </div>

        {{-- အောင်မြင်ကြောင်း အသိပေးချက် --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- သီးနှံစာရင်းဇယား --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="overflow-x-auto">
                <table class="w-full min-w-[1100px] text-left text-sm">

                    <thead class="bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-5 py-4 font-medium">စဉ်</th>
                            <th class="px-5 py-4 font-medium">သီးနှံအမည်</th>
                            <th class="px-5 py-4 font-medium">စိုက်ခင်း</th>
                            <th class="px-5 py-4 font-medium">စိုက်ဧက</th>
                            <th class="px-5 py-4 font-medium">စိုက်ပျိုးနည်းလမ်း</th>
                            <th class="px-5 py-4 font-medium">စိုက်ပျိုးရာသီ</th>
                            <th class="px-5 py-4 font-medium">စိုက်ပျိုးသည့်နေ့</th>
                            <th class="px-5 py-4 font-medium">အခြေအနေ</th>
                            <th class="px-5 py-4 text-center font-medium">လုပ်ဆောင်ချက်</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">

                        @forelse ($crops as $crop)
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/[0.02]">

                                {{-- စဉ် --}}
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-400">
                                    {{ $crops->firstItem() + $loop->index }}
                                </td>

                                {{-- သီးနှံအမည် --}}
                                <td class="px-5 py-4">
                                    <div class="font-medium text-gray-800 dark:text-white">
                                        {{ $crop->cropType->name_mm ?: $crop->cropType->name }}
                                    </div>
                                </td>

                                {{-- စိုက်ခင်း --}}
                                <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $crop->farm->farm_name }}
                                </td>

                                {{-- စိုက်ဧက --}}
                                <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                    {{ number_format((float) $crop->planted_area_acres, 2) }} ဧက
                                </td>

                                {{-- စိုက်ပျိုးနည်းလမ်း --}}
                                <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                    @switch($crop->planting_method)
                                        @case('direct_seeding')
                                            တိုက်ရိုက်မျိုးစေ့ချစိုက်ပျိုးခြင်း
                                            @break

                                        @case('transplanting')
                                            ပျိုးထောင်ပြီး ပြောင်းစိုက်ပျိုးခြင်း
                                            @break

                                        @default
                                            မသတ်မှတ်ရသေးပါ
                                    @endswitch
                                </td>

                                {{-- စိုက်ပျိုးရာသီ --}}
                                <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                    @switch($crop->season)
                                        @case('rainy')
                                            မိုးရာသီ
                                            @break
                                        @case('winter')
                                            ဆောင်းရာသီ
                                            @break
                                        @case('summer')
                                            နွေရာသီ
                                            @break
                                        @default
                                            မသတ်မှတ်ရသေးပါ
                                    @endswitch
                                </td>

                                {{-- စိုက်ပျိုးသည့်နေ့ --}}
                                <td class="px-5 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $crop->planting_date?->format('d/m/Y') ?? '-' }}
                                </td>

                                {{-- စိုက်ပျိုးမှုအခြေအနေ --}}
                                <td class="px-5 py-4">
                                    @php
                                        $statusStyles = [
                                            'planned' => 'bg-blue-100 text-blue-700',
                                            'growing' => 'bg-green-100 text-green-700',
                                            'harvested' => 'bg-purple-100 text-purple-700',
                                            'failed' => 'bg-red-100 text-red-700',
                                        ];

                                        $statusLabels = [
                                            'planned' => 'စိုက်ပျိုးရန် စီစဉ်ထားသည်',
                                            'growing' => 'စိုက်ပျိုးဆဲ',
                                            'harvested' => 'ရိတ်သိမ်းပြီး',
                                            'failed' => 'သီးနှံပျက်စီးခဲ့သည်',
                                        ];
                                    @endphp

                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-medium {{ $statusStyles[$crop->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statusLabels[$crop->status] ?? $crop->status }}
                                    </span>
                                </td>

                                {{-- လုပ်ဆောင်ချက် --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-center gap-3">

                                        {{-- လုပ်ငန်းမှတ်တမ်း --}}
                                        <a href="{{ route('farmer.crops.activities.index', $crop) }}"
                                            class="whitespace-nowrap text-green-600 hover:text-green-800">
                                            လုပ်ငန်းမှတ်တမ်း
                                        </a>

                                        {{-- ပြင်ဆင်ရန် --}}
                                        <a href="{{ route('farmer.crops.edit', $crop) }}"
                                            class="whitespace-nowrap text-blue-600 hover:text-blue-800">
                                            ပြင်ဆင်ရန်
                                        </a>

                                        {{-- ဖျက်ရန် --}}
                                        <form action="{{ route('farmer.crops.destroy', $crop) }}"
                                            method="POST"
                                            onsubmit="return confirm('ဤသီးနှံမှတ်တမ်းကို ဖျက်ရန် သေချာပါသလား?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="whitespace-nowrap text-red-600 hover:text-red-800">
                                                ဖျက်ရန်
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-12 text-center">
                                    <div class="text-gray-500 dark:text-gray-400">
                                        <p class="text-lg font-medium">
                                            သီးနှံမှတ်တမ်း မရှိသေးပါ။
                                        </p>

                                        <p class="mt-1 text-sm">
                                            သင့်စိုက်ခင်းအတွက် ပထမဆုံး သီးနှံမှတ်တမ်းကို ထည့်သွင်းလိုက်ပါ။
                                        </p>

                                        <a href="{{ route('farmer.crops.create') }}"
                                            class="mt-4 inline-flex rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700">
                                            ပထမဆုံး သီးနှံမှတ်တမ်း ထည့်ရန်
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- စာမျက်နှာခွဲခြားမှု --}}
            @if ($crops->hasPages())
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    {{ $crops->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
