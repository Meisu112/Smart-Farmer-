
@extends('layouts.app')

@section('content')
    <div class="space-y-6 p-6">

        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                    My Farms
                </h1>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Manage and monitor your registered farms.
                </p>
            </div>

            <a href="{{ route('farmer.farms.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-700 px-5 py-3 text-sm font-medium text-white transition hover:bg-green-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" />
                </svg>
                Add New Farm
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 dark:border-green-800 dark:bg-green-900/20 dark:text-green-400">
                {{ session('success') }}
            </div>
        @endif

        {{-- Farm Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">

            <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                    Farm List
                </h2>

                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Total: {{ $farms->total() }} farms
                </p>
            </div>

            @if ($farms->count() > 0)

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    No.
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    Farm Name
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    Land Type
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    Location
                                </th>

                                <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    Land Area
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase text-gray-500 dark:text-gray-400">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach ($farms as $index => $farm)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">

                                    {{-- No --}}
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $farms->firstItem() + $index }}
                                    </td>

                                    {{-- Farm Name --}}
                                    <td class="px-6 py-4">
                                        <span class="font-medium text-gray-800 dark:text-white">
                                            {{ $farm->farm_name }}
                                        </span>
                                    </td>

                                    {{-- Land Type --}}
                                    <td class="px-6 py-4">
                                        @php
                                            $landTypes = [
                                                'paddy' => 'လယ်',
                                                'ya' => 'ယာ',
                                                'upland' => 'ကုန်း',
                                                'sandy_loam' => 'သဲနုန်းမြေ',
                                            ];
                                        @endphp

                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                            {{ $landTypes[$farm->land_type] ?? 'မသတ်မှတ်ရသေးပါ' }}
                                        </span>
                                    </td>

                                    {{-- Location --}}
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $farm->location }}
                                    </td>

                                    {{-- Land Area --}}
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ number_format((float) $farm->area_acres, 2) }} Acres
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-3">

                                            <a href="{{ route('farmer.farms.edit', $farm) }}"
                                                class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                                Edit
                                            </a>

                                            <form action="{{ route('farmer.farms.destroy', $farm) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this farm?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-sm font-medium text-red-600 hover:text-red-800 dark:text-red-400">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="border-t border-gray-200 px-6 py-4 dark:border-gray-800">
                    {{ $farms->links() }}
                </div>

            @else

                {{-- Empty State --}}
                <div class="px-6 py-16 text-center">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-lg font-semibold text-gray-800 dark:text-white">
                        No Farms Found
                    </h3>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        You haven't registered any farms yet.
                    </p>

                    <a href="{{ route('farmer.farms.create') }}"
                        class="mt-5 inline-flex rounded-lg bg-green-700 px-5 py-3 text-sm font-medium text-white hover:bg-green-800">
                        Register Your First Farm
                    </a>

                </div>

            @endif

        </div>

    </div>
@endsection
