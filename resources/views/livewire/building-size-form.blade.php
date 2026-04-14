<div>
    {{-- Calculator Card --}}
    <x-ui.card class="overflow-hidden">
        <x-ui.card-header class="border-b border-border bg-muted/30 pb-4">
            <div class="flex items-center gap-3">
                <div class="flex size-10 items-center justify-center rounded-lg bg-primary/10">
                    <svg class="size-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V13.5Zm0 2.25h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V18Zm2.498-6.75h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V13.5Zm0 2.25h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V18Zm2.504-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5Zm0 2.25h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V18Zm2.498-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5ZM8.25 6h7.5v2.25h-7.5V6ZM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" /></svg>
                </div>
                <div>
                    <x-ui.card-title class="text-lg">Maklumat Binaan</x-ui.card-title>
                    <x-ui.card-description>Masukkan butiran saiz dan lokasi binaan anda</x-ui.card-description>
                </div>
            </div>
        </x-ui.card-header>

        <x-ui.card-content class="pt-6">
            <form wire:submit="submit" class="space-y-6">
                {{-- State & Size Row --}}
                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- State --}}
                    <div>
                        <label for="stateId" class="mb-2 block text-sm font-medium">Negeri <span class="text-destructive">*</span></label>
                        <select wire:model="stateId" id="stateId" class="select-field" required>
                            <option value="">Pilih negeri</option>
                            @foreach (\App\Models\State::all() as $state)
                                <option value="{{ $state->id }}">{{ $state->name }}</option>
                            @endforeach
                        </select>
                        @error('stateId') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    {{-- Built-up area --}}
                    <div>
                        <label for="builtUpSqft" class="mb-2 block text-sm font-medium">
                            Keluasan Binaan ({{ $unit === 'sqft' ? 'kaki persegi' : 'meter persegi' }}) <span class="text-destructive">*</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="number" wire:model.blur="builtUpSqft" id="builtUpSqft" class="input-field" min="400" max="10000" required placeholder="1500">
                            <button type="button" wire:click="$set('unit', '{{ $unit === 'sqft' ? 'sqm' : 'sqft' }}')" class="btn-outline btn-sm shrink-0 rounded-lg px-3">
                                {{ $unit === 'sqft' ? 'sqm' : 'sqft' }}
                            </button>
                        </div>
                        @error('builtUpSqft') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Preset Sizes --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-muted-foreground">Saiz Popular</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ([800, 1000, 1200, 1500, 1800, 2200, 2500] as $size)
                            <button
                                type="button"
                                wire:click="setPresetSize({{ $size }})"
                                class="rounded-lg border px-3 py-1.5 text-sm font-medium transition-all duration-150 {{ $builtUpSqft == $size ? 'border-primary bg-primary/10 text-primary ring-1 ring-primary/20' : 'border-border text-muted-foreground hover:border-primary/30 hover:bg-primary/5' }}"
                            >
                                {{ number_format($size) }} {{ $unit }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Lot Dimensions --}}
                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="lotWidth" class="mb-2 block text-sm font-medium">Lebar Lot (kaki)</label>
                        <input type="number" wire:model="lotWidth" id="lotWidth" class="input-field" min="10" max="500" step="0.1" placeholder="Pilihan">
                    </div>
                    <div>
                        <label for="lotDepth" class="mb-2 block text-sm font-medium">Kedalaman Lot (kaki)</label>
                        <input type="number" wire:model="lotDepth" id="lotDepth" class="input-field" min="10" max="500" step="0.1" placeholder="Pilihan">
                    </div>
                </div>

                {{-- Floors --}}
                <div>
                    <label class="mb-2 block text-sm font-medium">Bilangan Tingkat <span class="text-destructive">*</span></label>
                    <div class="flex gap-3">
                        <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3 transition-all duration-150 {{ $floors === 1 ? 'border-primary bg-primary/5 shadow-sm' : 'border-border hover:border-primary/30' }}">
                            <input type="radio" wire:model="floors" value="1" class="sr-only">
                            <div class="flex size-10 items-center justify-center rounded-lg {{ $floors === 1 ? 'bg-primary text-white' : 'bg-muted text-muted-foreground' }}">
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold">Setingkat</p>
                                <p class="text-xs text-muted-foreground">1 tingkat</p>
                            </div>
                        </label>
                        <label class="flex flex-1 cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3 transition-all duration-150 {{ $floors === 2 ? 'border-primary bg-primary/5 shadow-sm' : 'border-border hover:border-primary/30' }}">
                            <input type="radio" wire:model="floors" value="2" class="sr-only">
                            <div class="flex size-10 items-center justify-center rounded-lg {{ $floors === 2 ? 'bg-primary text-white' : 'bg-muted text-muted-foreground' }}">
                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21" /></svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold">Dua Tingkat</p>
                                <p class="text-xs text-muted-foreground">2 tingkat</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-primary btn-lg w-full rounded-xl shadow-sm">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    Cari Jenis Rumah
                </button>
            </form>
        </x-ui.card-content>
    </x-ui.card>

    {{-- House Types Results --}}
    @if ($showHouseTypes && count($houseTypes) > 0)
        <div class="mt-10">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">Jenis Rumah Tersedia</h2>
                    <p class="mt-1 text-sm text-muted-foreground">{{ count($houseTypes) }} jenis rumah sesuai dengan saiz binaan anda</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($houseTypes as $ht)
                    <a href="{{ route('estimate.show', ['houseType' => $ht['slug'], 'sqft' => $builtUpSqft, 'floors' => $floors, 'state' => $stateId]) }}" class="group">
                        <x-ui.card class="overflow-hidden transition-all duration-200 hover:border-primary/30 hover:shadow-md">
                            {{-- Thumbnail --}}
                            @if (!empty($ht['thumbnail']))
                                <div class="aspect-video overflow-hidden bg-muted">
                                    <img src="{{ asset('storage/' . $ht['thumbnail']) }}" alt="{{ $ht['name'] }}" class="size-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                </div>
                            @else
                                <div class="flex aspect-video items-center justify-center bg-gradient-to-br from-muted to-muted/50">
                                    <svg class="size-12 text-muted-foreground/30" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                                </div>
                            @endif

                            <div class="p-4">
                                <h3 class="font-semibold group-hover:text-primary">{{ $ht['name'] }}</h3>
                                @if (!empty($ht['description']))
                                    <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">{{ $ht['description'] }}</p>
                                @endif
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <x-ui.badge variant="outline">{{ $ht['min_sqft'] }}–{{ $ht['max_sqft'] }} kps</x-ui.badge>
                                    <x-ui.badge variant="outline">{{ $ht['default_rooms'] }} bilik</x-ui.badge>
                                    <x-ui.badge variant="outline">{{ $ht['floors'] }} tingkat</x-ui.badge>
                                </div>
                                <div class="mt-3 flex items-center text-sm font-medium text-primary">
                                    Lihat Anggaran
                                    <svg class="ml-1 size-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                                </div>
                            </div>
                        </x-ui.card>
                    </a>
                @endforeach
            </div>

            {{-- Compare Button --}}
            @if (count($houseTypes) >= 2)
                <div class="mt-6 text-center">
                    @php
                        $slugs = collect($houseTypes)->take(3)->pluck('slug');
                        $compareUrl = route('estimate.compare', [
                            'types' => $slugs->all(),
                            'sqft' => $builtUpSqft,
                            'floors' => $floors,
                            'state' => $stateId,
                        ]);
                    @endphp
                    <a href="{{ $compareUrl }}" class="btn-outline rounded-lg">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                        Bandingkan Kos
                    </a>
                </div>
            @endif
        </div>
    @elseif ($showHouseTypes)
        <div class="mt-10">
            <x-ui.card class="p-12 text-center">
                <svg class="mx-auto size-12 text-muted-foreground/30" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <h3 class="mt-4 font-semibold">Tiada jenis rumah ditemui</h3>
                <p class="mt-1 text-sm text-muted-foreground">Cuba laraskan saiz binaan atau bilangan tingkat anda.</p>
            </x-ui.card>
        </div>
    @endif
</div>
