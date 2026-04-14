<div class="space-y-6">
    {{-- Search Card --}}
    <x-ui.card>
        <x-ui.card-header class="border-b border-border">
            <x-ui.card-title class="text-base">Cari Kontraktor</x-ui.card-title>
        </x-ui.card-header>
        <x-ui.card-content class="pt-6">
            <div class="flex flex-col gap-4 sm:flex-row">
                <div class="flex-1">
                    <label for="postcode" class="mb-2 block text-sm font-medium">Poskod</label>
                    <input type="text" wire:model="postcode" id="postcode" class="input-field" placeholder="cth: 15000" maxlength="5">
                </div>
                <div class="flex-1">
                    <label for="stateId" class="mb-2 block text-sm font-medium">Negeri</label>
                    <select wire:model="stateId" id="stateId" class="select-field">
                        <option value="">Semua negeri</option>
                        @foreach ($this->states as $state)
                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button wire:click="search" class="btn-primary rounded-lg">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                        Cari
                    </button>
                    <button wire:click="useMyLocation" class="btn-outline rounded-lg" title="Gunakan lokasi saya">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                    </button>
                </div>
            </div>
        </x-ui.card-content>
    </x-ui.card>

    {{-- Estimate Context --}}
    @if ($houseTypeName && $totalCost)
        <x-ui.alert variant="default" class="border-primary/20 bg-primary/5">
            <div class="flex items-center gap-3">
                <svg class="size-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
                <div class="text-sm">
                    <span class="font-medium">{{ $houseTypeName }}</span> · {{ number_format($sqft) }} kps · {{ $floors == 1 ? 'Setingkat' : 'Dua Tingkat' }} · {{ $stateName }}
                    <br><span class="font-semibold text-primary">RM {{ number_format($totalCost, 2) }}</span>
                </div>
            </div>
        </x-ui.alert>
    @endif

    {{-- Map --}}
    @if ($lat && $lng && $hasSearched)
        <x-ui.card class="overflow-hidden">
            <div id="contractor-map" class="h-72 w-full" wire:ignore></div>
        </x-ui.card>

        <script>
            document.addEventListener('livewire:initialized', () => {
                const map = L.map('contractor-map').setView([{{ $lat }}, {{ $lng }}], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);
                L.marker([{{ $lat }}, {{ $lng }}]).addTo(map).bindPopup('Lokasi Anda').openPopup();

                @foreach ($this->contractors as $c)
                    @if ($c->latitude && $c->longitude)
                        L.marker([{{ $c->latitude }}, {{ $c->longitude }}])
                            .addTo(map)
                            .bindPopup('<strong>{{ $c->company_name }}</strong><br>{{ $c->district }}');
                    @endif
                @endforeach
            });
        </script>
    @endif

    {{-- Results --}}
    @if ($hasSearched)
        @if ($this->contractors->isNotEmpty())
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($this->contractors as $c)
                    <x-ui.card class="flex flex-col transition-all duration-200 hover:shadow-md">
                        <x-ui.card-header class="pb-3">
                            <div class="flex items-start gap-3">
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-muted">
                                    @if ($c->logo)
                                        <img src="{{ asset('storage/' . $c->logo) }}" alt="" class="size-12 rounded-xl object-cover">
                                    @else
                                        <svg class="size-6 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                                    @endif
                                </div>
                                <div class="flex-1 truncate">
                                    <a href="{{ route('contractors.show', $c) }}" class="font-semibold transition-colors hover:text-primary">{{ $c->company_name }}</a>
                                    <p class="text-sm text-muted-foreground">{{ $c->district }}, {{ $c->state?->name }}</p>
                                </div>
                            </div>
                        </x-ui.card-header>
                        <x-ui.card-content class="flex-1">
                            @if ($c->bio)
                                <p class="line-clamp-2 text-sm text-muted-foreground">{{ $c->bio }}</p>
                            @endif
                            @if ($c->specializations)
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach (array_slice($c->specializations, 0, 3) as $spec)
                                        <x-ui.badge variant="secondary" class="text-[10px]">{{ str_replace('-', ' ', $spec) }}</x-ui.badge>
                                    @endforeach
                                </div>
                            @endif
                        </x-ui.card-content>
                        <x-ui.card-footer class="gap-2 border-t border-border pt-4">
                            @if ($c->whatsapp ?? $c->phone)
                                <a href="{{ $c->whatsappUrl($this->whatsappMessage($c->company_name)) }}" target="_blank" rel="noopener" class="btn-primary btn-sm flex-1 rounded-lg bg-green-600 hover:bg-green-700">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                    WhatsApp
                                </a>
                            @endif
                            <a href="{{ route('contractors.show', $c) }}" class="btn-outline btn-sm rounded-lg">Profil</a>
                        </x-ui.card-footer>
                    </x-ui.card>
                @endforeach
            </div>
        @else
            <x-ui.card class="p-12 text-center">
                <svg class="mx-auto size-12 text-muted-foreground/30" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" /></svg>
                <h3 class="mt-4 font-semibold">Tiada kontraktor ditemui</h3>
                <p class="mt-1 text-sm text-muted-foreground">Cuba cari dengan poskod atau negeri yang berbeza.</p>
            </x-ui.card>
        @endif
    @endif
</div>
