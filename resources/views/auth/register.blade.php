<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register LTO Admin - DriveGuard Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="mb-5">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#465FFF] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Back to DriveGuard Home</span>
            </a>
        </div>

        <div class="flex items-center gap-3 mb-6">
            <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-11 h-11 rounded-xl object-cover border border-slate-200">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Create Admin Account</h1>
                <p class="text-xs text-slate-500">DriveGuard LTO Enforcement Portal</p>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    placeholder="Officer Juan Dela Cruz"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Official Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    placeholder="officer@lto.gov.ph"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">LTO Authorization / Invite Code</label>
                <input type="text" name="invite_code" value="{{ old('invite_code') }}" required
                    placeholder="Enter LTO invite code"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                <p class="text-[11px] text-slate-400 mt-1">Required to verify LTO personnel authorization.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="reg_password" name="password" required autocomplete="new-password"
                        placeholder="Minimum 8 characters"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    <button type="button" onclick="toggleRegPassword('reg_password')"
                        class="absolute inset-y-0 right-0 px-3.5 text-xs font-medium text-slate-400 hover:text-slate-700">
                        Show
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                <div class="relative">
                    <input type="password" id="reg_password_confirm" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Re-enter password"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
                    <button type="button" onclick="toggleRegPassword('reg_password_confirm')"
                        class="absolute inset-y-0 right-0 px-3.5 text-xs font-medium text-slate-400 hover:text-slate-700">
                        Show
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-[#465FFF] hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow-sm transition">
                Register & Verify Email
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Already have an admin account?
            <a href="{{ route('login') }}" class="font-semibold text-[#465FFF] hover:underline">
                Sign in here
            </a>
        </div>
    </div>

    <script>
        function toggleRegPassword(inputId) {
            const input = document.getElementById(inputId);
            const btn = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>