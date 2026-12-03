<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Admin Approval - DriveGuard LTO Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased text-slate-800">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-5">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>

        <span class="text-xs font-bold uppercase tracking-widest text-amber-600">Approval Required</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Pending Primary Admin Approval</h1>
        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
            Your account request
            @if(!empty($email))
                (<span class="font-semibold text-slate-700">{{ $email }}</span>)
            @endif
            must first be approved by the Primary LTO Administrator before email verification, OTP, or portal login is enabled.
        </p>

        @if(session('status'))
            <div class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-6 flex flex-col sm:flex-row gap-2.5 justify-center">
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-[#465FFF] hover:bg-blue-700 text-white text-xs font-semibold transition">
                Back to Sign In
            </a>
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                DriveGuard Home
            </a>
        </div>
    </div>
</body>
</html>