<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication Setup — Phish Fools</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-[#06070b] text-white antialiased">

    <!-- NAVBAR -->
    <header class="fixed inset-x-0 top-0 z-50">
        <div class="mx-auto max-w-7xl px-6 lg:px-10">
            <nav class="mt-5 flex h-16 items-center justify-between rounded-2xl border border-white/[0.08] bg-[#0b0d13]/80 px-5 shadow-2xl backdrop-blur-xl">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10 transition duration-300 group-hover:border-violet-400/40">
                        <svg class="h-5 w-5 text-violet-400 transition duration-300 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.7 1.7 3.6-3.6" />
                        </svg>
                    </div>
                    <span class="font-['Space_Grotesk'] text-lg font-semibold tracking-tight">
                        Phish<span class="text-violet-400">Fools</span>
                    </span>
                </a>

                <!-- BACK TO DASHBOARD -->
                <a href="{{ route('dashboard') }}" class="text-sm text-zinc-400 transition hover:text-white">
                    ← Dashboard
                </a>

            </nav>
        </div>
    </header>

    <div class="flex min-h-screen items-center justify-center px-6 py-10 pt-28">
        <div class="w-full max-w-md">
            <div class="rounded-3xl border border-white/[0.08] bg-[#0b0d13] p-8 shadow-2xl">

                <!-- HEADER -->
                <div class="text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10">
                        <svg class="h-7 w-7 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                        </svg>
                    </div>

                    <h1 class="mt-6 font-['Space_Grotesk'] text-2xl font-bold">
                        Two-Factor Authentication
                    </h1>

                    <p class="mt-3 text-sm leading-6 text-zinc-500">
                        Add an extra layer of security to your account.
                    </p>
                </div>

                <!-- STATUS MESSAGE -->
                @if (session('status'))
                    <div class="mt-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- ERROR MESSAGES -->
                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm text-red-300">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- CURRENT STATUS -->
                <div class="mt-6 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4">
                    <p class="text-xs text-zinc-500">Current Status</p>
                    <p class="mt-1 text-sm font-medium">
                        @if ($two_factor_enabled)
                            <span class="text-emerald-400">✓ Enabled</span>
                            <span class="ml-2 text-xs text-zinc-500">
                                (via {{ $two_factor_method }})
                            </span>
                        @else
                            <span class="text-red-400">✗ Disabled</span>
                        @endif
                    </p>
                </div>

                <!-- ENABLE 2FA FORM -->
                @if (!$two_factor_enabled)
                    <form method="POST" action="{{ route('two-factor.setup.enable') }}" class="mt-6">
                        @csrf

                        <label class="text-sm font-medium text-zinc-300">
                            Choose verification method
                        </label>

                        <div class="mt-2 space-y-3">
                            <label class="flex items-center rounded-xl border border-white/[0.1] bg-white/[0.04] p-3 cursor-pointer hover:bg-white/[0.08] transition">
                                <input type="radio" name="method" value="email" checked class="mr-3 h-4 w-4 text-violet-500">
                                <div>
                                    <p class="text-sm font-medium text-white">Email</p>
                                    <p class="text-xs text-zinc-500">Receive codes via email</p>
                                </div>
                            </label>

                            <label class="flex items-center rounded-xl border border-white/[0.1] bg-white/[0.04] p-3 cursor-pointer hover:bg-white/[0.08] transition">
                                <input type="radio" name="method" value="sms" class="mr-3 h-4 w-4 text-violet-500">
                                <div>
                                    <p class="text-sm font-medium text-white">SMS</p>
                                    <p class="text-xs text-zinc-500">Receive codes via text message</p>
                                    @if (!$user->phone_number)
                                        <p class="text-xs text-red-400 mt-1">⚠ No phone number added yet</p>
                                    @endif
                                </div>
                            </label>
                        </div>

                        <button type="submit" class="mt-4 w-full rounded-xl bg-violet-500 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-violet-400 hover:scale-[1.02] active:scale-95">
                            Enable Two-Factor Authentication
                        </button>
                    </form>
                @endif

                <!-- ===================================================== -->
                <!-- DISABLE 2FA FORM - This is what you want! -->
                <!-- ===================================================== -->
                @if ($two_factor_enabled)
                    <div id="disable-2fa" class="mt-6">
                        <div class="rounded-xl border border-red-400/20 bg-red-400/5 p-4 mb-4">
                            <p class="text-sm font-semibold text-red-400">⚠️ Disable Two-Factor Authentication</p>
                            <p class="text-xs text-zinc-500 mt-1">This will remove the extra security layer from your account.</p>
                        </div>

                        <form method="POST" action="{{ route('two-factor.setup.disable') }}" class="mt-4">
                            @csrf

                            <label for="password" class="text-sm font-medium text-zinc-300">
                                Confirm your password to disable 2FA
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                class="mt-2 w-full rounded-xl border border-white/[0.1] bg-[#12151e] px-4 py-3 text-white outline-none transition focus:border-red-400 focus:bg-[#181c28]"
                                placeholder="Enter your password"
                                style="color: white; background: #12151e;"
                            >

                            <button type="submit" class="mt-4 w-full rounded-xl bg-red-500/80 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-red-500 hover:scale-[1.02] active:scale-95">
                                Disable Two-Factor Authentication
                            </button>
                        </form>
                    </div>

                    <!-- TEST OTP BUTTON -->
                    <form method="POST" action="{{ route('two-factor.setup.test') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-white/[0.1] bg-white/[0.04] px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/[0.08]">
                            Send Test Verification Code
                        </button>
                    </form>
                @endif

                <!-- SECURITY INFORMATION -->
                <div class="mt-6 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4">
                    <p class="text-xs leading-5 text-zinc-500">
                        Two-factor authentication adds an extra layer of security to your account.
                        Even if someone steals your password, they won't be able to access your account without your verification code.
                    </p>
                </div>

                <!-- BACK TO DASHBOARD -->
                <div class="mt-6 text-center">
                    <a href="{{ route('dashboard') }}" class="text-sm text-zinc-500 transition hover:text-white">
                        ← Back to Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>