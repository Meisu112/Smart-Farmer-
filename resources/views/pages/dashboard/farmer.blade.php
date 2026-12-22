
@extends('layouts.app')

@section('content')
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-800 dark:text-white">
                Farmer Dashboard
            </h1>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Welcome back, {{ auth()->user()->name }}!
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                Welcome to Smart Farmer Assistant
            </h2>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Manage your farms, monitor crops, track expenses and income,
                and get useful farming information.
            </p>
        </div>
    </div>
@endsection
