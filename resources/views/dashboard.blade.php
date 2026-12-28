<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Phish Fools</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        .card-glow {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-glow:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 60px -15px rgba(139, 92, 246, 0.15);
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            background: rgba(139, 92, 246, 0.03);
        }

        .btn-danger {
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
        }
    </style>
</head>

<body class="bg-[#06070b] text-white antialiased">

    <!-- ================= TOP NAVBAR ================= -->

    <header class="fixed inset-x-0 top-0 z-50">

        <div class="mx-auto max-w-7xl px-6 lg:px-10">

            <nav class="mt-5 flex h-16 items-center justify-between rounded-2xl border border-white/[0.08] bg-[#0b0d13]/80 px-5 shadow-2xl backdrop-blur-xl transition-all duration-300 hover:border-white/[0.12]">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10 transition duration-300 group-hover:border-violet-400/40 group-hover:bg-violet-500/20">
                        <svg class="h-5 w-5 text-violet-400 transition duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.7 1.7 3.6-3.6" />
                        </svg>
                    </div>
                    <span class="font-['Space_Grotesk'] text-lg font-semibold tracking-tight transition duration-300 group-hover:text-white">
                        Phish<span class="text-violet-400">Fools</span>
                    </span>
                </a>

                <!-- RIGHT SIDE -->
                <div class="flex items-center gap-4">

                    <!-- 2FA Status Badge -->
                    <div class="hidden md:block">
                        @if(Auth::user()->two_factor_enabled)
                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1.5 animate-pulse"></span>
                                2FA Enabled
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-yellow-500/10 text-yellow-400 border border-yellow-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-400 mr-1.5"></span>
                                2FA Disabled
                            </span>
                        @endif
                    </div>

                    <!-- User Info -->
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-zinc-500">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="h-9 w-9 rounded-full bg-violet-500/20 flex items-center justify-center border border-violet-400/20">
                            <span class="text-sm font-semibold text-violet-400">{{ substr(Auth::user()->name, 0, 1) }}</span>
                        </div>
                    </div>
                </div>

            </nav>

        </div>

    </header>

    <!-- ================= MAIN CONTENT ================= -->

    <main class="pt-28 pb-12">

        <div class="mx-auto max-w-7xl px-6 lg:px-10">

            <!-- Welcome Section -->
            <div class="mb-8">
                <h2 class="font-['Space_Grotesk'] text-3xl font-bold text-white">
                    Welcome back, {{ Auth::user()->name }}! 
                </h2>
                <p class="mt-1 text-sm text-zinc-500">
                    Here's what's happening with your account today.
                </p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <!-- Security Status -->
                <div class="stat-card rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-blue-500/10">
                            <svg class="w-6 h-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Security Status</p>
                            <p class="text-lg font-semibold text-white">
                                @if(Auth::user()->two_factor_enabled)
                                    <span class="text-emerald-400">● Secured</span>
                                @else
                                    <span class="text-yellow-400">● At Risk</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 2FA Status -->
                <div class="stat-card rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-violet-500/10">
                            <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">2FA Status</p>
                            <p class="text-lg font-semibold text-white">
                                @if(Auth::user()->two_factor_enabled)
                                    <span class="text-emerald-400">✓ Enabled</span>
                                @else
                                    <span class="text-red-400">✗ Disabled</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Devices -->
                <div class="stat-card rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-cyan-500/10">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Devices</p>
                            <p class="text-lg font-semibold text-white">
                                {{ Auth::user()->devices()->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Last Login -->
                <div class="stat-card rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-center">
                        <div class="p-3 rounded-xl bg-amber-500/10">
                            <svg class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Last Login</p>
                            <p class="text-lg font-semibold text-white">
                                {{ Auth::user()->last_login_at ? Auth::user()->last_login_at->diffForHumans() : 'First time' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-8">

                <!-- 2FA Section -->
                <div class="card-glow rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-start gap-4">
                        <div class="p-3 rounded-xl bg-violet-500/10">
                            <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-white">Two-Factor Authentication</h3>
                            <p class="mt-1 text-sm text-zinc-500">
                                @if(Auth::user()->two_factor_enabled)
                                    Your account is protected with 2FA. You'll need to enter a verification code each time you log in from a new device.
                                @else
                                    Add an extra layer of security to your account by enabling two-factor authentication.
                                @endif
                            </p>
                            <div class="mt-4 flex flex-wrap gap-3">
                                <a href="{{ route('two-factor.setup') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-violet-500 hover:bg-violet-400 text-white text-sm font-medium transition duration-300 hover:scale-105 active:scale-95">
                                    @if(Auth::user()->two_factor_enabled)
                                         Manage 2FA Settings
                                    @else
                                         Enable 2FA Now
                                    @endif
                                </a>

                                @if(Auth::user()->two_factor_enabled)
                                    <a href="{{ route('two-factor.setup') }}" class="inline-flex items-center px-4 py-2 rounded-xl border border-red-400/30 text-red-400 hover:bg-red-500/10 hover:border-red-400/50 text-sm font-medium transition duration-300 hover:scale-105 active:scale-95">
                                         Disable 2FA
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Security Overview -->
                <div class="card-glow rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 transition duration-300 hover:border-violet-400/20">
                    <div class="flex items-start gap-4">
                        <div class="p-3 rounded-xl bg-emerald-500/10">
                            <svg class="w-6 h-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-semibold text-white">Security Overview</h3>
                            <div class="mt-3 space-y-2 text-sm">
                                <div class="flex items-center justify-between border-b border-white/[0.04] pb-2">
                                    <span class="text-zinc-500">Password</span>
                                    <span class="text-emerald-400">✓ Secure</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-white/[0.04] pb-2">
                                    <span class="text-zinc-500">2FA</span>
                                    @if(Auth::user()->two_factor_enabled)
                                        <span class="text-emerald-400">✓ Enabled</span>
                                    @else
                                        <span class="text-yellow-400">⚠ Not Enabled</span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between border-b border-white/[0.04] pb-2">
                                    <span class="text-zinc-500">Devices</span>
                                    <span class="text-white">{{ Auth::user()->devices()->count() }} device(s)</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-zinc-500">Failed Attempts</span>
                                    <span class="text-white">{{ Auth::user()->failed_login_attempts ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <a href="{{ route('profile.edit') }}" class="card-glow group rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 text-center transition duration-300 hover:border-violet-400/20 hover:bg-white/[0.02]">
                    <div class="text-3xl mb-2">👤</div>
                    <h4 class="text-sm font-semibold text-white transition duration-300 group-hover:text-violet-400">Edit Profile</h4>
                    <p class="text-xs text-zinc-500">Update your profile information</p>
                </a>

                <a href="{{ route('security.status') }}" class="card-glow group rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 text-center transition duration-300 hover:border-violet-400/20 hover:bg-white/[0.02]">
                    <div class="text-3xl mb-2">📊</div>
                    <h4 class="text-sm font-semibold text-white transition duration-300 group-hover:text-violet-400">Security Events</h4>
                    <p class="text-xs text-zinc-500">View security logs</p>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="card-glow group w-full rounded-2xl border border-white/[0.06] bg-[#0b0d13] p-6 text-center transition duration-300 hover:border-red-400/20 hover:bg-red-500/[0.03] cursor-pointer">
                        <div class="text-3xl mb-2"></div>
                        <h4 class="text-sm font-semibold text-white transition duration-300 group-hover:text-red-400">Logout</h4>
                        <p class="text-xs text-zinc-500">Securely end your session</p>
                    </button>
                </form>

            </div>

            <!-- Footer -->
            <div class="mt-12 border-t border-white/[0.06] pt-6 text-center">
                <p class="text-xs text-zinc-600">
                    Phish Fools Adaptive Security Engine v1.0
                </p>
            </div>

        </div>

    </main>

</body>
</html>