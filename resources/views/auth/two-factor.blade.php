<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication — Phish Fools</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen bg-[#06070b] text-white antialiased">

    <div class="flex min-h-screen items-center justify-center px-6 py-10">
        <div class="w-full max-w-md">
            <div class="rounded-3xl border border-white/[0.08] bg-[#0b0d13] p-8 shadow-2xl">

                <!-- HEADER -->
                <div class="text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl border border-violet-400/20 bg-violet-500/10">
                        <svg class="h-7 w-7 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z" />
                        </svg>
                    </div>

                    <h1 class="mt-6 text-2xl font-bold">
                        Two-Factor Authentication
                    </h1>

                    <p class="mt-3 text-sm leading-6 text-zinc-500">
                        @if (isset($channel) && $channel === 'sms')
                            Enter the 6-digit verification code sent to your registered phone number.
                        @else
                            Enter the 6-digit verification code sent to your registered email address.
                        @endif
                    </p>
                </div>

                <!-- SHOW OTP FOR TESTING (REMOVE AFTER) -->
                @if(session('otp_code'))
                    <div class="mt-4 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4">
                        <p class="text-sm font-bold text-emerald-300 text-center">
                            🔑 Your Verification Code
                        </p>
                        <p class="mt-2 text-4xl font-mono tracking-widest text-center text-white">
                            {{ session('otp_code') }}
                        </p>
                        <p class="mt-2 text-xs text-emerald-300/70 text-center">
                            Enter this code below. This code expires in 5 minutes.
                        </p>
                    </div>
                @endif

                <!-- NEW DEVICE NOTICE -->
                @if (isset($isNewDevice) && $isNewDevice)
                    <div class="mt-6 rounded-xl border border-amber-400/20 bg-amber-400/10 p-4">
                        <p class="text-sm font-semibold text-amber-300">
                            New device detected
                        </p>
                        <p class="mt-1 text-xs leading-5 text-amber-200/70">
                            For your security, additional verification is required before this device can access your account.
                        </p>
                        @if (isset($deviceName) && $deviceName)
                            <p class="mt-2 text-xs text-amber-200/60">
                                Device: {{ $deviceName }}
                            </p>
                        @endif
                    </div>
                @endif

                <!-- STATUS MESSAGE -->
                @if (session('status'))
                    <div class="mt-6 rounded-xl border border-emerald-400/20 bg-emerald-400/10 p-4 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- VALIDATION ERRORS -->
                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm text-red-300">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- CURRENT VERIFICATION CHANNEL -->
                <div class="mt-6 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4">
                    <p class="text-xs text-zinc-500">
                        Verification method
                    </p>
                    <p class="mt-1 text-sm font-medium text-zinc-200">
                        @if (isset($channel) && $channel === 'sms')
                            SMS
                        @else
                            Email
                        @endif
                    </p>
                    @if (isset($email))
                        <p class="mt-1 text-xs text-zinc-500">
                            {{ $email }}
                        </p>
                    @endif
                </div>

                <!-- SEND / RESEND OTP -->
                <form method="POST" action="{{ route('two-factor.send') }}" class="mt-6">
                    @csrf
                    <button type="submit" class="w-full rounded-xl border border-white/[0.1] bg-white/[0.04] px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/[0.08]">
                        Send verification code
                    </button>
                </form>

                <!-- VERIFY OTP - FIXED INPUT -->
                <form method="POST" action="{{ route('two-factor.verify') }}" class="mt-6">
                    @csrf

                    <label for="code" class="text-sm font-medium text-zinc-300">
                        Verification code
                    </label>

                    <input
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        required
                        autofocus
                        value="{{ old('code') }}"
                        class="mt-2 w-full rounded-xl border border-white/[0.1] bg-[#12151e] px-4 py-3 text-center text-2xl tracking-[0.5em] text-white outline-none transition focus:border-violet-400 focus:bg-[#181c28]"
                        placeholder="• • • • • •"
                        style="color: white; background: #12151e;"
                    >

                    <button type="submit" class="mt-4 w-full rounded-xl bg-violet-500 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-violet-400">
                        Verify and continue
                    </button>
                </form>

                <!-- SECURITY INFORMATION -->
                <div class="mt-6 rounded-xl border border-white/[0.06] bg-white/[0.02] p-4">
                    <p class="text-xs leading-5 text-zinc-500">
                        Your verification code expires after 5 minutes, can only be used once, and allows a maximum of 5 verification attempts.
                        Never share this code with anyone.
                    </p>
                </div>

                <!-- CANCEL -->
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-zinc-500 transition hover:text-white">
                        Cancel and return to login
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>

</html>