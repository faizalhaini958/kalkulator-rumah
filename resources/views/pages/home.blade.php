<x-layouts.app title="Kalkulator Kos Pembinaan Rumah">
    {{-- Hero Section --}}
    <section class="relative overflow-hidden border-b border-border">
        {{-- Background pattern --}}
        <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-primary/3"></div>
        <div class="absolute inset-0 opacity-[0.015]" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23000&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                {{-- Badge --}}
                <div class="animate-in mb-6 inline-flex items-center gap-2 rounded-full border border-border/80 bg-background px-4 py-1.5 text-xs font-medium text-muted-foreground shadow-sm">
                    <span class="flex size-1.5 rounded-full bg-primary"></span>
                    Pantai Timur — Kelantan · Terengganu · Pahang
                </div>

                <h1 class="animate-in stagger-1 text-4xl font-extrabold tracking-tight text-foreground sm:text-5xl lg:text-[3.5rem]" style="animation-fill-mode: both;">
                    Kira Kos Bina
                    <span class="bg-gradient-to-r from-primary to-emerald-500 bg-clip-text text-transparent">Rumah</span>
                    Anda
                </h1>

                <p class="animate-in stagger-2 mt-5 text-lg leading-relaxed text-muted-foreground" style="animation-fill-mode: both;">
                    Masukkan saiz binaan, pilih jenis rumah, dan dapatkan anggaran kos serta bahan binaan dengan harga terkini di Pantai Timur.
                </p>

                {{-- Stats --}}
                <div class="animate-in stagger-3 mt-8 flex items-center justify-center gap-8 text-sm" style="animation-fill-mode: both;">
                    <div class="flex items-center gap-2 text-muted-foreground">
                        <svg class="size-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        Harga terkini
                    </div>
                    <div class="flex items-center gap-2 text-muted-foreground">
                        <svg class="size-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        3 negeri
                    </div>
                    <div class="flex items-center gap-2 text-muted-foreground">
                        <svg class="size-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        Percuma
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Calculator Section --}}
    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <livewire:building-size-form :default-state-id="$defaultStateId" />
    </section>
</x-layouts.app>
