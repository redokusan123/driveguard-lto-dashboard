@php
    $authUser = Auth::user();
    $userInitials = strtoupper(substr($authUser->name ?? 'LTO', 0, 2));
    $userPhoto = $authUser->profile_photo ?? null;
@endphp

<div class="relative pl-2 border-l border-slate-200" id="fbProfileDropdownWrapper">
    <!-- Trigger Button (Facebook-style Avatar + Mini Chevron) -->
    <button type="button" id="fbProfileTrigger"
        class="flex items-center gap-2.5 p-1 rounded-full hover:bg-slate-100 transition focus:outline-none">
        <div class="relative">
            @if($userPhoto)
                <img src="{{ $userPhoto }}" alt="Profile" class="w-9 h-9 rounded-full object-cover border border-slate-200">
            @else
                <div class="w-9 h-9 rounded-full bg-slate-900 text-white flex items-center justify-center text-xs font-bold">
                    {{ $userInitials }}
                </div>
            @endif
            <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full bg-slate-200 border-2 border-white flex items-center justify-center text-slate-700">
                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </span>
        </div>
        <div class="hidden sm:block text-left pr-1">
            <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $authUser->name ?? 'LTO Admin' }}</p>
            <p class="text-[11px] text-slate-500">Region XI Telemetry</p>
        </div>
    </button>

    <!-- Facebook-Style Dropdown Card -->
    <div id="fbProfileMenu"
        class="hidden absolute right-0 mt-2.5 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 p-3 z-50">
        
        <!-- Top Profile Card -->
        <div class="bg-[#F9FAFB] rounded-xl p-3.5 border border-slate-200 shadow-2xs mb-2.5">
            <div class="flex items-center gap-3">
                <div class="relative shrink-0">
                    @if($userPhoto)
                        <img src="{{ $userPhoto }}" alt="Profile" class="w-12 h-12 rounded-full object-cover border-2 border-[#465FFF]">
                    @else
                        <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center text-sm font-bold border-2 border-[#465FFF]">
                            {{ $userInitials }}
                        </div>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-900 truncate">{{ $authUser->name ?? 'LTO Admin' }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $authUser->email ?? '' }}</p>
                </div>
            </div>

            <div class="mt-3 pt-2.5 border-t border-slate-200 flex items-center justify-between gap-2">
                <button type="button" onclick="document.getElementById('profilePhotoInput').click()"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-[#465FFF] bg-[#ECF3FF] hover:bg-blue-100 rounded-lg transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                    </svg>
                    Change Photo
                </button>

                @if($userPhoto)
                    <form method="POST" action="{{ route('profile.photo.remove') }}" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded-lg transition">
                            Remove
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Menu Items -->
        <div class="space-y-1">
            <!-- Display / Dark Mode Toggle -->
            <button type="button" id="darkModeToggleBtn"
                class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl hover:bg-slate-100 transition">
                <span class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                        </svg>
                    </span>
                    <span class="text-left">
                        <span class="block text-sm font-semibold text-slate-800">Dark Mode</span>
                        <span id="darkModeStatusText" class="block text-[11px] text-slate-500">Off</span>
                    </span>
                </span>
                <span id="darkModeSwitchTrack" class="w-10 h-5 rounded-full bg-slate-300 relative transition">
                    <span id="darkModeSwitchThumb" class="absolute top-0.5 left-0.5 w-4 h-4 rounded-full bg-white shadow-xs transition-transform"></span>
                </span>
            </button>

            <!-- Security & Access Link -->
            <a href="{{ route('security.index') }}"
                class="w-full flex items-center justify-between px-2.5 py-2 rounded-xl hover:bg-slate-100 transition">
                <span class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-slate-800">Security & Access</span>
                </span>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

            <!-- Log Out -->
            <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-3 px-2.5 py-2 rounded-xl hover:bg-red-50 transition group">
                    <span class="w-9 h-9 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                    </span>
                    <span class="text-sm font-semibold text-red-600">Log Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Hidden Base64 Photo Upload Form -->
    <form id="profilePhotoForm" method="POST" action="{{ route('profile.photo.update') }}" class="hidden">
        @csrf
        <input type="hidden" name="profile_photo" id="profilePhotoData">
    </form>
    <input type="file" id="profilePhotoInput" accept="image/*" class="hidden">
</div>

<script>
    (function () {
        const trigger = document.getElementById('fbProfileTrigger');
        const menu = document.getElementById('fbProfileMenu');
        const wrapper = document.getElementById('fbProfileDropdownWrapper');
        const darkBtn = document.getElementById('darkModeToggleBtn');
        const statusText = document.getElementById('darkModeStatusText');
        const track = document.getElementById('darkModeSwitchTrack');
        const thumb = document.getElementById('darkModeSwitchThumb');
        const photoInput = document.getElementById('profilePhotoInput');

        function syncDarkModeUI() {
            const isDark = document.documentElement.classList.contains('dark');
            if (statusText) statusText.textContent = isDark ? 'On' : 'Off';
            if (track) {
                track.classList.toggle('bg-[#465FFF]', isDark);
                track.classList.toggle('bg-slate-300', !isDark);
            }
            if (thumb) {
                thumb.style.transform = isDark ? 'translateX(20px)' : 'translateX(0)';
            }
        }

        if (trigger && menu) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (wrapper && !wrapper.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });
        }

        if (darkBtn) {
            darkBtn.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('dark');
                localStorage.setItem('driveguard_theme', isDark ? 'dark' : 'light');
                syncDarkModeUI();
            });
        }

        if (photoInput) {
            photoInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = new Image();
                    img.onload = function () {
                        const size = 200;
                        const canvas = document.createElement('canvas');
                        canvas.width = size;
                        canvas.height = size;
                        const ctx = canvas.getContext('2d');

                        const minSide = Math.min(img.width, img.height);
                        const sx = (img.width - minSide) / 2;
                        const sy = (img.height - minSide) / 2;

                        ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);
                        const base64 = canvas.toDataURL('image/jpeg', 0.82);

                        document.getElementById('profilePhotoData').value = base64;
                        document.getElementById('profilePhotoForm').submit();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        syncDarkModeUI();
    })();
</script>