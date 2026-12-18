<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Buku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body
    class="bg-gradient-to-br from-slate-50 via-white to-indigo-50/50 text-slate-800 flex items-center justify-center min-h-screen p-4 antialiased">

    <div class="w-full max-w-md">
        <!-- Brand / Logo Header -->
        <div class="flex flex-col items-center mb-6">
            <div
                class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200 mb-3">
                <span class="material-icons text-2xl" aria-hidden="true">menu_book</span>
            </div>
            <span class="text-sm font-semibold tracking-wide text-indigo-600 uppercase">Toko Buku</span>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/40 p-8 sm:p-9">
            <div class="text-center mb-7">
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Selamat Datang</h1>
                <p class="text-sm text-slate-500 mt-1.5">Silakan masuk ke akun Anda</p>
            </div>

            @error('loginError')
                <div role="alert"
                    class="flex items-start gap-2.5 bg-rose-50 border border-rose-200/80 text-rose-700 px-4 py-3 rounded-xl mb-5 text-sm">
                    <span class="material-icons text-[18px] text-rose-600 mt-0.5 shrink-0"
                        aria-hidden="true">error_outline</span>
                    <span>{{ $message }}</span>
                </div>
            @enderror

            <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <div class="relative">
                        <span
                            class="material-icons absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none"
                            aria-hidden="true">mail_outline</span>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                            autocomplete="email" placeholder="nama@email.com"
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                    </div>
                    <div class="relative">
                        <span
                            class="material-icons absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[18px] pointer-events-none"
                            aria-hidden="true">lock_outline</span>
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                        <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm shadow-indigo-200 transition-all duration-150 cursor-pointer">
                    <span>Masuk</span>
                    <span class="material-icons text-[18px]" aria-hidden="true">arrow_forward</span>
                </button>
            </form>
        </div>
    </div>

</body>

</html>