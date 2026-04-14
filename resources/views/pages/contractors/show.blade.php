<x-layouts.app :title="$contractor->company_name">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-1.5 text-sm text-muted-foreground">
            <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">Utama</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <a href="{{ route('contractors.index') }}" class="transition-colors hover:text-foreground">Kontraktor</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <span class="font-medium text-foreground">{{ $contractor->company_name }}</span>
        </nav>

        {{-- Main Card --}}
        <x-ui.card>
            <x-ui.card-header class="border-b border-border sm:p-8">
                <div class="flex items-start gap-5">
                    <div class="flex size-20 shrink-0 items-center justify-center rounded-2xl bg-muted shadow-sm">
                        @if ($contractor->logo)
                            <img src="{{ asset('storage/' . $contractor->logo) }}" alt="{{ $contractor->company_name }}" class="size-20 rounded-2xl object-cover">
                        @else
                            <svg class="size-10 text-muted-foreground/40" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                        @endif
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight">{{ $contractor->company_name }}</h1>
                        <p class="mt-1 text-muted-foreground">{{ $contractor->district }}, {{ $contractor->state->name }}</p>
                        @if ($contractor->registration_no)
                            <x-ui.badge variant="outline" class="mt-2">No: {{ $contractor->registration_no }}</x-ui.badge>
                        @endif
                    </div>
                </div>
            </x-ui.card-header>

            <x-ui.card-content class="space-y-6 pt-6 sm:px-8 sm:pb-8">
                @if ($contractor->bio)
                    <div>
                        <h2 class="mb-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Tentang Kami</h2>
                        <p class="leading-relaxed">{{ $contractor->bio }}</p>
                    </div>
                @endif

                @if ($contractor->specializations)
                    <div>
                        <h2 class="mb-2 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Pengkhususan</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($contractor->specializations as $spec)
                                <x-ui.badge variant="secondary" class="capitalize">{{ str_replace('-', ' ', $spec) }}</x-ui.badge>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Lokasi</h2>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl bg-muted/50 p-4">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Daerah</p>
                            <p class="mt-1 font-semibold">{{ $contractor->district }}</p>
                        </div>
                        <div class="rounded-xl bg-muted/50 p-4">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Negeri</p>
                            <p class="mt-1 font-semibold">{{ $contractor->state->name }}</p>
                        </div>
                        <div class="rounded-xl bg-muted/50 p-4">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-muted-foreground">Poskod</p>
                            <p class="mt-1 font-semibold">{{ $contractor->postcode }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted-foreground">Hubungi</h2>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ $contractor->whatsappUrl('Assalamualaikum ' . $contractor->company_name . ', saya ingin mendapatkan sebut harga pembinaan rumah. (Dari Builder Cost Calculator)') }}" target="_blank" rel="noopener" class="btn-primary rounded-lg bg-green-600 hover:bg-green-700">
                            <svg class="size-5" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            Hubungi via WhatsApp
                        </a>
                        <a href="tel:{{ $contractor->phone }}" class="btn-outline rounded-lg">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                            {{ $contractor->formattedPhone() }}
                        </a>
                        @if ($contractor->email)
                            <a href="mailto:{{ $contractor->email }}" class="btn-outline rounded-lg">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                                {{ $contractor->email }}
                            </a>
                        @endif
                    </div>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        {{-- Reviews --}}
        <x-ui.card class="mt-6">
            <x-ui.card-header class="border-b border-border">
                <div class="flex items-center justify-between">
                    <div>
                        <x-ui.card-title>Ulasan & Penilaian</x-ui.card-title>
                        <x-ui.card-description>{{ $reviewCount }} ulasan</x-ui.card-description>
                    </div>
                    @if ($avgRating)
                        <div class="text-right">
                            <div class="flex items-center gap-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="size-5 {{ $i <= round($avgRating) ? 'text-amber-400' : 'text-muted-foreground/20' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <p class="mt-1 text-sm font-semibold">{{ $avgRating }} / 5.0</p>
                        </div>
                    @endif
                </div>
            </x-ui.card-header>

            <x-ui.card-content class="space-y-4 pt-6">
                @if (session('success'))
                    <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
                @endif

                @if ($reviews->isNotEmpty())
                    @foreach ($reviews as $review)
                        <div class="rounded-xl border border-border p-4">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-medium">{{ $review->reviewer_name }}</p>
                                    <div class="mt-1 flex items-center gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="size-3.5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-muted-foreground/20' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <time class="text-xs text-muted-foreground">{{ $review->created_at->format('d M Y') }}</time>
                            </div>
                            @if ($review->comment)
                                <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p class="text-sm text-muted-foreground">Belum ada ulasan untuk kontraktor ini.</p>
                @endif

                {{-- Review Form --}}
                <div class="border-t border-border pt-6">
                    <h3 class="mb-4 font-semibold">Tulis Ulasan</h3>
                    <form action="{{ route('contractors.reviews.store', $contractor) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="reviewer_name" class="mb-2 block text-sm font-medium">Nama</label>
                            <input type="text" id="reviewer_name" name="reviewer_name" value="{{ old('reviewer_name') }}" required maxlength="100" class="input-field" placeholder="Nama anda">
                            @error('reviewer_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium">Penilaian</label>
                            <div class="flex gap-1" x-data="{ rating: {{ old('rating', 0) }} }">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" x-on:click="rating = {{ $i }}" class="focus:outline-none">
                                        <svg class="size-8 transition-colors" :class="rating >= {{ $i }} ? 'text-amber-400' : 'text-muted-foreground/20 hover:text-amber-200'" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    </button>
                                @endfor
                                <input type="hidden" name="rating" x-bind:value="rating">
                            </div>
                            @error('rating') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="comment" class="mb-2 block text-sm font-medium">Ulasan (pilihan)</label>
                            <textarea id="comment" name="comment" rows="3" maxlength="500" class="textarea-field" placeholder="Kongsi pengalaman anda...">{{ old('comment') }}</textarea>
                            @error('comment') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary rounded-lg">Hantar Ulasan</button>
                    </form>
                </div>
            </x-ui.card-content>
        </x-ui.card>

        <div class="mt-6">
            <a href="{{ route('contractors.index') }}" class="btn-ghost rounded-lg text-sm text-muted-foreground">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Direktori Kontraktor
            </a>
        </div>
    </div>
</x-layouts.app>
