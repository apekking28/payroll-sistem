<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('logo.svg') }}">
    <title>Login | Sistem Penggajian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50">

    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-sm">
            <!-- Branding -->
            <div class="text-center mb-8">
                <div class="w-12 h-12 bg-blue-600 rounded-xl mx-auto mb-4 flex items-center justify-center">
                    <span class="text-white font-bold text-xl">IF</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h1>
                <p class="text-slate-500 text-sm">Masuk ke sistem penggajian Anda</p>
            </div>

            <!-- Card -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
                @if($errors->any())
                    <div class="bg-red-50 text-red-600 px-4 py-3 rounded-lg mb-6 text-sm font-medium border border-red-100">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email</label>
                        <input type="email" name="email" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all" placeholder="name@company.com" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Password</label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="w-full  cursor-pointer bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-all active:scale-[0.98] shadow-lg shadow-blue-500/20">
                        Masuk Sekarang
                    </button>
                </form>
            </div>

            <p class="text-center text-slate-400 text-xs mt-8">
                &copy; {{ date('Y') }} Apekking
            </p>
        </div>
    </div>
</body>
</html>
