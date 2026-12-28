
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- Page Header --}}
        <div>
            <h1 class="mt-3 text-2xl font-semibold text-gray-800 dark:text-white">
                သီးနှံမှတ်တမ်း ပြင်ဆင်ရန်
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                သီးနှံစိုက်ပျိုးမှု မှတ်တမ်းကို ပြင်ဆင်ပါ။
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/20 dark:text-red-400">
                <p class="mb-2 font-semibold">
                    အချက်အလက်များ စစ်ဆေးရန် လိုအပ်ပါသည်။
                </p>

                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Edit Form --}}
        <form action="{{ route('farmer.crops.update', $crop) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                    {{-- Farm --}}
                    <div>
                        <label for="farm_id"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ခင်းရွေးချယ်ရန် <span class="text-red-500">*</span>
                        </label>

                        <select name="farm_id" id="farm_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <option value="">စိုက်ခင်းရွေးပါ</option>

                            @foreach ($farms as $farm)
                                <option value="{{ $farm->id }}"
                                    @selected(old('farm_id', $crop->farm_id) == $farm->id)>
                                    {{ $farm->farm_name }}
                                    ({{ number_format((float) $farm->area_acres, 2) }} acres)
                                </option>
                            @endforeach
                        </select>

                        @error('farm_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Crop Type --}}
                    <div>
                        <label for="crop_type_id"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            သီးနှံအမျိုးအစား <span class="text-red-500">*</span>
                        </label>

                        <select name="crop_type_id" id="crop_type_id" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <option value="">Choose Crop</option>

                            @foreach ($cropTypes as $cropType)
                                <option value="{{ $cropType->id }}"
                                    @selected(old('crop_type_id', $crop->crop_type_id) == $cropType->id)>
                                    {{ $cropType->name_mm }} ({{ ucfirst($cropType->name) }})
                                </option>
                            @endforeach
                        </select>

                        @error('crop_type_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Planting Method --}}
                    <div>
                        <label for="planting_method"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ပျိုးနည်းလမ်း <span class="text-red-500">*</span>
                        </label>

                        <select name="planting_method" id="planting_method" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <option value="">စိုက်ပျိုးနည်းလမ်း ရွေးပါ</option>

                            <option value="direct_seeding"
                                @selected(old('planting_method', $crop->planting_method) == 'direct_seeding')>
                                တိုက်ရိုက်မျိုးစေ့ချစိုက်ပျိုးခြင်း
                            </option>

                            <option value="transplanting"
                                @selected(old('planting_method', $crop->planting_method) == 'transplanting')>
                                ပျိုးထောင်ပြီး ပြောင်းစိုက်ပျိုးခြင်း
                            </option>
                        </select>

                        @error('planting_method')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Season --}}
                    <div>
                        <label for="season"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ပျိုးရာသီ
                        </label>

                        <select name="season" id="season"
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <option value="">Choose Season</option>

                            <option value="rainy"
                                @selected(old('season', $crop->season) == 'rainy')>
                                မိုးရာသီ
                            </option>

                            <option value="winter"
                                @selected(old('season', $crop->season) == 'winter')>
                                ဆောင်းရာသီ
                            </option>

                            <option value="summer"
                                @selected(old('season', $crop->season) == 'summer')>
                                နွေရာသီ
                            </option>
                        </select>

                        @error('season')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Planted Area --}}
                    <div>
                        <label for="planted_area_acres"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ပျိုးဧရိယာ (ဧက) <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                            name="planted_area_acres"
                            id="planted_area_acres"
                            step="0.01"
                            min="0.01"
                            value="{{ old('planted_area_acres', $crop->planted_area_acres) }}"
                            required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                        @error('planted_area_acres')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Planting Date --}}
                    <div>
                        <label for="planting_date"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ပျိုးသည့်နေ့ <span class="text-red-500">*</span>
                        </label>

                        <div class="relative"
                            x-init="window.flatpickr($el.querySelector('input'), {
                                mode: 'single',
                                dateFormat: 'Y-m-d',
                                altInput: true,
                                altFormat: 'd/m/Y',
                                allowInput: false
                            })">

                            <input type="text"
                                name="planting_date"
                                id="planting_date"
                                value="{{ old('planting_date', $crop->planting_date?->format('Y-m-d')) }}"
                                placeholder="DD/MM/YYYY"
                                required
                                readonly
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                <x-svg.calendar class="size-5" />
                            </span>
                        </div>

                        @error('planting_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label for="status"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            စိုက်ပျိုးမှုအခြေအနေ <span class="text-red-500">*</span>
                        </label>

                        <select name="status" id="status" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <option value="planned"
                                @selected(old('status', $crop->status) == 'planned')>
                                စိုက်ပျိုးရန် စီစဉ်ထားသည်
                            </option>

                            <option value="growing"
                                @selected(old('status', $crop->status) == 'growing')>
                                စိုက်ပျိုးဆဲ
                            </option>

                            <option value="harvested"
                                @selected(old('status', $crop->status) == 'harvested')>
                                ရိတ်သိမ်းပြီး
                            </option>

                            <option value="failed"
                                @selected(old('status', $crop->status) == 'failed')>
                                သီးနှံပျက်စီးခဲ့သည်
                            </option>
                        </select>

                        @error('status')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actual Harvest Date --}}
                    <div>
                        <label for="actual_harvest_date"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            အမှန်တကယ် ရိတ်သိမ်းသည့်နေ့
                        </label>

                        <div class="relative"
                            x-init="window.flatpickr($el.querySelector('input'), {
                                mode: 'single',
                                dateFormat: 'Y-m-d',
                                altInput: true,
                                altFormat: 'd/m/Y',
                                allowInput: false
                            })">

                            <input type="text"
                                name="actual_harvest_date"
                                id="actual_harvest_date"
                                value="{{ old('actual_harvest_date', $crop->actual_harvest_date?->format('Y-m-d')) }}"
                                placeholder="DD/MM/YYYY"
                                readonly
                                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 pr-10 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">

                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-gray-500">
                                <x-svg.calendar class="size-5" />
                            </span>
                        </div>

                        @error('actual_harvest_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Notes --}}
                    <div class="md:col-span-2">
                        <label for="notes"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            မှတ်ချက်
                        </label>

                        <textarea name="notes"
                            id="notes"
                            rows="4"
                            placeholder="သီးနှံစိုက်ပျိုးမှုနှင့် ပတ်သက်သော မှတ်ချက်များ..."
                            class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 focus:border-green-500 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('notes', $crop->notes) }}</textarea>

                        @error('notes')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="mt-8 flex flex-col-reverse justify-end gap-3 border-t border-gray-200 pt-6 sm:flex-row dark:border-gray-800">

                    <a href="{{ route('farmer.crops.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        မလုပ်တော့ပါ
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-700">
                        ပြင်ဆင်ချက် သိမ်းဆည်းမည်
                    </button>

                </div>

            </div>
        </form>
    </div>
@endsection
