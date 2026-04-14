<x-layouts.app :title="'Daftar Kontraktor'">
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <nav class="mb-6 flex items-center gap-1.5 text-sm text-muted-foreground">
            <a href="{{ route('home') }}" class="transition-colors hover:text-foreground">Utama</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <a href="{{ route('contractors.index') }}" class="transition-colors hover:text-foreground">Kontraktor</a>
            <svg class="size-3.5 text-muted-foreground/50" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
            <span class="font-medium text-foreground">Daftar</span>
        </nav>

        <x-ui.card>
            <x-ui.card-header class="border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-lg bg-primary/10">
                        <svg class="size-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" /></svg>
                    </div>
                    <div>
                        <x-ui.card-title>Pendaftaran Kontraktor</x-ui.card-title>
                        <x-ui.card-description>Daftarkan syarikat anda untuk muncul dalam direktori kontraktor kami.</x-ui.card-description>
                    </div>
                </div>
            </x-ui.card-header>

            <form action="{{ route('contractors.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <x-ui.card-content class="space-y-5 pt-6">
                    <div>
                        <label for="company_name" class="mb-2 block text-sm font-medium">Nama Syarikat <span class="text-destructive">*</span></label>
                        <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}" required class="input-field @error('company_name') !border-destructive @enderror" placeholder="Nama syarikat atau enterprise">
                        @error('company_name') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="registration_no" class="mb-2 block text-sm font-medium">No. Pendaftaran (CIDB/SSM)</label>
                        <input type="text" name="registration_no" id="registration_no" value="{{ old('registration_no') }}" class="input-field" placeholder="cth: CIDB-G7-2024-0012">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-medium">No. Telefon <span class="text-destructive">*</span></label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required class="input-field @error('phone') !border-destructive @enderror" placeholder="01XXXXXXXXX">
                            @error('phone') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="whatsapp" class="mb-2 block text-sm font-medium">No. WhatsApp</label>
                            <input type="tel" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" class="input-field @error('whatsapp') !border-destructive @enderror" placeholder="01XXXXXXXXX">
                            @error('whatsapp') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">Emel</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="input-field @error('email') !border-destructive @enderror" placeholder="syarikat@email.com">
                        @error('email') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="state_id" class="mb-2 block text-sm font-medium">Negeri <span class="text-destructive">*</span></label>
                            <select name="state_id" id="state_id" required class="select-field @error('state_id') !border-destructive @enderror">
                                <option value="">Pilih negeri</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}" @selected(old('state_id') == $state->id)>{{ $state->name }}</option>
                                @endforeach
                            </select>
                            @error('state_id') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="district" class="mb-2 block text-sm font-medium">Daerah <span class="text-destructive">*</span></label>
                            <input type="text" name="district" id="district" value="{{ old('district') }}" required class="input-field @error('district') !border-destructive @enderror" placeholder="cth: Kota Bharu">
                            @error('district') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="max-w-[200px]">
                        <label for="postcode" class="mb-2 block text-sm font-medium">Poskod <span class="text-destructive">*</span></label>
                        <input type="text" name="postcode" id="postcode" value="{{ old('postcode') }}" required maxlength="5" class="input-field @error('postcode') !border-destructive @enderror" placeholder="15000">
                        @error('postcode') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="bio" class="mb-2 block text-sm font-medium">Biodata Syarikat</label>
                        <textarea name="bio" id="bio" rows="4" class="textarea-field @error('bio') !border-destructive @enderror" placeholder="Ceritakan tentang syarikat dan pengalaman anda...">{{ old('bio') }}</textarea>
                        <p class="mt-1.5 text-xs text-muted-foreground">Maksimum 1000 aksara</p>
                        @error('bio') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="logo" class="mb-2 block text-sm font-medium">Logo Syarikat</label>
                        <input type="file" name="logo" id="logo" accept="image/jpeg,image/png" class="input-field file:mr-4 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1 file:text-sm file:font-medium file:text-white hover:file:bg-primary/90">
                        <p class="mt-1.5 text-xs text-muted-foreground">JPEG atau PNG, maksimum 2MB</p>
                        @error('logo') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-3 block text-sm font-medium">Pengkhususan</label>
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                            @php $specs = ['banglo' => 'Banglo', 'teres' => 'Teres', 'semi-d' => 'Semi-D', 'rumah-kampung' => 'Rumah Kampung', 'kontena' => 'Kontena']; @endphp
                            @foreach ($specs as $value => $label)
                                <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border-2 px-3.5 py-2.5 transition-all duration-150 hover:border-primary/30 has-checked:border-primary has-checked:bg-primary/5">
                                    <input type="checkbox" name="specializations[]" value="{{ $value }}" @checked(is_array(old('specializations')) && in_array($value, old('specializations'))) class="size-4 rounded border-input text-primary focus:ring-ring">
                                    <span class="text-sm font-medium">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="flex cursor-pointer items-start gap-2.5">
                            <input type="checkbox" name="terms" value="1" @checked(old('terms')) class="mt-0.5 size-4 rounded border-input text-primary focus:ring-ring">
                            <span class="text-sm">Saya bersetuju dengan syarat & terma. Maklumat yang diberikan adalah tepat dan benar.</span>
                        </label>
                        @error('terms') <p class="mt-1.5 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>
                </x-ui.card-content>

                <x-ui.card-footer class="gap-3 border-t border-border pt-6">
                    <button type="submit" class="btn-primary rounded-lg">Daftar</button>
                    <a href="{{ route('contractors.index') }}" class="btn-outline rounded-lg">Batal</a>
                </x-ui.card-footer>
            </form>
        </x-ui.card>
    </div>
</x-layouts.app>
