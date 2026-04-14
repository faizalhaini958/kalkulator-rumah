<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Log Masuk Admin — BuildCost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-muted antialiased">
    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-transparent"></div>

    <div class="relative w-full max-w-sm animate-in px-4">
        <x-ui.card class="overflow-hidden">
            <div class="bg-gradient-to-r from-sidebar to-sidebar/90 p-6 text-center text-white">
                <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-primary shadow-lg">
                    <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                </div>
                <h1 class="mt-4 text-xl font-bold">Panel Admin</h1>
                <p class="mt-1 text-sm text-zinc-400">Log masuk untuk mengurus sistem</p>
            </div>

            <div class="p-6">
                @if ($errors->any())
                    <x-ui.alert variant="destructive" class="mb-4">{{ $errors->first() }}</x-ui.alert>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">E-mel</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="input-field" placeholder="admin@bina.my">
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">Kata Laluan</label>
                        <input type="password" id="password" name="password" required class="input-field">
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="size-4 rounded border-input text-primary focus:ring-ring">
                        <label for="remember" class="text-sm text-muted-foreground">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn-primary w-full rounded-lg">Log Masuk</button>
                </form>
            </div>
        </x-ui.card>

        <p class="mt-4 text-center text-xs text-muted-foreground">
            <a href="{{ route('home') }}" class="underline transition-colors hover:text-foreground">← Kembali ke laman utama</a>
        </p>
    </div>
</body>
</html>
