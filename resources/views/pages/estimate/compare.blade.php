<x-layouts.app title="Perbandingan Kos">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-1.5 text-sm text-muted-foreground">
            <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">Utama</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <span class="font-medium text-foreground">Perbandingan Kos</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-2xl font-bold tracking-tight">Perbandingan Kos Pembinaan</h1>
            <div class="mt-3 flex flex-wrap gap-2">
                <x-ui.badge variant="outline">{{ number_format($sqft) }} kps</x-ui.badge>
                <x-ui.badge variant="outline">{{ $floors == 1 ? 'Setingkat' : 'Dua Tingkat' }}</x-ui.badge>
                <x-ui.badge variant="outline">{{ $state->name }}</x-ui.badge>
            </div>
        </div>

        @php
            $cheapest = $comparisons->sortBy(fn($c) => $c['cost']->grandTotal)->first();
        @endphp

        <div class="grid gap-6 {{ $comparisons->count() === 2 ? 'md:grid-cols-2' : 'md:grid-cols-3' }}">
            @foreach ($comparisons as $item)
                @php
                    $ht = $item['houseType'];
                    $cost = $item['cost'];
                    $isCheapest = $cost->grandTotal === $cheapest['cost']->grandTotal;
                @endphp
                <x-ui.card class="relative overflow-hidden {{ $isCheapest ? 'ring-2 ring-primary' : '' }}">
                    @if ($isCheapest)
                        <div class="absolute right-4 top-4 z-10">
                            <x-ui.badge variant="success" class="shadow-sm">
                                <svg class="mr-1 size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                Paling Murah
                            </x-ui.badge>
                        </div>
                    @endif

                    {{-- House type header --}}
                    <x-ui.card-header class="border-b border-border pb-4">
                        <div class="flex items-center gap-3">
                            @if ($ht->thumbnail)
                                <img src="{{ asset('storage/' . $ht->thumbnail) }}" alt="{{ $ht->name }}" class="size-14 rounded-xl object-cover shadow-sm" loading="lazy">
                            @else
                                <div class="flex size-14 items-center justify-center rounded-xl bg-muted">
                                    <svg class="size-7 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                                </div>
                            @endif
                            <div>
                                <h2 class="text-lg font-bold">{{ $ht->name }}</h2>
                                <p class="text-sm text-muted-foreground">{{ $ht->min_sqft }}–{{ $ht->max_sqft }} kps</p>
                            </div>
                        </div>
                    </x-ui.card-header>

                    {{-- Grand total --}}
                    <div class="border-b border-border bg-muted/30 px-6 py-5 text-center">
                        <p class="text-sm text-muted-foreground">Anggaran Keseluruhan</p>
                        <p class="mt-1 text-2xl font-bold text-primary">RM {{ number_format($cost->grandTotal, 2) }}</p>
                    </div>

                    {{-- Category breakdown --}}
                    <x-ui.card-content class="pt-5">
                        <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Pecahan Kos</p>
                        <div class="space-y-2.5">
                            @foreach ($cost->categories as $cat)
                                @php
                                    $maxCost = collect($comparisons)->max(fn($c) => collect($c['cost']->categories)->firstWhere('slug', $cat['slug'])['cost'] ?? 0);
                                    $barWidth = $maxCost > 0 ? ($cat['cost'] / $maxCost) * 100 : 0;
                                @endphp
                                <div>
                                    <div class="flex justify-between text-sm">
                                        <span>{{ $cat['name'] }}</span>
                                        <span class="font-medium">RM {{ number_format($cat['cost'], 2) }}</span>
                                    </div>
                                    <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-muted">
                                        <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ $barWidth }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 space-y-1 border-t border-border pt-3 text-sm">
                            <div class="flex justify-between">
                                <span>Jumlah</span>
                                <span class="font-medium">RM {{ number_format($cost->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-muted-foreground">
                                <span>Overhead ({{ $cost->overheadPercent }}%)</span>
                                <span>RM {{ number_format($cost->overheadAmount, 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-3 border-t border-border pt-3 text-sm">
                            <div class="flex justify-between">
                                <span>Jumlah Kos Bahan</span>
                                <span class="font-medium">RM {{ number_format($item['materials']->sum('totalCost'), 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('estimate.show', ['houseType' => $ht->slug, 'sqft' => $sqft, 'floors' => $floors, 'state' => $state->id]) }}" class="btn-outline mt-5 w-full rounded-lg">
                            Lihat Anggaran Penuh
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                        </a>
                    </x-ui.card-content>
                </x-ui.card>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('home') }}" class="btn-ghost rounded-lg text-sm text-primary">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Kalkulator
            </a>
        </div>
    </div>
</x-layouts.app>
