<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SKOLA</title>
    <meta name="description" content="Login ke dashboard SKOLA - Sistem Kelola Operasional & Layanan Akademik.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        skola: {
                            DEFAULT: '#112E81',
                            dark: '#0C2266',
                            light: '#1E40AF',
                            accent: '#3B82F6',
                        },
                    },
                },
            },
        };
    </script>
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-fade-in { animation: fadeIn 0.6s ease forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Decorative grid pattern */
        .grid-pattern {
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>

<body class="font-poppins min-h-screen bg-slate-50 antialiased">
    <div class="flex min-h-screen">
        {{-- Left Side - Branding Panel --}}
        <div class="relative hidden w-1/2 overflow-hidden bg-gradient-to-br from-skola via-skola-light to-skola-accent lg:flex lg:flex-col lg:items-center lg:justify-center">
            {{-- Decorative elements --}}
            <div class="absolute inset-0 grid-pattern"></div>
            <div class="absolute -left-20 -top-20 h-72 w-72 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute right-10 top-10 h-20 w-20 rounded-2xl bg-white/5 rotate-12 animate-float"></div>
            <div class="absolute bottom-20 left-10 h-16 w-16 rounded-full bg-white/5 animate-float" style="animation-delay: 2s;"></div>

            <div class="relative z-10 max-w-md px-12 text-center">
                {{-- Logo --}}
                <div class="mx-auto mb-8 flex h-20 w-20 items-center justify-center rounded-2xl bg-white/10 backdrop-blur-sm shadow-lg shadow-black/10 animate-fade-in">
                    <svg class="h-10 w-10 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
                        <path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2" />
                        <path d="M18 5v17" />
                        <path d="m4 6 8-4 8 4" />
                        <path d="M6 5v17" />
                        <circle cx="12" cy="9" r="2" />
                    </svg>
                </div>

                <h1 class="mb-3 text-4xl font-bold tracking-tight text-white animate-fade-in delay-100 opacity-0">
                    SKOLA
                </h1>
                <p class="mb-8 text-lg font-medium leading-relaxed text-white/80 animate-fade-in delay-200 opacity-0">
                    Sistem Kelola Operasional<br>& Layanan Akademik
                </p>

                {{-- Feature highlights --}}
                <div class="space-y-4 animate-fade-in delay-300 opacity-0">
                    <div class="flex items-center gap-3 rounded-xl bg-white/10 px-5 py-3 backdrop-blur-sm">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white/20">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-white/90">Manajemen Data Siswa & Guru</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl bg-white/10 px-5 py-3 backdrop-blur-sm">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white/20">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                <line x1="16" x2="16" y1="2" y2="6" />
                                <line x1="8" x2="8" y1="2" y2="6" />
                                <line x1="3" x2="21" y1="10" y2="10" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-white/90">Jadwal & Absensi Terintegrasi</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-xl bg-white/10 px-5 py-3 backdrop-blur-sm">
                        <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-white/20">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="20" height="14" x="2" y="5" rx="2" />
                                <line x1="2" x2="22" y1="10" y2="10" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-white/90">Administrasi Keuangan SPP</span>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="absolute bottom-6 text-xs text-white/40">
                &copy; {{ date('Y') }} SKOLA. All rights reserved.
            </div>
        </div>

        {{-- Right Side - Login Form --}}
        <div class="flex w-full flex-col items-center justify-center px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-[420px]">
                {{-- Mobile Logo --}}
                <div class="mb-8 text-center lg:hidden">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-skola to-skola-accent shadow-lg shadow-skola/20">
                        <svg class="h-8 w-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
                            <path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2" />
                            <path d="M18 5v17" />
                            <path d="m4 6 8-4 8 4" />
                            <path d="M6 5v17" />
                            <circle cx="12" cy="9" r="2" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-slate-900">SKOLA</h2>
                    <p class="mt-1 text-sm text-slate-500">Sistem Kelola Operasional & Layanan Akademik</p>
                </div>

                {{-- Form Header --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-900">Selamat Datang 👋</h2>
                    <p class="mt-2 text-sm text-slate-500">Masukkan kredensial Anda untuk mengakses dashboard</p>
                </div>

                {{-- Error Alert --}}
                @if ($errors->any())
                    <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                        <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-red-500" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />
                        </svg>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p class="text-sm font-medium text-red-700">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login.submit') }}" class="space-y-5" id="loginForm">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Email
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="20" height="16" x="2" y="4" rx="2" />
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                </svg>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-4 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition-all duration-200 focus:border-skola-accent focus:outline-none focus:ring-2 focus:ring-skola-accent/20 @error('email') border-red-300 focus:border-red-500 focus:ring-red-500/20 @enderror"
                                placeholder="admin@skola.id" required autofocus>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Password
                        </label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="h-5 w-5 text-slate-400" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </div>
                            <input type="password" id="password" name="password"
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-12 pr-12 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition-all duration-200 focus:border-skola-accent focus:outline-none focus:ring-2 focus:ring-skola-accent/20"
                                placeholder="••••••••" required>
                            <button type="button" onclick="togglePassword()" id="togglePasswordBtn"
                                class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-slate-600 transition">
                                <svg id="eyeIcon" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg id="eyeOffIcon" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
                                    <line x1="2" x2="22" y1="2" y2="22" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input type="checkbox" name="remember" id="remember"
                                class="h-4 w-4 rounded border-slate-300 text-skola-accent focus:ring-skola-accent/30">
                            <span class="text-sm text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="btn-login"
                        class="group relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-skola to-skola-light py-3 text-sm font-semibold text-white shadow-lg shadow-skola/25 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl hover:shadow-skola/30 active:translate-y-0">
                        <span class="relative z-10">Masuk ke Dashboard</span>
                        <svg class="relative z-10 h-4 w-4 transition-transform duration-200 group-hover:translate-x-1"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                        <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/10 to-transparent transition-transform duration-700 group-hover:translate-x-full"></div>
                    </button>
                </form>

                {{-- Demo Credentials --}}
                <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <div class="mb-2 flex items-center gap-2">
                        <svg class="h-4 w-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>
                        <span class="text-xs font-semibold text-slate-600">Akun Demo</span>
                    </div>
                    <div class="space-y-1 text-xs text-slate-500">
                        <p>Email: <span class="font-mono font-medium text-slate-700">admin@skola.id</span></p>
                        <p>Password: <span class="font-mono font-medium text-slate-700">password</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }
    </script>
</body>

</html>
