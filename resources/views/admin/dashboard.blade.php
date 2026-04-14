<x-layouts.admin title="Dashboard">
    <x-slot:breadcrumb>
        <span class="font-medium text-foreground">Dashboard</span>
    </x-slot:breadcrumb>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
        <p class="mt-1 text-sm text-muted-foreground">Ringkasan aktiviti platform Builder Cost Calculator</p>
    </div>

    {{-- Stat Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-ui.card class="overflow-hidden">
            <x-ui.card-content class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Anggaran Hari Ini</p>
                        <p class="mt-2 text-3xl font-bold">{{ number_format($estimates_today) }}</p>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-primary/10">
                        <svg class="size-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        <x-ui.card class="overflow-hidden">
            <x-ui.card-content class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Bulan Ini</p>
                        <p class="mt-2 text-3xl font-bold">{{ number_format($estimates_month) }}</p>
                        <p class="mt-0.5 text-xs text-muted-foreground">anggaran</p>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-chart-2/10">
                        <svg class="size-5 text-chart-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" /></svg>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        <x-ui.card class="overflow-hidden">
            <x-ui.card-content class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Jumlah</p>
                        <p class="mt-2 text-3xl font-bold">{{ number_format($estimates_total) }}</p>
                        <p class="mt-0.5 text-xs text-muted-foreground">anggaran keseluruhan</p>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-chart-4/10">
                        <svg class="size-5 text-chart-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V13.5Zm0 2.25h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V18Zm2.498-6.75h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V13.5Zm0 2.25h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V18Zm2.504-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5Zm0 2.25h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V18Zm2.498-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5ZM8.25 6h7.5v2.25h-7.5V6ZM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" /></svg>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        <x-ui.card class="overflow-hidden">
            <x-ui.card-content class="p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Kontraktor</p>
                        <p class="mt-2 text-3xl font-bold">{{ number_format($contractors_total) }}</p>
                        <div class="mt-1 flex gap-3 text-xs">
                            <span class="text-emerald-600">{{ $contractors_approved }} aktif</span>
                            <span class="text-amber-600">{{ $contractors_pending }} menunggu</span>
                        </div>
                    </div>
                    <div class="flex size-11 items-center justify-center rounded-xl bg-chart-5/10">
                        <svg class="size-5 text-chart-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Popular House Types --}}
        <x-ui.card>
            <x-ui.card-header class="border-b border-border">
                <x-ui.card-title>Jenis Rumah Popular</x-ui.card-title>
            </x-ui.card-header>
            <x-ui.card-content class="pt-0">
                @forelse ($popular_types as $type)
                    <div class="flex items-center justify-between border-b border-border py-3 last:border-0">
                        <span class="text-sm font-medium">{{ $type->name }}</span>
                        <x-ui.badge variant="secondary">{{ number_format($type->estimates_count) }}</x-ui.badge>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-muted-foreground">Tiada data lagi.</p>
                @endforelse
            </x-ui.card-content>
        </x-ui.card>

        {{-- Top State --}}
        <x-ui.card>
            <x-ui.card-header class="border-b border-border">
                <x-ui.card-title>Negeri Tertinggi</x-ui.card-title>
            </x-ui.card-header>
            <x-ui.card-content class="pt-6">
                @if ($top_state)
                    <div class="flex items-center gap-4">
                        <div class="flex size-14 items-center justify-center rounded-2xl bg-primary/10">
                            <svg class="size-7 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">{{ $top_state->name }}</p>
                            <p class="text-sm text-muted-foreground">{{ number_format($top_state->estimates_count) }} anggaran dijana</p>
                        </div>
                    </div>
                @else
                    <p class="text-center text-sm text-muted-foreground">Tiada data lagi.</p>
                @endif
            </x-ui.card-content>
        </x-ui.card>
    </div>

    {{-- Recent Estimates --}}
    <x-ui.card class="mt-8">
        <x-ui.card-header class="border-b border-border">
            <x-ui.card-title>Anggaran Terkini</x-ui.card-title>
        </x-ui.card-header>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-border bg-muted/50">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Masa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Jenis Rumah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-muted-foreground">Negeri</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Keluasan</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-muted-foreground">Kos (RM)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($recent_estimates as $est)
                        <tr class="transition-colors hover:bg-muted/30">
                            <td class="px-6 py-3 text-muted-foreground">{{ $est->created_at?->diffForHumans() ?? '-' }}</td>
                            <td class="px-6 py-3 font-medium">{{ $est->houseType?->name ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $est->state?->name ?? '-' }}</td>
                            <td class="px-6 py-3 text-right">{{ number_format($est->built_up_sqft) }} kps</td>
                            <td class="px-6 py-3 text-right font-semibold">{{ number_format($est->total_cost, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-muted-foreground">Tiada anggaran lagi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>
</x-layouts.admin>
