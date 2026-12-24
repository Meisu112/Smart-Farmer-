
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger class="dropdown-toggle flex items-center text-gray-700 dark:text-gray-400">
        <span class="me-3 flex h-11 w-11 items-center justify-center overflow-hidden rounded-lg bg-green-100 text-lg font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">
            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
        </span>

        <span class="me-1 block max-w-32 truncate text-sm font-medium">
            {{ auth()->user()->name ?? 'User' }}
        </span>

        <x-svg.chevron-down class="size-5 text-gray-500 duration-200 dark:text-gray-400"
            x-bind:class="open ? 'rotate-180' : 'rotate-0'" />
    </x-ui.dropdown-menu.trigger>

    <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-65 p-3">

        <div class="px-3 py-2">
            <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ auth()->user()->name }}
            </span>

            <span class="mt-0.5 block text-xs text-gray-500 dark:text-gray-400">
                {{ auth()->user()->email }}
            </span>

            <span class="mt-2 inline-block rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700 dark:bg-green-900/40 dark:text-green-300">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>

        <x-ui.dropdown-menu.separator />

        <x-ui.dropdown-menu.item to="/profile">
            <x-svg.user-circle class="size-6" />
            {{ __('userDropdown.editProfile') }}
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.separator />

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
                <x-svg.log-out class="size-5" />
                {{ __('userDropdown.signOut') }}
            </button>
        </form>

    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
