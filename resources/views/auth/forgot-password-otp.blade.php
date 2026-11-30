<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password (OTP) - DriveGuard LTO Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8">
        <div class="flex items-center gap-3 mb-6">
            <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-10 h-10 rounded-xl object-cover border border-slate-200">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Forgot Password</h1>
                <p class="text-xs text-slate-500">6-Digit Email OTP Verification</p>
            </div>
        </div>

        @if(session('status'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.otp.send') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Registered Admin Email</label>
                <input type="email" name="email" value="{{ $email }}" required autofocus
                    placeholder="admin@lto.gov.ph"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
            </div>
            <button type="submit"
                class="w-full bg-[#465FFF] hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                Send 6-Digit OTP
            </button>
        </form>

        <form method="POST" action="{{ route('password.otp.verify') }}" class="mt-6 pt-6 border-t border-slate-100 space-y-4">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Enter 6-Digit Verification Code</label>
                <input type="text" name="otp" maxlength="6" pattern="\d{6}" inputmode="numeric" required
                    placeholder="123456"
                    class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm tracking-widest text-center font-mono font-bold focus:outline-none focus:ring-2 focus:ring-[#465FFF]/20 focus:border-[#465FFF]">
            </div>
            <button type="submit"
                class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                Verify OTP & Continue
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs font-medium text-[#465FFF] hover:underline">Back to Sign In</a>
        </div>
    </div>
</body>
</html>
