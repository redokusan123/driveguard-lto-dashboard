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
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-11 h-11 rounded-xl object-cover border border-white/20 shadow-md">
                    <span class="text-2xl font-bold tracking-tight">DriveGuard</span>
                </div>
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
            <div class="md:hidden flex items-center gap-3 mb-6">
                <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-10 h-10 rounded-xl object-cover border border-slate-200">
                <span class="text-xl font-bold text-slate-900">DriveGuard</span>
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
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#465FFF] focus:ring-[#465FFF]">
                        <span>Keep me logged in</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-[#465FFF] hover:bg-blue-700 text-white font-semibold py-3 rounded-xl shadow-sm transition text-sm">
                    Sign In to Dashboard
                </button>
            </form>
        </div>

    </div>

</body>
</html>