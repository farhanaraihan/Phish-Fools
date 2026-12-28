<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phish Fools — Adaptive Security</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Fade-in animation for elements */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .fade-in-delay-1 {
            animation-delay: 0.15s;
        }

        .fade-in-delay-2 {
            animation-delay: 0.3s;
        }

        .fade-in-delay-3 {
            animation-delay: 0.45s;
        }

        .fade-in-delay-4 {
            animation-delay: 0.6s;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Glow pulse animation */
        @keyframes glowPulse {
            0%, 100% {
                opacity: 0.4;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        .glow-pulse {
            animation: glowPulse 4s ease-in-out infinite;
        }

        /* Radar sweep animation */
        @keyframes radarSweep {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .radar-sweep {
            animation: radarSweep 6s linear infinite;
        }

        /* Card hover glow effect */
        .card-glow {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-glow:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 60px -15px rgba(139, 92, 246, 0.15);
        }

        /* Gradient text animation */
        .gradient-text {
            background-size: 200% 200%;
            animation: gradientMove 6s ease-in-out infinite;
        }

        @keyframes gradientMove {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        /* Navbar hover line */
        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 0;
            height: 2px;
            background: linear-gradient(to right, #a78bfa, #818cf8);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Button hover scale */
        .btn-scale {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-scale:hover {
            transform: scale(1.05);
        }

        .btn-scale:active {
            transform: scale(0.95);
        }

        /* Stat card hover */
        .stat-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .stat-card:hover {
            border-color: rgba(139, 92, 246, 0.3);
            background: rgba(139, 92, 246, 0.03);
        }

        /* Smooth border glow on hover */
        .border-glow {
            transition: border-color 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .border-glow:hover {
            border-color: rgba(139, 92, 246, 0.25);
        }

        /* Security monitor pulse */
        @keyframes monitorPulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(52, 211, 153, 0.2);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(52, 211, 153, 0);
            }
        }

        .monitor-pulse {
            animation: monitorPulse 2s ease-in-out infinite;
        }

        /* Smooth scroll offset for anchor links */
        .anchor-offset {
            scroll-margin-top: 80px;
        }
    </style>
</head>

<body class="bg-[#06070b] text-white antialiased">

    <!-- ================= NAVBAR ================= -->

    <header class="fixed inset-x-0 top-0 z-50 fade-in">

        <div class="mx-auto max-w-7xl px-6 lg:px-10">

            <nav class="mt-5 flex h-16 items-center justify-between rounded-2xl border border-white/[0.08] bg-[#0b0d13]/80 px-5 shadow-2xl backdrop-blur-xl transition-all duration-300 hover:border-white/[0.12]">

                <!-- LOGO -->

                <a href="/" class="flex items-center gap-3 group">

                    <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10 transition-all duration-300 group-hover:border-violet-400/40 group-hover:bg-violet-500/20 group-hover:shadow-lg group-hover:shadow-violet-500/20">
                        <svg class="h-5 w-5 text-violet-400 transition-all duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.7 1.7 3.6-3.6" />
                        </svg>
                    </div>

                    <span class="font-['Space_Grotesk'] text-lg font-semibold tracking-tight transition-all duration-300 group-hover:text-white">
                        Phish<span class="text-violet-400">Fools</span>
                    </span>

                </a>

                <!-- NAVIGATION -->

                <div class="hidden items-center gap-8 md:flex">

                    <a href="#features" class="nav-link text-sm text-zinc-400 transition-all duration-300 hover:text-white">
                        Features
                    </a>

                    <a href="#security" class="nav-link text-sm text-zinc-400 transition-all duration-300 hover:text-white">
                        Security
                    </a>

                    <a href="#how-it-works" class="nav-link text-sm text-zinc-400 transition-all duration-300 hover:text-white">
                        How it works
                    </a>

                </div>

                <!-- AUTH -->

                <div class="flex items-center gap-3">

                    @auth

                        <a href="{{ url('/dashboard') }}" class="btn-scale rounded-xl bg-white px-4 py-2 text-sm font-semibold text-black transition-all duration-300 hover:bg-zinc-200 hover:shadow-lg hover:shadow-white/20">
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}" class="hidden text-sm text-zinc-300 transition-all duration-300 hover:text-white sm:block">
                            Sign in
                        </a>

                        <a href="{{ route('register') }}" class="btn-scale rounded-xl bg-violet-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition-all duration-300 hover:bg-violet-400 hover:shadow-violet-500/30">
                            Get protected
                        </a>

                    @endauth

                </div>

            </nav>

        </div>

    </header>


    <!-- ================= HERO ================= -->

    <main>

        <section class="relative min-h-screen overflow-hidden">

            <!-- BACKGROUND GLOW -->

            <div class="pointer-events-none absolute left-1/2 top-[-180px] h-[600px] w-[600px] -translate-x-1/2 rounded-full bg-violet-600/15 blur-[140px] glow-pulse"></div>

            <div class="pointer-events-none absolute right-[-150px] top-[300px] h-[400px] w-[400px] rounded-full bg-cyan-500/10 blur-[130px] glow-pulse" style="animation-delay: 2s;"></div>

            <!-- GRID -->

            <div class="absolute inset-0 opacity-[0.035]" style="background-image: linear-gradient(rgba(255,255,255,.7) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.7) 1px, transparent 1px); background-size: 70px 70px;"></div>

            <div class="relative mx-auto flex max-w-7xl flex-col items-center px-6 pb-24 pt-44 lg:px-10">

                <!-- STATUS -->

                <div class="fade-in mb-8 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/[0.06] px-4 py-2 backdrop-blur-sm">

                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>

                    <span class="text-xs font-medium tracking-wide text-emerald-300">
                        SECURITY SYSTEM ONLINE
                    </span>

                </div>

                <!-- HEADLINE -->

                <h1 class="fade-in fade-in-delay-1 max-w-5xl text-center font-['Space_Grotesk'] text-5xl font-semibold leading-[1.05] tracking-[-0.04em] sm:text-6xl lg:text-8xl">

                    Don't let attackers

                    <span class="gradient-text bg-gradient-to-r from-violet-400 via-fuchsia-400 to-cyan-400 bg-clip-text text-transparent">
                        fool you.
                    </span>

                </h1>

                <!-- DESCRIPTION -->

                <p class="fade-in fade-in-delay-2 mt-8 max-w-2xl text-center text-base leading-7 text-zinc-400 sm:text-lg">
                    Phish Fools is an adaptive authentication platform that
                    evaluates every login, detects suspicious behavior, and
                    responds before threats reach your account.
                </p>

                <!-- CTA -->

                <div class="fade-in fade-in-delay-3 mt-10 flex flex-col gap-3 sm:flex-row">

                    <a href="{{ route('login') }}" class="group btn-scale flex items-center justify-center gap-2 rounded-xl bg-violet-500 px-7 py-3.5 text-sm font-semibold shadow-xl shadow-violet-500/20 transition-all duration-300 hover:bg-violet-400 hover:shadow-violet-500/30">
                        Secure your account

                        <svg class="h-4 w-4 transition-all duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>

                    </a>

                    <a href="#how-it-works" class="btn-scale rounded-xl border border-white/[0.1] bg-white/[0.03] px-7 py-3.5 text-center text-sm font-medium text-zinc-300 backdrop-blur transition-all duration-300 hover:bg-white/[0.08] hover:border-white/[0.2]">
                        See how it works
                    </a>

                </div>

                <!-- SECURITY VISUAL -->

                <div class="fade-in fade-in-delay-4 relative mt-20 w-full max-w-5xl">

                    <div class="absolute -inset-4 rounded-[2rem] bg-violet-500/[0.08] blur-3xl"></div>

                    <div class="border-glow relative overflow-hidden rounded-[2rem] border border-white/[0.09] bg-[#0b0d13]/90 shadow-2xl backdrop-blur-xl transition-all duration-500 hover:shadow-violet-500/10">

                        <!-- WINDOW BAR -->

                        <div class="flex h-12 items-center justify-between border-b border-white/[0.07] px-5">

                            <div class="flex items-center gap-2">

                                <span class="h-2.5 w-2.5 rounded-full bg-red-400/70"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-yellow-400/70"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-green-400/70"></span>

                            </div>

                            <div class="font-mono text-[10px] tracking-[0.2em] text-zinc-600">
                                PHISH_FOOLS / SECURITY_ENGINE
                            </div>

                            <div class="text-[10px] font-medium text-emerald-400">
                                ● LIVE
                            </div>

                        </div>

                        <!-- DASHBOARD MOCKUP -->

                        <div class="grid gap-0 lg:grid-cols-[1fr_1.5fr]">

                            <!-- LEFT -->

                            <div class="border-b border-white/[0.07] p-7 lg:border-b-0 lg:border-r">

                                <p class="font-mono text-[10px] tracking-[0.2em] text-zinc-600">
                                    THREAT ASSESSMENT
                                </p>

                                <div id="security-monitor" class="relative overflow-hidden rounded-3xl border border-white/10 bg-black/30 p-8 backdrop-blur-xl transition-all duration-300 hover:border-white/20">

                                    {{-- Decorative glow --}}
                                    <div class="pointer-events-none absolute -right-20 -top-20 h-60 w-60 rounded-full bg-red-500/10 blur-3xl"></div>

                                    <div class="relative">

                                        {{-- Header --}}
                                        <div class="flex items-center justify-between">

                                            <div>

                                                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-white/40">
                                                    Live Security Monitor
                                                </p>

                                                <h2 class="mt-2 text-2xl font-bold text-white">
                                                    Threat Assessment
                                                </h2>

                                            </div>

                                            {{-- Live indicator --}}
                                            <div class="flex items-center gap-2">

                                                <span id="monitor-dot" class="h-2.5 w-2.5 rounded-full bg-emerald-400 monitor-pulse"></span>

                                                <span id="monitor-status" class="text-xs font-medium text-emerald-300">
                                                    OPERATIONAL
                                                </span>

                                            </div>

                                        </div>

                                        {{-- Radar --}}
                                        <div class="mt-8 flex justify-center">

                                            <div class="relative flex h-52 w-52 items-center justify-center">

                                                {{-- Radar rings --}}

                                                <div class="absolute inset-0 rounded-full border border-white/10"></div>

                                                <div class="absolute inset-6 rounded-full border border-white/10"></div>

                                                <div class="absolute inset-12 rounded-full border border-white/10"></div>

                                                {{-- Radar sweep --}}
                                                <div class="radar-sweep absolute inset-0">
                                                    <div class="absolute left-1/2 top-0 h-1/2 w-[2px] origin-bottom bg-gradient-to-b from-violet-400/30 to-transparent"></div>
                                                </div>

                                                {{-- Radar center --}}

                                                <div id="radar-core" class="relative flex h-16 w-16 items-center justify-center rounded-full bg-emerald-400/10 ring-1 ring-emerald-400/30">

                                                    <div id="radar-pulse" class="absolute h-4 w-4 animate-ping rounded-full bg-emerald-400"></div>

                                                    <div class="relative h-3 w-3 rounded-full bg-emerald-400"></div>

                                                </div>

                                            </div>

                                        </div>

                                        {{-- Risk level --}}

                                        <div class="mt-4 text-center">

                                            <p class="text-xs uppercase tracking-[0.25em] text-white/40">
                                                Current Risk
                                            </p>

                                            <p id="risk-level" class="mt-2 text-4xl font-black tracking-wide text-emerald-400">
                                                LOW
                                            </p>

                                            <p class="mt-2 text-sm text-white/40">

                                                Risk Score:

                                                <span id="risk-score" class="font-semibold text-white">
                                                    0
                                                </span>

                                                / 100

                                            </p>

                                        </div>

                                        {{-- Security statistics --}}

                                        <div class="mt-8 grid grid-cols-3 gap-3">

                                            <div class="stat-card rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-center transition-all duration-300 hover:bg-white/[0.06] hover:border-white/20">

                                                <p class="text-2xl font-bold text-white" id="failed-logins">
                                                    0
                                                </p>

                                                <p class="mt-1 text-[10px] uppercase tracking-wider text-white/40">
                                                    Failed Logins
                                                </p>

                                            </div>

                                            <div class="stat-card rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-center transition-all duration-300 hover:bg-white/[0.06] hover:border-white/20">

                                                <p class="text-2xl font-bold text-white" id="locked-accounts">
                                                    0
                                                </p>

                                                <p class="mt-1 text-[10px] uppercase tracking-wider text-white/40">
                                                    Locks
                                                </p>

                                            </div>

                                            <div class="stat-card rounded-2xl border border-white/10 bg-white/[0.03] p-4 text-center transition-all duration-300 hover:bg-white/[0.06] hover:border-white/20">

                                                <p class="text-2xl font-bold text-white" id="recent-events">
                                                    0
                                                </p>

                                                <p class="mt-1 text-[10px] uppercase tracking-wider text-white/40">
                                                    Events
                                                </p>

                                            </div>

                                        </div>

                                        {{-- Last updated --}}

                                        <p id="monitor-updated" class="mt-5 text-center text-[10px] text-white/30">
                                            Connecting to security engine...
                                        </p>

                                    </div>

                                </div>

                                <script>
                                    async function updateSecurityMonitor() {

                                        try {

                                            const response = await fetch(
                                                "{{ route('security.status') }}"
                                            );

                                            if (!response.ok) {
                                                throw new Error('Security engine unavailable.');
                                            }

                                            const data = await response.json();

                                            const riskLevel = document.getElementById('risk-level');
                                            const riskScore = document.getElementById('risk-score');
                                            const failedLogins = document.getElementById('failed-logins');
                                            const lockedAccounts = document.getElementById('locked-accounts');
                                            const recentEvents = document.getElementById('recent-events');
                                            const monitorDot = document.getElementById('monitor-dot');
                                            const monitorStatus = document.getElementById('monitor-status');
                                            const radarCore = document.getElementById('radar-core');
                                            const radarPulse = document.getElementById('radar-pulse');
                                            const updated = document.getElementById('monitor-updated');

                                            riskLevel.textContent = data.risk_level;
                                            riskScore.textContent = data.risk_score;
                                            failedLogins.textContent = data.failed_logins;
                                            lockedAccounts.textContent = data.locked_accounts;
                                            recentEvents.textContent = data.events_last_15_minutes;

                                            riskLevel.classList.remove('text-emerald-400', 'text-yellow-400', 'text-red-400');
                                            monitorDot.classList.remove('bg-emerald-400', 'bg-yellow-400', 'bg-red-400');
                                            monitorStatus.classList.remove('text-emerald-300', 'text-yellow-300', 'text-red-300');
                                            radarCore.classList.remove('bg-emerald-400/10', 'bg-yellow-400/10', 'bg-red-400/10');
                                            radarPulse.classList.remove('bg-emerald-400', 'bg-yellow-400', 'bg-red-400');

                                            if (data.risk_level === 'LOW') {
                                                riskLevel.classList.add('text-emerald-400');
                                                monitorDot.classList.add('bg-emerald-400');
                                                monitorStatus.classList.add('text-emerald-300');
                                                radarCore.classList.add('bg-emerald-400/10');
                                                radarPulse.classList.add('bg-emerald-400');
                                                monitorStatus.textContent = 'OPERATIONAL';
                                            } else if (data.risk_level === 'MEDIUM') {
                                                riskLevel.classList.add('text-yellow-400');
                                                monitorDot.classList.add('bg-yellow-400');
                                                monitorStatus.classList.add('text-yellow-300');
                                                radarCore.classList.add('bg-yellow-400/10');
                                                radarPulse.classList.add('bg-yellow-400');
                                                monitorStatus.textContent = 'ELEVATED';
                                            } else {
                                                riskLevel.classList.add('text-red-400');
                                                monitorDot.classList.add('bg-red-400');
                                                monitorStatus.classList.add('text-red-300');
                                                radarCore.classList.add('bg-red-400/10');
                                                radarPulse.classList.add('bg-red-400');
                                                monitorStatus.textContent = 'THREAT DETECTED';
                                            }

                                            const now = new Date();
                                            const timeString = now.toLocaleTimeString('en-US', {
                                                hour: '2-digit',
                                                minute: '2-digit',
                                                second: '2-digit'
                                            });

                                            updated.textContent = 'Last updated: ' + timeString;

                                        } catch (error) {

                                            console.error('Security monitor error:', error);

                                            document.getElementById('monitor-status').textContent = 'OFFLINE';
                                            document.getElementById('monitor-dot').className = 'h-2.5 w-2.5 rounded-full bg-red-400';
                                            document.getElementById('monitor-updated').textContent = 'Security engine unavailable';

                                        }
                                    }

                                    updateSecurityMonitor();
                                    setInterval(updateSecurityMonitor, 10000);
                                </script>

                            <!-- RIGHT -->

                            <div class="p-7">

                                <p class="font-mono text-[10px] tracking-[0.2em] text-zinc-600">
                                    SECURITY TELEMETRY
                                </p>

                                <div class="mt-6 space-y-3">

                                    <div class="stat-card flex items-center justify-between rounded-xl border border-white/[0.06] bg-white/[0.02] p-4 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                                        <div class="flex items-center gap-3">

                                            <div class="h-2 w-2 rounded-full bg-emerald-400"></div>

                                            <div>

                                                <p class="text-sm text-zinc-200">
                                                    Device verification
                                                </p>

                                                <p class="text-xs text-zinc-600">
                                                    Chrome · Windows
                                                </p>

                                            </div>

                                        </div>

                                        <span class="text-[10px] font-medium uppercase tracking-wider text-emerald-400">
                                            Verified
                                        </span>

                                    </div>

                                    <div class="stat-card flex items-center justify-between rounded-xl border border-white/[0.06] bg-white/[0.02] p-4 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                                        <div class="flex items-center gap-3">

                                            <div class="h-2 w-2 rounded-full bg-emerald-400"></div>

                                            <div>

                                                <p class="text-sm text-zinc-200">
                                                    Location analysis
                                                </p>

                                                <p class="text-xs text-zinc-600">
                                                    Dhaka · Bangladesh
                                                </p>

                                            </div>

                                        </div>

                                        <span class="text-[10px] font-medium uppercase tracking-wider text-emerald-400">
                                            Normal
                                        </span>

                                    </div>

                                    <div class="stat-card flex items-center justify-between rounded-xl border border-white/[0.06] bg-white/[0.02] p-4 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                                        <div class="flex items-center gap-3">

                                            <div class="h-2 w-2 rounded-full bg-violet-400"></div>

                                            <div>

                                                <p class="text-sm text-zinc-200">
                                                    Authentication
                                                </p>

                                                <p class="text-xs text-zinc-600">
                                                    Password + 2FA
                                                </p>

                                            </div>

                                        </div>

                                        <span class="text-[10px] font-medium uppercase tracking-wider text-violet-400">
                                            Protected
                                        </span>

                                    </div>

                                    <div class="mt-5 rounded-xl border border-violet-400/10 bg-violet-400/[0.04] p-4 transition-all duration-300 hover:border-violet-400/20">

                                        <div class="flex justify-between">

                                            <span class="text-xs text-zinc-500">
                                                Threat detection
                                            </span>

                                            <span class="font-mono text-xs text-violet-400">
                                                ACTIVE
                                            </span>

                                        </div>

                                        <div class="mt-3 h-1 overflow-hidden rounded-full bg-white/[0.06]">

                                            <div class="h-full w-[92%] rounded-full bg-gradient-to-r from-violet-500 to-cyan-400"></div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ================= FEATURES ================= -->

        <section id="features" class="anchor-offset border-t border-white/[0.06] bg-[#08090e] py-28">

            <div class="mx-auto max-w-7xl px-6 lg:px-10">

                <div class="max-w-2xl">

                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-violet-400">
                        Security by design
                    </p>

                    <h2 class="mt-4 font-['Space_Grotesk'] text-4xl font-semibold tracking-tight sm:text-5xl">
                        More than a login page.
                    </h2>

                    <p class="mt-5 text-zinc-500">
                        Every authentication attempt becomes a security
                        decision.
                    </p>

                </div>

                <div class="mt-14 grid gap-5 md:grid-cols-3">

                    <!-- CARD 1 -->

                    <div class="card-glow group rounded-2xl border border-white/[0.07] bg-white/[0.02] p-7 transition-all duration-300 hover:border-violet-400/20 hover:bg-white/[0.04]">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-400/[0.06] transition-all duration-300 group-hover:border-violet-400/40 group-hover:bg-violet-400/[0.12]">

                            <svg class="h-5 w-5 text-violet-400 transition-all duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            </svg>

                        </div>

                        <h3 class="mt-6 text-lg font-semibold transition-all duration-300 group-hover:text-white">
                            Adaptive authentication
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-zinc-500 transition-all duration-300 group-hover:text-zinc-400">
                            Authentication requirements adapt to the
                            risk level of each login attempt.
                        </p>

                    </div>

                    <!-- CARD 2 -->

                    <div class="card-glow group rounded-2xl border border-white/[0.07] bg-white/[0.02] p-7 transition-all duration-300 hover:border-cyan-400/20 hover:bg-white/[0.04]">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-cyan-400/20 bg-cyan-400/[0.06] transition-all duration-300 group-hover:border-cyan-400/40 group-hover:bg-cyan-400/[0.12]">

                            <svg class="h-5 w-5 text-cyan-400 transition-all duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5-3v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4 7 4z" />
                            </svg>

                        </div>

                        <h3 class="mt-6 text-lg font-semibold transition-all duration-300 group-hover:text-white">
                            Threat detection
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-zinc-500 transition-all duration-300 group-hover:text-zinc-400">
                            Detect suspicious devices, unusual access
                            patterns and repeated authentication failures.
                        </p>

                    </div>

                    <!-- CARD 3 -->

                    <div class="card-glow group rounded-2xl border border-white/[0.07] bg-white/[0.02] p-7 transition-all duration-300 hover:border-emerald-400/20 hover:bg-white/[0.04]">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-emerald-400/20 bg-emerald-400/[0.06] transition-all duration-300 group-hover:border-emerald-400/40 group-hover:bg-emerald-400/[0.12]">

                            <svg class="h-5 w-5 text-emerald-400 transition-all duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7" />
                            </svg>

                        </div>

                        <h3 class="mt-6 text-lg font-semibold transition-all duration-300 group-hover:text-white">
                            Continuous protection
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-zinc-500 transition-all duration-300 group-hover:text-zinc-400">
                            Sessions, devices and security events remain
                            visible so suspicious activity can be acted on.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- ================= HOW IT WORKS ================= -->

        <section id="how-it-works" class="anchor-offset border-t border-white/[0.06] py-28">

            <div class="mx-auto max-w-7xl px-6 lg:px-10">

                <div class="grid gap-16 lg:grid-cols-2 lg:items-center">

                    <div>

                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-cyan-400">
                            How it works
                        </p>

                        <h2 class="mt-4 font-['Space_Grotesk'] text-4xl font-semibold tracking-tight sm:text-5xl">
                            Every login tells a story.
                        </h2>

                        <p class="mt-6 max-w-lg leading-7 text-zinc-500">
                            Phish Fools evaluates multiple signals before
                            deciding how much authentication is required.
                        </p>

                    </div>

                    <div class="space-y-3">

                        <div class="card-glow flex gap-5 rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                            <span class="font-mono text-sm text-violet-400">
                                01
                            </span>

                            <div>

                                <h3 class="font-semibold">
                                    Verify identity
                                </h3>

                                <p class="mt-1 text-sm text-zinc-500">
                                    Password credentials are securely verified.
                                </p>

                            </div>

                        </div>

                        <div class="card-glow flex gap-5 rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                            <span class="font-mono text-sm text-violet-400">
                                02
                            </span>

                            <div>

                                <h3 class="font-semibold">
                                    Evaluate risk
                                </h3>

                                <p class="mt-1 text-sm text-zinc-500">
                                    Device, location, timing and login history
                                    contribute to a risk score.
                                </p>

                            </div>

                        </div>

                        <div class="card-glow flex gap-5 rounded-2xl border border-white/[0.06] bg-white/[0.02] p-5 transition-all duration-300 hover:border-white/[0.12] hover:bg-white/[0.04]">

                            <span class="font-mono text-sm text-violet-400">
                                03
                            </span>

                            <div>

                                <h3 class="font-semibold">
                                    Respond intelligently
                                </h3>

                                <p class="mt-1 text-sm text-zinc-500">
                                    Low-risk users proceed while suspicious
                                    attempts trigger stronger verification.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ================= CTA ================= -->

        <section id="security" class="anchor-offset px-6 pb-24 lg:px-10">

            <div class="mx-auto max-w-7xl overflow-hidden rounded-3xl border border-violet-400/10 bg-gradient-to-br from-violet-500/[0.08] to-cyan-500/[0.04] px-8 py-16 text-center sm:px-16 transition-all duration-500 hover:border-violet-400/20">

                <p class="font-mono text-xs uppercase tracking-[0.2em] text-violet-400">
                    Your account. Your security.
                </p>

                <h2 class="mx-auto mt-4 max-w-3xl font-['Space_Grotesk'] text-4xl font-semibold tracking-tight sm:text-5xl">
                    Security shouldn't wait until after the attack.
                </h2>

                <p class="mx-auto mt-5 max-w-xl text-zinc-500">
                    Start with secure authentication and let Phish Fools
                    watch for what happens next.
                </p>

                <div class="mt-8">

                    <a href="{{ route('register') }}" class="btn-scale inline-flex rounded-xl bg-white px-7 py-3.5 text-sm font-semibold text-black transition-all duration-300 hover:bg-zinc-200 hover:shadow-lg hover:shadow-white/20">
                        Create your account
                    </a>

                </div>

            </div>

        </section>

    </main>

    <!-- ================= FOOTER ================= -->

    <footer class="border-t border-white/[0.06]">

        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-6 py-8 text-xs text-zinc-600 sm:flex-row lg:px-10">

            <span>
                © {{ date('Y') }} Phish Fools
            </span>

            <span class="font-mono">
                ADAPTIVE SECURITY ENGINE · v1.0
            </span>

        </div>

    </footer>

</body>
</html>