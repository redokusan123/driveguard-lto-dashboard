<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - DriveGuard LTO Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <!-- Left Branding Panel -->
        <div class="bg-[#1C2434] text-white p-10 hidden md:flex flex-col justify-between relative overflow-hidden">
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 w-fit group">
                    <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-11 h-11 rounded-xl object-cover border border-white/20 shadow-md">
                    <span class="text-2xl font-bold tracking-tight group-hover:text-[#8099EC] transition">DriveGuard</span>
                </a>
                <div class="mt-12">
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#8099EC]">LTO Mati District Office</span>
                    <h1 class="text-3xl font-bold mt-2 leading-snug">Edge-IoT Drowsiness & Telemetry Portal</h1>
                    <p class="text-sm text-slate-400 mt-4 leading-relaxed">
                        Authorized administrative access for real-time spatial violation heatmaps, PUV driver account provisioning, and automated enforcement reporting.
                    </p>
                </div>
            </div>

            <div class="relative z-10 pt-8 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                <span>Region XI Enforcement</span>
                <span class="inline-flex items-center gap-1.5 text-emerald-400 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span> System Online
                </span>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#465FFF] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to DriveGuard Home</span>
                </a>

                <div class="md:hidden flex items-center gap-2">
                    <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-8 h-8 rounded-lg object-cover border border-slate-200">
                    <span class="text-base font-bold text-slate-900">DriveGuard</span>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">Sign In</h2>
            <p class="text-sm text-slate-500 mt-1">Enter your LTO administrator credentials to continue.</p>

            @if(session('status'))
                <div class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        placeholder="admin@lto.gov.ph"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-slate-200 pl-4 pr-11 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                        <button type="button" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                            <!-- Eye Icon (Show) -->
                            <svg id="eyeOpenIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <!-- Eye Slash Icon (Hide) -->
                            <svg id="eyeClosedIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#465FFF] focus:ring-[#465FFF]">
                        <span>Keep me logged in</span>
                    </label>

                    @if (Route::has('password.otp.request'))
                        <a href="{{ route('password.otp.request') }}" class="text-xs font-semibold text-[#465FFF] hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit"
                    class="w-full bg-[#465FFF] hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-sm transition text-sm">
                    Sign In to Dashboard
                </button>

                <div class="mt-6 text-center text-xs text-slate-500">
                    New LTO administrator?
                    <a href="{{ route('register') }}" class="font-semibold text-[#465FFF] hover:underline">
                        Register with LTO Invite Code
                    </a>
                </div>
            </form>
        </div>

    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>

</body>
</html>