<x-layouts.app :title="'Direktori Kontraktor'">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight">Direktori Kontraktor</h1>
            <p class="mt-2 text-muted-foreground">Cari kontraktor binaan rumah yang dipercayai di Pantai Timur — Kelantan, Terengganu & Pahang.</p>
        </div>

        @if (session('success'))
            <x-ui.alert variant="success" class="mb-6">
                <div class="flex items-center gap-2">
                    <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    {{ session('success') }}
                </div>
            </x-ui.alert>
        @endif

        <livewire:contractor-finder
            :state-id="request()->query('state_id') ? (int) request()->query('state_id') : null"
            :postcode="request()->query('postcode', '')"
            :house-type-name="request()->query('house_type')"
            :sqft="request()->query('sqft') ? (int) request()->query('sqft') : null"
            :floors="request()->query('floors') ? (int) request()->query('floors') : null"
            :state-name="request()->query('state_name')"
            :total-cost="request()->query('total_cost') ? (float) request()->query('total_cost') : null"
        />

        {{-- Register CTA --}}
        <x-ui.card class="mt-12 overflow-hidden">
            <div class="flex flex-col items-center gap-4 bg-gradient-to-r from-primary/5 to-emerald-500/5 p-8 text-center sm:p-12">
                <div class="flex size-14 items-center justify-center rounded-2xl bg-primary/10">
                    <svg class="size-7 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" /></svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold">Anda Kontraktor?</h2>
                    <p class="mt-2 text-muted-foreground">Daftarkan syarikat anda untuk menerima pelanggan dari kawasan anda.</p>
                </div>
                <a href="{{ route('contractors.register') }}" class="btn-primary rounded-lg">
                    Daftar Sekarang
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                </a>
            </div>
        </x-ui.card>
    </div>
</x-layouts.app>
