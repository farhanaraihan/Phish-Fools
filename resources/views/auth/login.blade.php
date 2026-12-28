<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Sign In — Phish Fools</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

</head>


<body class="min-h-screen bg-[#06070b] text-white antialiased">


<!-- ================= BACKGROUND ================= -->

<div class="pointer-events-none fixed inset-0 overflow-hidden">

    <div
        class="absolute left-1/2 top-[-250px] h-[600px] w-[600px] -translate-x-1/2 rounded-full bg-violet-600/10 blur-[150px]"
    ></div>

    <div
        class="absolute bottom-[-200px] right-[-100px] h-[500px] w-[500px] rounded-full bg-cyan-500/5 blur-[150px]"
    ></div>

    <div
        class="absolute inset-0 opacity-[0.025]"
        style="
            background-image:
                linear-gradient(rgba(255,255,255,.8) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.8) 1px, transparent 1px);
            background-size: 70px 70px;
        "
    ></div>

</div>



<!-- ================= NAVBAR ================= -->

<header class="relative z-10">

    <div class="mx-auto max-w-7xl px-6 py-5 lg:px-10">

        <div class="flex items-center justify-between">

            <!-- LOGO -->

            <a
                href="/"
                class="flex items-center gap-3"
            >

                <div
                    class="flex h-9 w-9 items-center justify-center rounded-xl border border-violet-400/20 bg-violet-500/10"
                >

                    <svg
                        class="h-5 w-5 text-violet-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.5 12l1.7 1.7 3.6-3.6"
                        />

                    </svg>

                </div>


                <span
                    class="font-['Space_Grotesk'] text-lg font-semibold"
                >

                    Phish<span class="text-violet-400">Fools</span>

                </span>

            </a>


            <!-- STATUS -->

            <div class="flex items-center gap-2">

                <span
                    class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"
                ></span>

                <span
                    class="hidden text-xs font-medium uppercase tracking-widest text-zinc-500 sm:block"
                >
                    Security system online
                </span>

            </div>

        </div>

    </div>

</header>



<!-- ================= MAIN ================= -->

<main
    class="relative z-10 flex min-h-[calc(100vh-90px)] items-center justify-center px-6 pb-16"
>

    <div class="w-full max-w-5xl">


        <!-- ================= LOGIN CARD ================= -->

        <div
            class="overflow-hidden rounded-[2rem] border border-white/[0.08] bg-[#0b0d13]/90 shadow-2xl shadow-black/40 backdrop-blur-xl"
        >

            <div class="grid lg:grid-cols-2">


                <!-- ================= LEFT PANEL ================= -->

                <div
                    class="relative hidden overflow-hidden border-r border-white/[0.07] p-10 lg:flex lg:flex-col lg:justify-between"
                >

                    <!-- Glow -->

                    <div
                        class="absolute left-[-100px] top-[100px] h-[300px] w-[300px] rounded-full bg-violet-600/10 blur-[100px]"
                    ></div>


                    <div class="relative">

                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.25em] text-violet-400"
                        >
                            Authentication layer
                        </p>


                        <h1
                            class="mt-5 max-w-md font-['Space_Grotesk'] text-4xl font-semibold leading-tight tracking-tight"
                        >

                            Your security
                            <span class="text-zinc-500">
                                starts here.
                            </span>

                        </h1>


                        <p
                            class="mt-5 max-w-md text-sm leading-6 text-zinc-500"
                        >

                            Every authentication attempt is evaluated
                            against your account's security context.

                        </p>

                    </div>



                    <!-- SECURITY MONITOR -->

                    <div class="relative mt-10">

                        <div
                            class="rounded-2xl border border-white/[0.07] bg-black/20 p-6"
                        >

                            <div
                                class="flex items-center justify-between"
                            >

                                <span
                                    class="font-mono text-[10px] uppercase tracking-[0.2em] text-zinc-600"
                                >
                                    Authentication monitor
                                </span>

                                <span
                                    class="text-[10px] font-medium text-emerald-400"
                                >
                                    ● ACTIVE
                                </span>

                            </div>


                            <!-- Radar -->

                            <div
                                class="relative mx-auto my-8 flex h-40 w-40 items-center justify-center"
                            >

                                <div
                                    class="absolute inset-0 rounded-full border border-violet-400/10"
                                ></div>

                                <div
                                    class="absolute inset-5 rounded-full border border-violet-400/15"
                                ></div>

                                <div
                                    class="absolute inset-10 rounded-full border border-violet-400/20"
                                ></div>

                                <div
                                    class="absolute h-20 w-px bg-gradient-to-b from-transparent via-violet-400/50 to-transparent"
                                ></div>

                                <div
                                    class="absolute h-px w-20 bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"
                                ></div>


                                <div
                                    class="relative flex h-14 w-14 items-center justify-center rounded-full border border-emerald-400/20 bg-emerald-400/[0.05]"
                                >

                                    <svg
                                        class="h-6 w-6 text-emerald-400"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                                        />

                                    </svg>

                                </div>

                            </div>


                            <!-- STATUS -->

                            <div class="space-y-3">

                                <div
                                    class="flex items-center justify-between"
                                >

                                    <span
                                        class="text-xs text-zinc-500"
                                    >
                                        Device
                                    </span>

                                    <span
                                        class="text-xs text-emerald-400"
                                    >
                                        Ready
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between"
                                >

                                    <span
                                        class="text-xs text-zinc-500"
                                    >
                                        Threat detection
                                    </span>

                                    <span
                                        class="text-xs text-emerald-400"
                                    >
                                        Active
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between"
                                >

                                    <span
                                        class="text-xs text-zinc-500"
                                    >
                                        Risk engine
                                    </span>

                                    <span
                                        class="text-xs text-violet-400"
                                    >
                                        Monitoring
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    <p
                        class="relative mt-6 font-mono text-[9px] uppercase tracking-[0.15em] text-zinc-700"
                    >
                        Encrypted authentication channel
                    </p>

                </div>



                <!-- ================= RIGHT PANEL ================= -->

                <div class="p-8 sm:p-12 lg:p-14">


                    <!-- HEADER -->

                    <div>

                        <p
                            class="font-mono text-[10px] uppercase tracking-[0.25em] text-violet-400"
                        >
                            Secure access
                        </p>


                        <h2
                            class="mt-3 font-['Space_Grotesk'] text-3xl font-semibold tracking-tight"
                        >
                            Welcome back.
                        </h2>


                        <p
                            class="mt-2 text-sm text-zinc-500"
                        >
                            Sign in to continue to your security center.
                        </p>

                    </div>



                    <!-- SESSION MESSAGE -->

                    <x-auth-session-status
                        class="mt-6"
                        :status="session('status')"
                    />



                    <!-- FORM -->

                    <form
                        method="POST"
                        action="{{ route('login') }}"
                        class="mt-8 space-y-6"
                    >

                        @csrf


                        <!-- EMAIL -->

                        <div>

                            <label
                                for="email"
                                class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                            >
                                Email address
                            </label>


                            <div class="relative mt-2">

                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"
                                >

                                    <svg
                                        class="h-4 w-4 text-zinc-600"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M3 7l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                        />

                                    </svg>

                                </div>


                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="you@example.com"
                                    class="w-full rounded-xl border border-white/[0.08] bg-white/[0.03] py-3.5 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                                >

                            </div>


                            @error('email')

                                <p class="mt-2 text-xs text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>



                        <!-- PASSWORD -->

                        <div>

                            <div
                                class="flex items-center justify-between"
                            >

                                <label
                                    for="password"
                                    class="text-xs font-medium uppercase tracking-wider text-zinc-400"
                                >
                                    Password
                                </label>


                                @if (Route::has('password.request'))

                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-xs text-violet-400 transition hover:text-violet-300"
                                    >
                                        Forgot password?
                                    </a>

                                @endif

                            </div>


                            <div class="relative mt-2">

                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"
                                >

                                    <svg
                                        class="h-4 w-4 text-zinc-600"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M16 11V8a4 4 0 00-8 0v3m-2 0h12v9H6v-9z"
                                        />

                                    </svg>

                                </div>


                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="w-full rounded-xl border border-white/[0.08] bg-white/[0.03] py-3.5 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-zinc-700 focus:border-violet-400/40 focus:bg-white/[0.05] focus:ring-2 focus:ring-violet-500/10"
                                >

                            </div>


                            @error('password')

                                <p class="mt-2 text-xs text-red-400">
                                    {{ $message }}
                                </p>

                            @enderror

                        </div>



                        <!-- REMEMBER -->

                        <div class="flex items-center">

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-white/10 bg-white/[0.03] text-violet-500 focus:ring-violet-500/20"
                            >

                            <label
                                for="remember_me"
                                class="ml-3 text-xs text-zinc-500"
                            >
                                Trust this device
                            </label>

                        </div>



                        <!-- LOGIN BUTTON -->

                        <button
                            type="submit"
                            class="group relative flex w-full items-center justify-center overflow-hidden rounded-xl bg-violet-500 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-violet-500/20 transition hover:bg-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-400/30"
                        >

                            <span>
                                Continue securely
                            </span>

                            <svg
                                class="ml-2 h-4 w-4 transition group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 12h14m-5-5l5 5-5 5"
                                />

                            </svg>

                        </button>

                    </form>



                    <!-- DIVIDER -->

                    <div class="my-8 flex items-center gap-4">

                        <div class="h-px flex-1 bg-white/[0.06]"></div>

                        <span
                            class="text-[10px] uppercase tracking-widest text-zinc-700"
                        >
                            Protected authentication
                        </span>

                        <div class="h-px flex-1 bg-white/[0.06]"></div>

                    </div>



                    <!-- REGISTER -->

                    <div class="text-center">

                        <p class="text-sm text-zinc-500">

                            Don't have an account?

                            <a
                                href="{{ route('register') }}"
                                class="ml-1 font-medium text-violet-400 transition hover:text-violet-300"
                            >
                                Create one
                            </a>

                        </p>

                    </div>



                    <!-- SECURITY FOOTER -->

                    <div
                        class="mt-8 flex items-center justify-center gap-2 text-[10px] uppercase tracking-widest text-zinc-700"
                    >

                        <svg
                            class="h-3 w-3"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M12 3l7 4v5c0 4.5-3 7.8-7 9-4-1.2-7-4.5-7-9V7l7-4z"
                            />

                        </svg>

                        Secure authentication channel

                    </div>

                </div>

            </div>

        </div>


        <!-- BACK -->

        <div class="mt-6 text-center">

            <a
                href="/"
                class="text-xs text-zinc-600 transition hover:text-zinc-400"
            >
                ← Back to Phish Fools
            </a>

        </div>

    </div>

</main>

</body>

</html>