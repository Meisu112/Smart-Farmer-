
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- Page Header --}}
        <div>
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Add New Farm
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Register your farm information below.
            </p>
        </div>

        {{-- Form Card --}}
        <div class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">

            <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Farm Information
                </h2>
            </div>

            <form action="{{ route('farmer.farms.store') }}" method="POST" class="space-y-6 p-6">
                @csrf

                {{-- Farm Name --}}
                <div>
                    <label for="farm_name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Farm Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="farm_name"
                        name="farm_name"
                        value="{{ old('farm_name') }}"
                        placeholder="e.g. အရှေ့ဘက် လယ်ကွက်"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >

                    @error('farm_name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Land Type --}}
                <div>
                    <label for="land_type" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Land Type <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="land_type"
                        name="land_type"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >
                        <option value="">Select land type</option>
                        <option value="paddy" {{ old('land_type') == 'paddy' ? 'selected' : '' }}>လယ်</option>
                        <option value="ya" {{ old('land_type') == 'ya' ? 'selected' : '' }}>ယာ</option>
                        <option value="upland" {{ old('land_type') == 'upland' ? 'selected' : '' }}>ကုန်း</option>
                        <option value="sandy_loam" {{ old('land_type') == 'sandy_loam' ? 'selected' : '' }}>သဲနုန်းမြေ</option>
                    </select>

                    @error('land_type')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location --}}
                <div>
                    <label for="location" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Location <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location') }}"
                        placeholder="e.g. Mandalay, Myanmar"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >

                    @error('location')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Land Area --}}
                <div>
                    <label for="area_acres" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Land Area (Acres) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="area_acres"
                        name="area_acres"
                        value="{{ old('area_acres') }}"
                        placeholder="e.g. 2.50"
                        min="0.01"
                        max="100000"
                        step="0.01"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >

                    @error('area_acres')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Enter additional information about your farm..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-green-600 focus:ring-2 focus:ring-green-100 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end dark:border-gray-800">
                    <a href="{{ route('farmer.farms.index') }}"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 text-sm font-medium text-white hover:bg-green-800">
                        Save Farm
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
