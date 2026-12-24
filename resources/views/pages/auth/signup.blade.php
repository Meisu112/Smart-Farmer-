@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative z-1 min-h-screen overflow-y-auto bg-white p-6 sm:p-0 dark:bg-gray-900">

        <div class="flex min-h-screen w-full flex-col lg:flex-row dark:bg-gray-900">

            <!-- Left Side: Registration Form -->
            <div class="flex w-full flex-1 flex-col lg:w-1/2">

                <!-- Back to Dashboard -->
                <div class="mx-auto w-full max-w-md pt-5 sm:py-10">
                    <a href="/"
                        class="inline-flex items-center gap-2 text-sm text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">

                        <svg class="stroke-current rtl:rotate-180"
                            xmlns="http://www.w3.org/2000/svg"
                            width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M12.7083 5L7.5 10.2083L12.7083 15.4167"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        Back to dashboard
                    </a>
                </div>

                <!-- Form Container -->
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-8 lg:py-10">

                    <!-- Heading -->
                    <div class="mb-6 sm:mb-8">
                        <h1 class="mb-2 text-title-sm font-semibold text-gray-800 sm:text-title-md dark:text-white/90">
                            Create Farmer Account
                        </h1>

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Enter your information to create your Smart Farmer account.
                        </p>
                    </div>

                    <!-- Registration Form -->
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="space-y-5">

                            <!-- First Name & Last Name -->
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                <!-- First Name -->
                                <div>
                                    <label for="fname"
                                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        First Name<span class="text-error-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="fname"
                                        name="fname"
                                        value="{{ old('fname') }}"
                                        placeholder="Enter your first name"
                                        autocomplete="given-name"
                                        required
                                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                    />

                                    @error('fname')
                                        <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Last Name -->
                                <div>
                                    <label for="lname"
                                        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                        Last Name<span class="text-error-500">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="lname"
                                        name="lname"
                                        value="{{ old('lname') }}"
                                        placeholder="Enter your last name"
                                        autocomplete="family-name"
                                        required
                                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                    />

                                    @error('lname')
                                        <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Email<span class="text-error-500">*</span>
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Enter your email"
                                    autocomplete="email"
                                    required
                                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                />

                                @error('email')
                                    <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password"
                                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Password<span class="text-error-500">*</span>
                                </label>

                                <div x-data="{ showPassword: false }" class="relative">

                                    <input
                                        id="password"
                                        name="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        placeholder="Enter your password"
                                        autocomplete="new-password"
                                        required
                                        class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-11 pl-4 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                    />

                                    <button
                                        type="button"
                                        @click="showPassword = !showPassword"
                                        class="absolute top-1/2 right-4 z-30 -translate-y-1/2 cursor-pointer text-gray-500 dark:text-gray-400"
                                        aria-label="Toggle password visibility">

                                        <!-- Show Password Icon -->
                                        <svg x-show="!showPassword"
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="20" height="20"
                                            viewBox="0 0 20 20"
                                            fill="none">
                                            <path
                                                d="M10 4C6.5 4 3.5 6.3 2.4 9.5C3.5 12.7 6.5 15 10 15C13.5 15 16.5 12.7 17.6 9.5C16.5 6.3 13.5 4 10 4Z"
                                                stroke="currentColor"
                                                stroke-width="1.5" />
                                            <circle cx="10" cy="9.5" r="2.5"
                                                stroke="currentColor"
                                                stroke-width="1.5" />
                                        </svg>

                                        <!-- Hide Password Icon -->
                                        <svg x-show="showPassword" x-cloak
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="20" height="20"
                                            viewBox="0 0 20 20"
                                            fill="none">
                                            <path
                                                d="M3 3L17 17M8.5 5.1C9 5 9.5 5 10 5C13.5 5 16.5 7.3 17.6 10C17.3 10.8 16.8 11.5 16.2 12.1M6 6.1C4.3 7 3 8.3 2.4 10C3.5 12.7 6.5 15 10 15C10.8 15 11.6 14.9 12.3 14.6"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                                stroke-linecap="round" />
                                        </svg>

                                    </button>
                                </div>

                                @error('password')
                                    <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation"
                                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                                    Confirm Password<span class="text-error-500">*</span>
                                </label>

                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    placeholder="Confirm your password"
                                    autocomplete="new-password"
                                    required
                                    class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                                />
                            </div>

                            <!-- Terms and Conditions -->
                            <div>
                                <label for="terms"
                                    class="flex cursor-pointer items-start gap-3 text-sm text-gray-500 dark:text-gray-400">

                                    <input
                                        type="checkbox"
                                        id="terms"
                                        name="terms"
                                        value="1"
                                        @checked(old('terms'))
                                        required
                                        class="mt-0.5 h-4 w-4 shrink-0 rounded border-gray-300 text-brand-500 focus:ring-brand-500"
                                    />

                                    <span>
                                        By creating an account means you agree to the
                                        <span class="font-medium text-gray-800 dark:text-white/90">
                                            Terms and Conditions
                                        </span>
                                        and our
                                        <span class="font-medium text-gray-800 dark:text-white/90">
                                            Privacy Policy
                                        </span>.
                                    </span>
                                </label>

                                @error('terms')
                                    <p class="mt-1 text-sm text-error-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div>
                                <button
                                    type="submit"
                                    class="bg-brand-500 shadow-theme-xs hover:bg-brand-600 flex w-full items-center justify-center rounded-lg px-4 py-3 text-sm font-medium text-white transition">

                                    Create Account
                                </button>
                            </div>

                        </div>
                    </form>

                    <!-- Sign In -->
                    <div class="mt-5 pb-5">
                        <p class="text-center text-sm font-normal text-gray-700 sm:text-start dark:text-gray-400">
                            Already have an account?

                            <a href="{{ route('login') }}"
                                class="text-brand-500 hover:text-brand-600 dark:text-brand-400">
                                Sign In
                            </a>
                        </p>
                    </div>

                </div>
            </div>

            <!-- Right Side: Branding -->
            <div class="bg-brand-950 relative hidden min-h-screen w-full items-center justify-center lg:flex lg:w-1/2 dark:bg-white/5">

                <div class="z-1 flex items-center justify-center">

                    <x-common.common-grid-shape />

                    <div class="flex max-w-xs flex-col items-center">

                        <a href="/" class="mb-4 block">
                            <img
                                src="{{ asset('assets/images/logo/auth-logo.svg') }}"
                                alt="Smart Farmer Logo"
                            />
                        </a>

                        <h2 class="mb-3 text-xl font-semibold text-white">
                            Smart Farmer Assistant
                        </h2>

                        <p class="text-center text-gray-400 dark:text-white/60">
                            Helping farmers manage farms, crops, activities, and expenses more easily.
                        </p>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

