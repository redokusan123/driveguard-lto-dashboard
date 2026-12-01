<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email Address - DriveGuard LTO Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased text-slate-800">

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
                    <h1 class="text-3xl font-bold mt-2 leading-snug">Administrator Account Verification</h1>
                    <p class="text-sm text-slate-400 mt-4 leading-relaxed">
                        Confirming your official email address secures telemetry access, violation audit exports, and PUV driver credential provisioning.
                    </p>
                </div>
            </div>

            <div class="relative z-10 pt-8 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                <span>Region XI Enforcement</span>
                <span id="statusBadge" class="inline-flex items-center gap-1.5 text-amber-400 font-medium">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span> Verification Required
                </span>
            </div>
        </div>

        <!-- Right Verification Panel -->
        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <div class="md:hidden flex items-center gap-3 mb-6">
                <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-10 h-10 rounded-xl object-cover border border-slate-200">
                <span class="text-xl font-bold text-slate-900">DriveGuard</span>
            </div>

            <div class="w-12 h-12 rounded-2xl bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-slate-900">Verify Your Email</h2>
            <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
                Thanks for signing up! Before accessing the telemetry portal, please verify your email address by clicking the link we sent to:
            </p>

            @if(Auth::user()?->email)
                <div class="mt-3.5 inline-flex items-center gap-2 rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-800 w-fit">
                    <svg class="w-4 h-4 text-[#465FFF] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                    <span>{{ Auth::user()->email }}</span>
                </div>
            @endif

            <!-- Live Verified Banner (Hidden until verified) -->
            <div id="verifiedSuccessBanner" class="hidden mt-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Email verified! Redirecting to DriveGuard Dashboard...</span>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>A new verification link has been sent to the email address you provided during registration.</span>
                </div>
            @elseif (session('status'))
                <div class="mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-6 space-y-3">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-[#465FFF] hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow-sm transition text-sm inline-flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                        Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-white hover:bg-slate-50 text-slate-600 hover:text-slate-900 font-semibold py-2.5 px-4 rounded-xl border border-slate-200 transition text-xs">
                        Log Out
                    </button>
                </form>
            </div>

            <p class="mt-6 pt-5 border-t border-slate-100 text-[11px] text-slate-400 leading-relaxed">
                Didn't receive the email? Check your <strong class="text-slate-600 font-medium">Spam / Junk</strong> folder or click <strong class="text-slate-600 font-medium">Resend Verification Email</strong>.
            </p>
        </div>

    </div>

    @if (Route::has('verification.status'))
    <script>
        (function () {
            const statusUrl = "{{ route('verification.status') }}";
            const dashboardUrl = "{{ route('dashboard') }}";
            let isRedirecting = false;

            async function checkVerificationStatus() {
                if (isRedirecting) return;

                try {
                    const response = await fetch(statusUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin',
                        cache: 'no-store'
                    });

                    if (!response.ok) return;

                    const data = await response.json();
                    if (data && data.verified === true) {
                        isRedirecting = true;

                        const banner = document.getElementById('verifiedSuccessBanner');
                        if (banner) banner.classList.remove('hidden');

                        const badge = document.getElementById('statusBadge');
                        if (badge) {
                            badge.className = 'inline-flex items-center gap-1.5 text-emerald-400 font-medium';
                            badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-400"></span> Verified';
                        }

                        setTimeout(() => {
                            window.location.href = dashboardUrl;
                        }, 800);
                    }
                } catch (e) {
                    // Ignore transient network errors and retry on next interval
                }
            }

            window.addEventListener('focus', checkVerificationStatus);
            setInterval(checkVerificationStatus, 3000);
        })();
    </script>
    @endif

</body>
</html>