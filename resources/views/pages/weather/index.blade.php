
@extends('layouts.app')

@section('content')
@php
    $weatherDescriptions = [
        0 => ['နေသာ', '☀️'],
        1 => ['အများအားဖြင့် နေသာ', '🌤️'],
        2 => ['တိမ်အသင့်အတင့်', '⛅'],
        3 => ['တိမ်ထူ', '☁️'],
        45 => ['မြူထူ', '🌫️'],
        48 => ['မြူထူ', '🌫️'],
        51 => ['မိုးဖွဲ', '🌦️'],
        53 => ['မိုးဖွဲ', '🌦️'],
        55 => ['မိုးဖွဲများ', '🌧️'],
        61 => ['မိုးအနည်းငယ်ရွာ', '🌧️'],
        63 => ['မိုးအသင့်အတင့်ရွာ', '🌧️'],
        65 => ['မိုးသည်းထန်စွာရွာ', '🌧️'],
        80 => ['မိုးတစ်ခါတစ်ရံရွာ', '🌦️'],
        81 => ['မိုးရွာနိုင်ခြေရှိ', '🌧️'],
        82 => ['မိုးသည်းထန်နိုင်', '⛈️'],
        95 => ['မိုးကြိုးမုန်တိုင်း', '⛈️'],
    ];

    $currentCode = $weather['weather_code'] ?? null;
    $currentDescription = $weatherDescriptions[$currentCode] ?? ['အချက်အလက်မရှိ', '🌤️'];
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
            ရာသီဥတုအခြေအနေ
        </h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            မိမိလယ်ယာတည်နေရာအလိုက် လက်ရှိရာသီဥတုနှင့် ရှေ့လာမည့် ၇ ရက်စာ ခန့်မှန်းချက်
        </p>
    </div>

    {{-- Farm Selection --}}
    @if ($farms->isNotEmpty())
        <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-800 dark:bg-white/[0.03]">

            <form method="GET" action="{{ route('farmer.weather') }}">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end">

                    <div class="w-full sm:max-w-md">
                        <label for="farm_id"
                               class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            လယ်ယာရွေးချယ်ပါ
                        </label>

                        <select
                            id="farm_id"
                            name="farm_id"
                            onchange="this.form.submit()"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                        >
                            @foreach ($farms as $farm)
                                <option
                                    value="{{ $farm->id }}"
                                    @selected($selectedFarm?->id === $farm->id)
                                >
                                    {{ $farm->farm_name }} - {{ $farm->location }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    

                </div>
            </form>

        </div>
    @endif

    {{-- Selected Location --}}
    @if ($locationName)
        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <span>📍</span>
            <span>{{ $locationName }}</span>
        </div>
    @endif

    {{-- Error --}}
    @if ($error)
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-300">
            {{ $error }}
        </div>
    @endif

    @if ($weather)

        {{-- Current Weather --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="grid grid-cols-1 items-center gap-6 md:grid-cols-2">

                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        လက်ရှိရာသီဥတု
                    </p>

                    <div class="mt-3 flex items-center gap-4">
                        <span class="text-6xl">
                            {{ $currentDescription[1] }}
                        </span>

                        <div>
                            <h2 class="text-5xl font-bold text-gray-800 dark:text-white">
                                {{ round($weather['temperature_2m'] ?? 0) }}°C
                            </h2>

                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $currentDescription[0] }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                        ခံစားရသောအပူချိန်
                        <span class="font-semibold text-gray-800 dark:text-white">
                            {{ round($weather['apparent_temperature'] ?? 0) }}°C
                        </span>
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">

                    <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
                        <p class="text-sm text-gray-500 dark:text-gray-400">စိုထိုင်းဆ</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $weather['relative_humidity_2m'] ?? '--' }}%
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
                        <p class="text-sm text-gray-500 dark:text-gray-400">လေတိုက်နှုန်း</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $weather['wind_speed_10m'] ?? '--' }}
                            <span class="text-sm font-normal">km/h</span>
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
                        <p class="text-sm text-gray-500 dark:text-gray-400">မိုးရေချိန်</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $weather['precipitation'] ?? '--' }}
                            <span class="text-sm font-normal">mm</span>
                        </p>
                    </div>

                    <div class="rounded-xl bg-gray-50 p-4 dark:bg-gray-800">
                        <p class="text-sm text-gray-500 dark:text-gray-400">မိုးရွာသွန်းမှု</p>
                        <p class="mt-2 text-2xl font-semibold text-gray-800 dark:text-white">
                            {{ $weather['rain'] ?? '--' }}
                            <span class="text-sm font-normal">mm</span>
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- 7 Days Forecast --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">

            <div class="mb-5">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                    ၇ ရက်စာ ရာသီဥတုခန့်မှန်းချက်
                </h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    နေ့စဉ် အပူချိန်နှင့် မိုးရွာနိုင်ခြေ
                </p>
            </div>

            <div class="space-y-3">
                @forelse ($forecast as $day)
                    @php
                        $code = $day['weather_code'];
                        $description = $weatherDescriptions[$code] ?? ['အချက်အလက်မရှိ', '🌤️'];
                    @endphp

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-gray-50 p-4 dark:bg-gray-800">

                        <div class="min-w-[110px]">
                            <p class="font-medium text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($day['date'])->locale('my')->translatedFormat('D, d M') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-2xl">{{ $description[1] }}</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $description[0] }}
                            </span>
                        </div>

                        <div class="text-sm">
                            <span class="font-semibold text-gray-800 dark:text-white">
                                {{ round($day['temperature_max'] ?? 0) }}°C
                            </span>
                            <span class="ml-2 text-gray-500 dark:text-gray-400">
                                {{ round($day['temperature_min'] ?? 0) }}°C
                            </span>
                        </div>

                        <div class="text-sm text-blue-600 dark:text-blue-400">
                            💧 {{ $day['rain_probability'] ?? 0 }}%
                        </div>

                    </div>

                @empty
                    <p class="py-6 text-center text-sm text-gray-500">
                        ခန့်မှန်းချက်အချက်အလက် မရှိသေးပါ။
                    </p>
                @endforelse
            </div>
        </div>

    @endif

    <p class="text-xs text-gray-400">
        ရာသီဥတုအချက်အလက်ရင်းမြစ် - Open-Meteo
    </p>

</div>
@endsection
