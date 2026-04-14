<x-layouts.admin title="Sunting Kontraktor">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.contractors.index') }}" class="text-muted-foreground hover:text-foreground">Kontraktor</a>
        <svg class="size-4 text-muted-foreground/50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
        <span class="font-medium text-foreground">{{ $contractor->company_name }}</span>
    </x-slot:breadcrumb>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Sunting Kontraktor</h1>
            <p class="mt-1 text-sm text-muted-foreground">{{ $contractor->company_name }}</p>
        </div>
        <x-ui.badge :variant="match($contractor->status->value) { 'approved' => 'success', 'pending' => 'warning', 'suspended' => 'destructive', default => 'secondary' }">
            {{ match($contractor->status->value) { 'approved' => 'Diluluskan', 'pending' => 'Menunggu', 'suspended' => 'Digantung', default => $contractor->status->value } }}
        </x-ui.badge>
    </div>

    <form method="POST" action="{{ route('admin.contractors.update', $contractor) }}" class="mt-6">
        @csrf
        @method('PUT')

        <x-ui.card>
            <x-ui.card-header>
                <x-ui.card-title>Maklumat Syarikat</x-ui.card-title>
                <x-ui.card-description>Kemas kini butiran profil kontraktor</x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content class="space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">Nama Syarikat <span class="text-destructive">*</span></label>
                        <input type="text" name="company_name" value="{{ old('company_name', $contractor->company_name) }}" class="input-field" required>
                        @error('company_name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">No. Pendaftaran</label>
                        <input type="text" name="registration_no" value="{{ old('registration_no', $contractor->registration_no) }}" class="input-field">
                        @error('registration_no') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">Telefon <span class="text-destructive">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $contractor->phone) }}" class="input-field" required>
                        @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $contractor->whatsapp) }}" class="input-field">
                        @error('whatsapp') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">E-mel</label>
                    <input type="email" name="email" value="{{ old('email', $contractor->email) }}" class="input-field">
                    @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">Negeri <span class="text-destructive">*</span></label>
                        <select name="state_id" class="select-field" required>
                            <option value="">Pilih negeri</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" @selected(old('state_id', $contractor->state_id) == $state->id)>{{ $state->name }}</option>
                            @endforeach
                        </select>
                        @error('state_id') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">Daerah <span class="text-destructive">*</span></label>
                        <input type="text" name="district" value="{{ old('district', $contractor->district) }}" class="input-field" required>
                        @error('district') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium">Poskod <span class="text-destructive">*</span></label>
                        <input type="text" name="postcode" value="{{ old('postcode', $contractor->postcode) }}" class="input-field" required>
                        @error('postcode') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium">Bio / Penerangan</label>
                    <textarea name="bio" rows="4" class="textarea-field">{{ old('bio', $contractor->bio) }}</textarea>
                    @error('bio') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                </div>
            </x-ui.card-content>
            <x-ui.card-footer class="flex justify-end gap-3">
                <a href="{{ route('admin.contractors.index') }}" class="btn-outline rounded-lg">Batal</a>
                <button type="submit" class="btn-primary rounded-lg">Simpan</button>
            </x-ui.card-footer>
        </x-ui.card>
    </form>

    {{-- Reviews Section --}}
    @if ($contractor->reviews->count() > 0)
        <x-ui.card class="mt-6">
            <x-ui.card-header>
                <x-ui.card-title>Ulasan ({{ $contractor->reviews->count() }})</x-ui.card-title>
                <x-ui.card-description>Urus ulasan pelanggan untuk kontraktor ini</x-ui.card-description>
            </x-ui.card-header>
            <x-ui.card-content>
                <div class="divide-y divide-border">
                    @foreach ($contractor->reviews as $review)
                        <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium">{{ $review->reviewer_name }}</span>
                                    <div class="flex items-center gap-0.5 text-amber-500">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="size-3.5 {{ $i <= $review->rating ? 'fill-current' : 'text-muted-foreground/30' }}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                            </svg>
                                        @endfor
                                    </div>
                                    @php
                                        $rVariant = match($review->status) {
                                            'approved' => 'success',
                                            'rejected' => 'destructive',
                                            default => 'warning',
                                        };
                                        $rLabel = match($review->status) {
                                            'approved' => 'Diluluskan',
                                            'rejected' => 'Ditolak',
                                            default => 'Menunggu',
                                        };
                                    @endphp
                                    <x-ui.badge :variant="$rVariant" class="text-[10px]">{{ $rLabel }}</x-ui.badge>
                                </div>
                                @if ($review->comment)
                                    <p class="mt-1 text-sm text-muted-foreground">{{ $review->comment }}</p>
                                @endif
                                <p class="mt-1 text-xs text-muted-foreground/70">{{ $review->created_at?->diffForHumans() }}</p>
                            </div>
                            @if ($review->status === 'pending')
                                <div class="flex items-center gap-1">
                                    <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-ghost btn-xs rounded-lg text-emerald-600">Luluskan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reviews.reject', $review) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-ghost btn-xs rounded-lg text-destructive">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </x-ui.card-content>
        </x-ui.card>
    @endif
</x-layouts.admin>
