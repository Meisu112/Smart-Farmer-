
@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Edit Farm
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Update your farm information.
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">

            <form action="{{ route('farmer.farms.update', $farm) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Farm Name --}}
                <div class="mb-5">
                    <label for="farm_name"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Farm Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="farm_name"
                        name="farm_name"
                        value="{{ old('farm_name', $farm->farm_name) }}"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:text-white"
                    >

                    @error('farm_name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Land Type --}}
                <div class="mb-5">
                    <label for="land_type"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Land Type <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="land_type"
                        name="land_type"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                    >
                        <option value="">Select land type</option>

                        <option value="paddy"
                            {{ old('land_type', $farm->land_type) == 'paddy' ? 'selected' : '' }}>
                            လယ်
                        </option>

                        <option value="ya"
                            {{ old('land_type', $farm->land_type) == 'ya' ? 'selected' : '' }}>
                            ယာ
                        </option>

                        <option value="upland"
                            {{ old('land_type', $farm->land_type) == 'upland' ? 'selected' : '' }}>
                            ကုန်း
                        </option>

                        <option value="sandy_loam"
                            {{ old('land_type', $farm->land_type) == 'sandy_loam' ? 'selected' : '' }}>
                            သဲနုန်းမြေ
                        </option>
                    </select>

                    @error('land_type')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Location --}}
                <div class="mb-5">
                    <label for="location"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Location <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="location"
                        name="location"
                        value="{{ old('location', $farm->location) }}"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:text-white"
                    >

                    @error('location')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Area --}}
                <div class="mb-5">
                    <label for="area_acres"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Land Area (Acres) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="area_acres"
                        name="area_acres"
                        value="{{ old('area_acres', $farm->area_acres) }}"
                        min="0.01"
                        max="100000"
                        step="0.01"
                        required
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 text-sm text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:text-white"
                    >

                    @error('area_acres')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <label for="description"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-3 text-sm text-gray-800 shadow-sm focus:border-green-500 focus:ring-green-500 dark:border-gray-700 dark:text-white"
                    >{{ old('description', $farm->description) }}</textarea>

                    @error('description')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-3">
                    <a
                        href="{{ route('farmer.farms.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-green-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-green-800"
                    >
                        Update Farm
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
