{{-- Smart Farmer Sidebar Widget --}}
<div class="mb-4">
    <div class="rounded-2xl bg-green-50 px-4 py-5 text-center dark:bg-green-900/20">
        <div class="mb-2 flex justify-center">
            <span class="text-3xl">🌱</span>
        </div>

        <h3 class="mb-2 font-semibold text-green-800 dark:text-green-300">
            {{ auth()->user()?->isAdmin() ? 'Admin Panel' : 'Smart Farmer' }}
        </h3>

        <p class="text-sm text-green-700 dark:text-green-400">
            {{ auth()->user()?->isAdmin()
                ? 'Manage your farming assistance system.'
                : 'Manage your farm and grow smarter.' }}
        </p>
    </div>
</div>
