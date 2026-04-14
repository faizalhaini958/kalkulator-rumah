<x-layouts.app :title="$houseType->name . ' — Anggaran Kos'">
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-1.5 text-sm text-muted-foreground">
            <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
            </a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">Kalkulator</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <span class="font-medium text-foreground">{{ $houseType->name }}</span>
        </nav>

        {{-- Page Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight">{{ $houseType->name }}</h1>
            <p class="mt-2 text-muted-foreground">{{ $houseType->description }}</p>
            <div class="mt-4 flex flex-wrap gap-2">
                <x-ui.badge variant="outline">
                    <svg class="mr-1 size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" /></svg>
                    {{ number_format($sqft) }} kps
                </x-ui.badge>
                <x-ui.badge variant="outline">
                    <svg class="mr-1 size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21" /></svg>
                    {{ $floors === 1 ? 'Setingkat' : 'Dua Tingkat' }}
                </x-ui.badge>
                <x-ui.badge variant="outline">
                    <svg class="mr-1 size-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                    {{ $state->name }}
                </x-ui.badge>
            </div>
        </div>

        <div class="grid gap-8 lg:grid-cols-5">
            {{-- Floor Plan --}}
            <div class="lg:col-span-2">
                <x-ui.card>
                    <x-ui.card-header class="border-b border-border">
                        <x-ui.card-title>Pelan Lantai</x-ui.card-title>
                    </x-ui.card-header>
                    <x-ui.card-content class="pt-6">
                        @if ($floorPlans->isNotEmpty())
                            @php $plan = $floorPlans->first(); @endphp
                            <img src="{{ Storage::url($plan->image_path) }}" alt="{{ $plan->variant_name }}" class="w-full rounded-lg" loading="lazy">
                            @if ($plan->rooms)
                                <div class="mt-4 space-y-1.5">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">Senarai Bilik</p>
                                    @foreach ($plan->rooms as $room)
                                        <div class="flex items-center justify-between rounded-lg bg-muted/50 px-3 py-2 text-sm">
                                            <span>{{ $room['label'] }}</span>
                                            <span class="font-medium text-muted-foreground">{{ $room['sqft'] }} kps</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="flex h-48 items-center justify-center rounded-lg bg-muted">
                                <div class="text-center">
                                    <svg class="mx-auto size-8 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75Z" /></svg>
                                    <p class="mt-2 text-sm text-muted-foreground">Pelan lantai belum dimuat naik</p>
                                </div>
                            </div>
                        @endif
                    </x-ui.card-content>
                </x-ui.card>
            </div>

            {{-- Cost & Material Estimation --}}
            <div class="lg:col-span-3">
                <livewire:cost-estimation-panel
                    :house-type-id="$houseType->id"
                    :built-up-sqft="$sqft"
                    :floors="$floors"
                    :state-id="$state->id"
                />
            </div>
        </div>
    </div>
</x-layouts.app>
