<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Page Not Found - DriveGuard LTO Portal</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F9FAFB] min-h-screen flex items-center justify-center p-4 antialiased text-slate-800">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200 p-8 text-center">
        <div class="w-14 h-14 rounded-2xl bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center mx-auto mb-5 font-extrabold text-lg">
            404
        </div>
        <span class="text-xs font-bold uppercase tracking-widest text-[#465FFF]">Page Not Found</span>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Route Does Not Exist</h1>
        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
            The DriveGuard LTO Portal page you are looking for may have been moved or does not exist.
        </p>
        <div class="mt-6 flex flex-col sm:flex-row gap-2.5 justify-center">
            <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-[#465FFF] hover:bg-blue-700 text-white text-xs font-semibold transition">
                Go to DriveGuard Home
            </a>
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                Open Dashboard
            </a>
        </div>
    </div>
</body>
</html>