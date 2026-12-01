<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveGuard — Real-Time Driver Drowsiness & LTO Enforcement Telemetry</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-slate-800 antialiased selection:bg-[#465FFF] selection:text-white">

    <!-- Sticky Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard Logo" class="w-10 h-10 rounded-xl object-cover shadow-xs border border-slate-200">
                <div>
                    <span class="text-lg font-bold text-slate-900 tracking-tight block leading-none">DriveGuard</span>
                    <span class="text-[11px] font-medium text-slate-500">Region XI • LTO Mati District</span>
                </div>
            </a>

            <!-- Desktop Anchor Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="#about" class="hover:text-[#465FFF] transition">About System</a>
                <a href="#features" class="hover:text-[#465FFF] transition">Features</a>
                <a href="#how-it-works" class="hover:text-[#465FFF] transition">How It Works</a>
                <a href="#partners" class="hover:text-[#465FFF] transition">Partners</a>
            </nav>

            <!-- Auth CTAs -->
            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center gap-2 bg-[#465FFF] hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
                        <span>Open Telemetry Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="hidden sm:inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition">
                            Register Admin
                        </a>
                    @endif
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 bg-[#465FFF] hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>LTO Portal Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-[#1C2434] text-white">
        <!-- Subtle Background Grid & Glow -->
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#465FFF 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#465FFF]/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Marketing Copy -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-[#8099EC]">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Edge-AI Drowsiness Analytics & LTO Enforcement Telemetry
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-white">
                    Preventing Fatigue-Related Road Accidents in <span class="text-[#8099EC]">Real Time.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                    DriveGuard combines holistic facial landmark tracking, instant in-cabin hardware alerts, and automated GPS enforcement telemetry to protect Public Utility Vehicle (PUV) drivers and commuters across Mati City and Davao Oriental.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 bg-[#465FFF] hover:bg-blue-600 text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-[#465FFF]/25 transition text-sm">
                            Go to Live Telemetry Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 bg-[#465FFF] hover:bg-blue-600 text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-[#465FFF]/25 transition text-sm">
                            Access LTO Admin Portal
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    @endauth

                    <a href="#features"
                        class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold px-6 py-3.5 rounded-xl transition text-sm">
                        Explore System Features
                    </a>
                </div>

                <!-- Quick Trust Metrics -->
                <div class="pt-6 border-t border-white/10 grid grid-cols-3 gap-4 max-w-lg">
                    <div>
                        <p class="text-xl sm:text-2xl font-bold text-white">EAR + MAR</p>
                        <p class="text-xs text-slate-400 mt-0.5">Holistic Eye & Yawn AI</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-bold text-emerald-400">Edge-First</p>
                        <p class="text-xs text-slate-400 mt-0.5">Instant Cabin Alarms</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-bold text-[#8099EC]">GIS Heatmap</p>
                        <p class="text-xs text-slate-400 mt-0.5">Region XI Route Analytics</p>
                    </div>
                </div>
            </div>

            <!-- Right Telemetry Preview Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/5 backdrop-blur-md border border-white/15 rounded-3xl p-6 shadow-2xl space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#465FFF]/20 border border-[#465FFF]/40 flex items-center justify-center text-[#8099EC]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">Live Enforcement Telemetry</p>
                                <p class="text-xs text-slate-400">LTO Mati District Command Feed</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-[11px] font-semibold">
                            ACTIVE
                        </span>
                    </div>

                    <!-- Simulated Telemetry Cards -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Detection Engine</p>
                            <p class="text-lg font-bold text-white mt-1">MediaPipe AI</p>
                            <p class="text-xs text-emerald-400 mt-1">468 Facial Landmarks</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-4">
                            <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Hardware Unit</p>
                            <p class="text-lg font-bold text-white mt-1">ESP32 Alert</p>
                            <p class="text-xs text-[#8099EC] mt-1">Audio + Visual Warning</p>
                        </div>
                    </div>

                    <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-300 font-medium">Sample Synced Event</span>
                            <span class="px-2 py-0.5 rounded-full bg-red-500/20 text-red-300 font-semibold">Microsleep Alert</span>
                        </div>
                        <div class="text-xs text-slate-400 space-y-1">
                            <p><strong class="text-slate-200">Corridor:</strong> Mati City – Davao Oriental Highway</p>
                            <p><strong class="text-slate-200">Telemetry Payload:</strong> Driver License, Plate, Speed (km/h), GPS Lock</p>
                        </div>
                    </div>

                    <div class="pt-1">
                        <a href="{{ route('login') }}" class="w-full block text-center bg-white text-[#1C2434] hover:bg-slate-100 font-bold text-xs py-3 rounded-xl transition">
                            Sign In to View Live LTO Dashboard →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About the System Section -->
    <section id="about" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-xs font-bold uppercase tracking-widest text-[#465FFF]">About DriveGuard</span>
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 leading-tight">
                    Bridging In-Vehicle Driver Safety with Proactive LTO Enforcement
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Long-haul public utility drivers operating across Davao Oriental face heightened risks of drowsiness and microsleep. Traditional roadside checkpoints only detect violations after an incident occurs.
                </p>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    <strong>DriveGuard</strong> introduces a dual-layer safety architecture: an edge-enabled mobile and ESP32 hardware unit that immediately alerts drowsy drivers inside the cabin, paired with a centralized LTO web portal that records geotagged fatigue violations for data-driven road safety enforcement.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <p class="text-sm font-bold text-slate-900">In-Cabin Prevention</p>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Immediate buzzer and voice warning before drowsiness leads to a collision.</p>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <p class="text-sm font-bold text-slate-900">Centralized LTO Oversight</p>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Verified driver registry, spatial route heatmaps, and downloadable PDF audit reports.</p>
                    </div>
                </div>
            </div>

            <!-- Architecture Summary Card -->
            <div class="lg:col-span-6">
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">System Capabilities Overview</h3>
                            <p class="text-xs text-slate-500">End-to-end hardware, mobile, and cloud integration</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#ECF3FF] text-[#465FFF] text-xs font-semibold">v1.0 Production</span>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#F9FAFB] border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center shrink-0 font-bold text-sm">01</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Edge Computer Vision (Android + MediaPipe)</h4>
                                <p class="text-xs text-slate-500 mt-1">Continuously computes Eye Aspect Ratio (EAR) and Mouth Aspect Ratio (MAR) on-device with low latency.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#F9FAFB] border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 font-bold text-sm">02</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">ESP32 Hardware Alert Module</h4>
                                <p class="text-xs text-slate-500 mt-1">Triggers physical cabin alarms upon sustained eye closure or frequent yawning even in low-signal areas.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#F9FAFB] border border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-bold text-sm">03</div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Laravel Cloud Telemetry & Spatial GIS</h4>
                                <p class="text-xs text-slate-500 mt-1">Authenticates PUV units via Sanctum API and plots fatigue hotspots on an interactive Leaflet heatmap.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Features Section -->
    <section id="features" class="py-16 sm:py-24 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-[#465FFF]">Core Capabilities</span>
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-2">Built for Road Safety & Regulatory Enforcement</h2>
                <p class="text-sm sm:text-base text-slate-500 mt-3">
                    Every component is engineered to reduce false alarms in the cabin while giving LTO administrators actionable, tamper-resistant telemetry.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#ECF3FF] text-[#465FFF] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Holistic Facial Landmark Tracking</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Tracks eye closure duration (EAR) and yawning frequency (MAR) in real time to distinguish normal blinking from genuine driver fatigue.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Instant In-Cabin IoT Alerts</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Edge processing triggers immediate audible and hardware buzzer warnings via ESP32 without waiting for cloud round-trips.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">High-Risk Route Spatial Heatmap</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Interactive Leaflet.js GIS heatmap visualizes high-incident corridors across Mati City and Davao Oriental for targeted LTO deployment.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">LTO Driver Credential Registry</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Admin-provisioned PUV driver directory enforcing official LTO license formatting, plate numbers, and vehicle classifications.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Official PDF Enforcement Reports</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Generate formatted violation summary reports filtered by Today, This Week, This Month, or All-Time with one click.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200/80 p-6 hover:border-[#465FFF]/40 hover:bg-white transition shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-slate-200/70 text-slate-800 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Invite-Only Admin Security</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Protected by LTO authorization codes, verified email onboarding, OTP password recovery, and login audit monitoring.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-16 sm:py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-bold uppercase tracking-widest text-[#465FFF]">Workflow Pipeline</span>
            <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-2">How DriveGuard Works</h2>
            <p class="text-sm sm:text-base text-slate-500 mt-3">
                From in-cabin detection to LTO enforcement analytics in three automated stages.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-xs relative">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#465FFF] text-white font-bold text-sm mb-4">1</span>
                <h3 class="text-lg font-bold text-slate-900">Detect & Alert in Cabin</h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    The driver signs in to the DriveGuard mobile app using LTO-issued credentials. Facial landmarks are analyzed continuously, triggering the ESP32 alarm the moment drowsiness is detected.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-xs relative">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#465FFF] text-white font-bold text-sm mb-4">2</span>
                <h3 class="text-lg font-bold text-slate-900">Transmit Telemetry Log</h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Each confirmed fatigue violation is packaged with the driver ID, violation classification, vehicle speed, timestamp, and GPS coordinates and synced securely to the cloud API.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-7 shadow-xs relative">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#465FFF] text-white font-bold text-sm mb-4">3</span>
                <h3 class="text-lg font-bold text-slate-900">Monitor & Enforce at LTO</h3>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    LTO Mati District personnel view real-time KPIs, inspect route heatmaps, review repeat offenders, and export official PDF violation summaries for regulatory action.
                </p>
            </div>
        </div>
    </section>

    <!-- Partners & Collaborators Section -->
    <section id="partners" class="py-16 sm:py-24 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-widest text-[#465FFF]">Institutional & Field Partners</span>
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 mt-2">Collaborating for Safer Highways</h2>
                <p class="text-sm sm:text-base text-slate-500 mt-3">
                    Developed in coordination with local transportation authorities, PUV operators, and academic researchers in Davao Oriental.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Partner 1 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-[#ECF3FF] text-[#465FFF] text-[11px] font-bold uppercase tracking-wider">
                            Government Enforcement Partner
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-3">Land Transportation Office (LTO)</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-0.5">Mati District Office • Region XI</p>
                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                            Provides regulatory guidance, driver licensing standards, and operational validation for telemetry-assisted PUV road safety enforcement.
                        </p>
                    </div>
                </div>

                <!-- Partner 2 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[11px] font-bold uppercase tracking-wider">
                            Transport Sector Cooperatives
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-3">PUV Operators & Drivers</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-0.5">Mati City & Davao Oriental Corridors</p>
                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                            Participating UV Express, PUB, PUJ, and cargo transport operators supporting real-world cabin testing and driver fatigue awareness.
                        </p>
                    </div>
                </div>

                <!-- Partner 3 -->
                <div class="bg-[#F9FAFB] rounded-2xl border border-slate-200 p-6 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 text-[11px] font-bold uppercase tracking-wider">
                            Research & Engineering
                        </span>
                        <h3 class="text-lg font-bold text-slate-900 mt-3">DriveGuard Capstone Team</h3>
                        <p class="text-xs font-semibold text-slate-500 mt-0.5">Edge-IoT & Computer Vision Research</p>
                        <p class="text-sm text-slate-600 mt-3 leading-relaxed">
                            Architects of the MediaPipe facial landmark pipeline, ESP32 hardware alert integration, and Laravel LTO enforcement dashboard.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Technology Stack Strip -->
            <div class="mt-12 pt-8 border-t border-slate-100 flex flex-wrap items-center justify-center gap-3 text-xs font-semibold text-slate-500">
                <span class="text-slate-400 uppercase tracking-wider mr-2">Powered By:</span>
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700">Google MediaPipe AI</span>
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700">ESP32 Edge IoT</span>
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700">Flutter Mobile</span>
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700">Laravel Telemetry API</span>
                <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700">Leaflet Spatial GIS</span>
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="py-14 bg-[#1C2434] text-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div>
                <h2 class="text-2xl font-bold text-white">Authorized LTO Enforcement Access</h2>
                <p class="text-sm text-slate-400 mt-1">
                    Sign in with your verified LTO administrator account to monitor live telemetry and manage PUV driver credentials.
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-[#465FFF] hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl text-sm transition">
                        Open Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-[#465FFF] hover:bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl text-sm transition">
                        LTO Portal Login
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-white/10 hover:bg-white/15 border border-white/15 text-white font-semibold px-5 py-3 rounded-xl text-sm transition">
                            Register with Invite Code
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#151C28] text-slate-400 py-8 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.jpg') }}" alt="DriveGuard" class="w-7 h-7 rounded-lg object-cover">
                <span class="font-semibold text-slate-200">DriveGuard</span>
                <span>— Real-Time Fatigue Analytics with Automated LTO Enforcement Telemetry</span>
            </div>
            <p>&copy; {{ date('Y') }} DriveGuard Research Team • Mati City, Davao Oriental (Region XI)</p>
        </div>
    </footer>

</body>
</html>